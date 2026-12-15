<?php
$clubId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $clubModel = new \core\Club();
  $myId = (int)($core->user['id'] ?? 0);
  $club = $clubId ? $clubModel->getClub($clubId) : $clubModel->getUserClub($myId);
  if ($club) {
    $newName = trim($_POST['name'] ?? '');
    $res = $clubModel->renameClub((int)$club['id'], $myId, $newName);
    if (is_array($res) && !empty($res['success'])) {
      header('Location: /club?id=' . $club['id']);
      exit;
    }
  }
}
header('Location: /club_settings?id=' . $clubId . '&tab=rename');
exit;
