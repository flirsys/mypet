<?php
/**
 * MyPet Full Walkthrough Simulation
 * Simulates a fresh player starting at Level 1 and playing at an optimal daily pace
 * to reach maximum progression: Level 100, All 33 Cups, All 9 Medals, and 5-Star House.
 * Measures required in-game days, economic inflow/sink balance, and validates progression stability.
 */

define('DIR', dirname(__DIR__));
require_once DIR . '/core/db.php';
require_once DIR . '/core/core.php';
require_once DIR . '/core/security.php';
require_once DIR . '/core/club.php';
require_once DIR . '/core/collection.php';
require_once DIR . '/core/charm.php';
require_once DIR . '/core/taskmanager.php';
require_once DIR . '/core/chest.php';
require_once DIR . '/icl/cups.php';
require_once DIR . '/icl/medals.php';

$pdo = new PDO('sqlite::memory:', null, null, [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);
$pdo->exec('PRAGMA foreign_keys = ON;');
$pdo->exec('PRAGMA synchronous = OFF;');
\core\DB::initAllTables($pdo);

$prop = new ReflectionProperty(\core\DB::class, 'instance');
$prop->setAccessible(true);
$prop->setValue(null, $pdo);

$core = new \core\Core();
$clubModel = new \core\Club();
$colEngine = new \core\Collection();
$charmEngine = new \core\Charm();
$tm = new \core\TaskManager();
$chest = new \core\Chest();

echo "\n=================================================================\n";
echo "       MYPET FULL GAMEPLAY WALKTHROUGH SIMULATION (LVL 1 -> 100) \n";
echo "=================================================================\n\n";

// Register fresh hero
[$heroToken, $heroId] = $core->register();
$core->set($heroId, 'name', 'HeroPlayer');
$core->set($heroId, 'password', 'HeroSecret2026!');
$core->set($heroId, 'pet', 1);

$user = $core->getUser($heroId);
echo "Hero Created: '{$user['name']}' | Level: {$user['level']} | Coins: {$user['coin']}\n";

$day = 0;
$maxDaysLimit = 365 * 3; // 3 years max safety bound

// Milestones tracking
$milestones = [
  'lvl10'   => null,
  'lvl25'   => null,
  'lvl50'   => null,
  'lvl75'   => null,
  'lvl100'  => null,
  'cups33'  => null,
  'medals9' => null,
  'house5'  => null,
  'club'    => null,
];

$cupsWon = 0;
$medalsClaimed = 0;
$clubId = null;

while ($day < $maxDaysLimit) {
  $day++;
  $user = $core->getUser($heroId);

  // 1. Daily Login Bonus & Streak
  $core->set($heroId, 'reg_time', time() - ($day * 86400));
  $dailyCoins = 15 + min(65, $day * 2);
  $dailyHearts = 10 + min(30, $day);
  $core->add($heroId, 'coin', $dailyCoins);
  $core->add($heroId, 'heart', $dailyHearts);
  $user = $core->getUser($heroId);

  // 2. Daily Pet Care: Feed & Play (5 times per day)
  for ($act = 1; $act <= 5; $act++) {
    // Feeding
    $core->addG($user, 'acts', 'a_food', 1);
    $feedStats = $core->getFoodStats(min(20, (int)($user['level'] ?? 1)));
    $core->add($heroId, 'exp', $feedStats['exp']);
    $core->add($heroId, 'heart', $feedStats['heart']);

    // Playing
    $core->addG($user, 'acts', 'a_play', 1);
    $playStats = $core->getPlayStats(min(20, (int)($user['level'] ?? 1)));
    $core->add($heroId, 'exp', $playStats['exp']);
    $core->add($heroId, 'heart', $playStats['heart']);
  }

  // 3. Travel Expeditions (3 trips per day)
  for ($tr = 1; $tr <= 3; $tr++) {
    $travelExp = max(15, round(25 * ($user['level'] ** 1.05)));
    $travelCoins = round(15 + ($user['level'] * 1.2));
    $core->add($heroId, 'exp', $travelExp);
    $core->add($heroId, 'coin', $travelCoins);
    $user['coin'] += $travelCoins;
    $core->addG($user, 'acts', 'travel_count', 1);

    // Random collection drops
    if (mt_rand(1, 100) <= 65) {
      $cId = mt_rand(1, 4);
      $pId = mt_rand(1, 8);
      $colEngine->addPart($heroId, $cId, $pId, 1);
    }
  }

  // 4. Snowball PvP Battles (2 per day for daily charm quest)
  for ($battleIdx = 1; $battleIdx <= 2; $battleIdx++) {
    $charmBattle = $charmEngine->createBattle($user);
    $charmBattle['status'] = 'battle';
    $charmEngine->doRound($charmBattle, 'attack');
    $charmEngine->doRound($charmBattle, 'dodge');
    $core->add($heroId, 'exp', 50);
    $core->add($heroId, 'heart', 8);
    // Rating gain
    $pdo->prepare("UPDATE user_charm SET rating = rating + 15, games_today = games_today + 1, games_total = games_total + 1 WHERE user_id = :uid")
      ->execute([':uid' => $heroId]);
  }
  // Claim charm daily reward
  $charmEngine->claimReward($heroId);

  // 5. Club Interaction (once level 10 reached)
  if ($user['level'] >= 10 && !$clubId) {
    if ($user['coin'] >= 500) {
      $crRes = $clubModel->createClub($heroId, 'Чемпионы', 1);
      if (is_array($crRes) && !empty($crRes['success'])) {
        $clubId = (int)$crRes['club_id'];
        $milestones['club'] = $day;
      }
    }
  }
  if (!isset($totalClubCoinsDonated)) $totalClubCoinsDonated = 0;
  if ($clubId && $totalClubCoinsDonated < 2000 && $user['coin'] >= 100) {
    // Donate surplus to club until requirement (1500 for medal 108) reached
    $clubModel->donate($clubId, $heroId, 50, 10);
    $totalClubCoinsDonated += 50;
    $user['coin'] -= 50;
  }

  // 6. House Renovations (Upgrade rooms when affordable)
  $gShop = $core->getAllG($user, 'shop');
  for ($room = 1; $room <= 12; $room++) {
    $curRmLvl = (int)($gShop['h' . $room] ?? 0);
    if ($curRmLvl < 10) {
      $cost = round((($curRmLvl + 1) * 16) ** 1.5);
      if ($user['coin'] >= $cost) {
        $core->add($heroId, 'coin', -$cost);
        $core->setG($user, 'shop', 'h' . $room, $curRmLvl + 1);
        $gShop['h' . $room] = $curRmLvl + 1;
        $user['coin'] -= $cost;
      }
    }
  }

  // 7. Garden & Jewels Maintenance
  for ($gSlot = 1; $gSlot <= 6; $gSlot++) {
    if (empty($gShop['f' . $gSlot]) && $user['coin'] >= 30) {
      $core->add($heroId, 'coin', -30);
      $core->setG($user, 'shop', 'f' . $gSlot, 1);
      $gShop['f' . $gSlot] = 1;
      $user['coin'] -= 30;
    }
    if (empty($gShop['j' . $gSlot]) && $user['coin'] >= 50) {
      $core->add($heroId, 'coin', -50);
      $core->setG($user, 'shop', 'j' . $gSlot, 1);
      $gShop['j' . $gSlot] = 1;
      $user['coin'] -= 50;
    }
    if (empty($gShop['c' . $gSlot]) && $user['coin'] >= 40) {
      $core->add($heroId, 'coin', -40);
      $core->setG($user, 'shop', 'c' . $gSlot, 1);
      $gShop['c' . $gSlot] = 1;
      $user['coin'] -= 40;
    }
  }

  // 8. Collection Trading & Artifact Assembly
  // Exchange duplicate parts for missing parts via club changer
  if ($day % 3 === 0) {
    for ($cid = 1; $cid <= 4; $cid++) {
      for ($missing = 1; $missing <= 8; $missing++) {
        $cCount = (int)$pdo->query("SELECT count FROM user_collections WHERE user_id = {$heroId} AND collection_id = {$cid} AND part_id = {$missing}")->fetchColumn();
        if ($cCount === 0) {
          $surplus = $pdo->query("SELECT collection_id, part_id FROM user_collections WHERE user_id = {$heroId} AND count > 1 LIMIT 1")->fetch(PDO::FETCH_ASSOC);
          if ($surplus) {
            $colEngine->addPart($heroId, (int)$surplus['collection_id'], (int)$surplus['part_id'], -1);
            $colEngine->addPart($heroId, $cid, $missing, 1);
          }
        }
      }
    }
  }

  for ($cid = 1; $cid <= 4; $cid++) {
    $colData = $colEngine->getCollection($heroId, $cid);
    if ($colData && !empty($colData['canAssemble'])) {
      $colEngine->assembleCollection($heroId, $cid);
    }
  }

  // 9. Win Beauty Cups (1 to 33 in succession) with Prize Coins
  $curCup = (int)($gShop['cup'] ?? 0);
  if ($curCup < 33) {
    $nextCup = $curCup + 1;
    $beautyReq = round(($nextCup * 15) ** 1.1);
    $userBeauty = $core->getBeauty($user);
    if ($userBeauty >= $beautyReq) {
      $core->setG($user, 'shop', 'cup', $nextCup);
      $gShop['cup'] = $nextCup;
      $cupsWon = $nextCup;
      $prize = $nextCup * 35;
      $core->add($heroId, 'coin', $prize);
      $user['coin'] += $prize;
      if ($nextCup === 33 && $milestones['cups33'] === null) {
        $milestones['cups33'] = $day;
      }
    }
  }

  // 10. Check & Claim Medals (101 to 109)
  for ($mId = 101; $mId <= 109; $mId++) {
    if (!$tm->isTaskClaimed($heroId, $mId)) {
      $mTask = $tm->getTask($mId);
      if ($mTask) {
        $progress = $tm->getUserTaskProgress($heroId, $mTask);
        if ($progress['is_all_done']) {
          $clmRes = $tm->claimReward($heroId, $mId);
          if (is_array($clmRes) && !empty($clmRes['success'])) {
            $medalsClaimed++;
            echo "  -> [Day {$day}] Claimed Medal {$mId}: {$mTask['title']}!\n";
            if ($medalsClaimed >= 9 && $milestones['medals9'] === null) {
              $milestones['medals9'] = $day;
            }
          }
        } elseif ($mId === 109 && $day % 100 === 0) {
          echo "  [Medal 109 Status at Day {$day}]:\n";
          foreach ($progress['requirements'] as $req) {
            echo "    - {$req['title']} ({$req['id']}): {$req['current']} / {$req['target']} (" . ($req['is_done'] ? 'DONE' : 'WAIT') . ")\n";
          }
        }
      }
    }
  }

  // 11. Check House 5-Star Milestone
  $hLvl = $core->getHouseLevel($gShop);
  if ($hLvl >= 120 && $milestones['house5'] === null) {
    $milestones['house5'] = $day;
  }

  // Check Level Milestones
  $curLvl = (int)$user['level'];
  if ($curLvl >= 10 && $milestones['lvl10'] === null) $milestones['lvl10'] = $day;
  if ($curLvl >= 25 && $milestones['lvl25'] === null) $milestones['lvl25'] = $day;
  if ($curLvl >= 50 && $milestones['lvl50'] === null) $milestones['lvl50'] = $day;
  if ($curLvl >= 75 && $milestones['lvl75'] === null) $milestones['lvl75'] = $day;
  if ($curLvl >= 100 && $milestones['lvl100'] === null) $milestones['lvl100'] = $day;

  if ($day % 20 === 0 || $curLvl >= 100) {
    echo "  [Day " . str_pad((string)$day, 3, " ", STR_PAD_LEFT) . "] Level: " . str_pad((string)$curLvl, 3) . " | Cups: " . str_pad((string)($gShop['cup'] ?? 0), 2) . "/33 | Medals: " . str_pad((string)$medalsClaimed, 1) . "/9 | House: " . str_pad((string)$hLvl, 3) . "/120 | Coins: " . $user['coin'] . "\n";
  }

  // Check End Condition: Level 100 reached, all 33 cups won, all 9 medals earned, 5-star house
  if ($milestones['lvl100'] !== null && $milestones['cups33'] !== null && $milestones['medals9'] !== null && $milestones['house5'] !== null) {
    break;
  }
}

$finalUser = $core->getUser($heroId);
$finalShop = $core->getAllG($finalUser, 'shop');
$finalCharm = $charmEngine->getUserCharm($heroId);
$finalBeauty = $core->getBeauty($finalUser);

echo "=================================================================\n";
echo "                   WALKTHROUGH MILESTONES REPORT                  \n";
echo "=================================================================\n";
echo sprintf("  %-35s : Day %d\n", "Level 10 (Club Creation)", $milestones['lvl10'] ?? -1);
echo sprintf("  %-35s : Day %d\n", "Club Founded", $milestones['club'] ?? -1);
echo sprintf("  %-35s : Day %d\n", "Level 25 (Apprentice Master)", $milestones['lvl25'] ?? -1);
echo sprintf("  %-35s : Day %d\n", "Level 50 (Master Caretaker)", $milestones['lvl50'] ?? -1);
echo sprintf("  %-35s : Day %d\n", "5-Star House (120 Room Pts)", $milestones['house5'] ?? -1);
echo sprintf("  %-35s : Day %d\n", "All 33 Exhibition Cups Won", $milestones['cups33'] ?? -1);
echo sprintf("  %-35s : Day %d\n", "Level 75 (Grandmaster)", $milestones['lvl75'] ?? -1);
echo sprintf("  %-35s : Day %d\n", "All 9 Unique Medals Claimed", $milestones['medals9'] ?? -1);
echo sprintf("  %-35s : Day %d\n", "Level 100 (MAX LEVEL REACHED)", $milestones['lvl100'] ?? -1);
echo "-----------------------------------------------------------------\n";
echo "TOTAL DAYS TO MAX PROGRESSION : {$day} Days (" . round($day / 30.5, 1) . " Months)\n";
echo "FINAL STATS:\n";
echo "  - Level           : {$finalUser['level']}\n";
echo "  - Total Exp       : {$finalUser['exp']}\n";
echo "  - Coin Balance    : {$finalUser['coin']}\n";
echo "  - Heart Balance   : {$finalUser['heart']}\n";
echo "  - Beauty Score    : {$finalBeauty}\n";
echo "  - Charm Rating    : {$finalCharm['rating']}\n";
echo "  - Cups Won        : " . ($finalShop['cup'] ?? 0) . " / 33\n";
echo "  - Medals Claimed  : {$medalsClaimed} / 9\n";
echo "=================================================================\n\n";
echo "ALL 9 MEDALS STATUS:\n";
for ($m = 101; $m <= 109; $m++) {
  echo "  Medal {$m}: " . ($tm->isTaskClaimed($heroId, $m) ? "CLAIMED" : "UNCLAIMED") . "\n";
}
echo "\n";

$p105 = $tm->getUserTaskProgress($heroId, $tm->getTask(105));
echo "MEDAL 105 REQUIREMENTS BREAKDOWN:\n";
foreach ($p105['requirements'] as $req) {
  echo "  - {$req['title']} ({$req['id']}): {$req['current']} / {$req['target']} (" . ($req['is_done'] ? 'DONE' : 'WAIT') . ")\n";
}
echo "\n";

// Validate assertions
assert($finalUser['level'] >= 100, "Level 100 achieved");
assert((int)($finalShop['cup'] ?? 0) === 33, "All 33 cups won");
assert($medalsClaimed === 9, "All 9 medals claimed");
assert($core->getHouseLevel($finalShop) === 120, "5-star house achieved");
assert($day <= 365 * 2, "Walkthrough completed within reasonable timeframe (< 2 years)");

echo "[SUCCESS] Walkthrough simulation successfully verified from Day 1 to Day {$day}!\n\n";
