<?php
namespace core;

use PDO;

class Club {
  public PDO $db;

  public const ROLE_NOVICE = 0;
  public const ROLE_MEMBER = 1;
  public const ROLE_ACTIVIST = 2;
  public const ROLE_CURATOR = 3;
  public const ROLE_DEPUTY = 4;
  public const ROLE_DIRECTOR = 5;

  public static array $roleNames = [
    self::ROLE_DIRECTOR => 'Директор',
    self::ROLE_DEPUTY   => 'Зам. Директора',
    self::ROLE_CURATOR  => 'Куратор',
    self::ROLE_ACTIVIST => 'Активист',
    self::ROLE_MEMBER   => 'Участник',
    self::ROLE_NOVICE   => 'Новичок',
  ];

  public static array $rankToRole = [
    1 => self::ROLE_DIRECTOR,
    2 => self::ROLE_DEPUTY,
    3 => self::ROLE_CURATOR,
    4 => self::ROLE_ACTIVIST,
    5 => self::ROLE_MEMBER,
    6 => self::ROLE_NOVICE,
  ];

  public static array $roleToRank = [
    self::ROLE_DIRECTOR => 1,
    self::ROLE_DEPUTY   => 2,
    self::ROLE_CURATOR  => 3,
    self::ROLE_ACTIVIST => 4,
    self::ROLE_MEMBER   => 5,
    self::ROLE_NOVICE   => 6,
  ];

  public static array $rankDescriptions = [
    1 => 'Может все',
    2 => 'Может все, что и директор. В клубе может быть только один заместитель',
    3 => 'Приглашает, исключает, назначает, создает объявления, модерирует форум',
    4 => 'Активные игроки клуба',
    5 => 'Игроки, прошедшие испытательный срок',
    6 => 'Начальное звание после приема в клуб',
  ];

  public static array $buildNames = [
    1 => ['name' => 'Школа', 'desc' => 'Обучение в школе дает +%d%% к личному опыту', 'shortDesc' => '+%d%% к личному опыту', 'perLvl' => 2, 'max' => 50],
    2 => ['name' => 'Колледж', 'desc' => 'Обучение в колледже дает +%d%% к клубному опыту', 'shortDesc' => '+%d%% к клубному опыту', 'perLvl' => 2, 'max' => 50],
    3 => ['name' => 'Студия Дизайна', 'desc' => 'Студия дает +%d%% к красоте домика', 'shortDesc' => '+%d%% к красоте домика', 'perLvl' => 1.5, 'max' => 50],
    4 => ['name' => 'Дом моды', 'desc' => 'Дом моды дает +%d%% к красоте одежды', 'shortDesc' => '+%d%% к красоте одежды', 'perLvl' => 1.5, 'max' => 50],
    5 => ['name' => 'Ювелирный салон', 'desc' => 'Салон дает +%d%% к красоте ларца', 'shortDesc' => '+%d%% к красоте ларца', 'perLvl' => 1.5, 'max' => 50],
    6 => ['name' => 'Ботанический сад', 'desc' => 'Сад дает +%d%% к красоте сада', 'shortDesc' => '+%d%% к красоте сада', 'perLvl' => 2, 'max' => 50],
  ];

  public function __construct() {
    $this->db = DB::get();
  }

  public function getUserClub(int $userId): ?array {
    $stmt = $this->db->prepare("
      SELECT c.*, cm.role as user_role, cm.exp_contributed, cm.coin_contributed, cm.heart_contributed,
             cm.cur_exp_contributed, cm.cur_coin_contributed, cm.cur_heart_contributed, cm.joined_at
      FROM club_members cm
      JOIN clubs c ON cm.club_id = c.id
      WHERE cm.user_id = :user_id
      LIMIT 1
    ");
    $stmt->execute([':user_id' => $userId]);
    $res = $stmt->fetch(PDO::FETCH_ASSOC);
    return $res ?: null;
  }

  public function getClub(int $clubId): ?array {
    $stmt = $this->db->prepare("
      SELECT c.*, u.name as reset_user_name
      FROM clubs c
      LEFT JOIN users u ON c.last_reset_user = u.id
      WHERE c.id = :id
      LIMIT 1
    ");
    $stmt->execute([':id' => $clubId]);
    $res = $stmt->fetch(PDO::FETCH_ASSOC);
    return $res ?: null;
  }

  public function getDaysInClub(array $member): int {
    $joined = (int)($member['joined_at'] ?? time());
    return max(0, (int)floor((time() - $joined) / 86400));
  }

  public function getLoyalty(array $member): int {
    return min(150, 100 + $this->getDaysInClub($member));
  }

  public function getPendingRequestsCount(int $clubId): int {
    $stmt = $this->db->prepare("SELECT COUNT(*) FROM club_requests WHERE club_id = :cid");
    $stmt->execute([':cid' => $clubId]);
    return (int)$stmt->fetchColumn();
  }

  public function hasUnreadClubChat(int $clubId, int $lastReadTime): bool {
    $stmt = $this->db->prepare("SELECT MAX(`time`) FROM club_chat WHERE club_id = :cid");
    $stmt->execute([':cid' => $clubId]);
    $latest = (int)$stmt->fetchColumn();
    return $latest > 0 && $latest > $lastReadTime;
  }

  public function contributeExp(int $userId, int $baseExp): void {
    if ($userId <= 0 || $baseExp <= 0) return;
    $userClub = $this->getUserClub($userId);
    if (!$userClub) return;

    $clubId = (int)$userClub['id'];
    $bonuses = $this->getClubBonuses($clubId);
    $collegePct = (int)($bonuses['club_exp'] ?? 0);
    $loyaltyPct = $this->getLoyalty($userClub);
    $clubExpGain = (int)max(1, round($baseExp * ($loyaltyPct / 100) * (1 + $collegePct / 100)));

    DB::transaction(function (PDO $pdo) use ($clubId, $userId, $clubExpGain) {
      $stmtClub = $pdo->prepare("SELECT exp, level FROM clubs WHERE id = :cid LIMIT 1");
      $stmtClub->execute([':cid' => $clubId]);
      $row = $stmtClub->fetch(PDO::FETCH_ASSOC);
      if (!$row) return;

      $newExp = (int)$row['exp'] + $clubExpGain;
      $newLevel = (int)$row['level'];
      while ($newExp >= $this->getExpForLevel($newLevel) && $newLevel < Core::MAX_LEVEL) {
        $newExp -= $this->getExpForLevel($newLevel);
        $newLevel++;
        $this->addHistory($clubId, "Клуб повысил свой уровень до {$newLevel}!", 1);
      }

      $pdo->prepare("UPDATE clubs SET exp = :exp, level = :lvl WHERE id = :cid")
        ->execute([':exp' => $newExp, ':lvl' => $newLevel, ':cid' => $clubId]);

      $pdo->prepare("
        UPDATE club_members
        SET exp_contributed = exp_contributed + :gain,
            cur_exp_contributed = cur_exp_contributed + :gain
        WHERE club_id = :cid AND user_id = :uid
      ")->execute([':gain' => $clubExpGain, ':cid' => $clubId, ':uid' => $userId]);
    });
  }

  public function postToClubChat(int $clubId, int $userId, string $text): void {
    $chat = new Chat();
    $chat->send($userId, $text, null, $clubId);
  }

  public function getMembersCount(int $clubId): int {
    $stmt = $this->db->prepare("SELECT COUNT(*) FROM club_members WHERE club_id = :club_id");
    $stmt->execute([':club_id' => $clubId]);
    return (int)$stmt->fetchColumn();
  }

  public function getMaxMembers(int $clubLevel): int {
    return min(100, 20 + ($clubLevel * 2));
  }

  public function getMembers(int $clubId, int $page = 1, int $perPage = 10): array {
    $offset = max(0, ($page - 1) * $perPage);
    $stmt = $this->db->prepare("
      SELECT cm.*, u.name, u.pet, u.online_time, u.settings, u.level as user_level
      FROM club_members cm
      JOIN users u ON cm.user_id = u.id
      WHERE cm.club_id = :club_id
      ORDER BY cm.role DESC, cm.exp_contributed DESC, cm.id ASC
      LIMIT :limit OFFSET :offset
    ");
    $stmt->bindValue(':club_id', $clubId, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function getExpForLevel(int $level): int {
    if ($level <= 1) return 1000;
    return (int)round(1000 * ($level ** 2.2));
  }

  public function createClub(int $userId, string $name, string $about = ''): array|string {
    $name = trim($name);
    $about = trim($about);
    $len = mb_strlen($name);
    if ($len < 3 || $len > 24) {
      return 'Название клуба должно содержать от 3 до 24 символов.';
    }

    if ($this->getUserClub($userId)) {
      return 'Вы уже состоите в клубе. Сначала покиньте текущий клуб.';
    }

    $core = new Core();
    $user = $core->getUser($userId);
    if (!$user || $user['level'] < 10) {
      return 'Создавать клуб могут игроки от 10 уровня.';
    }

    $cost = 500;
    if ($user['coin'] < $cost) {
      return 'Недостаточно монет для создания клуба (требуется ' . $cost . ' монет).';
    }

    $stmtCheck = $this->db->prepare("SELECT COUNT(*) FROM clubs WHERE LOWER(name) = LOWER(:name)");
    $stmtCheck->execute([':name' => $name]);
    if ($stmtCheck->fetchColumn() > 0) {
      return 'Клуб с таким названием уже существует.';
    }

    $this->db->beginTransaction();
    try {
      if (!$core->spend($userId, 'coin', $cost)) {
        $this->db->rollBack();
        return 'Недостаточно монет для создания клуба (требуется ' . $cost . ' монет).';
      }
      $time = time();
      $builds = json_encode(['b1' => 0, 'b2' => 0, 'b3' => 0, 'b4' => 0, 'b5' => 0, 'b6' => 0]);
      $stmt = $this->db->prepare("
        INSERT INTO clubs (name, about, avatar, level, exp, coin, heart, creator_id, builds, created_at)
        VALUES (:name, :about, :avatar, 1, 0, 0, 0, :creator_id, :builds, :time)
      ");
      $stmt->execute([
        ':name' => $name,
        ':about' => $about,
        ':avatar' => mt_rand(1, 4),
        ':creator_id' => $userId,
        ':builds' => $builds,
        ':time' => $time,
      ]);
      $clubId = (int)$this->db->lastInsertId();

      $this->db->prepare("DELETE FROM club_members WHERE user_id = :uid AND club_id NOT IN (SELECT id FROM clubs)")->execute([':uid' => $userId]);
      $stmtMember = $this->db->prepare("
        INSERT INTO club_members (club_id, user_id, role, exp_contributed, coin_contributed, heart_contributed, cur_exp_contributed, cur_coin_contributed, cur_heart_contributed, joined_at)
        VALUES (:club_id, :user_id, :role, 0, 0, 0, 0, 0, 0, :time)
      ");
      $stmtMember->execute([
        ':club_id' => $clubId,
        ':user_id' => $userId,
        ':role' => self::ROLE_DIRECTOR,
        ':time' => $time,
      ]);

      $this->addHistory($clubId, "Клуб «{$name}» успешно основан!", 1, $userId, 0, 'create');
      $this->db->commit();
      return ['success' => true, 'club_id' => $clubId];
    } catch (\Throwable $e) {
      $this->db->rollBack();
      error_log('Club::createClub failed: ' . $e->getMessage());
      return 'Ошибка при создании клуба.';
    }
  }

  public function addHistory(int $clubId, string $text, int $type = 1, int $actorId = 0, int $targetId = 0, string $action = ''): void {
    $stmt = $this->db->prepare("
      INSERT INTO club_history (club_id, type, actor_id, target_id, action, text, created_at)
      VALUES (:club_id, :type, :actor, :target, :act, :text, :time)
    ");
    $stmt->execute([
      ':club_id' => $clubId,
      ':type'    => $type,
      ':actor'   => $actorId,
      ':target'  => $targetId,
      ':act'     => $action,
      ':text'    => $text,
      ':time'    => time(),
    ]);
  }

  public function getHistory(int $clubId, int $type = 1, int $page = 1, int $perPage = 10): array {
    $offset = max(0, ($page - 1) * $perPage);
    $stmt = $this->db->prepare("
      SELECT ch.*, ua.name as actor_name, ut.name as target_name
      FROM club_history ch
      LEFT JOIN users ua ON ch.actor_id = ua.id
      LEFT JOIN users ut ON ch.target_id = ut.id
      WHERE ch.club_id = :club_id AND ch.type = :type
      ORDER BY ch.created_at DESC, ch.id DESC
      LIMIT :limit OFFSET :offset
    ");
    $stmt->bindValue(':club_id', $clubId, PDO::PARAM_INT);
    $stmt->bindValue(':type', $type, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function getHistoryCount(int $clubId, int $type = 1): int {
    $stmt = $this->db->prepare("SELECT COUNT(*) FROM club_history WHERE club_id = :club_id AND type = :type");
    $stmt->execute([':club_id' => $clubId, ':type' => $type]);
    return (int)$stmt->fetchColumn();
  }

  public function addBudget(int $clubId, int $userId, int $coins, int $hearts): array|string {
    if ($coins < 0 || $hearts < 0 || ($coins === 0 && $hearts === 0)) {
      return 'Укажите корректную сумму для пополнения.';
    }

    $core = new Core();
    $user = $core->getUser($userId);
    if (!$user) return 'Пользователь не найден.';

    if ($coins > 0 && $user['coin'] < $coins) {
      return 'Недостаточно монет для пополнения.';
    }
    if ($hearts > 0 && $user['heart'] < $hearts) {
      return 'Недостаточно сердечек для пополнения.';
    }

    $club = $this->getClub($clubId);
    if (!$club) return 'Клуб не найден.';

    $stmtMember = $this->db->prepare("SELECT * FROM club_members WHERE club_id = :club_id AND user_id = :user_id LIMIT 1");
    $stmtMember->execute([':club_id' => $clubId, ':user_id' => $userId]);
    $member = $stmtMember->fetch(PDO::FETCH_ASSOC);
    if (!$member) return 'Вы не состоите в этом клубе.';

    $expGained = ($coins * 25) + (int)floor($hearts / 100);

    try {
      return DB::transaction(function (PDO $pdo) use ($core, $clubId, $userId, $coins, $hearts, $expGained) {
        if ($coins > 0 && !$core->spend($userId, 'coin', $coins)) {
          return 'Недостаточно монет для пополнения.';
        }
        if ($hearts > 0 && !$core->spend($userId, 'heart', $hearts)) {
          if ($coins > 0) {
            throw new \RuntimeException('insufficient_hearts');
          }
          return 'Недостаточно сердечек для пополнения.';
        }

        $stmtFresh = $pdo->prepare("SELECT exp, level FROM clubs WHERE id = :cid LIMIT 1");
        $stmtFresh->execute([':cid' => $clubId]);
        $freshClub = $stmtFresh->fetch(PDO::FETCH_ASSOC);
        if (!$freshClub) {
          throw new \RuntimeException('club_not_found');
        }

        $newExp = (int)$freshClub['exp'] + $expGained;
        $newLevel = (int)$freshClub['level'];
        while ($newExp >= $this->getExpForLevel($newLevel) && $newLevel < Core::MAX_LEVEL) {
          $newExp -= $this->getExpForLevel($newLevel);
          $newLevel++;
          $this->addHistory($clubId, "Клуб повысил свой уровень до {$newLevel}!", 1);
        }

        $stmtUpdateClub = $pdo->prepare("
          UPDATE clubs
          SET coin = coin + :coins, heart = heart + :hearts, exp = :exp, level = :level
          WHERE id = :club_id
        ");
        $stmtUpdateClub->execute([
          ':coins' => $coins,
          ':hearts' => $hearts,
          ':exp' => $newExp,
          ':level' => $newLevel,
          ':club_id' => $clubId,
        ]);

        $stmtUpdateMember = $pdo->prepare("
          UPDATE club_members
          SET coin_contributed = coin_contributed + :coins,
              heart_contributed = heart_contributed + :hearts,
              exp_contributed = exp_contributed + :exp,
              cur_coin_contributed = cur_coin_contributed + :coins,
              cur_heart_contributed = cur_heart_contributed + :hearts,
              cur_exp_contributed = cur_exp_contributed + :exp
          WHERE club_id = :club_id AND user_id = :user_id
        ");
        $stmtUpdateMember->execute([
          ':coins' => $coins,
          ':hearts' => $hearts,
          ':exp' => $expGained,
          ':club_id' => $clubId,
          ':user_id' => $userId,
        ]);

        $time = time();
        if ($coins > 0) {
          $stmtLog = $pdo->prepare("INSERT INTO club_budget_history (club_id, user_id, type, amount, created_at) VALUES (?, ?, 'coin', ?, ?)");
          $stmtLog->execute([$clubId, $userId, $coins, $time]);
        }
        if ($hearts > 0) {
          $stmtLog = $pdo->prepare("INSERT INTO club_budget_history (club_id, user_id, type, amount, created_at) VALUES (?, ?, 'heart', ?, ?)");
          $stmtLog->execute([$clubId, $userId, $hearts, $time]);
        }

        return ['success' => true];
      });
    } catch (\RuntimeException $re) {
      if ($re->getMessage() === 'insufficient_hearts') return 'Недостаточно сердечек для пополнения.';
      if ($re->getMessage() === 'club_not_found') return 'Клуб не найден.';
      error_log('Club::addBudget failed: ' . $re->getMessage());
      return 'Ошибка при пополнении казны.';
    } catch (\Throwable $e) {
      error_log('Club::addBudget failed: ' . $e->getMessage());
      return 'Ошибка при пополнении казны.';
    }
  }

  public function getBudgetRankings(int $clubId, int $sort = 1, bool $allTime = false, int $page = 1, int $perPage = 10): array {
    $offset = max(0, ($page - 1) * $perPage);
    $column = match($sort) {
      2 => ($allTime ? 'cm.heart_contributed' : 'cm.cur_heart_contributed'),
      3 => ($allTime ? 'cm.exp_contributed' : 'cm.cur_exp_contributed'),
      default => ($allTime ? 'cm.coin_contributed' : 'cm.cur_coin_contributed')
    };

    $stmt = $this->db->prepare("
      SELECT cm.user_id, cm.role, u.name, u.pet,
             {$column} as amount
      FROM club_members cm
      JOIN users u ON cm.user_id = u.id
      WHERE cm.club_id = :club_id
      ORDER BY {$column} DESC, cm.id ASC
      LIMIT :limit OFFSET :offset
    ");
    $stmt->bindValue(':club_id', $clubId, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function resetBudgetStats(int $clubId, int $userId): array|string {
    $stmtMember = $this->db->prepare("SELECT role FROM club_members WHERE club_id = :cid AND user_id = :uid LIMIT 1");
    $stmtMember->execute([':cid' => $clubId, ':uid' => $userId]);
    $role = (int)$stmtMember->fetchColumn();
    if ($role < self::ROLE_DIRECTOR) {
      return 'Только Директор клуба может обнулять статистику.';
    }

    $time = time();
    $this->db->beginTransaction();
    try {
      $stmtReset = $this->db->prepare("
        UPDATE club_members
        SET cur_coin_contributed = 0, cur_heart_contributed = 0, cur_exp_contributed = 0
        WHERE club_id = :cid
      ");
      $stmtReset->execute([':cid' => $clubId]);

      $stmtClub = $this->db->prepare("
        UPDATE clubs
        SET last_reset_time = :time, last_reset_user = :uid
        WHERE id = :cid
      ");
      $stmtClub->execute([':time' => $time, ':uid' => $userId, ':cid' => $clubId]);

      $this->db->commit();
      return ['success' => true];
    } catch (\Throwable $e) {
      $this->db->rollBack();
      error_log('Club::resetBudgetStats failed: ' . $e->getMessage());
      return 'Ошибка при обнулении статистики.';
    }
  }

  public function setGerb(int $clubId, int $userId, int $gerbId): array|string {
    if ($gerbId < 1 || $gerbId > 10) return 'Неверный номер герба.';
    $stmtMember = $this->db->prepare("SELECT role FROM club_members WHERE club_id = :cid AND user_id = :uid LIMIT 1");
    $stmtMember->execute([':cid' => $clubId, ':uid' => $userId]);
    $role = (int)$stmtMember->fetchColumn();
    if ($role < self::ROLE_DEPUTY) return 'Выбирать герб могут только Директор и Заместитель.';

    $club = $this->getClub($clubId);
    if (!$club) return 'Клуб не найден.';
    $cost = 10000;
    if ((int)$club['coin'] < $cost) return 'В казне клуба недостаточно монет (требуется 10 000 монет).';

    $this->db->beginTransaction();
    try {
      $stmt = $this->db->prepare("UPDATE clubs SET coin = coin - :cost, gerb = :gerb WHERE id = :cid AND coin >= :cost_chk");
      $stmt->execute([':cost' => $cost, ':gerb' => $gerbId, ':cid' => $clubId, ':cost_chk' => $cost]);
      if ($stmt->rowCount() <= 0) {
        $this->db->rollBack();
        return 'В казне клуба недостаточно монет (требуется 10 000 монет).';
      }
      $this->addHistory($clubId, "Клуб установил новый герб №{$gerbId}!", 1, $userId, 0, 'gerb');
      $this->db->commit();
      Core::clearRuntimeCaches();
      return ['success' => true];
    } catch (\Throwable $e) {
      $this->db->rollBack();
      error_log('Club::setGerb failed: ' . $e->getMessage());
      return 'Ошибка при смене герба.';
    }
  }

  public function setAbout(int $clubId, int $userId, string $about): array|string {
    $about = trim($about);
    if (mb_strlen($about) > 100) return 'Информация о клубе не должна превышать 100 символов.';
    $stmtMember = $this->db->prepare("SELECT role FROM club_members WHERE club_id = :cid AND user_id = :uid LIMIT 1");
    $stmtMember->execute([':cid' => $clubId, ':uid' => $userId]);
    $role = (int)$stmtMember->fetchColumn();
    if ($role < self::ROLE_DEPUTY) return 'Редактировать описание могут только Директор и Заместитель.';

    $stmt = $this->db->prepare("UPDATE clubs SET about = :about WHERE id = :cid");
    $stmt->execute([':about' => $about, ':cid' => $clubId]);
    return ['success' => true];
  }

  public function renameClub(int $clubId, int $userId, string $newName): array|string {
    $newName = trim($newName);
    $len = mb_strlen($newName);
    if ($len < 3 || $len > 24) return 'Имя клуба должно быть от 3 до 24 символов.';

    $stmtMember = $this->db->prepare("SELECT role FROM club_members WHERE club_id = :cid AND user_id = :uid LIMIT 1");
    $stmtMember->execute([':cid' => $clubId, ':uid' => $userId]);
    $role = (int)$stmtMember->fetchColumn();
    if ($role < self::ROLE_DIRECTOR) return 'Переименовать клуб может только Директор.';

    $stmtCheck = $this->db->prepare("SELECT COUNT(*) FROM clubs WHERE LOWER(name) = LOWER(:name) AND id != :cid");
    $stmtCheck->execute([':name' => $newName, ':cid' => $clubId]);
    if ($stmtCheck->fetchColumn() > 0) return 'Клуб с таким именем уже существует.';

    $core = new Core();
    $user = $core->getUser($userId);
    $cost = 1000;
    if ($user['coin'] < $cost) return 'Недостаточно монет для переименования (требуется 1000 монет).';

    $this->db->beginTransaction();
    try {
      if (!$core->spend($userId, 'coin', $cost)) {
        $this->db->rollBack();
        return 'Недостаточно монет для переименования (требуется 1000 монет).';
      }
      $stmt = $this->db->prepare("UPDATE clubs SET name = :name WHERE id = :cid");
      $stmt->execute([':name' => $newName, ':cid' => $clubId]);
      $this->addHistory($clubId, "Клуб переименован в «{$newName}»!", 1, $userId, 0, 'rename');
      $this->db->commit();
      return ['success' => true];
    } catch (\Throwable $e) {
      $this->db->rollBack();
      error_log('Club::renameClub failed: ' . $e->getMessage());
      return 'Ошибка при переименовании.';
    }
  }

  public function setHint(int $clubId, int $userId, string $hintText): array|string {
    $hintText = trim($hintText);
    if (mb_strlen($hintText) > 255) return 'Текст объявления не должен превышать 255 символов.';

    $stmtMember = $this->db->prepare("SELECT role FROM club_members WHERE club_id = :cid AND user_id = :uid LIMIT 1");
    $stmtMember->execute([':cid' => $clubId, ':uid' => $userId]);
    $role = (int)$stmtMember->fetchColumn();
    if ($role < self::ROLE_CURATOR) return 'Писать объявления могут директор, зам. директора и кураторы.';

    $time = time();
    $stmt = $this->db->prepare("UPDATE clubs SET hint = :hint, hint_author = :author, hint_time = :time WHERE id = :cid");
    $stmt->execute([':hint' => $hintText, ':author' => $userId, ':time' => $time, ':cid' => $clubId]);
    return ['success' => true];
  }

  public function requestJoin(int $clubId, int $userId): array|string {
    if ($this->getUserClub($userId)) return 'Вы уже состоите в клубе.';
    $stmtLvl = $this->db->prepare("SELECT level FROM users WHERE id = :uid LIMIT 1");
    $stmtLvl->execute([':uid' => $userId]);
    $uLvl = (int)$stmtLvl->fetchColumn();
    if ($uLvl < 5) return 'Вступать в клубы можно с 5 уровня.';
    $club = $this->getClub($clubId);
    if (!$club) return 'Клуб не найден.';

    $count = $this->getMembersCount($clubId);
    $max = $this->getMaxMembers((int)$club['level']);
    if ($count >= $max) return 'В клубе нет свободных мест.';

    $stmt = $this->db->prepare("
      INSERT INTO club_requests (club_id, user_id, created_at)
      VALUES (:cid, :uid, :time)
      ON CONFLICT(club_id, user_id) DO NOTHING
    ");
    $stmt->execute([':cid' => $clubId, ':uid' => $userId, ':time' => time()]);
    return ['success' => true];
  }

  public function getRequests(int $clubId): array {
    $stmt = $this->db->prepare("
      SELECT cr.*, u.name, u.pet, u.level, u.online_time, u.settings
      FROM club_requests cr
      JOIN users u ON cr.user_id = u.id
      WHERE cr.club_id = :cid
      ORDER BY cr.created_at ASC
    ");
    $stmt->execute([':cid' => $clubId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function acceptRequest(int $clubId, int $actorId, int $applicantUserId): array|string {
    $stmtMember = $this->db->prepare("SELECT role FROM club_members WHERE club_id = :cid AND user_id = :uid LIMIT 1");
    $stmtMember->execute([':cid' => $clubId, ':uid' => $actorId]);
    $role = (int)$stmtMember->fetchColumn();
    if ($role < self::ROLE_CURATOR) return 'Принимать заявки могут Директор, Заместитель и Кураторы.';

    try {
      $res = DB::transaction(function (PDO $pdo) use ($clubId, $actorId, $applicantUserId) {
        $club = $this->getClub($clubId);
        if (!$club) return 'Клуб не найден.';

        $stmtApp = $pdo->prepare("SELECT id, name, level FROM users WHERE id = :uid LIMIT 1");
        $stmtApp->execute([':uid' => $applicantUserId]);
        $applicant = $stmtApp->fetch(PDO::FETCH_ASSOC);
        if (!$applicant) {
          $pdo->prepare("DELETE FROM club_requests WHERE club_id = :cid AND user_id = :uid")
            ->execute([':cid' => $clubId, ':uid' => $applicantUserId]);
          return 'Игрок не найден.';
        }
        if ((int)$applicant['level'] < Core::getLevelGate('club')) {
          return 'Вступать в клубы можно с ' . Core::getLevelGate('club') . ' уровня.';
        }

        if ($this->getUserClub($applicantUserId)) {
          $pdo->prepare("DELETE FROM club_requests WHERE club_id = :cid AND user_id = :uid")
            ->execute([':cid' => $clubId, ':uid' => $applicantUserId]);
          return 'Игрок уже вступил в другой клуб.';
        }

        if ($this->getMembersCount($clubId) >= $this->getMaxMembers((int)$club['level'])) {
          return 'В клубе нет свободных мест.';
        }

        $stmtConsume = $pdo->prepare("DELETE FROM club_requests WHERE club_id = :cid AND user_id = :uid");
        $stmtConsume->execute([':cid' => $clubId, ':uid' => $applicantUserId]);
        if ($stmtConsume->rowCount() <= 0) {
          return 'Заявка от этого игрока не найдена.';
        }

        $pdo->prepare("DELETE FROM club_members WHERE user_id = :uid AND club_id NOT IN (SELECT id FROM clubs)")->execute([':uid' => $applicantUserId]);
        $time = time();
        $stmtAdd = $pdo->prepare("
          INSERT INTO club_members (club_id, user_id, role, exp_contributed, coin_contributed, heart_contributed, cur_exp_contributed, cur_coin_contributed, cur_heart_contributed, joined_at)
          VALUES (:cid, :uid, 0, 0, 0, 0, 0, 0, 0, :time)
        ");
        $stmtAdd->execute([':cid' => $clubId, ':uid' => $applicantUserId, ':time' => $time]);

        $pdo->prepare("DELETE FROM club_requests WHERE user_id = :uid")->execute([':uid' => $applicantUserId]);
        $pdo->prepare("DELETE FROM club_invites WHERE user_id = :uid")->execute([':uid' => $applicantUserId]);

        $stmtActor = $pdo->prepare("SELECT name FROM users WHERE id = :id LIMIT 1");
        $stmtActor->execute([':id' => $actorId]);
        $actorName = $stmtActor->fetchColumn() ?: 'Руководство';
        $targetName = $applicant['name'] ?: 'Игрок';
        $this->addHistory($clubId, "{$actorName} принял(а) {$targetName}", 1, $actorId, $applicantUserId, 'accept');

        return ['success' => true];
      });

      if (is_array($res) && !empty($res['success'])) {
        $this->postToClubChat($clubId, $applicantUserId, 'Всем привет! Я новичок в вашем клубе!');
        Core::clearRuntimeCaches();
      }
      return $res;
    } catch (\Throwable $e) {
      error_log('Club::acceptRequest failed: ' . $e->getMessage());
      return 'Ошибка при приеме игрока.';
    }
  }

  public function rejectRequest(int $clubId, int $actorId, int $applicantUserId): array|string {
    $stmtMember = $this->db->prepare("SELECT role FROM club_members WHERE club_id = :cid AND user_id = :uid LIMIT 1");
    $stmtMember->execute([':cid' => $clubId, ':uid' => $actorId]);
    $role = (int)$stmtMember->fetchColumn();
    if ($role < self::ROLE_CURATOR) return 'Недостаточно прав.';

    $stmtDel = $this->db->prepare("DELETE FROM club_requests WHERE club_id = :cid AND user_id = :uid");
    $stmtDel->execute([':cid' => $clubId, ':uid' => $applicantUserId]);
    return ['success' => true];
  }

  public function getMember(int $clubId, int $userId): ?array {
    $stmt = $this->db->prepare("SELECT * FROM club_members WHERE club_id = :cid AND user_id = :uid LIMIT 1");
    $stmt->execute([':cid' => $clubId, ':uid' => $userId]);
    $res = $stmt->fetch(PDO::FETCH_ASSOC);
    return $res ?: null;
  }

  public function getUserContribution(int $clubId, int $userId, int $sort = 1, bool $allTime = false): int {
    $column = match($sort) {
      2 => ($allTime ? 'heart_contributed' : 'cur_heart_contributed'),
      3 => ($allTime ? 'exp_contributed' : 'cur_exp_contributed'),
      default => ($allTime ? 'coin_contributed' : 'cur_coin_contributed')
    };
    $stmt = $this->db->prepare("SELECT {$column} FROM club_members WHERE club_id = :cid AND user_id = :uid LIMIT 1");
    $stmt->execute([':cid' => $clubId, ':uid' => $userId]);
    return (int)$stmt->fetchColumn();
  }

  public function getBudgetRankingsCount(int $clubId): int {
    $stmt = $this->db->prepare("SELECT COUNT(*) FROM club_members WHERE club_id = :cid");
    $stmt->execute([':cid' => $clubId]);
    return (int)$stmt->fetchColumn();
  }

  public function joinClub(int $clubId, int $userId, int $role = self::ROLE_MEMBER): array|string {
    if (!$this->getClub($clubId)) return 'Клуб не найден.';
    $this->db->prepare("DELETE FROM club_members WHERE user_id = :uid AND club_id NOT IN (SELECT id FROM clubs)")->execute([':uid' => $userId]);
    if ($this->getUserClub($userId)) return 'Пользователь уже состоит в клубе.';
    $time = time();
    $stmt = $this->db->prepare("
      INSERT INTO club_members (club_id, user_id, role, exp_contributed, coin_contributed, heart_contributed, cur_exp_contributed, cur_coin_contributed, cur_heart_contributed, joined_at)
      VALUES (:cid, :uid, :role, 0, 0, 0, 0, 0, 0, :time)
    ");
    $stmt->execute([':cid' => $clubId, ':uid' => $userId, ':role' => $role, ':time' => $time]);
    return ['success' => true];
  }

  public function donate(int $clubId, int $userId, int $coins, int $hearts): array|string {
    return $this->addBudget($clubId, $userId, $coins, $hearts);
  }

  public function assignRank(int $clubId, int $actorId, int $targetUserId, int $role): array|string {
    $rankId = match($role) {
      self::ROLE_DIRECTOR => 1,
      self::ROLE_DEPUTY   => 2,
      self::ROLE_CURATOR  => 3,
      self::ROLE_ACTIVIST => 4,
      self::ROLE_MEMBER   => 5,
      self::ROLE_NOVICE   => 6,
      default             => 5
    };
    return $this->setMemberRank($clubId, $actorId, $targetUserId, $rankId);
  }

  public function leaveClub(int $clubId, int $userId): array|string {
    $member = $this->getMember($clubId, $userId);
    if (!$member) return 'Вы не состоите в этом клубе.';

    $core = new Core();
    $user = $core->getUser($userId);
    $userName = $user ? $user['name'] : 'Игрок';

    if ((int)$member['role'] === self::ROLE_DIRECTOR) {
      $membersCount = $this->getMembersCount($clubId);
      if ($membersCount > 1) {
        return 'Директор не может покинуть клуб, пока в нем есть другие участники. Передайте руководство другому игроку.';
      }
      // Single member leaving: return any escrowed exchanges & delete club cleanly
      $this->db->beginTransaction();
      try {
        $this->refundOpenExchanges($clubId, null);
        $this->db->prepare("DELETE FROM collection_exchanges WHERE club_id = :cid")->execute([':cid' => $clubId]);
        $this->db->prepare("DELETE FROM forum_posts WHERE thread_id IN (SELECT id FROM forum_threads WHERE club_id = :cid)")->execute([':cid' => $clubId]);
        $this->db->prepare("DELETE FROM forum_threads WHERE club_id = :cid")->execute([':cid' => $clubId]);
        $this->db->prepare("DELETE FROM club_members WHERE club_id = :cid")->execute([':cid' => $clubId]);
        $this->db->prepare("DELETE FROM club_requests WHERE club_id = :cid")->execute([':cid' => $clubId]);
        $this->db->prepare("DELETE FROM club_invites WHERE club_id = :cid")->execute([':cid' => $clubId]);
        $this->db->prepare("DELETE FROM club_chat WHERE club_id = :cid")->execute([':cid' => $clubId]);
        $this->db->prepare("DELETE FROM club_budget_history WHERE club_id = :cid")->execute([':cid' => $clubId]);
        $this->db->prepare("DELETE FROM club_history WHERE club_id = :cid")->execute([':cid' => $clubId]);
        $this->db->prepare("DELETE FROM clubs WHERE id = :cid")->execute([':cid' => $clubId]);
        $this->db->commit();
        Core::clearRuntimeCaches();
        return ['success' => true, 'disbanded' => true];
      } catch (\Throwable $e) {
        $this->db->rollBack();
        error_log('Club::leaveClub(disband) failed: ' . $e->getMessage());
        return 'Ошибка при роспуске клуба.';
      }
    }

    $this->db->beginTransaction();
    try {
      $this->refundOpenExchanges($clubId, $userId);
      $this->db->prepare("DELETE FROM club_members WHERE club_id = :cid AND user_id = :uid")->execute([':cid' => $clubId, ':uid' => $userId]);
      $this->addHistory($clubId, "{$userName} покинул клуб", 1, $userId, 0, 'leave');
      $this->db->commit();
      Core::clearRuntimeCaches();
      return ['success' => true, 'disbanded' => false];
    } catch (\Throwable $e) {
      $this->db->rollBack();
      error_log('Club::leaveClub failed: ' . $e->getMessage());
      return 'Ошибка при выходе из клуба.';
    }
  }

  private function refundOpenExchanges(int $clubId, ?int $userId): void {
    $sql = "SELECT id, user_id, give_coll, give_part FROM collection_exchanges WHERE club_id = :cid AND status = 0";
    $params = [':cid' => $clubId];
    if ($userId !== null) {
      $sql .= " AND user_id = :uid";
      $params[':uid'] = $userId;
    }
    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (empty($rows)) return;

    $coll = new Collection();
    $upd = $this->db->prepare("UPDATE collection_exchanges SET status = 2 WHERE id = :id AND status = 0");
    foreach ($rows as $row) {
      $upd->execute([':id' => (int)$row['id']]);
      if ($upd->rowCount() > 0) {
        $coll->addPart((int)$row['user_id'], (int)$row['give_coll'], (int)$row['give_part'], 1);
      }
    }
  }

  public function getBuilds(array $club): array {
    $json = $club['builds'] ?? '';
    $data = $json ? json_decode($json, true) : [];
    $builds = [];
    for ($i = 1; $i <= 6; $i++) {
      $lvl = (int)($data['b' . $i] ?? 0);
      $def = self::$buildNames[$i];
      $bonusVal = (int)round($lvl * $def['perLvl']);
      $builds[$i] = [
        'id'        => $i,
        'name'      => $def['name'],
        'level'     => $lvl,
        'max'       => $def['max'],
        'desc'      => sprintf($def['desc'], $bonusVal),
        'shortDesc' => sprintf($def['shortDesc'], $bonusVal),
        'bonusVal'  => $bonusVal,
        'img'       => 'build' . $i . '_' . ($lvl >= 10 ? '2' : ($lvl >= 5 ? '1' : '0')) . '.png',
        'costCoin'  => $lvl < 20 ? (int)round(1000 + ($lvl * 1500)) : (int)round(31000 + (($lvl - 19) ** 1.45) * 2200),
        'costHeart' => $lvl < 20 ? (int)round(2000 + ($lvl * 2000)) : (int)round(42000 + (($lvl - 19) ** 1.45) * 4000),
      ];
    }
    return $builds;
  }

  public function upgradeBuild(int $clubId, int $userId, int $type): array|string {
    if (!isset(self::$buildNames[$type])) {
      return 'Неверный тип постройки.';
    }

    $stmtMember = $this->db->prepare("SELECT * FROM club_members WHERE club_id = :club_id AND user_id = :user_id LIMIT 1");
    $stmtMember->execute([':club_id' => $clubId, ':user_id' => $userId]);
    $member = $stmtMember->fetch(PDO::FETCH_ASSOC);
    if (!$member || (int)$member['role'] < self::ROLE_DEPUTY) {
      return 'Улучшать постройки могут только Директор и Заместитель.';
    }

    $club = $this->getClub($clubId);
    if (!$club) return 'Клуб не найден.';

    $builds = $this->getBuilds($club);
    $b = $builds[$type];
    if ($b['level'] >= $b['max']) {
      return 'Постройка уже максимального уровня.';
    }

    if ($club['coin'] < $b['costCoin']) {
      return 'В казне клуба недостаточно монет (требуется ' . $b['costCoin'] . ').';
    }
    if ($club['heart'] < $b['costHeart']) {
      return 'В казне клуба недостаточно сердечек (требуется ' . $b['costHeart'] . ').';
    }

    $this->db->beginTransaction();
    try {
      $currentBuilds = json_decode($club['builds'] ?: '{}', true) ?: [];
      $currentBuilds['b' . $type] = $b['level'] + 1;
      $newBuildsJson = json_encode($currentBuilds);

      $stmtUpdate = $this->db->prepare("
        UPDATE clubs
        SET coin = coin - :coin, heart = heart - :heart, builds = :builds
        WHERE id = :club_id AND coin >= :coin_chk AND heart >= :heart_chk
      ");
      $stmtUpdate->execute([
        ':coin' => $b['costCoin'],
        ':heart' => $b['costHeart'],
        ':builds' => $newBuildsJson,
        ':club_id' => $clubId,
        ':coin_chk' => $b['costCoin'],
        ':heart_chk' => $b['costHeart'],
      ]);
      if ($stmtUpdate->rowCount() <= 0) {
        $this->db->rollBack();
        return 'В казне клуба недостаточно ресурсов для улучшения.';
      }

      $this->addHistory($clubId, "Постройка «{$b['name']}» улучшена до " . ($b['level'] + 1) . " уровня!", 1);
      $this->db->commit();
      Core::clearRuntimeCaches();
      return ['success' => true, 'new_level' => $b['level'] + 1];
    } catch (\Throwable $e) {
      $this->db->rollBack();
      error_log('Club::upgradeBuild failed: ' . $e->getMessage());
      return 'Ошибка при улучшении постройки.';
    }
  }

  public function getClubBonuses(int $clubId): array {
    $club = $this->getClub($clubId);
    if (!$club) {
      return ['personal_exp' => 0, 'club_exp' => 0, 'house_beauty' => 0, 'clothes_beauty' => 0, 'chest_beauty' => 0, 'garden_beauty' => 0, 'level_hearts' => 0, 'level_exp' => 0];
    }
    $builds = $this->getBuilds($club);
    $lvl = (int)$club['level'];
    return [
      'personal_exp'   => $builds[1]['bonusVal'] + (int)floor($lvl / 3),
      'club_exp'       => $builds[2]['bonusVal'],
      'house_beauty'   => $builds[3]['bonusVal'],
      'clothes_beauty' => $builds[4]['bonusVal'],
      'chest_beauty'   => $builds[5]['bonusVal'],
      'garden_beauty'  => $builds[6]['bonusVal'],
      'level_hearts'   => $lvl,
      'level_exp'      => (int)floor($lvl / 3),
    ];
  }

  public function canClaimLeadership(int $clubId, int $userId): bool {
    $member = $this->getMember($clubId, $userId);
    if (!$member || (int)$member['role'] !== self::ROLE_DEPUTY) return false;
    $stmt = $this->db->prepare("
      SELECT u.online_time
      FROM club_members cm
      JOIN users u ON cm.user_id = u.id
      WHERE cm.club_id = :cid AND cm.role = :role
      LIMIT 1
    ");
    $stmt->execute([':cid' => $clubId, ':role' => self::ROLE_DIRECTOR]);
    $dirOnline = $stmt->fetchColumn();
    if ($dirOnline === false) return true;
    return (int)$dirOnline > 0 && (time() - (int)$dirOnline) > (30 * 86400);
  }

  public function claimLeadership(int $clubId, int $deputyUserId): array|string {
    if (!$this->canClaimLeadership($clubId, $deputyUserId)) {
      return 'Принять руководство можно только Заместителю, если Директор не заходил более 30 дней.';
    }
    $stmtDir = $this->db->prepare("SELECT user_id FROM club_members WHERE club_id = :cid AND role = :role LIMIT 1");
    $stmtDir->execute([':cid' => $clubId, ':role' => self::ROLE_DIRECTOR]);
    $oldDirId = (int)$stmtDir->fetchColumn();

    $core = new Core();
    $dep = $core->getUser($deputyUserId, null, false);
    $depName = $dep ? $dep['name'] : 'Заместитель';

    $this->db->beginTransaction();
    try {
      if ($oldDirId > 0) {
        $this->db->prepare("UPDATE club_members SET role = :r WHERE club_id = :cid AND user_id = :uid")
          ->execute([':r' => self::ROLE_DEPUTY, ':cid' => $clubId, ':uid' => $oldDirId]);
      }
      $this->db->prepare("UPDATE club_members SET role = :r WHERE club_id = :cid AND user_id = :uid")
        ->execute([':r' => self::ROLE_DIRECTOR, ':cid' => $clubId, ':uid' => $deputyUserId]);
      $this->db->prepare("UPDATE clubs SET creator_id = :uid WHERE id = :cid")
        ->execute([':uid' => $deputyUserId, ':cid' => $clubId]);
      $this->addHistory($clubId, "{$depName} принял руководство клубом из-за отсутствия Директора (>30 дней).", 1, $deputyUserId, $oldDirId, 'claim_leader');
      $this->db->commit();
      $this->postToClubChat($clubId, $deputyUserId, "Принято руководство клубом (предыдущий Директор отсутствовал более 30 дней).");
      return ['success' => true];
    } catch (\Throwable $e) {
      $this->db->rollBack();
      error_log('Club::claimLeadership failed: ' . $e->getMessage());
      return 'Ошибка при передаче руководства.';
    }
  }

  public function getMemberRole(int $clubId, int $userId): int {
    $m = $this->getMember($clubId, $userId);
    return $m !== null ? (int)$m['role'] : -1;
  }

  public function setMemberRank(int $clubId, int $actorId, int $targetUserId, int $rankId): array|string {
    if (!isset(self::$rankToRole[$rankId])) {
      return 'Неверное звание.';
    }
    $newRole = self::$rankToRole[$rankId];

    $actorMember = $this->getMember($clubId, $actorId);
    if (!$actorMember || (int)$actorMember['role'] < self::ROLE_CURATOR) {
      return 'Недостаточно прав для изменения звания.';
    }
    $actorRole = (int)$actorMember['role'];

    $targetMember = $this->getMember($clubId, $targetUserId);
    if (!$targetMember) {
      return 'Игрок не найден в клубе.';
    }
    $targetRole = (int)$targetMember['role'];

    if ($actorId === $targetUserId) {
      return 'Вы не можете изменить звание самому себе.';
    }

    if ($newRole >= self::ROLE_DEPUTY && $actorRole !== self::ROLE_DIRECTOR) {
      return 'Назначать Заместителя или Директора может только Директор клуба.';
    }

    if ($actorRole !== self::ROLE_DIRECTOR && $targetRole >= $actorRole) {
      return 'Вы не можете изменить звание игроку с равным или более высоким званием.';
    }

    if ($actorRole === self::ROLE_CURATOR && $newRole >= self::ROLE_CURATOR) {
      return 'Куратор может назначать только звания Активист, Участник и Новичок.';
    }

    $core = new Core();
    $actor = $core->getUser($actorId);
    $target = $core->getUser($targetUserId);
    $actorName = $actor ? $actor['name'] : 'Руководство';
    $targetName = $target ? $target['name'] : 'Игрок';
    $newRoleName = self::$roleNames[$newRole];

    try {
      return DB::transaction(function (PDO $pdo) use ($clubId, $actorId, $targetUserId, $newRole, $actorName, $targetName, $newRoleName) {
        if ($newRole === self::ROLE_DIRECTOR) {
          // Demote any existing Deputy (other than actor/target) to Curator so only 1 Deputy exists
          $pdo->prepare("UPDATE club_members SET role = :curator WHERE club_id = :cid AND role = :deputy AND user_id != :actor AND user_id != :target")
            ->execute([
              ':curator' => self::ROLE_CURATOR,
              ':cid'     => $clubId,
              ':deputy'  => self::ROLE_DEPUTY,
              ':actor'   => $actorId,
              ':target'  => $targetUserId,
            ]);
          $pdo->prepare("UPDATE club_members SET role = :role WHERE club_id = :cid AND user_id = :uid")
            ->execute([':role' => self::ROLE_DEPUTY, ':cid' => $clubId, ':uid' => $actorId]);
          $pdo->prepare("UPDATE clubs SET creator_id = :uid WHERE id = :cid")
            ->execute([':uid' => $targetUserId, ':cid' => $clubId]);
        } elseif ($newRole === self::ROLE_DEPUTY) {
          $stmtDep = $pdo->prepare("SELECT user_id FROM club_members WHERE club_id = :cid AND role = :role AND user_id != :uid");
          $stmtDep->execute([':cid' => $clubId, ':role' => self::ROLE_DEPUTY, ':uid' => $targetUserId]);
          $oldDepId = $stmtDep->fetchColumn();
          if ($oldDepId) {
            $pdo->prepare("UPDATE club_members SET role = :role WHERE club_id = :cid AND user_id = :uid")
              ->execute([':role' => self::ROLE_CURATOR, ':cid' => $clubId, ':uid' => $oldDepId]);
          }
        }

        $pdo->prepare("UPDATE club_members SET role = :role WHERE club_id = :cid AND user_id = :uid")
          ->execute([':role' => $newRole, ':cid' => $clubId, ':uid' => $targetUserId]);

        $this->addHistory($clubId, "{$actorName} изменил(а) звание {$targetName} на «{$newRoleName}»", 1, $actorId, $targetUserId, 'rank');
        return ['success' => true];
      });
    } catch (\Throwable $e) {
      error_log('Club::setMemberRank failed: ' . $e->getMessage());
      return 'Ошибка при изменении звания.';
    }
  }

  public function kickMember(int $clubId, int $actorId, int $targetUserId): array|string {
    $actorMember = $this->getMember($clubId, $actorId);
    if (!$actorMember || (int)$actorMember['role'] < self::ROLE_CURATOR) {
      return 'Недостаточно прав для исключения игроков.';
    }
    $actorRole = (int)$actorMember['role'];

    $targetMember = $this->getMember($clubId, $targetUserId);
    if (!$targetMember) {
      return 'Игрок не найден в клубе.';
    }
    $targetRole = (int)$targetMember['role'];

    if ($targetRole === self::ROLE_DIRECTOR) {
      return 'Нельзя выгнать Директора клуба.';
    }

    if ($actorId === $targetUserId) {
      return 'Используйте выход из клуба, чтобы покинуть его.';
    }

    if ($actorRole !== self::ROLE_DIRECTOR && $targetRole >= $actorRole) {
      return 'Вы не можете выгнать игрока с равным или более высоким званием.';
    }

    $core = new Core();
    $actor = $core->getUser($actorId);
    $target = $core->getUser($targetUserId);
    $actorName = $actor ? $actor['name'] : 'Руководство';
    $targetName = $target ? $target['name'] : 'Игрок';

    $this->db->beginTransaction();
    try {
      $this->refundOpenExchanges($clubId, $targetUserId);
      $this->db->prepare("DELETE FROM club_members WHERE club_id = :cid AND user_id = :uid")
        ->execute([':cid' => $clubId, ':uid' => $targetUserId]);
      $this->addHistory($clubId, "{$actorName} выгнал {$targetName}", 1, $actorId, $targetUserId, 'kick');
      $this->db->commit();
      Core::clearRuntimeCaches();
      return ['success' => true];
    } catch (\Throwable $e) {
      $this->db->rollBack();
      error_log('Club::kickMember failed: ' . $e->getMessage());
      return 'Ошибка при исключении игрока.';
    }
  }

  public function invitePlayer(int $clubId, int $actorId, int $targetUserId): array|string {
    $actorMember = $this->getMember($clubId, $actorId);
    if (!$actorMember || (int)$actorMember['role'] < self::ROLE_CURATOR) {
      return 'Недостаточно прав для приглашения игроков в клуб.';
    }

    $targetClub = $this->getUserClub($targetUserId);
    if ($targetClub) {
      return 'Игрок уже состоит в клубе.';
    }

    $club = $this->getClub($clubId);
    if (!$club) return 'Клуб не найден.';

    $count = $this->getMembersCount($clubId);
    $max = $this->getMaxMembers((int)$club['level']);
    if ($count >= $max) {
      return 'В клубе нет свободных мест.';
    }

    $core = new Core();
    $targetUser = $core->getUser($targetUserId);
    if (!$targetUser) return 'Игрок не найден.';
    $targetSettings = $core->getAllG($targetUser, 'settings') ?: [];
    if (isset($targetSettings['club_invites']) && (int)$targetSettings['club_invites'] === 0) {
      return 'Игрок запретил приглашения в клубы в настройках игры.';
    }

    $time = time();
    $stmt = $this->db->prepare("
      INSERT INTO club_invites (club_id, user_id, inviter_id, created_at)
      VALUES (:cid, :target, :actor, :time)
      ON CONFLICT(club_id, user_id) DO UPDATE SET inviter_id = :actor, created_at = :time
    ");
    $stmt->execute([':cid' => $clubId, ':target' => $targetUserId, ':actor' => $actorId, ':time' => $time]);

    $actor = $core->getUser($actorId, null, false);
    $actorName = $actor ? $actor['name'] : 'Руководство клуба';
    $inviteMsg = "Игрок {$actorName} приглашает вас в клуб «{$club['name']}»! Откройте раздел «Клуб» в нижнем меню, чтобы принять или отклонить приглашение.";
    $mess = new Messages();
    $mess->send($actorId, $targetUserId, $inviteMsg);

    return ['success' => true];
  }

  public function acceptInvite(int $clubId, int $userId): array|string {
    if ($this->getUserClub($userId)) {
      return 'Вы уже состоите в клубе.';
    }
    $stmtLvl = $this->db->prepare("SELECT level FROM users WHERE id = :uid LIMIT 1");
    $stmtLvl->execute([':uid' => $userId]);
    $uLvl = (int)$stmtLvl->fetchColumn();
    if ($uLvl < Core::getLevelGate('club')) {
      return 'Вступать в клубы можно с ' . Core::getLevelGate('club') . ' уровня.';
    }

    try {
      $res = DB::transaction(function (PDO $pdo) use ($clubId, $userId) {
        if ($this->getUserClub($userId)) {
          return 'Вы уже состоите в клубе.';
        }
        $club = $this->getClub($clubId);
        if (!$club) return 'Клуб не найден.';

        if ($this->getMembersCount($clubId) >= $this->getMaxMembers((int)$club['level'])) {
          return 'В клубе нет свободных мест.';
        }

        $stmtConsume = $pdo->prepare("DELETE FROM club_invites WHERE club_id = :cid AND user_id = :uid");
        $stmtConsume->execute([':cid' => $clubId, ':uid' => $userId]);
        if ($stmtConsume->rowCount() <= 0) {
          return 'Приглашение в этот клуб не найдено.';
        }

        $pdo->prepare("DELETE FROM club_members WHERE user_id = :uid AND club_id NOT IN (SELECT id FROM clubs)")->execute([':uid' => $userId]);
        $time = time();
        $stmtAdd = $pdo->prepare("
          INSERT INTO club_members (club_id, user_id, role, exp_contributed, coin_contributed, heart_contributed, cur_exp_contributed, cur_coin_contributed, cur_heart_contributed, joined_at)
          VALUES (:cid, :uid, 0, 0, 0, 0, 0, 0, 0, :time)
        ");
        $stmtAdd->execute([':cid' => $clubId, ':uid' => $userId, ':time' => $time]);

        $pdo->prepare("DELETE FROM club_invites WHERE user_id = :uid")->execute([':uid' => $userId]);
        $pdo->prepare("DELETE FROM club_requests WHERE user_id = :uid")->execute([':uid' => $userId]);

        $stmtTarget = $pdo->prepare("SELECT name FROM users WHERE id = :id LIMIT 1");
        $stmtTarget->execute([':id' => $userId]);
        $targetName = $stmtTarget->fetchColumn() ?: 'Игрок';
        $this->addHistory($clubId, "{$targetName} вступил(а) в клуб по приглашению", 1, $userId, 0, 'join');

        return ['success' => true];
      });

      if (is_array($res) && !empty($res['success'])) {
        $this->postToClubChat($clubId, $userId, 'Всем привет! Я новичок в вашем клубе!');
        Core::clearRuntimeCaches();
      }
      return $res;
    } catch (\Throwable $e) {
      error_log('Club::acceptInvite failed: ' . $e->getMessage());
      return 'Ошибка при вступлении в клуб.';
    }
  }
}
