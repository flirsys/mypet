<?php
  [$user, $_my] = $core->resolveTargetUser($_GET['id'] ?? null);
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

  $add = $_my ? ($_GET['add'] ?? false) : false;
  $error = $_my ? \core\Core::getFlash('jewels', false) : false;
  if ($add !== false) {
    $add = max(1, min((int)$add, 6));
    $price = (int)floor((($g_jew['j' . $add] ?? 0) + 1) * (10 ** 1.75));
    $partsErr = (($g_jew['j' . $add . 'p'] ?? 0) < 5)
      ? ('Не хватает ещё ' . (5 - (int)($g_jew['j' . $add . 'p'] ?? 0)) . ' камней')
      : false;
    if ($partsErr !== false) {
      $error = $partsErr;
    }
    if (isset($_GET['confirm'])) {
      if ($partsErr !== false) {
        \core\Core::setFlash('jewels', $partsErr);
      } elseif (!$core->spend((int)$core->user['id'], 'coin', $price)) {
        \core\Core::setFlash('jewels', 'Не хватает ещё ' . max(1, $price - (int)$core->user['coin']) . ' монет');
      } else {
        $core->addG($core->user, 'shop', 'j' . $add, 1);
        $core->addG($core->user, 'shop', 'j' . $add . 'p', -5);
        \core\Core::clearRuntimeCaches();
      }
      header('Location: /jewels');
      exit;
    }
  }
