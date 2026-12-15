<?php
$page_title = 'Марафон';
$tab = (($_GET['tab'] ?? 'tiers') === 'top') ? 'top' : 'tiers';

$event = \core\Event::getCurrentEvent();
$userScoreData = \core\Event::getEventScore((int)$event['id'], (int)$core->user['id']);
$userScore = $userScoreData['score'];
$claimedTiers = $userScoreData['claimed_tiers'];

$flash = \core\Core::getFlash('actions_list');
$message = is_array($flash) ? ($flash['message'] ?? null) : null;
$error = is_array($flash) ? ($flash['error'] ?? null) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!\core\Security::verifyCsrfToken()) {
    \core\Core::setFlash('actions_list', ['error' => 'Недействительный токен запроса.']);
  } elseif (isset($_POST['claim_tier'])) {
    $tierId = (int)$_POST['claim_tier'];
    $res = \core\Event::claimTier((int)$core->user['id'], $tierId);
    if ($res['success']) {
      \core\Core::setFlash('actions_list', ['message' => $res['message']]);
    } else {
      \core\Core::setFlash('actions_list', ['error' => $res['error']]);
    }
  } elseif (isset($_POST['claim_prev_rank'])) {
    $res = \core\Event::claimPreviousRankReward((int)$core->user['id']);
    if ($res['success']) {
      \core\Core::setFlash('actions_list', ['message' => $res['message']]);
    } else {
      \core\Core::setFlash('actions_list', ['error' => $res['error']]);
    }
  }
  header('Location: /actions_list');
  exit;
}

$leaderboard = \core\Event::getLeaderboard((int)$event['id'], 10);
$myRankData = \core\Event::getUserRank((int)$event['id'], (int)$core->user['id']);
$myRank = $myRankData['rank'];

$prevEvent = \core\Event::getPreviousEvent();
$prevScoreData = $prevEvent ? \core\Event::getEventScore((int)$prevEvent['id'], (int)$core->user['id']) : null;
$canClaimPrev = $prevScoreData && $prevScoreData['score'] > 0 && empty($prevScoreData['rank_reward_claimed']);

$timeLeftSec = max(0, (int)$event['end_time'] - time());
$daysLeft = floor($timeLeftSec / 86400);
$hoursLeft = floor(($timeLeftSec % 86400) / 3600);
$minsLeft = floor(($timeLeftSec % 3600) / 60);
$timeFormatted = "{$daysLeft} д. {$hoursLeft} ч. {$minsLeft} мин.";
