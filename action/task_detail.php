<?php
$taskManager = new \core\TaskManager();
$myId = (int)($core->user['id'] ?? 0);

$taskId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$task = $taskManager->getTask($taskId);

if (!$task) {
  header('Location: /task');
  exit;
}

$page_title = htmlspecialchars($task['title']);

// Handle reward claiming with CSRF + PRG
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['claim'])) {
  if (!\core\Security::verifyCsrfToken()) {
    \core\Core::setFlash('task_detail', ['error' => 'Недействительный токен запроса.']);
  } else {
    $res = $taskManager->claimReward($myId, $taskId);
    if (is_array($res) && !empty($res['success'])) {
      \core\Core::clearRuntimeCaches();
      \core\Core::setFlash('task_detail', ['success' => 'Поздравляем! Награда успешно получена!']);
    } else {
      \core\Core::setFlash('task_detail', ['error' => is_string($res) ? $res : 'Ошибка при получении награды.']);
    }
  }
  header('Location: /task_detail?id=' . $taskId);
  exit;
}

$flash = \core\Core::getFlash('task_detail');
$error = is_array($flash) ? ($flash['error'] ?? false) : false;
$success = is_array($flash) ? ($flash['success'] ?? false) : false;

$progress = $taskManager->getUserTaskProgress($myId, $task);
$claimed = $taskManager->isTaskClaimed($myId, $taskId);
$isMedal = !empty($task['reward_medal_id']);
