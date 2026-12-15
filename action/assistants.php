<?php
  [$user, $_my] = $core->resolveTargetUser($_GET['id'] ?? null);
  if ($_my) {
    $reqLevel = \core\Core::getLevelGate('assistants');
    if ((int)($core->user['level'] ?? 1) < $reqLevel) {
      $_SESSION['flash_err'] = 'Работники доступны с ' . $reqLevel . ' уровня.';
      header('Location: /');
      exit;
    }
  }

  $g_shop = $core->getAllG($user, 'shop') ?: [];

  $assistants = [
    1 => [
      'title' => 'Ювелир',
      'img' => '/view/image/assistant/jeweler.png',
      'desc' => 'Драгоценности в ларце дают на %d%% больше',
      'empty_desc' => 'Известный ювелир улучшит ваш ларец, сделав его красивее',
      'unit' => 'красоты',
      'stats' => $core->getAssi(1, $g_shop['a1'] ?? 0)
    ],
    2 => [
      'title' => 'Садовник',
      'img' => '/view/image/assistant/gardener.png',
      'desc' => 'Цветы в саду дают на %d%% больше',
      'empty_desc' => 'Известный садовник улучшит ваш сад, сделав его красивее',
      'unit' => 'красоты',
      'stats' => $core->getAssi(2, $g_shop['a2'] ?? 0)
    ],
    3 => [
      'title' => 'Дизайнер',
      'img' => '/view/image/assistant/designer.png',
      'desc' => 'Предметы в домике дают на %d%% больше',
      'empty_desc' => 'Известный дизайнер улучшит ваш домик, сделав его красивее',
      'unit' => 'красоты',
      'stats' => $core->getAssi(3, $g_shop['a3'] ?? 0)
    ],
  ];

  $assi1 = $assistants[1]['stats'];
  $assi2 = $assistants[2]['stats'];
  $assi3 = $assistants[3]['stats'];

  $error = \core\Core::getFlash('assistants', false);
  if ($_my && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['up_asst'])) {
    if (!\core\Security::verifyCsrfToken()) {
      \core\Core::setFlash('assistants', 'Недействительный токен запроса.');
      header('Location: /assistants');
      exit;
    }

    $uid = (int)$core->user['id'];
    $up = min(max((int)$_POST['up_asst'], 1), 3);
    $db = $core->db;
    $db->exec('BEGIN IMMEDIATE');
    try {
      $stmtU = $db->prepare("SELECT coin, shop FROM users WHERE id = :uid LIMIT 1");
      $stmtU->execute([':uid' => $uid]);
      $uRow = $stmtU->fetch(\PDO::FETCH_ASSOC);
      $curCoin = (int)($uRow['coin'] ?? 0);
      $shopArr = json_decode($uRow['shop'] ?: '{}', true) ?: [];
      $curLvl = (int)($shopArr['a' . $up] ?? 0);
      $aStats = $core->getAssi($up, $curLvl);
      $price = (int)$aStats['price'];

      if ($curCoin < $price) {
        $need = max(1, $price - $curCoin);
        $db->exec('ROLLBACK');
        \core\Core::setFlash('assistants', 'Не хватает ещё ' . $need . ' ' . \core\Core::numWord($need, 'монеты', 'монет', 'монет') . '.');
      } else {
        $shopArr['a' . $up] = $curLvl + 1;
        $newShopJson = json_encode($shopArr);
        $stmtUpd = $db->prepare("UPDATE users SET coin = coin - :p, shop = :shop WHERE id = :uid AND coin >= :p2");
        $stmtUpd->execute([':p' => $price, ':shop' => $newShopJson, ':uid' => $uid, ':p2' => $price]);
        if ($stmtUpd->rowCount() > 0) {
          $db->exec('COMMIT');
          $core->user['shop'] = $newShopJson;
          \core\Core::clearRuntimeCaches();
          $_SESSION['flash_ok'] = $assistants[$up]['title'] . ' улучшен до уровня ' . ($curLvl + 1) . '!';
        } else {
          $db->exec('ROLLBACK');
          \core\Core::setFlash('assistants', 'Недостаточно монет.');
        }
      }
    } catch (\Throwable $e) {
      try { $db->exec('ROLLBACK'); } catch (\Throwable $_) {}
      \core\Core::setFlash('assistants', 'Ошибка при улучшении работника.');
    }
    header('Location: /assistants');
    exit;
  }
