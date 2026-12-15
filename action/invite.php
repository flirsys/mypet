<?php
$clubModel = new \core\Club();
$myId = (int)($core->user['id'] ?? 0);
$petId = (int)($_GET['pet_id'] ?? 0);
$back = (int)($_GET['back'] ?? 0);

if ($myId <= 0 || $petId <= 0) {
  header('Location: /online');
  exit;
}

$myClub = $clubModel->getUserClub($myId);
if (!$myClub || (int)$myClub['user_role'] < \core\Club::ROLE_CURATOR) {
  header('Location: /online');
  exit;
}

$res = $clubModel->invitePlayer((int)$myClub['id'], $myId, $petId);
if (is_array($res) && !empty($res['success'])) {
  $target = $core->getUser($petId);
  $targetName = $target ? $target['name'] : 'Игроку';
  $_SESSION['online_msg'] = "Приглашение в клуб успешно отправлено {$targetName}!";
} else {
  $_SESSION['online_msg'] = is_string($res) ? $res : 'Не удалось отправить приглашение.';
}

$redir = '/online?club=true' . ($back ? '&club_back=' . $back : '');
header('Location: ' . $redir);
exit;
