<?php
/**
 * MyPet Multiplayer Interaction Simulation
 * Simulates 5 distinct active players (Alice, Bob, Charlie, Diana, Eve)
 * interacting across Club hierarchy, Treasury donations, 1-on-1 Collection Trading,
 * Snowball PvP duels, Forum discussions with filters, and Private Messaging.
 */

define('DIR', dirname(__DIR__));
require_once DIR . '/core/db.php';
require_once DIR . '/core/core.php';
require_once DIR . '/core/security.php';
require_once DIR . '/core/club.php';
require_once DIR . '/core/collection.php';
require_once DIR . '/core/charm.php';
require_once DIR . '/core/forum.php';
require_once DIR . '/core/messages.php';
require_once DIR . '/core/chat.php';

// Prepare isolated database
$simDbFile = DIR . '/tests/sim_multiplayer.sqlite';
if (file_exists($simDbFile)) {
  unlink($simDbFile);
}

$pdo = new PDO('sqlite:' . $simDbFile, null, null, [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);
$pdo->exec('PRAGMA foreign_keys = ON;');
\core\DB::initAllTables($pdo);

$prop = new ReflectionProperty(\core\DB::class, 'instance');
$prop->setAccessible(true);
$prop->setValue(null, $pdo);

$core = new \core\Core();
$clubModel = new \core\Club();
$col = new \core\Collection();
$charm = new \core\Charm();
$forum = new \core\Forum();
$msgModel = new \core\Messages();
$chat = new \core\Chat();

class MPTest {
  public static int $tests = 0;
  public static int $passed = 0;
  public static int $failed = 0;

  public static function assert(bool $cond, string $msg): void {
    self::$tests++;
    if ($cond) {
      self::$passed++;
      echo "  [OK] {$msg}\n";
    } else {
      self::$failed++;
      echo "  [ERROR] {$msg}\n";
    }
  }

  public static function header(string $title): void {
    echo "\n>>> {$title} <<<\n";
  }
}

echo "\n=================================================================\n";
echo "       MYPET MULTIPLAYER SYSTEM SIMULATION (5 PLAYERS)          \n";
echo "=================================================================\n";

// -----------------------------------------------------------------
// Step 1: Create 5 Players
// -----------------------------------------------------------------
MPTest::header("STEP 1: Registering 5 Distinct Players");

$players = [];
$names = ['Alice', 'Bob', 'Charlie', 'Diana', 'Eve'];
foreach ($names as $idx => $name) {
  [$tok, $uid] = $core->register();
  $core->set($uid, 'name', $name);
  $core->set($uid, 'password', 'PlayerPass123!');
  $core->set($uid, 'level', 15);
  $core->set($uid, 'coin', 2000);
  $core->set($uid, 'heart', 500);
  $core->set($uid, 'pet', $idx + 1);
  $players[$name] = [
    'id' => $uid,
    'token' => $tok,
    'name' => $name,
  ];
  MPTest::assert($uid > 0, "Registered {$name} with ID {$uid}");
}

// -----------------------------------------------------------------
// Step 2: Club Lifecycle & Hierarchy
// -----------------------------------------------------------------
MPTest::header("STEP 2: Club Foundation & Role Hierarchy");

// Alice founds club
$crRes = $clubModel->createClub($players['Alice']['id'], 'Созвездие', 1);
MPTest::assert(is_array($crRes) && !empty($crRes['success']), "Alice creates club 'Созвездие'");
$clubId = (int)$crRes['club_id'];

// Bob & Charlie join
$jBob = $clubModel->joinClub($clubId, $players['Bob']['id']);
MPTest::assert(is_array($jBob) && !empty($jBob['success']), "Bob joins 'Созвездие'");

$jCharlie = $clubModel->joinClub($clubId, $players['Charlie']['id']);
MPTest::assert(is_array($jCharlie) && !empty($jCharlie['success']), "Charlie joins 'Созвездие'");

// Diana & Eve join
$clubModel->joinClub($clubId, $players['Diana']['id']);
$clubModel->joinClub($clubId, $players['Eve']['id']);
$membersCount = $clubModel->getMembersCount($clubId);
MPTest::assert($membersCount === 5, "Club has all 5 members");

// Alice promotes Bob to Deputy
$pBob = $clubModel->assignRank($clubId, $players['Alice']['id'], $players['Bob']['id'], \core\Club::ROLE_DEPUTY);
MPTest::assert(is_array($pBob) && !empty($pBob['success']), "Alice promotes Bob to Deputy");

// Alice promotes Charlie to Curator
$pCharlie = $clubModel->assignRank($clubId, $players['Alice']['id'], $players['Charlie']['id'], \core\Club::ROLE_CURATOR);
MPTest::assert(is_array($pCharlie) && !empty($pCharlie['success']), "Alice promotes Charlie to Curator");

// Permission check: Curator (Charlie) attempts to rename club (requires Director)
$badRename = $clubModel->renameClub($clubId, $players['Charlie']['id'], 'ХаосКлуб');
MPTest::assert(is_string($badRename), "Curator Charlie is forbidden from renaming club");

// Alice (Director) renames club
$okRename = $clubModel->renameClub($clubId, $players['Alice']['id'], 'Галактика');
MPTest::assert(is_array($okRename) && !empty($okRename['success']), "Director Alice renames club to 'Галактика'");

// Charlie (Curator) posts daily club hint
$hintRes = $clubModel->setHint($clubId, $players['Charlie']['id'], 'Сегодня в 20:00 сбор на арене снежков!');
MPTest::assert(is_array($hintRes) && !empty($hintRes['success']), "Curator Charlie sets club hint");

// -----------------------------------------------------------------
// Step 3: Treasury Donations & Period Reset
// -----------------------------------------------------------------
MPTest::header("STEP 3: Treasury Donations & Weekly Reset");

$donBob = $clubModel->donate($clubId, $players['Bob']['id'], 500, 100);
MPTest::assert(is_array($donBob) && !empty($donBob['success']), "Bob donates 500 coins & 100 hearts to treasury");

$donCharlie = $clubModel->donate($clubId, $players['Charlie']['id'], 300, 50);
MPTest::assert(is_array($donCharlie) && !empty($donCharlie['success']), "Charlie donates 300 coins & 50 hearts to treasury");

$rankings = $clubModel->getBudgetRankings($clubId, 1, false, 1, 5);
MPTest::assert($rankings[0]['user_id'] == $players['Bob']['id'], "Bob is rank 1 in weekly coin contributions");
MPTest::assert($rankings[0]['amount'] == 500, "Bob's contribution recorded as 500");

// Director Alice resets current period stats
$resetRes = $clubModel->resetBudgetStats($clubId, $players['Alice']['id']);
MPTest::assert(is_array($resetRes) && !empty($resetRes['success']), "Alice resets period stats");

$newRankings = $clubModel->getBudgetRankings($clubId, 1, false, 1, 5);
MPTest::assert((int)$newRankings[0]['amount'] === 0, "Period stats are reset to 0");

$allTimeRankings = $clubModel->getBudgetRankings($clubId, 1, true, 1, 5);
MPTest::assert((int)$allTimeRankings[0]['amount'] === 500, "All-time stats preserve Bob's 500 contribution");

// -----------------------------------------------------------------
// Step 4: 1-on-1 Collection Trading
// -----------------------------------------------------------------
MPTest::header("STEP 4: 1-on-1 Collection Trading Between Diana & Eve");

// Diana gets Shell Collection Part 1
$col->addPart($players['Diana']['id'], 2, 1, 2);
// Eve gets Shell Collection Part 3
$col->addPart($players['Eve']['id'], 2, 3, 2);

// Diana posts trade offer: giving Part 1, wanting Part 3
$tradeOffer = $col->createExchange($clubId, $players['Diana']['id'], 2, 3, 2, 1);
MPTest::assert(is_array($tradeOffer) && !empty($tradeOffer['success']), "Diana posts trade offer (giving Part 1 for Part 3)");

$exList = $col->getClubExchanges($clubId);
MPTest::assert(count($exList) >= 1, "Trade offer appears on club exchange board");
$exId = (int)$exList[0]['id'];

// Eve accepts trade
$accRes = $col->acceptExchange($exId, $players['Eve']['id']);
MPTest::assert(is_array($accRes) && !empty($accRes['success']), "Eve accepts trade offer");

// Verify Diana has Part 3 and Eve has Part 1
$dianaCols = $col->getUserCollections($players['Diana']['id']);
$eveCols = $col->getUserCollections($players['Eve']['id']);
MPTest::assert($dianaCols[2]['parts'][3]['count'] >= 1, "Diana successfully received Part 3");
MPTest::assert($eveCols[2]['parts'][1]['count'] >= 1, "Eve successfully received Part 1");

// -----------------------------------------------------------------
// Step 5: Snowball PvP Arena Duel
// -----------------------------------------------------------------
MPTest::header("STEP 5: Snowball PvP Arena Duel (Bob vs Opponents)");

$bobBattle = $charm->createBattle($core->getUser($players['Bob']['id']));
MPTest::assert(!empty($bobBattle['participants']), "Bob enters Charm snowball battle");
$bobBattle['status'] = 'battle';

$charm->doRound($bobBattle, 'attack');
MPTest::assert(!empty($bobBattle['log']), "Bob throws snowball, combat event recorded");

$charm->doRound($bobBattle, 'dodge');
MPTest::assert(count($bobBattle['log']) >= 2, "Bob activates dodge shield");

// -----------------------------------------------------------------
// Step 6: Forum Topics, Replies & Filters
// -----------------------------------------------------------------
MPTest::header("STEP 6: Club Forum & Filter System");

// Alice creates topic
$thRes = $forum->createThread(0, $players['Alice']['id'], 'Правила клуба Галактика', 'Приветствуем всех новичков!', $clubId);
MPTest::assert(is_array($thRes) && !empty($thRes['success']), "Alice creates club thread");
$thId = (int)$thRes['thread_id'];

// Bob & Charlie reply
$r1 = $forum->addPost($thId, $players['Bob']['id'], 'Правила прочитаны, согласен!');
MPTest::assert(is_array($r1) && !empty($r1['success']), "Bob posts reply");

$r2 = $forum->addPost($thId, $players['Charlie']['id'], 'Отличный клуб, всем удачи в битвах :)');
MPTest::assert(is_array($r2) && !empty($r2['success']), "Charlie posts reply");

// Diana tests forum filter 'active' (with replies)
$activeThreads = $forum->getThreads(0, 1, 10, $clubId, 'active');
MPTest::assert(!empty($activeThreads), "Filter 'active' correctly returns thread with replies");
MPTest::assert((int)$activeThreads[0]['posts_count'] === 3, "Thread has 3 posts (initial + 2 replies)");

// Filter 'my'
$myThreads = $forum->getThreads(0, 1, 10, $clubId, 'my', $players['Alice']['id']);
MPTest::assert(!empty($myThreads) && $myThreads[0]['author_id'] == $players['Alice']['id'], "Filter 'my' returns Alice's topic");

// -----------------------------------------------------------------
// Step 7: Private Messages & Global Chat
// -----------------------------------------------------------------
MPTest::header("STEP 7: Private Messages & Global Chat");

$msgRes = $msgModel->send($players['Eve']['id'], $players['Diana']['id'], 'Спасибо за обмен ракушками!');
MPTest::assert($msgRes === false, "Eve sends private message to Diana without error");

$chats = $msgModel->getChats($players['Diana']['id']);
MPTest::assert(!empty($chats), "Diana sees dialog from Eve in chats list");

$conversation = $msgModel->getMessages($players['Diana']['id'], $players['Eve']['id']);
MPTest::assert(!empty($conversation), "Diana reads message content in dialog");

$chatRes = $chat->send($players['Bob']['id'], 'Всем привет в общем чате MyPet!');
MPTest::assert($chatRes === false, "Bob posts in public chat");

echo "\n=================================================================\n";
echo "MULTIPLAYER SIMULATION RESULTS: " . MPTest::$passed . " Passed, " . MPTest::$failed . " Failed\n";
if (MPTest::$failed === 0) {
  echo "ALL MULTIPLAYER INTERACTIONS VERIFIED WITH 100% SUCCESS!\n";
}
echo "=================================================================\n\n";
