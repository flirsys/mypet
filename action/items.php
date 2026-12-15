<?php
  $chest = new core\Chest();
  $uid = (int)$core->user['id'];
  $g_shop = $core->getAllG($core->user, 'shop') ?: [];
  include DIR . '/icl/sets.php';

  $c_ = $_POST['cat'] ?? $_GET['category'] ?? null;
  if (!$c_) {
    header('Location: /');
    exit;
  }

  $c_id = isset($_POST['set_id']) ? (int)$_POST['set_id'] : (isset($_GET['id']) ? (int)$_GET['id'] : 1);
  $c_id = max(1, $c_id);
  if (!isset($sets_list[$c_id])) {
    header('Location: /');
    exit;
  }

  $name = '..';
  // Leave $_SESSION['items_err'] and $_SESSION['flash_ok'] for pages/items.php to read & unset

  if ($c_ === 'cloth') {
    $name = $sets_list[$c_id]['name'];
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['buy_item']) || isset($_POST['slot']))) {
      if (!\core\Security::verifyCsrfToken()) {
        $_SESSION['items_err'] = 'Недействительный токен запроса.';
        header('Location: /items?category=cloth&id=' . $c_id);
        exit;
      }
      if (isset($_POST['slot'])) {
        $itemSlot = (int)$_POST['slot'];
        $targetSetId = isset($_POST['buy_item']) && isset($sets_list[(int)$_POST['buy_item']]) ? (int)$_POST['buy_item'] : $c_id;
      } else {
        $itemSlot = (int)$_POST['buy_item'];
        $targetSetId = $c_id;
      }

      if ($itemSlot >= 1 && $itemSlot <= 6 && isset($sets_list[$targetSetId])) {
        $c = $sets_list[$targetSetId];
        $reqLvl = (int)$c['level'];
        $price = (int)$c['price'];
        if ((int)$core->user['level'] < $reqLvl) {
          $_SESSION['items_err'] = 'Требуется ' . $reqLvl . ' уровень.';
        } else {
          $db = $core->db;
          $db->exec('BEGIN IMMEDIATE');
          try {
            $stmtU = $db->prepare("SELECT coin, shop FROM users WHERE id = :uid LIMIT 1");
            $stmtU->execute([':uid' => $uid]);
            $uRow = $stmtU->fetch(\PDO::FETCH_ASSOC);
            $curCoin = (int)($uRow['coin'] ?? 0);
            $shopArr = json_decode($uRow['shop'] ?: '{}', true) ?: [];
            $pet_item = (int)($shopArr['c' . $itemSlot] ?? 0);

            if ($pet_item >= $targetSetId) {
              $db->exec('ROLLBACK');
              $_SESSION['items_err'] = $pet_item === $targetSetId ? 'Эта вещь уже надета.' : 'На питомце уже надета более лучшая вещь.';
            } elseif ($curCoin < $price) {
              $need = max(1, $price - $curCoin);
              $db->exec('ROLLBACK');
              $_SESSION['items_err'] = 'Вам не хватает ' . $need . ' ' . \core\Core::numWord($need, 'монеты', 'монет', 'монет') . '.';
            } else {
              $shopArr['c' . $itemSlot] = $targetSetId;
              $newShopJson = json_encode($shopArr);
              $stmtUpd = $db->prepare("UPDATE users SET coin = coin - :p, shop = :shop WHERE id = :uid AND coin >= :p2");
              $stmtUpd->execute([':p' => $price, ':shop' => $newShopJson, ':uid' => $uid, ':p2' => $price]);
              if ($stmtUpd->rowCount() > 0) {
                if ($pet_item > 0) {
                  $db->prepare("INSERT INTO chest (`owner`, `type`, `item`, `time`) VALUES (:uid, :type, :item, :time)")
                    ->execute([':uid' => $uid, ':type' => 'c' . $itemSlot, ':item' => $pet_item, ':time' => time()]);
                }
                $db->exec('COMMIT');
                $core->user['shop'] = $newShopJson;
                \core\Core::clearRuntimeCaches();
                $_SESSION['flash_ok'] = 'Вещь «' . ($c[$itemSlot]['ru'] ?? 'Снаряжение') . '» куплена и надета!';
              } else {
                $db->exec('ROLLBACK');
                $_SESSION['items_err'] = 'Недостаточно монет для покупки.';
              }
            }
          } catch (\Throwable $e) {
            try { $db->exec('ROLLBACK'); } catch (\Throwable $_) {}
            $_SESSION['items_err'] = 'Ошибка при покупке вещи.';
          }
        }
      }
      header('Location: /items?category=cloth&id=' . $targetSetId);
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

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buy_item'])) {
      if (!\core\Security::verifyCsrfToken()) {
        $_SESSION['items_err'] = 'Недействительный токен запроса.';
        header('Location: /items?category=' . $c_);
        exit;
      }
      $buyId = (int)$_POST['buy_item'];
      $stat = $isFood ? $core->getFoodStats($buyId) : $core->getPlayStats($buyId);
      $reqLvl = (int)$stat['level'];
      $price = (int)$stat['price'];

      if ((int)$core->user['level'] < $reqLvl) {
        $_SESSION['items_err'] = 'Требуется ' . $reqLvl . ' уровень.';
      } else {
        $db = $core->db;
        $db->exec('BEGIN IMMEDIATE');
        try {
          $stmtU = $db->prepare("SELECT coin, shop FROM users WHERE id = :uid LIMIT 1");
          $stmtU->execute([':uid' => $uid]);
          $uRow = $stmtU->fetch(\PDO::FETCH_ASSOC);
          $curCoin = (int)($uRow['coin'] ?? 0);
          $shopArr = json_decode($uRow['shop'] ?: '{}', true) ?: [];
          $dbCurLvl = (int)($shopArr[$c_] ?? 1);

          if ($dbCurLvl >= $buyId || $buyId > 31) {
            $db->exec('ROLLBACK');
            $_SESSION['items_err'] = 'У вас уже есть более хороший предмет.';
          } elseif ($buyId !== $dbCurLvl + 1) {
            $db->exec('ROLLBACK');
            $_SESSION['items_err'] = 'Покупайте по порядку! Сначала откройте уровень ' . ($dbCurLvl + 1) . '.';
          } elseif ($curCoin < $price) {
            $need = max(1, $price - $curCoin);
            $db->exec('ROLLBACK');
            $_SESSION['items_err'] = 'Вам не хватает ' . $need . ' ' . \core\Core::numWord($need, 'монеты', 'монет', 'монет') . '.';
          } else {
            $shopArr[$c_] = $buyId;
            $newShopJson = json_encode($shopArr);
            $stmtUpd = $db->prepare("UPDATE users SET coin = coin - :p, shop = :shop WHERE id = :uid AND coin >= :p2");
            $stmtUpd->execute([':p' => $price, ':shop' => $newShopJson, ':uid' => $uid, ':p2' => $price]);
            if ($stmtUpd->rowCount() > 0) {
              $db->exec('COMMIT');
              $core->user['shop'] = $newShopJson;
              \core\Core::clearRuntimeCaches();
              $boughtTitle = $list[$buyId]['ru_name'] ?? ($isFood ? 'Новая еда' : 'Новая игра');
              $_SESSION['flash_ok'] = 'Куплено: «' . $boughtTitle . '»!';
            } else {
              $db->exec('ROLLBACK');
              $_SESSION['items_err'] = 'Недостаточно монет для покупки.';
            }
          }
        } catch (\Throwable $e) {
          try { $db->exec('ROLLBACK'); } catch (\Throwable $_) {}
          $_SESSION['items_err'] = 'Ошибка при покупке.';
        }
      }
      header('Location: /items?category=' . $c_);
      exit;
    }
  } elseif ($c_ === 'effect') {
    $name = 'Магазин / Бонусы';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buy_premium'])) {
      if (!\core\Security::verifyCsrfToken()) {
        $_SESSION['items_err'] = 'Недействительный токен запроса.';
        header('Location: /items?category=effect');
        exit;
      }
      $db = $core->db;
      $db->exec('BEGIN IMMEDIATE');
      try {
        $stmtU = $db->prepare("SELECT coin, premium_time FROM users WHERE id = :uid LIMIT 1");
        $stmtU->execute([':uid' => $uid]);
        $uRow = $stmtU->fetch(\PDO::FETCH_ASSOC);
        $curCoin = (int)($uRow['coin'] ?? 0);
        if ($curCoin < 50) {
          $need = max(1, 50 - $curCoin);
          $db->exec('ROLLBACK');
          $_SESSION['items_err'] = 'Вам не хватает ' . $need . ' ' . \core\Core::numWord($need, 'монеты', 'монет', 'монет') . '.';
        } else {
          $now = time();
          $curPt = (int)($uRow['premium_time'] ?? 0);
          $newPt = ($curPt > $now ? $curPt : $now) + 86400;
          $stmtUpd = $db->prepare("UPDATE users SET coin = coin - 50, premium_time = :pt WHERE id = :uid AND coin >= 50");
          $stmtUpd->execute([':pt' => $newPt, ':uid' => $uid]);
          if ($stmtUpd->rowCount() > 0) {
            $db->exec('COMMIT');
            $core->user['premium_time'] = $newPt;
            $_SESSION['flash_ok'] = 'Премиум-аккаунт активирован на 24 часа!';
          } else {
            $db->exec('ROLLBACK');
            $_SESSION['items_err'] = 'Недостаточно монет для покупки Премиума.';
          }
        }
      } catch (\Throwable $e) {
        try { $db->exec('ROLLBACK'); } catch (\Throwable $_) {}
        $_SESSION['items_err'] = 'Ошибка при покупке Премиума.';
      }
      header('Location: /items?category=effect');
      exit;
    }
  }
