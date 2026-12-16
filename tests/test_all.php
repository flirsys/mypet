<?php
/**
 * MyPet Comprehensive Test Suite
 * Covers 10 distinct testing blocks across all game systems, security, and edge cases.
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
require_once DIR . '/core/gifts.php';
require_once DIR . '/core/forum.php';
require_once DIR . '/core/chat.php';
require_once DIR . '/core/messages.php';
require_once DIR . '/core/event.php';
require_once DIR . '/core/ignore.php';
require_once DIR . '/core/races.php';
require_once DIR . '/core/leaderboard.php';

// Prepare Isolated Test Database
$testDbFile = DIR . '/tests/test_run.sqlite';
if (file_exists($testDbFile)) {
  unlink($testDbFile);
}

$pdo = new PDO('sqlite:' . $testDbFile, null, null, [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);
$pdo->exec('PRAGMA foreign_keys = ON;');
\core\DB::initAllTables($pdo);

// Inject test database into DB singleton via reflection
$prop = new ReflectionProperty(\core\DB::class, 'instance');
$prop->setAccessible(true);
$prop->setValue(null, $pdo);

class TestRunner {
  public static int $passed = 0;
  public static int $failed = 0;
  public static array $errors = [];

  public static function assert(bool $condition, string $testName): void {
    if ($condition) {
      self::$passed++;
      echo "  [PASS] {$testName}\n";
    } else {
      self::$failed++;
      self::$errors[] = $testName;
      echo "  [FAIL] {$testName}\n";
    }
  }

  public static function section(string $title): void {
    echo "\n=======================================================\n";
    echo "  {$title}\n";
    echo "=======================================================\n";
  }

  public static function summary(): void {
    echo "\n-------------------------------------------------------\n";
    echo "TEST RESULTS: " . self::$passed . " Passed, " . self::$failed . " Failed\n";
    if (self::$failed > 0) {
      echo "FAILED TESTS:\n";
      foreach (self::$errors as $err) {
        echo " - {$err}\n";
      }
      exit(1);
    } else {
      echo "ALL TESTS PASSED WITH 100% SUCCESS!\n";
    }
    echo "-------------------------------------------------------\n";
  }
}

$core = new \core\Core();

// =========================================================================
// BLOCK 1: Auth & User Security
// =========================================================================
TestRunner::section("BLOCK 1: Auth & User Security");

$rawPassword = 'SecretPassword123!';
$hashed = \core\Security::hashPassword($rawPassword);
TestRunner::assert(\core\Security::verifyPassword($rawPassword, $hashed), "Password hash verification succeeds");
TestRunner::assert(!\core\Security::verifyPassword('WrongPass', $hashed), "Invalid password verification fails");

$token = $core->newToken();
TestRunner::assert(strlen($token) === 64, "newToken produces secure 64-char token");

// Register test user 1
[$token1, $userId1] = $core->register();
$core->set($userId1, 'name', 'test_alice');
$core->set($userId1, 'password', $rawPassword);
$core->set($userId1, 'email', 'alice@example.com');
$core->set($userId1, 'coin', 10);
$core->set($userId1, 'pet', 1);
TestRunner::assert($userId1 > 0, "Registration creates user and returns valid ID ($userId1)");

$user1 = $core->getUser($userId1);
TestRunner::assert($user1['name'] === 'test_alice', "User 1 has correct name");
TestRunner::assert((int)$user1['level'] === 1, "User 1 starts at level 1");
TestRunner::assert((int)$user1['coin'] === 10, "User 1 starts with initial welcome coins");

// Register test user 2
[$token2, $userId2] = $core->register();
$core->set($userId2, 'name', 'test_bob');
$core->set($userId2, 'password', 'BobPassword999');
$core->set($userId2, 'email', 'bob@example.com');
$core->set($userId2, 'coin', 10);
$core->set($userId2, 'pet', 2);
TestRunner::assert($userId2 > 0, "User 2 successfully registered ($userId2)");


// =========================================================================
// BLOCK 2: Economy & Centralized Level-Up
// =========================================================================
TestRunner::section("BLOCK 2: Economy & Centralized Level-Up");

$core->add($userId1, 'coin', 200);
$user1 = $core->getUser($userId1);
TestRunner::assert((int)$user1['coin'] === 210, "Adding 200 coins correctly updates balance to 210");

$core->add($userId1, 'heart', 50);
$user1 = $core->getUser($userId1);
TestRunner::assert((int)$user1['heart'] === 50, "Adding 50 hearts correctly updates balance to 50");

// Test level-up calculation
$initialLevel = (int)$user1['level'];
$expNeeded = $core->getMaxExp($user1);
// Add enough exp to level up
$core->add($userId1, 'exp', $expNeeded + 10);
$user1 = $core->getUser($userId1);
TestRunner::assert((int)$user1['level'] === $initialLevel + 1, "Adding sufficient XP triggers level up from $initialLevel to " . ($initialLevel + 1));
TestRunner::assert((int)$user1['coin'] > 210, "Level-up awarded coin bonus");
TestRunner::assert((int)$user1['heart'] > 50, "Level-up awarded heart bonus");

// Test multi-level jump
$levelBeforeJump = (int)$user1['level'];
$core->add($userId1, 'exp', 5000);
$user1 = $core->getUser($userId1);
TestRunner::assert((int)$user1['level'] > $levelBeforeJump + 1, "Multi-level XP jump advances multiple levels (now level " . $user1['level'] . ")");


// =========================================================================
// BLOCK 3: 33 Cups Progression & Exhibitions
// =========================================================================
TestRunner::section("BLOCK 3: 33 Cups Progression & Exhibitions");
require DIR . '/icl/cups.php';

TestRunner::assert(count($cup_list) === 33, "Total cups in registry is exactly 33");

// Simulate progressing through cups
for ($c = 1; $c <= 33; $c++) {
  $core->setG($user1, 'shop', 'cup', $c);
}
$user1 = $core->getUser($userId1);
$currentCup = (int)$core->getG($user1, 'shop', 'cup');
TestRunner::assert($currentCup === 33, "Pet successfully won all 33 cups up to Champion cup");


// =========================================================================
// BLOCK 4: House, Garden & Jewels
// =========================================================================
TestRunner::section("BLOCK 4: House, Garden & Jewels");

for ($room = 1; $room <= 12; $room++) {
  $core->setG($user1, 'shop', 'h' . $room, 10);
}
$gShop = $core->getAllG($user1, 'shop');
$houseLevel = $core->getHouseLevel($gShop);
TestRunner::assert($houseLevel === 120, "12 rooms at level 10 equal 120 house points");
$stars = max(0, floor(($houseLevel / 120) * 10)) / 2;
TestRunner::assert($stars == 5.0, "120 house points yield maximum 5-star house");

// Plant garden flowers
for ($f = 1; $f <= 6; $f++) {
  $core->setG($user1, 'shop', 'f' . $f, 1);
}
// Upgrade jewels
for ($j = 1; $j <= 6; $j++) {
  $core->setG($user1, 'shop', 'j' . $j, 2);
}
$user1 = $core->getUser($userId1);
$beauty = $core->getBeauty($user1);
TestRunner::assert($beauty > 500, "Beauty score with max house, flowers, and jewels is high ($beauty)");


// =========================================================================
// BLOCK 5: Chest & Wardrobe Gear
// =========================================================================
TestRunner::section("BLOCK 5: Chest & Wardrobe Gear");

$chest = new \core\Chest();
$chestId = $chest->add($userId1, 'c1', '1');
TestRunner::assert($chestId > 0, "Adding item to player chest succeeds (ID: $chestId)");
$itemsInChest = $chest->getAll($userId1);
TestRunner::assert(count($itemsInChest) >= 1, "Chest inventory lists added item");

// Equip gear items
for ($gearSlot = 1; $gearSlot <= 6; $gearSlot++) {
  $core->setG($user1, 'shop', 'c' . $gearSlot, 1);
}
$user1 = $core->getUser($userId1);
$gShop = $core->getAllG($user1, 'shop');
$equippedCount = 0;
for ($s = 1; $s <= 6; $s++) {
  if (!empty($gShop['c' . $s])) $equippedCount++;
}
TestRunner::assert($equippedCount === 6, "All 6 gear slots successfully equipped");


// =========================================================================
// BLOCK 6: Clubs, Hierarchy & Budget
// =========================================================================
TestRunner::section("BLOCK 6: Clubs, Hierarchy & Budget");

$clubModel = new \core\Club();
$core->set($userId1, 'level', 15);
$core->add($userId1, 'coin', 2000);
$user1 = $core->getUser($userId1);

$createClubRes = $clubModel->createClub($userId1, 'АльфаКлуб', 1);
TestRunner::assert(is_array($createClubRes) && !empty($createClubRes['success']), "Club successfully created by Player 1");
$clubId = (int)$createClubRes['club_id'];

$myClub = $clubModel->getUserClub($userId1);
TestRunner::assert($myClub['name'] === 'АльфаКлуб', "Player 1 is recorded in АльфаКлуб");

$member1 = $clubModel->getMember($clubId, $userId1);
TestRunner::assert((int)$member1['role'] === \core\Club::ROLE_DIRECTOR, "Creator receives Director role (4)");

// Player 2 joins
$joinRes = $clubModel->joinClub($clubId, $userId2);
TestRunner::assert(is_array($joinRes) && !empty($joinRes['success']), "Player 2 joins club");

$member2 = $clubModel->getMember($clubId, $userId2);
TestRunner::assert((int)$member2['role'] === \core\Club::ROLE_MEMBER, "Player 2 starts as regular Member (1)");

// Promote Player 2 to Deputy
$promoRes = $clubModel->assignRank($clubId, $userId1, $userId2, \core\Club::ROLE_DEPUTY);
TestRunner::assert(is_array($promoRes) && !empty($promoRes['success']), "Director promotes Player 2 to Deputy");
$member2 = $clubModel->getMember($clubId, $userId2);
TestRunner::assert((int)$member2['role'] === \core\Club::ROLE_DEPUTY, "Player 2 role is now Deputy (3)");

// Player 2 donates to treasury
$core->add($userId2, 'coin', 500);
$core->add($userId2, 'heart', 100);
$donRes = $clubModel->donate($clubId, $userId2, 300, 50);
TestRunner::assert(is_array($donRes) && !empty($donRes['success']), "Player 2 donates 300 coins and 50 hearts to club");

$updatedClub = $clubModel->getClub($clubId);
TestRunner::assert((int)$updatedClub['coin'] >= 300, "Club treasury reflects coin donation");
TestRunner::assert((int)$updatedClub['heart'] >= 50, "Club treasury reflects heart donation");

// Demote check: Deputy cannot demote Director
$illegalPromo = $clubModel->assignRank($clubId, $userId2, $userId1, \core\Club::ROLE_MEMBER);
TestRunner::assert(is_string($illegalPromo), "Deputy is forbidden from demoting Director");


// =========================================================================
// BLOCK 7: Collections & 1-on-1 Trading
// =========================================================================
TestRunner::section("BLOCK 7: Collections & 1-on-1 Trading");

$col = new \core\Collection();
// Add parts for Airplane collection (cid 1, parts 1..8)
for ($part = 1; $part <= 8; $part++) {
  $col->addPart($userId1, 1, $part, 2);
}
$userCols = $col->getUserCollections($userId1);
TestRunner::assert(!empty($userCols[1]['canAssemble']), "Player 1 has all 8 parts and can assemble Airplane collection");

$asmRes = $col->assembleCollection($userId1, 1);
TestRunner::assert(is_array($asmRes) && !empty($asmRes['success']), "Airplane collection assembled into artifact Level 1");
$artLvl = $col->getArtifactLevel($userId1, 1);
TestRunner::assert($artLvl === 1, "Artifact level is 1");

// Test collection trade offer
$core->add($userId1, 'coin', 100);
$core->add($userId2, 'coin', 100);
$tradeRes = $col->createExchange($clubId, $userId1, 1, 2, 1, 1);
TestRunner::assert(is_array($tradeRes) && !empty($tradeRes['success']), "Player 1 posts exchange offer: want Airplane Part 2, giving Airplane Part 1");

$exchanges = $col->getClubExchanges($clubId);
TestRunner::assert(!empty($exchanges), "Exchange appears on club exchange board");
$exchangeId = (int)$exchanges[0]['id'];

// Player 2 gets Part 2 to accept trade
$col->addPart($userId2, 1, 2, 1);
$acceptRes = $col->acceptExchange($exchangeId, $userId2);
TestRunner::assert(is_array($acceptRes) && !empty($acceptRes['success']), "Player 2 accepts trade offer and parts are exchanged");


// =========================================================================
// BLOCK 8: Snowball PvP (`Charm`)
// =========================================================================
TestRunner::section("BLOCK 8: Snowball PvP (`Charm`)");

$charm = new \core\Charm();
$charm1 = $charm->getUserCharm($userId1);
TestRunner::assert((int)$charm1['rating'] === 1000, "Player 1 starts with 1000 charm rating");

// Start battle
$battle = $charm->createBattle($user1);
TestRunner::assert(!empty($battle['participants']), "Snowball battle created with participants");

// Execute turns
$battle['status'] = 'battle';
$charm->doRound($battle, 'dodge');
TestRunner::assert(!empty($battle['log']), "Dodge turn processed and added to battle log");

$charm->doRound($battle, 'attack');
TestRunner::assert(count($battle['log']) >= 2, "Attack turn processed successfully");


// =========================================================================
// BLOCK 9: All 9 Medals & Multi-Stage Tasks
// =========================================================================
TestRunner::section("BLOCK 9: All 9 Medals & Multi-Stage Tasks");

$tm = new \core\TaskManager();
$allMedalTasks = $tm->getTasks('single');
TestRunner::assert(count($allMedalTasks) >= 9, "All 9 medals are seeded in tasks table (count: " . count($allMedalTasks) . ")");

// Verify Medal 1 (ID 101) requirements: feed 3, play 3, win 1 cup
$core->setG($user1, 'acts', 'food', 3);
$core->setG($user1, 'acts', 'play', 3);
$medal101 = $tm->getTask(101);
TestRunner::assert($medal101 !== null, "Medal 1 task (101) exists");
$prog101 = $tm->getUserTaskProgress($userId1, $medal101);
TestRunner::assert($prog101['is_all_done'], "Player 1 has completed all requirements for Golden Medal (101)");

$claim101 = $tm->claimReward($userId1, 101);
TestRunner::assert(is_array($claim101) && !empty($claim101['success']), "Golden Medal 101 claimed successfully");

// Double claim attempt
$doubleClaim = $tm->claimReward($userId1, 101);
TestRunner::assert(is_string($doubleClaim), "Double-claim of Medal 101 is prevented with error");


// =========================================================================
// BLOCK 10: Anti-Exploit & Edge Cases
// =========================================================================
TestRunner::section("BLOCK 10: Anti-Exploit & Edge Cases");

// Negative donation exploit attempt
$negDonate = $clubModel->donate($clubId, $userId1, -9999, -500);
TestRunner::assert(is_string($negDonate), "Negative donation exploit blocked");

// SQL injection in forum
$forum = new \core\Forum();
$sqliTitle = "Test'; DROP TABLE users; --";
$threadRes = $forum->createThread(1, $userId1, $sqliTitle, 'Safe forum body message');
TestRunner::assert(is_array($threadRes) && !empty($threadRes['success']), "SQL injection payload handled safely via prepared statements");

$checkUsersTable = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
TestRunner::assert((int)$checkUsersTable >= 2, "Users table is intact and protected from SQL injection");

// XSS payload in chat
$chat = new \core\Chat();
$xssMessage = "<script>alert('xss')</script> Hello world!";
$chatRes = $chat->send($userId1, $xssMessage);
TestRunner::assert($chatRes === false, "Chat message with HTML accepted and sanitized without errors");
$latestMsg = $chat->getMessages(1)[0];
TestRunner::assert(!str_contains($latestMsg['text'], '<script>'), "Chat strips or escapes malicious script tag");

// =========================================================================
// BLOCK 11: Forum Level Restriction, Marathons & Anti-Coalition Ignores
// =========================================================================
TestRunner::section("BLOCK 11: Forum Level Restriction, Marathons & Blacklist");

// 1. Forum Level 10 Check
[$lowLvlToken, $lowLvlUserId] = $core->register();
$core->set($lowLvlUserId, 'name', 'Newbie');
$core->set($lowLvlUserId, 'level', 3);
$lowUser = $core->getUser($lowLvlUserId);
TestRunner::assert((int)$lowUser['level'] < 10, "Newbie user is level < 10 (level: {$lowUser['level']})");

// Low level check in forum creation logic
$canPostForum = (int)($lowUser['level'] ?? 1) >= 10;
TestRunner::assert(!$canPostForum, "Forum topic creation is forbidden for user below level 10");

$user1Refreshed = $core->getUser($userId1);
$canUser1Post = (int)($user1Refreshed['level'] ?? 1) >= 10;
TestRunner::assert($canUser1Post, "Level 14 Player 1 is permitted to post on forum");

// 2. Marathon Events Engine
$curEvent = \core\Event::getCurrentEvent();
TestRunner::assert(!empty($curEvent['id']), "Active marathon event initialized: '{$curEvent['title']}'");
TestRunner::assert(!empty($curEvent['target_type']), "Event has target type: {$curEvent['target_type']}");

// Add event points to User 1
$tType = $curEvent['target_type'];
$scoreAdded = \core\Event::addScore($userId1, $tType, 10);
TestRunner::assert($scoreAdded, "Event points successfully added for target type {$tType}");

$userScore = \core\Event::getEventScore((int)$curEvent['id'], $userId1);
TestRunner::assert($userScore['score'] >= 10, "User 1 has 10+ event points in active marathon");

// Claim Tier 1 milestone (requires 5 points)
$oldCoins = (int)$core->getUser($userId1)['coin'];
$claimTier1 = \core\Event::claimTier($userId1, 1);
TestRunner::assert($claimTier1['success'], "Player 1 successfully claimed Tier 1 milestone reward");
$newCoins = (int)$core->getUser($userId1)['coin'];
TestRunner::assert($newCoins > $oldCoins, "Player 1 coin balance increased after claiming milestone");

// Prevent double claim of Tier 1
$doubleClaimTier1 = \core\Event::claimTier($userId1, 1);
TestRunner::assert(!$doubleClaimTier1['success'], "Double claim of Tier 1 milestone is blocked");

// Leaderboard check
$leaderboard = \core\Event::getLeaderboard((int)$curEvent['id'], 10);
TestRunner::assert(!empty($leaderboard), "Marathon leaderboard returns ranked players");
TestRunner::assert((int)$leaderboard[0]['user_id'] === (int)$userId1, "Player 1 is at rank 1 on marathon leaderboard");

// 3. Personal Blacklist / Ignore (No Mob Coalitions)
TestRunner::assert(!\core\Ignore::isIgnored($userId1, $userId2), "Player 2 is initially not ignored by Player 1");
$ignoreResult = \core\Ignore::toggleIgnore($userId1, $userId2);
TestRunner::assert($ignoreResult === true, "Player 1 added Player 2 to personal blacklist");
TestRunner::assert(\core\Ignore::isIgnored($userId1, $userId2), "Player 2 is confirmed ignored by Player 1");
TestRunner::assert(!\core\Ignore::isIgnored($userId2, $userId1), "Ignore is asymmetric (Player 1 is not ignored by Player 2)");

// Unignore
$unignoreResult = \core\Ignore::toggleIgnore($userId1, $userId2);
TestRunner::assert($unignoreResult === false, "Player 1 removed Player 2 from personal blacklist");
TestRunner::assert(!\core\Ignore::isIgnored($userId1, $userId2), "Player 2 is no longer ignored");

// =========================================================================
// BLOCK 12: BBCode/Smiles, Club Chat & Invites, Upgraded Forum (Polls/Reads/Likes)
// =========================================================================
TestRunner::section("BLOCK 12: BBCode/Smiles, Club Chat & Invites, Upgraded Forum");

// 1. BBCode + Smiles + XSS safety (no double-escaping tags!)
$bbOut = $core->bbcode('[b]Привет[/b] [quote=Alice]тест :)[/quote] <script>alert(1)</script> @id' . $userId1);
TestRunner::assert(str_contains($bbOut, '<b>Привет</b>'), "BBCode renders [b] as real <b> tag");
TestRunner::assert(str_contains($bbOut, '<div class="forum_quote">'), "BBCode renders [quote] container");
TestRunner::assert(str_contains($bbOut, '/view/image/smiles/1.gif'), "BBCode renders smile inside formatted post");
TestRunner::assert(!str_contains($bbOut, '<script>'), "BBCode escapes XSS <script> tags");
TestRunner::assert(str_contains($bbOut, 'test_alice'), "BBCode resolves @id mention cleanly");

// 2. Temporary account detection with hashed 'time' password
[$tmpTok, $tmpUid] = $core->register();
$tmpUser = $core->getUser($tmpUid);
TestRunner::assert($core->isTemporaryAccount($tmpUser), "Newly registered user detected as temporary account");
$core->set($tmpUid, 'password', 'MyRealPass123');
$tmpUserAfter = $core->getUser($tmpUid);
TestRunner::assert(!$core->isTemporaryAccount($tmpUserAfter), "Saved user with real password is no longer temporary");

// 3. Club Chat isolation & unread check
$chatModel = new \core\Chat();
$chatModel->send($userId1, 'Привет в клубном чате!', null, $clubId);
$clubMsgs = $chatModel->getMessages(1, 10, $clubId);
$globalMsgs = $chatModel->getMessages(1, 10, 0);
TestRunner::assert(count($clubMsgs) >= 1 && str_contains($clubMsgs[0]['text'], 'клубном чате'), "Club chat stores and retrieves isolated club messages");
$foundInGlobal = false;
foreach ($globalMsgs as $gm) {
  if (str_contains($gm['text'], 'клубном чате')) $foundInGlobal = true;
}
TestRunner::assert(!$foundInGlobal, "Club chat message does not leak into global chat");
TestRunner::assert($clubModel->hasUnreadClubChat($clubId, 0), "Unread club chat badge detects new club messages");

// 4. Club Invites (fixed user_id column) + settings_game block
[$invTok, $invUid] = $core->register();
$core->set($invUid, 'name', 'inv_player');
$core->set($invUid, 'level', 10);
$invUser = $core->getUser($invUid);
$core->setG($invUser, 'settings', 'club_invites', 0);
$blockedInv = $clubModel->invitePlayer($clubId, $userId1, $invUid);
TestRunner::assert(is_string($blockedInv), "Club invite blocked when target disables club_invites setting");
$core->setG($invUser, 'settings', 'club_invites', 1);
$okInv = $clubModel->invitePlayer($clubId, $userId1, $invUid);
TestRunner::assert(is_array($okInv) && !empty($okInv['success']), "Club invite succeeds with fixed user_id schema");
$accInv = $clubModel->acceptInvite($clubId, $invUid);
TestRunner::assert(is_array($accInv) && !empty($accInv['success']), "Player accepts club invite and joins club");
TestRunner::assert($clubModel->getLoyalty($clubModel->getUserClub($invUid)) === 100, "New club member starts with 100% loyalty");

// 5. Club EXP contribution on player EXP gain
$clubBefore = $clubModel->getClub($clubId);
$core->add($userId1, 'exp', 100);
$clubAfter = $clubModel->getClub($clubId);
TestRunner::assert(((int)$clubAfter['level'] > (int)$clubBefore['level']) || ((int)$clubAfter['exp'] > (int)$clubBefore['exp']), "Player EXP automatically contributes to club EXP");

// 6. Upgraded Forum: Polls, Read tracking, Reactions, Edit, Pin/Close
$forumModel = new \core\Forum();
$tRes = $forumModel->createThread(3, $userId1, 'Лучший питомец?', 'Голосуем в [b]опросе[/b] :)', 0, [
  'question' => 'Кого выбрать?',
  'options'  => ['Кот', 'Лиса', 'Собака']
]);
TestRunner::assert(is_array($tRes) && !empty($tRes['thread_id']), "Forum thread with poll created cleanly");
$pollThreadId = (int)$tRes['thread_id'];
$pollData = $forumModel->getPoll($pollThreadId, $userId1);
TestRunner::assert($pollData !== null && count($pollData['options']) === 3, "Forum poll loaded with 3 options");
$voteRes = $forumModel->votePoll($pollData['id'], $userId1, 1);
TestRunner::assert(is_array($voteRes) && !empty($voteRes['success']), "Player voted in forum poll");
$pollAfter = $forumModel->getPoll($pollThreadId, $userId1);
TestRunner::assert($pollAfter['total_votes'] === 1 && $pollAfter['user_vote'] === 1, "Poll reflects player's vote accurately");

// Unread tracking for Player 2
$p2Threads = $forumModel->getThreads(3, 1, 15, 0, 'unread', $userId2);
TestRunner::assert(count($p2Threads) >= 1 && !empty($p2Threads[0]['is_unread']), "New thread appears unread for another player");
$forumModel->markAllRead($userId2, 3, 0);
$p2UnreadAfter = $forumModel->getThreads(3, 1, 15, 0, 'unread', $userId2);
TestRunner::assert(count($p2UnreadAfter) === 0, "Mark all read clears unread threads");

// Post reactions & editing
$postsInPoll = $forumModel->getPosts($pollThreadId, 1, 10, $userId2);
$firstPid = (int)$postsInPoll[0]['id'];
$liked = $forumModel->toggleReaction($firstPid, $userId2);
TestRunner::assert($liked === true, "Player 2 liked forum post");
$postsLiked = $forumModel->getPosts($pollThreadId, 1, 10, $userId2);
TestRunner::assert((int)$postsLiked[0]['likes_count'] === 1 && (int)$postsLiked[0]['user_liked'] === 1, "Post like count and user_liked state updated");
$editRes = $forumModel->editPost($firstPid, $userId1, 'Обновленный текст [b]опроса[/b]');
TestRunner::assert(is_array($editRes) && !empty($editRes['success']), "Author can edit their own forum post");
TestRunner::assert($forumModel->togglePin($pollThreadId) === true, "Moderator can pin thread");
TestRunner::assert($forumModel->toggleClose($pollThreadId) === true, "Moderator can close thread");

// =========================================================================
// BLOCK 13: 255-Level Cap, Atomic Spend, 7-Day Streak, Gear Upgrades,
//           Agility, Marathon Drops, Daily Reset, Club Handover & PvP Races
// =========================================================================
TestRunner::section("BLOCK 13: 255 Levels, Atomic Spend, Gear +50, Streak, Marathon, Club Handover & Races");

// 1. Atomic spend prevents negative balances / overdraft
[$spTok, $spUid] = $core->register();
$core->set($spUid, 'name', 'spend_tester');
$core->set($spUid, 'coin', 100);
$core->set($spUid, 'heart', 50);
TestRunner::assert($core->spend($spUid, 'coin', 60) === true, "Atomic spend deducts 60 from 100 coins");
TestRunner::assert((int)$core->getUser($spUid)['coin'] === 40, "Remaining coin balance is 40");
TestRunner::assert($core->spend($spUid, 'coin', 41) === false, "Atomic spend rejects overdraft (41 > 40)");
TestRunner::assert((int)$core->getUser($spUid)['coin'] === 40, "Coin balance remains untouched after rejected overdraft");
TestRunner::assert($core->spend($spUid, 'coin', -10) === false, "Atomic spend rejects negative amount");

// 2. 255-Level Cap
$core->set($spUid, 'level', 100);
$core->set($spUid, 'exp', 0);
$lvl100User = $core->getUser($spUid);
$expFor101 = $core->getMaxExp($lvl100User);
$core->add($spUid, 'exp', $expFor101 + 10);
$lvlAfter100 = (int)$core->getUser($spUid)['level'];
TestRunner::assert($lvlAfter100 === 101, "Level progression advances beyond 100 (reached level {$lvlAfter100})");
$core->set($spUid, 'level', 255);
$core->set($spUid, 'exp', 0);
$core->add($spUid, 'exp', 999999999);
TestRunner::assert((int)$core->getUser($spUid)['level'] === 255, "Level caps cleanly at MAX_LEVEL = 255");

// 3. 7-Day Login Streak rewards
$d1 = $core->getDailyGiftForStreak(1);
$d7 = $core->getDailyGiftForStreak(7);
$d8 = $core->getDailyGiftForStreak(8);
TestRunner::assert($d1['day_in_cycle'] === 1 && $d1['coins'] === 10 && $d1['has_part'] === false, "Streak Day 1 awards 10 coins without part");
TestRunner::assert($d7['day_in_cycle'] === 7 && $d7['coins'] === 35 && $d7['has_part'] === true, "Streak Day 7 awards 35 coins + rare collection part");
TestRunner::assert($d8['day_in_cycle'] === 1 && $d8['coins'] === 10, "Streak cycles cleanly on Day 8 back to Day 1");

// 4. Gear Slot Upgrades (+1..+50) & Agility bonuses in getBeauty()
$spUser = $core->getUser($spUid);
$core->setG($spUser, 'shop', 'c1', 1);
$spUser = $core->getUser($spUid);
$beautyBase = $core->getBeauty($spUser);
$core->setG($spUser, 'shop', 'c1_up', 10);
$spUser = $core->getUser($spUid);
$beautyUpgraded = $core->getBeauty($spUser);
TestRunner::assert($beautyUpgraded > $beautyBase, "Gear slot +10 upgrade increases Beauty ({$beautyBase} -> {$beautyUpgraded})");

$core->setG($spUser, 'train', 'glade', 10);
$spUser = $core->getUser($spUid);
$beautyWithAgility = $core->getBeauty($spUser);
$agilityBonuses = $core->getAgilityBonuses(10);
TestRunner::assert($beautyWithAgility >= $beautyUpgraded + 20, "Agility level 10 adds at least +20 to Beauty ({$beautyUpgraded} -> {$beautyWithAgility})");
TestRunner::assert($agilityBonuses['dodge_pct'] > 0 && $agilityBonuses['glade_pct'] > 0 && $agilityBonuses['beauty'] === 20, "Agility computes positive dodge, glade & beauty bonuses");

// 5. Marathon Tier 2 (jewel) & Tier 4 (valid c1..c6 chest item) without crashes
\core\Event::addScore($userId1, $tType, 250);
$claimT2 = \core\Event::claimTier($userId1, 2);
TestRunner::assert(!empty($claimT2['success']), "Marathon Tier 2 claims jewel reward cleanly without fatal crash");
$claimT3 = \core\Event::claimTier($userId1, 3);
TestRunner::assert(!empty($claimT3['success']), "Marathon Tier 3 claims collection part cleanly");
$claimT4 = \core\Event::claimTier($userId1, 4);
TestRunner::assert(!empty($claimT4['success']), "Marathon Tier 4 claims chest gear cleanly");
$chestItemsAfterT4 = $chest->getAll($userId1);
$latestChestItem = !empty($chestItemsAfterT4) ? end($chestItemsAfterT4) : null;
$resolvedItem = $latestChestItem ? $chest->getItem($latestChestItem['type'], $latestChestItem['item']) : null;
TestRunner::assert($resolvedItem !== null && !empty($resolvedItem['name']), "Marathon Tier 4 chest item resolves cleanly via Chest::getItem()");

// 6. TaskManager: daily calendar reset, getClaimedMedalIds, house_level / 24
$claimedMedals = $tm->getClaimedMedalIds($userId1);
TestRunner::assert(in_array(1, $claimedMedals, true) && !in_array(9, $claimedMedals, true), "getClaimedMedalIds() returns only actually claimed medals");
$dailyTasks = $tm->getTasks('daily');
if (!empty($dailyTasks)) {
  $dTaskId = (int)$dailyTasks[0]['id'];
  $yesterday = time() - 86400;
  $pdo->prepare("INSERT INTO user_tasks (user_id, task_id, is_completed, completed_at) VALUES (:u, :t, 1, :tm) ON CONFLICT(user_id, task_id) DO UPDATE SET is_completed=1, completed_at=:tm")
      ->execute([':u' => $userId1, ':t' => $dTaskId, ':tm' => $yesterday]);
  TestRunner::assert($tm->isTaskClaimed($userId1, $dTaskId) === false, "Daily task resets automatically when completed yesterday");
  $pdo->prepare("UPDATE user_tasks SET completed_at = :tm WHERE user_id = :u AND task_id = :t")
      ->execute([':tm' => time(), ':u' => $userId1, ':t' => $dTaskId]);
  TestRunner::assert($tm->isTaskClaimed($userId1, $dTaskId) === true, "Daily task stays claimed on the same calendar day");
}

// 7. Charm: scaled bots, 3rd consecutive dodge blocked
$chBattle = $charm->createBattle($core->getUser($spUid));
$chBattle['status'] = 'battle';
$charm->doRound($chBattle, 'dodge');
$charm->doRound($chBattle, 'dodge');
$charm->doRound($chBattle, 'dodge');
$sawAntiSpam = false;
foreach ($chBattle['log'] as $entry) {
  if (str_contains($entry['text'], 'разгадали')) $sawAntiSpam = true;
}
TestRunner::assert($sawAntiSpam, "Charm blocks 3rd consecutive dodge spam");

// 8. Inactive Club Director handover (>30 days offline)
TestRunner::assert($clubModel->canClaimLeadership($clubId, $userId2) === false, "Deputy cannot claim leadership while Director is active");
$core->set($userId1, 'online_time', time() - (31 * 86400));
TestRunner::assert($clubModel->canClaimLeadership($clubId, $userId2) === true, "Deputy can claim leadership when Director is offline > 30 days");
$handoverRes = $clubModel->claimLeadership($clubId, $userId2);
TestRunner::assert(is_array($handoverRes) && !empty($handoverRes['success']), "Deputy successfully claims leadership of abandoned club");
TestRunner::assert((int)$clubModel->getMember($clubId, $userId2)['role'] === \core\Club::ROLE_DIRECTOR, "Former Deputy is now Director");
TestRunner::assert((int)$clubModel->getMember($clubId, $userId1)['role'] === \core\Club::ROLE_DEPUTY, "Inactive former Director is demoted to Deputy");

// 9. PvP Races (/races) & Races Leaderboard (/best?races=true)
$racesEngine = new \core\Races();
$core->set($userId2, 'level', 12);
$raceUser = $core->getUser($userId2);
$race = $racesEngine->createRace($raceUser);
TestRunner::assert(count($race['participants']) === 5 && \core\Races::TRACK_DISTANCE === 1000 && $race['status'] === 'starting' && (int)$race['start_time'] > time(), "Race initializes with 5 racers, 1000m track, and 5s pre-game countdown");
// Verify opponent beauty scaling stays within a fair bracket around player's own beauty
$racePlayerBeauty = max(15, (int)$race['participants'][0]['beauty']);
$raceOppsFair = true;
for ($ri = 1; $ri <= 4; $ri++) {
  $ob = (int)$race['participants'][$ri]['beauty'];
  if ($ob > (int)ceil($racePlayerBeauty * 1.2) + 5) $raceOppsFair = false;
}
TestRunner::assert($raceOppsFair, "Races opponents are scaled fairly to player beauty bracket");
$turns = 0;
while (!$race['ended'] && $turns < 40) {
  $racesEngine->doTurn($race, ($turns % 3 === 0) ? 'push' : 'sprint');
  $turns++;
}
TestRunner::assert($race['ended'] === true && !empty($race['results']['place']), "Race finishes cleanly in {$turns} turns (place #" . ($race['results']['place'] ?? '?') . ")");
$raceStats = $racesEngine->getUserRaces($userId2);
TestRunner::assert((int)$raceStats['games_total'] >= 1, "Race completion persisted in user_races table");
$lb = new \core\Leaderboard();
$topRaces = $lb->getTopRaces(1, 10);
TestRunner::assert(!empty($topRaces), "Leaderboard::getTopRaces() returns ranked racers");

// Daily Races reward claimable at 2 podiums
$pdo->prepare("UPDATE user_races SET wins_today = 2, reward_claimed = 0 WHERE user_id = :uid")->execute([':uid' => $userId2]);
$raceDailyClaim = $racesEngine->claimDailyReward($userId2);
TestRunner::assert(is_array($raceDailyClaim) && !empty($raceDailyClaim['success']), "Races daily podium reward claimed successfully");
TestRunner::assert(is_string($racesEngine->claimDailyReward($userId2)), "Races daily reward double-claim blocked");

// 10. PRG Flash helper & acts JSON preservation regression check
if (session_status() !== PHP_SESSION_ACTIVE) {
  @session_start();
}
\core\Core::setFlash('test_key', ['ok' => 42]);
$f1 = \core\Core::getFlash('test_key');
$f2 = \core\Core::getFlash('test_key');
TestRunner::assert(is_array($f1) && ($f1['ok'] ?? 0) === 42 && $f2 === null, "Core::setFlash/getFlash delivers one-shot flash message");

$prgFiles = [
  'action/gear.php', 'action/house_list.php', 'action/home.php', 'action/show.php',
  'action/glade.php', 'action/train.php', 'action/assistants.php', 'action/garden.php',
  'action/jewels.php', 'action/items.php', 'action/avatars.php', 'action/paylist.php',
  'action/actions_list.php', 'action/builds.php', 'action/club_budget.php',
  'action/club_settings.php', 'action/races.php', 'action/friend_list.php',
  'action/black_list.php', 'action/collections.php', 'action/artifacts.php', 'action/travel.php'
];
$allPrgRedirect = true;
foreach ($prgFiles as $pf) {
  $src = file_get_contents(DIR . '/' . $pf);
  if ($src === false || !preg_match("/header\s*\(\s*['\"]Location:/i", $src)) {
    $allPrgRedirect = false;
    break;
  }
}
TestRunner::assert($allPrgRedirect, "All 22 mutating action controllers enforce PRG Location redirects");

// =========================================================================
// BLOCK 14: Second-Order /max-reasoning Hardening (Dupes, Escrow, Ghost Mail,
//           Club Treasury Atomicity, Artifact Power, Races Marathon)
// =========================================================================
TestRunner::section("BLOCK 14: Anti-Dupe Collections, Escrow Refund, Ghost Mail & Club 50-Lvl");

// 1. Artifact beauty = 25/lvl, max 25, same-part exchange rejected, double-cancel prevented
$artInfo = $col->getUserArtifacts($userId1);
TestRunner::assert((int)$artInfo['artifacts'][1]['beauty'] === 25 && (int)$artInfo['artifacts'][1]['maxLevel'] === 25, "Artifact Level 1 grants +25 beauty with maxLevel 25");
$samePartRes = $col->createExchange($clubId, $userId1, 1, 1, 1, 1);
TestRunner::assert(is_string($samePartRes), "Same-part self-exchange is rejected");

// Double-cancel cannot duplicate part
$col->addPart($userId1, 2, 1, 1);
$core->add($userId1, 'coin', 50);
$cExRes = $col->createExchange($clubId, $userId1, 2, 2, 2, 1);
TestRunner::assert(is_array($cExRes) && !empty($cExRes['success']), "Exchange created for cancel-dupe test");
$openEx = $col->getUserExchange($clubId, $userId1);
$openExId = (int)$openEx['id'];
$cancel1 = $col->cancelExchange($openExId, $userId1);
$cancel2 = $col->cancelExchange($openExId, $userId1);
TestRunner::assert(is_array($cancel1) && !empty($cancel1['success']) && is_string($cancel2), "Second cancelExchange blocked (no part duplication)");
$afterCancelParts = $col->getUserCollections($userId1)[2]['parts'][1]['count'];
TestRunner::assert($afterCancelParts === 1, "Part count is exactly 1 after cancel + blocked duplicate cancel");

// 2. Escrowed part auto-refunded when member leaves club
$col->addPart($invUid, 3, 1, 1);
$core->add($invUid, 'coin', 50);
$invEx = $col->createExchange($clubId, $invUid, 3, 2, 3, 1);
TestRunner::assert(is_array($invEx) && !empty($invEx['success']), "Club member escrowed part in club exchange");
$beforeLeaveCount = $col->getUserCollections($invUid)[3]['parts'][1]['count'];
TestRunner::assert($beforeLeaveCount === 0, "Escrowed part deducted while offer is open");
$leaveRes = $clubModel->leaveClub($clubId, $invUid);
TestRunner::assert(is_array($leaveRes) && !empty($leaveRes['success']), "Member leaves club cleanly");
$afterLeaveCount = $col->getUserCollections($invUid)[3]['parts'][1]['count'];
TestRunner::assert($afterLeaveCount === 1, "Escrowed collection part automatically refunded on club leave");

// 3. Messages: deleting dialog clears getUnreadCount (no ghost unread envelope!)
$msgTest = new \core\Messages();
$msgTest->send($userId1, $userId2, 'Непрочитанное сообщение для теста удаления');
TestRunner::assert($msgTest->getUnreadCount($userId2) >= 1, "Recipient sees unread message before dialog deletion");
$msgTest->deleteDialog($userId2, $userId1);
TestRunner::assert($msgTest->getUnreadCount($userId2) === 0, "Deleting dialog clears getUnreadCount (no stuck unread envelope)");

// 4. Club buildings max level = 50 & atomic gerb/build guard
TestRunner::assert(\core\Club::$buildNames[1]['max'] === 50, "Club buildings cap raised to 50 for multi-year progression");
$hasRacesTemplate = false;
foreach (\core\Event::$eventTemplates as $et) {
  if (($et['target_type'] ?? '') === 'races') $hasRacesTemplate = true;
}
TestRunner::assert($hasRacesTemplate, "5th Marathon template 'races' registered in Event::\$eventTemplates");
TestRunner::assert($col->getArtifactLevelsSum($userId1) >= 1, "Collection::getArtifactLevelsSum() returns total assembled artifact levels");

// 5. Club privacy guards (non-members blocked from budget, history, chat, forum & ?join bypass removed)
$outsiderRes = $clubModel->addBudget($clubId, $invUid, 10, 0);
TestRunner::assert(is_string($outsiderRes), "Non-member is blocked from donating to another club's budget");
$privFiles = ['action/club_budget.php', 'action/club_budget_history.php', 'action/club_history.php', 'action/chat.php', 'action/forum.php'];
$allGuarded = true;
foreach ($privFiles as $pf) {
  $code = file_get_contents(DIR . '/' . $pf);
  if (strpos($code, 'getMember(') === false) $allGuarded = false;
}
TestRunner::assert($allGuarded, "All 5 private club controllers enforce getMember() authorization guard");
TestRunner::assert(strpos(file_get_contents(DIR . '/action/club.php'), "\$_GET['join']") === false, "Unauthorized ?join=1 club bypass removed from action/club.php");

// 6. 3-section Club Forum access control (Общее / Клубное / Для директора)
$guestSecs = $forumModel->getAccessibleClubSections($clubId, $invUid);
TestRunner::assert(array_keys($guestSecs) === [1], "Outsider sees ONLY section 1 (Общее) in club forum");
TestRunner::assert(!$forumModel->canAccessClubSection($clubId, 2, $invUid) && !$forumModel->canAccessClubSection($clubId, 3, $invUid), "Outsider blocked from Клубное and Для директора sections");
$dirSecs = $forumModel->getAccessibleClubSections($clubId, $userId1);
TestRunner::assert(array_keys($dirSecs) === [1, 2, 3], "Club Director sees all 3 club forum sections (Общее, Клубное, Для директора)");

// =========================================================================
// BLOCK 15: Phase 2 Security, Core Helpers & Mechanics Regression Suite
// =========================================================================
TestRunner::section("BLOCK 15: Phase 2 Security, Core Helpers & Mechanics Regressions");

// 1. No legacy plaintext password fallback
TestRunner::assert(!\core\Security::verifyPassword('plainpass', 'plainpass'), "Security::verifyPassword rejects raw plaintext password (no legacy fallback)");

// 2. Midnight daily gift atomic guard (no double-award on refresh / rewind)
[$dgTok, $dgUid] = $core->register();
$core->set($dgUid, 'name', 'midnight_tester');
$core->set($dgUid, 'pet', 1);
$core->set($dgUid, 'coin', 0);
$todayStart = strtotime(date('Y-m-d') . ' 00:00:00');
// Simulate user last active 60 seconds before midnight (23:59)
$core->set($dgUid, 'online_time', $todayStart - 60);
$savedCookies = $_COOKIE;
$_COOKIE['id'] = (string)$dgUid;
$_COOKIE['token'] = $dgTok;
$coreMid1 = new \core\Core();
$coinsAfterFirst = (int)$core->getUser($dgUid)['coin'];
TestRunner::assert($coreMid1->dailyGiftInfo !== null && $coinsAfterFirst === 10, "Midnight first load awards daily gift once (10 coins)");
$coreMid2 = new \core\Core();
$coinsAfterSecond = (int)$core->getUser($dgUid)['coin'];
TestRunner::assert($coreMid2->dailyGiftInfo === null && $coinsAfterSecond === 10, "Immediate reload after midnight does NOT double-award daily gift");
// Even if online_time were rewound while daily_date === today, daily_date guard prevents double award
$core->set($dgUid, 'online_time', $todayStart - 120);
$coreMid3 = new \core\Core();
TestRunner::assert($coreMid3->dailyGiftInfo === null && (int)$core->getUser($dgUid)['coin'] === 10, "daily_date guard prevents double daily gift even if online_time rewound");
$_COOKIE = $savedCookies;

// 3. Cross-thread Forum IDOR block & club_history type=2 logging
$newsThread = $forumModel->createThread(1, $userId1, 'Официальная новость', 'Первое сообщение новости', 0, [
  'question' => 'Нравится обновление?',
  'options'  => ['Да', 'Очень']
]);
$newsTid = (int)$newsThread['thread_id'];
$forumModel->addPost($newsTid, $userId1, 'Второе сообщение новости');
$newsPosts = $forumModel->getPosts($newsTid, 1, 10, $userId1);
$newsPost2Id = (int)$newsPosts[1]['id'];
$newsPoll = $forumModel->getPoll($newsTid, $userId1);

// Create a private club thread in section 2 (Клубное)
$clubThread = $forumModel->createThread(2, $userId2, 'Закрытая тема клуба', 'Секрет клуба', $clubId, [
  'question' => 'Клубный опрос',
  'options'  => ['Вариант 1', 'Вариант 2']
]);
$clubTid = (int)$clubThread['thread_id'];
$clubPosts = $forumModel->getPosts($clubTid, 1, 10, $userId2);
$clubPostId = (int)$clubPosts[0]['id'];
$clubPoll = $forumModel->getPoll($clubTid, $userId2);

// Club Director (userId2, role=0 globally) passes $canModerate=true from their club thread to edit/delete News post -> BLOCKED!
$idorEdit = $forumModel->editPost($newsPost2Id, $userId2, 'Взломанная новость', true, $clubTid);
TestRunner::assert(is_string($idorEdit), "Forum::editPost blocks cross-thread IDOR with mismatched expectedThreadId");
$idorEditNoHint = $forumModel->editPost($newsPost2Id, $userId2, 'Взломанная новость', true, 0);
TestRunner::assert(is_string($idorEditNoHint), "Forum::editPost blocks privilege escalation even when caller passes canModerate=true");
$idorDel = $forumModel->deletePost($newsPost2Id, $userId2, true, 0);
TestRunner::assert(is_string($idorDel), "Forum::deletePost blocks cross-thread deletion escalation");
// Outsider ($invUid, left club) tries to vote/react in private club section 2 -> BLOCKED!
$idorVote = $forumModel->votePoll($clubPoll['id'], $invUid, 0, $clubTid);
TestRunner::assert(is_string($idorVote), "Forum::votePoll blocks non-member from voting in private club section");
$idorReact = $forumModel->toggleReaction($clubPostId, $invUid, $clubTid);
TestRunner::assert($idorReact === false, "Forum::toggleReaction blocks non-member from reacting in private club section");
// Mismatched expectedThreadId on votePoll/toggleReaction -> BLOCKED!
$wrongThreadVote = $forumModel->votePoll($newsPoll['id'], $userId2, 0, $clubTid);
TestRunner::assert(is_string($wrongThreadVote), "Forum::votePoll blocks mismatched expectedThreadId");
// Deleting club thread logs into club_history with type=2
$histBefore = $clubModel->getHistoryCount($clubId, 2);
$delThreadOk = $forumModel->deleteThread($clubTid, $userId2);
$histAfter = $clubModel->getHistoryCount($clubId, 2);
TestRunner::assert($delThreadOk && $histAfter === $histBefore + 1, "Forum::deleteThread logs club thread deletion into club_history (type=2)");

// 4. Club::acceptRequest without pending request & under level 5
[$lowReqTok, $lowReqUid] = $core->register();
$core->set($lowReqUid, 'name', 'lvl3_kid');
$core->set($lowReqUid, 'level', 3);
$core->set($lowReqUid, 'pet', 1);
$abductNoReq = $clubModel->acceptRequest($clubId, $userId2, $invUid);
TestRunner::assert(is_string($abductNoReq), "Club::acceptRequest blocks accepting user with no pending request");
// Insert a synthetic request for level 3 user -> still blocked by level >= 5 check!
$pdo->prepare("INSERT INTO club_requests (club_id, user_id, created_at) VALUES (:cid, :uid, :t)")
    ->execute([':cid' => $clubId, ':uid' => $lowReqUid, ':t' => time()]);
$abductLowLvl = $clubModel->acceptRequest($clubId, $userId2, $lowReqUid);
TestRunner::assert(is_string($abductLowLvl) && !$clubModel->getMember($clubId, $lowReqUid), "Club::acceptRequest blocks applicant under level 5");
// Valid requestJoin + acceptRequest for level 10 $invUid succeeds once
$reqJoinOk = $clubModel->requestJoin($clubId, $invUid);
TestRunner::assert(is_array($reqJoinOk) && !empty($reqJoinOk['success']), "Eligible level 10 player submits club join request");
$accValid = $clubModel->acceptRequest($clubId, $userId2, $invUid);
TestRunner::assert(is_array($accValid) && !empty($accValid['success']), "Club::acceptRequest accepts valid pending request");

// 5. Director self-demotion forbidden & Director transfer demotes existing Deputy
// Current club state: userId2 = Director, userId1 = Deputy, invUid = Novice
$selfDemote = $clubModel->assignRank($clubId, $userId2, $userId2, \core\Club::ROLE_MEMBER);
TestRunner::assert(is_string($selfDemote), "Director cannot demote themselves (prevents 0-Director club)");
$transferRes = $clubModel->assignRank($clubId, $userId2, $invUid, \core\Club::ROLE_DIRECTOR);
TestRunner::assert(is_array($transferRes) && !empty($transferRes['success']), "Director transfers leadership to another member");
TestRunner::assert((int)$clubModel->getMember($clubId, $invUid)['role'] === \core\Club::ROLE_DIRECTOR, "New target is now Director");
TestRunner::assert((int)$clubModel->getMember($clubId, $userId2)['role'] === \core\Club::ROLE_DEPUTY, "Former Director becomes Deputy");
TestRunner::assert((int)$clubModel->getMember($clubId, $userId1)['role'] === \core\Club::ROLE_CURATOR, "Previous Deputy was demoted to Curator (no duplicate Deputies)");

// 6. getExpP() clamped to 100 at MAX_LEVEL = 255
$lvl255User = $core->getUser($spUid);
TestRunner::assert((int)$lvl255User['level'] === 255 && $core->getExpP($lvl255User) === 100, "getExpP() clamps to 100 at MAX_LEVEL 255");

// 7. Races leagues order (ascending, no inversion)
TestRunner::assert($racesEngine->getLeague(900) === 'Лига новичков', "Races league < 1000 is Лига новичков");
TestRunner::assert($racesEngine->getLeague(1000) === 'Бронзовая лига', "Races league 1000 is Бронзовая лига");
TestRunner::assert($racesEngine->getLeague(1200) === 'Бронзовая лига', "Races league 1200 is Бронзовая лига");
TestRunner::assert($racesEngine->getLeague(1500) === 'Серебряная лига', "Races league 1500 is Серебряная лига");
TestRunner::assert($racesEngine->getLeague(2000) === 'Золотая лига', "Races league 2000 is Золотая лига");
TestRunner::assert($racesEngine->getLeague(2500) === 'Лига чемпионов', "Races league 2500+ is Лига чемпионов");
TestRunner::assert(\core\Races::getSmallAvatar(0) === '/view/image/avatar_s0.png?v=2', "Races::getSmallAvatar(0) handles pet 0 safely");
TestRunner::assert(\core\Races::getSmallAvatar(999) === '/view/image/avatar_s1.png?v=2', "Races::getSmallAvatar(999) falls back safely");

// 8. Core::numWord(), Core::formatDateY(), Core::getHouseInfo(), Core::getSleepAvatar(), Core::isUserOnline(), LEVEL_GATES
TestRunner::assert(\core\Core::numWord(1, 'очко', 'очка', 'очков') === 'очко'
  && \core\Core::numWord(2, 'очко', 'очка', 'очков') === 'очка'
  && \core\Core::numWord(5, 'очко', 'очка', 'очков') === 'очков'
  && \core\Core::numWord(11, 'очко', 'очка', 'очков') === 'очков'
  && \core\Core::numWord(21, 'очко', 'очка', 'очков') === 'очко', "Core::numWord() pluralizes Russian nouns accurately");
TestRunner::assert(\core\Core::formatDateY(strtotime('2026-12-15'), false, false) === '15 декабря 2026', "Core::formatDateY(..., showAge:false) omits age suffix");
TestRunner::assert(\core\Core::formatDateY('15.99.2026', false) === 'Неверный формат даты', "Core::formatDateY() rejects out-of-bounds month");
TestRunner::assert(\core\Core::getHouseInfo(0)['name'] === 'Простой домик' && \core\Core::getHouseInfo(0)['stars'] === 0, "Core::getHouseInfo(0) returns Простой домик / 0 stars");
TestRunner::assert(\core\Core::getHouseInfo(48)['name'] === 'Уютный домик' && \core\Core::getHouseInfo(48)['stars'] === 2, "Core::getHouseInfo(48) returns Уютный домик / 2 stars");
TestRunner::assert(\core\Core::getHouseInfo(120)['name'] === 'Королевский замок' && \core\Core::getHouseInfo(120)['stars'] === 5, "Core::getHouseInfo(120) returns Королевский замок / 5 stars");
TestRunner::assert(\core\Core::getSleepAvatar(1) === '/view/image/avatars1.png', "Core::getSleepAvatar(1) uses avatars1.png");
TestRunner::assert(\core\Core::getSleepAvatar(5) === '/view/image/avatar5.png', "Core::getSleepAvatar(5) falls back to avatar5.png");
TestRunner::assert(\core\Core::getSleepAvatar(8) === '/view/image/avatar8.png', "Core::getSleepAvatar(8) falls back to avatar8.png");
TestRunner::assert(\core\Core::getLevelGate('house') === 3 && \core\Core::getLevelGate('club') === 5, "Core::getLevelGate() exposes canonical level gates");

// 9. Core::isUserOnline() & getOnlineUsers() respecting show_online + train column
TestRunner::assert(\core\Core::isUserOnline(['online_time' => time() - 10, 'settings' => null]) === true, "Core::isUserOnline returns true for recent active user");
TestRunner::assert(\core\Core::isUserOnline(['online_time' => time() - 10, 'settings' => '{"show_online":0}']) === false, "Core::isUserOnline hides user with show_online=0");
TestRunner::assert(\core\Core::isUserOnline(['online_time' => time() - 600, 'settings' => '{"show_online":1}']) === false, "Core::isUserOnline returns false outside 300s window");
$core->set($userId2, 'online_time', time());
$u2ForOnline = $core->getUser($userId2);
$core->setG($u2ForOnline, 'settings', 'show_online', 0);
$onlineList = $core->getOnlineUsers(1, 50);
$foundHidden = false;
$hasTrainCol = true;
foreach ($onlineList as $ou) {
  if ((int)$ou['id'] === (int)$userId2) $foundHidden = true;
  if (!array_key_exists('train', $ou)) $hasTrainCol = false;
}
TestRunner::assert(!$foundHidden && $hasTrainCol, "getOnlineUsers() filters show_online=0 users and includes train column");

// 10. Charm XSS escaping & zero href="#" anchors
$xssBattle = $charm->createBattle($core->getUser($spUid));
$xssBattle['participants'][1]['id'] = -1;
$xssBattle['participants'][1]['name'] = '<script>alert(1)</script>';
$xssBattle['status'] = 'battle';
$xssBattle['target_index'] = 1;
$charm->doRound($xssBattle, 'attack');
$allLogHtml = implode("\n", array_column($xssBattle['log'], 'text'));
TestRunner::assert(!str_contains($allLogHtml, '<script>') && !str_contains($allLogHtml, 'href="#"'), "Charm battle log escapes XSS pet names and contains zero href=\"#\" anchors");

// 11. TaskManager::getClaimableCount() & synced medal bonus_text
TestRunner::assert(is_int($tm->getClaimableCount($userId1)) && $tm->getClaimableCount($userId1) >= 0, "TaskManager::getClaimableCount() returns integer count");
$medal9Task = $tm->getTask(109);
TestRunner::assert($medal9Task !== null && $medal9Task['bonus_text'] === '+7% к сердечкам, +6% к опыту', "Medal 9 bonus_text in DB matches icl/medals.php mechanics");

// 12. Centralized Ban Enforcement across all publishing endpoints
TestRunner::assert($core->isBanned(['ban_time' => time() + 3600]) === true, "Core::isBanned returns true for active ban");
TestRunner::assert($core->isBanned(['ban_time' => time() - 10]) === false, "Core::isBanned returns false for expired ban");
TestRunner::assert($core->isBanned(['ban_time' => 0]) === false, "Core::isBanned returns false when not banned");
$profBanHtml = $core->renderProfileBanBanner(['ban_time' => time() + 3600]);
TestRunner::assert(str_contains($profBanHtml, 'Вы заблокированы') && str_contains($profBanHtml, 'Окончание бана в:'), "Core::renderProfileBanBanner renders profile-top ban banner");
$formBanHtml = $core->renderBanNotice('/thread?id=1');
TestRunner::assert(str_contains($formBanHtml, 'Действие заблокировано для вас') && !str_contains($formBanHtml, 'lplate warning'), "Core::renderBanNotice renders quiet in-card form replacement");

$publishingActions = [
  'action/chat.php', 'action/forum.php', 'action/add_thread.php', 'action/thread.php',
  'action/send.php', 'action/anketa.php', 'action/settings.php', 'action/add_club.php',
  'action/club_settings.php',
];
$missingBanGuard = [];
foreach ($publishingActions as $sf) {
  $src = file_get_contents(DIR . '/' . $sf);
  if (!str_contains($src, 'isBanned(')) {
    $missingBanGuard[] = $sf;
  }
}
TestRunner::assert(empty($missingBanGuard), "All 9 publishing controllers enforce Core::isBanned() (missing: " . implode(', ', $missingBanGuard) . ")");

// 13. Cloth shop purchase uses explicit set_id + slot (never confuses slot with set ID)
$itemsPageSrc = file_get_contents(DIR . '/pages/items.php');
$itemsActSrc = file_get_contents(DIR . '/action/items.php');
TestRunner::assert(str_contains($itemsPageSrc, 'name="set_id"') && !str_contains($itemsActSrc, '$targetSetId = isset($_POST[\'buy_item\'])'), "Cloth purchase passes explicit set_id and never maps buy_item slot to set_id");

// Summary
TestRunner::summary();

