<?php
$forumModel = new \core\Forum();
$currentUserId = (int)($core->user['id'] ?? 0);

$parentId = isset($_GET['parent_id']) ? (int)$_GET['parent_id'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);
$clubId = isset($_GET['club_id']) ? (int)$_GET['club_id'] : 0;
$clubSection = isset($_GET['section']) ? (int)$_GET['section'] : 0;
$page_num = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;

// Club Forum: 3 sections (1 = Общее [everyone], 2 = Клубное [members], 3 = Для директора [deputy/director])
$club = null;
$clubSectionsList = [];
$isClubMember = false;
if ($clubId > 0) {
  $clubModel = new \core\Club();
  $club = $clubModel->getClub($clubId);
  if (!$club) {
    header('Location: /club');
    exit;
  }
  $clubMember = $clubModel->getMember($clubId, $currentUserId);
  $isClubMember = (bool)$clubMember;
  $accessible = $forumModel->getAccessibleClubSections($clubId, $currentUserId);

  if ($clubSection > 0 && !isset($accessible[$clubSection])) {
    header('Location: /forum?club_id=' . $clubId);
    exit;
  }

  foreach ($accessible as $secId => $secTitle) {
    $tCnt = $forumModel->getThreadsCount($secId, $clubId);
    $clubSectionsList[] = [
      'id'            => $secId,
      'title'         => $secTitle,
      'threads_count' => $tCnt,
      'has_unread'    => $tCnt > 0 && $forumModel->hasUnreadInCategory($currentUserId, $secId, $clubId),
    ];
  }
}

// Mark all threads read action
if (isset($_GET['read_all']) && $currentUserId > 0) {
  if ($clubId > 0 && $clubSection > 0) {
    $forumModel->markAllRead($currentUserId, $clubSection, $clubId);
    header('Location: /forum?club_id=' . $clubId . '&section=' . $clubSection);
  } else {
    $forumModel->markAllRead($currentUserId, $parentId, 0);
    header('Location: /forum' . ($parentId > 0 ? '?parent_id=' . $parentId : ''));
  }
  exit;
}

$currentCategory = null;
$parentCategory = null;
if ($clubId === 0 && $parentId > 0) {
  $currentCategory = $forumModel->getCategory($parentId);
  if ($currentCategory && (int)$currentCategory['parent_id'] > 0) {
    $parentCategory = $forumModel->getCategory((int)$currentCategory['parent_id']);
  }
}

$allowedFilters = ['all', 'unread', 'pinned', 'active', 'my', 'popular'];
$filter = in_array($_GET['filter'] ?? '', $allowedFilters, true) ? $_GET['filter'] : 'all';
$searchQuery = trim($_GET['q'] ?? $_GET['search'] ?? '');
$isBanned = $core->isBanned();
$canCreateThread = !$isBanned
  && (($clubId > 0 && $isClubMember) || ((int)($core->user['level'] ?? 1) >= 10))
  && !($clubId === 0 && $parentId === 1 && (int)($core->user['role'] ?? 0) <= 0);

if ($clubId > 0 && $clubSection === 0) {
  // Root of Club Forum: show accessible sections (guests see only "Общее"!)
  $page_title = 'Форум клуба «' . ($club['name'] ?? '') . '»';
  $categories = [];
  $threads = [];
  $totalThreads = 0;
  $maxPage = 1;
} elseif ($clubId > 0 && $clubSection > 0) {
  $secName = \core\Forum::$clubSections[$clubSection] ?? 'Общее';
  $page_title = $secName . ' — ' . ($club['name'] ?? 'Клуб');
  $categories = [];
  $totalThreads = $forumModel->getThreadsCount($clubSection, $clubId, $filter, $currentUserId, $searchQuery ?: null);
  $threads = $forumModel->getThreads($clubSection, $page_num, $perPage, $clubId, $filter, $currentUserId, $searchQuery ?: null);
  $maxPage = max(1, (int)ceil($totalThreads / $perPage));
} elseif ($searchQuery !== '' && $parentId === 0) {
  $page_title = 'Поиск по форуму';
  $categories = [];
  $totalThreads = $forumModel->getThreadsCount(0, 0, $filter, $currentUserId, $searchQuery);
  $threads = $forumModel->getThreads(0, $page_num, $perPage, 0, $filter, $currentUserId, $searchQuery);
  $maxPage = max(1, (int)ceil($totalThreads / $perPage));
} elseif ($parentId > 0) {
  $page_title = $currentCategory['title'] ?? 'Форум';
  $categories = $forumModel->getCategories($parentId);
  foreach ($categories as &$cRow) {
    $cRow['has_unread'] = $forumModel->hasUnreadInCategory($currentUserId, (int)$cRow['id'], 0);
  }
  unset($cRow);
  $totalThreads = $forumModel->getThreadsCount($parentId, 0, $filter, $currentUserId, $searchQuery ?: null);
  $threads = $forumModel->getThreads($parentId, $page_num, $perPage, 0, $filter, $currentUserId, $searchQuery ?: null);
  $maxPage = max(1, (int)ceil($totalThreads / $perPage));
} else {
  $page_title = 'Форум';
  $categories = $forumModel->getCategories(0);
  foreach ($categories as &$cRow) {
    $cRow['has_unread'] = $forumModel->hasUnreadInCategory($currentUserId, (int)$cRow['id'], 0);
  }
  unset($cRow);
  $threads = [];
  $totalThreads = 0;
  $maxPage = 1;
}
