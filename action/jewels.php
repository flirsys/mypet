<?php
  [$user, $_my] = $core->resolveTargetUser($_GET['id'] ?? null);
  if ($_my) {
    $reqLevel = \core\Core::getLevelGate('jewels');
    if ((int)($core->user['level'] ?? 1) < $reqLevel) {
      $_SESSION['flash_err'] = 'Драгоценности доступны с ' . $reqLevel . ' уровня.';
      header('Location: /');
      exit;
    }
  }

  $g_jew = $core->getAllG($user, 'shop') ?: [];

  $jewels_config = [
    1 => ['name' => 'Сапфир', 'img' => '/view/image/item/jewel1.png'],
    2 => ['name' => 'Аметист', 'img' => '/view/image/item/jewel2.png'],
    3 => ['name' => 'Изумруд', 'img' => '/view/image/item/jewel3.png'],
    4 => ['name' => 'Топаз', 'img' => '/view/image/item/jewel4.png'],
    5 => ['name' => 'Янтарь', 'img' => '/view/image/item/jewel5.png'],
    6 => ['name' => 'Рубин', 'img' => '/view/image/item/jewel6.png'],
  ];

  $need_parts = false;
  $jewels = [];
  for ($n = 1; $n <= 6; $n++) {
    $lvl = (int)($g_jew['j' . $n] ?? 0);
    $parts = (int)($g_jew['j' . $n . 'p'] ?? 0);
    $item = ['lvl' => $lvl, 'c' => min(max(1, $lvl), 4), 0 => 0, 1 => 0, 2 => 0, 3 => 0, 'parts' => $parts];
    for ($i = 1; $i <= $lvl; $i++) {
      $item[($i - 1) % 4]++;
    }
    $hasParts = $parts >= 5;
    if ($hasParts) $need_parts = true;
    ${'need_parts_' . $n} = $hasParts;
    ${'j' . $n} = $item;
    $jewels[$n] = array_merge($jewels_config[$n], $item, ['need_parts' => $hasParts]);
  }

  // POST + CSRF + atomic BEGIN IMMEDIATE jewel assembly
  if ($_my && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_add'])) {
    if (!\core\Security::verifyCsrfToken()) {
      \core\Core::setFlash('jewels', 'Недействительный токен запроса.');
      header('Location: /jewels');
      exit;
    }

    $uid = (int)$core->user['id'];
    $addId = max(1, min((int)$_POST['confirm_add'], 6));
    $db = $core->db;
    $ok = false;
    $db->exec('BEGIN IMMEDIATE');
    try {
      $stmtU = $db->prepare("SELECT coin, shop FROM users WHERE id = :uid LIMIT 1");
      $stmtU->execute([':uid' => $uid]);
      $uRow = $stmtU->fetch(\PDO::FETCH_ASSOC);
      $curCoin = (int)($uRow['coin'] ?? 0);
      $shopArr = json_decode($uRow['shop'] ?: '{}', true) ?: [];
      $curLvl = (int)($shopArr['j' . $addId] ?? 0);
      $curParts = (int)($shopArr['j' . $addId . 'p'] ?? 0);
      $price = (int)floor(($curLvl + 1) * (10 ** 1.75));

      if ($curParts < 5) {
        $need = 5 - $curParts;
        $db->exec('ROLLBACK');
        \core\Core::setFlash('jewels', 'Не хватает ещё ' . $need . ' ' . \core\Core::numWord($need, 'камня', 'камней', 'камней') . '.');
      } elseif ($curCoin < $price) {
        $need = max(1, $price - $curCoin);
        $db->exec('ROLLBACK');
        \core\Core::setFlash('jewels', 'Не хватает ещё ' . $need . ' ' . \core\Core::numWord($need, 'монеты', 'монет', 'монет') . '.');
      } else {
        $shopArr['j' . $addId] = $curLvl + 1;
        $shopArr['j' . $addId . 'p'] = $curParts - 5;
        $newShopJson = json_encode($shopArr);
        $stmtUpd = $db->prepare("UPDATE users SET coin = coin - :p, shop = :shop WHERE id = :uid AND coin >= :p2");
        $stmtUpd->execute([':p' => $price, ':shop' => $newShopJson, ':uid' => $uid, ':p2' => $price]);
        if ($stmtUpd->rowCount() > 0) {
          $db->exec('COMMIT');
          $core->user['shop'] = $newShopJson;
          $ok = true;
        } else {
          $db->exec('ROLLBACK');
          \core\Core::setFlash('jewels', 'Недостаточно монет.');
        }
      }
    } catch (\Throwable $e) {
      try { $db->exec('ROLLBACK'); } catch (\Throwable $_) {}
      \core\Core::setFlash('jewels', 'Ошибка при сборке самоцвета.');
    }

    if ($ok) {
      \core\Core::clearRuntimeCaches();
      $_SESSION['flash_ok'] = 'Самоцвет «' . $jewels_config[$addId]['name'] . '» собран (+2 красоты)!';
    }
    header('Location: /jewels');
    exit;
  }

  $add = $_my ? ($_GET['add'] ?? false) : false;
  $error = $_my ? \core\Core::getFlash('jewels', false) : false;
  if ($add !== false) {
    $add = max(1, min((int)$add, 6));
    $price = (int)floor(((int)($g_jew['j' . $add] ?? 0) + 1) * (10 ** 1.75));
    $curP = (int)($g_jew['j' . $add . 'p'] ?? 0);
    if ($curP < 5) {
      $need = 5 - $curP;
      $error = 'Не хватает ещё ' . $need . ' ' . \core\Core::numWord($need, 'камня', 'камней', 'камней') . '.';
    }
  }
