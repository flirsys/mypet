<?php
$clubModel = new \core\Club();
$myId = (int)($core->user['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: /online');
  exit;
}

$petId = (int)($_POST['user_id'] ?? $_POST['pet_id'] ?? 0);
$backRaw = (string)($_POST['back'] ?? '');
$isProfileBack = ($backRaw === 'profile' || !empty($_POST['back_profile']));
$backNum = $isProfileBack ? 0 : (int)$backRaw;

$fallbackRedir = $isProfileBack && $petId > 0
  ? ('/view_profile?pet_id=' . $petId)
  : ('/online?club=true' . ($backNum ? '&club_back=' . $backNum : ''));

if ($myId <= 0 || $petId <= 0) {
  header('Location: /online');
  exit;
}

if ($core->isBanned()) {
  if ($isProfileBack) {
    $_SESSION['flash_err'] = $core->getBanMessage();
  } else {
    $_SESSION['online_msg'] = $core->getBanMessage();
  }
  header('Location: ' . $fallbackRedir);
  exit;
}

if (!\core\Security::verifyCsrfToken()) {
  if ($isProfileBack) {
    $_SESSION['flash_err'] = 'Недействительный токен запроса.';
  } else {
    $_SESSION['online_msg'] = 'Недействительный токен запроса.';
  }
  header('Location: ' . $fallbackRedir);
  exit;
}

$myClub = $clubModel->getUserClub($myId);
if (!$myClub || (int)$myClub['user_role'] < \core\Club::ROLE_CURATOR) {
  header('Location: ' . $fallbackRedir);
  exit;
}

$res = $clubModel->invitePlayer((int)$myClub['id'], $myId, $petId);
if (is_array($res) && !empty($res['success'])) {
  $target = $core->getUser($petId);
  $targetName = $target ? $target['name'] : 'Игроку';
  $msg = "Приглашение в клуб успешно отправлено {$targetName}!";
  if ($isProfileBack) {
    $_SESSION['flash_ok'] = $msg;
  } else {
    $_SESSION['online_msg'] = $msg;
  }
} else {
  $errMsg = is_string($res) ? $res : 'Не удалось отправить приглашение.';
  if ($isProfileBack) {
    $_SESSION['flash_err'] = $errMsg;
  } else {
    $_SESSION['online_msg'] = $errMsg;
  }
}

header('Location: ' . $fallbackRedir);
exit;
