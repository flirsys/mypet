<?php
$clubId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $clubModel = new \core\Club();
  $myId = (int)($core->user['id'] ?? 0);
  $club = $clubId ? $clubModel->getClub($clubId) : $clubModel->getUserClub($myId);
  if ($club) {
    $newName = trim($_POST['name'] ?? '');
    $clubModel->renameClub((int)$club['id'], $myId, $newName);
  }
}
header('Location: /club?id=' . $clubId);
exit;
