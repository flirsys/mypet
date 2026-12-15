<?php
  [$user, $_my] = $core->resolveTargetUser($_GET['id'] ?? null);
  $g_shop = $core->getAllG($user, 'shop') ?: [];
  $g_train = $core->getAllG($user, 'train') ?: [];

  $trainTypes = ['cloth', 'accessory', 'style', 'glade'];
  $trainLabels = [
    'cloth'     => 'Одежда',
    'accessory' => 'Аксессуары',
    'style'     => 'Стиль',
    'glade'     => 'Ловкость',
  ];
  $glamour = 0;
  foreach ($trainTypes as $type) {
    $lvl = (int)($g_train[$type] ?? 0);
    $price = ($lvl > 0 && $lvl % 4 === 0)
      ? ['coin', (int)round((5 * $lvl) ** 1.35)]
      : ['heart', (int)round((25 * ($lvl + 1)) ** 1.45)];
    ${$type} = [0 => $lvl, 1 => $lvl * 2, 2 => $price];
    $glamour += $lvl;
  }
  $agilityInfo = \core\Core::getAgilityBonuses((int)$glade[0]);
  $glade[3] = [$agilityInfo['glade_pct'], $agilityInfo['dodge_pct']];

  $trainFlash = \core\Core::getFlash('train');
  if ($trainFlash !== null) {
    $error = $trainFlash;
  }

  if ($_my && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['up_skill'])) {
    if (!\core\Security::verifyCsrfToken()) {
      $_SESSION['flash_err'] = 'Недействительный токен запроса.';
      header('Location: /train');
      exit;
    }

    $what = (string)$_POST['up_skill'];
    if (in_array($what, $trainTypes, true)) {
      $uid = (int)$core->user['id'];
      $db = $core->db;
      $db->exec('BEGIN IMMEDIATE');
      try {
        $stmtU = $db->prepare("SELECT coin, heart, train FROM users WHERE id = :uid LIMIT 1");
        $stmtU->execute([':uid' => $uid]);
        $uRow = $stmtU->fetch(\PDO::FETCH_ASSOC);
        $trainArr = json_decode($uRow['train'] ?: '{}', true) ?: [];
        $lvl = (int)($trainArr[$what] ?? 0);
        $curr = ($lvl > 0 && $lvl % 4 === 0) ? 'coin' : 'heart';
        $cost = $curr === 'coin'
          ? (int)round((5 * $lvl) ** 1.35)
          : (int)round((25 * ($lvl + 1)) ** 1.45);
        $have = (int)($uRow[$curr] ?? 0);

        if ($have < $cost) {
          $db->exec('ROLLBACK');
          \core\Core::setFlash('train', [$curr, max(1, $cost - $have)]);
        } else {
          $trainArr[$what] = $lvl + 1;
          $newTrainJson = json_encode($trainArr);
          $stmtUpd = $db->prepare("UPDATE users SET `$curr` = `$curr` - :p, train = :tr WHERE id = :uid AND `$curr` >= :p2");
          $stmtUpd->execute([':p' => $cost, ':tr' => $newTrainJson, ':uid' => $uid, ':p2' => $cost]);
          if ($stmtUpd->rowCount() > 0) {
            $db->exec('COMMIT');
            $core->user['train'] = $newTrainJson;
            \core\Core::clearRuntimeCaches();
            $_SESSION['flash_ok'] = 'Навык «' . ($trainLabels[$what] ?? $what) . '» улучшен до уровня ' . ($lvl + 1) . '!';
          } else {
            $db->exec('ROLLBACK');
            \core\Core::setFlash('train', [$curr, max(1, $cost - $have)]);
          }
        }
      } catch (\Throwable $e) {
        try { $db->exec('ROLLBACK'); } catch (\Throwable $_) {}
        $_SESSION['flash_err'] = 'Ошибка при улучшении навыка.';
      }
    }
    header('Location: /train');
    exit;
  }
