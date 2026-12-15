<?php
[$user, $_my] = $core->resolveTargetUser($_GET['id'] ?? null);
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

// PRG upgrade handler — URL never stays ?up=N on reload!
if ($_my && isset($_GET['up'])) {
  $up = min(max(1, (int)$_GET['up']), 12);
  $curLvl = (int)($g_shop['h' . $up] ?? 0);
  $price = (int)round((($curLvl + 1) * 16) ** 1.5);

  if ($curLvl >= 10) {
    \core\Core::setFlash('house_list', ['error' => 'Предмет «' . $list[$up] . '» уже улучшен до максимума!']);
  } elseif (!$core->spend((int)$core->user['id'], 'coin', $price)) {
    \core\Core::setFlash('house_list', ['error' => 'Не хватает ещё ' . max(1, $price - (int)$core->user['coin']) . ' монет.']);
  } else {
    $core->addG($core->user, 'shop', 'h' . $up, 1);
    \core\Core::clearRuntimeCaches();
    \core\Core::setFlash('house_list', ['success' => 'Предмет «' . $list[$up] . '» улучшен до уровня ' . ($curLvl + 1) . '!']);
  }
  header('Location: /house_list');
  exit;
}

$all_level = $core->getHouseLevel($g_shop);
$beauty = $all_level * 10;
