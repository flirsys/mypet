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
$error = false;

if (isset($_POST['confirm']) || (isset($_GET['confirm']) && $_GET['confirm'] == '1')) {
  $res = $clubModel->leaveClub((int)$club['id'], $myId);
  if (is_array($res) && !empty($res['success'])) {
    header('Location: /club');
    exit;
  } else {
    $error = is_string($res) ? $res : 'Ошибка при выходе из клуба.';
  }
}
