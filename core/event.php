<?php
namespace core;

use PDO;

class Event {
  public static array $eventTemplates = [
    [
      'slug' => 'snowball',
      'title' => 'Снежная Буря',
      'description' => 'Участвуйте в дуэлях в снежки! За каждый бросок и победу начисляются фестивальные баллы.',
      'target_type' => 'snowball',
      'icon' => '/view/image/event/snow.png',
      'stat_name' => 'Бросков / Побед',
    ],
    [
      'slug' => 'garden',
      'title' => 'Зеленый Фестиваль',
      'description' => 'Ухаживайте за зимним садом и полянкой! Сбор цветов, поливы и сбор семян приносят очки фестиваля.',
      'target_type' => 'garden',
      'icon' => '/view/image/icons/garden.png',
      'stat_name' => 'Цветов / Полива',
    ],
    [
      'slug' => 'show',
      'title' => 'Звездный Подиум',
      'description' => 'Блистайте на выставках красоты питомцев! Каждый выход на подиум и победа в кубке приносят баллы.',
      'target_type' => 'show',
      'icon' => '/view/image/icons/beauty.png',
      'stat_name' => 'Показов / Рейтинга',
    ],
    [
      'slug' => 'care',
      'title' => 'Большая Забота',
      'description' => 'Кормите, мойте и радуйте питомца, играйте с ним и отправляйте подарки друзьям!',
      'target_type' => 'care',
      'icon' => '/view/image/icons/heart.png',
      'stat_name' => 'Забот / Игр',
    ],
    [
      'slug' => 'races',
      'title' => 'Большие Скачки',
      'description' => 'Участвуйте в скачках и занимайте призовые места! Каждый забег и подиум приносят баллы марафона.',
      'target_type' => 'races',
      'icon' => '/view/image/icons/horse.png',
      'stat_name' => 'Забегов / Подиумов',
    ],
  ];

  public static array $tiers = [
    1 => [
      'target' => 5,
      'title' => 'Бронзовая ступень',
      'reward_coin' => 30,
      'reward_heart' => 100,
      'reward_desc' => '30 монет, 100 сердечек',
    ],
    2 => [
      'target' => 20,
      'title' => 'Серебряная ступень',
      'reward_coin' => 80,
      'reward_heart' => 300,
      'reward_desc' => '80 монет, 300 сердечек + случайный самоцвет',
      'has_jewel' => true,
    ],
    3 => [
      'target' => 60,
      'title' => 'Золотая ступень',
      'reward_coin' => 200,
      'reward_heart' => 800,
      'reward_desc' => '200 монет, 800 сердечек + деталь коллекции',
      'has_part' => true,
    ],
    4 => [
      'target' => 150,
      'title' => 'Алмазная ступень',
      'reward_coin' => 500,
      'reward_heart' => 2000,
      'reward_desc' => '500 монет, от 2 000 сердечек + снаряжение в Шкаф',
      'has_chest' => true,
    ],
  ];

  public static function getCurrentEvent(): array {
    $db = DB::get();
    $stmt = $db->query("SELECT * FROM events WHERE is_active = 1 ORDER BY id DESC LIMIT 1");
    $event = $stmt->fetch(PDO::FETCH_ASSOC);

    $now = time();
    if ($event && (int)$event['end_time'] <= $now) {
      // Event concluded -> rotate to next
      $db->prepare("UPDATE events SET is_active = 0 WHERE id = :id")->execute([':id' => $event['id']]);
      $event = false;
    }

    if (!$event) {
      $lastEvent = $db->query("SELECT id FROM events ORDER BY id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
      $nextIdx = $lastEvent ? ((int)$lastEvent['id'] % count(self::$eventTemplates)) : 0;
      $tpl = self::$eventTemplates[$nextIdx];

      $duration = 86400 * 4; // 4 days per marathon
      $ins = $db->prepare("INSERT INTO events (slug, title, description, target_type, start_time, end_time, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)");
      $ins->execute([
        $tpl['slug'],
        $tpl['title'],
        $tpl['description'],
        $tpl['target_type'],
        $now,
        $now + $duration
      ]);
      $eventId = (int)$db->lastInsertId();
      $stmt = $db->prepare("SELECT * FROM events WHERE id = :id");
      $stmt->execute([':id' => $eventId]);
      $event = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    return $event;
  }

  public static function getEventScore(int $eventId, int $userId): array {
    $db = DB::get();
    $stmt = $db->prepare("SELECT * FROM event_scores WHERE event_id = :eid AND user_id = :uid");
    $stmt->execute([':eid' => $eventId, ':uid' => $userId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
      return [
        'score' => 0,
        'claimed_tiers' => [],
        'rank_reward_claimed' => 0
      ];
    }
    $row['claimed_tiers'] = json_decode($row['claimed_tiers'] ?? '[]', true) ?: [];
    return $row;
  }

  public static function addScore(int $userId, string $targetType, int $pts = 1): bool {
    if ($userId <= 0 || $pts <= 0) return false;
    $event = self::getCurrentEvent();
    if ($event['target_type'] !== $targetType) {
      return false;
    }

    $db = DB::get();
    $now = time();
    $stmt = $db->prepare("
      INSERT INTO event_scores (event_id, user_id, score, updated_at) 
      VALUES (:eid, :uid, :pts, :now)
      ON CONFLICT(event_id, user_id) 
      DO UPDATE SET score = score + :pts_up, updated_at = :now_up
    ");
    return $stmt->execute([
      ':eid' => $event['id'],
      ':uid' => $userId,
      ':pts' => $pts,
      ':now' => $now,
      ':pts_up' => $pts,
      ':now_up' => $now
    ]);
  }

  public static function claimTier(int $userId, int $tierId): array {
    $event = self::getCurrentEvent();
    if (!isset(self::$tiers[$tierId])) {
      return ['success' => false, 'error' => 'Неизвестная ступень награды.'];
    }

    $tier = self::$tiers[$tierId];
    $userScore = self::getEventScore((int)$event['id'], $userId);

    if ($userScore['score'] < $tier['target']) {
      $need = $tier['target'] - $userScore['score'];
      return ['success' => false, 'error' => 'Вам нужно набрать еще ' . $need . ' ' . Core::numWord($need, 'очко', 'очка', 'очков') . ' для этой награды.'];
    }

    if (in_array($tierId, $userScore['claimed_tiers'], true)) {
      return ['success' => false, 'error' => 'Вы уже получили эту награду!'];
    }

    try {
      return DB::transaction(function (PDO $pdo) use ($event, $userId, $tierId, $tier) {
        $stmtRow = $pdo->prepare("SELECT score, claimed_tiers FROM event_scores WHERE event_id = :eid AND user_id = :uid LIMIT 1");
        $stmtRow->execute([':eid' => (int)$event['id'], ':uid' => $userId]);
        $rawRow = $stmtRow->fetch(PDO::FETCH_ASSOC);
        $freshScore = (int)($rawRow['score'] ?? 0);
        $oldClaimedRaw = (string)($rawRow['claimed_tiers'] ?? '[]');
        $claimed = json_decode($oldClaimedRaw ?: '[]', true) ?: [];

        if ($freshScore < $tier['target']) {
          $need = $tier['target'] - $freshScore;
          return ['success' => false, 'error' => 'Вам нужно набрать еще ' . $need . ' ' . Core::numWord($need, 'очко', 'очка', 'очков') . ' для этой награды.'];
        }
        if (in_array($tierId, $claimed, true)) {
          return ['success' => false, 'error' => 'Вы уже получили эту награду!'];
        }

        $claimed[] = $tierId;
        $newClaimedRaw = json_encode(array_values($claimed));
        $stmt = $pdo->prepare("
          UPDATE event_scores
          SET claimed_tiers = :claimed
          WHERE event_id = :eid AND user_id = :uid AND COALESCE(claimed_tiers, '[]') = :old_claimed
        ");
        $stmt->execute([
          ':claimed'     => $newClaimedRaw,
          ':eid'         => (int)$event['id'],
          ':uid'         => $userId,
          ':old_claimed' => $oldClaimedRaw !== '' ? $oldClaimedRaw : '[]',
        ]);
        if ($stmt->rowCount() <= 0) {
          return ['success' => false, 'error' => 'Вы уже получили эту награду!'];
        }

        $core = new Core();
        $uRow = $core->getUser($userId);
        $uLvl = max(1, (int)($uRow['level'] ?? 1));
        $rewardCoins = (int)$tier['reward_coin'];
        $scaledHearts = (int)$tier['reward_heart'] + ($uLvl * $tierId * 20);
        $core->add($userId, 'coin', $rewardCoins);
        $core->add($userId, 'heart', $scaledHearts);

        $rewardParts = [
          number_format($rewardCoins, 0, '', ' ') . ' ' . Core::numWord($rewardCoins, 'монету', 'монеты', 'монет'),
          number_format($scaledHearts, 0, '', ' ') . ' ' . Core::numWord($scaledHearts, 'сердечко', 'сердечка', 'сердечек'),
        ];

        if (!empty($tier['has_jewel']) && $uRow) {
          $jType = random_int(1, 6);
          $core->addG($uRow, 'shop', 'j' . $jType . 'p', 1);
          $jNames = [1 => 'Сапфир', 2 => 'Аметист', 3 => 'Изумруд', 4 => 'Топаз', 5 => 'Янтарь', 6 => 'Рубин'];
          $rewardParts[] = 'самоцвет «' . ($jNames[$jType] ?? 'Камень') . '»';
        }
        if (!empty($tier['has_part'])) {
          $collId = random_int(1, 4);
          $partId = random_int(1, 8);
          $coll = new Collection();
          $coll->addPart($userId, $collId, $partId, 1);
          $partName = Collection::$definitions[$collId]['parts'][$partId] ?? 'Деталь';
          $rewardParts[] = 'деталь коллекции «' . $partName . '»';
        }
        if (!empty($tier['has_chest']) && $uRow) {
          include DIR . '/icl/sets.php';
          $bestSet = 1;
          foreach ($sets_list as $sid => $sdata) {
            if (($sdata['level'] ?? 1) <= $uLvl) $bestSet = $sid;
          }
          $slotNum = random_int(1, 6);
          $slot = 'c' . $slotNum;
          $ch = new Chest();
          $ch->add($userId, $slot, (string)$bestSet);
          $gearName = $sets_list[$bestSet][$slotNum]['ru'] ?? 'снаряжение';
          $rewardParts[] = '«' . $gearName . '» в Шкаф';
        }

        return ['success' => true, 'message' => 'Поздравляем! Вы получили: ' . implode(', ', $rewardParts) . '!'];
      });
    } catch (\Throwable $e) {
      error_log('Event::claimTier failed: ' . $e->getMessage());
      return ['success' => false, 'error' => 'Ошибка базы данных при выдаче награды.'];
    }
  }

  public static function getLeaderboard(int $eventId, int $limit = 10): array {
    $db = DB::get();
    $stmt = $db->prepare("
      SELECT es.user_id, es.score, u.name as user_name, u.pet as user_pet, u.level as user_level
      FROM event_scores es
      LEFT JOIN users u ON es.user_id = u.id
      WHERE es.event_id = :eid AND es.score > 0
      ORDER BY es.score DESC, es.updated_at ASC
      LIMIT :limit
    ");
    $stmt->bindValue(':eid', $eventId, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public static function getUserRank(int $eventId, int $userId): array {
    $db = DB::get();
    $scoreStmt = $db->prepare("SELECT score FROM event_scores WHERE event_id = :eid AND user_id = :uid");
    $scoreStmt->execute([':eid' => $eventId, ':uid' => $userId]);
    $score = (int)$scoreStmt->fetchColumn();

    if ($score <= 0) {
      return ['rank' => 0, 'score' => 0];
    }

    $rankStmt = $db->prepare("SELECT COUNT(*) FROM event_scores WHERE event_id = :eid AND score > :score");
    $rankStmt->execute([':eid' => $eventId, ':score' => $score]);
    $rank = (int)$rankStmt->fetchColumn() + 1;

    return ['rank' => $rank, 'score' => $score];
  }

  public static function getPreviousEvent(): ?array {
    $db = DB::get();
    $stmt = $db->query("SELECT * FROM events WHERE is_active = 0 ORDER BY id DESC LIMIT 1");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
  }

  public static function claimPreviousRankReward(int $userId): array {
    $prev = self::getPreviousEvent();
    if (!$prev) {
      return ['success' => false, 'error' => 'Предыдущих акций не найдено.'];
    }

    $db = DB::get();
    $stmt = $db->prepare("SELECT * FROM event_scores WHERE event_id = :eid AND user_id = :uid");
    $stmt->execute([':eid' => $prev['id'], ':uid' => $userId]);
    $scoreRow = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$scoreRow || (int)$scoreRow['score'] <= 0) {
      return ['success' => false, 'error' => 'Вы не участвовали в предыдущей акции.'];
    }

    if (!empty($scoreRow['rank_reward_claimed'])) {
      return ['success' => false, 'error' => 'Вы уже забрали призы за эту акцию!'];
    }

    $userRankInfo = self::getUserRank((int)$prev['id'], $userId);
    $rank = $userRankInfo['rank'];

    $rewardCoin = 100;
    $rewardHeart = 500;

    if ($rank === 1) {
      $rewardCoin = 1500;
      $rewardHeart = 10000;
    } elseif ($rank === 2) {
      $rewardCoin = 1000;
      $rewardHeart = 6000;
    } elseif ($rank === 3) {
      $rewardCoin = 600;
      $rewardHeart = 3500;
    } elseif ($rank >= 4 && $rank <= 10) {
      $rewardCoin = 250;
      $rewardHeart = 1500;
    }

    try {
      return DB::transaction(function (PDO $pdo) use ($prev, $userId, $rank, $rewardCoin, $rewardHeart) {
        $upd = $pdo->prepare("UPDATE event_scores SET rank_reward_claimed = 1 WHERE event_id = :eid AND user_id = :uid AND rank_reward_claimed = 0");
        $upd->execute([':eid' => $prev['id'], ':uid' => $userId]);
        if ($upd->rowCount() <= 0) {
          return ['success' => false, 'error' => 'Вы уже забрали призы за эту акцию!'];
        }

        $core = new Core();
        $core->add($userId, 'coin', $rewardCoin);
        $core->add($userId, 'heart', $rewardHeart);

        $desc = number_format($rewardCoin, 0, '', ' ') . ' ' . Core::numWord($rewardCoin, 'монету', 'монеты', 'монет')
          . ' и ' . number_format($rewardHeart, 0, '', ' ') . ' ' . Core::numWord($rewardHeart, 'сердечко', 'сердечка', 'сердечек');

        if ($rank === 1 || $rank === 2) {
          $cId = random_int(1, 4);
          $pId = random_int(5, 8);
          $coll = new Collection();
          $coll->addPart($userId, $cId, $pId, 1);
          $partName = Collection::$definitions[$cId]['parts'][$pId] ?? 'Деталь';
          $desc = number_format($rewardCoin, 0, '', ' ') . ' монет, '
            . number_format($rewardHeart, 0, '', ' ') . ' сердечек и деталь коллекции «' . $partName . '» за ' . $rank . ' МЕСТО!';
        } elseif ($rank === 3) {
          $uRow = $core->getUser($userId);
          if ($uRow) {
            $core->addG($uRow, 'shop', 'j' . random_int(1, 6) . 'p', 1);
            $core->addG($uRow, 'shop', 'j' . random_int(1, 6) . 'p', 1);
          }
          $desc = '600 монет, 3 500 сердечек и 2 самоцвета за 3 МЕСТО!';
        } elseif ($rank >= 4 && $rank <= 10) {
          $desc = "250 монет и 1 500 сердечек за ТОП-10 (место: {$rank})!";
        } else {
          $desc .= ' за активное участие!';
        }

        return ['success' => true, 'message' => "Награда получена: {$desc}"];
      });
    } catch (\Throwable $e) {
      error_log('Event::claimPreviousRankReward failed: ' . $e->getMessage());
      return ['success' => false, 'error' => 'Ошибка при выдаче награды.'];
    }
  }
}
