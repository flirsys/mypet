<?php
$clubModel = new \core\Club();
$myId = (int)($core->user['id'] ?? 0);

$clubId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$club = $clubId ? $clubModel->getClub($clubId) : $clubModel->getUserClub($myId);

if (!$club) {
  header('Location: /club');
  exit;
}

$member = $clubModel->getMember((int)$club['id'], $myId);
if (!$member) {
  header('Location: /club?id=' . (int)$club['id']);
  exit;
}
$isDirector = ((int)$member['role'] >= \core\Club::ROLE_DIRECTOR);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_reset']) && $isDirector) {
  if (!\core\Security::verifyCsrfToken()) {
    $_SESSION['flash_err'] = 'Недействительный токен запроса.';
  } else {
    $clubModel->resetBudgetStats((int)$club['id'], $myId);
    $_SESSION['flash_ok'] = 'Статистика вкладов сброшена.';
  }
  header('Location: /club_budget_history?id=' . (int)$club['id']);
  exit;
}

$isAll = !empty($_GET['all']);
$page_title = 'Статистика вкладов ' . $club['name'] . ($isAll ? ' (Всё время)' : ' (Текущий период)');
$sort = (int)($_GET['sort'] ?? 1);
if (!in_array($sort, [1, 2, 3])) $sort = 1;

$page_num = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;

$rankings = $clubModel->getBudgetRankings((int)$club['id'], $sort, $isAll, $page_num, $perPage);
$totalMembers = $clubModel->getBudgetRankingsCount((int)$club['id']);
$totalPages = max(1, (int)ceil($totalMembers / $perPage));

$myContribution = $clubModel->getUserContribution((int)$club['id'], $myId, $sort, $isAll);

$iconMap = [1 => 'coin', 2 => 'heart', 3 => 'expirience'];
$currentIcon = $iconMap[$sort];

$lastResetDate = !empty($club['last_reset_time']) ? date('d.m H:i', (int)$club['last_reset_time']) : 'Еще не проводилось';
$resetUser = !empty($club['last_reset_user']) ? $core->getUser((int)$club['last_reset_user']) : null;
$resetUserName = $resetUser ? $resetUser['name'] : '';
