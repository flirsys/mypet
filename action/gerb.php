<?php
$clubId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (isset($_GET['gerb_id'])) {
  $clubModel = new \core\Club();
  $myId = (int)($core->user['id'] ?? 0);
  $club = $clubId ? $clubModel->getClub($clubId) : $clubModel->getUserClub($myId);
  if ($club) {
    $gerbId = (int)$_GET['gerb_id'];
    $clubModel->setGerb((int)$club['id'], $myId, $gerbId);
    header('Location: /club?id=' . $club['id']);
    exit;
  }
}
header('Location: /club_settings?id=' . $clubId . '&tab=gerb');
exit;
