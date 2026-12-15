<?php
$clubModel = new \core\Club();
$myId = (int)($core->user['id'] ?? 0);

$requestedId = isset($_GET['id']) ? (int)$_GET['id'] : null;
$club = $requestedId ? $clubModel->getClub($requestedId) : $clubModel->getUserClub($myId);

if (!$club) {
  header('Location: /club');
  exit;
}

$page_title = 'Постройки клуба ' . $club['name'];
$flash = \core\Core::getFlash('builds');
$error = is_array($flash) ? ($flash['error'] ?? false) : false;
$success = is_array($flash) ? ($flash['success'] ?? false) : false;

$userClub = $clubModel->getUserClub($myId);
$isClubMember = ($userClub && (int)$userClub['id'] === (int)$club['id']);
$canUpgrade = ($isClubMember && (int)$userClub['user_role'] >= \core\Club::ROLE_DEPUTY);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['upgrade_build']) || isset($_POST['upgrade']))) {
  if ($canUpgrade) {
    $buildType = (int)($_POST['upgrade_build'] ?? $_POST['upgrade'] ?? 0);
    if (\core\Security::verifyCsrfToken()) {
      $res = $clubModel->upgradeBuild((int)$club['id'], $myId, $buildType);
      if (is_array($res) && !empty($res['success'])) {
        \core\Core::clearRuntimeCaches();
        \core\Core::setFlash('builds', ['success' => 'Постройка успешно улучшена!']);
      } else {
        \core\Core::setFlash('builds', ['error' => is_string($res) ? $res : 'Ошибка при улучшении постройки.']);
      }
    } else {
      \core\Core::setFlash('builds', ['error' => 'Недействительный токен запроса.']);
    }
  }
  header('Location: /builds?id=' . (int)$club['id']);
  exit;
}

$builds = $clubModel->getBuilds($club);
$bonuses = $clubModel->getClubBonuses((int)$club['id']);
