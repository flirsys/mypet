<?php
$page_title = 'Настройки игры';
$allowedKeys = ['bottom_list', 'swap_acts', 'club_invites', 'show_online'];
$defaults = [
  'bottom_list'  => 0,
  'swap_acts'    => 0,
  'club_invites' => 1,
  'show_online'  => 1,
];

$curSettings = array_merge($defaults, $core->getAllG($core->user, 'settings') ?: []);

if (isset($_GET['toggle']) && in_array($_GET['toggle'], $allowedKeys, true)) {
  $key = $_GET['toggle'];
  $newVal = empty($curSettings[$key]) ? 1 : 0;
  $core->setG($core->user, 'settings', $key, $newVal);
  header('Location: /settings_game');
  exit;
}
