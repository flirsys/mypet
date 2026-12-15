<?php
  include DIR . '/icl/food.php';
  include DIR . '/icl/play.php';
  $type = ($_GET['type'] ?? 'food') === 'play' ? 'play' : 'food';
  [$user, $_my] = $core->resolveTargetUser($_GET['id'] ?? null);
  $dop_href = $_my ? '?' : '?id='.$user['id'].'&';
  $back_href = $_my ? '' : '?id='.$user['id'];


  if($type == 'food'){
    $my_ = $core->getG($user, 'shop', 'food');
    $list = $food_list;
  }
  
  else if($type == 'play'){
    $my_ = $core->getG($user, 'shop', 'play');
    $list = $play_list;
  }