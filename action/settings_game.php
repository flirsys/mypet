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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle']) && in_array($_POST['toggle'], $allowedKeys, true)) {
  if (!\core\Security::verifyCsrfToken()) {
    $_SESSION['flash_err'] = 'Недействительный токен запроса.';
  } else {
    $key = (string)$_POST['toggle'];
    $newVal = empty($curSettings[$key]) ? 1 : 0;
    $core->setG($core->user, 'settings', $key, $newVal);
    $_SESSION['flash_ok'] = 'Настройки игры обновлены.';
  }
  header('Location: /settings_game');
  exit;
}
