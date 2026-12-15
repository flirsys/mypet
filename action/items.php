<?php
  $chest = new core\Chest();
  $g_shop = $core->getAllG($core->user, 'shop') ?: [];
  include DIR . '/icl/sets.php';

  $c_ = $_GET['category'] ?? null;
  if (!$c_) {
    header('Location: /');
    exit;
  }

  $c_id = isset($_GET['id']) ? (int)$_GET['id'] : 1;
  $c_id = max(1, $c_id);
  if (!isset($sets_list[$c_id])) {
    header('Location: /');
    exit;
  }

  $name = '..';
  $flashErr = \core\Core::getFlash('items');
  if ($flashErr !== null) {
    $error = $flashErr;
  }

  if ($c_ === 'cloth') {
    $name = $sets_list[$c_id]['name'];
    if (isset($_GET['buy'])) {
      $itemSlot = (int)$_GET['buy'];
      if ($itemSlot >= 1 && $itemSlot <= 6) {
        $c = $sets_list[$c_id];
        if ($core->user['level'] < $c['level']) {
          \core\Core::setFlash('items', 'А уровень кто будет подымать?');
        } elseif (!$core->spend((int)$core->user['id'], 'coin', (int)$c['price'])) {
          \core\Core::setFlash('items', max(1, (int)$c['price'] - (int)$core->user['coin']));
        } else {
          $pet_item = (int)($g_shop['c' . $itemSlot] ?? 0);
          if ($pet_item > 0) {
            $chest->add($core->user['id'], 'c' . $itemSlot, $pet_item);
          }
          $core->setG($core->user, 'shop', 'c' . $itemSlot, $c_id);
          \core\Core::clearRuntimeCaches();
        }
      }
      header('Location: /items?category=' . $c_ . '&id=' . $c_id);
      exit;
    }
  } elseif ($c_ === 'food' || $c_ === 'play') {
    $isFood = ($c_ === 'food');
    $name = $isFood ? 'Магазин / Еда' : 'Магазин / Игры';
    include DIR . ($isFood ? '/icl/food.php' : '/icl/play.php');
    $list = $isFood ? $food_list : $play_list;
    $currentLvl = (int)$core->getG($core->user, 'shop', $c_);

    if ($isFood) {
      $u_food = $currentLvl;
      $my_food = $list[$u_food] ?? [];
      $my_food_s = $core->getFoodStats($u_food);
      if (isset($list[$u_food + 1])) {
        $new_food = $list[$u_food + 1];
        $new_food_s = $core->getFoodStats($u_food + 1);
      }
    } else {
      $u_play = $currentLvl;
      $my_play = $list[$u_play] ?? [];
      $my_play_s = $core->getPlayStats($u_play);
      if (isset($list[$u_play + 1])) {
        $new_play = $list[$u_play + 1];
        $new_play_s = $core->getPlayStats($u_play + 1);
      }
    }

    if (isset($_GET['buy'])) {
      $buyId = (int)$_GET['buy'];
      $stat = $isFood ? $core->getFoodStats($buyId) : $core->getPlayStats($buyId);
      if ($core->user['level'] < $stat['level']) {
        \core\Core::setFlash('items', 'А уровень кто будет подымать?');
      } elseif ($currentLvl >= $buyId || $buyId > 31) {
        \core\Core::setFlash('items', 'Ваша вещь лучше');
      } elseif ($buyId !== $currentLvl + 1) {
        \core\Core::setFlash('items', 'Покупайте по порядку! Сначала откройте уровень ' . ($currentLvl + 1) . '.');
      } elseif (!$core->spend((int)$core->user['id'], 'coin', (int)$stat['price'])) {
        \core\Core::setFlash('items', max(1, (int)$stat['price'] - (int)$core->user['coin']));
      } else {
        $core->setG($core->user, 'shop', $c_, $buyId);
        \core\Core::clearRuntimeCaches();
      }
      header('Location: /items?category=' . $c_);
      exit;
    }
  } elseif ($c_ === 'effect') {
    $name = 'Магазин / Бонусы';
    if (isset($_GET['buy'])) {
      if ($core->spend((int)$core->user['id'], 'coin', 50)) {
        $time = ($core->user['premium_time'] == 0 || $core->user['premium_time'] < time()) ? time() : (int)$core->user['premium_time'];
        $core->set($core->user['id'], 'premium_time', $time + 86400);
      } else {
        \core\Core::setFlash('items', max(1, 50 - (int)$core->user['coin']) . ' монет');
      }
      header('Location: /items?category=' . $c_);
      exit;
    }
  }
