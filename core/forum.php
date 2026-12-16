<?php
namespace core;

use PDO;

class Forum {
  public const CLUB_SEC_PUBLIC   = 1;
  public const CLUB_SEC_MEMBERS  = 2;
  public const CLUB_SEC_DIRECTOR = 3;

  public static array $clubSections = [
    self::CLUB_SEC_PUBLIC   => 'Общее',
    self::CLUB_SEC_MEMBERS  => 'Клубное',
    self::CLUB_SEC_DIRECTOR => 'Для директора',
  ];

  public PDO $db;

  public function __construct() {
    $this->db = DB::get();
  }

  public function getAccessibleClubSections(int $clubId, int $userId): array {
    $sections = [self::CLUB_SEC_PUBLIC => self::$clubSections[self::CLUB_SEC_PUBLIC]];
    if ($clubId > 0 && $userId > 0) {
      $clubModel = new Club();
      $member = $clubModel->getMember($clubId, $userId);
      if ($member) {
        $sections[self::CLUB_SEC_MEMBERS] = self::$clubSections[self::CLUB_SEC_MEMBERS];
        if ((int)$member['role'] >= Club::ROLE_DEPUTY) {
          $sections[self::CLUB_SEC_DIRECTOR] = self::$clubSections[self::CLUB_SEC_DIRECTOR];
        }
      }
    }
    return $sections;
  }

  public function canAccessClubSection(int $clubId, int $section, int $userId): bool {
    $allowed = $this->getAccessibleClubSections($clubId, $userId);
    return isset($allowed[$section]);
  }

  public function getCategories(int $parentId = 0): array {
    $stmt = $this->db->prepare("
      SELECT fc.*,
        (SELECT COUNT(*) FROM forum_threads WHERE category_id = fc.id AND club_id = 0) as threads_count
      FROM forum_categories fc
      WHERE fc.parent_id = :parent_id
      ORDER BY fc.sort_order ASC, fc.id ASC
    ");
    $stmt->execute([':parent_id' => $parentId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function getCategory(int $id): ?array {
    $stmt = $this->db->prepare("SELECT * FROM forum_categories WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $id]);
    $res = $stmt->fetch(PDO::FETCH_ASSOC);
    return $res ?: null;
  }

  public function hasUnreadInCategory(int $userId, int $categoryId, int $clubId = 0): bool {
    if ($userId <= 0 || $categoryId <= 0) return false;
    if ($clubId > 0) {
      $stmt = $this->db->prepare("
        SELECT 1
        FROM forum_threads ft
        WHERE ft.club_id = :club_id AND ft.category_id = :cat_id
          AND COALESCE((SELECT fr.last_read_at FROM forum_reads fr WHERE fr.user_id = :uid AND fr.thread_id = ft.id), 0) < ft.updated_at
        LIMIT 1
      ");
      $stmt->execute([':club_id' => $clubId, ':cat_id' => $categoryId, ':uid' => $userId]);
      return (bool)$stmt->fetchColumn();
    }
    $stmt = $this->db->prepare("
      SELECT 1
      FROM forum_threads ft
      WHERE ft.club_id = 0
        AND (ft.category_id = :cat_id OR ft.category_id IN (SELECT id FROM forum_categories WHERE parent_id = :cat_id2))
        AND COALESCE((SELECT fr.last_read_at FROM forum_reads fr WHERE fr.user_id = :uid AND fr.thread_id = ft.id), 0) < ft.updated_at
      LIMIT 1
    ");
    $stmt->execute([':cat_id' => $categoryId, ':cat_id2' => $categoryId, ':uid' => $userId]);
    return (bool)$stmt->fetchColumn();
  }

  public function getThreads(int $categoryId, int $page = 1, int $perPage = 15, int $clubId = 0, string $filter = 'all', int $currentUserId = 0, ?string $search = null): array {
    $offset = max(0, ($page - 1) * $perPage);
    $conditions = [];
    if ($categoryId > 0) {
      $conditions[] = "ft.category_id = :cat_id";
    }
    if ($clubId > 0) {
      $conditions[] = "ft.club_id = :club_id";
    } else {
      $conditions[] = "ft.club_id = 0";
    }

    if ($filter === 'pinned') {
      $conditions[] = "ft.is_pinned = 1";
    } elseif ($filter === 'active') {
      $conditions[] = "(SELECT COUNT(*) FROM forum_posts WHERE thread_id = ft.id) > 1";
    } elseif ($filter === 'my' && $currentUserId > 0) {
      $conditions[] = "ft.author_id = :cur_user_id";
    } elseif ($filter === 'unread' && $currentUserId > 0) {
      $conditions[] = "COALESCE((SELECT fr.last_read_at FROM forum_reads fr WHERE fr.user_id = :read_uid AND fr.thread_id = ft.id), 0) < ft.updated_at";
    }

    if (!empty($search)) {
      $conditions[] = "(ft.title LIKE :search OR EXISTS (SELECT 1 FROM forum_posts fp WHERE fp.thread_id = ft.id AND fp.text LIKE :search))";
    }

    $where = !empty($conditions) ? ("WHERE " . implode(" AND ", $conditions)) : "";
    $orderBy = ($filter === 'popular')
      ? "ORDER BY ft.is_pinned DESC, posts_count DESC, ft.updated_at DESC"
      : "ORDER BY ft.is_pinned DESC, ft.updated_at DESC";

    $readSelect = $currentUserId > 0
      ? "COALESCE((SELECT fr.last_read_at FROM forum_reads fr WHERE fr.user_id = :read_uid_sel AND fr.thread_id = ft.id), 0) as last_read_at"
      : "0 as last_read_at";

    $stmt = $this->db->prepare("
      SELECT ft.*, u.name as author_name, u.pet as author_pet,
        (SELECT COUNT(*) FROM forum_posts WHERE thread_id = ft.id) as posts_count,
        (SELECT COUNT(*) FROM forum_polls WHERE thread_id = ft.id) as has_poll,
        {$readSelect}
      FROM forum_threads ft
      JOIN users u ON ft.author_id = u.id
      {$where}
      {$orderBy}
      LIMIT :limit OFFSET :offset
    ");
    if ($categoryId > 0) {
      $stmt->bindValue(':cat_id', $categoryId, PDO::PARAM_INT);
    }
    if ($clubId > 0) {
      $stmt->bindValue(':club_id', $clubId, PDO::PARAM_INT);
    }
    if ($filter === 'my' && $currentUserId > 0) {
      $stmt->bindValue(':cur_user_id', $currentUserId, PDO::PARAM_INT);
    }
    if ($filter === 'unread' && $currentUserId > 0) {
      $stmt->bindValue(':read_uid', $currentUserId, PDO::PARAM_INT);
    }
    if ($currentUserId > 0) {
      $stmt->bindValue(':read_uid_sel', $currentUserId, PDO::PARAM_INT);
    }
    if (!empty($search)) {
      $stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
    }
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as &$row) {
      $row['is_unread'] = $currentUserId > 0 && ((int)$row['last_read_at'] < (int)$row['updated_at']);
    }
    unset($row);
    return $rows;
  }

  public function getThreadsCount(int $categoryId, int $clubId = 0, string $filter = 'all', int $currentUserId = 0, ?string $search = null): int {
    $conditions = [];
    if ($categoryId > 0) {
      $conditions[] = "ft.category_id = :cat_id";
    }
    if ($clubId > 0) {
      $conditions[] = "ft.club_id = :club_id";
    } else {
      $conditions[] = "ft.club_id = 0";
    }

    if ($filter === 'pinned') {
      $conditions[] = "ft.is_pinned = 1";
    } elseif ($filter === 'active') {
      $conditions[] = "(SELECT COUNT(*) FROM forum_posts WHERE thread_id = ft.id) > 1";
    } elseif ($filter === 'my' && $currentUserId > 0) {
      $conditions[] = "ft.author_id = :cur_user_id";
    } elseif ($filter === 'unread' && $currentUserId > 0) {
      $conditions[] = "COALESCE((SELECT fr.last_read_at FROM forum_reads fr WHERE fr.user_id = :read_uid AND fr.thread_id = ft.id), 0) < ft.updated_at";
    }

    if (!empty($search)) {
      $conditions[] = "(ft.title LIKE :search OR EXISTS (SELECT 1 FROM forum_posts fp WHERE fp.thread_id = ft.id AND fp.text LIKE :search))";
    }

    $where = !empty($conditions) ? ("WHERE " . implode(" AND ", $conditions)) : "";
    $stmt = $this->db->prepare("SELECT COUNT(*) FROM forum_threads ft {$where}");
    if ($categoryId > 0) {
      $stmt->bindValue(':cat_id', $categoryId, PDO::PARAM_INT);
    }
    if ($clubId > 0) {
      $stmt->bindValue(':club_id', $clubId, PDO::PARAM_INT);
    }
    if ($filter === 'my' && $currentUserId > 0) {
      $stmt->bindValue(':cur_user_id', $currentUserId, PDO::PARAM_INT);
    }
    if ($filter === 'unread' && $currentUserId > 0) {
      $stmt->bindValue(':read_uid', $currentUserId, PDO::PARAM_INT);
    }
    if (!empty($search)) {
      $stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
    }
    $stmt->execute();
    return (int)$stmt->fetchColumn();
  }

  public function getThread(int $id): ?array {
    $stmt = $this->db->prepare("
      SELECT ft.*, u.name as author_name, u.pet as author_pet, fc.title as category_title, fc.parent_id as category_parent_id
      FROM forum_threads ft
      JOIN users u ON ft.author_id = u.id
      LEFT JOIN forum_categories fc ON ft.category_id = fc.id
      WHERE ft.id = :id
      LIMIT 1
    ");
    $stmt->execute([':id' => $id]);
    $res = $stmt->fetch(PDO::FETCH_ASSOC);
    return $res ?: null;
  }

  public function markThreadRead(int $userId, int $threadId): void {
    if ($userId <= 0 || $threadId <= 0) return;
    $stmt = $this->db->prepare("
      INSERT INTO forum_reads (user_id, thread_id, last_read_at)
      VALUES (:uid, :tid, :time)
      ON CONFLICT(user_id, thread_id) DO UPDATE SET last_read_at = :time
    ");
    $stmt->execute([':uid' => $userId, ':tid' => $threadId, ':time' => time()]);
  }

  public function markAllRead(int $userId, int $categoryId = 0, int $clubId = 0): void {
    if ($userId <= 0) return;
    $time = time();
    if ($clubId > 0) {
      $stmt = $this->db->prepare("SELECT id FROM forum_threads WHERE club_id = :cid");
      $stmt->execute([':cid' => $clubId]);
    } elseif ($categoryId > 0) {
      $stmt = $this->db->prepare("SELECT id FROM forum_threads WHERE category_id = :cat AND club_id = 0");
      $stmt->execute([':cat' => $categoryId]);
    } else {
      $stmt = $this->db->query("SELECT id FROM forum_threads WHERE club_id = 0");
    }
    $ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
    if (empty($ids)) return;
    $ins = $this->db->prepare("
      INSERT INTO forum_reads (user_id, thread_id, last_read_at)
      VALUES (:uid, :tid, :time)
      ON CONFLICT(user_id, thread_id) DO UPDATE SET last_read_at = :time
    ");
    foreach ($ids as $tid) {
      $ins->execute([':uid' => $userId, ':tid' => (int)$tid, ':time' => $time]);
    }
  }

  public function createThread(int $categoryId, int $authorId, string $title, string $text, int $clubId = 0, ?array $poll = null): array|string {
    $title = trim($title);
    $text = trim($text);

    if (mb_strlen($title) < 3 || mb_strlen($title) > 80) {
      return 'Название темы должно быть от 3 до 80 символов.';
    }
    if (mb_strlen($text) < 2 || mb_strlen($text) > 2500) {
      return 'Текст первого сообщения должен быть от 2 до 2500 символов.';
    }

    $pollQuestion = '';
    $pollOptions = [];
    if ($poll !== null) {
      $pollQuestion = trim((string)($poll['question'] ?? ''));
      $rawOpts = $poll['options'] ?? [];
      foreach ($rawOpts as $opt) {
        $opt = trim((string)$opt);
        if ($opt !== '') {
          $pollOptions[] = mb_substr($opt, 0, 80, 'UTF-8');
        }
      }
      $pollOptions = array_slice($pollOptions, 0, 6);
      if ($pollQuestion !== '' && count($pollOptions) < 2) {
        return 'Для опроса нужно указать вопрос и минимум 2 варианта ответа.';
      }
    }

    $time = time();
    $this->db->beginTransaction();
    try {
      $stmtThread = $this->db->prepare("
        INSERT INTO forum_threads (category_id, club_id, title, author_id, views, is_pinned, is_closed, created_at, updated_at)
        VALUES (:cat, :club, :title, :author, 0, 0, 0, :time, :time)
      ");
      $stmtThread->execute([
        ':cat'    => $categoryId,
        ':club'   => $clubId,
        ':title'  => $title,
        ':author' => $authorId,
        ':time'   => $time,
      ]);
      $threadId = (int)$this->db->lastInsertId();

      $stmtPost = $this->db->prepare("
        INSERT INTO forum_posts (thread_id, author_id, text, created_at)
        VALUES (:thread_id, :author, :text, :time)
      ");
      $stmtPost->execute([
        ':thread_id' => $threadId,
        ':author'    => $authorId,
        ':text'      => $text,
        ':time'      => $time,
      ]);

      if ($pollQuestion !== '' && count($pollOptions) >= 2) {
        $stmtPoll = $this->db->prepare("
          INSERT INTO forum_polls (thread_id, question, options, created_at)
          VALUES (:tid, :q, :opts, :time)
        ");
        $stmtPoll->execute([
          ':tid'  => $threadId,
          ':q'    => mb_substr($pollQuestion, 0, 120, 'UTF-8'),
          ':opts' => json_encode($pollOptions, JSON_UNESCAPED_UNICODE),
          ':time' => $time,
        ]);
      }

      $this->db->commit();
      $this->markThreadRead($authorId, $threadId);
      return ['success' => true, 'thread_id' => $threadId];
    } catch (\Throwable $e) {
      $this->db->rollBack();
      error_log('Forum::createThread failed: ' . $e->getMessage());
      return 'Ошибка при создании темы.';
    }
  }

  public function getPoll(int $threadId, int $currentUserId = 0): ?array {
    $stmt = $this->db->prepare("SELECT * FROM forum_polls WHERE thread_id = :tid LIMIT 1");
    $stmt->execute([':tid' => $threadId]);
    $poll = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$poll) return null;

    $options = json_decode($poll['options'], true) ?: [];
    $counts = array_fill(0, count($options), 0);
    $stmtVotes = $this->db->prepare("SELECT option_index, COUNT(*) as cnt FROM forum_poll_votes WHERE poll_id = :pid GROUP BY option_index");
    $stmtVotes->execute([':pid' => $poll['id']]);
    $totalVotes = 0;
    foreach ($stmtVotes->fetchAll(PDO::FETCH_ASSOC) as $v) {
      $idx = (int)$v['option_index'];
      if (isset($counts[$idx])) {
        $counts[$idx] = (int)$v['cnt'];
        $totalVotes += (int)$v['cnt'];
      }
    }

    $userVote = null;
    if ($currentUserId > 0) {
      $stmtUser = $this->db->prepare("SELECT option_index FROM forum_poll_votes WHERE poll_id = :pid AND user_id = :uid LIMIT 1");
      $stmtUser->execute([':pid' => $poll['id'], ':uid' => $currentUserId]);
      $res = $stmtUser->fetchColumn();
      if ($res !== false) {
        $userVote = (int)$res;
      }
    }

    return [
      'id'          => (int)$poll['id'],
      'question'    => $poll['question'],
      'options'     => $options,
      'counts'      => $counts,
      'total_votes' => $totalVotes,
      'user_vote'   => $userVote,
    ];
  }

  private function canUserAccessThread(array $thread, int $userId): bool {
    $clubId = (int)($thread['club_id'] ?? 0);
    if ($clubId <= 0) {
      return true;
    }
    $section = max(1, min(3, (int)($thread['category_id'] ?: self::CLUB_SEC_PUBLIC)));
    return $this->canAccessClubSection($clubId, $section, $userId);
  }

  public function votePoll(int $pollId, int $userId, int $optionIndex, int $expectedThreadId = 0): array|string {
    $stmt = $this->db->prepare("SELECT * FROM forum_polls WHERE id = :pid LIMIT 1");
    $stmt->execute([':pid' => $pollId]);
    $poll = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$poll) return 'Опрос не найден.';

    if ($expectedThreadId > 0 && (int)$poll['thread_id'] !== $expectedThreadId) {
      return 'Опрос не относится к этой теме.';
    }

    $thread = $this->getThread((int)$poll['thread_id']);
    if (!$thread) return 'Тема не найдена.';
    if (!$this->canUserAccessThread($thread, $userId)) {
      return 'Нет доступа к этому разделу форума.';
    }

    $options = json_decode($poll['options'], true) ?: [];
    if (!isset($options[$optionIndex])) return 'Неверный вариант ответа.';

    $stmtVote = $this->db->prepare("
      INSERT INTO forum_poll_votes (poll_id, user_id, option_index, created_at)
      VALUES (:pid, :uid, :opt, :time)
      ON CONFLICT(poll_id, user_id) DO UPDATE SET option_index = :opt, created_at = :time
    ");
    $stmtVote->execute([':pid' => $pollId, ':uid' => $userId, ':opt' => $optionIndex, ':time' => time()]);
    return ['success' => true];
  }

  public function getPosts(int $threadId, int $page = 1, int $perPage = 10, int $currentUserId = 0): array {
    $offset = max(0, ($page - 1) * $perPage);
    $stmt = $this->db->prepare("
      SELECT fp.*, u.name as author_name, u.pet as author_pet, u.online_time as author_online_time, u.settings as author_settings, u.level as author_level,
        (SELECT COUNT(*) FROM forum_post_reactions WHERE post_id = fp.id) as likes_count,
        (SELECT COUNT(*) FROM forum_post_reactions WHERE post_id = fp.id AND user_id = :cur_uid) as user_liked
      FROM forum_posts fp
      JOIN users u ON fp.author_id = u.id
      WHERE fp.thread_id = :thread_id
      ORDER BY fp.created_at ASC, fp.id ASC
      LIMIT :limit OFFSET :offset
    ");
    $stmt->bindValue(':cur_uid', $currentUserId, PDO::PARAM_INT);
    $stmt->bindValue(':thread_id', $threadId, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function getPost(int $postId): ?array {
    $stmt = $this->db->prepare("
      SELECT fp.*, u.name as author_name
      FROM forum_posts fp
      JOIN users u ON fp.author_id = u.id
      WHERE fp.id = :id LIMIT 1
    ");
    $stmt->execute([':id' => $postId]);
    $res = $stmt->fetch(PDO::FETCH_ASSOC);
    return $res ?: null;
  }

  public function getPostsCount(int $threadId): int {
    $stmt = $this->db->prepare("SELECT COUNT(*) FROM forum_posts WHERE thread_id = :thread_id");
    $stmt->execute([':thread_id' => $threadId]);
    return (int)$stmt->fetchColumn();
  }

  public function addPost(int $threadId, int $authorId, string $text, ?int $replyToUserId = null): array|string {
    $text = trim($text);
    if (mb_strlen($text) < 2 || mb_strlen($text) > 2500) {
      return 'Длина сообщения должна быть от 2 до 2500 символов.';
    }

    $thread = $this->getThread($threadId);
    if (!$thread) return 'Тема не найдена.';
    if (!$this->canUserAccessThread($thread, $authorId)) return 'Нет доступа к этому разделу форума.';
    if (!empty($thread['is_closed'])) return 'Эта тема закрыта для ответов.';

    $time = time();
    $this->db->beginTransaction();
    try {
      $stmt = $this->db->prepare("
        INSERT INTO forum_posts (thread_id, author_id, text, reply_to_user_id, created_at)
        VALUES (:thread_id, :author, :text, :reply_to, :time)
      ");
      $stmt->execute([
        ':thread_id' => $threadId,
        ':author'    => $authorId,
        ':text'      => $text,
        ':reply_to'  => $replyToUserId,
        ':time'      => $time,
      ]);

      $stmtThread = $this->db->prepare("UPDATE forum_threads SET updated_at = :time WHERE id = :id");
      $stmtThread->execute([':time' => $time, ':id' => $threadId]);

      $this->db->commit();
      $this->markThreadRead($authorId, $threadId);
      return ['success' => true];
    } catch (\Throwable $e) {
      $this->db->rollBack();
      error_log('Forum::addPost failed: ' . $e->getMessage());
      return 'Ошибка при отправке сообщения.';
    }
  }

  public function toggleReaction(int $postId, int $userId, int $expectedThreadId = 0): bool {
    if ($postId <= 0 || $userId <= 0) return false;
    $post = $this->getPost($postId);
    if (!$post) return false;
    if ($expectedThreadId > 0 && (int)$post['thread_id'] !== $expectedThreadId) {
      return false;
    }
    $thread = $this->getThread((int)$post['thread_id']);
    if (!$thread || !$this->canUserAccessThread($thread, $userId)) {
      return false;
    }
    $stmt = $this->db->prepare("SELECT 1 FROM forum_post_reactions WHERE post_id = :pid AND user_id = :uid LIMIT 1");
    $stmt->execute([':pid' => $postId, ':uid' => $userId]);
    if ($stmt->fetchColumn()) {
      $this->db->prepare("DELETE FROM forum_post_reactions WHERE post_id = :pid AND user_id = :uid")
        ->execute([':pid' => $postId, ':uid' => $userId]);
      return false;
    }
    $this->db->prepare("INSERT INTO forum_post_reactions (post_id, user_id, reaction, created_at) VALUES (:pid, :uid, 'like', :time)")
      ->execute([':pid' => $postId, ':uid' => $userId, ':time' => time()]);
    return true;
  }

  private function canActorModerateThreadById(int $actorId, array $thread): bool {
    if ($actorId <= 0) return false;
    $stmt = $this->db->prepare("SELECT id, role FROM users WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $actorId]);
    $actor = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$actor) return false;
    return $this->canModerateThread($actor, $thread);
  }

  public function editPost(int $postId, int $actorId, string $newText, bool $canModerate = false, int $expectedThreadId = 0): array|string {
    $newText = trim($newText);
    if (mb_strlen($newText) < 2 || mb_strlen($newText) > 2500) {
      return 'Длина сообщения должна быть от 2 до 2500 символов.';
    }
    $post = $this->getPost($postId);
    if (!$post) return 'Сообщение не найдено.';
    if ($expectedThreadId > 0 && (int)$post['thread_id'] !== $expectedThreadId) {
      return 'Сообщение не относится к этой теме.';
    }
    $thread = $this->getThread((int)$post['thread_id']);
    if (!$thread) return 'Тема не найдена.';
    if (!$this->canUserAccessThread($thread, $actorId)) {
      return 'Нет доступа к этому разделу форума.';
    }
    $isAuthor = ((int)$post['author_id'] === $actorId);
    $hasModRights = $isAuthor ? true : $this->canActorModerateThreadById($actorId, $thread);
    if (!$isAuthor && !$hasModRights) {
      return 'Нет прав на редактирование этого сообщения.';
    }
    $this->db->prepare("UPDATE forum_posts SET text = :text WHERE id = :id")
      ->execute([':text' => $newText, ':id' => $postId]);
    return ['success' => true];
  }

  public function deletePost(int $postId, int $actorId, bool $canModerate = false, int $expectedThreadId = 0): array|string {
    $post = $this->getPost($postId);
    if (!$post) return 'Сообщение не найдено.';
    if ($expectedThreadId > 0 && (int)$post['thread_id'] !== $expectedThreadId) {
      return 'Сообщение не относится к этой теме.';
    }
    $thread = $this->getThread((int)$post['thread_id']);
    if (!$thread) return 'Тема не найдена.';
    if (!$this->canUserAccessThread($thread, $actorId)) {
      return 'Нет доступа к этому разделу форума.';
    }
    $isAuthor = ((int)$post['author_id'] === $actorId);
    $hasModRights = $isAuthor ? true : $this->canActorModerateThreadById($actorId, $thread);
    if (!$isAuthor && !$hasModRights) {
      return 'Нет прав на удаление этого сообщения.';
    }
    // Don't delete the very first post of a thread via deletePost
    $stmtFirst = $this->db->prepare("SELECT MIN(id) FROM forum_posts WHERE thread_id = :tid");
    $stmtFirst->execute([':tid' => $post['thread_id']]);
    if ((int)$stmtFirst->fetchColumn() === (int)$postId) {
      return 'Первое сообщение темы удалить нельзя — удалите всю тему целиком.';
    }
    $this->db->prepare("DELETE FROM forum_post_reactions WHERE post_id = :id")->execute([':id' => $postId]);
    $this->db->prepare("DELETE FROM forum_posts WHERE id = :id")->execute([':id' => $postId]);
    return ['success' => true];
  }

  public function canModerateThread(array $user, array $thread): bool {
    if ((int)($user['role'] ?? 0) > 0) return true;
    $clubId = (int)($thread['club_id'] ?? 0);
    if ($clubId > 0) {
      $clubModel = new Club();
      return $clubModel->getMemberRole($clubId, (int)$user['id']) >= Club::ROLE_CURATOR;
    }
    return false;
  }

  public function togglePin(int $threadId): bool {
    $thread = $this->getThread($threadId);
    if (!$thread) return false;
    $newVal = empty($thread['is_pinned']) ? 1 : 0;
    $this->db->prepare("UPDATE forum_threads SET is_pinned = :val WHERE id = :id")
      ->execute([':val' => $newVal, ':id' => $threadId]);
    return $newVal === 1;
  }

  public function toggleClose(int $threadId): bool {
    $thread = $this->getThread($threadId);
    if (!$thread) return false;
    $newVal = empty($thread['is_closed']) ? 1 : 0;
    $this->db->prepare("UPDATE forum_threads SET is_closed = :val WHERE id = :id")
      ->execute([':val' => $newVal, ':id' => $threadId]);
    return $newVal === 1;
  }

  public function deleteThread(int $threadId, int $actorId = 0): bool {
    $thread = $this->getThread($threadId);
    if (!$thread) return false;
    $this->db->beginTransaction();
    try {
      $this->db->prepare("DELETE FROM forum_post_reactions WHERE post_id IN (SELECT id FROM forum_posts WHERE thread_id = :tid)")->execute([':tid' => $threadId]);
      $this->db->prepare("DELETE FROM forum_poll_votes WHERE poll_id IN (SELECT id FROM forum_polls WHERE thread_id = :tid)")->execute([':tid' => $threadId]);
      $this->db->prepare("DELETE FROM forum_polls WHERE thread_id = :tid")->execute([':tid' => $threadId]);
      $this->db->prepare("DELETE FROM forum_reads WHERE thread_id = :tid")->execute([':tid' => $threadId]);
      $this->db->prepare("DELETE FROM forum_posts WHERE thread_id = :tid")->execute([':tid' => $threadId]);
      $this->db->prepare("DELETE FROM forum_threads WHERE id = :tid")->execute([':tid' => $threadId]);

      $clubId = (int)($thread['club_id'] ?? 0);
      if ($clubId > 0) {
        $actorName = 'Руководство';
        if ($actorId > 0) {
          $stmtActor = $this->db->prepare("SELECT name FROM users WHERE id = :id LIMIT 1");
          $stmtActor->execute([':id' => $actorId]);
          $foundName = $stmtActor->fetchColumn();
          if ($foundName) $actorName = (string)$foundName;
        }
        $clubModel = new Club();
        $clubModel->addHistory($clubId, "{$actorName} удалил(а) тему «{$thread['title']}»", 2, $actorId, 0, 'delete_thread');
      }

      $this->db->commit();
      return true;
    } catch (\Throwable $e) {
      $this->db->rollBack();
      error_log('Forum::deleteThread failed: ' . $e->getMessage());
      return false;
    }
  }
}
