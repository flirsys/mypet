<?php
$collModel = new \core\Collection();
$clubModel = new \core\Club();
$myId = (int)($core->user['id'] ?? 0);

$cid = isset($_GET['id']) ? (int)$_GET['id'] : 1;
if (!isset(\core\Collection::$definitions[$cid])) $cid = 1;

$col = $collModel->getCollection($myId, $cid);
$page_title = $col['name'] ?? 'Коллекция';

$userClub = $clubModel->getUserClub($myId);
$clubId = $userClub ? (int)$userClub['id'] : 0;

$clubCounts = [];
if ($clubId > 0) {
  for ($p = 1; $p <= 8; $p++) {
    $members = $collModel->getClubMembersWithPart($clubId, $cid, $p);
    $clubCounts[$p] = count($members);
  }
}
