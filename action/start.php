<?php
  $id = isset($_COOKIE['id']) && $_COOKIE['id'] != "" ? $_COOKIE['id'] : false;
  $pass = isset($_COOKIE['password']) && $_COOKIE['password'] != "" ? $_COOKIE['password'] : false;

  if ($core->user && $core->user['pet'] !== null) {
    header('Location: /home');
    exit;
  }

  if (!$core->user) {
    $new = $core->register();
    \core\Security::setAuthCookie('token', (string)$new[0], time() + 86400 * 365, '/');
    \core\Security::setAuthCookie('id', (string)$new[1], time() + 86400 * 365, '/');
    header('Location: /start');
    exit;
  }

  if ($core->user && $core->user['pet'] === null) {
    $type = isset($_GET['type']) ? (int)$_GET['type'] : false;
    if ($type !== false) {
      $pet = in_array($type, [0, 12, 13], true) ? $type : 1;
      $core->set($core->user['id'], 'pet', $pet);
      $core->setG($core->user, 'pets', $pet, true);
      $core->setG($core->user, 'acts', 'a_cup', 1);
      header('Location: /home');
      exit;
    }
  }