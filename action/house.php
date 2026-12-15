<?php
[$user, $_my] = $core->resolveTargetUser($_GET['id'] ?? null);
if ($_my) {
  $reqLevel = \core\Core::getLevelGate('house');
  if ((int)($core->user['level'] ?? 1) < $reqLevel) {
    $_SESSION['flash_err'] = 'Домик доступен с ' . $reqLevel . ' уровня.';
    header('Location: /');
    exit;
  }
}

$g_shop = $core->getAllG($user, 'shop') ?: [];
$all_level = $core->getHouseLevel($g_shop);
$houseInfo = \core\Core::getHouseInfo($all_level);
$stars = $houseInfo['half_stars'];
$rating = $houseInfo['rating'];
$houseTitle = $houseInfo['name'];
$page_title = 'Мой домик';

$rooms = [];
for ($i = 1; $i <= 12; $i++) {
  $lvl = (int)($g_shop['h' . $i] ?? 0);
  $rooms[$i] = [
    'lvl'  => $lvl,
    'icon' => $lvl <= 3 ? 1 : ($lvl <= 6 ? 2 : 3),
  ];
}
