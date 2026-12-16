<?php
$charmModel = new \core\Charm();
$myId = (int)($core->user['id'] ?? 0);

if ($myId <= 0) {
  header('Location: /');
  exit;
}

$reqLevel = \core\Core::getLevelGate('charm');
if ((int)($core->user['level'] ?? 1) < $reqLevel) {
  $_SESSION['flash_err'] = 'Игра в снежки доступна со ' . $reqLevel . ' уровня.';
  header('Location: /');
  exit;
}

// Verify session battle belongs to current logged-in user (prevents cross-account battle hijack)
if (isset($_SESSION['charm_battle'])) {
  $battleOwnerId = (int)($_SESSION['charm_battle']['participants'][0]['id'] ?? 0);
  if ($battleOwnerId !== $myId) {
    unset($_SESSION['charm_battle'], $_SESSION['charm_queue']);
  }
}

$page_title = 'Игра в снежки';
$userCharm = $charmModel->getUserCharm($myId);
$league = $charmModel->getLeague((int)$userCharm['rating']);
$playerBeauty = max(10, (int)($core->user['beauty'] ?? 50));
$gTrain = $core->getAllG($core->user, 'train') ?: [];
$playerAgility = \core\Core::getAgilityBonuses((int)($gTrain['glade'] ?? 0));
$showHelp = isset($_GET['help']);

// Out queue action (blocked during active battle to prevent rating-dodge exploit)
if (isset($_GET['out_queue'])) {
  $curB = $_SESSION['charm_battle'] ?? null;
  if ($curB === null || !empty($curB['ended']) || ($curB['status'] ?? '') !== 'battle') {
    unset($_SESSION['charm_queue'], $_SESSION['charm_battle']);
  }
  header('Location: /charm');
  exit;
}

// In queue action
if (isset($_GET['in_queue'])) {
  if (!isset($_SESSION['charm_battle']) || !empty($_SESSION['charm_battle']['ended'])) {
    $_SESSION['charm_battle'] = $charmModel->createBattle($core->user);
    $_SESSION['charm_queue'] = 5;
  }
  header('Location: /charm?r=' . mt_rand(100, 999));
  exit;
}

$state = 'lobby'; // 'lobby', 'starting', 'battle', 'finished'
$battle = $_SESSION['charm_battle'] ?? null;

if ($battle !== null) {
  if (!empty($battle['ended']) || ($battle['status'] ?? '') === 'finished') {
    $state = 'finished';
  } elseif (($battle['status'] ?? '') === 'starting') {
    if (time() >= (int)($battle['start_time'] ?? 0)) {
      $_SESSION['charm_battle']['status'] = 'battle';
      $battle = $_SESSION['charm_battle'];
      $state = 'battle';
    } else {
      $state = 'starting';
    }
  } elseif (($battle['status'] ?? '') === 'battle') {
    if (isset($_GET['target'])) {
      $charmModel->selectTarget($_SESSION['charm_battle'], (int)$_GET['target']);
      header('Location: /charm?r=' . mt_rand(100, 999));
      exit;
    } elseif (isset($_GET['change'])) {
      $charmModel->cycleTarget($_SESSION['charm_battle']);
      header('Location: /charm?r=' . mt_rand(100, 999));
      exit;
    } elseif (isset($_GET['attack'])) {
      $atkTarget = (int)$_GET['attack'];
      if ($atkTarget >= 1 && $atkTarget <= 4) {
        $charmModel->selectTarget($_SESSION['charm_battle'], $atkTarget);
      }
      $charmModel->doRound($_SESSION['charm_battle'], 'attack');
      \core\Event::addScore($myId, 'snowball', 2);
      header('Location: /charm?r=' . mt_rand(100, 999));
      exit;
    } elseif (isset($_GET['dodge'])) {
      $charmModel->doRound($_SESSION['charm_battle'], 'dodge');
      \core\Event::addScore($myId, 'snowball', 1);
      header('Location: /charm?r=' . mt_rand(100, 999));
      exit;
    }
    $state = !empty($_SESSION['charm_battle']['ended']) ? 'finished' : 'battle';
    $battle = $_SESSION['charm_battle'];
  }
}

// Reload user charm after potential battle completion
$userCharm = $charmModel->getUserCharm($myId);
$league = $charmModel->getLeague((int)$userCharm['rating']);
