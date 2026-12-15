<?php
  include DIR . '/icl/sets.php';
  $chest = new core\Chest();

  [$user, $_my] = $core->resolveTargetUser($_GET['id'] ?? null);
  $g_shop = $core->getAllG($user, 'shop') ?: [];
  $flash = \core\Core::getFlash('gear');
  $gearError = is_array($flash) ? ($flash['error'] ?? null) : null;
  $gearSuccess = is_array($flash) ? ($flash['success'] ?? null) : null;

  if ($_my) {
    $all_chest = $chest->getAllC($core->user['id']);
    $id = (int)$core->user['id'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      if (!\core\Security::verifyCsrfToken()) {
        \core\Core::setFlash('gear', ['error' => 'Недействительный токен запроса.']);
        header('Location: /gear');
        exit;
      }

      $db = $core->db;

      if (isset($_POST['remove_slot'])) {
        $slot = (int)$_POST['remove_slot'];
        if ($slot >= 1 && $slot <= 6) {
          $what = 'c' . $slot;
          $db->exec('BEGIN IMMEDIATE');
          try {
            $stmtGet = $db->prepare("SELECT shop FROM users WHERE id = :uid LIMIT 1");
            $stmtGet->execute([':uid' => $id]);
            $shopArr = json_decode($stmtGet->fetchColumn() ?: '{}', true) ?: [];
            $pet_item = (int)($shopArr[$what] ?? 0);
            if ($pet_item > 0) {
              $shopArr[$what] = 0;
              $newShopJson = json_encode($shopArr);
              $stmtUpd = $db->prepare("UPDATE users SET shop = :shop WHERE id = :uid");
              $stmtUpd->execute([':shop' => $newShopJson, ':uid' => $id]);
              if ($stmtUpd->rowCount() > 0) {
                $db->prepare("INSERT INTO chest (`owner`, `type`, `item`, `time`) VALUES (:uid, :type, :item, :time)")
                  ->execute([':uid' => $id, ':type' => $what, ':item' => $pet_item, ':time' => time()]);
                $db->exec('COMMIT');
                $core->user['shop'] = $newShopJson;
                \core\Core::clearRuntimeCaches();
                $_SESSION['flash_ok'] = 'Вещь убрана в шкаф.';
              } else {
                $db->exec('ROLLBACK');
              }
            } else {
              $db->exec('ROLLBACK');
            }
          } catch (\Throwable $e) {
            try { $db->exec('ROLLBACK'); } catch (\Throwable $_) {}
          }
        }
        header('Location: /gear');
        exit;
      }

      if (isset($_POST['upgrade_slot'])) {
        $slot = (int)$_POST['upgrade_slot'];
        if ($slot >= 1 && $slot <= 6) {
          $db->exec('BEGIN IMMEDIATE');
          try {
            $stmtGet = $db->prepare("SELECT shop, coin, heart FROM users WHERE id = :uid LIMIT 1");
            $stmtGet->execute([':uid' => $id]);
            $uRow = $stmtGet->fetch(\PDO::FETCH_ASSOC);
            $shopArr = json_decode($uRow['shop'] ?: '{}', true) ?: [];
            $pet_item = (int)($shopArr['c' . $slot] ?? 0);
            $curUp = (int)($shopArr['c' . $slot . '_up'] ?? 0);

            if ($pet_item <= 0) {
              $db->exec('ROLLBACK');
              \core\Core::setFlash('gear', ['error' => 'Сначала наденьте вещь в этот слот.']);
            } elseif ($curUp >= \core\Core::MAX_GEAR_UPGRADE) {
              $db->exec('ROLLBACK');
              \core\Core::setFlash('gear', ['error' => 'Слот уже улучшен до максимального уровня +' . \core\Core::MAX_GEAR_UPGRADE . '!']);
            } else {
              $upStats = \core\Core::getGearUpgradeStats($curUp);
              $curCoin = (int)$uRow['coin'];
              $curHeart = (int)$uRow['heart'];
              if ($curCoin < $upStats['coin']) {
                $need = $upStats['coin'] - $curCoin;
                $db->exec('ROLLBACK');
                \core\Core::setFlash('gear', ['error' => 'Вам не хватает ' . $need . ' ' . \core\Core::numWord($need, 'монеты', 'монет', 'монет') . '.']);
              } elseif ($curHeart < $upStats['heart']) {
                $need = $upStats['heart'] - $curHeart;
                $db->exec('ROLLBACK');
                \core\Core::setFlash('gear', ['error' => 'Вам не хватает ' . $need . ' ' . \core\Core::numWord($need, 'сердечка', 'сердечек', 'сердечек') . '.']);
              } else {
                $shopArr['c' . $slot . '_up'] = $curUp + 1;
                $newShopJson = json_encode($shopArr);
                $stmtUpd = $db->prepare("UPDATE users SET coin = coin - :c, heart = heart - :h, shop = :shop WHERE id = :uid AND coin >= :c2 AND heart >= :h2");
                $stmtUpd->execute([
                  ':c'    => $upStats['coin'],
                  ':h'    => $upStats['heart'],
                  ':shop' => $newShopJson,
                  ':uid'  => $id,
                  ':c2'   => $upStats['coin'],
                  ':h2'   => $upStats['heart'],
                ]);
                if ($stmtUpd->rowCount() > 0) {
                  $db->exec('COMMIT');
                  $core->user['shop'] = $newShopJson;
                  \core\Core::clearRuntimeCaches();
                  $_SESSION['flash_ok'] = 'Слот улучшен до +' . ($curUp + 1) . '!';
                } else {
                  $db->exec('ROLLBACK');
                  \core\Core::setFlash('gear', ['error' => 'Недостаточно ресурсов для улучшения.']);
                }
              }
            }
          } catch (\Throwable $e) {
            try { $db->exec('ROLLBACK'); } catch (\Throwable $_) {}
            \core\Core::setFlash('gear', ['error' => 'Не удалось улучшить слот.']);
          }
        }
        header('Location: /gear');
        exit;
      }
    }
  }
