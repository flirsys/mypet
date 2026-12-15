<?php
namespace core;

use PDO;

class DB {
  private static ?PDO $instance = null;

  public static function get(): PDO {
    if (self::$instance === null) {
      $dbFile = __DIR__ . '/db/app.db';
      $isNew = !file_exists($dbFile) || filesize($dbFile) === 0;
      self::$instance = new PDO('sqlite:' . $dbFile, null, null, [
        PDO::ATTR_PERSISTENT => true,
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
      ]);
      self::$instance->exec('PRAGMA journal_mode = WAL;');
      self::$instance->exec('PRAGMA synchronous = NORMAL;');
      self::$instance->exec('PRAGMA cache_size = -20000;');
      self::$instance->exec('PRAGMA busy_timeout = 5000;');
      self::$instance->exec('PRAGMA foreign_keys = ON;');

      self::initAllTables(self::$instance);
      if ($isNew) {
        self::migrateOldDatabases(self::$instance, __DIR__ . '/db/');
      }
    }
    return self::$instance;
  }

  public static function initAllTables(PDO $pdo): void {
    $pdo->exec("
      CREATE TABLE IF NOT EXISTS users (
        `id`           INTEGER PRIMARY KEY AUTOINCREMENT,
        `token`        TEXT NOT NULL,
        `name`         TEXT NOT NULL,
        `password`     TEXT NOT NULL,
        `email`        TEXT DEFAULT NULL,
        `role`         INTEGER DEFAULT 0,
        `coin`         INTEGER DEFAULT 0,
        `heart`        INTEGER DEFAULT 0,
        `pet`          INTEGER DEFAULT NULL,
        `level`        INTEGER DEFAULT 1,
        `exp`          INTEGER DEFAULT 0,
        `travel_time`  INTEGER DEFAULT 0,
        `club_time`    INTEGER DEFAULT 0,
        `reg_time`     INTEGER DEFAULT 0,
        `online_time`  INTEGER DEFAULT 0,
        `premium_time` INTEGER DEFAULT 0,
        `ban_time`     INTEGER DEFAULT 0,
        `acts_time`    TEXT DEFAULT NULL,
        `acts`         TEXT DEFAULT NULL,
        `train`        TEXT DEFAULT NULL,
        `pets`         TEXT DEFAULT NULL,
        `bio`          TEXT DEFAULT NULL,
        `shop`         TEXT DEFAULT NULL,
        `boosters`     TEXT DEFAULT NULL,
        `settings`     TEXT DEFAULT NULL
      );
      CREATE INDEX IF NOT EXISTS idx_users_online_time ON users(`online_time`);
      CREATE INDEX IF NOT EXISTS idx_users_token ON users(`token`);
      CREATE INDEX IF NOT EXISTS idx_users_name ON users(`name`);

      CREATE TABLE IF NOT EXISTS chat (
        `id`    INTEGER PRIMARY KEY AUTOINCREMENT,
        `from`  INTEGER NOT NULL,
        `for`   INTEGER DEFAULT NULL,
        `text`  TEXT NOT NULL,
        `time`  INTEGER NOT NULL
      );
      CREATE INDEX IF NOT EXISTS idx_chat_time ON chat(`time` DESC);

      CREATE TABLE IF NOT EXISTS messages (
        `id`   INTEGER PRIMARY KEY AUTOINCREMENT,
        `from` INTEGER NOT NULL,
        `for`  INTEGER NOT NULL,
        `gift` INTEGER DEFAULT NULL,
        `text` TEXT NOT NULL,
        `del`  INTEGER DEFAULT NULL,
        `read` INTEGER DEFAULT 0,
        `time` INTEGER NOT NULL
      );
      CREATE INDEX IF NOT EXISTS idx_messages_from_for ON messages (`from`, `for`);
      CREATE INDEX IF NOT EXISTS idx_messages_for_read ON messages (`for`, `read`);

      CREATE TABLE IF NOT EXISTS chest (
        `id`    INTEGER PRIMARY KEY AUTOINCREMENT,
        `owner` INTEGER NOT NULL,
        `type`  TEXT NOT NULL,
        `item`  TEXT NOT NULL,
        `time`  INTEGER DEFAULT 0
      );
      CREATE INDEX IF NOT EXISTS idx_chest_owner ON chest(`owner`);

      CREATE TABLE IF NOT EXISTS gifts (
        `id`     INTEGER PRIMARY KEY AUTOINCREMENT,
        `from`   INTEGER NOT NULL,
        `for`    INTEGER NOT NULL,
        `giftid` INTEGER NOT NULL,
        `rare`   REAL NOT NULL,
        `text`   TEXT DEFAULT NULL,
        `time`   INTEGER NOT NULL
      );
      CREATE INDEX IF NOT EXISTS idx_gifts_from_for ON gifts (`from`, `for`);
      CREATE INDEX IF NOT EXISTS idx_gifts_for ON gifts (`for`);

      CREATE TABLE IF NOT EXISTS show (
        `id`     INTEGER NOT NULL UNIQUE,
        `type`   INTEGER DEFAULT 0,
        `final`  INTEGER DEFAULT 1,
        `go`     INTEGER DEFAULT 0,
        `rating` INTEGER DEFAULT 0,
        `coin`   INTEGER DEFAULT 0
      );
      CREATE INDEX IF NOT EXISTS idx_show_type_final_rating ON show(`type`, `final`, `rating` DESC);

      CREATE TABLE IF NOT EXISTS spam_logs (
        `id`         INTEGER PRIMARY KEY AUTOINCREMENT,
        `user_id`    TEXT NOT NULL,
        `message`    TEXT NOT NULL,
        `created_at` INTEGER NOT NULL
      );
      CREATE INDEX IF NOT EXISTS idx_spam_logs_user_created ON spam_logs(user_id, created_at);

      -- CLUBS TABLES
      CREATE TABLE IF NOT EXISTS clubs (
        `id`              INTEGER PRIMARY KEY AUTOINCREMENT,
        `name`            TEXT NOT NULL UNIQUE,
        `about`           TEXT DEFAULT '',
        `avatar`          INTEGER DEFAULT 1,
        `gerb`            INTEGER DEFAULT 0,
        `hint`            TEXT DEFAULT '',
        `hint_author`     INTEGER DEFAULT 0,
        `hint_time`       INTEGER DEFAULT 0,
        `last_reset_time` INTEGER DEFAULT 0,
        `last_reset_user` INTEGER DEFAULT 0,
        `level`           INTEGER DEFAULT 1,
        `exp`             INTEGER DEFAULT 0,
        `coin`            INTEGER DEFAULT 0,
        `heart`           INTEGER DEFAULT 0,
        `creator_id`      INTEGER NOT NULL,
        `builds`          TEXT DEFAULT '{\"b1\":0,\"b2\":0,\"b3\":0,\"b4\":0,\"b5\":0,\"b6\":0}',
        `created_at`      INTEGER NOT NULL
      );
      CREATE INDEX IF NOT EXISTS idx_clubs_level ON clubs(`level` DESC, `exp` DESC);

      CREATE TABLE IF NOT EXISTS club_members (
        `id`                   INTEGER PRIMARY KEY AUTOINCREMENT,
        `club_id`              INTEGER NOT NULL,
        `user_id`              INTEGER NOT NULL UNIQUE,
        `role`                 INTEGER DEFAULT 0,
        `exp_contributed`      INTEGER DEFAULT 0,
        `coin_contributed`     INTEGER DEFAULT 0,
        `heart_contributed`    INTEGER DEFAULT 0,
        `cur_exp_contributed`  INTEGER DEFAULT 0,
        `cur_coin_contributed` INTEGER DEFAULT 0,
        `cur_heart_contributed` INTEGER DEFAULT 0,
        `joined_at`            INTEGER NOT NULL
      );
      CREATE INDEX IF NOT EXISTS idx_club_members_club_id ON club_members(`club_id`, `role` DESC);

      CREATE TABLE IF NOT EXISTS club_requests (
        `id`         INTEGER PRIMARY KEY AUTOINCREMENT,
        `club_id`    INTEGER NOT NULL,
        `user_id`    INTEGER NOT NULL,
        `created_at` INTEGER NOT NULL
      );
      CREATE UNIQUE INDEX IF NOT EXISTS idx_club_requests_uniq ON club_requests(`club_id`, `user_id`);

      CREATE TABLE IF NOT EXISTS club_budget_history (
        `id`         INTEGER PRIMARY KEY AUTOINCREMENT,
        `club_id`    INTEGER NOT NULL,
        `user_id`    INTEGER NOT NULL,
        `type`       TEXT NOT NULL,
        `amount`     INTEGER NOT NULL,
        `created_at` INTEGER NOT NULL
      );
      CREATE INDEX IF NOT EXISTS idx_club_budget_hist_club ON club_budget_history(`club_id`, `created_at` DESC);

      CREATE TABLE IF NOT EXISTS club_history (
        `id`         INTEGER PRIMARY KEY AUTOINCREMENT,
        `club_id`    INTEGER NOT NULL,
        `type`       INTEGER DEFAULT 1,
        `actor_id`   INTEGER DEFAULT 0,
        `target_id`  INTEGER DEFAULT 0,
        `action`     TEXT DEFAULT '',
        `text`       TEXT NOT NULL,
        `created_at` INTEGER NOT NULL
      );
      CREATE INDEX IF NOT EXISTS idx_club_history_club ON club_history(`club_id`, `type`, `created_at` DESC);

      -- FORUM TABLES
      CREATE TABLE IF NOT EXISTS forum_categories (
        `id`          INTEGER PRIMARY KEY AUTOINCREMENT,
        `parent_id`   INTEGER DEFAULT 0,
        `title`       TEXT NOT NULL,
        `description` TEXT DEFAULT '',
        `icon`        TEXT DEFAULT 'chat',
        `sort_order`  INTEGER DEFAULT 0
      );
      CREATE INDEX IF NOT EXISTS idx_forum_cat_parent ON forum_categories(`parent_id`, `sort_order` ASC);

      CREATE TABLE IF NOT EXISTS forum_threads (
        `id`          INTEGER PRIMARY KEY AUTOINCREMENT,
        `category_id` INTEGER NOT NULL,
        `club_id`     INTEGER DEFAULT 0,
        `title`       TEXT NOT NULL,
        `author_id`   INTEGER NOT NULL,
        `views`       INTEGER DEFAULT 0,
        `is_pinned`   INTEGER DEFAULT 0,
        `is_closed`   INTEGER DEFAULT 0,
        `created_at`  INTEGER NOT NULL,
        `updated_at`  INTEGER NOT NULL
      );
      CREATE INDEX IF NOT EXISTS idx_forum_threads_cat ON forum_threads(`category_id`, `is_pinned` DESC, `updated_at` DESC);
      CREATE INDEX IF NOT EXISTS idx_forum_threads_club ON forum_threads(`club_id`, `updated_at` DESC);

      CREATE TABLE IF NOT EXISTS forum_posts (
        `id`               INTEGER PRIMARY KEY AUTOINCREMENT,
        `thread_id`        INTEGER NOT NULL,
        `author_id`        INTEGER NOT NULL,
        `text`             TEXT NOT NULL,
        `reply_to_user_id` INTEGER DEFAULT NULL,
        `created_at`       INTEGER NOT NULL
      );
      CREATE INDEX IF NOT EXISTS idx_forum_posts_thread ON forum_posts(`thread_id`, `created_at` ASC);

      -- TASKS / ACHIEVEMENTS TABLES
      CREATE TABLE IF NOT EXISTS tasks (
        `id`              INTEGER PRIMARY KEY AUTOINCREMENT,
        `type`            TEXT NOT NULL,
        `title`           TEXT NOT NULL,
        `description`     TEXT DEFAULT '',
        `icon`            TEXT DEFAULT 'medal5',
        `bonus_text`      TEXT DEFAULT '',
        `requirements`    TEXT NOT NULL,
        `reward_medal_id` INTEGER DEFAULT 0,
        `reward_coin`     INTEGER DEFAULT 0,
        `reward_heart`    INTEGER DEFAULT 0,
        `reward_exp`      INTEGER DEFAULT 0
      );
      CREATE INDEX IF NOT EXISTS idx_tasks_type ON tasks(`type`);

      CREATE TABLE IF NOT EXISTS user_tasks (
        `id`           INTEGER PRIMARY KEY AUTOINCREMENT,
        `user_id`      INTEGER NOT NULL,
        `task_id`      INTEGER NOT NULL,
        `progress`     TEXT DEFAULT '{}',
        `is_completed` INTEGER DEFAULT 0,
        `completed_at` INTEGER DEFAULT 0
      );
      CREATE UNIQUE INDEX IF NOT EXISTS idx_user_tasks_uniq ON user_tasks(`user_id`, `task_id`);

      -- COLLECTIONS & ARTIFACTS
      CREATE TABLE IF NOT EXISTS user_collections (
        `user_id`       INTEGER NOT NULL,
        `collection_id` INTEGER NOT NULL,
        `part_id`       INTEGER NOT NULL,
        `count`         INTEGER DEFAULT 0,
        PRIMARY KEY (user_id, collection_id, part_id)
      );
      CREATE INDEX IF NOT EXISTS idx_user_coll_user ON user_collections(user_id);

      CREATE TABLE IF NOT EXISTS user_artifacts (
        `user_id`       INTEGER NOT NULL,
        `collection_id` INTEGER NOT NULL,
        `level`         INTEGER DEFAULT 0,
        PRIMARY KEY (user_id, collection_id)
      );
      CREATE INDEX IF NOT EXISTS idx_user_art_user ON user_artifacts(user_id);

      CREATE TABLE IF NOT EXISTS collection_exchanges (
        `id`         INTEGER PRIMARY KEY AUTOINCREMENT,
        `club_id`    INTEGER NOT NULL,
        `user_id`    INTEGER NOT NULL,
        `want_coll`  INTEGER NOT NULL,
        `want_part`  INTEGER NOT NULL,
        `give_coll`  INTEGER NOT NULL,
        `give_part`  INTEGER NOT NULL,
        `status`     INTEGER DEFAULT 0,
        `created_at` INTEGER NOT NULL
      );
      CREATE INDEX IF NOT EXISTS idx_coll_exch_club ON collection_exchanges(club_id, status);

      CREATE TABLE IF NOT EXISTS club_invites (
        `id`         INTEGER PRIMARY KEY AUTOINCREMENT,
        `club_id`    INTEGER NOT NULL,
        `user_id`    INTEGER NOT NULL,
        `inviter_id` INTEGER NOT NULL,
        `created_at` INTEGER NOT NULL,
        UNIQUE(club_id, user_id)
      );

      -- CHARM (SNOWBALLS PVP)
      CREATE TABLE IF NOT EXISTS user_charm (
        `user_id`        INTEGER PRIMARY KEY,
        `rating`         INTEGER DEFAULT 1000,
        `games_today`    INTEGER DEFAULT 0,
        `games_total`    INTEGER DEFAULT 0,
        `reward_claimed` INTEGER DEFAULT 0,
        `last_day`       INTEGER DEFAULT 0,
        `in_queue`       INTEGER DEFAULT 0,
        `queue_time`     INTEGER DEFAULT 0,
        `battle_data`    TEXT DEFAULT ''
      );

      -- MARATHONS / ACTIONS / EVENTS SYSTEM
      CREATE TABLE IF NOT EXISTS events (
        `id`                INTEGER PRIMARY KEY AUTOINCREMENT,
        `slug`              TEXT NOT NULL,
        `title`             TEXT NOT NULL,
        `description`       TEXT NOT NULL,
        `target_type`       TEXT NOT NULL,
        `start_time`        INTEGER NOT NULL,
        `end_time`          INTEGER NOT NULL,
        `is_active`         INTEGER DEFAULT 1,
        `rewards_processed` INTEGER DEFAULT 0
      );
      CREATE INDEX IF NOT EXISTS idx_events_active ON events(`is_active`, `end_time`);

      CREATE TABLE IF NOT EXISTS event_scores (
        `id`                  INTEGER PRIMARY KEY AUTOINCREMENT,
        `event_id`            INTEGER NOT NULL,
        `user_id`             INTEGER NOT NULL,
        `score`               INTEGER DEFAULT 0,
        `claimed_tiers`       TEXT DEFAULT '[]',
        `rank_reward_claimed` INTEGER DEFAULT 0,
        `updated_at`          INTEGER DEFAULT 0,
        UNIQUE(event_id, user_id)
      );
      CREATE INDEX IF NOT EXISTS idx_event_scores_rank ON event_scores(`event_id`, `score` DESC);

      -- USER IGNORES / PERSONAL BLACKLIST (NO MOB-RULE BANS)
      CREATE TABLE IF NOT EXISTS user_ignores (
        `user_id`    INTEGER NOT NULL,
        `target_id`  INTEGER NOT NULL,
        `created_at` INTEGER NOT NULL,
        PRIMARY KEY (user_id, target_id)
      );
      CREATE INDEX IF NOT EXISTS idx_user_ignores_target ON user_ignores(`target_id`);

      -- CLUB CHAT (ISOLATED PER CLUB)
      CREATE TABLE IF NOT EXISTS club_chat (
        `id`      INTEGER PRIMARY KEY AUTOINCREMENT,
        `club_id` INTEGER NOT NULL,
        `from`    INTEGER NOT NULL,
        `for`     INTEGER DEFAULT NULL,
        `text`    TEXT NOT NULL,
        `time`    INTEGER NOT NULL
      );
      CREATE INDEX IF NOT EXISTS idx_club_chat_club_time ON club_chat(`club_id`, `time` DESC);

      -- USER FRIENDS
      CREATE TABLE IF NOT EXISTS user_friends (
        `user_id`    INTEGER NOT NULL,
        `friend_id`  INTEGER NOT NULL,
        `created_at` INTEGER NOT NULL,
        PRIMARY KEY (user_id, friend_id)
      );
      CREATE INDEX IF NOT EXISTS idx_user_friends_user ON user_friends(`user_id`, `created_at` DESC);

      -- FORUM READ TRACKING
      CREATE TABLE IF NOT EXISTS forum_reads (
        `user_id`      INTEGER NOT NULL,
        `thread_id`    INTEGER NOT NULL,
        `last_read_at` INTEGER NOT NULL,
        PRIMARY KEY (user_id, thread_id)
      );
      CREATE INDEX IF NOT EXISTS idx_forum_reads_user ON forum_reads(`user_id`);

      -- FORUM POLLS
      CREATE TABLE IF NOT EXISTS forum_polls (
        `id`         INTEGER PRIMARY KEY AUTOINCREMENT,
        `thread_id`  INTEGER NOT NULL UNIQUE,
        `question`   TEXT NOT NULL,
        `options`    TEXT NOT NULL,
        `created_at` INTEGER NOT NULL
      );

      CREATE TABLE IF NOT EXISTS forum_poll_votes (
        `poll_id`      INTEGER NOT NULL,
        `user_id`      INTEGER NOT NULL,
        `option_index` INTEGER NOT NULL,
        `created_at`   INTEGER NOT NULL,
        PRIMARY KEY (poll_id, user_id)
      );
      CREATE INDEX IF NOT EXISTS idx_forum_poll_votes_poll ON forum_poll_votes(`poll_id`);

      -- FORUM POST REACTIONS
      CREATE TABLE IF NOT EXISTS forum_post_reactions (
        `post_id`    INTEGER NOT NULL,
        `user_id`    INTEGER NOT NULL,
        `reaction`   TEXT NOT NULL DEFAULT 'like',
        `created_at` INTEGER NOT NULL,
        PRIMARY KEY (post_id, user_id)
      );
      CREATE INDEX IF NOT EXISTS idx_forum_reactions_post ON forum_post_reactions(`post_id`);

      -- RACES (PVP HORSE RACING)
      CREATE TABLE IF NOT EXISTS user_races (
        `user_id`        INTEGER PRIMARY KEY,
        `rating`         INTEGER DEFAULT 1000,
        `wins_today`     INTEGER DEFAULT 0,
        `games_today`    INTEGER DEFAULT 0,
        `games_total`    INTEGER DEFAULT 0,
        `reward_claimed` INTEGER DEFAULT 0,
        `last_day`       INTEGER DEFAULT 0
      );
      CREATE INDEX IF NOT EXISTS idx_user_races_rating ON user_races(`rating` DESC);
    ");

    self::seedDefaults($pdo);
  }

  public static function seedDefaults(PDO $pdo): void {
    // Seed Forum Categories if empty
    $catCount = (int)$pdo->query("SELECT COUNT(*) FROM forum_categories")->fetchColumn();
    if ($catCount === 0) {
      $stmt = $pdo->prepare("INSERT INTO forum_categories (`id`, `parent_id`, `title`, `description`, `icon`, `sort_order`) VALUES (?, ?, ?, ?, ?, ?)");
      $categories = [
        [1, 0, 'Новости', 'Новости и события в мире MyPet', 'chat', 1],
        [2, 0, 'Помощь по игре', 'Вопросы по игре и руководства', 'chat', 2],
        [3, 0, 'Общение', 'Разговоры обо всем на свете', 'chat', 3],
        [7, 0, 'Клубы', 'Поиск и обсуждение клубов', 'chat', 4],

        // Subcategories for Общение (parent_id = 3)
        [4164, 3, 'Знакомства и отношения', 'Ищи друзей и половинку', 'chat', 1],
        [16742, 3, 'Книги', 'Любимая литература и авторы', 'chat', 2],
        [53730, 3, 'Мир Фантазий', 'Творчество, мечты и рассказы', 'chat', 3],
        [2686362, 3, 'Игры и конкурсы', 'Форумные игры игроков', 'talk', 4],
      ];
      foreach ($categories as $cat) {
        $stmt->execute($cat);
      }
    }

    // Seed default tasks/medals if empty
    $taskCount = (int)$pdo->query("SELECT COUNT(*) FROM tasks")->fetchColumn();
    if ($taskCount === 0) {
      $stmtTask = $pdo->prepare("INSERT INTO tasks (`id`, `type`, `title`, `description`, `icon`, `bonus_text`, `requirements`, `reward_medal_id`, `reward_coin`, `reward_heart`, `reward_exp`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
      $defaultTasks = [
        // DAILY TASKS
        [
          1, 'daily', 'Забота о друге', 'Покорми и поиграй со своим любимым питомцем', 'medal1', '+2% к сердечкам',
          json_encode([
            ['id' => 'feed_pet', 'title' => 'Покорми питомца', 'target' => 2],
            ['id' => 'play_pet', 'title' => 'Поиграй с питомцем', 'target' => 2],
          ]),
          0, 5, 50, 30
        ],
        [
          2, 'daily', 'Зимняя забава', 'Сыграй в снежки с другими питомцами', 'medal2', '+3% к опыту',
          json_encode([
            ['id' => 'charm_games', 'title' => 'Сыграй в снежки', 'target' => 2],
          ]),
          0, 5, 100, 50
        ],
        [
          3, 'daily', 'Выход в свет', 'Поучаствуй в выставке красоты и прогулке', 'medal3', '+2% к красоте',
          json_encode([
            ['id' => 'show_pet', 'title' => 'Поучаствуй в выставке', 'target' => 2],
            ['id' => 'travel_trips', 'title' => 'Сходи на прогулку', 'target' => 1],
          ]),
          0, 5, 75, 40
        ],

        // 9 UNIQUE MEDAL QUESTS (from icl/medals.php)
        [
          101, 'single', 'Золотая медаль', 'Первые шаги: заботься о питомце и начни путь к славе', 'medal1', '+2% к опыту',
          json_encode([
            ['id' => 'feed_pet', 'title' => 'Покорми питомца 3 раза', 'target' => 3],
            ['id' => 'play_pet', 'title' => 'Поиграй с питомцем 3 раза', 'target' => 3],
            ['id' => 'win_cups', 'title' => 'Выиграй 1-й кубок на выставке', 'target' => 1],
          ]),
          1, 15, 50, 100
        ],
        [
          102, 'single', 'Рубиновая медаль', 'Юный стилист: одень питомца и укрась жилище', 'medal2', '+3% к сердечкам',
          json_encode([
            ['id' => 'win_cups', 'title' => 'Выиграй 3 кубка', 'target' => 3],
            ['id' => 'equip_gear', 'title' => 'Надень 2 вещи из гардероба', 'target' => 2],
            ['id' => 'house_level', 'title' => 'Улучши домик до 1 звезды', 'target' => 1],
            ['id' => 'glamour', 'title' => 'Набери 25 красоты', 'target' => 25],
          ]),
          2, 25, 100, 150
        ],
        [
          103, 'single', 'Медаль с малахитами', 'Исследователь: гуляй на природе и выращивай сад', 'medal3', '+3% к опыту',
          json_encode([
            ['id' => 'win_cups', 'title' => 'Выиграй 5 кубков', 'target' => 5],
            ['id' => 'garden_flowers', 'title' => 'Посади 1 цветок в саду', 'target' => 1],
            ['id' => 'travel_trips', 'title' => 'Соверши 3 прогулки', 'target' => 3],
            ['id' => 'glamour', 'title' => 'Набери 50 красоты', 'target' => 50],
          ]),
          3, 35, 150, 250
        ],
        [
          104, 'single', 'Медаль с аметистами', 'Клубный активист: развивайся вместе с друзьями', 'medal4', '+4% к сердечкам',
          json_encode([
            ['id' => 'join_club', 'title' => 'Вступи в клуб или создай свой', 'target' => 1],
            ['id' => 'club_coins', 'title' => 'Внеси 100 монет в казну клуба', 'target' => 100],
            ['id' => 'house_level', 'title' => 'Улучши домик до 2 звезд', 'target' => 2],
            ['id' => 'win_cups', 'title' => 'Выиграй 8 кубков', 'target' => 8],
          ]),
          4, 45, 200, 350
        ],
        [
          105, 'single', 'Нефритовая медаль', 'Мастер выставок: регулярность и стиль превыше всего', 'medal5', '+5% к опыту',
          json_encode([
            ['id' => 'win_cups', 'title' => 'Выиграй 10 кубков', 'target' => 10],
            ['id' => 'daily_gift', 'title' => 'Получай ежедневный подарок 5 дней', 'target' => 5],
            ['id' => 'club_coins', 'title' => 'Внеси 500 монет в клуб', 'target' => 500],
            ['id' => 'glamour', 'title' => 'Набери 80 красоты', 'target' => 80],
          ]),
          5, 60, 500, 500
        ],
        [
          106, 'single', 'Медаль с кристаллами', 'Коллекционер: собирай артефакты и драгоценности', 'medal6', '+5% к сердечкам',
          json_encode([
            ['id' => 'assemble_artifacts', 'title' => 'Собери 1 артефакт коллекции', 'target' => 1],
            ['id' => 'charm_games', 'title' => 'Сыграй 5 раз в снежки', 'target' => 5],
            ['id' => 'jewels_level', 'title' => 'Прокачай 1 драгоценность в ларце', 'target' => 1],
            ['id' => 'win_cups', 'title' => 'Выиграй 14 кубков', 'target' => 14],
          ]),
          6, 80, 750, 750
        ],
        [
          107, 'single', 'Изумрудная медаль', 'Снежный снайпер: побеждай на арене и в дизайне', 'medal7', '+6% к опыту',
          json_encode([
            ['id' => 'charm_rating', 'title' => 'Достигни 1500 рейтинга в снежках', 'target' => 1500],
            ['id' => 'win_cups', 'title' => 'Выиграй 18 кубков', 'target' => 18],
            ['id' => 'house_level', 'title' => 'Улучши домик до 3 звезд', 'target' => 3],
            ['id' => 'assemble_artifacts', 'title' => 'Собери 2 артефакта коллекций', 'target' => 2],
          ]),
          7, 100, 1000, 1000
        ],
        [
          108, 'single', 'Сапфировая медаль', 'Знаток моды: безупречный вкус и верность клубу', 'medal8', '+6% к сердечкам',
          json_encode([
            ['id' => 'win_cups', 'title' => 'Выиграй 24 кубка', 'target' => 24],
            ['id' => 'glamour', 'title' => 'Набери 150 красоты', 'target' => 150],
            ['id' => 'club_coins', 'title' => 'Внеси 1500 монет в клуб', 'target' => 1500],
            ['id' => 'assemble_artifacts', 'title' => 'Собери 3 артефакта коллекций', 'target' => 3],
          ]),
          8, 150, 1500, 1500
        ],
        [
          109, 'single', 'Янтарная медаль', 'Легенда MyPet: непревзойденный чемпион во всех областях', 'medal9', '+7% ко всем показателям',
          json_encode([
            ['id' => 'win_cups', 'title' => 'Выиграй 30 кубков', 'target' => 30],
            ['id' => 'assemble_artifacts', 'title' => 'Собери все 4 артефакта коллекций', 'target' => 4],
            ['id' => 'house_level', 'title' => 'Улучши домик до 4 звезд', 'target' => 4],
            ['id' => 'glamour', 'title' => 'Набери 250 красоты', 'target' => 250],
            ['id' => 'charm_rating', 'title' => 'Достигни 2000 рейтинга в снежках', 'target' => 2000],
          ]),
          9, 250, 3000, 3000
        ]
      ];
      foreach ($defaultTasks as $task) {
        $stmtTask->execute($task);
      }
    }
  }

  public static function migrateOldDatabases(PDO $pdo, string $dir): void {
    $sources = [
      'users'    => ['file' => $dir . 'users.db', 'table' => 'users'],
      'show'     => ['file' => $dir . 'show.db', 'table' => 'show'],
      'chest'    => ['file' => $dir . 'chest.db', 'table' => 'chest'],
      'gifts'    => ['file' => $dir . 'gifts.db', 'table' => 'gifts'],
      'messages' => ['file' => $dir . 'messages.db', 'table' => 'messages'],
      'chat'     => ['file' => $dir . 'chat.db', 'table' => 'chat'],
    ];

    foreach ($sources as $targetTable => $src) {
      if (file_exists($src['file'])) {
        try {
          $oldDb = new PDO('sqlite:' . $src['file']);
          $oldDb->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
          $hasTable = $oldDb->query("SELECT name FROM sqlite_master WHERE type='table' AND name='{$src['table']}'")->fetchColumn();
          if ($hasTable) {
            $rows = $oldDb->query("SELECT * FROM `{$src['table']}`")->fetchAll(PDO::FETCH_ASSOC);
            if (!empty($rows)) {
              $columns = array_keys($rows[0]);
              $colList = implode('`, `', $columns);
              $placeholders = ':' . implode(', :', $columns);
              $stmt = $pdo->prepare("INSERT OR REPLACE INTO `{$targetTable}` (`{$colList}`) VALUES ({$placeholders})");
              foreach ($rows as $row) {
                $stmt->execute($row);
              }
            }
          }
        } catch (\Throwable $e) {
          // Ignore migration errors on corrupted/empty old files
        }
      }
    }
  }
}
