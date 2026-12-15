<?php
$reqLevel = \core\Core::getLevelGate('travel');
if ((int)($core->user['level'] ?? 1) < $reqLevel) {
  $_SESSION['flash_err'] = 'Прогулки доступны с ' . $reqLevel . ' уровня.';
  header('Location: /');
  exit;
}

$uid = (int)$core->user['id'];
$win = false;
$time = (int)($core->user['travel_time'] ?? 0);

$diff = max(0, $time - time());
$hours   = (int)floor($diff / 3600);
$minutes = (int)floor(($diff % 3600) / 60);
$seconds = $diff % 60;
$time_t = '';
if ($hours > 0)   $time_t .= $hours . 'ч ';
if ($minutes > 0) $time_t .= $minutes . 'м ';
if ($seconds > 0) $time_t .= $seconds . 'с';

$tripConfig = [
  1 => ['hours' => 2, 'exp_mult' => 1.0,  'part_chance' => 35,  'part_min' => 1, 'part_max' => 6, 'jewel_chance' => 0,  'coins' => 0],
  2 => ['hours' => 3, 'exp_mult' => 1.55, 'part_chance' => 50,  'part_min' => 2, 'part_max' => 7, 'jewel_chance' => 0,  'coins' => 0],
  3 => ['hours' => 4, 'exp_mult' => 2.15, 'part_chance' => 65,  'part_min' => 3, 'part_max' => 8, 'jewel_chance' => 20, 'coins' => 0],
  4 => ['hours' => 8, 'exp_mult' => 4.0,  'part_chance' => 100, 'part_min' => 5, 'part_max' => 8, 'jewel_chance' => 50, 'coins' => 2],
];

$jewelNames = [
  1 => 'Сапфир', 2 => 'Аметист', 3 => 'Изумруд',
  4 => 'Топаз',  5 => 'Янтарь',  6 => 'Рубин'
];

if ($time !== 0 && $time <= time()) {
  $db = $core->db;
  $now = time();
  $claimed = false;
  $expGain = 0;
  $coinGain = 0;
  $cfg = $tripConfig[1];

  $db->exec('BEGIN IMMEDIATE');
  try {
    $stmtReset = $db->prepare("UPDATE users SET travel_time = 0 WHERE id = :uid AND travel_time > 0 AND travel_time <= :now");
    $stmtReset->execute([':uid' => $uid, ':now' => $now]);
    if ($stmtReset->rowCount() > 0) {
      $stmtU = $db->prepare("SELECT level, acts, shop FROM users WHERE id = :uid LIMIT 1");
      $stmtU->execute([':uid' => $uid]);
      $uRow = $stmtU->fetch(\PDO::FETCH_ASSOC);

      $lvl = max(1, (int)($uRow['level'] ?? 1));
      $actsArr = json_decode($uRow['acts'] ?: '{}', true) ?: [];
      $shopArr = json_decode($uRow['shop'] ?: '{}', true) ?: [];

      $tripType = (int)($actsArr['travel_type'] ?? 1);
      $cfg = $tripConfig[$tripType] ?? $tripConfig[1];

      $baseExp = mt_rand(12, 24) * ($lvl ** 1.08);
      $expGain = max(5, (int)round($baseExp * $cfg['exp_mult']));
      $coinGain = $cfg['coins'] > 0 ? ($cfg['coins'] + (int)floor($lvl / 15)) : 0;

      $actsArr['travel_type'] = 0;
      $actsArr['travel_count'] = (int)($actsArr['travel_count'] ?? 0) + 1;

      $win = ['exp' => $expGain, 'coins' => $coinGain];
      if ($cfg['jewel_chance'] > 0 && mt_rand(1, 100) <= $cfg['jewel_chance']) {
        $jId = mt_rand(1, 6);
        $shopArr['j' . $jId . 'p'] = (int)($shopArr['j' . $jId . 'p'] ?? 0) + 1;
        $win['jewel_id'] = $jId;
        $win['jewel_name'] = $jewelNames[$jId] ?? 'Самоцвет';
      }

      $db->prepare("UPDATE users SET coin = coin + :c, acts = :acts, shop = :shop WHERE id = :uid")
        ->execute([
          ':c'    => $coinGain,
          ':acts' => json_encode($actsArr),
          ':shop' => json_encode($shopArr),
          ':uid'  => $uid,
        ]);
      $db->exec('COMMIT');
      $claimed = true;
      $core->user['travel_time'] = 0;
      $core->user['acts'] = json_encode($actsArr);
      $core->user['shop'] = json_encode($shopArr);
      $time = 0;
    } else {
      $db->exec('ROLLBACK');
    }
  } catch (\Throwable $e) {
    try { $db->exec('ROLLBACK'); } catch (\Throwable $_) {}
  }

  if ($claimed) {
    $core->add($uid, 'exp', $expGain);
    $core->recordActivity($core->user, 'travel', 1);
    if (mt_rand(1, 100) <= $cfg['part_chance']) {
      $colEngine = new \core\Collection();
      $cId = mt_rand(1, 4);
      $pId = mt_rand($cfg['part_min'], $cfg['part_max']);
      $colEngine->addPart($uid, $cId, $pId, 1);
      $win['part_name'] = \core\Collection::$definitions[$cId]['parts'][$pId] ?? 'Деталь';
    }
  }
}

$go = $_GET['go'] ?? false;
if ($go !== false) {
  $go = min(max(1, (int)$go), 4);
  if ($time_t === '' && $time === 0) {
    $h = $tripConfig[$go]['hours'];
    $db = $core->db;
    $db->exec('BEGIN IMMEDIATE');
    try {
      $stmtStart = $db->prepare("UPDATE users SET travel_time = :tt WHERE id = :uid AND travel_time = 0");
      $stmtStart->execute([':tt' => time() + (3600 * $h), ':uid' => $uid]);
      if ($stmtStart->rowCount() > 0) {
        $stmtA = $db->prepare("SELECT acts FROM users WHERE id = :uid LIMIT 1");
        $stmtA->execute([':uid' => $uid]);
        $actsArr = json_decode($stmtA->fetchColumn() ?: '{}', true) ?: [];
        $actsArr['travel_type'] = $go;
        $db->prepare("UPDATE users SET acts = :acts WHERE id = :uid")
          ->execute([':acts' => json_encode($actsArr), ':uid' => $uid]);
        $db->exec('COMMIT');
      } else {
        $db->exec('ROLLBACK');
      }
    } catch (\Throwable $e) {
      try { $db->exec('ROLLBACK'); } catch (\Throwable $_) {}
    }
  }
  header('Location: /travel');
  exit;
}
