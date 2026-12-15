<?php
$page_title = 'Поляна';
$myId = (int)$core->user['id'];

$territories = [
  1 => ['name' => 'Пустыня',          'img' => 'ground1_1.jpg', 'chance_label' => 'Низкий',         'chance' => 25, 'cost' => 75],
  2 => ['name' => 'Трава',            'img' => 'ground2_1.jpg', 'chance_label' => 'Средний',        'chance' => 35, 'cost' => 80],
  3 => ['name' => 'Лес',              'img' => 'ground3_1.jpg', 'chance_label' => 'Средний',        'chance' => 42, 'cost' => 90],
  4 => ['name' => 'Луг',              'img' => 'ground4_2.jpg', 'chance_label' => 'Высокий',        'chance' => 50, 'cost' => 100],
  5 => ['name' => 'Оазис',            'img' => 'ground5_1.jpg', 'chance_label' => 'Высокий',        'chance' => 58, 'cost' => 110],
  6 => ['name' => 'Волшебная поляна', 'img' => 'ground6_1.jpg', 'chance_label' => 'Очень высокий',  'chance' => 68, 'cost' => 125],
];

$seedsCatalog = [
  1 => ['name' => 'Роза',    'img' => '/view/image/glade/seed1.png'],
  2 => ['name' => 'Тюльпан', 'img' => '/view/image/glade/seed2.png'],
  3 => ['name' => 'Ромашка', 'img' => '/view/image/glade/seed3.png'],
  4 => ['name' => 'Лилия',   'img' => '/view/image/glade/seed4.png'],
  5 => ['name' => 'Орхидея', 'img' => '/view/image/glade/seed5.png'],
  6 => ['name' => 'Лотос',   'img' => '/view/image/glade/seed6.png'],
];

$gActs = $core->getAllG($core->user, 'acts') ?: [];
$gTime = $core->getAllG($core->user, 'acts_time') ?: [];
$gTrain = $core->getAllG($core->user, 'train') ?: [];

$agilityLvl = (int)($gTrain['glade'] ?? 0);
$agilityInfo = \core\Core::getAgilityBonuses($agilityLvl);
$seekerBonus = $agilityInfo['glade_pct'];

$attemptsUsed = (int)($gActs['glade'] ?? 0);
$cooldownUntil = (int)($gTime['glade'] ?? 0);
$terrId = (int)($gActs['glade_terr'] ?? 0);
if (!isset($territories[$terrId])) {
  $terrId = mt_rand(1, 6);
  $core->setG($core->user, 'acts', 'glade_terr', $terrId);
}

if ($cooldownUntil > 0 && $cooldownUntil <= time()) {
  $attemptsUsed = 0;
  $cooldownUntil = 0;
  $core->setG($core->user, 'acts', 'glade', 0);
  $core->setG($core->user, 'acts_time', 'glade', 0);
}

$maxAttempts = 5;
$attemptsLeft = max(0, $maxAttempts - $attemptsUsed);
$cooldownLeft = max(0, $cooldownUntil - time());
$territory = $territories[$terrId];

$flash = \core\Core::getFlash('glade');
$gladeError = is_array($flash) ? ($flash['error'] ?? null) : null;
$gladeResult = is_array($flash) ? ($flash['result'] ?? null) : null;

// Instant energy restore (PRG)
if (isset($_GET['restore'])) {
  if ($cooldownLeft > 0) {
    if (!$core->spend($myId, 'coin', 2)) {
      \core\Core::setFlash('glade', ['error' => 'Не хватает монет для восстановления попыток (требуется 2 монеты).']);
    } else {
      $core->setG($core->user, 'acts', 'glade', 0);
      $core->setG($core->user, 'acts_time', 'glade', 0);
    }
  }
  header('Location: /glade');
  exit;
}

// Dig action (PRG — reloading /glade never re-digs!)
if (isset($_GET['dig'])) {
  if ($cooldownLeft > 0 || $attemptsLeft <= 0) {
    \core\Core::setFlash('glade', ['error' => 'Попытки закончились. Подождите восстановления или восстановите их за 2 монеты.']);
  } elseif (!$core->spend($myId, 'heart', (int)$territory['cost'])) {
    $need = max(1, $territory['cost'] - (int)$core->user['heart']);
    \core\Core::setFlash('glade', ['error' => 'Вам не хватает ' . $need . ' сердечек.']);
  } else {
    $expGain = max(5, (int)round(8 + $terrId * 3));
    $core->add($myId, 'exp', $expGain);
    $core->recordActivity($core->user, 'glade', 1);
    \core\Event::addScore($myId, 'garden', 1);

    $attemptsUsed++;
    $core->setG($core->user, 'acts', 'glade', $attemptsUsed);
    if ($attemptsUsed >= $maxAttempts) {
      $core->setG($core->user, 'acts_time', 'glade', time() + 900);
    }

    $totalChance = min(95, $territory['chance'] + $seekerBonus);
    if (mt_rand(1, 100) <= $totalChance) {
      $seedId = mt_rand(1, 6);
      $core->addG($core->user, 'shop', 'f' . $seedId . 'p', 1);
      $res = ['found' => true, 'seed' => $seedsCatalog[$seedId], 'exp' => $expGain];
    } else {
      $res = ['found' => false, 'exp' => $expGain];
    }
    $core->setG($core->user, 'acts', 'glade_terr', mt_rand(1, 6));
    \core\Core::setFlash('glade', ['result' => $res]);
  }
  header('Location: /glade');
  exit;
}
