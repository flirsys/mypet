<?php
  include DIR . '/icl/avatars.php';

  $g_pets = $core->getAllG($core->user, 'pets') ?: [];

  $page_num = isset($_GET['page']) ? (int)$_GET['page'] : 1;
  $page_num = $page_num > 0 ? min(2, $page_num) : 1;

  $copp_ava_list = array_slice($ava_list, 9 * ($page_num - 1), 9 * $page_num);

  $flashErr = \core\Core::getFlash('avatars');
  if ($flashErr !== null) {
    $error = $flashErr;
  }

  if (isset($_GET['buy'])) {
    $buyId = (int)$_GET['buy'];
    if (!array_key_exists($buyId, $ava_list)) {
      \core\Core::setFlash('avatars', 'Нету такого питомца');
    } elseif (array_key_exists($buyId, $g_pets)) {
      \core\Core::setFlash('avatars', 'У вас уже есть этот питомец');
    } elseif (!$core->spend((int)$core->user['id'], 'coin', 500)) {
      \core\Core::setFlash('avatars', max(1, 500 - (int)$core->user['coin']));
    } else {
      $core->setG($core->user, 'pets', $buyId, true);
    }
    header('Location: /avatars?page=' . $page_num);
    exit;
  } elseif (isset($_GET['set'])) {
    $setId = (int)$_GET['set'];
    if (!array_key_exists($setId, $g_pets)) {
      \core\Core::setFlash('avatars', 'У вас нет такого питомца');
    } else {
      $core->set($core->user['id'], 'pet', $setId);
    }
    header('Location: /avatars?page=' . $page_num);
    exit;
  }
