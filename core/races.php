<?php
namespace core;

use PDO;

class Races {
  public PDO $db;
  public const TRACK_DISTANCE = 1000;

  public function __construct() {
    $this->db = DB::get();
  }

  public static function getSmallAvatar(int $pet): string {
    $petId = max(0, $pet);
    $candidate = '/view/image/avatar_s' . $petId . '.png';
    if (defined('DIR') && file_exists(DIR . $candidate)) {
      return $candidate . '?v=2';
    }
    return '/view/image/avatar_s1.png?v=2';
  }

  public function getUserRaces(int $userId): array {
    $today = (int)date('Ymd');
    $stmt = $this->db->prepare("SELECT * FROM user_races WHERE user_id = :uid LIMIT 1");
    $stmt->execute([':uid' => $userId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
      $this->db->prepare("
        INSERT INTO user_races (user_id, rating, wins_today, games_today, games_total, reward_claimed, last_day)
        VALUES (:uid, 1000, 0, 0, 0, 0, :today)
      ")->execute([':uid' => $userId, ':today' => $today]);
      return [
        'user_id'        => $userId,
        'rating'         => 1000,
        'wins_today'     => 0,
        'games_today'    => 0,
        'games_total'    => 0,
        'reward_claimed' => 0,
        'last_day'       => $today,
      ];
    }

    if ((int)$row['last_day'] !== $today) {
      $this->db->prepare("
        UPDATE user_races
        SET wins_today = 0, games_today = 0, reward_claimed = 0, last_day = :today
        WHERE user_id = :uid
      ")->execute([':today' => $today, ':uid' => $userId]);
      $row['wins_today'] = 0;
      $row['games_today'] = 0;
      $row['reward_claimed'] = 0;
      $row['last_day'] = $today;
    }

    return $row;
  }

  public function getLeague(int $rating): string {
    return match(true) {
      $rating >= 2500 => 'Лига чемпионов',
      $rating >= 2000 => 'Золотая лига',
      $rating >= 1500 => 'Серебряная лига',
      $rating >= 1000 => 'Бронзовая лига',
      default         => 'Лига новичков',
    };
  }

  public function claimDailyReward(int $userId): array|string {
    $data = $this->getUserRaces($userId);
    if ((int)$data['wins_today'] < 2) {
      return 'Задание еще не выполнено. Станьте призером скачек 2 раза.';
    }
    if ((int)$data['reward_claimed'] === 1) {
      return 'Награда уже получена сегодня.';
    }

    $claimed = DB::transaction(function (PDO $pdo) use ($userId) {
      $stmt = $pdo->prepare("
        UPDATE user_races
        SET reward_claimed = 1
        WHERE user_id = :uid AND wins_today >= 2 AND reward_claimed = 0
      ");
      $stmt->execute([':uid' => $userId]);
      if ($stmt->rowCount() <= 0) {
        return false;
      }

      $core = new Core();
      $core->add($userId, 'coin', 5);
      $core->add($userId, 'heart', 300);
      $core->add($userId, 'exp', 300);
      return true;
    });

    if (!$claimed) {
      $fresh = $this->getUserRaces($userId);
      if ((int)$fresh['wins_today'] < 2) {
        return 'Задание еще не выполнено. Станьте призером скачек 2 раза.';
      }
      return 'Награда уже получена сегодня.';
    }

    return ['success' => true, 'coin' => 5, 'heart' => 300, 'exp' => 300];
  }

  public function createRace(array $user): array {
    $raceData = $this->getUserRaces((int)$user['id']);
    $userRating = (int)$raceData['rating'];
    $userBeauty = max(15, (int)($user['beauty'] ?? 50));
    $core = new Core();
    $gTrain = $core->getAllG($user, 'train') ?: [];
    $agility = Core::getAgilityBonuses((int)($gTrain['glade'] ?? 0));

    $opponents = $this->generateOpponents($userRating, (int)$user['id'], $userBeauty, (int)$agility['level']);

    $participants = [];
    $participants[0] = [
      'id'         => (int)$user['id'],
      'name'       => $user['name'],
      'pet'        => (int)($user['pet'] ?? 1),
      'level'      => max(1, (int)($user['level'] ?? 1)),
      'rating'     => $userRating,
      'beauty'     => $userBeauty,
      'agility'    => (int)$agility['level'],
      'distance'   => 20, // starts at 2% just like mpets.mobi
      'finish_sec' => null,
      'is_favorite'=> false,
      'is_player'  => true,
    ];

    foreach ($opponents as $i => $opp) {
      $participants[$i + 1] = [
        'id'         => $opp['id'],
        'name'       => $opp['name'],
        'pet'        => $opp['pet'],
        'rating'     => $opp['rating'],
        'beauty'     => $opp['beauty'],
        'agility'    => $opp['agility'],
        'distance'   => 20,
        'finish_sec' => null,
        'is_favorite'=> false,
        'is_player'  => false,
      ];
    }

    // Mark highest-rating racer as favorite (consistent with Snowballs)
    $maxR = -1;
    $favIdx = 0;
    foreach ($participants as $idx => $p) {
      if ((int)$p['rating'] > $maxR) {
        $maxR = (int)$p['rating'];
        $favIdx = $idx;
      }
    }
    $participants[$favIdx]['is_favorite'] = true;

    return [
      'id'              => uniqid('race_', true),
      'start_time'      => time() + 5,
      'race_started_at' => null,
      'round'           => 1,
      'status'          => 'starting',
      'target_index'    => 1,
      'push_charge'     => 100, // 100% ready; refills on Бежать, 40% after consecutive push
      'participants'    => $participants,
      'log'             => [],
      'ended'           => false,
      'results'         => null,
    ];
  }

  private function generateOpponents(int $centerRating, int $excludeUserId, int $playerBeauty, int $playerAgility = 0): array {
    $core = new Core();
    $stmt = $this->db->prepare("
      SELECT u.id, u.name, u.pet, u.level, u.shop, u.train, COALESCE(r.rating, 1000) as rating
      FROM users u
      LEFT JOIN user_races r ON r.user_id = u.id
      WHERE u.id != :exclude_id AND u.pet IS NOT NULL
      ORDER BY ABS(COALESCE(r.rating, 1000) - :center_rating) ASC
      LIMIT 12
    ");
    $stmt->execute([':exclude_id' => $excludeUserId, ':center_rating' => $centerRating]);
    $realUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    shuffle($realUsers);

    // Fair competitive tiers around player's own beauty & agility so maxed DB accounts don't lap newcomers
    $tiers = [
      [0.78, 0.86],
      [0.88, 0.96],
      [0.95, 1.04],
      [1.04, 1.13],
    ];
    shuffle($tiers);

    $scaleBeauty = static function (int $rawBeauty, int $pBeauty, array $tier): int {
      $minB = max(15, (int)round($pBeauty * $tier[0]));
      $maxB = max($minB, (int)round($pBeauty * $tier[1]));
      if ($rawBeauty >= $minB && $rawBeauty <= $maxB) {
        return $rawBeauty;
      }
      return mt_rand($minB, $maxB);
    };
    $scaleAgility = static function (int $rawAgi, int $pAgi): int {
      $minA = max(0, $pAgi - 3);
      $maxA = $pAgi + 3;
      if ($rawAgi >= $minA && $rawAgi <= $maxA) {
        return $rawAgi;
      }
      return mt_rand($minA, $maxA);
    };

    $opponents = [];
    foreach ($realUsers as $u) {
      if (count($opponents) >= 4) break;
      $slot = count($opponents);
      $rawB = max(15, (int)$core->getBeauty($u));
      $gT = $core->getAllG($u, 'train') ?: [];
      $rawA = (int)($gT['glade'] ?? 0);
      $opponents[] = [
        'id'      => (int)$u['id'],
        'name'    => $u['name'],
        'pet'     => (int)($u['pet'] ?? 1),
        'rating'  => (int)$u['rating'],
        'beauty'  => $scaleBeauty($rawB, $playerBeauty, $tiers[$slot]),
        'agility' => $scaleAgility($rawA, $playerAgility),
      ];
    }

    if (count($opponents) < 4) {
      $bots = [
        ['name' => 'Вихрь', 'pet' => 3],
        ['name' => 'Молния', 'pet' => 7],
        ['name' => 'Стрела', 'pet' => 9],
        ['name' => 'Граф', 'pet' => 11],
        ['name' => 'Искорка', 'pet' => 5],
        ['name' => 'Буря', 'pet' => 12],
      ];
      shuffle($bots);
      $idx = 0;
      while (count($opponents) < 4) {
        $slot = count($opponents);
        $b = $bots[$idx++] ?? ['name' => 'Жокей', 'pet' => 1];
        $opponents[] = [
          'id'      => -($slot + 1),
          'name'    => $b['name'],
          'pet'     => $b['pet'],
          'rating'  => max(100, $centerRating + mt_rand(-120, 120)),
          'beauty'  => $scaleBeauty(0, $playerBeauty, $tiers[$slot]),
          'agility' => $scaleAgility(-1, $playerAgility),
        ];
      }
    }

    return $opponents;
  }

  public function cycleTarget(array &$race, ?int $explicitIdx = null): void {
    if ($explicitIdx !== null && $explicitIdx > 0 && isset($race['participants'][$explicitIdx])) {
      $race['target_index'] = $explicitIdx;
      return;
    }
    $curr = (int)($race['target_index'] ?? 1);
    $next = $curr + 1;
    if ($next > 4) $next = 1;
    $race['target_index'] = $next;
  }

  public function doTurn(array &$race, string $action, ?int $targetOverride = null): void {
    if (!empty($race['ended'])) return;
    if (($race['status'] ?? '') === 'starting') {
      $race['status'] = 'race';
      $race['race_started_at'] = time();
    }
    if (empty($race['race_started_at'])) {
      $race['race_started_at'] = time();
    }
    if ($targetOverride !== null && $targetOverride > 0 && isset($race['participants'][$targetOverride])) {
      $race['target_index'] = $targetOverride;
    }

    $player = &$race['participants'][0];
    $targetIdx = (int)$race['target_index'];
    $speedScale = 1 + min(0.55, log(max(10, $player['beauty']), 10) * 0.11) + min(0.22, $player['agility'] * 0.0055);
    $elapsed = max(3 * (int)$race['round'], time() - (int)$race['race_started_at']);

    if ($action === 'push' && isset($race['participants'][$targetIdx])) {
      $chargeMult = ((int)($race['push_charge'] ?? 100) >= 100) ? 1.0 : 0.60;
      $step = (int)round(mt_rand(112, 148) * $speedScale);
      $pushSlow = (int)round(mt_rand(85, 125) * $chargeMult * (1 + min(0.25, $player['agility'] * 0.006)));
      $player['distance'] += $step;
      $race['participants'][$targetIdx]['distance'] = max(20, $race['participants'][$targetIdx]['distance'] - $pushSlow);
      $race['push_charge'] = 40;
      $race['log'][] = [
        'color' => '#0F64C3',
        'text'  => 'Вы толкнули ' . $race['participants'][$targetIdx]['name'] . ' (-' . $pushSlow . ') и пробежали ' . $step,
      ];
    } else {
      $isBurst = (mt_rand(1, 100) <= 14);
      $step = (int)round(mt_rand(130, 168) * $speedScale) + ($isBurst ? 22 : 0);
      $player['distance'] += $step;
      $race['push_charge'] = 100;
      $race['log'][] = [
        'color' => 'green',
        'text'  => $isBurst
          ? 'Отличный рывок! Ваша лошадка промчалась на ' . $step
          : 'Вы пришпорили лошадку на ' . $step,
      ];
    }

    if ($player['distance'] >= self::TRACK_DISTANCE && $player['finish_sec'] === null) {
      $player['finish_sec'] = $elapsed;
    }

    // Bots advance; cap leader-push to at most 1 bot per round so player is never gang-pushed
    $leaderIdx = 0;
    $maxD = -1;
    foreach ($race['participants'] as $i => $p) {
      if ($p['distance'] > $maxD) {
        $maxD = $p['distance'];
        $leaderIdx = $i;
      }
    }

    $leaderPushedThisRound = false;
    for ($i = 1; $i <= 4; $i++) {
      $bot = &$race['participants'][$i];
      if ($bot['distance'] >= self::TRACK_DISTANCE) continue;
      $bScale = 1 + min(0.55, log(max(10, $bot['beauty']), 10) * 0.11) + min(0.22, $bot['agility'] * 0.0055);
      if (!$leaderPushedThisRound && $leaderIdx !== $i && mt_rand(1, 100) <= 16) {
        $leaderPushedThisRound = true;
        $bStep = (int)round(mt_rand(85, 120) * $bScale);
        $bSlow = mt_rand(25, 45);
        $bot['distance'] += $bStep;
        if ($race['participants'][$leaderIdx]['distance'] < self::TRACK_DISTANCE) {
          $race['participants'][$leaderIdx]['distance'] = max(20, $race['participants'][$leaderIdx]['distance'] - $bSlow);
          if ($leaderIdx === 0) {
            $race['log'][] = [
              'color' => '#F00',
              'text'  => $bot['name'] . ' толкнул(а) вашу лошадку (-' . $bSlow . ')',
            ];
          }
        }
      } else {
        $bot['distance'] += (int)round(mt_rand(120, 158) * $bScale);
      }
      if ($bot['distance'] >= self::TRACK_DISTANCE && $bot['finish_sec'] === null) {
        $bot['finish_sec'] = $elapsed;
      }
    }
    unset($bot);

    $race['round']++;
    if (count($race['log']) > 6) {
      $race['log'] = array_slice($race['log'], -6);
    }

    // Finish race as soon as player finishes OR 3 participants finish OR max rounds hit
    $finishedCount = 0;
    foreach ($race['participants'] as $p) {
      if ($p['distance'] >= self::TRACK_DISTANCE) $finishedCount++;
    }
    if ($player['distance'] >= self::TRACK_DISTANCE || $finishedCount >= 3 || $race['round'] > 12) {
      $this->finishRace($race);
    }
  }

  public function finishRace(array &$race): void {
    $race['ended'] = true;
    $race['status'] = 'finished';

    $baseElapsed = max(12, (int)$race['round'] * 3, time() - (int)($race['race_started_at'] ?? time()));

    $order = [];
    foreach ($race['participants'] as $idx => $p) {
      $dist = (int)$p['distance'];
      $sec = $p['finish_sec'];
      if ($sec === null) {
        $remaining = max(0, self::TRACK_DISTANCE - $dist);
        $sec = $baseElapsed + (int)ceil($remaining / 45);
      }
      $order[] = [
        'idx'       => $idx,
        'distance'  => $dist,
        'sec'       => (int)$sec,
        'rating'    => (int)$p['rating'],
        'name'      => $p['name'],
        'id'        => (int)$p['id'],
        'pet'       => (int)$p['pet'],
        'is_player' => !empty($p['is_player']),
      ];
    }
    usort($order, fn($a, $b) => ($b['distance'] <=> $a['distance']) ?: ($a['sec'] <=> $b['sec']) ?: ($b['rating'] <=> $a['rating']));

    // Ensure strictly increasing display finish seconds matching standing order
    $prevSec = 0;
    foreach ($order as &$row) {
      if ($prevSec > 0 && $row['sec'] <= $prevSec) {
        $row['sec'] = $prevSec + mt_rand(1, 2);
      }
      $prevSec = $row['sec'];
    }
    unset($row);

    $playerPlace = 5;
    foreach ($order as $pos => $row) {
      if ($row['is_player']) {
        $playerPlace = $pos + 1;
        break;
      }
    }

    $ratingDeltas = [1 => 30, 2 => 18, 3 => 8, 4 => -10, 5 => -20];
    $delta = $ratingDeltas[$playerPlace] ?? -10;

    $player = $race['participants'][0];
    $userId = (int)$player['id'];
    $playerLvl = max(1, (int)($player['level'] ?? 1));
    $before = $this->getUserRaces($userId);
    $gamesToday = (int)$before['games_today'];
    $newRating = max(100, (int)$before['rating'] + $delta);
    $isPodium = ($playerPlace <= 3);

    $heartMult = match($playerPlace) { 1 => 1.0, 2 => 0.65, 3 => 0.4, default => 0.1 };
    $rewardHearts = (int)round((45 + $playerLvl * 28) * $heartMult);
    $rewardExp = (int)round((15 + $playerLvl * 6) * $heartMult);
    if ($gamesToday >= 10) {
      $rewardHearts = max(10, (int)round($rewardHearts * 0.1));
      $rewardExp = max(5, (int)round($rewardExp * 0.2));
    }

    $dropText = null;
    if ($playerPlace === 1 && $gamesToday < 10 && mt_rand(1, 100) <= 25) {
      if (mt_rand(1, 2) === 1) {
        $coll = new Collection();
        $cId = mt_rand(1, 4);
        $pId = mt_rand(1, 8);
        $coll->addPart($userId, $cId, $pId, 1);
        $dropText = 'деталь коллекции: ' . (Collection::$definitions[$cId]['parts'][$pId] ?? 'Деталь');
      } else {
        $core = new Core();
        $uRow = $core->getUser($userId);
        $jId = mt_rand(1, 6);
        if ($uRow) $core->addG($uRow, 'shop', 'j' . $jId . 'p', 1);
        $jNames = [1 => 'Сапфир', 2 => 'Аметист', 3 => 'Изумруд', 4 => 'Топаз', 5 => 'Янтарь', 6 => 'Рубин'];
        $dropText = 'самоцвет: ' . ($jNames[$jId] ?? 'Камень');
      }
    }

    DB::transaction(function (PDO $pdo) use ($newRating, $isPodium, $userId, $rewardHearts, $rewardExp, $playerPlace) {
      $pdo->prepare("
        UPDATE user_races
        SET rating = :r,
            wins_today = wins_today + :w,
            games_today = games_today + 1,
            games_total = games_total + 1
        WHERE user_id = :uid
      ")->execute([
        ':r'   => $newRating,
        ':w'   => $isPodium ? 1 : 0,
        ':uid' => $userId,
      ]);

      $core = new Core();
      if ($rewardHearts > 0) $core->add($userId, 'heart', $rewardHearts);
      if ($rewardExp > 0) $core->add($userId, 'exp', $rewardExp);
      $marathonPts = $playerPlace === 1 ? 5 : ($isPodium ? 3 : 2);
      Event::addScore($userId, 'races', $marathonPts);
    });

    $race['results'] = [
      'place'         => $playerPlace,
      'is_podium'     => $isPodium,
      'rating_change' => $delta,
      'new_rating'    => $newRating,
      'hearts'        => $rewardHearts,
      'exp'           => $rewardExp,
      'drop_text'     => $dropText,
      'standings'     => $order,
    ];
  }
}
