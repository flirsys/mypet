<?php
  $type = ($_GET['type'] ?? 'cups') === 'medals' ? 'medals' : 'cups';
  [$user, $_my] = $core->resolveTargetUser($_GET['id'] ?? null);
  $dop_href = $_my ? '?' : '?id='.$user['id'].'&';
  $back_href = $_my ? '' : '?id='.$user['id'];

  if($type == 'cups'){
    include DIR . '/icl/cups.php';
    $my_ = $core->getG($user, 'shop', 'cup');
    $list = $cup_list;
  }
  
  else if($type == 'medals'){
    include DIR . '/icl/medals.php';
    $my_ = $core->getG($user, 'shop', 'medal');
    $list = $medal_list;
  }