<?php
  $gifts = new core\Gifts();

  [$user, $_my] = $core->resolveTargetUser($_GET['id'] ?? null);
  $dop_href = $_my ? '' : '?id='.$user['id'];

  $all_gifts = $gifts->getTotalGift($user['id']);
  $maxpage = $gifts->getTotalGiftPages($user['id']);
  $page_num = isSet($_GET['page']) ? (int) $_GET['page'] : 1;
  $page_num = $page_num > 0 ? min($maxpage, $page_num) : 1;
  
  $list = $gifts->getGifts($user['id'], $page_num);