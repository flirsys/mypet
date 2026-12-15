<?php
  [$user, $_my] = $core->resolveTargetUser($_GET['id'] ?? null);
  if ($_my) {
    $reqLevel = \core\Core::getLevelGate('garden');
    if ((int)($core->user['level'] ?? 1) < $reqLevel) {
      $_SESSION['flash_err'] = 'Зимний сад доступен с ' . $reqLevel . ' уровня.';
      header('Location: /');
      exit;
    }
  }

  $g_jew = $core->getAllG($user, 'shop') ?: [];

  $garden_config = [
    1 => ['name' => 'Роза', 'seed' => '/view/image/glade/seed1.png'],
    2 => ['name' => 'Тюльпан', 'seed' => '/view/image/glade/seed2.png'],
    3 => ['name' => 'Ромашка', 'seed' => '/view/image/glade/seed3.png'],
    4 => ['name' => 'Лилия', 'seed' => '/view/image/glade/seed4.png'],
    5 => ['name' => 'Орхидея', 'seed' => '/view/image/glade/seed5.png'],
    6 => ['name' => 'Лотос', 'seed' => '/view/image/glade/seed6.png'],
  ];

  $need_parts = false;
  $flowers = [];
  for ($n = 1; $n <= 6; $n++) {
    $lvl = (int)($g_jew['f' . $n] ?? 0);
    $parts = (int)($g_jew['f' . $n . 'p'] ?? 0);
    $item = ['lvl' => $lvl, 'c' => min(max(0, $lvl), 4), 0 => 0, 1 => 0, 2 => 0, 3 => 0, 'parts' => $parts];
    for ($i = 1; $i <= $lvl; $i++) {
      $item[($i - 1) % 4]++;
    }
    $hasParts = $parts >= 5;
    if ($hasParts) $need_parts = true;
    ${'need_parts_' . $n} = $hasParts;
    ${'f' . $n} = $item;
    $flowers[$n] = array_merge($garden_config[$n], $item, ['need_parts' => $hasParts]);
  }

  // POST + CSRF + atomic BEGIN IMMEDIATE flower watering
  if ($_my && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_add'])) {
    if (!\core\Security::verifyCsrfToken()) {
      \core\Core::setFlash('garden', 'Недействительный токен запроса.');
      header('Location: /garden');
      exit;
    }

    $uid = (int)$core->user['id'];
    $addId = min(max(1, (int)$_POST['confirm_add']), 6);
    $db = $core->db;
    $ok = false;
    $db->exec('BEGIN IMMEDIATE');
    try {
      $stmtU = $db->prepare("SELECT coin, shop FROM users WHERE id = :uid LIMIT 1");
      $stmtU->execute([':uid' => $uid]);
      $uRow = $stmtU->fetch(\PDO::FETCH_ASSOC);
      $curCoin = (int)($uRow['coin'] ?? 0);
      $shopArr = json_decode($uRow['shop'] ?: '{}', true) ?: [];
      $curLvl = (int)($shopArr['f' . $addId] ?? 0);
      $curParts = (int)($shopArr['f' . $addId . 'p'] ?? 0);
      $price = (int)floor(($curLvl + 1) * (10 ** 1.75));

      if ($curParts < 5) {
        $need = 5 - $curParts;
        $db->exec('ROLLBACK');
        \core\Core::setFlash('garden', 'Не хватает ещё ' . $need . ' ' . \core\Core::numWord($need, 'семени', 'семян', 'семян') . '.');
      } elseif ($curCoin < $price) {
        $need = max(1, $price - $curCoin);
        $db->exec('ROLLBACK');
        \core\Core::setFlash('garden', 'Не хватает ещё ' . $need . ' ' . \core\Core::numWord($need, 'монеты', 'монет', 'монет') . '.');
      } else {
        $shopArr['f' . $addId] = $curLvl + 1;
        $shopArr['f' . $addId . 'p'] = $curParts - 5;
        $newShopJson = json_encode($shopArr);
        $stmtUpd = $db->prepare("UPDATE users SET coin = coin - :p, shop = :shop WHERE id = :uid AND coin >= :p2");
        $stmtUpd->execute([':p' => $price, ':shop' => $newShopJson, ':uid' => $uid, ':p2' => $price]);
        if ($stmtUpd->rowCount() > 0) {
          $db->exec('COMMIT');
          $core->user['shop'] = $newShopJson;
          $ok = true;
        } else {
          $db->exec('ROLLBACK');
          \core\Core::setFlash('garden', 'Недостаточно монет.');
        }
      }
    } catch (\Throwable $e) {
      try { $db->exec('ROLLBACK'); } catch (\Throwable $_) {}
      \core\Core::setFlash('garden', 'Ошибка при посадке цветка.');
    }

    if ($ok) {
      \core\Core::clearRuntimeCaches();
      \core\Event::addScore($uid, 'garden', 5);
      $_SESSION['flash_ok'] = 'Цветок «' . $garden_config[$addId]['name'] . '» вырос (+2 красоты)!';
    }
    header('Location: /garden');
    exit;
  }

  $add = $_my ? ($_GET['add'] ?? false) : false;
  $error = $_my ? \core\Core::getFlash('garden', false) : false;
  if ($add !== false) {
    $add = min(max(1, (int)$add), 6);
    $price = (int)floor(((int)($g_jew['f' . $add] ?? 0) + 1) * (10 ** 1.75));
    $curP = (int)($g_jew['f' . $add . 'p'] ?? 0);
    if ($curP < 5) {
      $need = 5 - $curP;
      $error = 'Не хватает ещё ' . $need . ' ' . \core\Core::numWord($need, 'семени', 'семян', 'семян') . '.';
    }
  }
