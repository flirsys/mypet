<?php
$reqLevel = \core\Core::getLevelGate('glade');
if ((int)($core->user['level'] ?? 1) < $reqLevel) {
  $_SESSION['flash_err'] = 'Поляна доступна с ' . $reqLevel . ' уровня.';
  header('Location: /');
  exit;
}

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

// Instant energy restore (PRG + atomic BEGIN IMMEDIATE)
if (isset($_GET['restore'])) {
  if ($cooldownLeft > 0) {
    $db = $core->db;
    $db->exec('BEGIN IMMEDIATE');
    try {
      $stmtU = $db->prepare("SELECT coin, acts, acts_time FROM users WHERE id = :uid LIMIT 1");
      $stmtU->execute([':uid' => $myId]);
      $uRow = $stmtU->fetch(\PDO::FETCH_ASSOC);
      $actsArr = json_decode($uRow['acts'] ?: '{}', true) ?: [];
      $timeArr = json_decode($uRow['acts_time'] ?: '{}', true) ?: [];
      if ((int)($timeArr['glade'] ?? 0) > time()) {
        $actsArr['glade'] = 0;
        $timeArr['glade'] = 0;
        $stmtUpd = $db->prepare("UPDATE users SET coin = coin - 2, acts = :acts, acts_time = :atime WHERE id = :uid AND coin >= 2");
        $stmtUpd->execute([':acts' => json_encode($actsArr), ':atime' => json_encode($timeArr), ':uid' => $myId]);
        if ($stmtUpd->rowCount() > 0) {
          $db->exec('COMMIT');
        } else {
          $db->exec('ROLLBACK');
          \core\Core::setFlash('glade', ['error' => 'Не хватает монет для восстановления попыток (требуется 2 монеты).']);
        }
      } else {
        $db->exec('ROLLBACK');
      }
    } catch (\Throwable $e) {
      try { $db->exec('ROLLBACK'); } catch (\Throwable $_) {}
    }
  }
  header('Location: /glade');
  exit;
}

// Dig action (PRG + atomic BEGIN IMMEDIATE — reloading /glade never re-digs!)
if (isset($_GET['dig'])) {
  $db = $core->db;
  $now = time();
  $didDig = false;
  $expGain = 0;
  $res = null;

  $db->exec('BEGIN IMMEDIATE');
  try {
    $stmtU = $db->prepare("SELECT heart, acts, acts_time, shop FROM users WHERE id = :uid LIMIT 1");
    $stmtU->execute([':uid' => $myId]);
    $uRow = $stmtU->fetch(\PDO::FETCH_ASSOC);
    $actsArr = json_decode($uRow['acts'] ?: '{}', true) ?: [];
    $timeArr = json_decode($uRow['acts_time'] ?: '{}', true) ?: [];
    $shopArr = json_decode($uRow['shop'] ?: '{}', true) ?: [];

    $dbCd = (int)($timeArr['glade'] ?? 0);
    $dbUsed = (int)($actsArr['glade'] ?? 0);
    if ($dbCd > 0 && $dbCd <= $now) {
      $dbCd = 0;
      $dbUsed = 0;
    }
    $dbTerrId = (int)($actsArr['glade_terr'] ?? $terrId);
    if (!isset($territories[$dbTerrId])) $dbTerrId = 1;
    $dbTerr = $territories[$dbTerrId];

    if ($dbCd > $now || $dbUsed >= $maxAttempts) {
      $db->exec('ROLLBACK');
      \core\Core::setFlash('glade', ['error' => 'Попытки закончились. Подождите восстановления или восстановите их за 2 монеты.']);
    } else {
      $cost = (int)$dbTerr['cost'];
      $curHeart = (int)($uRow['heart'] ?? 0);
      if ($curHeart < $cost) {
        $need = max(1, $cost - $curHeart);
        $db->exec('ROLLBACK');
        \core\Core::setFlash('glade', ['error' => 'Вам не хватает ' . $need . ' ' . \core\Core::numWord($need, 'сердечка', 'сердечек', 'сердечек') . '.']);
      } else {
        $expGain = max(5, (int)round(8 + $dbTerrId * 3));
        $dbUsed++;
        $actsArr['glade'] = $dbUsed;
        if ($dbUsed >= $maxAttempts) {
          $timeArr['glade'] = $now + 900;
        } else {
          $timeArr['glade'] = 0;
        }

        $totalChance = min(95, $dbTerr['chance'] + $seekerBonus);
        if (mt_rand(1, 100) <= $totalChance) {
          $seedId = mt_rand(1, 6);
          $shopArr['f' . $seedId . 'p'] = (int)($shopArr['f' . $seedId . 'p'] ?? 0) + 1;
          $res = ['found' => true, 'seed' => $seedsCatalog[$seedId], 'exp' => $expGain];
        } else {
          $res = ['found' => false, 'exp' => $expGain];
        }
        $actsArr['glade_terr'] = mt_rand(1, 6);

        $stmtUpd = $db->prepare("UPDATE users SET heart = heart - :cost, acts = :acts, acts_time = :atime, shop = :shop WHERE id = :uid AND heart >= :cost2");
        $stmtUpd->execute([
          ':cost'  => $cost,
          ':acts'  => json_encode($actsArr),
          ':atime' => json_encode($timeArr),
          ':shop'  => json_encode($shopArr),
          ':uid'   => $myId,
          ':cost2' => $cost,
        ]);
        if ($stmtUpd->rowCount() > 0) {
          $db->exec('COMMIT');
          $didDig = true;
        } else {
          $db->exec('ROLLBACK');
          \core\Core::setFlash('glade', ['error' => 'Недостаточно сердечек.']);
        }
      }
    }
  } catch (\Throwable $e) {
    try { $db->exec('ROLLBACK'); } catch (\Throwable $_) {}
  }

  if ($didDig) {
    $core->add($myId, 'exp', $expGain);
    $core->recordActivity($core->user, 'glade', 1);
    \core\Event::addScore($myId, 'garden', 1);
    if ($res !== null) {
      \core\Core::setFlash('glade', ['result' => $res]);
    }
  }
  header('Location: /glade');
  exit;
}
