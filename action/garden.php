<?php
  [$user, $_my] = $core->resolveTargetUser($_GET['id'] ?? null);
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

  $add = $_my ? ($_GET['add'] ?? false) : false;
  $error = $_my ? \core\Core::getFlash('garden', false) : false;
  if ($add !== false) {
    $add = min(max(1, (int)$add), 6);
    $price = (int)floor((($g_jew['f' . $add] ?? 0) + 1) * (10 ** 1.75));
    $partsErr = (($g_jew['f' . $add . 'p'] ?? 0) < 5)
      ? ('Не хватает ещё ' . (5 - (int)($g_jew['f' . $add . 'p'] ?? 0)) . ' семян')
      : false;
    if ($partsErr !== false) {
      $error = $partsErr;
    }
    if (isset($_GET['confirm'])) {
      if ($partsErr !== false) {
        \core\Core::setFlash('garden', $partsErr);
      } elseif (!$core->spend((int)$core->user['id'], 'coin', $price)) {
        \core\Core::setFlash('garden', 'Не хватает ещё ' . max(1, $price - (int)$core->user['coin']) . ' монет');
      } else {
        $core->addG($core->user, 'shop', 'f' . $add, 1);
        $core->addG($core->user, 'shop', 'f' . $add . 'p', -5);
        \core\Core::clearRuntimeCaches();
        \core\Event::addScore($core->user['id'], 'garden', 5);
      }
      header('Location: /garden');
      exit;
    }
  }
