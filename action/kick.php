<?php
$clubModel = new \core\Club();
$myId = (int)($core->user['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: /club');
  exit;
}

$petId = (int)($_POST['user_id'] ?? $_POST['pet_id'] ?? 0);
if ($myId <= 0 || $petId <= 0) {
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

$res = $clubModel->kickMember((int)$myClub['id'], $myId, $petId);
if (is_array($res) && !empty($res['success'])) {
  $_SESSION['club_notice'] = 'Игрок исключён из клуба.';
  header('Location: /club?id=' . $myClub['id']);
  exit;
} else {
  $_SESSION['assign_error'] = is_string($res) ? $res : 'Ошибка при исключении игрока.';
  header('Location: /assign?pet_id=' . $petId);
  exit;
}
