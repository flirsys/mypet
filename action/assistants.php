<?php
  [$user, $_my] = $core->resolveTargetUser($_GET['id'] ?? null);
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
  if ($_my && isset($_GET['up'])) {
    $up = min(max((int)$_GET['up'], 1), 3);
    $a = $assistants[$up]['stats'];
    if (!$core->spend((int)$core->user['id'], 'coin', (int)$a['price'])) {
      \core\Core::setFlash('assistants', 'Не хватает ещё ' . max(1, (int)$a['price'] - (int)$core->user['coin']) . ' монет');
    } else {
      $core->addG($core->user, 'shop', 'a' . $up, 1);
      \core\Core::clearRuntimeCaches();
    }
    header('Location: /assistants');
    exit;
  }
