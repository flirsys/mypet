<?php
$charmModel = new \core\Charm();
$myId = (int)($core->user['id'] ?? 0);

$reqLevel = \core\Core::getLevelGate('charm');
if ($myId <= 0 || (int)($core->user['level'] ?? 1) < $reqLevel) {
  $_SESSION['flash_err'] = 'Игра в снежки доступна со ' . $reqLevel . ' уровня.';
  header('Location: /');
  exit;
}

$res = $charmModel->claimReward($myId);
if (is_array($res) && !empty($res['success'])) {
  $c = (int)($res['coin'] ?? 5);
  $e = (int)($res['exp'] ?? 100);
  $_SESSION['charm_notice'] = 'Награда за ежедневное задание получена: +' . $c . ' ' . \core\Core::numWord($c, 'монета', 'монеты', 'монет') . ' и +' . $e . ' опыта!';
} elseif (is_string($res)) {
  $_SESSION['charm_notice'] = $res;
} else {
  $_SESSION['charm_notice'] = 'Не удалось получить награду.';
}

header('Location: /charm');
exit;
