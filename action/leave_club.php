<?php
$clubModel = new \core\Club();
$myId = (int)($core->user['id'] ?? 0);

$clubId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$club = $clubId ? $clubModel->getClub($clubId) : $clubModel->getUserClub($myId);

if (!$club) {
  header('Location: /club');
  exit;
}

$member = $clubModel->getMember((int)$club['id'], $myId);
if (!$member) {
  header('Location: /club');
  exit;
}

$page_title = 'Покинуть клуб';
$isBanned = $core->isBanned();
$error = $isBanned ? $core->getBanMessage() : false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm'])) {
  if ($isBanned) {
    $error = $core->getBanMessage();
  } elseif (!\core\Security::verifyCsrfToken()) {
    $error = 'Недействительный токен запроса.';
  } else {
    $res = $clubModel->leaveClub((int)$club['id'], $myId);
    if (is_array($res) && !empty($res['success'])) {
      $_SESSION['club_notice'] = 'Вы покинули клуб.';
      header('Location: /club');
      exit;
    } else {
      $error = is_string($res) ? $res : 'Ошибка при выходе из клуба.';
    }
  }
}
