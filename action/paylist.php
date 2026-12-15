<?php
  $reqLevel = \core\Core::getLevelGate('paylist');
  if ((int)($core->user['level'] ?? 1) < $reqLevel) {
    $_SESSION['flash_err'] = 'Раздел «Монеты и обменник» доступен с ' . $reqLevel . ' уровня.';
    header('Location: /');
    exit;
  }

  $uid = (int)$core->user['id'];
  $type = isset($_GET['type']) ? $_GET['type'] : false;
  $flashErr = \core\Core::getFlash('paylist');
  if ($flashErr !== null) {
    $error = $flashErr;
  }

  if ($type === 'heart') {
    $name = 'Покупка сердечек';
    $page_title = $name;
    $type = 'heart';
    $back = 'paylist';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buy_hearts'])) {
      if (!\core\Security::verifyCsrfToken()) {
        \core\Core::setFlash('paylist', 'Недействительный токен запроса.');
        header('Location: /paylist?type=heart');
        exit;
      }
      switch ((int)$_POST['buy_hearts']) {
        case 4:
          $buy = 500000;
          $price = 1000;
          break;
        case 3:
          $buy = 50000;
          $price = 100;
          break;
        case 2:
          $buy = 5000;
          $price = 10;
          break;
        case 1:
        default:
          $buy = 500;
          $price = 1;
          break;
      }
      $db = $core->db;
      $db->exec('BEGIN IMMEDIATE');
      try {
        $stmtUpd = $db->prepare("UPDATE users SET coin = coin - :p, heart = heart + :h WHERE id = :uid AND coin >= :p2");
        $stmtUpd->execute([':p' => $price, ':h' => $buy, ':uid' => $uid, ':p2' => $price]);
        if ($stmtUpd->rowCount() > 0) {
          $db->exec('COMMIT');
          $_SESSION['flash_ok'] = 'Куплено ' . number_format($buy, 0, '', ' ') . ' ' . \core\Core::numWord($buy, 'сердечко', 'сердечка', 'сердечек') . '!';
        } else {
          $curCoin = (int)$db->query("SELECT coin FROM users WHERE id = " . $uid)->fetchColumn();
          $db->exec('ROLLBACK');
          $need = max(1, $price - $curCoin);
          \core\Core::setFlash('paylist', 'Вам не хватает ' . $need . ' ' . \core\Core::numWord($need, 'монеты', 'монет', 'монет') . '.');
        }
      } catch (\Throwable $e) {
        try { $db->exec('ROLLBACK'); } catch (\Throwable $_) {}
        \core\Core::setFlash('paylist', 'Ошибка при обмене.');
      }
      header('Location: /paylist?type=heart');
      exit;
    }
  } elseif ($type === 'coin') {
    $show = new core\Show();
    $me_show = $show->getUser($uid);
    $name = 'Обменник';
    $page_title = $name;
    $type = 'coin';
    $back = 'paylist';
    $coins = ($me_show['final'] + 2) * ($me_show['type'] + 1);
    $rem_coins = max(0, $coins - (int)$me_show['coin']);
    $price = $rem_coins * 500;
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buy_coins'])) {
      if (!\core\Security::verifyCsrfToken()) {
        \core\Core::setFlash('paylist', 'Недействительный токен запроса.');
        header('Location: /paylist?type=coin');
        exit;
      }
      $db = $core->db;
      $db->exec('BEGIN IMMEDIATE');
      try {
        $stmtS = $db->prepare("SELECT type, final, coin FROM show WHERE id = :uid LIMIT 1");
        $stmtS->execute([':uid' => $uid]);
        $sRow = $stmtS->fetch(\PDO::FETCH_ASSOC);
        $sMaxCoins = $sRow ? (((int)$sRow['final'] + 2) * ((int)$sRow['type'] + 1)) : 0;
        $sOldCoin = $sRow ? (int)$sRow['coin'] : 0;
        $sRem = max(0, $sMaxCoins - $sOldCoin);
        $sPrice = $sRem * 500;

        if ($sRem <= 0) {
          $db->exec('ROLLBACK');
          \core\Core::setFlash('paylist', 'На сегодня все монеты с выставки уже получены.');
        } else {
          $stmtShowUpd = $db->prepare("UPDATE show SET coin = :new_c WHERE id = :uid AND coin = :old_c");
          $stmtShowUpd->execute([':new_c' => $sMaxCoins, ':uid' => $uid, ':old_c' => $sOldCoin]);
          if ($stmtShowUpd->rowCount() <= 0) {
            $db->exec('ROLLBACK');
          } else {
            $stmtUserUpd = $db->prepare("UPDATE users SET heart = heart - :p, coin = coin + :c WHERE id = :uid AND heart >= :p2");
            $stmtUserUpd->execute([':p' => $sPrice, ':c' => $sRem, ':uid' => $uid, ':p2' => $sPrice]);
            if ($stmtUserUpd->rowCount() > 0) {
              $db->exec('COMMIT');
              $_SESSION['flash_ok'] = 'Получено ' . $sRem . ' ' . \core\Core::numWord($sRem, 'монета', 'монеты', 'монет') . '!';
            } else {
              $curHeart = (int)$db->query("SELECT heart FROM users WHERE id = " . $uid)->fetchColumn();
              $db->exec('ROLLBACK');
              $need = max(1, $sPrice - $curHeart);
              \core\Core::setFlash('paylist', 'Вам не хватает ' . $need . ' ' . \core\Core::numWord($need, 'сердечка', 'сердечек', 'сердечек') . '.');
            }
          }
        }
      } catch (\Throwable $e) {
        try { $db->exec('ROLLBACK'); } catch (\Throwable $_) {}
        \core\Core::setFlash('paylist', 'Ошибка при обмене.');
      }
      header('Location: /paylist?type=coin');
      exit;
    }
  } else {
    $name = 'Монеты и обменник';
    $page_title = $name;
    $type = false;
    $back = '';
  }
