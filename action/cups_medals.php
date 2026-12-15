<?php
  $type = ($_GET['type'] ?? 'cups') === 'medals' ? 'medals' : 'cups';
  [$user, $_my] = $core->resolveTargetUser($_GET['id'] ?? null);
  $dop_href = $_my ? '?' : '?id=' . (int)$user['id'] . '&';
  $back_href = $_my ? '' : '?id=' . (int)$user['id'];

  $tm = new \core\TaskManager();
  $claimedMedalIds = $tm->getClaimedMedalIds((int)$user['id']);

  if ($type === 'cups') {
    include DIR . '/icl/cups.php';
    $my_ = (int)$core->getG($user, 'shop', 'cup');
    $list = $cup_list;
  } else {
    include DIR . '/icl/medals.php';
    $my_ = count($claimedMedalIds);
    $list = $medal_list;
  }