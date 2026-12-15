<?php
$lb = new \core\Leaderboard();

$tab = 'pets';
if (isset($_GET['club'])) {
  $tab = 'club';
} elseif (isset($_GET['charm'])) {
  $tab = 'charm';
} elseif (isset($_GET['races'])) {
  $tab = 'races';
}

$page_num = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;
$page_title = 'Рейтинг лучших';

if ($tab === 'pets') {
  $total = $lb->getTotalPetsCount();
  $maxPage = (int)ceil($total / $perPage);
  $page_num = min($page_num, max(1, $maxPage));
  $list = $lb->getTopPets($page_num, $perPage);
  $myRank = $lb->getUserRank((int)$core->user['id']);
} elseif ($tab === 'club') {
  $total = $lb->getTotalClubsCount();
  $maxPage = (int)ceil($total / $perPage);
  $page_num = min($page_num, max(1, $maxPage));
  $list = $lb->getTopClubs($page_num, $perPage);
} elseif ($tab === 'charm') {
  $total = $lb->getTotalCharmCount();
  $maxPage = (int)ceil($total / $perPage);
  $page_num = min($page_num, max(1, $maxPage));
  $list = $lb->getTopCharm($page_num, $perPage);
} elseif ($tab === 'races') {
  $total = $lb->getTotalRacesCount();
  $maxPage = (int)ceil($total / $perPage);
  $page_num = min($page_num, max(1, $maxPage));
  $list = $lb->getTopRaces($page_num, $perPage);
}
