<?php
$forumModel = new \core\Forum();
$myId = (int)($core->user['id'] ?? 0);

$forum_id = isset($_REQUEST['section']) ? (int)$_REQUEST['section'] : (isset($_REQUEST['forum_id']) ? (int)$_REQUEST['forum_id'] : (isset($_REQUEST['category_id']) ? (int)$_REQUEST['category_id'] : 1));
$clubId = isset($_REQUEST['club_id']) ? (int)$_REQUEST['club_id'] : 0;
$withPoll = !empty($_REQUEST['vote']) || !empty($_REQUEST['poll']);

$isClubMember = false;
if ($clubId > 0) {
  $clubModel = new \core\Club();
  if (!$clubModel->getClub($clubId)) {
    header('Location: /club');
    exit;
  }
  $forum_id = max(1, min(3, $forum_id ?: 1));
  if (!$forumModel->canAccessClubSection($clubId, $forum_id, $myId)) {
    header('Location: /forum?club_id=' . $clubId);
    exit;
  }
  $isClubMember = (bool)$clubModel->getMember($clubId, $myId);
}

$catInfo = null;
$isNewsRestricted = false;
if ($clubId === 0) {
  $catInfo = $forum_id > 0 ? $forumModel->getCategory($forum_id) : null;
  if (!$catInfo) {
    header('Location: /forum');
    exit;
  }
  // Must be a leaf category (no subcategories)
  $subCats = $forumModel->getCategories($forum_id);
  if (!empty($subCats)) {
    header('Location: /forum?parent_id=' . $forum_id);
    exit;
  }
  // Category 1 ("Новости") restricted to admins/moderators (role > 0)
  if ($forum_id === 1 && (int)($core->user['role'] ?? 0) <= 0) {
    $isNewsRestricted = true;
  }
}

$backUrl = $clubId > 0
  ? ('/forum?club_id=' . $clubId . '&section=' . $forum_id)
  : ('/forum?parent_id=' . $forum_id);
$sectionTitle = $clubId > 0
  ? ('Форум клуба — ' . (\core\Forum::$clubSections[$forum_id] ?? 'Общее'))
  : ($catInfo['title'] ?? 'Создать тему');
$canCreate = !$isNewsRestricted && (($clubId > 0 && $isClubMember) || ((int)($core->user['level'] ?? 1) >= 10));
$page_title = $withPoll ? 'Создать опрос' : 'Создать тему';
$error = $isNewsRestricted ? 'Создавать темы в разделе «Новости» могут только администраторы.' : false;
$isPreview = false;
$thread_name = trim($_POST['thread_name'] ?? ($_POST['title'] ?? ''));
$thread_text = trim($_POST['thread_text'] ?? ($_POST['message_text'] ?? ''));

$poll_options = [];
if (isset($_POST['poll_options']) && is_array($_POST['poll_options'])) {
  $poll_options = $_POST['poll_options'];
} else {
  for ($v = 1; $v <= 5; $v++) {
    $poll_options[] = trim((string)($_POST['vote' . $v] ?? ''));
  }
}
$poll_question = trim($_POST['poll_question'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!\core\Security::verifyCsrfToken()) {
    $error = 'Недействительный токен запроса.';
  } elseif ($isNewsRestricted) {
    $error = 'Создавать темы в разделе «Новости» могут только администраторы.';
  } elseif (isset($_POST['preview'])) {
    $isPreview = true;
  } else {
    if (!empty($core->user['ban_time']) && (int)$core->user['ban_time'] > time()) {
      $error = 'Вы заблокированы до ' . $core->formatDate((int)$core->user['ban_time']);
    } elseif (!$canCreate) {
      $error = 'Создавать темы на форуме можно начиная с 10 уровня.';
    } elseif (empty($thread_name)) {
      $error = 'Укажите заголовок темы.';
    } elseif (empty($thread_text)) {
      $error = 'Укажите текст темы.';
    } else {
      $filledOpts = array_values(array_filter(array_map('trim', $poll_options), fn($x) => $x !== ''));
      $pollData = null;
      if ($withPoll || !empty($filledOpts)) {
        $q = $poll_question !== '' ? $poll_question : $thread_name;
        $pollData = ['question' => $q, 'options' => $filledOpts];
      }
      $res = $forumModel->createThread($forum_id, $myId, $thread_name, $thread_text, $clubId, $pollData);
      if (is_array($res) && !empty($res['thread_id'])) {
        header('Location: /thread?id=' . $res['thread_id']);
        exit;
      } else {
        $error = is_string($res) ? $res : 'Ошибка при создании темы.';
      }
    }
  }
}
