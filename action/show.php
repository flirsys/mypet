<?php
  $id = (int)$core->user['id'];
  $g_acts = $core->getAllG($core->user, 'acts') ?: [];
  $g_time = $core->getAllG($core->user, 'acts_time') ?: [];

  include DIR . '/icl/cups.php';
  $userCupLvl = (int)$core->getG($core->user, 'shop', 'cup');
  $isMaxCup = ($userCupLvl >= 33);
  $new_cup = $cup_list[min(33, $userCupLvl + 1)];
  if ($isMaxCup) {
    $new_cup = $cup_list[33];
    $new_cup['ru'] = 'Лига Чемпионов';
  }

  $show = new core\Show();
  $me_show = $show->getUser($id);

  $cup = [];
  $cup[0] = (int)($g_acts['cup'] ?? 0);
  $cup[1] = (int)($g_acts['a_cup'] ?? 0);
  $cup[2] = (int)($g_time['cup'] ?? 0);

  // Reset expired cooldown
  if ($cup[2] <= time() && ($cup[2] != 0 || $cup[0] >= 5)) {
    $cup[0] = 0;
    $cup[2] = 0;
    if ($cup[1] >= 3) {
      $cup[1] = 0;
      $show->set($id, 'rating', 0);
      $me_show['rating'] = 0;
    }
    $show->set($id, 'go', 0);
    $me_show['go'] = 0;
    $core->setG($core->user, 'acts', 'cup', 0);
    $core->setG($core->user, 'acts', 'a_cup', $cup[1]);
    $core->setG($core->user, 'acts_time', 'cup', 0);
  }

  if (($me_show['type'] ?? 0) != $userCupLvl) {
    $show->set($id, 'type', $userCupLvl);
    $me_show['type'] = $userCupLvl;
  }

  $need_rating_i = min(33, $userCupLvl + 1);
  $need_rating_ii = (int)($me_show['final'] ?? 1) - 1;
  $need_rating = (int)round(250 + 125 * (($need_rating_i - 1) * 3 + $need_rating_ii) ** 2.05);

  $coins = (($me_show['final'] ?? 1) + 2) * (min(33, ($me_show['type'] ?? 0)) + 1);
  $cooldown = $cup[2] > time() ? ($cup[2] - time()) : 0;
  $error_hearts = 0;

  // Pull PRG flash from previous /show?go click
  $showFlash = \core\Core::getFlash('show');
  if (is_array($showFlash)) {
    if (array_key_exists('win', $showFlash)) $win = $showFlash['win'];
    if (isset($showFlash['win_coin']))       $win_coin = $showFlash['win_coin'];
    if (isset($showFlash['win_exp']))        $win_exp = $showFlash['win_exp'];
    if (isset($showFlash['win_j']))          $win_j = $showFlash['win_j'];
    if (isset($showFlash['win_j_i']))        $win_j_i = $showFlash['win_j_i'];
    if (isset($showFlash['win_collection'])) $win_collection = $showFlash['win_collection'];
    if (isset($showFlash['error_hearts']))   $error_hearts = (int)$showFlash['error_hearts'];
    if (isset($showFlash['my_position']))    $flashPosition = (int)$showFlash['my_position'];
  }

  if (isset($_GET['go'])) {
    $flashOut = [];
    if ($cooldown <= 0 && $cup[0] < 5) {
      if (($me_show['go'] ?? 0) == 0) {
        $entryHearts = (int)$new_cup['heart'];
        if ($core->spend($id, 'heart', $entryHearts)) {
          $show->set($id, 'go', 1);
          $me_show['go'] = 1;
        } else {
          $flashOut['error_hearts'] = max(1, $entryHearts - (int)$core->user['heart']);
        }
      }

      if (($me_show['go'] ?? 0) == 1 && empty($flashOut['error_hearts'])) {
        $beautyGain = max(1, (int)$core->user['beauty']);
        $show->add($id, 'rating', $beautyGain);
        $me_show['rating'] = (int)($me_show['rating'] ?? 0) + $beautyGain;
        $cup[0]++;
        $core->setG($core->user, 'acts', 'cup', $cup[0]);
        $core->recordActivity($core->user, 'show', 1);
        \core\Event::addScore($id, 'show', 2);

        if ($me_show['rating'] >= $need_rating) {
          $rem_coins = max(0, $coins - (int)($me_show['coin'] ?? 0));
          $win_coin = $rem_coins > 0 ? max(1, min((int)floor($rem_coins / 2), 10)) : 0;
          $win_exp = (int)round(20 + (20 * (($need_rating_i - 1) ** 1.25)));

          if (mt_rand(1, 100) >= 50) {
            $win_j = ($userCupLvl >= 4 || mt_rand(1, 100) <= 35) ? mt_rand(1, 6) : mt_rand(1, 4);
            $win_j_i = mt_rand(1, 2);
            $core->addG($core->user, 'shop', 'j' . $win_j . 'p', $win_j_i);
            $flashOut['win_j'] = $win_j;
            $flashOut['win_j_i'] = $win_j_i;
          }

          if (mt_rand(1, 100) <= 45) {
            $colEngine = new \core\Collection();
            $cId = mt_rand(1, 4);
            $pId = (mt_rand(1, 100) <= 75) ? mt_rand(1, 5) : mt_rand(6, 8);
            $colEngine->addPart($id, $cId, $pId, 1);
            $flashOut['win_collection'] = ['col_id' => $cId, 'part_id' => $pId];
          }

          if ($win_coin > 0) {
            $show->add($id, 'coin', $win_coin);
            $core->add($id, 'coin', $win_coin);
          }
          $core->add($id, 'exp', $win_exp);

          $show->set($id, 'rating', 0);
          $show->set($id, 'go', 0);
          $show->add($id, 'final', 1);
          $core->setG($core->user, 'acts', 'cup', 0);
          $core->setG($core->user, 'acts', 'a_cup', 0);

          $nextFinal = ($me_show['final'] ?? 1) + 1;
          if ($nextFinal > 3) {
            $wonCupTitle = $new_cup['ru'] ?? 'Кубок';
            $show->set($id, 'final', 1);
            if (!$isMaxCup) {
              $core->addG($core->user, 'shop', 'cup', 1);
              $show->add($id, 'type', 1);
              $clubModel = new \core\Club();
              $uClub = $clubModel->getUserClub($id);
              if ($uClub) {
                $clubModel->postToClubChat((int)$uClub['id'], $id, 'Выигран кубок и получено звание "' . $wonCupTitle . '"!');
              }
            }
          }
          $flashOut['win'] = true;
          $flashOut['win_coin'] = $win_coin;
          $flashOut['win_exp'] = $win_exp;
        } elseif ($cup[0] >= 5) {
          $posNow = $show->getPositionById($id, $userCupLvl, $me_show['final'], $need_rating);
          $show->set($id, 'go', 0);
          $cup[1]++;
          $time = $cup[1] >= 3 ? time() + 3600 : time() + 90;
          $core->setG($core->user, 'acts_time', 'cup', $time);
          $core->setG($core->user, 'acts', 'a_cup', $cup[1]);

          $rem_coins = max(0, $coins - (int)($me_show['coin'] ?? 0));
          $win_coin = 0;
          if ($rem_coins > 0) {
            $win_coin = max(1, min((int)floor($rem_coins / 2), 10));
            $show->add($id, 'coin', $win_coin);
            $core->add($id, 'coin', $win_coin);
          }
          $win_exp = (int)round(20 + (20 * (($need_rating_i - 1) ** 1.25)));
          $core->add($id, 'exp', $win_exp);

          $flashOut['win'] = false;
          $flashOut['win_coin'] = $win_coin;
          $flashOut['win_exp'] = $win_exp;
          $flashOut['my_position'] = $posNow;
        }
      }
    }
    if (!empty($flashOut)) {
      \core\Core::setFlash('show', $flashOut);
    }
    header('Location: /show');
    exit;
  }

  $page_num = isset($_GET['page']) ? (int)$_GET['page'] : 1;
  $page_num = max(1, $page_num);
  $type = $userCupLvl;
  $maxpage = max(1, $show->getMaxPages($type, $me_show['final']));
  $page_num_end = min($page_num, $maxpage);
  $myPosition = $flashPosition ?? $show->getPositionById($id, $type, $me_show['final'], $need_rating);
