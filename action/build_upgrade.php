<?php
$clubModel = new \core\Club();
$myId = (int)($core->user['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: /club');
  exit;
}

$clubId = isset($_POST['club_id']) ? (int)$_POST['club_id'] : (isset($_GET['club_id']) ? (int)$_GET['club_id'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0));
$club = $clubId ? $clubModel->getClub($clubId) : $clubModel->getUserClub($myId);

if (!$club) {
  header('Location: /club');
  exit;
}

$type = isset($_POST['type']) ? (int)$_POST['type'] : (isset($_GET['type']) ? (int)$_GET['type'] : 1);
if ($core->isBanned()) {
  $_SESSION['build_error'] = $core->getBanMessage();
} elseif (!\core\Security::verifyCsrfToken()) {
  $_SESSION['build_error'] = 'Недействительный токен запроса.';
} else {
  $res = $clubModel->upgradeBuild((int)$club['id'], $myId, $type);
  if (is_array($res) && !empty($res['success'])) {
    \core\Core::clearRuntimeCaches();
    $_SESSION['build_success'] = 'Постройка успешно улучшена!';
  } else {
    $_SESSION['build_error'] = is_string($res) ? $res : 'Ошибка при улучшении постройки.';
  }
}

header('Location: /build?club_id=' . (int)$club['id'] . '&type=' . $type);
exit;
