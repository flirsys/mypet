<?php
$clubModel = new \core\Club();
$myId = (int)($core->user['id'] ?? 0);

$requestedId = isset($_GET['id']) ? (int)$_GET['id'] : null;

if ($requestedId) {
  $club = $clubModel->getClub($requestedId);
} else {
  $myClub = $clubModel->getUserClub($myId);
  $club = $myClub;
}

$page_num = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;

if ($club) {
  $page_title = 'Клуб ' . htmlspecialchars($club['name']);
  $totalMembers = $clubModel->getMembersCount($club['id']);
  $maxMembers = $clubModel->getMaxMembers((int)$club['level']);
  $members = $clubModel->getMembers($club['id'], $page_num, $perPage);
  $maxPage = (int)ceil($totalMembers / $perPage);

  $expNeeded = $clubModel->getExpForLevel((int)$club['level']);
  $expPct = min(100, (int)round(($club['exp'] / max(1, $expNeeded)) * 100));

  $builds = $clubModel->getBuilds($club);
  $totalBuildLvl = 0;
  foreach ($builds as $b) {
    $totalBuildLvl += $b['level'];
  }

  $clubNotice = $_SESSION['club_notice'] ?? null;
  unset($_SESSION['club_notice']);

  // Check if current user is member of this club
  $isMember = false;
  $myRole = -1;
  $hasUnreadClubChat = false;
  $pendingRequestsCount = 0;
  $userClub = $clubModel->getUserClub($myId);
  if ($userClub && (int)$userClub['id'] === (int)$club['id']) {
    $isMember = true;
    $myRole = (int)$userClub['user_role'];
    $lastChatRead = (int)($core->getG($core->user, 'settings', 'club_chat_read') ?: 0);
    $hasUnreadClubChat = $clubModel->hasUnreadClubChat((int)$club['id'], $lastChatRead);
    if ($myRole >= \core\Club::ROLE_CURATOR) {
      $pendingRequestsCount = $clubModel->getPendingRequestsCount((int)$club['id']);
    }
  }

  // Join club action
  if (isset($_GET['join']) && !$userClub && $core->user['level'] >= 5) {
    if ($totalMembers < $maxMembers) {
      $stmtJoin = $clubModel->db->prepare("
        INSERT INTO club_members (club_id, user_id, role, exp_contributed, joined_at)
        VALUES (?, ?, 0, 0, ?)
      ");
      $stmtJoin->execute([$club['id'], $myId, time()]);
      $clubModel->addHistory($club['id'], "Игрок {$core->user['name']} вступил в клуб!");
      header('Location: /club?id=' . $club['id']);
      exit;
    }
  }

  // Accept invite action
  if (isset($_GET['accept_invite']) && !$userClub) {
    $clubModel->acceptInvite((int)$club['id'], $myId);
    header('Location: /club?id=' . $club['id']);
    exit;
  }

  // Leave club action
  if (isset($_GET['leave']) && $isMember && $myRole < \core\Club::ROLE_DIRECTOR) {
    $stmtLeave = $clubModel->db->prepare("DELETE FROM club_members WHERE club_id = ? AND user_id = ?");
    $stmtLeave->execute([$club['id'], $myId]);
    $clubModel->addHistory($club['id'], "Игрок {$core->user['name']} покинул клуб.");
    header('Location: /club');
    exit;
  }
} else {
  $page_title = 'О клубах';
  // List top clubs for prospective members
  $stmtTop = $clubModel->db->prepare("SELECT * FROM clubs ORDER BY level DESC, exp DESC LIMIT 5");
  $stmtTop->execute();
  $popularClubs = $stmtTop->fetchAll(\PDO::FETCH_ASSOC);
}
