<?php
[$user, $_my] = $core->resolveTargetUser($_GET['id'] ?? null);
if ($_my) {
  $reqLevel = \core\Core::getLevelGate('house');
  if ((int)($core->user['level'] ?? 1) < $reqLevel) {
    $_SESSION['flash_err'] = 'Домик доступен с ' . $reqLevel . ' уровня.';
    header('Location: /');
    exit;
  }
}

$g_shop = $core->getAllG($user, 'shop') ?: [];
$page_title = 'Предметы в домике';

$list = [
  1 => 'Миска', 2 => 'Подушка', 3 => 'Корзинка', 4 => 'Когтеточка',
  5 => 'Коврик', 6 => 'Картина', 7 => 'Телевизор', 8 => 'Кресло',
  9 => 'Диван', 10 => 'Холодильник', 11 => 'Зеркало', 12 => 'Тренажер',
];

$flash = \core\Core::getFlash('house_list');
$error = is_array($flash) ? ($flash['error'] ?? false) : false;
$success = is_array($flash) ? ($flash['success'] ?? false) : false;

// POST + CSRF + atomic BEGIN IMMEDIATE upgrade handler
if ($_my && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['up_room'])) {
  if (!\core\Security::verifyCsrfToken()) {
    \core\Core::setFlash('house_list', ['error' => 'Недействительный токен запроса.']);
    header('Location: /house_list');
    exit;
  }

  $uid = (int)$core->user['id'];
  $up = min(max(1, (int)$_POST['up_room']), 12);
  $db = $core->db;
  $db->exec('BEGIN IMMEDIATE');
  try {
    $stmtU = $db->prepare("SELECT coin, shop FROM users WHERE id = :uid LIMIT 1");
    $stmtU->execute([':uid' => $uid]);
    $uRow = $stmtU->fetch(\PDO::FETCH_ASSOC);
    $curCoin = (int)($uRow['coin'] ?? 0);
    $shopArr = json_decode($uRow['shop'] ?: '{}', true) ?: [];
    $curLvl = (int)($shopArr['h' . $up] ?? 0);
    $price = (int)round((($curLvl + 1) * 16) ** 1.5);

    if ($curLvl >= 10) {
      $db->exec('ROLLBACK');
      \core\Core::setFlash('house_list', ['error' => 'Предмет «' . $list[$up] . '» уже улучшен до максимума!']);
    } elseif ($curCoin < $price) {
      $need = max(1, $price - $curCoin);
      $db->exec('ROLLBACK');
      \core\Core::setFlash('house_list', ['error' => 'Не хватает ещё ' . $need . ' ' . \core\Core::numWord($need, 'монеты', 'монет', 'монет') . '.']);
    } else {
      $shopArr['h' . $up] = $curLvl + 1;
      $newShopJson = json_encode($shopArr);
      $stmtUpd = $db->prepare("UPDATE users SET coin = coin - :p, shop = :shop WHERE id = :uid AND coin >= :p2");
      $stmtUpd->execute([':p' => $price, ':shop' => $newShopJson, ':uid' => $uid, ':p2' => $price]);
      if ($stmtUpd->rowCount() > 0) {
        $db->exec('COMMIT');
        $core->user['shop'] = $newShopJson;
        \core\Core::clearRuntimeCaches();
        $_SESSION['flash_ok'] = 'Предмет «' . $list[$up] . '» улучшен до уровня ' . ($curLvl + 1) . '!';
      } else {
        $db->exec('ROLLBACK');
        \core\Core::setFlash('house_list', ['error' => 'Недостаточно монет.']);
      }
    }
  } catch (\Throwable $e) {
    try { $db->exec('ROLLBACK'); } catch (\Throwable $_) {}
    \core\Core::setFlash('house_list', ['error' => 'Ошибка при улучшении предмета.']);
  }
  header('Location: /house_list');
  exit;
}

$all_level = $core->getHouseLevel($g_shop);
$beauty = $all_level * 10;
