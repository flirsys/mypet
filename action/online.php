<?php
$clubModel = new \core\Club();
$myId = (int)($core->user['id'] ?? 0);

$isClubOnly = isset($_GET['club']) && $_GET['club'] === 'true';
$clubBack = isset($_GET['club_back']) ? (int)$_GET['club_back'] : 0;

$isBanned = $core->isBanned();
$myClub = $clubModel->getUserClub($myId);
$canInvite = false;
if (!$isBanned && $myClub && (int)$myClub['user_role'] >= \core\Club::ROLE_CURATOR) {
  $canInvite = true;
  if (!$clubBack) {
    $clubBack = (int)$myClub['id'];
  }
}

$totalUsers = $core->getOnlineCount($isClubOnly);
$maxpage = max(1, (int)ceil($totalUsers / 15));
$page_num = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page_num = max(1, min($page_num, $maxpage));

$list = $core->getOnlineUsers($page_num, 15, $isClubOnly);

$page_title = 'Питомцы онлайн';
$msg = $_SESSION['online_msg'] ?? null;
unset($_SESSION['online_msg']);