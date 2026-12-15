<?php
$collModel = new \core\Collection();
$clubModel = new \core\Club();
$myId = (int)($core->user['id'] ?? 0);

$page_title = 'Поиск частей';

$colId = isset($_GET['col_id']) ? (int)$_GET['col_id'] : 1;
$partId = isset($_GET['id']) ? (int)$_GET['id'] : 1;

$userClub = $clubModel->getUserClub($myId);
$clubId = $userClub ? (int)$userClub['id'] : 0;

$members = [];
if ($clubId > 0) {
  $members = $collModel->getClubMembersWithPart($clubId, $colId, $partId);
}

$def = \core\Collection::$definitions[$colId] ?? \core\Collection::$definitions[1];
$partImg = '/view/image/collection/' . $def['prefix'] . 'part' . $partId . '.png';
$partName = $def['parts'][$partId] ?? 'Часть коллекции';
