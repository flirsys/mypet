<?php
  [$user, $_my] = $core->resolveTargetUser($_GET['id'] ?? null);
  $g_shop = $core->getAllG($user, 'shop') ?: [];
  $g_train = $core->getAllG($user, 'train') ?: [];

  $trainTypes = ['cloth', 'accessory', 'style', 'glade'];
  $glamour = 0;
  foreach ($trainTypes as $type) {
    $lvl = (int)($g_train[$type] ?? 0);
    $price = ($lvl > 0 && $lvl % 4 === 0)
      ? ['coin', round((5 * $lvl) ** 1.35)]
      : ['heart', round((25 * ($lvl + 1)) ** 1.45)];
    ${$type} = [0 => $lvl, 1 => $lvl * 2, 2 => $price];
    $glamour += $lvl;
  }
  $agilityInfo = \core\Core::getAgilityBonuses((int)$glade[0]);
  $glade[3] = [$agilityInfo['glade_pct'], $agilityInfo['dodge_pct']];

  $trainFlash = \core\Core::getFlash('train');
  if ($trainFlash !== null) {
    $error = $trainFlash;
  }

  if ($_my && isset($_GET['up']) && in_array($_GET['up'], $trainTypes, true)) {
    $what = $_GET['up'];
    $g = ${$what};
    $currVal = $g[2][0] === 'heart' ? (int)$core->user['heart'] : (int)$core->user['coin'];
    if ($core->spend((int)$core->user['id'], $g[2][0], (int)$g[2][1])) {
      $core->addG($core->user, 'train', $what, 1);
      \core\Core::clearRuntimeCaches();
    } else {
      \core\Core::setFlash('train', [$g[2][0], max(1, (int)$g[2][1] - $currVal)]);
    }
    header('Location: /train');
    exit;
  }
