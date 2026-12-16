<?php
$clubModel = new \core\Club();
$myId = (int)($core->user['id'] ?? 0);

$petId = (int)($_GET['pet_id'] ?? $_GET['id'] ?? 0);
if ($petId <= 0) {
  header('Location: /club');
  exit;
}

$myClub = $clubModel->getUserClub($myId);
if (!$myClub) {
  header('Location: /club');
  exit;
}

$myRole = (int)$myClub['user_role'];
if ($myRole < \core\Club::ROLE_CURATOR) {
  header('Location: /club?id=' . $myClub['id']);
  exit;
}

$targetUser = $core->getUser($petId);
if (!$targetUser) {
  header('Location: /club?id=' . $myClub['id']);
  exit;
}

$targetMember = $clubModel->getMember((int)$myClub['id'], $petId);
if (!$targetMember) {
  header('Location: /view_profile?pet_id=' . $petId);
  exit;
}

$targetRole = (int)$targetMember['role'];
$targetRankId = \core\Club::$roleToRank[$targetRole] ?? 6;
$targetRoleName = \core\Club::$roleNames[$targetRole] ?? 'Новичок';

$page_title = 'Назначить';
$isBanned = $core->isBanned();
$error = $_SESSION['assign_error'] ?? null;
unset($_SESSION['assign_error']);
$success = $_SESSION['assign_success'] ?? null;
unset($_SESSION['assign_success']);
