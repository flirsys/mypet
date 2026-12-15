<?php
namespace core;

use PDO;

class Collection {
  public PDO $db;
  public const MAX_ARTIFACT_LEVEL = 25;
  public const ARTIFACT_BEAUTY_PER_LEVEL = 25;

  public static array $definitions = [
    1 => [
      'id'          => 1,
      'name'        => 'Самолетики',
      'prefix'      => 'c4',
      'artifact'    => 'Боевой Истребитель',
      'artImg'      => 'citem4.png',
      'parts'       => [
        1 => 'Штурмовик',
        2 => 'Дирижабль',
        3 => 'Бомбардировщик',
        4 => 'Аэроплан',
        5 => 'Планер',
        6 => 'Боинг',
        7 => 'Стелс',
        8 => 'Аэробус',
      ],
    ],
    2 => [
      'id'          => 2,
      'name'        => 'Ракушки',
      'prefix'      => 'c2',
      'artifact'    => 'Королевская Раковина',
      'artImg'      => 'citem2.png',
      'parts'       => [
        1 => 'Перламутровая',
        2 => 'Морской гребешок',
        3 => 'Спиральная',
        4 => 'Аммонит',
        5 => 'Коралловая',
        6 => 'Океанская',
        7 => 'Жемчужница',
        8 => 'Наутилус',
      ],
    ],
    3 => [
      'id'          => 3,
      'name'        => 'Орешки',
      'prefix'      => 'c1',
      'artifact'    => 'Золотой Желудь',
      'artImg'      => 'citem1.png',
      'parts'       => [
        1 => 'Фундук',
        2 => 'Кешью',
        3 => 'Грецкий',
        4 => 'Миндаль',
        5 => 'Арахис',
        6 => 'Кедровый',
        7 => 'Фисташка',
        8 => 'Пекан',
      ],
    ],
    4 => [
      'id'          => 4,
      'name'        => 'Кристаллы',
      'prefix'      => 'c3',
      'artifact'    => 'Магический Кристалл',
      'artImg'      => 'citem3.png',
      'parts'       => [
        1 => 'Аметист',
        2 => 'Сапфир',
        3 => 'Рубин',
        4 => 'Топаз',
        5 => 'Изумруд',
        6 => 'Алмаз',
        7 => 'Опал',
        8 => 'Янтарь',
      ],
    ],
  ];

  public function __construct() {
    $this->db = DB::get();
  }

  public function getUserCollections(int $userId): array {
    $stmt = $this->db->prepare("SELECT collection_id, part_id, count FROM user_collections WHERE user_id = :uid");
    $stmt->execute([':uid' => $userId]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $userParts = [];
    foreach ($rows as $r) {
      $userParts[(int)$r['collection_id']][(int)$r['part_id']] = (int)$r['count'];
    }

    $result = [];
    foreach (self::$definitions as $cid => $def) {
      $partsData = [];
      $ownedPartsCount = 0;
      $canAssemble = true;

      for ($p = 1; $p <= 8; $p++) {
        $count = $userParts[$cid][$p] ?? 0;
        if ($count > 0) $ownedPartsCount++;
        if ($count < 1) $canAssemble = false;

        $partsData[$p] = [
          'id'       => $p,
          'name'     => $def['parts'][$p],
          'count'    => $count,
          'has'      => $count > 0,
          'img'      => '/view/image/collection/' . $def['prefix'] . 'part' . $p . '.png',
          'grayImg'  => '/view/image/collection/gray/' . $def['prefix'] . 'part' . $p . '.png',
        ];
      }

      $result[$cid] = [
        'id'          => $cid,
        'name'        => $def['name'],
        'prefix'      => $def['prefix'],
        'artifact'    => $def['artifact'],
        'artImg'      => $def['artImg'],
        'parts'       => $partsData,
        'ownedCount'  => $ownedPartsCount,
        'totalParts'  => 8,
        'canAssemble' => $canAssemble,
      ];
    }
    return $result;
  }

  public function getCollection(int $userId, int $collectionId): ?array {
    $all = $this->getUserCollections($userId);
    return $all[$collectionId] ?? null;
  }

  public function assembleCollection(int $userId, int $collectionId): array|string {
    if (!isset(self::$definitions[$collectionId])) {
      return 'Неверная коллекция.';
    }

    $col = $this->getCollection($userId, $collectionId);
    if (!$col || !$col['canAssemble']) {
      return 'У вас не хватает частей для сборки этой коллекции.';
    }

    $currentLevel = $this->getArtifactLevel($userId, $collectionId);
    if ($currentLevel >= self::MAX_ARTIFACT_LEVEL) {
      return 'Артефакт уже максимального ' . self::MAX_ARTIFACT_LEVEL . ' уровня.';
    }

    $this->db->beginTransaction();
    try {
      // Atomically deduct 1 from each part (prevents parallel double-assemble duplication!)
      $stmtDec = $this->db->prepare("
        UPDATE user_collections
        SET count = count - 1
        WHERE user_id = :uid AND collection_id = :cid AND part_id = :pid AND count >= 1
      ");
      for ($p = 1; $p <= 8; $p++) {
        $stmtDec->execute([':uid' => $userId, ':cid' => $collectionId, ':pid' => $p]);
        if ($stmtDec->rowCount() <= 0) {
          $this->db->rollBack();
          return 'У вас не хватает частей для сборки этой коллекции.';
        }
      }

      // Upgrade artifact
      $newLevel = $currentLevel + 1;
      $stmtArt = $this->db->prepare("
        INSERT INTO user_artifacts (user_id, collection_id, level)
        VALUES (:uid, :cid, :lvl)
        ON CONFLICT(user_id, collection_id) DO UPDATE SET level = :lvl
      ");
      $stmtArt->execute([':uid' => $userId, ':cid' => $collectionId, ':lvl' => $newLevel]);

      $this->db->commit();
      Core::clearRuntimeCaches();
      return ['success' => true, 'new_level' => $newLevel];
    } catch (\Throwable $e) {
      $this->db->rollBack();
      return 'Ошибка при сборке: ' . $e->getMessage();
    }
  }

  public function getArtifactLevel(int $userId, int $collectionId): int {
    $stmt = $this->db->prepare("SELECT level FROM user_artifacts WHERE user_id = :uid AND collection_id = :cid LIMIT 1");
    $stmt->execute([':uid' => $userId, ':cid' => $collectionId]);
    return (int)$stmt->fetchColumn();
  }

  public function getArtifactLevelsSum(int $userId): int {
    $stmt = $this->db->prepare("SELECT COALESCE(SUM(level), 0) FROM user_artifacts WHERE user_id = :uid");
    $stmt->execute([':uid' => $userId]);
    return (int)$stmt->fetchColumn();
  }

  public function getUserArtifacts(int $userId): array {
    $stmt = $this->db->prepare("SELECT collection_id, level FROM user_artifacts WHERE user_id = :uid");
    $stmt->execute([':uid' => $userId]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $levels = [];
    foreach ($rows as $r) {
      $levels[(int)$r['collection_id']] = (int)$r['level'];
    }

    $collections = $this->getUserCollections($userId);

    $artifacts = [];
    $totalBeauty = 0;
    foreach (self::$definitions as $cid => $def) {
      $lvl = $levels[$cid] ?? 0;
      $beauty = $lvl * self::ARTIFACT_BEAUTY_PER_LEVEL;
      $totalBeauty += $beauty;

      $canUpgrade = ($collections[$cid]['canAssemble'] ?? false) && ($lvl < self::MAX_ARTIFACT_LEVEL);

      $artifacts[$cid] = [
        'id'          => $cid,
        'name'        => $def['artifact'],
        'collName'    => $def['name'],
        'level'       => $lvl,
        'maxLevel'    => self::MAX_ARTIFACT_LEVEL,
        'beauty'      => $beauty,
        'img'         => '/view/image/collection/' . $def['artImg'],
        'grayImg'     => '/view/image/collection/gray/' . $def['artImg'],
        'isAssembled' => $lvl > 0,
        'canUpgrade'  => $canUpgrade,
      ];
    }
    return ['artifacts' => $artifacts, 'totalBeauty' => $totalBeauty];
  }

  public function addPart(int $userId, int $collectionId, int $partId, int $count = 1): void {
    $stmt = $this->db->prepare("
      INSERT INTO user_collections (user_id, collection_id, part_id, count)
      VALUES (:uid, :cid, :pid, :cnt)
      ON CONFLICT(user_id, collection_id, part_id) DO UPDATE SET count = count + :cnt
    ");
    $stmt->execute([':uid' => $userId, ':cid' => $collectionId, ':pid' => $partId, ':cnt' => $count]);
  }

  public function getClubMembersWithPart(int $clubId, int $collectionId, int $partId): array {
    $stmt = $this->db->prepare("
      SELECT u.id as user_id, u.name, u.pet, uc.count
      FROM club_members cm
      JOIN users u ON cm.user_id = u.id
      JOIN user_collections uc ON uc.user_id = u.id
      WHERE cm.club_id = :cid AND uc.collection_id = :col_id AND uc.part_id = :pid AND uc.count > 0
      ORDER BY uc.count DESC, u.level DESC
    ");
    $stmt->execute([':cid' => $clubId, ':col_id' => $collectionId, ':pid' => $partId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function getClubExchanges(int $clubId): array {
    $stmt = $this->db->prepare("
      SELECT ce.*, u.name as user_name, u.pet as user_pet
      FROM collection_exchanges ce
      JOIN users u ON ce.user_id = u.id
      WHERE ce.club_id = :cid AND ce.status = 0
      ORDER BY ce.created_at DESC
    ");
    $stmt->execute([':cid' => $clubId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function getUserExchange(int $clubId, int $userId): ?array {
    $stmt = $this->db->prepare("
      SELECT * FROM collection_exchanges
      WHERE club_id = :cid AND user_id = :uid AND status = 0
      LIMIT 1
    ");
    $stmt->execute([':cid' => $clubId, ':uid' => $userId]);
    $res = $stmt->fetch(PDO::FETCH_ASSOC);
    return $res ?: null;
  }

  public function createExchange(int $clubId, int $userId, int $wantColl, int $wantPart, int $giveColl, int $givePart): array|string {
    if (!isset(self::$definitions[$wantColl]['parts'][$wantPart]) || !isset(self::$definitions[$giveColl]['parts'][$givePart])) {
      return 'Выбрана несуществующая часть коллекции.';
    }
    if ($wantColl === $giveColl && $wantPart === $givePart) {
      return 'Нельзя обменивать одинаковые части коллекции.';
    }
    if ($this->getUserExchange($clubId, $userId)) {
      return 'У вас уже есть активное предложение на обмен. Отмените его перед созданием нового.';
    }

    $core = new Core();
    $this->db->beginTransaction();
    try {
      $stmtDec = $this->db->prepare("
        UPDATE user_collections
        SET count = count - 1
        WHERE user_id = :uid AND collection_id = :cid AND part_id = :pid AND count >= 1
      ");
      $stmtDec->execute([':uid' => $userId, ':cid' => $giveColl, ':pid' => $givePart]);
      if ($stmtDec->rowCount() <= 0) {
        $this->db->rollBack();
        return 'У вас нет выбранной для отдачи части коллекции.';
      }

      if (!$core->spend($userId, 'coin', 10)) {
        $this->db->rollBack();
        return 'Недостаточно монет для пошлины (требуется 10 монет).';
      }

      $stmtIns = $this->db->prepare("
        INSERT INTO collection_exchanges (club_id, user_id, want_coll, want_part, give_coll, give_part, status, created_at)
        VALUES (:cid, :uid, :wcoll, :wpart, :gcoll, :gpart, 0, :time)
      ");
      $stmtIns->execute([
        ':cid'   => $clubId,
        ':uid'   => $userId,
        ':wcoll' => $wantColl,
        ':wpart' => $wantPart,
        ':gcoll' => $giveColl,
        ':gpart' => $givePart,
        ':time'  => time(),
      ]);

      $this->db->commit();
      return ['success' => true];
    } catch (\Throwable $e) {
      $this->db->rollBack();
      return 'Ошибка при создании предложения: ' . $e->getMessage();
    }
  }

  public function cancelExchange(int $exchangeId, int $userId): array|string {
    $stmt = $this->db->prepare("SELECT * FROM collection_exchanges WHERE id = :id AND user_id = :uid AND status = 0 LIMIT 1");
    $stmt->execute([':id' => $exchangeId, ':uid' => $userId]);
    $ex = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$ex) return 'Предложение не найдено.';

    $this->db->beginTransaction();
    try {
      $upd = $this->db->prepare("UPDATE collection_exchanges SET status = 2 WHERE id = :id AND user_id = :uid AND status = 0");
      $upd->execute([':id' => $exchangeId, ':uid' => $userId]);
      if ($upd->rowCount() <= 0) {
        $this->db->rollBack();
        return 'Предложение уже закрыто.';
      }
      // Return given part exactly once
      $this->addPart($userId, (int)$ex['give_coll'], (int)$ex['give_part'], 1);
      $this->db->commit();
      return ['success' => true];
    } catch (\Throwable $e) {
      $this->db->rollBack();
      return 'Ошибка при отмене: ' . $e->getMessage();
    }
  }

  public function acceptExchange(int $exchangeId, int $acceptingUserId): array|string {
    $stmt = $this->db->prepare("SELECT * FROM collection_exchanges WHERE id = :id AND status = 0 LIMIT 1");
    $stmt->execute([':id' => $exchangeId]);
    $ex = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$ex) return 'Предложение не найдено или уже закрыто.';

    if ((int)$ex['user_id'] === $acceptingUserId) {
      return 'Вы не можете принять собственное предложение.';
    }

    $clubModel = new Club();
    if (!$clubModel->getMember((int)$ex['club_id'], $acceptingUserId)) {
      return 'Принимать обмен могут только участники этого клуба.';
    }

    $core = new Core();
    $this->db->beginTransaction();
    try {
      // Atomically claim the open exchange first (prevents parallel double-accept!)
      $stmtDone = $this->db->prepare("UPDATE collection_exchanges SET status = 1 WHERE id = :id AND status = 0");
      $stmtDone->execute([':id' => $exchangeId]);
      if ($stmtDone->rowCount() <= 0) {
        $this->db->rollBack();
        return 'Предложение уже принято или отменено.';
      }

      // Atomically deduct wanted part from accepting user
      $stmtDec = $this->db->prepare("
        UPDATE user_collections
        SET count = count - 1
        WHERE user_id = :uid AND collection_id = :cid AND part_id = :pid AND count >= 1
      ");
      $stmtDec->execute([
        ':uid' => $acceptingUserId,
        ':cid' => (int)$ex['want_coll'],
        ':pid' => (int)$ex['want_part']
      ]);
      if ($stmtDec->rowCount() <= 0) {
        $this->db->rollBack();
        return 'У вас нет нужной части для этого обмена.';
      }

      if (!$core->spend($acceptingUserId, 'coin', 10)) {
        $this->db->rollBack();
        return 'Недостаточно монет для пошлины (требуется 10 монет).';
      }

      // Transfer both parts
      $this->addPart((int)$ex['user_id'], (int)$ex['want_coll'], (int)$ex['want_part'], 1);
      $this->addPart($acceptingUserId, (int)$ex['give_coll'], (int)$ex['give_part'], 1);

      $this->db->commit();
      return ['success' => true];
    } catch (\Throwable $e) {
      $this->db->rollBack();
      return 'Ошибка при обмене: ' . $e->getMessage();
    }
  }
}
