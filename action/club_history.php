<?php
$clubModel = new \core\Club();
$myId = (int)($core->user['id'] ?? 0);

$clubId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$club = $clubId ? $clubModel->getClub($clubId) : $clubModel->getUserClub($myId);

if (!$club || !$clubModel->getMember((int)$club['id'], $myId)) {
  header('Location: /club' . ($club ? '?id=' . (int)$club['id'] : ''));
  exit;
}

$page_title = 'История клуба ' . htmlspecialchars($club['name']);
$type = (int)($_GET['type'] ?? 1);
if (!in_array($type, [1, 2])) $type = 1;

$page_num = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;

$history = $clubModel->getHistory((int)$club['id'], $type, $page_num, $perPage);
$totalRecords = $clubModel->getHistoryCount((int)$club['id'], $type);
$totalPages = max(1, (int)ceil($totalRecords / $perPage));
