<?php
  include DIR . '/icl/sets.php';
  $chest = new core\Chest();
  $id = (int)$core->user['id'];
  $g_shop = $core->getAllG($core->user, 'shop') ?: [];

  $all_c = 0;
  for ($s = 1; $s <= 6; $s++) {
    ${'pet_c' . $s} = (int)($g_shop['c' . $s] ?? 0);
    if (${'pet_c' . $s} !== 0) $all_c++;
  }

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!\core\Security::verifyCsrfToken()) {
      $_SESSION['flash_err'] = 'Недействительный токен запроса.';
      header('Location: /chest');
      exit;
    }

    $db = $core->db;

    if (isset($_POST['use_id'])) {
      $what = (int)$_POST['use_id'];
      $db->exec('BEGIN IMMEDIATE');
      try {
        $stmtGet = $db->prepare("SELECT * FROM chest WHERE id = :cid AND owner = :uid LIMIT 1");
        $stmtGet->execute([':cid' => $what, ':uid' => $id]);
        $item = $stmtGet->fetch(\PDO::FETCH_ASSOC);
        $info = $item ? $chest->getItem($item['type'], $item['item']) : null;
        if ($item && $info !== null && preg_match('/^c[1-6]$/', (string)$item['type'])) {
          $stmtDel = $db->prepare("DELETE FROM chest WHERE id = :cid AND owner = :uid");
          $stmtDel->execute([':cid' => (int)$item['id'], ':uid' => $id]);
          if ($stmtDel->rowCount() > 0) {
            $stmtShop = $db->prepare("SELECT shop FROM users WHERE id = :uid LIMIT 1");
            $stmtShop->execute([':uid' => $id]);
            $shopArr = json_decode($stmtShop->fetchColumn() ?: '{}', true) ?: [];
            $oldEquipped = (int)($shopArr[$item['type']] ?? 0);
            if ($oldEquipped > 0) {
              $db->prepare("INSERT INTO chest (`owner`, `type`, `item`, `time`) VALUES (:uid, :type, :item, :time)")
                ->execute([':uid' => $id, ':type' => $item['type'], ':item' => $oldEquipped, ':time' => time()]);
            }
            $shopArr[$item['type']] = (int)$item['item'];
            $newShopJson = json_encode($shopArr);
            $db->prepare("UPDATE users SET shop = :shop WHERE id = :uid")
              ->execute([':shop' => $newShopJson, ':uid' => $id]);
            $db->exec('COMMIT');
            $core->user['shop'] = $newShopJson;
            \core\Core::clearRuntimeCaches();
            $_SESSION['flash_ok'] = 'Вещь «' . $info['name'] . '» надета!';
          } else {
            $db->exec('ROLLBACK');
          }
        } else {
          $db->exec('ROLLBACK');
        }
      } catch (\Throwable $e) {
        try { $db->exec('ROLLBACK'); } catch (\Throwable $_) {}
      }
      header('Location: /chest');
      exit;
    } elseif (isset($_POST['sell_id'])) {
      $what = (int)$_POST['sell_id'];
      $db->exec('BEGIN IMMEDIATE');
      try {
        $stmtGet = $db->prepare("SELECT * FROM chest WHERE id = :cid AND owner = :uid LIMIT 1");
        $stmtGet->execute([':cid' => $what, ':uid' => $id]);
        $item = $stmtGet->fetch(\PDO::FETCH_ASSOC);
        if ($item) {
          $info = $chest->getItem($item['type'], $item['item']);
          $stmtDel = $db->prepare("DELETE FROM chest WHERE id = :cid AND owner = :uid");
          $stmtDel->execute([':cid' => (int)$item['id'], ':uid' => $id]);
          if ($stmtDel->rowCount() > 0) {
            $price = ($info !== null && !empty($info['price'])) ? (int)$info['price'] : 0;
            if ($price > 0) {
              $db->prepare("UPDATE users SET coin = coin + :p WHERE id = :uid")
                ->execute([':p' => $price, ':uid' => $id]);
            }
            $db->exec('COMMIT');
            if ($price > 0) {
              $_SESSION['flash_ok'] = 'Вещь продана за ' . $price . ' ' . \core\Core::numWord($price, 'монету', 'монеты', 'монет') . '!';
            } else {
              $_SESSION['flash_ok'] = 'Вещь удалена из шкафа.';
            }
          } else {
            $db->exec('ROLLBACK');
          }
        } else {
          $db->exec('ROLLBACK');
        }
      } catch (\Throwable $e) {
        try { $db->exec('ROLLBACK'); } catch (\Throwable $_) {}
      }
      header('Location: /chest');
      exit;
    } elseif (isset($_POST['sell_all'])) {
      $db->exec('BEGIN IMMEDIATE');
      try {
        $stmtAll = $db->prepare("SELECT * FROM chest WHERE owner = :uid");
        $stmtAll->execute([':uid' => $id]);
        $items = $stmtAll->fetchAll(\PDO::FETCH_ASSOC);
        $totalCoins = 0;
        $soldCount = 0;
        $stmtDel = $db->prepare("DELETE FROM chest WHERE id = :cid AND owner = :uid");
        foreach ($items as $item) {
          $stmtDel->execute([':cid' => (int)$item['id'], ':uid' => $id]);
          if ($stmtDel->rowCount() > 0) {
            $soldCount++;
            $info = $chest->getItem($item['type'], $item['item']);
            if ($info !== null && !empty($info['price'])) {
              $totalCoins += (int)$info['price'];
            }
          }
        }
        if ($totalCoins > 0) {
          $db->prepare("UPDATE users SET coin = coin + :p WHERE id = :uid")
            ->execute([':p' => $totalCoins, ':uid' => $id]);
        }
        $db->exec('COMMIT');
        if ($soldCount > 0) {
          $_SESSION['flash_ok'] = 'Продано вещей: ' . $soldCount . ' (получено ' . $totalCoins . ' ' . \core\Core::numWord($totalCoins, 'монета', 'монеты', 'монет') . ').';
        }
      } catch (\Throwable $e) {
        try { $db->exec('ROLLBACK'); } catch (\Throwable $_) {}
      }
      header('Location: /chest');
      exit;
    }
  }

  $chestItems = $chest->getAll($id);
  $all_chest = count($chestItems);
  $totalSellAll = 0;
  foreach ($chestItems as $ci) {
    $info = $chest->getItem($ci['type'], $ci['item']);
    if ($info !== null) $totalSellAll += (int)$info['price'];
  }
