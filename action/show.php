<?php
  $reqLevel = \core\Core::getLevelGate('show');
  if ((int)($core->user['level'] ?? 1) < $reqLevel) {
    $_SESSION['flash_err'] = 'Выставки доступны со ' . $reqLevel . ' уровня.';
    header('Location: /');
    exit;
  }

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
    $postExp = 0;
    $didStep = false;
    $didDropCol = false;
    $wonCupAnnounce = null;

    $db = $core->db;
    $beautyGain = max(1, (int)$core->user['beauty']);
    $now = time();

    $db->exec('BEGIN IMMEDIATE');
    try {
      $stmtU = $db->prepare("SELECT heart, shop, acts, acts_time FROM users WHERE id = :uid LIMIT 1");
      $stmtU->execute([':uid' => $id]);
      $uRow = $stmtU->fetch(\PDO::FETCH_ASSOC);

      $stmtS = $db->prepare("SELECT * FROM show WHERE id = :uid LIMIT 1");
      $stmtS->execute([':uid' => $id]);
      $sRow = $stmtS->fetch(\PDO::FETCH_ASSOC);

      $actsArr = json_decode($uRow['acts'] ?: '{}', true) ?: [];
      $timeArr = json_decode($uRow['acts_time'] ?: '{}', true) ?: [];
      $shopArr = json_decode($uRow['shop'] ?: '{}', true) ?: [];

      $dbCup0 = (int)($actsArr['cup'] ?? 0);
      $dbCup1 = (int)($actsArr['a_cup'] ?? 0);
      $dbCup2 = (int)($timeArr['cup'] ?? 0);
      $dbCupLvl = (int)($shopArr['cup'] ?? 0);
      $dbIsMaxCup = ($dbCupLvl >= 33);
      $dbNewCup = $cup_list[min(33, $dbCupLvl + 1)];
      if ($dbIsMaxCup) {
        $dbNewCup = $cup_list[33];
        $dbNewCup['ru'] = 'Лига Чемпионов';
      }

      if ($dbCup2 <= $now && $dbCup0 < 5 && $sRow) {
        $dbFinal = max(1, (int)($sRow['final'] ?? 1));
        $dbGo = (int)($sRow['go'] ?? 0);
        $dbRating = (int)($sRow['rating'] ?? 0);
        $dbShowCoin = (int)($sRow['coin'] ?? 0);
        $dbShowType = (int)($sRow['type'] ?? $dbCupLvl);

        $canRun = true;
        if ($dbGo === 0) {
          $entryHearts = (int)$dbNewCup['heart'];
          $stmtSpend = $db->prepare("UPDATE users SET heart = heart - :h WHERE id = :uid AND heart >= :h2");
          $stmtSpend->execute([':h' => $entryHearts, ':uid' => $id, ':h2' => $entryHearts]);
          if ($stmtSpend->rowCount() > 0) {
            $db->prepare("UPDATE show SET go = 1 WHERE id = :uid")->execute([':uid' => $id]);
            $dbGo = 1;
          } else {
            $flashOut['error_hearts'] = max(1, $entryHearts - (int)($uRow['heart'] ?? 0));
            $canRun = false;
          }
        }

        if ($canRun && $dbGo === 1) {
          $didStep = true;
          $dbRating += $beautyGain;
          $dbCup0++;

          $nrI = min(33, $dbCupLvl + 1);
          $nrII = $dbFinal - 1;
          $dbNeedRating = (int)round(250 + 125 * (($nrI - 1) * 3 + $nrII) ** 2.05);
          $dbMaxCoins = ($dbFinal + 2) * (min(33, $dbShowType) + 1);

          if ($dbRating >= $dbNeedRating) {
            $remCoins = max(0, $dbMaxCoins - $dbShowCoin);
            $winCoin = $remCoins > 0 ? max(1, min((int)floor($remCoins / 2), 10)) : 0;
            $winExp = (int)round(20 + (20 * (($nrI - 1) ** 1.25)));

            if (mt_rand(1, 100) >= 50) {
              $winJ = ($dbCupLvl >= 4 || mt_rand(1, 100) <= 35) ? mt_rand(1, 6) : mt_rand(1, 4);
              $winJI = mt_rand(1, 2);
              $shopArr['j' . $winJ . 'p'] = (int)($shopArr['j' . $winJ . 'p'] ?? 0) + $winJI;
              $flashOut['win_j'] = $winJ;
              $flashOut['win_j_i'] = $winJI;
            }

            if (mt_rand(1, 100) <= 45) {
              $didDropCol = true;
            }

            $nextFinal = $dbFinal + 1;
            $newFinalVal = $nextFinal > 3 ? 1 : $nextFinal;
            $newTypeVal = $dbShowType;
            if ($nextFinal > 3) {
              $wonCupTitle = $dbNewCup['ru'] ?? 'Кубок';
              $wonCupId = min(33, $dbCupLvl + 1);
              $_SESSION['show_won_cup'] = ['cup_id' => $wonCupId, 'name' => $wonCupTitle];
              if (!$dbIsMaxCup) {
                $shopArr['cup'] = $dbCupLvl + 1;
                $newTypeVal = $dbShowType + 1;
                $wonCupAnnounce = $wonCupTitle;
              }
            }

            $actsArr['cup'] = 0;
            $actsArr['a_cup'] = 0;
            $db->prepare("UPDATE show SET rating = 0, go = 0, final = :fn, type = :tp, coin = coin + :c WHERE id = :uid")
              ->execute([':fn' => $newFinalVal, ':tp' => $newTypeVal, ':c' => $winCoin, ':uid' => $id]);
            $db->prepare("UPDATE users SET coin = coin + :c, acts = :acts, shop = :shop WHERE id = :uid")
              ->execute([':c' => $winCoin, ':acts' => json_encode($actsArr), ':shop' => json_encode($shopArr), ':uid' => $id]);

            $postExp = $winExp;
            $flashOut['win'] = true;
            $flashOut['win_coin'] = $winCoin;
            $flashOut['win_exp'] = $winExp;
          } elseif ($dbCup0 >= 5) {
            $db->prepare("UPDATE show SET rating = :r WHERE id = :uid")->execute([':r' => $dbRating, ':uid' => $id]);
            $posNow = $show->getPositionById($id, $dbCupLvl, $dbFinal, $dbNeedRating);

            $dbCup1++;
            $cdTime = $dbCup1 >= 3 ? ($now + 3600) : ($now + 90);
            $actsArr['cup'] = $dbCup0;
            $actsArr['a_cup'] = $dbCup1;
            $timeArr['cup'] = $cdTime;

            $remCoins = max(0, $dbMaxCoins - $dbShowCoin);
            $winCoin = $remCoins > 0 ? max(1, min((int)floor($remCoins / 2), 10)) : 0;
            $winExp = (int)round(20 + (20 * (($nrI - 1) ** 1.25)));

            $db->prepare("UPDATE show SET go = 0, coin = coin + :c WHERE id = :uid")
              ->execute([':c' => $winCoin, ':uid' => $id]);
            $db->prepare("UPDATE users SET coin = coin + :c, acts = :acts, acts_time = :atime WHERE id = :uid")
              ->execute([':c' => $winCoin, ':acts' => json_encode($actsArr), ':atime' => json_encode($timeArr), ':uid' => $id]);

            $postExp = $winExp;
            $flashOut['win'] = false;
            $flashOut['win_coin'] = $winCoin;
            $flashOut['win_exp'] = $winExp;
            $flashOut['my_position'] = $posNow;
          } else {
            $actsArr['cup'] = $dbCup0;
            $db->prepare("UPDATE show SET rating = :r WHERE id = :uid")->execute([':r' => $dbRating, ':uid' => $id]);
            $db->prepare("UPDATE users SET acts = :acts WHERE id = :uid")->execute([':acts' => json_encode($actsArr), ':uid' => $id]);
          }
        }
      }
      $db->exec('COMMIT');
    } catch (\Throwable $e) {
      try { $db->exec('ROLLBACK'); } catch (\Throwable $_) {}
      $didStep = false;
    }

    if ($didStep) {
      $core->recordActivity($core->user, 'show', 1);
      \core\Event::addScore($id, 'show', 2);
      if ($postExp > 0) {
        $core->add($id, 'exp', $postExp);
      }
      if ($didDropCol) {
        $colEngine = new \core\Collection();
        $cId = mt_rand(1, 4);
        $pId = (mt_rand(1, 100) <= 75) ? mt_rand(1, 5) : mt_rand(6, 8);
        $colEngine->addPart($id, $cId, $pId, 1);
        $flashOut['win_collection'] = ['col_id' => $cId, 'part_id' => $pId];
      }
      if ($wonCupAnnounce !== null) {
        $clubModel = new \core\Club();
        $uClub = $clubModel->getUserClub($id);
        if ($uClub) {
          $clubModel->postToClubChat((int)$uClub['id'], $id, 'Выигран кубок и получено звание "' . $wonCupAnnounce . '"!');
        }
      }
      \core\Core::clearRuntimeCaches();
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
