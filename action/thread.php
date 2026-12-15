<?php
$forumModel = new \core\Forum();
$sb = new \core\SpamBlocker();
$myId = (int)($core->user['id'] ?? 0);

$threadId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$thread = $forumModel->getThread($threadId);

if (!$thread) {
  header('Location: /forum');
  exit;
}

// Enforce club section privacy (1 = Общее [everyone], 2 = Клубное [members], 3 = Для директора [deputy/director])
$threadClubId = (int)($thread['club_id'] ?? 0);
$threadClubSection = $threadClubId > 0 ? max(1, min(3, (int)($thread['category_id'] ?: 1))) : 0;
$isClubMemberForThread = false;
if ($threadClubId > 0) {
  if (!$forumModel->canAccessClubSection($threadClubId, $threadClubSection, $myId)) {
    header('Location: /forum?club_id=' . $threadClubId);
    exit;
  }
  $clubModel = new \core\Club();
  $isClubMemberForThread = (bool)$clubModel->getMember($threadClubId, $myId);
}

$canModerate = $forumModel->canModerateThread($core->user, $thread);
$canPost = ($threadClubId > 0 && $isClubMemberForThread) || ((int)($core->user['level'] ?? 1) >= 10);

$page_title = html_entity_decode($thread['title'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
$page_num = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$totalPosts = $forumModel->getPostsCount($threadId);
$maxPage = max(1, (int)ceil($totalPosts / $perPage));
$page_num = min($page_num, $maxPage);

// Mark read when opening thread
$forumModel->markThreadRead($myId, $threadId);

$error = false;
$previewText = null;
$editPostId = isset($_GET['edit_post']) ? (int)$_GET['edit_post'] : 0;
$editPost = null;
if ($editPostId > 0) {
  $ep = $forumModel->getPost($editPostId);
  if ($ep && (int)$ep['thread_id'] === $threadId && ((int)$ep['author_id'] === $myId || $canModerate)) {
    $editPost = $ep;
  }
}

// Handle POST actions (reply, preview, poll vote, reaction, edit, delete, moderate)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!\core\Security::verifyCsrfToken()) {
    $error = 'Недействительный токен запроса.';
  } else {
    $act = $_POST['forum_action'] ?? 'reply';

    if ($act === 'vote' && isset($_POST['poll_id'], $_POST['option_index'])) {
      $res = $forumModel->votePoll((int)$_POST['poll_id'], $myId, (int)$_POST['option_index']);
      if (is_string($res)) $error = $res;
      else {
        header('Location: /thread?id=' . $threadId . '&page=' . $page_num);
        exit;
      }
    } elseif ($act === 'react' && isset($_POST['post_id'])) {
      $forumModel->toggleReaction((int)$_POST['post_id'], $myId);
      header('Location: /thread?id=' . $threadId . '&page=' . $page_num . '#post-' . (int)$_POST['post_id']);
      exit;
    } elseif ($act === 'edit_post' && isset($_POST['post_id'], $_POST['edit_text'])) {
      $res = $forumModel->editPost((int)$_POST['post_id'], $myId, $_POST['edit_text'], $canModerate);
      if (is_string($res)) $error = $res;
      else {
        header('Location: /thread?id=' . $threadId . '&page=' . $page_num . '#post-' . (int)$_POST['post_id']);
        exit;
      }
    } elseif ($act === 'delete_post' && isset($_POST['post_id'])) {
      $res = $forumModel->deletePost((int)$_POST['post_id'], $myId, $canModerate);
      if (is_string($res)) $error = $res;
      else {
        header('Location: /thread?id=' . $threadId . '&page=' . $page_num);
        exit;
      }
    } elseif ($act === 'moderate' && $canModerate) {
      $modCmd = $_POST['mod_cmd'] ?? '';
      if ($modCmd === 'pin') {
        $forumModel->togglePin($threadId);
      } elseif ($modCmd === 'close') {
        $forumModel->toggleClose($threadId);
      } elseif ($modCmd === 'delete') {
        $backUrl = $threadClubId > 0 ? '/forum?club_id=' . $threadClubId : '/forum?parent_id=' . (int)$thread['category_id'];
        $forumModel->deleteThread($threadId);
        header('Location: ' . $backUrl);
        exit;
      }
      header('Location: /thread?id=' . $threadId . '&page=' . $page_num);
      exit;
    } elseif (isset($_POST['message_text'])) {
      $text = trim($_POST['message_text'] ?? '');
      if (isset($_POST['preview'])) {
        $previewText = $text;
      } elseif ((int)$core->user['ban_time'] > time()) {
        $error = 'Вы заблокированы до ' . $core->formatDate((int)$core->user['ban_time']);
      } elseif (!$canPost) {
        $error = 'Отвечать на форуме можно начиная с 10 уровня.';
      } else {
        $isSpam = $sb->handleMessage((string)$myId, $text);
        if ($isSpam) {
          $time = time() + 3600 * 2;
          $core->set($myId, 'ban_time', $time);
          $error = 'Вы были заблокированы за частые сообщения до ' . $core->formatDate($time);
        } else {
          $replyTo = isset($_POST['reply_to_user']) ? (int)$_POST['reply_to_user'] : null;
          $res = $forumModel->addPost($threadId, $myId, $text, $replyTo);
          if (is_array($res) && !empty($res['success'])) {
            $newTotal = $totalPosts + 1;
            $targetPage = (int)ceil($newTotal / $perPage);
            header('Location: /thread?id=' . $threadId . '&page=' . $targetPage . '#bottom');
            exit;
          } else {
            $error = is_string($res) ? $res : 'Ошибка отправки сообщения.';
          }
        }
      }
    }
  }
}

$posts = $forumModel->getPosts($threadId, $page_num, $perPage, $myId);
$poll = $forumModel->getPoll($threadId, $myId);
$firstPostId = ($page_num === 1 && !empty($posts)) ? (int)$posts[0]['id'] : 0;

// Prefill reply or quote
$prefill = $previewText ?? '';
if ($prefill === '' && isset($_GET['quote_post'])) {
  $qPost = $forumModel->getPost((int)$_GET['quote_post']);
  if ($qPost && (int)$qPost['thread_id'] === $threadId) {
    $rawQuote = html_entity_decode($qPost['text'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $rawQuote = preg_replace('/\[quote[^\]]*\].*?\[\/quote\]/is', '', $rawQuote);
    $rawQuote = trim(mb_substr($rawQuote, 0, 220, 'UTF-8'));
    $prefill = '[quote=' . $qPost['author_name'] . ']' . $rawQuote . "[/quote]\n";
  }
} elseif ($prefill === '' && isset($_GET['reply_to'])) {
  $targetUser = $core->getUser((int)$_GET['reply_to'], null, false);
  if ($targetUser) {
    $prefill = '@id' . $targetUser['id'] . ', ';
  }
}
