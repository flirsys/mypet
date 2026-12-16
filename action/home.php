<?php
  $id = (int)$core->user['id'];

  // Pull one-shot flash notifications from previous PRG action
  $homeFlash = \core\Core::getFlash('home');
  if (is_array($homeFlash)) {
    if (!empty($homeFlash['act']))         $act = $homeFlash['act'];
    if (!empty($homeFlash['new_level']))   $new_level = $homeFlash['new_level'];
    if (!empty($homeFlash['error_sleep'])) $error_sleep = $homeFlash['error_sleep'];
  }

  include DIR . '/icl/medals.php';
  $boost_exp = 0;
  $boost_heart = 0;
  $tm = new \core\TaskManager();
  $claimedMedals = $tm->getClaimedMedalIds($id);
  if (empty($claimedMedals)) {
    $my_medal = (int)$core->getG($core->user, 'shop', 'medal');
    for ($i = 1; $i <= $my_medal; $i++) {
      $claimedMedals[] = $i;
    }
  }
  foreach ($claimedMedals as $mId) {
    if (isset($medal_list[$mId])) {
      $boost_heart += $medal_list[$mId]['heart'];
      $boost_exp += $medal_list[$mId]['exp'];
    }
  }

  $clubModel = new \core\Club();
  $myClub = $clubModel->getUserClub($id);
  if ($myClub) {
    $clubBonuses = $clubModel->getClubBonuses((int)$myClub['id']);
    $boost_exp += ($clubBonuses['personal_exp'] ?? 0);
    $boost_heart += ($clubBonuses['level_hearts'] ?? 0);
  }

  $g_acts = $core->getAllG($core->user, 'acts') ?: [];
  $g_time = $core->getAllG($core->user, 'acts_time') ?: [];
  $g_shop = $core->getAllG($core->user, 'shop') ?: [];

  //              (all_acts)
  //0 - acts, 1 - a_acts,    2 - time, 3 - text_time
  $food = [
    0 => (int)($g_acts['food'] ?? 0),
    1 => (int)($g_acts['a_food'] ?? 0),
    2 => (int)($g_time['food'] ?? 0),
  ];

  $play = [
    0 => (int)($g_acts['play'] ?? 0),
    1 => (int)($g_acts['a_play'] ?? 0),
    2 => (int)($g_time['play'] ?? 0),
  ];

  $cup = [
    0 => (int)($g_acts['cup'] ?? 0),
    1 => (int)($g_acts['a_cup'] ?? 0),
    2 => (int)($g_time['cup'] ?? 0),
  ];

  include DIR . '/icl/food.php';
  $u_food = (int)($g_shop['food'] ?? 1);
  $my_food = $food_list[$u_food] ?? $food_list[1];
  include DIR . '/icl/play.php';
  $u_play = (int)($g_shop['play'] ?? 1);
  $my_play = $play_list[$u_play] ?? $play_list[1];
  include DIR . '/icl/cups.php';
  $my_cup = (int)($g_shop['cup'] ?? 0);
  $new_cup = $cup_list[min(33, $my_cup + 1)];

  $show = new core\Show();
  $me_show = $show->getUser($id);

  // Reset expired timers
  if (!function_exists('resetTime')) {
    function resetTime(&$g) {
      $g[0] = 0;
      if ($g[1] >= 3) {
        $g[3] = 0;
        $g[1] = 0;
      }
      $g[2] = 0;
    }
  }
  $timersChanged = false;
  if ($food[2] != 0 && $food[2] <= time()) { resetTime($food); $timersChanged = true; }
  if ($play[2] != 0 && $play[2] <= time()) { resetTime($play); $timersChanged = true; }
  if ($cup[2] != 0 && $cup[2] <= time()) {
    if ($cup[1] >= 3) {
      $show->set($id, 'rating', 0);
    }
    resetTime($cup);
    $timersChanged = true;
  }

  // Helper to merge food/play/cup safely WITHOUT wiping streak, daily_*, glade, travel_* keys!
  $persistHomeActs = function () use ($core, $id, &$food, &$play, &$cup): void {
    $latestActs = $core->getAllG($core->user, 'acts') ?: [];
    $latestTime = $core->getAllG($core->user, 'acts_time') ?: [];

    $latestActs['food']   = $food[0];
    $latestActs['play']   = $play[0];
    $latestActs['cup']    = $cup[0];
    $latestActs['a_food'] = $food[1];
    $latestActs['a_play'] = $play[1];
    $latestActs['a_cup']  = $cup[1];

    $latestTime['food'] = $food[2];
    $latestTime['play'] = $play[2];
    $latestTime['cup']  = $cup[2];

    $actsJson = json_encode($latestActs);
    $timeJson = json_encode($latestTime);
    $core->saveG($id, ['acts' => $actsJson, 'acts_time' => $timeJson]);
    $core->user['acts'] = $actsJson;
    $core->user['acts_time'] = $timeJson;
  };

  if (!function_exists('doAct')) {
    function doAct($core, $act, &$g) {
      $core->add($core->user['id'], 'exp', $act[1]);
      $core->add($core->user['id'], 'heart', $act[0]);
      $g[0]++;
      if ($g[0] >= 5) {
        $g[1]++;
        $time = $g[1] >= 3 ? time() + 3600 : time() + 90;
        $g[2] = $time;
        $g[0] = 0;
      }
    }
  }

  // Handle Feed / Play (PRG: never leave /?food or /?play in URL!)
  if (isset($_GET['food']) || isset($_GET['play'])) {
    $all_level = $core->getHouseLevel($g_shop);
    $stars = max(0, floor(($all_level / 120) * 10));
    $bonus_house = floor($stars / 2) * 5;
    $flashPayload = [];

    if (isset($_GET['food']) && $food[2] <= time()) {
      $stat = $core->getFoodStats($u_food);
      $act_exp = $stat['exp'] + round($stat['exp'] * ($boost_exp / 100));
      $act_exp += round($act_exp * ($bonus_house / 100));
      $act_hrt = $stat['heart'] + round($stat['heart'] * ($boost_heart / 100));
      $p_t = (int)$core->user['premium_time'];
      if ($p_t != 0 && $p_t > time()) {
        $act_exp += round($act_exp * 0.8);
        $act_hrt += round($act_hrt * 0.5);
      }
      $actData = [(int)$act_hrt, (int)$act_exp];
      doAct($core, $actData, $food);
      $core->recordActivity($core->user, 'feed', 1);
      \core\Event::addScore($id, 'care', 1);
      $persistHomeActs();
      $flashPayload['act'] = $actData;
    } elseif (isset($_GET['play']) && $play[2] <= time()) {
      $stat = $core->getPlayStats($u_play);
      $act_exp = $stat['exp'] + round($stat['exp'] * ($boost_exp / 100));
      $act_exp += round($act_exp * ($bonus_house / 100));
      $act_hrt = $stat['heart'] + round($stat['heart'] * ($boost_heart / 100));
      $p_t = (int)$core->user['premium_time'];
      if ($p_t != 0 && $p_t > time()) {
        $act_exp += round($act_exp * 0.8);
        $act_hrt += round($act_hrt * 0.5);
      }
      $actData = [(int)$act_hrt, (int)$act_exp];
      doAct($core, $actData, $play);
      $core->recordActivity($core->user, 'play', 1);
      \core\Event::addScore($id, 'care', 1);
      $persistHomeActs();
      $flashPayload['act'] = $actData;
    } elseif ($timersChanged) {
      $persistHomeActs();
    }

    if (!empty($core->lastLevelUp['leveled'])) {
      $flashPayload['new_level'] = [(int)$core->lastLevelUp['coins'], (int)$core->lastLevelUp['hearts']];
    }
    if (!empty($flashPayload)) {
      \core\Core::setFlash('home', $flashPayload);
    }
    header('Location: /');
    exit;
  }

  // Format timers
  if (!function_exists('fTime')) {
    function fTime($time) {
      $diff = $time - time();
      if ($diff > 0) {
        $time_min = floor($diff / 60);
        $time_sec = $diff % 60;
        $text = 'Отдых ';
        if ($time_min > 0) $text .= $time_min . 'м<br>';
        if ($time_sec > 0) $text .= $time_sec . 'с';
        return [$text, $diff];
      }
      return false;
    }
  }
  if ($food[2] != 0) $food[3] = fTime($food[2]);
  if ($play[2] != 0) $play[3] = fTime($play[2]);
  if ($cup[2] != 0)  $cup[3]  = fTime($cup[2]);

  if (isset($food[3][1]) && isset($play[3][1]) && isset($cup[3][1])) {
    $diff_min = min([$food[3][1], $play[3][1], $cup[3][1]]);
    $min_time_min = floor($diff_min / 60);
    $min_time_sec = $diff_min % 60;
    $text_m = '';
    if ($min_time_min > 0) $text_m .= $min_time_min . 'м ';
    if ($min_time_sec > 0) $text_m .= $min_time_sec . 'с';

    $active_timers = [$food[3][1], $play[3][1], $cup[3][1]];
    $diff_avg = round(array_sum($active_timers) / count($active_timers));

    $p_sleep = round(max(1, ($diff_avg / 150) * ($core->user['level'] * 0.2)));
    $p_t = (int)$core->user['premium_time'];
    if ($p_t != 0 && $p_t > time()) {
      $p_sleep -= round($p_sleep * 0.15);
    }
    $sleep = ($diff_avg < 60 * 5) ? ['heart', 5] : ['coin', max(1, (int)$p_sleep)];
  }

  // Handle Wakeup with atomic spend + PRG
  if (isset($_GET['wakeup'])) {
    if (isset($sleep)) {
      $skip_sleep = false;
      if ($sleep[0] === 'heart') {
        if ($core->spend($id, 'heart', (int)$sleep[1])) {
          $skip_sleep = true;
        } else {
          \core\Core::setFlash('home', ['error_sleep' => max(1, (int)$sleep[1] - (int)$core->user['heart'])]);
        }
      } elseif ($sleep[0] === 'coin') {
        if ($core->spend($id, 'coin', (int)$sleep[1])) {
          $skip_sleep = true;
          $food[1] = 0;
          $play[1] = 0;
          $cup[1]  = 0;
        } else {
          \core\Core::setFlash('home', ['error_sleep' => max(1, (int)$sleep[1] - (int)$core->user['coin'])]);
        }
      }
      if ($skip_sleep) {
        if ((int)$core->user['travel_time'] > time()) {
          $core->set($id, 'travel_time', max(time(), (int)$core->user['travel_time'] - max(0, $food[2] - time())));
        }
        $food[2] = 0;
        $play[2] = 0;
        $cup[2]  = 0;
        $food[0] = 0;
        $play[0] = 0;
        $cup[0]  = 0;
        $persistHomeActs();
      }
    }
    header('Location: /');
    exit;
  }

  if ($timersChanged) {
    $persistHomeActs();
  }

  $act_food_p = (int)floor(($food[0] / 5) * 100);
  $act_play_p = (int)floor(($play[0] / 5) * 100);

  // Live '+' availability badges & concise right-side status labels for Home menu
  $jewelsReady = false;
  $gardenReady = false;
  $totalJewelsLvl = 0;
  $totalGardenLvl = 0;
  for ($k = 1; $k <= 6; $k++) {
    $totalJewelsLvl += (int)($g_shop['j' . $k] ?? 0);
    $totalGardenLvl += (int)($g_shop['f' . $k] ?? 0);
    if ((int)($g_shop['j' . $k . 'p'] ?? 0) >= 5) $jewelsReady = true;
    if ((int)($g_shop['f' . $k . 'p'] ?? 0) >= 5) $gardenReady = true;
  }

  $travelTime = (int)($core->user['travel_time'] ?? 0);
  $travelReady = ($travelTime === 0 || $travelTime <= time());
  if ($travelTime > time()) {
    $tDiff = $travelTime - time();
    $tH = (int)floor($tDiff / 3600);
    $tM = (int)floor(($tDiff % 3600) / 60);
    $travelLabel = ($tH > 0 ? $tH . 'ч ' : '') . max(1, $tM) . 'м';
  } elseif ($travelTime > 0) {
    $travelLabel = 'Забрать!';
  } else {
    $travelLabel = 'Свободно';
  }

  $gladeCd = (int)($g_time['glade'] ?? 0);
  $gladeReady = ($gladeCd <= time());
  $gladeUsed = $gladeReady ? (int)($g_acts['glade'] ?? 0) : 5;
  if ($gladeCd > time()) {
    $gDiff = $gladeCd - time();
    $gladeLabel = 'Отдых ' . max(1, (int)ceil($gDiff / 60)) . 'м';
  } else {
    $gladeLabel = max(0, 5 - $gladeUsed) . '/5';
  }

  $charmReady = false;
  $charmRating = 1000;
  if ((int)$core->user['level'] >= 2) {
    $chM = new \core\Charm();
    $chD = $chM->getUserCharm($id);
    $charmRating = (int)($chD['rating'] ?? 1000);
    $charmReady = ((int)($chD['games_today'] ?? 0) >= 2 && (int)($chD['reward_claimed'] ?? 0) === 0);
  }

  $racesReady = false;
  $racesRating = 1000;
  if ((int)$core->user['level'] >= 7) {
    $rcM = new \core\Races();
    $rcD = $rcM->getUserRaces($id);
    $racesRating = (int)($rcD['rating'] ?? 1000);
    $racesReady = ((int)($rcD['wins_today'] ?? 0) >= 2 && (int)($rcD['reward_claimed'] ?? 0) === 0);
  }

  $g_train = $core->getAllG($core->user, 'train') ?: [];
  $homeGlamour = (int)($g_train['cloth'] ?? 0) + (int)($g_train['accessory'] ?? 0) + (int)($g_train['style'] ?? 0) + (int)($g_train['glade'] ?? 0);
  $homeAssiLvl = (int)($g_shop['a1'] ?? 0) + (int)($g_shop['a2'] ?? 0) + (int)($g_shop['a3'] ?? 0);
  $homeHouseStars = round(max(0, floor(($core->getHouseLevel($g_shop) / 120) * 10)) / 2, 1);

  $claimableTasksCount = $tm->getClaimableCount($id);
  $collModelHome = new \core\Collection();
  $canAssembleCollections = false;
  foreach ($collModelHome->getUserCollections($id) as $cItem) {
    if (!empty($cItem['canAssemble'])) {
      $canAssembleCollections = true;
      break;
    }
  }

  $plusFlags = [
    'charm'       => $charmReady,
    'races'       => $racesReady,
    'glade'       => $gladeReady,
    'travel'      => $travelReady,
    'jewels'      => $jewelsReady,
    'garden'      => $gardenReady,
    'tasks'       => $claimableTasksCount > 0,
    'collections' => $canAssembleCollections,
  ];

  $menuMeta = [
    'charm'  => $charmReady ? 'Награда!' : (string)$charmRating,
    'races'  => $racesReady ? 'Награда!' : (string)$racesRating,
    'glade'  => $gladeReady ? ('Попыток: ' . $gladeLabel) : $gladeLabel,
    'travel' => $travelLabel,
    'train'  => (string)$homeGlamour,
    'assi'   => 'Ур. ' . $homeAssiLvl,
    'jewels' => $jewelsReady ? 'Собрать!' : ('Ур. ' . $totalJewelsLvl),
    'house'  => $homeHouseStars . ' из 5',
    'garden' => $gardenReady ? 'Посадить!' : ('Ур. ' . $totalGardenLvl),
  ];
