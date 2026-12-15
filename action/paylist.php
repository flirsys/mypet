<?php
  $type = isset($_GET['type']) ? $_GET['type'] : false;
  $flashErr = \core\Core::getFlash('paylist');
  if ($flashErr !== null) {
    $error = $flashErr;
  }

  if ($type === 'heart') {
    $name = 'Покупка сердечек';
    $type = 'heart';
    $back = 'paylist';
    if (isset($_GET['buy'])) {
      switch ((int)$_GET['buy']) {
        case 4:
          $buy = 500000;
          $price = 1000;
          break;
        case 3:
          $buy = 50000;
          $price = 100;
          break;
        case 2:
          $buy = 5000;
          $price = 10;
          break;
        case 1:
        default:
          $buy = 500;
          $price = 1;
          break;
      }
      if ($core->spend((int)$core->user['id'], 'coin', (int)$price)) {
        $core->add($core->user['id'], 'heart', $buy);
      } else {
        \core\Core::setFlash('paylist', 'Вам не хватает ' . max(1, $price - (int)$core->user['coin']) . ' монет');
      }
      header('Location: /paylist?type=heart');
      exit;
    }
  } elseif ($type === 'coin') {
    $show = new core\Show();
    $me_show = $show->getUser($core->user['id']);
    $name = 'Обменник';
    $type = 'coin';
    $back = 'paylist';
    $coins = ($me_show['final'] + 2) * ($me_show['type'] + 1);
    $rem_coins = $coins - $me_show['coin'];
    $price = $rem_coins * 500;
    if (isset($_GET['get'])) {
      if ($rem_coins > 0) {
        if ($core->spend((int)$core->user['id'], 'heart', (int)$price)) {
          $show->set($core->user['id'], 'coin', $coins);
          $core->add($core->user['id'], 'coin', $rem_coins);
        } else {
          \core\Core::setFlash('paylist', 'Вам не хватает ' . max(1, $price - (int)$core->user['heart']) . ' сердечек');
        }
      }
      header('Location: /paylist?type=coin');
      exit;
    }
  } else {
    $name = 'Выберите';
    $type = false;
    $back = '';
  }
