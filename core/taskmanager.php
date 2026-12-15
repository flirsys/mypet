<?php
namespace core;

use PDO;

class TaskManager {
  public PDO $db;

  public function __construct() {
    $this->db = DB::get();
  }

  public function getTasks(?string $type = null): array {
    if ($type && $type !== 'all') {
      $stmt = $this->db->prepare("SELECT * FROM tasks WHERE type = :type ORDER BY id ASC");
      $stmt->execute([':type' => $type]);
    } else {
      $stmt = $this->db->prepare("SELECT * FROM tasks ORDER BY type DESC, id ASC");
      $stmt->execute();
    }
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function getTask(int $id): ?array {
    $stmt = $this->db->prepare("SELECT * FROM tasks WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $id]);
    $res = $stmt->fetch(PDO::FETCH_ASSOC);
    return $res ?: null;
  }

  public function getUserTaskProgress(int $userId, array $task): array {
    $requirements = json_decode($task['requirements'] ?? '[]', true) ?: [];
    $core = new Core();
    $user = $core->getUser($userId);
    $chest = new Chest();
    $clubModel = new Club();
    $myClub = $clubModel->getUserClub($userId);

    $completedCount = 0;
    $totalCount = count($requirements);
    $reqDetails = [];

    $gShop = $core->getAllG($user, 'shop') ?: [];
    $gActs = $core->getAllG($user, 'acts') ?: [];
    $isDailyTask = (($task['type'] ?? '') === 'daily');
    $isTodayActs = (($gActs['daily_date'] ?? '') === date('Y-m-d'));
    $cupLvl = (int)($gShop['cup'] ?? 0);
    $houseStars = max(0, (int)floor($core->getHouseLevel($gShop) / 24));
    $chestsOpened = $chest->getAllC($userId);
    $beauty = (int)($user['beauty'] ?? 0);

    foreach ($requirements as $req) {
      $reqId = $req['id'] ?? '';
      $target = (int)($req['target'] ?? 1);
      $current = 0;

      switch ($reqId) {
        case 'daily_gift':
          $current = min($target, max((int)($gActs['total_login_days'] ?? 0), (int)($user['days'] ?? 0) + 1));
          break;
        case 'win_cups':
          $current = min($target, $cupLvl);
          break;
        case 'club_coins':
          $current = min($target, (int)($myClub['coin_contributed'] ?? 0));
          break;
        case 'club_exp':
          $current = min($target, (int)($myClub['exp_contributed'] ?? 0));
          break;
        case 'house_level':
          $current = min($target, $houseStars);
          break;
        case 'open_chests':
          $current = min($target, $chestsOpened);
          break;
        case 'glamour':
          $current = min($target, $beauty);
          break;
        case 'feed_pet':
          $val = $isDailyTask
            ? ($isTodayActs ? (int)($gActs['daily_feed'] ?? 0) : 0)
            : max((int)($gActs['total_feed'] ?? 0), (int)($gActs['a_food'] ?? 0) * 5 + (int)($gActs['food'] ?? 0));
          $current = min($target, $val);
          break;
        case 'play_pet':
          $val = $isDailyTask
            ? ($isTodayActs ? (int)($gActs['daily_play'] ?? 0) : 0)
            : max((int)($gActs['total_play'] ?? 0), (int)($gActs['a_play'] ?? 0) * 5 + (int)($gActs['play'] ?? 0));
          $current = min($target, $val);
          break;
        case 'show_pet':
          $val = $isDailyTask
            ? ($isTodayActs ? (int)($gActs['daily_show'] ?? 0) : 0)
            : max((int)($gActs['total_show'] ?? 0), $cupLvl);
          $current = min($target, $val);
          break;
        case 'join_club':
          $current = $myClub ? 1 : 0;
          break;
        case 'donate_club':
          $current = min($target, (int)($myClub['coin_contributed'] ?? 0));
          break;
        case 'equip_gear':
          $eqCount = 0;
          for ($i = 1; $i <= 6; $i++) {
            if (!empty($gShop['c' . $i])) $eqCount++;
          }
          $current = min($target, $eqCount);
          break;
        case 'garden_flowers':
          $flCount = 0;
          for ($i = 1; $i <= 6; $i++) {
            if (!empty($gShop['f' . $i])) $flCount++;
          }
          $current = min($target, $flCount);
          break;
        case 'jewels_level':
          $jwCount = 0;
          for ($i = 1; $i <= 6; $i++) {
            if (!empty($gShop['j' . $i])) $jwCount++;
          }
          $current = min($target, $jwCount);
          break;
        case 'travel_trips':
          $val = $isDailyTask
            ? ($isTodayActs ? (int)($gActs['daily_travel'] ?? 0) : 0)
            : max((int)($gActs['total_travel'] ?? 0), (int)($gActs['travel_count'] ?? 0));
          $current = min($target, $val);
          break;
        case 'assemble_artifacts':
          $colEngine = new Collection();
          $artData = $colEngine->getUserArtifacts($userId);
          $assembled = 0;
          foreach ($artData['artifacts'] as $art) {
            if (!empty($art['isAssembled'])) $assembled++;
          }
          $current = min($target, $assembled);
          break;
        case 'charm_games':
          $charmEngine = new Charm();
          $charmData = $charmEngine->getUserCharm($userId);
          $val = $isDailyTask
            ? (int)($charmData['games_today'] ?? 0)
            : (int)($charmData['games_total'] ?? $charmData['games_today'] ?? 0);
          $current = min($target, $val);
          break;
        case 'charm_rating':
          $charmEngine = new Charm();
          $charmData = $charmEngine->getUserCharm($userId);
          $current = min($target, (int)($charmData['rating'] ?? 1000));
          break;
        default:
          $current = 0;
          break;
      }

      $isDone = ($current >= $target);
      if ($isDone) {
        $completedCount++;
      }

      $reqDetails[] = [
        'id'        => $reqId,
        'title'     => $req['title'] ?? '',
        'target'    => $target,
        'current'   => $current,
        'is_done'   => $isDone,
      ];
    }

    $isAllDone = ($totalCount > 0 && $completedCount >= $totalCount);

    return [
      'total'          => $totalCount,
      'completed'      => $completedCount,
      'is_all_done'    => $isAllDone,
      'requirements'   => $reqDetails,
    ];
  }

  public function claimReward(int $userId, int $taskId): array|string {
    $task = $this->getTask($taskId);
    if (!$task) return 'Задание не найдено.';

    $progress = $this->getUserTaskProgress($userId, $task);
    if (!$progress['is_all_done']) {
      return 'Вы еще не выполнили все условия для получения награды.';
    }

    $isDaily = (($task['type'] ?? '') === 'daily');
    $time = time();
    $todayStart = strtotime(date('Y-m-d', $time) . ' 00:00:00');

    try {
      return DB::transaction(function (PDO $pdo) use ($userId, $taskId, $task, $isDaily, $time, $todayStart) {
        if ($this->isTaskClaimed($userId, $taskId)) {
          return 'Награда за это задание уже получена.';
        }

        if ($isDaily) {
          $stmtInsert = $pdo->prepare("
            INSERT INTO user_tasks (user_id, task_id, is_completed, completed_at)
            VALUES (:uid, :tid, 1, :time)
            ON CONFLICT(user_id, task_id) DO UPDATE
              SET is_completed = 1, completed_at = :time2
              WHERE is_completed = 0 OR completed_at < :todayStart
          ");
          $stmtInsert->execute([':uid' => $userId, ':tid' => $taskId, ':time' => $time, ':time2' => $time, ':todayStart' => $todayStart]);
        } else {
          $stmtInsert = $pdo->prepare("
            INSERT INTO user_tasks (user_id, task_id, is_completed, completed_at)
            VALUES (:uid, :tid, 1, :time)
            ON CONFLICT(user_id, task_id) DO UPDATE
              SET is_completed = 1, completed_at = :time2
              WHERE is_completed = 0
          ");
          $stmtInsert->execute([':uid' => $userId, ':tid' => $taskId, ':time' => $time, ':time2' => $time]);
        }

        if ($stmtInsert->rowCount() <= 0) {
          return 'Награда за это задание уже получена.';
        }

        $core = new Core();
        if (!empty($task['reward_coin'])) $core->add($userId, 'coin', (int)$task['reward_coin']);
        if (!empty($task['reward_heart'])) $core->add($userId, 'heart', (int)$task['reward_heart']);
        if (!empty($task['reward_exp'])) $core->add($userId, 'exp', (int)$task['reward_exp']);

        if (!empty($task['reward_medal_id'])) {
          $user = $core->getUser($userId);
          $curMedal = (int)$core->getG($user, 'shop', 'medal');
          if ((int)$task['reward_medal_id'] > $curMedal) {
            $core->setG($user, 'shop', 'medal', (int)$task['reward_medal_id']);
          }
        }

        return ['success' => true];
      });
    } catch (\Throwable $e) {
      error_log('TaskManager::claimReward failed: ' . $e->getMessage());
      return 'Ошибка при получении награды.';
    }
  }

  public function isTaskClaimed(int $userId, int $taskId): bool {
    $stmt = $this->db->prepare("
      SELECT ut.is_completed, ut.completed_at, t.type
      FROM user_tasks ut
      JOIN tasks t ON ut.task_id = t.id
      WHERE ut.user_id = :uid AND ut.task_id = :tid
      LIMIT 1
    ");
    $stmt->execute([':uid' => $userId, ':tid' => $taskId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row || empty($row['is_completed'])) return false;
    if (($row['type'] ?? '') === 'daily') {
      return date('Y-m-d', (int)$row['completed_at']) === date('Y-m-d');
    }
    return true;
  }

  public function getClaimedMedalIds(int $userId): array {
    $stmt = $this->db->prepare("
      SELECT t.reward_medal_id
      FROM user_tasks ut
      JOIN tasks t ON ut.task_id = t.id
      WHERE ut.user_id = :uid AND ut.is_completed = 1 AND t.reward_medal_id > 0
      ORDER BY t.reward_medal_id ASC
    ");
    $stmt->execute([':uid' => $userId]);
    return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN) ?: []);
  }

  public function getClaimableCount(int $userId): int {
    if ($userId <= 0) return 0;
    $tasks = $this->getTasks('all');
    $count = 0;
    foreach ($tasks as $task) {
      if ($this->isTaskClaimed($userId, (int)$task['id'])) {
        continue;
      }
      $prog = $this->getUserTaskProgress($userId, $task);
      if (!empty($prog['is_all_done'])) {
        $count++;
      }
    }
    return $count;
  }
}
