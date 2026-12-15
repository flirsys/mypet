<?php
  include DIR . '/icl/sets.php';
  $chest = new core\Chest();

  [$user, $_my] = $core->resolveTargetUser($_GET['id'] ?? null);
  $g_shop = $core->getAllG($user, 'shop') ?: [];
  $flash = \core\Core::getFlash('gear');
  $gearError = is_array($flash) ? ($flash['error'] ?? null) : null;
  $gearSuccess = is_array($flash) ? ($flash['success'] ?? null) : null;

  if ($_my) {
    $all_chest = $chest->getAllC($core->user['id']);
    $id = (int)$core->user['id'];

    if (isset($_GET['remove'])) {
      $slot = (int)$_GET['remove'];
      if ($slot >= 1 && $slot <= 6) {
        $what = 'c' . $slot;
        $pet_item = (int)($g_shop[$what] ?? 0);
        if ($pet_item > 0) {
          $chest->add($id, $what, $pet_item);
          $core->setG($core->user, 'shop', $what, 0);
          \core\Core::clearRuntimeCaches();
          \core\Core::setFlash('gear', ['success' => 'Вещь убрана в шкаф.']);
        }
      }
      header('Location: /gear');
      exit;
    }

    if (isset($_GET['upgrade'])) {
      $slot = (int)$_GET['upgrade'];
      if ($slot >= 1 && $slot <= 6) {
        $pet_item = (int)($g_shop['c' . $slot] ?? 0);
        $curUp = (int)($g_shop['c' . $slot . '_up'] ?? 0);
        if ($pet_item <= 0) {
          \core\Core::setFlash('gear', ['error' => 'Сначала наденьте вещь в этот слот.']);
        } elseif ($curUp >= \core\Core::MAX_GEAR_UPGRADE) {
          \core\Core::setFlash('gear', ['error' => 'Слот уже улучшен до максимального уровня +' . \core\Core::MAX_GEAR_UPGRADE . '!']);
        } else {
          $upStats = \core\Core::getGearUpgradeStats($curUp);
          if ((int)$core->user['coin'] < $upStats['coin']) {
            \core\Core::setFlash('gear', ['error' => 'Вам не хватает ' . ($upStats['coin'] - (int)$core->user['coin']) . ' монет.']);
          } elseif ((int)$core->user['heart'] < $upStats['heart']) {
            \core\Core::setFlash('gear', ['error' => 'Вам не хватает ' . ($upStats['heart'] - (int)$core->user['heart']) . ' сердечек.']);
          } else {
            if ($core->spend($id, 'coin', $upStats['coin'])) {
              if ($core->spend($id, 'heart', $upStats['heart'])) {
                $core->setG($core->user, 'shop', 'c' . $slot . '_up', $curUp + 1);
                \core\Core::clearRuntimeCaches();
                \core\Core::setFlash('gear', ['success' => 'Слот улучшен до +' . ($curUp + 1) . '!']);
              } else {
                $core->add($id, 'coin', $upStats['coin']);
                \core\Core::setFlash('gear', ['error' => 'Недостаточно сердечек.']);
              }
            } else {
              \core\Core::setFlash('gear', ['error' => 'Недостаточно монет.']);
            }
          }
        }
      }
      header('Location: /gear');
      exit;
    }
  }
