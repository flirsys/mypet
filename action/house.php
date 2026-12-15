<?php
[$user, $_my] = $core->resolveTargetUser($_GET['id'] ?? null);
$g_shop = $core->getAllG($user, 'shop') ?: [];
$all_level = $core->getHouseLevel($g_shop);
$stars = max(0, floor(($all_level / 120) * 10));
$rating = $stars / 2;

// Legacy direct ?up=N redirects cleanly into /house_list PRG handler
if ($_my && isset($_GET['up'])) {
  $up = min(max(1, (int)$_GET['up']), 12);
  header('Location: /house_list?up=' . $up);
  exit;
}

$houseTitles = [
  0 => 'Простой домик',
  1 => 'Простой домик',
  2 => 'Уютный домик',
  3 => 'Хороший домик',
  4 => 'Богатый домик',
  5 => 'Роскошный дом',
];
$houseTitle = $houseTitles[min(5, (int)floor($rating))] ?? 'Простой домик';
$page_title = 'Мой домик';

$rooms = [];
for ($i = 1; $i <= 12; $i++) {
  $lvl = (int)($g_shop['h' . $i] ?? 0);
  $rooms[$i] = [
    'lvl'  => $lvl,
    'icon' => $lvl <= 3 ? 1 : ($lvl <= 6 ? 2 : 3),
  ];
}
