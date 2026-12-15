<?php
$clubModel = new \core\Club();
$myId = (int)($core->user['id'] ?? 0);
$petId = (int)($_GET['pet_id'] ?? 0);

if ($myId <= 0 || $petId <= 0) {
  header('Location: /club');
  exit;
}

$myClub = $clubModel->getUserClub($myId);
if (!$myClub) {
  header('Location: /club');
  exit;
}

$res = $clubModel->kickMember((int)$myClub['id'], $myId, $petId);
if (is_array($res) && !empty($res['success'])) {
  $_SESSION['club_msg'] = 'Игрок исключен из клуба.';
  header('Location: /club?id=' . $myClub['id']);
  exit;
} else {
  $_SESSION['assign_error'] = is_string($res) ? $res : 'Ошибка при исключении игрока.';
  header('Location: /assign?pet_id=' . $petId);
  exit;
}
