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

$isBanned = $core->isBanned();
$canModerate = !$isBanned && $forumModel->canModerateThread($core->user, $thread);
$canPost = !$isBanned && (($threadClubId > 0 && $isClubMemberForThread) || ((int)($core->user['level'] ?? 1) >= 10));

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
$editPostId = !$isBanned && isset($_GET['edit_post']) ? (int)$_GET['edit_post'] : 0;
$editPost = null;
if ($editPostId > 0) {
  $ep = $forumModel->getPost($editPostId);
  if ($ep && (int)$ep['thread_id'] === $threadId && ((int)$ep['author_id'] === $myId || $canModerate)) {
    $editPost = $ep;
  }
}

// Handle POST actions (reply, preview, poll vote, reaction, edit, delete, moderate)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if ($isBanned) {
    $error = $core->getBanMessage();
  } elseif (!\core\Security::verifyCsrfToken()) {
    $error = 'Недействительный токен запроса.';
  } else {
    $act = $_POST['forum_action'] ?? '';
    $clubBackUrl = $threadClubId > 0
      ? ('/forum?club_id=' . $threadClubId . '&section=' . $threadClubSection)
      : ('/forum?parent_id=' . (int)$thread['category_id']);

    if (isset($_POST['delete_thread']) || ($act === 'moderate' && ($_POST['mod_cmd'] ?? '') === 'delete')) {
      if ($canModerate) {
        $forumModel->deleteThread($threadId, $myId);
        header('Location: ' . $clubBackUrl);
        exit;
      }
      $error = 'Нет прав на удаление темы.';
    } elseif (isset($_POST['toggle_pin']) || ($act === 'moderate' && ($_POST['mod_cmd'] ?? '') === 'pin')) {
      if ($canModerate) {
        $forumModel->togglePin($threadId);
        header('Location: /thread?id=' . $threadId . '&page=' . $page_num);
        exit;
      }
      $error = 'Нет прав на закрепление темы.';
    } elseif (isset($_POST['toggle_lock']) || ($act === 'moderate' && ($_POST['mod_cmd'] ?? '') === 'close')) {
      if ($canModerate) {
        $forumModel->toggleClose($threadId);
        header('Location: /thread?id=' . $threadId . '&page=' . $page_num);
        exit;
      }
      $error = 'Нет прав на закрытие темы.';
    } elseif (isset($_POST['vote_poll']) || ($act === 'vote' && isset($_POST['poll_id']))) {
      $pollId = isset($_POST['vote_poll']) ? (int)$_POST['vote_poll'] : (int)$_POST['poll_id'];
      $optIdx = isset($_POST['option_id']) ? (int)$_POST['option_id'] : (int)($_POST['option_index'] ?? -1);
      $threadPoll = $forumModel->getPoll($threadId, $myId);
      if (!$threadPoll || (int)$threadPoll['id'] !== $pollId) {
        $error = 'Опрос не принадлежит этой теме.';
      } else {
        $res = $forumModel->votePoll($pollId, $myId, $optIdx, $threadId);
        if (is_string($res)) {
          $error = $res;
        } else {
          header('Location: /thread?id=' . $threadId . '&page=' . $page_num);
          exit;
        }
      }
    } elseif (isset($_POST['react_post']) || ($act === 'react' && isset($_POST['post_id']))) {
      $postId = isset($_POST['react_post']) ? (int)$_POST['react_post'] : (int)$_POST['post_id'];
      $targetPost = $forumModel->getPost($postId);
      if (!$targetPost || (int)$targetPost['thread_id'] !== $threadId) {
        $error = 'Сообщение не принадлежит этой теме.';
      } else {
        $forumModel->toggleReaction($postId, $myId, $threadId);
        header('Location: /thread?id=' . $threadId . '&page=' . $page_num);
        exit;
      }
    } elseif ($act === 'edit_post' && isset($_POST['post_id'], $_POST['edit_text'])) {
      $postId = (int)$_POST['post_id'];
      $targetPost = $forumModel->getPost($postId);
      if (!$targetPost || (int)$targetPost['thread_id'] !== $threadId) {
        $error = 'Сообщение не принадлежит этой теме.';
      } else {
        $res = $forumModel->editPost($postId, $myId, $_POST['edit_text'], $canModerate, $threadId);
        if (is_string($res)) {
          $error = $res;
        } else {
          header('Location: /thread?id=' . $threadId . '&page=' . $page_num);
          exit;
        }
      }
    } elseif (isset($_POST['delete_post']) || ($act === 'delete_post' && isset($_POST['post_id']))) {
      $postId = isset($_POST['delete_post']) ? (int)$_POST['delete_post'] : (int)$_POST['post_id'];
      $targetPost = $forumModel->getPost($postId);
      if (!$targetPost || (int)$targetPost['thread_id'] !== $threadId) {
        $error = 'Сообщение не принадлежит этой теме.';
      } else {
        $res = $forumModel->deletePost($postId, $myId, $canModerate, $threadId);
        if (is_string($res)) {
          $error = $res;
        } else {
          header('Location: /thread?id=' . $threadId . '&page=' . $page_num);
          exit;
        }
      }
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
            header('Location: /thread?id=' . $threadId . '&page=' . $targetPage);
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
if (!$isBanned && $prefill === '' && isset($_GET['quote_post'])) {
  $qPost = $forumModel->getPost((int)$_GET['quote_post']);
  if ($qPost && (int)$qPost['thread_id'] === $threadId) {
    $rawQuote = html_entity_decode($qPost['text'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $rawQuote = preg_replace('/\[quote[^\]]*\].*?\[\/quote\]/is', '', $rawQuote);
    $rawQuote = trim(mb_substr($rawQuote, 0, 220, 'UTF-8'));
    $prefill = '[quote=' . $qPost['author_name'] . ']' . $rawQuote . "[/quote]\n";
  }
} elseif (!$isBanned && $prefill === '' && isset($_GET['reply_to'])) {
  $targetUser = $core->getUser((int)$_GET['reply_to'], null, false);
  if ($targetUser) {
    $prefill = '@id' . $targetUser['id'] . ', ';
  }
}
