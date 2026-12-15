<?php
namespace core;

use PDO;

class Charm {
  public PDO $db;

  public function __construct() {
    $this->db = DB::get();
  }

  public function getUserCharm(int $userId): array {
    $today = (int)date('Ymd');
    $stmt = $this->db->prepare("SELECT * FROM user_charm WHERE user_id = :uid LIMIT 1");
    $stmt->execute([':uid' => $userId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
      $stmtIns = $this->db->prepare("
        INSERT INTO user_charm (user_id, rating, games_today, games_total, reward_claimed, last_day)
        VALUES (:uid, 1000, 0, 0, 0, :today)
      ");
      $stmtIns->execute([':uid' => $userId, ':today' => $today]);
      return [
        'user_id' => $userId,
        'rating' => 1000,
        'games_today' => 0,
        'games_total' => 0,
        'reward_claimed' => 0,
        'last_day' => $today
      ];
    }

    // Reset daily quest on new day
    if ((int)$row['last_day'] !== $today) {
      $this->db->prepare("UPDATE user_charm SET games_today = 0, reward_claimed = 0, last_day = :today WHERE user_id = :uid")
        ->execute([':today' => $today, ':uid' => $userId]);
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
      default         => 'Деревянная лига'
    };
  }

  public function claimReward(int $userId): array|string {
    $data = $this->getUserCharm($userId);
    if ((int)$data['games_today'] < 2) {
      return 'Задание еще не выполнено. Проведите 2 игры в снежки.';
    }
    if ((int)$data['reward_claimed'] === 1) {
      return 'Награда уже получена сегодня.';
    }

    $claimed = DB::transaction(function (PDO $pdo) use ($userId) {
      $stmt = $pdo->prepare("
        UPDATE user_charm
        SET reward_claimed = 1
        WHERE user_id = :uid AND games_today >= 2 AND reward_claimed = 0
      ");
      $stmt->execute([':uid' => $userId]);
      if ($stmt->rowCount() <= 0) {
        return false;
      }

      $core = new Core();
      $core->add($userId, 'coin', 5);
      $core->add($userId, 'exp', 100);
      return true;
    });

    if (!$claimed) {
      $fresh = $this->getUserCharm($userId);
      if ((int)$fresh['games_today'] < 2) {
        return 'Задание еще не выполнено. Проведите 2 игры в снежки.';
      }
      return 'Награда уже получена сегодня.';
    }

    return ['success' => true, 'coin' => 5, 'exp' => 100];
  }

  public function createBattle(array $user): array {
    $charmData = $this->getUserCharm((int)$user['id']);
    $userRating = (int)$charmData['rating'];
    $userBeauty = max(10, (int)($user['beauty'] ?? 50));
    $core = new Core();
    $gTrain = $core->getAllG($user, 'train') ?: [];
    $agility = Core::getAgilityBonuses((int)($gTrain['glade'] ?? 0));

    $opponents = $this->generateOpponents($userRating, (int)$user['id'], $userBeauty);

    $participants = [];

    // Player
    $userShield = 500 + (int)round(($userBeauty / 7) * 3);
    $participants[0] = [
      'id' => (int)$user['id'],
      'name' => $user['name'],
      'pet' => (int)($user['pet'] ?? 1),
      'level' => max(1, (int)($user['level'] ?? 1)),
      'rating' => $userRating,
      'beauty' => $userBeauty,
      'shield' => $userShield,
      'max_shield' => $userShield,
      'last_damage' => 0,
      'alive' => true,
      'kills' => 0,
      'is_favorite' => false,
      'is_player' => true
    ];

    foreach ($opponents as $i => $opp) {
      $oppShield = 500 + (int)round(($opp['beauty'] / 7) * 3);
      $participants[$i + 1] = [
        'id' => $opp['id'],
        'name' => $opp['name'],
        'pet' => $opp['pet'],
        'rating' => $opp['rating'],
        'beauty' => $opp['beauty'],
        'shield' => $oppShield,
        'max_shield' => $oppShield,
        'last_damage' => 0,
        'alive' => true,
        'kills' => 0,
        'is_favorite' => false,
        'is_player' => false
      ];
    }

    // Determine favorite
    $maxR = -1;
    $favIdx = 0;
    foreach ($participants as $idx => $p) {
      if ($p['rating'] > $maxR) {
        $maxR = $p['rating'];
        $favIdx = $idx;
      }
    }
    $participants[$favIdx]['is_favorite'] = true;

    return [
      'id' => uniqid('charm_', true),
      'round' => 1,
      'status' => 'starting',
      'start_time' => time() + 5,
      'target_index' => 1,
      'dodge_chance' => 50 + $agility['dodge_pct'],
      'consec_dodges' => 0,
      'participants' => $participants,
      'log' => [],
      'ended' => false,
      'results' => null
    ];
  }

  private function generateOpponents(int $centerRating, int $excludeUserId, int $playerBeauty = 100): array {
    $core = new Core();
    $stmt = $this->db->prepare("
      SELECT u.id, u.name, u.pet, u.level, u.shop, u.train, COALESCE(c.rating, 1000) as rating
      FROM users u
      LEFT JOIN user_charm c ON c.user_id = u.id
      WHERE u.id != :exclude_id AND u.pet IS NOT NULL
      ORDER BY ABS(COALESCE(c.rating, 1000) - :center_rating) ASC
      LIMIT 12
    ");
    $stmt->execute([
      ':exclude_id' => $excludeUserId,
      ':center_rating' => $centerRating
    ]);
    $realUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    shuffle($realUsers);

    $opponents = [];
    $needed = 4;
    foreach ($realUsers as $u) {
      if (count($opponents) >= $needed) break;
      $beauty = $core->getBeauty($u);
      $opponents[] = [
        'id' => (int)$u['id'],
        'name' => $u['name'],
        'pet' => (int)($u['pet'] ?? 1),
        'rating' => (int)$u['rating'],
        'beauty' => max(15, $beauty),
        'is_real_player' => true
      ];
    }

    // Supplement with balanced bots around player's beauty & rating
    if (count($opponents) < $needed) {
      $fallbackPool = [
        ['name' => 'Nastya_boots', 'pet' => 13],
        ['name' => 'tutturu', 'pet' => 9],
        ['name' => 'звезда лорд', 'pet' => 7],
        ['name' => 'муся813', 'pet' => 1],
        ['name' => 'SnowTiger', 'pet' => 3],
        ['name' => 'Blizzard', 'pet' => 6],
        ['name' => 'Пломбир', 'pet' => 1],
        ['name' => 'Буран', 'pet' => 12],
      ];
      shuffle($fallbackPool);
      $fbIdx = 0;
      while (count($opponents) < $needed) {
        $fb = $fallbackPool[$fbIdx++] ?? ['name' => 'Снежок', 'pet' => 1];
        $ratingOffset = mt_rand(-150, 150);
        $oppRating = max(100, $centerRating + $ratingOffset);
        $oppBeauty = max(15, (int)round($playerBeauty * (mt_rand(85, 115) / 100)));
        $opponents[] = [
          'id' => -(count($opponents) + 1),
          'name' => $fb['name'],
          'pet' => $fb['pet'],
          'rating' => $oppRating,
          'beauty' => $oppBeauty,
          'is_real_player' => false
        ];
      }
    }

    return $opponents;
  }

  private function renderParticipantLabel(array $participant, string $colorStyle = ''): string {
    $safeName = Security::escape((string)($participant['name'] ?? 'Питомец'));
    $styleAttr = $colorStyle !== '' ? ' style="color: ' . $colorStyle . '"' : '';
    if ((int)($participant['id'] ?? 0) > 0) {
      $uid = (int)$participant['id'];
      return '<a href="/view_profile?pet_id=' . $uid . '" class="td_no"' . $styleAttr . '>' . $safeName . '</a>';
    }
    return '<span' . $styleAttr . '>' . $safeName . '</span>';
  }

  public function doRound(array &$battle, string $playerAction): void {
    if ($battle['status'] !== 'battle' || $battle['ended']) {
      return;
    }

    $player = &$battle['participants'][0];
    if (!$player['alive']) {
      $this->finishBattle($battle);
      return;
    }

    $playerDodging = ($playerAction === 'dodge');
    $targetIdx = $battle['target_index'];
    if ($playerDodging) {
      $battle['consec_dodges'] = (int)($battle['consec_dodges'] ?? 0) + 1;
    } else {
      $battle['consec_dodges'] = 0;
    }
    $effectiveDodge = $playerDodging && ((int)$battle['consec_dodges'] <= 2);
    $dodgeChance = min(80, max(50, (int)($battle['dodge_chance'] ?? 55)));

    // 1. Player attack
    if ($playerAction === 'attack') {
      if (isset($battle['participants'][$targetIdx]) && $battle['participants'][$targetIdx]['alive']) {
        $target = &$battle['participants'][$targetIdx];
        $baseDmg = 40 + (int)round(($player['beauty'] / 7) * 3 * 0.12);
        $dmg = max(15, (int)round($baseDmg * mt_rand(85, 115) / 100));
        $target['shield'] -= $dmg;
        $target['last_damage'] = $dmg;

        $targetLabel = $this->renderParticipantLabel($target);
        $battle['log'][] = [
          'type' => 'hit',
          'color' => '#2b7a0b',
          'text' => "Вы бросили в {$targetLabel} снежком на {$dmg}"
        ];

        if ($target['shield'] <= 0) {
          $target['shield'] = 0;
          $target['alive'] = false;
          $player['kills']++;
          $targetKoLabel = $this->renderParticipantLabel($target, '#0F64C3');
          $battle['log'][] = [
            'type' => 'knockout',
            'color' => '#0F64C3',
            'text' => "Вы выбили {$targetKoLabel}"
          ];
          $this->cycleTarget($battle);
        }
      }
    } elseif ($playerDodging) {
      $battle['log'][] = [
        'type' => 'dodge',
        'color' => '#666',
        'text' => $effectiveDodge
          ? "Вы приготовились к увороту (шанс {$dodgeChance}%)"
          : "Соперники разгадали ваш постоянный уворот — пора атаковать!"
      ];
    }

    // 2. Bots actions
    $aliveBots = [];
    foreach ($battle['participants'] as $idx => $p) {
      if ($idx > 0 && $p['alive']) {
        $aliveBots[] = $idx;
      }
    }

    foreach ($aliveBots as $bIdx) {
      $bot = &$battle['participants'][$bIdx];
      if (!$bot['alive']) continue;

      $possibleTargets = [];
      foreach ($battle['participants'] as $pIdx => $p) {
        if ($pIdx !== $bIdx && $p['alive']) {
          $possibleTargets[] = $pIdx;
        }
      }
      if (empty($possibleTargets)) break;

      $botTargetIdx = $possibleTargets[array_rand($possibleTargets)];
      $botTarget = &$battle['participants'][$botTargetIdx];

      $baseDmg = 35 + (int)round(($bot['beauty'] / 7) * 3 * 0.11);
      $dmg = max(10, (int)round($baseDmg * mt_rand(85, 115) / 100));

      $botLabel = $this->renderParticipantLabel($bot);
      $safeBotName = Security::escape((string)($bot['name'] ?? 'Питомец'));
      $safeBotTargetName = Security::escape((string)($botTarget['name'] ?? 'Питомец'));

      if ($botTargetIdx === 0 && $effectiveDodge && mt_rand(1, 100) <= $dodgeChance) {
        $battle['log'][] = [
          'type' => 'miss',
          'color' => '#2b7a0b',
          'text' => "{$botLabel} бросил(а) в Вас снежком, но Вы увернулись!"
        ];
        continue;
      }

      $botTarget['shield'] -= $dmg;
      $botTarget['last_damage'] = $dmg;

      if ($botTargetIdx === 0) {
        $botRedLabel = $this->renderParticipantLabel($bot, '#F00');
        $battle['log'][] = [
          'type' => 'incoming',
          'color' => '#F00',
          'text' => "{$botRedLabel} бросил(а) в <a href=\"/profile\" class=\"td_no\" style=\"color: #F00\">Вас</a> снежком на {$dmg}"
        ];
      } else {
        $battle['log'][] = [
          'type' => 'hit',
          'color' => '#666',
          'text' => "{$safeBotName} попал(а) в {$safeBotTargetName} на {$dmg}"
        ];
      }

      if ($botTarget['shield'] <= 0) {
        $botTarget['shield'] = 0;
        $botTarget['alive'] = false;
        $bot['kills']++;
        $botKoLabel = $this->renderParticipantLabel($bot, '#0F64C3');
        $targetKoLabel = $this->renderParticipantLabel($botTarget, '#0F64C3');
        $battle['log'][] = [
          'type' => 'knockout',
          'color' => '#0F64C3',
          'text' => "{$botKoLabel} выбил(а) {$targetKoLabel}"
        ];
        if ($botTargetIdx === $battle['target_index']) {
          $this->cycleTarget($battle);
        }
      }
    }

    $battle['round']++;

    $aliveCount = 0;
    foreach ($battle['participants'] as $p) {
      if ($p['alive']) $aliveCount++;
    }

    if ($aliveCount <= 1 || !$battle['participants'][0]['alive']) {
      $this->finishBattle($battle);
    }
  }

  public function cycleTarget(array &$battle): void {
    $aliveIndices = [];
    foreach ($battle['participants'] as $idx => $p) {
      if ($idx > 0 && $p['alive']) {
        $aliveIndices[] = $idx;
      }
    }
    if (empty($aliveIndices)) {
      $battle['target_index'] = 1;
      return;
    }
    $curr = $battle['target_index'];
    $next = null;
    foreach ($aliveIndices as $idx) {
      if ($idx > $curr) {
        $next = $idx;
        break;
      }
    }
    $battle['target_index'] = $next !== null ? $next : $aliveIndices[0];
  }

  public function finishBattle(array &$battle): void {
    $battle['status'] = 'finished';
    $battle['ended'] = true;

    $player = $battle['participants'][0];
    $playerWon = $player['alive'];

    $results = [];
    foreach ($battle['participants'] as $idx => $p) {
      if ($idx === 0) {
        $ratingChange = $playerWon ? mt_rand(25, 35) : -mt_rand(10, 20);
        $newRating = max(100, $p['rating'] + $ratingChange);
      } else {
        // System played for offline player: their rating does not change!
        $ratingChange = 0;
        $newRating = (int)$p['rating'];
      }
      $results[$idx] = [
        'id' => $p['id'],
        'name' => $p['name'],
        'pet' => $p['pet'],
        'rating_change' => $ratingChange,
        'new_rating' => $newRating,
        'is_favorite' => $p['is_favorite'],
        'is_player' => ($idx === 0),
        'is_real_player' => !empty($p['is_real_player'])
      ];
    }

    $userId = (int)$player['id'];
    $charmBefore = $this->getUserCharm($userId);
    $gamesTodayBefore = (int)($charmBefore['games_today'] ?? 0);
    $playerLvl = max(1, (int)($player['level'] ?? 1));

    // Level-scaled hearts + 10 full-reward games/day cap (rating & marathons stay unlimited)
    $baseWin = 40 + $playerLvl * 25;
    $perKill = 25 + $playerLvl * 15;
    $winHearts = $playerWon ? $baseWin : 0;
    $killsBonus = $player['kills'] * $perKill;
    if ($player['is_favorite']) {
      $killsBonus = (int)round($killsBonus * 1.5);
    }
    $totalHearts = $winHearts + $killsBonus;
    if ($gamesTodayBefore >= 10 && $totalHearts > 0) {
      $totalHearts = max(10, (int)round($totalHearts * 0.1));
      $winHearts = (int)round($winHearts * 0.1);
      $killsBonus = max(0, $totalHearts - $winHearts);
    }

    $dropPartName = null;
    if ($playerWon && $gamesTodayBefore < 10 && mt_rand(1, 100) <= 25) {
      $coll = new Collection();
      $cId = mt_rand(1, 4);
      $pId = mt_rand(1, 8);
      $coll->addPart($userId, $cId, $pId, 1);
      $dropPartName = Collection::$definitions[$cId]['parts'][$pId] ?? 'Деталь';
    }

    $battle['results'] = [
      'won' => $playerWon,
      'participants' => $results,
      'win_hearts' => $winHearts,
      'kills_bonus' => $killsBonus,
      'total_hearts' => $totalHearts,
      'part_name' => $dropPartName
    ];

    $newPlayerRating = $results[0]['new_rating'];

    DB::transaction(function (PDO $pdo) use ($newPlayerRating, $userId, $totalHearts) {
      $pdo->prepare("
        UPDATE user_charm
        SET rating = :rating, games_today = games_today + 1, games_total = games_total + 1
        WHERE user_id = :uid
      ")->execute([':rating' => $newPlayerRating, ':uid' => $userId]);

      if ($totalHearts > 0) {
        $core = new Core();
        $core->add($userId, 'heart', $totalHearts);
      }
    });
  }
}
