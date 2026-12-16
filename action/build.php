<?php
$clubModel = new \core\Club();
$myId = (int)($core->user['id'] ?? 0);

$clubId = isset($_GET['club_id']) ? (int)$_GET['club_id'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);
$club = $clubId ? $clubModel->getClub($clubId) : $clubModel->getUserClub($myId);

if (!$club) {
  header('Location: /club');
  exit;
}

$type = isset($_GET['type']) ? (int)$_GET['type'] : 1;
if ($type < 1 || $type > 6) $type = 1;

$page_title = 'Постройки';
$builds = $clubModel->getBuilds($club);
$b = $builds[$type];

$isBanned = $core->isBanned();
$member = $clubModel->getMember((int)$club['id'], $myId);
$isClubMember = (bool)$member;
$canUpgrade = !$isBanned && $member && ((int)$member['role'] >= \core\Club::ROLE_DEPUTY);

$error = $_SESSION['build_error'] ?? null;
unset($_SESSION['build_error']);
$success = $_SESSION['build_success'] ?? null;
unset($_SESSION['build_success']);
