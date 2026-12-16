<?php
$chat = new core\Chat();
$sb = new core\SpamBlocker();
$id = (int)$core->user['id'];

$clubId = isset($_GET['club_id']) ? (int)$_GET['club_id'] : (isset($_GET['id']) ? (int)$_GET['id'] : (int)($_POST['club_id'] ?? 0));
$club = null;
$isClubChat = false;

if ($clubId > 0) {
  $clubModel = new \core\Club();
  $club = $clubModel->getClub($clubId);
  $member = $club ? $clubModel->getMember($clubId, $id) : null;
  if (!$club || !$member) {
    header('Location: /club' . ($clubId > 0 ? '?id=' . $clubId : ''));
    exit;
  }
  $isClubChat = true;
  $page_title = 'Чат клуба «' . $club['name'] . '»';
  $core->setG($core->user, 'settings', 'club_chat_read', time());
} else {
  $page_title = 'Игровой чат';
}

$page_num = max(1, (int)($_GET['page'] ?? 1));
$maxpage = $chat->getTotalPages(14, $clubId);
$page_num = min($page_num, $maxpage);

$to = $_GET['to'] ?? null;
$to_user = null;
if ($to !== null) {
  $u_to = $core->getUser((int)$to, null, false);
  if ($u_to) {
    $to_user = $u_to;
  }
}

$isBanned = $core->isBanned();
$canPost = !$isBanned && ($isClubChat || ((int)$core->user['level'] >= 13));
$chatBaseUrl = $isClubChat ? ('/chat?id=' . $clubId) : '/chat';
$error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message_text'])) {
  if ($isBanned) {
    $error = $core->getBanMessage();
  } elseif (!$canPost) {
    $error = 'Писать в общий чат можно начиная с 13 уровня.';
  } elseif (!\core\Security::verifyCsrfToken()) {
    $error = 'Недействительный токен запроса.';
  } else {
    $text = $_POST['message_text'] ?? '';
    $block = !$isClubChat && $sb->handleMessage((string)$id, $text);
    if ($block) {
      $time = time() + 60 * 60 * 2;
      $core->set($id, 'ban_time', $time);
      $mess->send(0, $id, 'Вы были заблокированы за флуд в чате до ' . $core->formatDate($time));
      $chat->send(0, 'Игрок @id' . $id . ' был заблокирован за флуд до ' . $core->formatDate($time), -1, 0);
      header('Location: ' . $chatBaseUrl);
      exit;
    } else {
      $for = $to_user ? (int)$to_user['id'] : null;
      $res = $chat->send($id, $text, $for, $clubId);
      if ($res === false) {
        header('Location: ' . $chatBaseUrl);
        exit;
      }
      $error = $res;
    }
  }
}
