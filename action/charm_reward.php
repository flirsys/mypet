<?php
$charmModel = new \core\Charm();
$myId = (int)($core->user['id'] ?? 0);

if ($myId > 0) {
  $charmModel->claimReward($myId);
}

header('Location: /charm');
exit;
