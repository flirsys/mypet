<?php
$reqLevel = \core\Core::getLevelGate('club');
if ((int)($core->user['level'] ?? 1) < $reqLevel) {
  $_SESSION['flash_err'] = 'Клубы доступны с ' . $reqLevel . ' уровня.';
  header('Location: /');
  exit;
}

$clubModel = new \core\Club();
$myId = (int)($core->user['id'] ?? 0);

$requestedId = isset($_GET['id']) ? (int)$_GET['id'] : null;
$userClub = $clubModel->getUserClub($myId);

if ($requestedId) {
  $club = $clubModel->getClub($requestedId);
} else {
  $club = $userClub;
}

$page_num = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;

$clubNotice = $_SESSION['club_notice'] ?? null;
unset($_SESSION['club_notice']);

$isBanned = $core->isBanned();
// Handle invite accept / decline ONLY via POST + CSRF
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['accept_invite']) || isset($_POST['decline_invite']))) {
  if ($isBanned) {
    $_SESSION['flash_err'] = $core->getBanMessage();
    header('Location: /club' . ($club ? '?id=' . (int)$club['id'] : ''));
    exit;
  }
  if (!\core\Security::verifyCsrfToken()) {
    $_SESSION['club_notice'] = 'Недействительный токен запроса.';
    header('Location: /club' . ($club ? '?id=' . (int)$club['id'] : ''));
    exit;
  }

  if (isset($_POST['accept_invite']) && !$userClub) {
    $invClubId = (int)$_POST['accept_invite'];
    $invClub = $clubModel->getClub($invClubId);
    if ($invClub) {
      $res = $clubModel->acceptInvite($invClubId, $myId);
      $_SESSION['club_notice'] = (is_array($res) && !empty($res['success']))
        ? 'Вы вступили в клуб «' . $invClub['name'] . '»!'
        : (is_string($res) ? $res : 'Не удалось принять приглашение.');
      header('Location: /club?id=' . $invClubId);
      exit;
    }
  } elseif (isset($_POST['decline_invite']) && !$userClub) {
    $invClubId = (int)$_POST['decline_invite'];
    $stmtDec = $clubModel->db->prepare("DELETE FROM club_invites WHERE club_id = :cid AND user_id = :uid");
    $stmtDec->execute([':cid' => $invClubId, ':uid' => $myId]);
    $_SESSION['club_notice'] = 'Приглашение в клуб отклонено.';
  }
  header('Location: /club');
  exit;
}

$hasInviteHere = false;
$pendingInvites = [];

if ($club) {
  $page_title = 'Клуб ' . $club['name'];
  $totalMembers = $clubModel->getMembersCount((int)$club['id']);
  $maxMembers = $clubModel->getMaxMembers((int)$club['level']);
  $members = $clubModel->getMembers((int)$club['id'], $page_num, $perPage);
  $maxPage = max(1, (int)ceil($totalMembers / $perPage));

  $expNeeded = $clubModel->getExpForLevel((int)$club['level']);
  $expPct = min(100, (int)round(($club['exp'] / max(1, $expNeeded)) * 100));

  $builds = $clubModel->getBuilds($club);
  $totalBuildLvl = 0;
  foreach ($builds as $b) {
    $totalBuildLvl += $b['level'];
  }

  $isMember = false;
  $myRole = -1;
  $hasUnreadClubChat = false;
  $pendingRequestsCount = 0;

  if ($userClub && (int)$userClub['id'] === (int)$club['id']) {
    $isMember = true;
    $myRole = (int)$userClub['user_role'];
    $lastChatRead = (int)($core->getG($core->user, 'settings', 'club_chat_read') ?: 0);
    $hasUnreadClubChat = $clubModel->hasUnreadClubChat((int)$club['id'], $lastChatRead);
    if ($myRole >= \core\Club::ROLE_CURATOR) {
      $pendingRequestsCount = $clubModel->getPendingRequestsCount((int)$club['id']);
    }
  } elseif (!$userClub) {
    $stmtInv = $clubModel->db->prepare("SELECT 1 FROM club_invites WHERE club_id = :cid AND user_id = :uid LIMIT 1");
    $stmtInv->execute([':cid' => (int)$club['id'], ':uid' => $myId]);
    $hasInviteHere = (bool)$stmtInv->fetchColumn();
  }
} else {
  $page_title = 'О клубах';
  $stmtTop = $clubModel->db->prepare("SELECT * FROM clubs ORDER BY level DESC, exp DESC LIMIT 5");
  $stmtTop->execute();
  $popularClubs = $stmtTop->fetchAll(\PDO::FETCH_ASSOC);

  // Load incoming club invites for player without a club
  $stmtInvs = $clubModel->db->prepare("
    SELECT ci.club_id, ci.created_at, c.name AS club_name, c.level AS club_level, u.name AS inviter_name
    FROM club_invites ci
    JOIN clubs c ON ci.club_id = c.id
    LEFT JOIN users u ON ci.inviter_id = u.id
    WHERE ci.user_id = :uid
    ORDER BY ci.created_at DESC
  ");
  $stmtInvs->execute([':uid' => $myId]);
  $pendingInvites = $stmtInvs->fetchAll(\PDO::FETCH_ASSOC);
}
