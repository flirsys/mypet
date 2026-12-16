<?php
$racesModel = new \core\Races();
$myId = (int)($core->user['id'] ?? 0);

if ($myId <= 0) {
  header('Location: /');
  exit;
}
if ((int)($core->user['level'] ?? 1) < 7) {
  $_SESSION['flash_err'] = 'Скачки доступны с 7 уровня.';
  header('Location: /');
  exit;
}

// Verify session race belongs to current logged-in user (prevents cross-account session hijack)
if (isset($_SESSION['race_session'])) {
  $raceOwnerId = (int)($_SESSION['race_session']['participants'][0]['id'] ?? 0);
  if ($raceOwnerId !== $myId) {
    unset($_SESSION['race_session']);
  }
}

$page_title = 'Скачки';
$raceFlash = \core\Core::getFlash('races');
$raceNotice = is_array($raceFlash) ? ($raceFlash['notice'] ?? null) : null;
$raceError = is_array($raceFlash) ? ($raceFlash['error'] ?? null) : null;
$showHelp = isset($_GET['help']);
$playerBeauty = max(15, (int)($core->user['beauty'] ?? 50));
$gTrain = $core->getAllG($core->user, 'train') ?: [];
$playerAgility = \core\Core::getAgilityBonuses((int)($gTrain['glade'] ?? 0));

if (isset($_GET['claim_reward'])) {
  $res = $racesModel->claimDailyReward($myId);
  if (is_array($res) && !empty($res['success'])) {
    \core\Core::setFlash('races', ['notice' => 'Награда за ежедневное задание скачек получена!']);
  } else {
    \core\Core::setFlash('races', ['error' => is_string($res) ? $res : 'Не удалось получить награду.']);
  }
  header('Location: /races');
  exit;
}

// Out queue action (blocked during active race to prevent rating-dodge exploit)
if (isset($_GET['out_queue'])) {
  $curR = $_SESSION['race_session'] ?? null;
  if ($curR === null || !empty($curR['ended']) || ($curR['status'] ?? '') !== 'race') {
    unset($_SESSION['race_session']);
  }
  header('Location: /races');
  exit;
}

if (isset($_GET['in_queue'])) {
  if (!isset($_SESSION['race_session']) || !empty($_SESSION['race_session']['ended'])) {
    $_SESSION['race_session'] = $racesModel->createRace($core->user);
  }
  header('Location: /races?r=' . mt_rand(100, 999));
  exit;
}

$race = $_SESSION['race_session'] ?? null;
$state = 'lobby'; // 'lobby', 'starting', 'race', 'finished'

if ($race !== null) {
  if (!empty($race['ended']) || ($race['status'] ?? '') === 'finished') {
    $state = 'finished';
  } elseif (($race['status'] ?? '') === 'starting') {
    if (time() >= (int)($race['start_time'] ?? 0)) {
      $_SESSION['race_session']['status'] = 'race';
      $_SESSION['race_session']['race_started_at'] = time();
      $race = $_SESSION['race_session'];
      $state = 'race';
    } else {
      $state = 'starting';
    }
  } else {
    if (isset($_GET['go']) || isset($_GET['sprint'])) {
      $racesModel->doTurn($_SESSION['race_session'], 'sprint');
      header('Location: /races?r=' . mt_rand(100, 999));
      exit;
    } elseif (isset($_GET['attack'])) {
      $atkVal = (int)$_GET['attack'];
      $targetIdx = ($atkVal >= 1 && $atkVal <= 4) ? $atkVal : null;
      $racesModel->doTurn($_SESSION['race_session'], 'push', $targetIdx);
      header('Location: /races?r=' . mt_rand(100, 999));
      exit;
    } elseif (isset($_GET['push'])) {
      $t = isset($_GET['target']) ? (int)$_GET['target'] : null;
      $racesModel->doTurn($_SESSION['race_session'], 'push', $t);
      header('Location: /races?r=' . mt_rand(100, 999));
      exit;
    } elseif (isset($_GET['change'])) {
      $racesModel->cycleTarget($_SESSION['race_session']);
      header('Location: /races?r=' . mt_rand(100, 999));
      exit;
    }
    $race = $_SESSION['race_session'];
    $state = !empty($race['ended']) ? 'finished' : 'race';
  }
}

$userRaces = $racesModel->getUserRaces($myId);
$league = $racesModel->getLeague((int)$userRaces['rating']);
