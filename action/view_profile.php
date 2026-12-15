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

// Medals
$userMedalLvl = (int)($g_shop['medal'] ?? 0);
$all_medal = $userMedalLvl;

// Cups
$userCupLvl = (int)($g_shop['cup'] ?? 0);
$all_cup = $userCupLvl;
$cupsExpanded = isset($_GET['cups']) && $_GET['cups'] == '1';

// House
$houseLevel = $core->getHouseLevel($g_shop);
$houseStars = max(0, min(5, (int)floor(($houseLevel / 120) * 5)));
$houseName = match(true) {
  $houseLevel >= 120 => 'Королевский замок',
  $houseLevel >= 90  => 'Элитный особняк',
  $houseLevel >= 60  => 'Красивый коттедж',
  $houseLevel >= 30  => 'Уютный дом',
  default            => 'Простой домик'
};

// Club info
$club = $clubModel->getUserClub($userId);
$canAssign = false;
$daysInClub = 0;
$loyalty = 100;
if ($club) {
  $daysInClub = max(1, (int)floor((time() - (int)($club['joined_at'] ?? time())) / 86400));
  $loyalty = min(150, 100 + (int)floor($daysInClub / 10));
  $myClub = $clubModel->getUserClub($myId);
  if ($myClub && (int)$myClub['id'] === (int)$club['id']) {
    $myRole = (int)$myClub['user_role'];
    $targetRole = (int)$club['user_role'];
    if ($myRole >= \core\Club::ROLE_CURATOR && ($myRole > $targetRole || $myRole === \core\Club::ROLE_DIRECTOR) && $myId !== $userId) {
      $canAssign = true;
    }
  }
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

if (isset($_GET['toggle_ignore']) && $userId > 0 && $myId > 0 && $myId !== $userId) {
  \core\Ignore::toggleIgnore($myId, $userId);
  header('Location: /view_profile?pet_id=' . $userId);
  exit;
}
$isIgnored = ($myId > 0 && $myId !== $userId) ? \core\Ignore::isIgnored($myId, $userId) : false;
$myFriends = $core->getAllG($core->user, 'friends') ?: [];
$isFriend = isset($myFriends[$userId]) || in_array($userId, array_map('intval', array_keys($myFriends)), true);
$totalGearUp = 0;
for ($gu = 1; $gu <= 6; $gu++) $totalGearUp += (int)($g_shop['c' . $gu . '_up'] ?? 0);
$isOnline = (time() - (int)($user['online_time'] ?? 0)) < 300;
