<?php
namespace core;

use PDO;
class Core {
  public const MAX_LEVEL = 255;
  public const MAX_GEAR_UPGRADE = 50;

  public const LEVEL_GATES = [
    'show'       => 2,
    'charm'      => 2,
    'house'      => 3,
    'travel'     => 4,
    'glade'      => 5,
    'jewels'     => 5,
    'paylist'    => 5,
    'club'       => 5,
    'garden'     => 6,
    'assistants' => 8,
  ];

  public $db;
  public $user = false;
  public ?array $lastLevelUp = null;
  public ?array $dailyGiftInfo = null;
  private static array $beautyCache = [];
  private static array $userClubCache = [];
  private static array $clubBonusCache = [];
  private static array $artifactCache = [];

  public static function getLevelGate(string $key): int {
    return self::LEVEL_GATES[$key] ?? 1;
  }

  public static function getHouseInfo(int $houseLevel): array {
    $lvl = max(0, min(120, $houseLevel));
    $halfStars = max(0, min(10, (int)floor(($lvl / 120) * 10)));
    $rating = $halfStars / 2;
    $stars = max(0, min(5, (int)floor($lvl / 24)));
    $name = match(true) {
      $stars >= 5 => 'Королевский замок',
      $stars >= 4 => 'Элитный особняк',
      $stars >= 3 => 'Красивый коттедж',
      $stars >= 2 => 'Уютный домик',
      default     => 'Простой домик',
    };
    return [
      'name'       => $name,
      'stars'      => $stars,
      'half_stars' => $halfStars,
      'rating'     => $rating,
      'tier'       => $stars,
    ];
  }

  public static function getSleepAvatar(int $petId): string {
    $sleepRel = '/view/image/avatars' . $petId . '.png';
    if (defined('DIR') && file_exists(DIR . $sleepRel)) {
      return $sleepRel;
    }
    $normalRel = '/view/image/avatar' . $petId . '.png';
    if (defined('DIR') && file_exists(DIR . $normalRel)) {
      return $normalRel;
    }
    return '/view/image/avatar1.png';
  }

  public static function isUserOnline(array $userRow, int $windowSec = 300): bool {
    $onlineTime = (int)($userRow['online_time'] ?? $userRow['user_online_time'] ?? $userRow['author_online_time'] ?? 0);
    if ($onlineTime <= 0 || (time() - $onlineTime) >= $windowSec) {
      return false;
    }
    if (array_key_exists('show_online', $userRow) && $userRow['show_online'] !== null) {
      if ((int)$userRow['show_online'] === 0) return false;
    }
    $rawSettings = $userRow['settings'] ?? $userRow['user_settings'] ?? $userRow['author_settings'] ?? null;
    if (is_string($rawSettings) && $rawSettings !== '') {
      $decoded = json_decode($rawSettings, true);
      if (is_array($decoded) && array_key_exists('show_online', $decoded) && (int)$decoded['show_online'] === 0) {
        return false;
      }
    } elseif (is_array($rawSettings) && array_key_exists('show_online', $rawSettings) && (int)$rawSettings['show_online'] === 0) {
      return false;
    }
    return true;
  }

  public static function clearRuntimeCaches(): void {
    self::$beautyCache = [];
    self::$userClubCache = [];
    self::$clubBonusCache = [];
    self::$artifactCache = [];
  }

  public static function setFlash(string $key, mixed $value): void {
    if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
      @session_start();
    }
    $_SESSION['_flash'][$key] = $value;
  }

  public static function getFlash(string $key, mixed $default = null): mixed {
    if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
      @session_start();
    }
    if (isset($_SESSION['_flash']) && array_key_exists($key, $_SESSION['_flash'])) {
      $val = $_SESSION['_flash'][$key];
      unset($_SESSION['_flash'][$key]);
      return $val;
    }
    return $default;
  }

  public static function getGearUpgradeStats(int $currentLvl): array {
    $lvl = max(0, min(self::MAX_GEAR_UPGRADE, $currentLvl));
    return [
      'level'      => $lvl,
      'max'        => self::MAX_GEAR_UPGRADE,
      'bonus_pct'  => $lvl * 8,
      'bonus_flat' => $lvl * 5,
      'coin'       => (int)round(20 * (($lvl + 1) ** 1.35)),
      'heart'      => (int)round(250 * (($lvl + 1) ** 1.45)),
    ];
  }

  public static function getAgilityBonuses(int $agilityLvl): array {
    $lvl = max(0, $agilityLvl);
    return [
      'level'     => $lvl,
      'beauty'    => $lvl * 2,
      'glade_pct' => min(45, (int)round($lvl * 0.8)),
      'dodge_pct' => min(30, (int)round($lvl * 0.7)),
    ];
  }

  public static function getDailyGiftForStreak(int $streak): array {
    $cycle = [1 => 10, 2 => 12, 3 => 15, 4 => 18, 5 => 22, 6 => 26, 7 => 35];
    $dayInCycle = (($streak - 1) % 7) + 1;
    return [
      'streak'       => $streak,
      'day_in_cycle' => $dayInCycle,
      'coins'        => $cycle[$dayInCycle],
      'has_part'     => ($dayInCycle === 7),
    ];
  }

  public function isTemporaryAccount(?array $user = null): bool {
    $target = $user ?? ($this->user ?: null);
    if (!$target || empty($target['password'])) return false;
    return Security::verifyPassword('time', (string)$target['password']);
  }

  public function __construct(){
    $this->db = DB::get();
    $this->auth();
    if ($this->user && $this->user['pet'] !== null) {
      $time = time();
      $today = date('Y-m-d', $time);
      $todayStart = strtotime($today . ' 00:00:00');
      $lastOnline = (int)($this->user['online_time'] ?? 0);
      $lastDate = $lastOnline > 0 ? date('Y-m-d', $lastOnline) : '';
      $userId = (int)$this->user['id'];

      if ($lastDate !== $today || $lastOnline < $todayStart) {
        $gift = DB::transaction(function (PDO $pdo) use ($userId, $time, $today, $todayStart, $lastDate) {
          $stmtClaim = $pdo->prepare("UPDATE users SET online_time = :now WHERE id = :id AND online_time < :todayStart");
          $stmtClaim->execute([':now' => $time, ':id' => $userId, ':todayStart' => $todayStart]);
          if ($stmtClaim->rowCount() <= 0) {
            return null;
          }

          $stmtActs = $pdo->prepare("SELECT acts FROM users WHERE id = :id LIMIT 1");
          $stmtActs->execute([':id' => $userId]);
          $acts = json_decode($stmtActs->fetchColumn() ?: '{}', true) ?: [];
          if (($acts['daily_date'] ?? '') === $today) {
            return null;
          }

          $pdo->prepare("UPDATE `show` SET `coin` = 0 WHERE `id` = :id")->execute([':id' => $userId]);

          $yesterday = date('Y-m-d', $todayStart - 86400);
          $prevStreak = (int)($acts['login_streak'] ?? 0);
          $prevDailyDate = (string)($acts['daily_date'] ?? $lastDate);
          $streak = (($lastDate === $yesterday || $prevDailyDate === $yesterday) && $prevStreak > 0) ? ($prevStreak + 1) : 1;
          $totalLogins = (int)($acts['total_login_days'] ?? 0) + 1;

          $acts['login_streak'] = $streak;
          $acts['total_login_days'] = $totalLogins;
          $acts['daily_date'] = $today;
          $acts['daily_feed'] = 0;
          $acts['daily_play'] = 0;
          $acts['daily_show'] = 0;
          $acts['daily_travel'] = 0;
          $acts['daily_glade'] = 0;
          $actsJson = json_encode($acts);

          $giftData = self::getDailyGiftForStreak($streak);
          $pdo->prepare("UPDATE users SET acts = :acts, coin = coin + :coins WHERE id = :id")
            ->execute([':acts' => $actsJson, ':coins' => $giftData['coins'], ':id' => $userId]);

          $partName = null;
          if ($giftData['has_part']) {
            $coll = new Collection();
            $cId = mt_rand(1, 4);
            $pId = mt_rand(1, 8);
            $coll->addPart($userId, $cId, $pId, 1);
            $partName = Collection::$definitions[$cId]['parts'][$pId] ?? 'Деталь';
          }
          $giftData['part_name'] = $partName;
          $giftData['_acts_json'] = $actsJson;
          return $giftData;
        });

        $this->user['online_time'] = $time;
        if (is_array($gift)) {
          $this->user['acts'] = $gift['_acts_json'];
          $this->user['coin'] = (int)($this->user['coin'] ?? 0) + (int)$gift['coins'];
          unset($gift['_acts_json']);
          $this->dailyGiftInfo = $gift;
          if (!defined('NEW_DAY')) define('NEW_DAY', true);
        }
      } elseif ($time - $lastOnline > 120) {
        $this->set($userId, 'online_time', $time);
        $this->user['online_time'] = $time;
      }
      if ($this->user['ban_time'] != 0 && $this->user['ban_time'] <= $time) {
        $this->set($userId, 'ban_time', 0);
        $this->user['ban_time'] = 0;
      }
    }
  }

  public function isBanned(?array $user = null): bool {
    $u = $user ?? $this->user;
    if (!is_array($u)) return false;
    return !empty($u['ban_time']) && (int)$u['ban_time'] > time();
  }

  public function getBanUntil(?array $user = null): string {
    $u = $user ?? $this->user;
    $bt = is_array($u) ? (int)($u['ban_time'] ?? 0) : 0;
    return $bt > 0 ? trim($this->formatDate($bt)) : '';
  }

  public function getBanMessage(?array $user = null): string {
    return 'Действие заблокировано для вас.';
  }

  public function renderProfileBanBanner(?array $user = null): string {
    $until = Security::escape($this->getBanUntil($user));
    return '<div class="lplate warning mt10"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4 font_13">'
      . '<div class="bold"><img class="price_img" src="/view/image/icons/error.png" alt="">Вы заблокированы</div>'
      . '<div class="mt2">Окончание бана в: <b>' . $until . '</b></div>'
      . '</div></div></div></div>';
  }

  public function renderBanNotice(?string $refreshUrl = null): string {
    $html = '<div class="msg mrg_msg1 mt10 c_brown4"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr font_13 c_gray">'
      . 'Действие заблокировано для вас';
    if ($refreshUrl !== null && $refreshUrl !== '') {
      $html .= '<div class="mt5"><a class="darkgreen_link font_13" href="' . Security::escape($refreshUrl) . '">Обновить</a></div>';
    }
    $html .= '</div></div></div></div></div></div>';
    return $html;
  }

  public function getHouseLevel($shopData): int {
    $all = 0;
    for ($i = 1; $i <= 12; $i++) {
      $all += (int)($shopData['h' . $i] ?? 0);
    }
    return $all;
  }

  public function resolveTargetUser($targetId = null): array {
    $myId = $this->user ? (int)$this->user['id'] : 0;
    if ($targetId === null) {
      $paramId = (int)($_GET['pet_id'] ?? $_GET['id'] ?? 0);
      $targetId = $paramId > 0 ? $paramId : $myId;
    } else {
      $targetId = (int)$targetId;
    }
    if ($myId > 0 && $targetId === $myId) {
      return [$this->user, true];
    }
    $targetUser = $this->getUser($targetId);
    if (!$targetUser) {
      header('Location: /');
      exit;
    }
    return [$targetUser, $myId === (int)$targetUser['id']];
  }

  public static function renderPagination(int $pageNum, int $maxPage, string $baseUrl = ''): string {
    if ($maxPage <= 1) return '';
    if ($baseUrl === '' || $baseUrl === '?') {
      $prefix = '?page=';
    } else {
      $separator = str_contains($baseUrl, '?') ? '&' : '?';
      $prefix = rtrim($baseUrl, '?&') . $separator . 'page=';
    }
    $html = '<div class="pgn">';
    if ($pageNum > 1) {
      $html .= '<a class="page_link" href="' . htmlspecialchars($prefix . '1') . '" title="В начало"><img src="/view/image/icons/back.png" width="14" height="14" class="vm" alt="В начало"></a>';
    }
    if ($pageNum >= 2) {
      $html .= '<a class="page_link" href="' . htmlspecialchars($prefix . ($pageNum - 1)) . '">' . ($pageNum - 1) . '</a>';
    }
    $html .= '<a class="page_link_current cur" href="' . htmlspecialchars($prefix . $pageNum) . '">' . $pageNum . '</a>';
    if ($maxPage > $pageNum) {
      $html .= '<a class="page_link" href="' . htmlspecialchars($prefix . ($pageNum + 1)) . '">' . ($pageNum + 1) . '</a>';
    }
    if ($pageNum < $maxPage) {
      $html .= '<a class="page_link" href="' . htmlspecialchars($prefix . $maxPage) . '" title="В конец"><img src="/view/image/icons/right.png" width="14" height="14" class="vm" alt="В конец"></a>';
    }
    $html .= '</div>';
    return $html;
  }

  public function getBeauty($user){
    static $cachedSets = null;
    static $cachedCups = null;
    if ($cachedSets === null) {
      include DIR . '/icl/sets.php';
      $cachedSets = $sets_list ?? [];
    }
    if ($cachedCups === null) {
      include DIR . '/icl/cups.php';
      $cachedCups = $cup_list ?? [];
    }
    $sets_list = $cachedSets;
    $cup_list = $cachedCups;

    $beauty = 0;
    $u_food = $this->getG($user, 'shop', 'food');
    $u_play = $this->getG($user, 'shop', 'play');
    $all_food = 0;
    for($i=1;$i<=$u_food;$i++){
      $all_food += $this->getFoodStats($i)['beauty'];
    }
    $beauty += $all_food;
    $all_play = 0;
    for($i=1;$i<=$u_play;$i++){
      $all_play += $this->getPlayStats($i)['beauty'];
    }
    $beauty += $all_play;
    $all_lvl = round((($user['level']+1)*3) ** 1.15);
    $beauty += $all_lvl;

    $g_train = $this->getAllG($user, 'train');
    $g_shop = $this->getAllG($user, 'shop');

    $userId = !empty($user['id']) ? (int)$user['id'] : 0;
    $cacheKey = $userId > 0
      ? ($userId . '|' . ($user['level'] ?? 0) . '|' . ($user['shop'] ?? '') . '|' . ($user['train'] ?? ''))
      : null;
    if ($cacheKey !== null && isset(self::$beautyCache[$cacheKey])) {
      return self::$beautyCache[$cacheKey];
    }

    $all_j = 0;
    $all_j += ($g_shop['j1'] ?? 0) * 2;
    $all_j += ($g_shop['j2'] ?? 0) * 2;
    $all_j += ($g_shop['j3'] ?? 0) * 2;
    $all_j += ($g_shop['j4'] ?? 0) * 2;
    $all_j += ($g_shop['j5'] ?? 0) * 2;
    $all_j += ($g_shop['j6'] ?? 0) * 2;
    $assi1 = $this->getAssi(1, $g_shop['a1'] ?? 0);
    $all_j += round($all_j * ($assi1['beauty'] / 100));
    $beauty += $all_j;

    $all_f = 0;
    $all_f += ($g_shop['f1'] ?? 0) * 2;
    $all_f += ($g_shop['f2'] ?? 0) * 2;
    $all_f += ($g_shop['f3'] ?? 0) * 2;
    $all_f += ($g_shop['f4'] ?? 0) * 2;
    $all_f += ($g_shop['f5'] ?? 0) * 2;
    $all_f += ($g_shop['f6'] ?? 0) * 2;
    $assi2 = $this->getAssi(2, $g_shop['a2'] ?? 0);
    $all_f += round($all_f * ($assi2['beauty'] / 100));
    $beauty += $all_f;

    $all_h = $this->getHouseLevel($g_shop) * 10;
    $assi3 = $this->getAssi(3, $g_shop['a3'] ?? 0);
    $all_h += round($all_h * ($assi3['beauty'] / 100));
    $beauty += $all_h;

    $all_set = 0;
    for($i=1;$i<=6;$i++) {
      if(!(isSet($g_shop['c'.$i]) && $g_shop['c'.$i] != 0)) continue;
      $baseItemBeauty = (int)($sets_list[$g_shop['c'.$i]]['beauty'] ?? 0);
      $upLvl = (int)($g_shop['c'.$i.'_up'] ?? 0);
      $upBonus = $upLvl > 0 ? ((int)round($baseItemBeauty * ($upLvl * 0.08)) + ($upLvl * 5)) : 0;
      $all_set += $baseItemBeauty + $upBonus;
      //2, 4 - Одежда | 1,3 - Аксессуар | 5,6 - Украшение
      if($i == 1 || $i == 3){
        $beauty += ($g_train['accessory'] ?? 0) * 2;
      } else if($i == 2 || $i == 4){
        $beauty += ($g_train['cloth'] ?? 0) * 2;
      }else{
        $beauty += ($g_train['style'] ?? 0) * 2;
      }
    }
    $beauty += $all_set;
    $beauty += (int)($g_train['glade'] ?? 0) * 2;

    $all_cup = 0;
    for($i=1;$i<=($g_shop['cup'] ?? 0);$i++) {
      $all_cup += round($beauty * ($cup_list[min(33, $i)]['beauty'] / 100));
    }
    $beauty += $all_cup;

    // Bonus from Club buildings (cached per request)
    if ($userId > 0) {
      if (!array_key_exists($userId, self::$userClubCache)) {
        $clubModel = new Club();
        self::$userClubCache[$userId] = $clubModel->getUserClub($userId);
      }
      $userClub = self::$userClubCache[$userId];
      if ($userClub) {
        $cid = (int)$userClub['id'];
        if (!isset(self::$clubBonusCache[$cid])) {
          $clubModel = new Club();
          self::$clubBonusCache[$cid] = $clubModel->getClubBonuses($cid);
        }
        $clubBonuses = self::$clubBonusCache[$cid];
        if (!empty($clubBonuses['house_beauty']) && $all_h > 0) {
          $beauty += (int)round($all_h * ($clubBonuses['house_beauty'] / 100));
        }
        if (!empty($clubBonuses['clothes_beauty']) && $all_set > 0) {
          $beauty += (int)round($all_set * ($clubBonuses['clothes_beauty'] / 100));
        }
        if (!empty($clubBonuses['chest_beauty']) && $all_j > 0) {
          $beauty += (int)round($all_j * ($clubBonuses['chest_beauty'] / 100));
        }
        if (!empty($clubBonuses['garden_beauty']) && $all_f > 0) {
          $beauty += (int)round($all_f * ($clubBonuses['garden_beauty'] / 100));
        }
      }
    }

    // Bonus from Collections & Artifacts (cached per request)
    if ($userId > 0) {
      if (!isset(self::$artifactCache[$userId])) {
        $collModel = new Collection();
        self::$artifactCache[$userId] = (int)($collModel->getUserArtifacts($userId)['totalBeauty'] ?? 0);
      }
      $beauty += self::$artifactCache[$userId];
    }

    if ($cacheKey !== null) {
      self::$beautyCache[$cacheKey] = $beauty;
    }

    return $beauty;
  }
  public function getMaxExp($user){
    $l = $user['level'] +1;
    return round(
      (
        $l *
        ($l <= 5 ? 2.8 : ($l <= 10 ? 3.2 : ($l <= 15 ? 3.8 : ($l <= 20 ? 4.2 : ($l <= 25 ? 4.8 : 5.2)))))
      ) **
      ($l <= 5 ? 1.6 : ($l <= 10 ? 1.65 : ($l <= 15 ? 1.7 : ($l <= 20 ? 1.75 : ($l <= 25 ? 1.8 : 1.85)))))
    );
  }
  public function getExpP($user): int {
    if ((int)($user['level'] ?? 1) >= self::MAX_LEVEL) {
      return 100;
    }
    $expMax = max(1, (int)($user['exp_max'] ?? $this->getMaxExp($user)));
    return (int)max(0, min(100, floor(((int)($user['exp'] ?? 0) / $expMax) * 100)));
  }

  public function getFoodStats($id){
    $exp = round($id ** 1.6);
    $heart = round($id ** 1.75);
    $beauty = round(
      ($id + ($id <= 5 ? 1.1 : ($id <= 10 ? 1.5 : ($id <= 15 ? 2 : 2.5))) ) **
      1.9
    );
    $price = round(
      (($id-1) * ($id <= 10 ? 11 : ($id <= 15 ? 13 : 16))) ** 
      ($id <= 5 ? 1.25 : ($id <= 10 ? 1.35 : ($id <= 15 ? 1.45 : 1.55)))
    );
    $level = floor($id ** 1.342);
    return ['exp' => $exp, 'heart' => $heart, 'beauty' => $beauty, 'price' => $price, 'level' => $level];
  }
  public function getPlayStats($id){
    $exp = round($id ** 1.6);
    $heart = round($id ** 1.75);
    $beauty = round(
      ($id + ($id <= 5 ? 1.1 : ($id <= 10 ? 1.5 : ($id <= 15 ? 2 : 2.5))) ) **
      1.9
    );
    $price = round(
      (($id-1) * ($id <= 10 ? 11 : ($id <= 15 ? 13 : 16))) ** 
      ($id <= 5 ? 1.25 : ($id <= 10 ? 1.35 : ($id <= 15 ? 1.45 : 1.55)))
    );
    $level = floor($id ** 1.342);
    return ['exp' => $exp, 'heart' => $heart, 'beauty' => $beauty, 'price' => $price, 'level' => $level];
  }

  public function getAssi($type, $lvl){
    $beauty = round($lvl * 1.2);
    $price = round(
      (($lvl+1) * ($lvl <= 10 ? 16 : ($lvl <= 15 ? 18 : 20))) ** 
      ($lvl <= 5 ? 1.15 : ($lvl <= 10 ? 1.25 : ($lvl <= 15 ? 1.35 : 1.45)))
    );
    return ['level' => $lvl, 'beauty' => $beauty, 'price' => $price];
  }

  public function auth() {
    $token = $_COOKIE['token'] ?? false;
    $id = $_COOKIE['id'] ?? false;
    if($id == false || $token == false) return false;
    $stmtUser = $this->db->prepare("SELECT * FROM users WHERE `id` = :id AND `token` = :token LIMIT 1");
    $stmtUser->execute([':id' => $id, ':token' => $token]);
    $user = $stmtUser->fetch(PDO::FETCH_ASSOC);
    if ($user) {
      $user['exp_max'] = $this->getMaxExp($user);
      $user['exp_p'] = $this->getExpP($user);
      $user['beauty'] = $this->getBeauty($user);
      $user['days'] = floor((time() - $user['reg_time']) / 86400);
    } elseif (!$user) {
      Security::clearAuthCookie('token');
      Security::clearAuthCookie('id');
      return false;
    }
    $this->user = $user;
  }
  public function login($name, $pass) {
    $name = trim($name);
    $pass = trim($pass);
    $stmtUser = $this->db->prepare("SELECT * FROM users WHERE LOWER(`name`) = LOWER(:name) LIMIT 1");
    $stmtUser->execute([':name' => $name]);
    $user = $stmtUser->fetch(PDO::FETCH_ASSOC);
    if ($user && Security::verifyPassword($pass, $user['password'])) {
      if (Security::needsRehash($user['password'])) {
        $newHash = Security::hashPassword($pass);
        $this->set($user['id'], 'password', $newHash);
      }
      Security::initSession();
      session_unset();
      if (PHP_SAPI !== 'cli' && !headers_sent()) {
        session_regenerate_id(true);
      }
      Security::setAuthCookie('token', $user['token'], time() + 86400 * 365, '/');
      Security::setAuthCookie('id', (string)$user['id'], time() + 86400 * 365, '/');
      header('location: /home');
      exit;
    } else {
      return "Проверьте данные";
    }
  }

  public function setSql() {
    DB::initAllTables($this->db);
  }
  
  public function checkLevelUp(int|array $userOrId): array {
    $user = is_array($userOrId) ? $userOrId : $this->getUser((int)$userOrId);
    if (!$user) return ['leveled' => false];
    
    $userId = (int)$user['id'];
    $leveled = false;
    $totalCoins = 0;
    $totalHearts = 0;
    $levelsGained = 0;

    $expMax = $this->getMaxExp($user);
    while ((int)$user['exp'] >= $expMax && (int)$user['level'] < self::MAX_LEVEL) {
      $user['exp'] = (int)$user['exp'] - $expMax;
      $user['level'] = (int)$user['level'] + 1;
      $levelsGained++;
      $coins = $user['level'] * 5;
      $hearts = $user['level'] * 2;
      $totalCoins += $coins;
      $totalHearts += $hearts;
      $expMax = $this->getMaxExp($user);
      $leveled = true;
    }

    if ($leveled) {
      $stmt = $this->db->prepare("
        UPDATE `users`
        SET `level` = :level, `exp` = :exp, `coin` = `coin` + :coins, `heart` = `heart` + :hearts
        WHERE `id` = :id
      ");
      $stmt->execute([
        ':level'  => $user['level'],
        ':exp'    => $user['exp'],
        ':coins'  => $totalCoins,
        ':hearts' => $totalHearts,
        ':id'     => $userId
      ]);

      if ($this->user && $this->user['id'] == $userId) {
        $this->user['level'] = $user['level'];
        $this->user['exp'] = $user['exp'];
        $this->user['coin'] = (int)($this->user['coin'] ?? 0) + $totalCoins;
        $this->user['heart'] = (int)($this->user['heart'] ?? 0) + $totalHearts;
        $this->user['exp_max'] = $expMax;
        $this->user['exp_p'] = $this->getExpP($this->user);
      }
    }

    return [
      'leveled'       => $leveled,
      'levels_gained' => $levelsGained,
      'new_level'     => $user['level'],
      'coins'         => $totalCoins,
      'hearts'        => $totalHearts
    ];
  }

  // Atomic spend preventing negative balances on double-click race conditions
  public function spend(int $id, string $currency, int $amount): bool {
    if (!in_array($currency, ['coin', 'heart'], true) || $amount < 0) return false;
    if ($amount === 0) return true;
    $stmt = $this->db->prepare("UPDATE `users` SET `$currency` = `$currency` - :amt WHERE `id` = :id AND `$currency` >= :amt_chk");
    $stmt->execute([':amt' => $amount, ':id' => $id, ':amt_chk' => $amount]);
    if ($stmt->rowCount() <= 0) {
      return false;
    }
    if ($this->user && (int)$this->user['id'] === $id) {
      $this->user[$currency] = max(0, (int)($this->user[$currency] ?? 0) - $amount);
    }
    return true;
  }

  public function recordActivity(array &$user, string $metric, int $delta = 1): void {
    if ($delta <= 0 || empty($user['id'])) return;
    $today = date('Y-m-d');
    $stmt = $this->db->prepare("SELECT `acts` FROM users WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => (int)$user['id']]);
    $acts = json_decode($stmt->fetchColumn() ?: '{}', true) ?: [];

    if (($acts['daily_date'] ?? '') !== $today) {
      $acts['daily_date'] = $today;
      $acts['daily_feed'] = 0;
      $acts['daily_play'] = 0;
      $acts['daily_show'] = 0;
      $acts['daily_travel'] = 0;
      $acts['daily_glade'] = 0;
    }
    $acts['daily_' . $metric] = (int)($acts['daily_' . $metric] ?? 0) + $delta;
    $acts['total_' . $metric] = (int)($acts['total_' . $metric] ?? 0) + $delta;

    $json = json_encode($acts);
    $this->db->prepare("UPDATE users SET `acts` = :a WHERE id = :id")->execute([':a' => $json, ':id' => (int)$user['id']]);
    $user['acts'] = $json;
    if ($this->user && (int)$this->user['id'] === (int)$user['id']) {
      $this->user['acts'] = $json;
    }
  }

  // add, set, get
  public function add($id, $what, $value) {
    $allowed = ['coin', 'heart', 'level', 'exp', 'premium_time'];
    if (!in_array($what, $allowed)) return 'Недопустимое имя';
    $sql = "UPDATE `users` SET `$what` = `$what` + :value WHERE `id` = :id";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':value', (int)$value, PDO::PARAM_INT);
    $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
    $stmt->execute();
    if ($this->user && $this->user['id'] == $id) {
      $this->user[$what] = (int)($this->user[$what] ?? 0) + (int)$value;
    }
    if ($what === 'exp') {
      $lvlRes = $this->checkLevelUp($id);
      if (!empty($lvlRes['leveled'])) {
        $this->lastLevelUp = $lvlRes;
      }
      if ((int)$value > 0) {
        $clubModel = new Club();
        $clubModel->contributeExp((int)$id, (int)$value);
      }
    }
  }
  public function set($id, $what, $value) {
    $allowed = ['name', 'password', 'email', 'role', 'coin', 'heart', 'level', 'exp', 'travel_time', 'club_time', 'premium_time', 'online_time', 'ban_time', 'pet', 'reg_time'];
    if (!in_array($what, $allowed)) return 'Недопустимое имя';
    if ($what === 'password' && is_string($value) && !str_starts_with($value, '$2y$')) {
      $value = Security::hashPassword($value);
    }
    $sql = "UPDATE `users` SET `$what` = :value WHERE `id` = :id";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':value', $value);
    $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
    $stmt->execute();
    if ($this->user && $this->user['id'] == $id) {
      $this->user[$what] = $value;
    }
  }
  
  public function addG(&$user, $g, $what, $value){
    $allowed = ['shop', 'acts', 'train'];
    if (!in_array($g, $allowed)) return 'Недопустимое имя';
    
    $stmt = $this->db->prepare("SELECT `$g` FROM users WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $user['id']]);
    $settingsJson = $stmt->fetchColumn() ?: '';

    $settings = $settingsJson ? json_decode($settingsJson, true) : [];
    $old = isset($settings[$what]) ? (int)$settings[$what] : 0;
    $new = $old + (int)$value;
    $settings[$what] = $new;
    $newSettingsJson = json_encode($settings);
    $update = $this->db->prepare("UPDATE users SET $g = :new WHERE id = :id");
    $update->execute([
      ':new' => $newSettingsJson,
      ':id' => $user['id']
    ]);
    if (is_array($user)) {
      $user[$g] = $newSettingsJson;
    }
    if ($this->user && $this->user['id'] == $user['id']) {
      $this->user[$g] = $newSettingsJson;
    }
  }
  public function setG(&$user, $g, $what, $value){
    $allowed = ['acts_time', 'acts', 'train', 'pets', 'bio', 'shop', 'boosters', 'settings'];
    if (!in_array($g, $allowed)) return 'Недопустимое имя';
    
    $stmt = $this->db->prepare("SELECT `$g` FROM users WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $user['id']]);
    $settingsJson = $stmt->fetchColumn() ?: '';

    $settings = $settingsJson ? json_decode($settingsJson, true) : [];
    $settings[$what] = $value;
    $newSettingsJson = json_encode($settings);
    $update = $this->db->prepare("UPDATE users SET $g = :new WHERE id = :id");
    $update->execute([
      ':new' => $newSettingsJson,
      ':id' => $user['id']
    ]);
    if (is_array($user)) {
      $user[$g] = $newSettingsJson;
    }
    if ($this->user && $this->user['id'] == $user['id']) {
      $this->user[$g] = $newSettingsJson;
    }
  }
  public function getG($user, $g, $what){
    $allowed = ['acts_time', 'acts', 'train', 'pets', 'bio', 'shop', 'boosters', 'settings'];
    if (!in_array($g, $allowed)) return 'Недопустимое имя';
    if (empty($user[$g])) return false;
    $settings = json_decode($user[$g], true);
    if (json_last_error() !== JSON_ERROR_NONE) return false;
    return $settings[$what] ?? false;
  }
  public function getAllG($user, $g){
    if (empty($user[$g])) return false;
    $settings = json_decode($user[$g], true);
    if (json_last_error() !== JSON_ERROR_NONE) return false;
    return $settings ?? false;
  }
  // addG, setG, getG
  
  public function getOnlineCount(bool $withoutClub = false) {
    $time_limit = time() - 300;
    $visibleCond = "(settings IS NULL OR settings = '' OR NOT json_valid(settings) OR COALESCE(json_extract(settings, '$.show_online'), 1) != 0)";
    if ($withoutClub) {
      $stmt = $this->db->prepare("
        SELECT COUNT(id) FROM users
        WHERE online_time > :time_limit AND pet IS NOT NULL
          AND {$visibleCond}
          AND id NOT IN (SELECT user_id FROM club_members)
      ");
      $stmt->execute([':time_limit' => $time_limit]);
      $count = (int)$stmt->fetchColumn();
      if ($count === 0) {
        $stmtAll = $this->db->query("
          SELECT COUNT(id) FROM users
          WHERE pet IS NOT NULL AND id NOT IN (SELECT user_id FROM club_members)
        ");
        $count = (int)$stmtAll->fetchColumn();
      }
      return $count;
    }
    $stmt = $this->db->prepare("SELECT COUNT(id) FROM users WHERE `online_time` > :time_limit AND {$visibleCond}");
    $stmt->execute([':time_limit' => $time_limit]);
    return (int)$stmt->fetchColumn();
  }
  public function getOnlineUsers($page = 1, $limit = 15, bool $withoutClub = false) {
    $page = max(1, (int)$page);
    $time_limit = time() - 300;
    $offset = ($page - 1) * $limit;
    $visibleCond = "(settings IS NULL OR settings = '' OR NOT json_valid(settings) OR COALESCE(json_extract(settings, '$.show_online'), 1) != 0)";
    if ($withoutClub) {
      $sql = "SELECT id, name, pet, online_time, level, shop, train, settings
              FROM users
              WHERE online_time > :time_limit AND pet IS NOT NULL
                AND {$visibleCond}
                AND id NOT IN (SELECT user_id FROM club_members)
              ORDER BY level DESC, id DESC
              LIMIT :limit OFFSET :offset";
      $stmt = $this->db->prepare($sql);
      $stmt->bindValue(':time_limit', $time_limit, PDO::PARAM_INT);
      $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
      $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
      $stmt->execute();
      $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
      if (empty($res)) {
        $sqlFallback = "SELECT id, name, pet, online_time, level, shop, train, settings
                        FROM users
                        WHERE pet IS NOT NULL
                          AND id NOT IN (SELECT user_id FROM club_members)
                        ORDER BY level DESC, id DESC
                        LIMIT :limit OFFSET :offset";
        $stmtF = $this->db->prepare($sqlFallback);
        $stmtF->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmtF->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmtF->execute();
        $res = $stmtF->fetchAll(PDO::FETCH_ASSOC);
      }
      foreach ($res as &$u) {
        $u['beauty'] = $this->getBeauty($u);
      }
      unset($u);
      return $res;
    }

    $sql = "SELECT id, name, pet, online_time, level, shop, train, settings
            FROM users
            WHERE `online_time` > :time_limit AND {$visibleCond}
            ORDER BY `level` DESC, id DESC
            LIMIT :limit OFFSET :offset";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':time_limit', $time_limit, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($res as &$u) {
      $u['beauty'] = $this->getBeauty($u);
    }
    unset($u);
    return $res;
  }

  public function getUser($id = null, $name = null, $all = true, $add = false) {
    if($id === 0){
      $user = ['id' => 0, 'name' => 'Система','pet' => 1,
        'online_time' => time()+10, 'level' => 0, 'premium_time' => time()+10, 'beauty' => 8, 'days' => 0];
      if($all == true){
        $user['shop'] = '{"food":1,"play":1,
                          "c1":'.mt_rand(1, 18).',"c2":'.mt_rand(1, 18).',
                          "c3":'.mt_rand(1, 18).',"c4":'.mt_rand(1, 18).',
                          "c5":'.mt_rand(1, 18).',"c6":'.mt_rand(1, 18).'}';
      }
      return $user;
    }
    $select = $all ? '*' : 'id, name, pet, online_time, settings';
    if($add == true) $select = 'coin, heart, level, exp';
    if ($id !== null) {
      $sql = "SELECT $select FROM `users` WHERE `id` = :id LIMIT 1";
      $stmt = $this->db->prepare($sql);
      $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
    } else {
      $sql = "SELECT $select FROM `users` WHERE `name` = :name LIMIT 1";
      $stmt = $this->db->prepare($sql);
      $stmt->bindValue(':name', $name, PDO::PARAM_STR);
    }
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if($user != false && $all){
      $user['exp_max'] = $this->getMaxExp($user);
      $user['exp_p'] = $this->getExpP($user);
      $user['beauty'] = $this->getBeauty($user);
      $user['days'] = floor((time() - (int)($user['reg_time'] ?? time())) / 86400);
      if($user['pet'] === null || $user['pet'] === '') $user['pet'] = 1;
    }
    return $user ?: false;
  }

  public function saveG($id, array $data) {
    $allowed = ['bio', 'acts_time', 'acts', 'train', 'shop'];
    $fields = [];
    $params = [':id' => $id];
    foreach ($allowed as $field) {
      if (isset($data[$field])) {
        $fields[] = "`$field` = :$field";
        $params[":$field"] = $data[$field];
      }
    }
    if (empty($fields)) {
      return false;
    }
    $sql = "UPDATE `users` SET " . implode(', ', $fields) . " WHERE `id` = :id";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute($params);
  }

  public function register() {
    $token = $this->newToken();
    $stmtReg = $this->db->prepare("INSERT INTO users(`token`, `name`, `password`, `reg_time`, `shop`) VALUES (:token, :name, :pass, :time, :shop)");
    $shop = '{"food":1,"play":1,"cup":0,"medal":0}';
    $passwordHash = Security::hashPassword('time');
    $stmtReg->execute([':token' => $token, ':name' => "U".time(), ':pass' => $passwordHash, ':time' => time(), ':shop' => $shop]);
    $lastId = $this->db->lastInsertId();
    return [$token, $lastId];
  }
  function newToken($length = 32) {
    return bin2hex(random_bytes($length));
  }

  public function formatDate(int $timestamp): string {
    $months = [
      1 => 'Янв.', 'Февр.', 'Мар.', 'Апр.', 'Мая', 'Июн.',
      'Июл.', 'Авг.', 'Сент.', 'Окт.', 'Нояб.', 'Дек.'
    ];
    $hours = date('H', $timestamp);
    $minutes = date('i', $timestamp);
    $currentDM = date('j n Y');
    $dm = date('j n Y', $timestamp);
    $day = (int) date('j', $timestamp);
    $month = (int) date('n', $timestamp);
    $currentYear = date('Y');
    $year = date('Y', $timestamp);
    $timeStr = "$hours:$minutes ".($currentDM != $dm ? $day." ".$months[$month] : '');
    return $year === $currentYear ? $timeStr : "$timeStr $year";
  }

  public static function formatDateY(int|string $dateOrTimestamp, bool $short = false, bool $showAge = true): string {
    $months = [
      1 => 'января', 'февраля', 'марта', 'апреля',
      'мая', 'июня', 'июля', 'августа',
      'сентября', 'октября', 'ноября', 'декабря'
    ];
    $dateStr = (is_int($dateOrTimestamp) || (is_string($dateOrTimestamp) && ctype_digit($dateOrTimestamp)))
      ? date('j.n.Y', (int)$dateOrTimestamp)
      : (string)$dateOrTimestamp;
    $parts = explode('.', $dateStr);
    if (count($parts) !== 3) return 'Неверный формат даты';
    $day = (int)$parts[0];
    $month = (int)$parts[1];
    $year = (int)$parts[2];
    if ($month < 1 || $month > 12 || $day < 1 || $day > 31) {
      return 'Неверный формат даты';
    }
    $ageStr = '';
    if ($showAge) {
      $age = (int)date('Y') - $year;
      if ($age >= 0) {
        $ageStr = ' (' . $age . ' ' . self::numWord($age, 'год', 'года', 'лет') . ')';
      }
    }
    return $day . ' ' . $months[$month] . (!$short ? ' ' . $year . $ageStr : '');
  }
  public static function numWord(int $n, array|string $one, string $few = '', string $many = ''): string {
    $words = is_array($one) ? $one : [$one, $few, $many];
    $value = abs($n) % 100;
    $num = $value % 10;
    if ($value > 10 && $value < 20) return (string)($words[2] ?? '');
    if ($num > 1 && $num < 5) return (string)($words[1] ?? '');
    if ($num === 1) return (string)($words[0] ?? '');
    return (string)($words[2] ?? '');
  }

  public function bbcode($var) {
    if (!is_string($var) || $var === '') return '';

    // Normalize any pre-escaped entities and escape once cleanly to eliminate XSS and double-escaping
    $var = html_entity_decode($var, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $var = htmlspecialchars($var, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    // Standard BBCode tags
    $search = [
      '/\[b\](.*?)\[\/b\]/is',
      '/\[i\](.*?)\[\/i\]/is',
      '/\[u\](.*?)\[\/u\]/is',
      '/\[s\](.*?)\[\/s\]/is',
      '/\[quote=([^\]]+)\](.*?)\[\/quote\]/is',
      '/\[quote\](.*?)\[\/quote\]/is',
      '/\[color=(#[0-9a-fA-F]{3,6}|[a-zA-Z]+)\](.*?)\[\/color\]/is',
      '/\[url=(https?:\/\/[^\s"\'<>]+)\](.*?)\[\/url\]/is',
      '/\[url\](https?:\/\/[^\s"\'<>]+)\[\/url\]/is',
      '/\[br\]/is',
      '/\r\n|\r|\n/'
    ];
    $replace = [
      '<b>$1</b>',
      '<i>$1</i>',
      '<u>$1</u>',
      '<s>$1</s>',
      '<div class="forum_quote"><div class="quote_author">$1 написал(а):</div>$2</div>',
      '<div class="forum_quote">$1</div>',
      '<span style="color:$1;">$2</span>',
      '<a href="$1" target="_blank" rel="noopener noreferrer" class="c_blue3 td_un">$2</a>',
      '<a href="$1" target="_blank" rel="noopener noreferrer" class="c_blue3 td_un">$1</a>',
      '<br>',
      '<br>'
    ];
    $var = preg_replace($search, $replace, $var);

    // Profile mentions @id123 (lightweight lookup without full getBeauty)
    $var = preg_replace_callback(
      '/@id(\d+)/',
      function($matches) {
        $id = (int)$matches[1];
        $user = $this->getUser($id, null, false);
        if (!$user) return '@id' . $id;
        $dop = ($this->user && (int)$user['id'] === (int)$this->user['id']) ? ' class="pet_msg_violet bold"' : ' class="bold td_un"';
        return '<a href="/view_profile?pet_id=' . (int)$user['id'] . '"' . $dop . '>' . htmlspecialchars($user['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</a>';
      },
      $var
    );

    // Parse smiles strictly on text nodes outside HTML tags
    return $this->smiles($var, false);
  }

  public function BB($var) {
    return $this->bbcode($var);
  }
  
  public function smiles($text, bool $escapeHtml = true){
    if (!is_string($text) || $text === '') return '';
    if ($escapeHtml) {
      $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
      $text = htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
    static $map = [
      ':h:' => 32, ':nope:' => 33, ':hb:' => 36,
      ':clap:' => 41, ':clover:' => 54, ':wait:' => 45,
      ':pump:' => 56, ':cup:' => 57, ':yy:' => 75, ':star:' => 79,
      ':)' => 1, ':(' => 2, ';)' => 3, ':d' => 4,
      ':-)' => 9, ':p' => 10, ':-o' => 11, ':-*' => 12,
      ':-0' => 13, ':mad:' => 14, ':good:' => 15, '8)' => 16,
      ':-~' => 17, ':shy:' => 18, ':evil:' => 19, ':cry:' => 20,
      'xd' => 21, ':hmm:' => 22, ':huh:' => 23, ':rofl:' => 24,
      ':angel:' => 25, ':glasses:' => 26, ':ok:' => 27, ':z:' => 28,
      ':emm:' => 29, ':idea:' => 30, ':l:' => 8, ':v:' => 76,
      ':green:' => 31, ':skull:' => 59, ':?:' => 7, ':]' => 5, ':|' => 6,
    ];
    static $pattern = null;
    if ($pattern === null) {
      $pattern = '/(?:' . implode('|', array_map(
        fn($k) => preg_quote($k, '/'),
        array_keys($map)
      )) . ')/i';
    }

    // Only replace smile tokens outside HTML tags so attributes/links stay intact
    $parts = preg_split('/(<[^>]+>)/', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
    foreach ($parts as &$part) {
      if ($part === '' || $part[0] === '<') continue;
      $part = preg_replace_callback($pattern, function ($m) use ($map) {
        $key = strtolower($m[0]);
        $id  = $map[$key] ?? null;
        if ($id === null) return $m[0];
        $alt = htmlspecialchars($m[0], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        return '<img class="smile" src="/view/image/smiles/' . $id . '.gif" alt="' . $alt . '">';
      }, $part);
    }
    unset($part);
    return implode('', $parts);
  }

  public function lowBB($var) {
    $search = array(
      '/\[br\]/is',
    );
    $replace = array(
      ' ',
    );
    $var = preg_replace($search, $replace, $var);
    return $var;
  }

  public function formatNumber($num){
    if($num >= 1000000){
      return (floor($num / 100000) / 10.0).'м';
    }
    else if($num >= 1000){
      return (floor($num / 100) / 10.0).'к';
    }
    else return $num;
  }

}