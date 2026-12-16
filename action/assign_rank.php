<?php
$clubModel = new \core\Club();
$myId = (int)($core->user['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: /club');
  exit;
}

$petId = (int)($_POST['user_id'] ?? $_POST['pet_id'] ?? 0);
$rankId = (int)($_POST['rank'] ?? $_POST['rank_id'] ?? 0);

if ($myId <= 0 || $petId <= 0 || $rankId <= 0) {
  header('Location: /club');
  exit;
}

if ($core->isBanned()) {
  $_SESSION['assign_error'] = $core->getBanMessage();
  header('Location: /assign?pet_id=' . $petId);
  exit;
}

if (!\core\Security::verifyCsrfToken()) {
  $_SESSION['assign_error'] = 'Недействительный токен запроса.';
  header('Location: /assign?pet_id=' . $petId);
  exit;
}

$myClub = $clubModel->getUserClub($myId);
if (!$myClub) {
  header('Location: /club');
  exit;
}

$res = $clubModel->setMemberRank((int)$myClub['id'], $myId, $petId, $rankId);
if (is_array($res) && !empty($res['success'])) {
  $_SESSION['assign_success'] = 'Звание успешно изменено.';
} else {
  $_SESSION['assign_error'] = is_string($res) ? $res : 'Ошибка при изменении звания.';
}

header('Location: /assign?pet_id=' . $petId);
exit;
