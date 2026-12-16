<?php
include DIR . '/icl/sets.php';
include DIR . '/icl/cups.php';
include DIR . '/icl/medals.php';

$clubModel = new \core\Club();
$gifts = new \core\Gifts();
$chest = new \core\Chest();
$colEngine = new \core\Collection();

[$user, $_my] = $core->resolveTargetUser();
$myId = (int)($core->user['id'] ?? 0);
$userId = (int)$user['id'];

// Viewing own ID via /view_profile?pet_id=ME always opens native /profile
if ($_my || ($myId > 0 && $userId === $myId)) {
  header('Location: /profile');
  exit;
}

$page_title = 'Питомец — ' . $user['name'];

$g_shop = $core->getAllG($user, 'shop') ?: [];
$g_train = $core->getAllG($user, 'train') ?: [];
$g_bio = $core->getAllG($user, 'bio') ?: [];
$bio_me = trim((string)($g_bio['me'] ?? ''));
$hasAnketa = (
  $bio_me !== '' ||
  trim((string)($g_bio['name'] ?? '')) !== '' ||
  trim((string)($g_bio['gender'] ?? '')) !== '' ||
  trim((string)($g_bio['city'] ?? '')) !== '' ||
  trim((string)($g_bio['date'] ?? '')) !== '' ||
  trim((string)($g_bio['bio'] ?? '')) !== ''
);

// Gear items 1..6
$gearIcons = [];
for ($i = 1; $i <= 6; $i++) {
  $pet_c = (int)($g_shop['c' . $i] ?? 0);
  if ($pet_c > 0 && isset($sets_list[$pet_c][$i]['name'])) {
    $gearIcons[$i] = $sets_list[$pet_c][$i]['name'];
  } else {
    $gearIcons[$i] = 'empty';
  }
}

// Medals (exact claimed medal IDs, never 1..max)
$tm = new \core\TaskManager();
$claimedMedalIds = $tm->getClaimedMedalIds($userId);
$userMedalLvl = count($claimedMedalIds);
$all_medal = $userMedalLvl;

// Cups
$userCupLvl = (int)($g_shop['cup'] ?? 0);
$all_cup = $userCupLvl;
$cupsExpanded = isset($_GET['cups']) && $_GET['cups'] == '1';

// House (single source of truth via Core::getHouseInfo)
$houseLevel = $core->getHouseLevel($g_shop);
$houseInfo = \core\Core::getHouseInfo($houseLevel);
$houseStars = $houseInfo['stars'];
$houseName = $houseInfo['name'];

// Club info
$isBanned = $core->isBanned();
$club = $clubModel->getUserClub($userId);
$canAssign = false;
$canInviteToClub = false;
$daysInClub = 0;
$loyalty = 100;
$myClub = $clubModel->getUserClub($myId);
if ($club) {
  $daysInClub = $clubModel->getDaysInClub($club);
  $loyalty = $clubModel->getLoyalty($club);
  if (!$isBanned && $myClub && (int)$myClub['id'] === (int)$club['id']) {
    $myRole = (int)$myClub['user_role'];
    $targetRole = (int)$club['user_role'];
    if ($myRole >= \core\Club::ROLE_CURATOR && ($myRole > $targetRole || $myRole === \core\Club::ROLE_DIRECTOR) && $myId !== $userId) {
      $canAssign = true;
    }
  }
} elseif (!$isBanned && $myClub && (int)$myClub['user_role'] >= \core\Club::ROLE_CURATOR && $userId > 0 && $myId !== $userId) {
  $canInviteToClub = true;
}

// Days in game
$daysInGame = max(1, (int)floor((time() - (int)($user['reg_time'] ?? time())) / 86400));

// Title from cups
$showTitle = $cup_list[$userCupLvl]['ru'] ?? 'Новичок';

// Sub-counts
$all_train = ($g_train['cloth'] ?? 0) + ($g_train['accessory'] ?? 0) + ($g_train['style'] ?? 0) + ($g_train['glade'] ?? 0);
$all_gifts = $gifts->getTotalGift($userId);
$all_j = 0;
$all_f = 0;
for ($i = 1; $i <= 6; $i++) {
  $all_j += (int)($g_shop['j' . $i] ?? 0);
  $all_f += (int)($g_shop['f' . $i] ?? 0);
}
$all_assi = (int)($g_shop['a1'] ?? 0) + (int)($g_shop['a2'] ?? 0) + (int)($g_shop['a3'] ?? 0);
$foodPlayCount = (int)($g_shop['food'] ?? 1) + (int)($g_shop['play'] ?? 1);
$all_collections = $colEngine->getArtifactLevelsSum($userId);

// Toggle ignore ONLY via POST + CSRF
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_ignore']) && $userId > 0 && $myId > 0 && $myId !== $userId) {
  if ($isBanned) {
    $_SESSION['flash_err'] = $core->getBanMessage();
  } elseif (!\core\Security::verifyCsrfToken()) {
    $_SESSION['flash_err'] = 'Недействительный токен запроса.';
  } else {
    $nowIgnored = \core\Ignore::toggleIgnore($myId, $userId);
    $_SESSION['flash_ok'] = $nowIgnored
      ? 'Игрок добавлен в чёрный список.'
      : 'Игрок убран из чёрного списка.';
  }
  header('Location: /view_profile?pet_id=' . $userId);
  exit;
}

$isIgnored = ($myId > 0 && $myId !== $userId) ? \core\Ignore::isIgnored($myId, $userId) : false;

$isFriend = false;
if ($myId > 0 && $userId > 0 && $myId !== $userId) {
  $stmtFr = $core->db->prepare("SELECT 1 FROM user_friends WHERE user_id = :me AND friend_id = :fid LIMIT 1");
  $stmtFr->execute([':me' => $myId, ':fid' => $userId]);
  $isFriend = (bool)$stmtFr->fetchColumn();
}

$totalGearUp = 0;
for ($gu = 1; $gu <= 6; $gu++) $totalGearUp += (int)($g_shop['c' . $gu . '_up'] ?? 0);
$targetOnline = \core\Core::isUserOnline($user);
$isOnline = $targetOnline;
