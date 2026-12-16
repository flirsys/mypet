<?php
$reqLevel = \core\Core::getLevelGate('club');
if ((int)($core->user['level'] ?? 1) < $reqLevel) {
  $_SESSION['flash_err'] = 'Клубы доступны с ' . $reqLevel . ' уровня.';
  header('Location: /');
  exit;
}

$clubModel = new \core\Club();
$myId = (int)($core->user['id'] ?? 0);

$page_title = 'Создание клуба';
$error = false;
$success = false;

// Check existing membership
if ($clubModel->getUserClub($myId)) {
  header('Location: /club');
  exit;
}

$isBanned = $core->isBanned();
if ($isBanned) {
  $error = $core->getBanMessage();
} elseif ($core->user['level'] < 10) {
  $error = 'Создавать клуб могут игроки от 10 уровня.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$error && !$isBanned) {
  if (!\core\Security::verifyCsrfToken()) {
    $error = 'Недействительный токен формы. Попробуйте еще раз.';
  } else {
    $name = trim($_POST['name'] ?? '');
    $about = trim($_POST['about'] ?? '');
    $res = $clubModel->createClub($myId, $name, $about);
    if (is_array($res) && !empty($res['success'])) {
      header('Location: /club?id=' . $res['club_id']);
      exit;
    } else {
      $error = is_string($res) ? $res : 'Ошибка создания клуба.';
    }
  }
}
