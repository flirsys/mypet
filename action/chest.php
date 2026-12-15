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

  if (isset($_GET['use'])) {
    $what = (int)$_GET['use'];
    $item = $chest->get($what, $id);
    if ($item && $chest->getItem($item['type'], $item['item']) !== null) {
      $pet_item = (int)($g_shop[$item['type']] ?? 0);
      if ($pet_item > 0) {
        $chest->add($id, $item['type'], $pet_item);
      }
      $core->setG($core->user, 'shop', $item['type'], (int)$item['item']);
      $chest->remove($item['id']);
      \core\Core::clearRuntimeCaches();
    }
    header('Location: /chest');
    exit;
  } elseif (isset($_GET['sell'])) {
    $what = (int)$_GET['sell'];
    $item = $chest->get($what, $id);
    if ($item) {
      $i = $chest->getItem($item['type'], $item['item']);
      if ($i !== null && !empty($i['price'])) {
        $core->add($id, 'coin', (int)$i['price']);
      }
      $chest->remove($item['id']);
    }
    header('Location: /chest');
    exit;
  } elseif (isset($_GET['sell_all'])) {
    $items = $chest->getAll($id);
    $totalCoins = 0;
    foreach ($items as $item) {
      $i = $chest->getItem($item['type'], $item['item']);
      if ($i !== null && !empty($i['price'])) {
        $totalCoins += (int)$i['price'];
      }
      $chest->remove($item['id']);
    }
    if ($totalCoins > 0) {
      $core->add($id, 'coin', $totalCoins);
    }
    header('Location: /chest');
    exit;
  }

  $chestItems = $chest->getAll($id);
  $all_chest = count($chestItems);
  $totalSellAll = 0;
  foreach ($chestItems as $ci) {
    $info = $chest->getItem($ci['type'], $ci['item']);
    if ($info !== null) $totalSellAll += (int)$info['price'];
  }
