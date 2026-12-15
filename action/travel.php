<?php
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
  $lvl = max(1, (int)$core->user['level']);
  $tripType = (int)($core->getG($core->user, 'acts', 'travel_type') ?: 1);
  $cfg = $tripConfig[$tripType] ?? $tripConfig[1];

  $baseExp = mt_rand(12, 24) * ($lvl ** 1.08);
  $expGain = max(5, (int)round($baseExp * $cfg['exp_mult']));
  $coinGain = $cfg['coins'] > 0 ? ($cfg['coins'] + (int)floor($lvl / 15)) : 0;

  $win = ['exp' => $expGain, 'coins' => $coinGain];
  $core->add($core->user['id'], 'exp', $expGain);
  if ($coinGain > 0) {
    $core->add($core->user['id'], 'coin', $coinGain);
  }
  $core->set($core->user['id'], 'travel_time', 0);
  $core->setG($core->user, 'acts', 'travel_type', 0);
  $core->addG($core->user, 'acts', 'travel_count', 1);
  $core->recordActivity($core->user, 'travel', 1);

  if (mt_rand(1, 100) <= $cfg['part_chance']) {
    $colEngine = new \core\Collection();
    $cId = mt_rand(1, 4);
    $pId = mt_rand($cfg['part_min'], $cfg['part_max']);
    $colEngine->addPart((int)$core->user['id'], $cId, $pId, 1);
    $win['part_name'] = \core\Collection::$definitions[$cId]['parts'][$pId] ?? 'Деталь';
  }

  if ($cfg['jewel_chance'] > 0 && mt_rand(1, 100) <= $cfg['jewel_chance']) {
    $jId = mt_rand(1, 6);
    $core->addG($core->user, 'shop', 'j' . $jId . 'p', 1);
    $win['jewel_id'] = $jId;
    $win['jewel_name'] = $jewelNames[$jId] ?? 'Самоцвет';
  }
}

$go = $_GET['go'] ?? false;
if ($go !== false) {
  $go = min(max(1, (int)$go), 4);
  if ($time_t === '' && $time === 0) {
    $h = $tripConfig[$go]['hours'];
    $core->setG($core->user, 'acts', 'travel_type', $go);
    $core->set($core->user['id'], 'travel_time', time() + (3600 * $h));
  }
  header('Location: /travel');
  exit;
}
