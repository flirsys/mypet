<?php
$taskManager = new \core\TaskManager();
$myId = (int)($core->user['id'] ?? 0);

$page_title = 'Задания';
$type = $_GET['type'] ?? 'all';
if (!in_array($type, ['all', 'daily', 'single'], true)) {
  $type = 'all';
}

// Direct claim from /task with CSRF + PRG
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['claim_task_id'])) {
  $claimId = (int)$_POST['claim_task_id'];
  if (!\core\Security::verifyCsrfToken()) {
    \core\Core::setFlash('task', ['error' => 'Недействительный токен запроса.']);
  } else {
    $res = $taskManager->claimReward($myId, $claimId);
    if (is_array($res) && !empty($res['success'])) {
      \core\Core::clearRuntimeCaches();
      \core\Core::setFlash('task', ['success' => 'Поздравляем! Награда успешно получена!']);
    } else {
      \core\Core::setFlash('task', ['error' => is_string($res) ? $res : 'Ошибка при получении награды.']);
    }
  }
  $redir = ($type === 'all') ? '/task' : ('/task?type=' . $type);
  header('Location: ' . $redir);
  exit;
}

$flash = \core\Core::getFlash('task');
$error = is_array($flash) ? ($flash['error'] ?? false) : false;
$success = is_array($flash) ? ($flash['success'] ?? false) : false;

$taskList = $taskManager->getTasks($type);
$allMedalsCount = 0;
$claimedMedalsCount = 0;

$medalsReady = [];
$medalsActive = [];
$medalsClaimed = [];
$otherReady = [];
$otherActive = [];
$otherClaimed = [];

foreach ($taskList as $t) {
  $progress = $taskManager->getUserTaskProgress($myId, $t);
  $isClaimed = $taskManager->isTaskClaimed($myId, (int)$t['id']);
  $isMedal = !empty($t['reward_medal_id']);

  $entry = [
    'task'     => $t,
    'progress' => $progress,
    'claimed'  => $isClaimed,
    'is_medal' => $isMedal,
  ];

  if ($isMedal) {
    $allMedalsCount++;
    if ($isClaimed) {
      $claimedMedalsCount++;
      $medalsClaimed[] = $entry;
    } elseif ($progress['is_all_done']) {
      $medalsReady[] = $entry;
    } else {
      $medalsActive[] = $entry;
    }
  } else {
    if ($isClaimed) {
      $otherClaimed[] = $entry;
    } elseif ($progress['is_all_done']) {
      $otherReady[] = $entry;
    } else {
      $otherActive[] = $entry;
    }
  }
}

// In "all" view (1-to-1 mpets.mobi): show ready medals + next active medal at top,
// followed by daily/regular quests (ready -> active -> claimed).
// In "single" view: show ALL medals (ready -> active -> claimed).
if ($type === 'all') {
  $visibleMedals = $medalsReady;
  if (!empty($medalsActive)) {
    $visibleMedals[] = $medalsActive[0];
  }
  $tasksWithProgress = array_merge($visibleMedals, $otherReady, $otherActive, $otherClaimed);
} elseif ($type === 'single') {
  $tasksWithProgress = array_merge($medalsReady, $medalsActive, $otherReady, $otherActive, $medalsClaimed, $otherClaimed);
} else {
  $tasksWithProgress = array_merge($otherReady, $otherActive, $otherClaimed);
}
