<?php
$forumModel = new \core\Forum();
$currentUserId = (int)($core->user['id'] ?? 0);

$parentId = isset($_GET['parent_id']) ? (int)$_GET['parent_id'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);
$clubId = isset($_GET['club_id']) ? (int)$_GET['club_id'] : 0;
$page_num = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;

// Verify club membership for private club forum
$club = null;
if ($clubId > 0) {
  $clubModel = new \core\Club();
  $club = $clubModel->getClub($clubId);
  if (!$club || !$clubModel->getMember($clubId, $currentUserId)) {
    header('Location: /club' . ($clubId > 0 ? '?id=' . $clubId : ''));
    exit;
  }
}

// Mark all threads read action
if (isset($_GET['read_all']) && $currentUserId > 0) {
  $forumModel->markAllRead($currentUserId, $parentId, $clubId);
  $redir = '/forum';
  if ($clubId > 0) $redir .= '?club_id=' . $clubId;
  elseif ($parentId > 0) $redir .= '?parent_id=' . $parentId;
  header('Location: ' . $redir);
  exit;
}

$currentCategory = null;
$parentCategory = null;
if ($parentId > 0) {
  $currentCategory = $forumModel->getCategory($parentId);
  if ($currentCategory && (int)$currentCategory['parent_id'] > 0) {
    $parentCategory = $forumModel->getCategory((int)$currentCategory['parent_id']);
  }
}

$allowedFilters = ['all', 'unread', 'pinned', 'active', 'my', 'popular'];
$filter = in_array($_GET['filter'] ?? '', $allowedFilters, true) ? $_GET['filter'] : 'all';
$searchQuery = trim($_GET['q'] ?? $_GET['search'] ?? '');
$canCreateThread = ($clubId > 0) || ((int)($core->user['level'] ?? 1) >= 10);

if ($searchQuery !== '' && $clubId === 0 && $parentId === 0) {
  $page_title = 'Поиск по форуму';
  $categories = [];
  $totalThreads = $forumModel->getThreadsCount(0, 0, $filter, $currentUserId, $searchQuery);
  $threads = $forumModel->getThreads(0, $page_num, $perPage, 0, $filter, $currentUserId, $searchQuery);
  $maxPage = max(1, (int)ceil($totalThreads / $perPage));
} elseif ($clubId > 0) {
  $page_title = 'Форум клуба ' . ($club['name'] ?? '');
  $categories = [];
  $totalThreads = $forumModel->getThreadsCount(0, $clubId, $filter, $currentUserId, $searchQuery ?: null);
  $threads = $forumModel->getThreads(0, $page_num, $perPage, $clubId, $filter, $currentUserId, $searchQuery ?: null);
  $maxPage = max(1, (int)ceil($totalThreads / $perPage));
} elseif ($parentId > 0) {
  $page_title = $currentCategory['title'] ?? 'Форум';
  $categories = $forumModel->getCategories($parentId);
  $totalThreads = $forumModel->getThreadsCount($parentId, 0, $filter, $currentUserId, $searchQuery ?: null);
  $threads = $forumModel->getThreads($parentId, $page_num, $perPage, 0, $filter, $currentUserId, $searchQuery ?: null);
  $maxPage = max(1, (int)ceil($totalThreads / $perPage));
} else {
  $page_title = 'Форум';
  $categories = $forumModel->getCategories(0);
  $threads = [];
  $totalThreads = 0;
  $maxPage = 1;
}
