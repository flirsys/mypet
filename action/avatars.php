<?php
  include DIR . '/icl/avatars.php';

  $uid = (int)$core->user['id'];
  $g_pets = $core->getAllG($core->user, 'pets') ?: [];

  $perPage = 9;
  $maxpage = max(1, (int)ceil(count($ava_list) / $perPage));
  $page_num = isset($_GET['page']) ? (int)$_GET['page'] : 1;
  $page_num = max(1, min($maxpage, $page_num));

  $copp_ava_list = array_slice($ava_list, $perPage * ($page_num - 1), $perPage);

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!\core\Security::verifyCsrfToken()) {
      $_SESSION['avatar_err'] = 'Недействительный токен запроса.';
      header('Location: /avatars?page=' . $page_num);
      exit;
    }

    $db = $core->db;

    if (isset($_POST['buy_avatar'])) {
      $buyId = (int)$_POST['buy_avatar'];
      if (!array_key_exists($buyId, $ava_list)) {
        $_SESSION['avatar_err'] = 'Такого питомца нет.';
      } else {
        $db->exec('BEGIN IMMEDIATE');
        try {
          $stmtU = $db->prepare("SELECT coin, pets FROM users WHERE id = :uid LIMIT 1");
          $stmtU->execute([':uid' => $uid]);
          $uRow = $stmtU->fetch(\PDO::FETCH_ASSOC);
          $curCoin = (int)($uRow['coin'] ?? 0);
          $petsArr = json_decode($uRow['pets'] ?: '{}', true) ?: [];

          if (array_key_exists($buyId, $petsArr)) {
            $db->exec('ROLLBACK');
            $_SESSION['avatar_err'] = 'У вас уже есть этот питомец.';
          } elseif ($curCoin < 500) {
            $db->exec('ROLLBACK');
            $_SESSION['avatar_need_coins'] = max(1, 500 - $curCoin);
          } else {
            $petsArr[$buyId] = true;
            $newPetsJson = json_encode($petsArr);
            $stmtUpd = $db->prepare("UPDATE users SET coin = coin - 500, pets = :pets WHERE id = :uid AND coin >= 500");
            $stmtUpd->execute([':pets' => $newPetsJson, ':uid' => $uid]);
            if ($stmtUpd->rowCount() > 0) {
              $db->exec('COMMIT');
              $core->user['pets'] = $newPetsJson;
              $_SESSION['flash_ok'] = 'Питомец «' . $ava_list[$buyId]['name'] . '» успешно куплен!';
            } else {
              $db->exec('ROLLBACK');
              $_SESSION['avatar_need_coins'] = max(1, 500 - $curCoin);
            }
          }
        } catch (\Throwable $e) {
          try { $db->exec('ROLLBACK'); } catch (\Throwable $_) {}
          $_SESSION['avatar_err'] = 'Ошибка при покупке питомца.';
        }
      }
      header('Location: /avatars?page=' . $page_num);
      exit;
    } elseif (isset($_POST['select_avatar'])) {
      $setId = (int)$_POST['select_avatar'];
      if (!array_key_exists($setId, $ava_list)) {
        $_SESSION['avatar_err'] = 'Такого питомца нет.';
      } elseif (!array_key_exists($setId, $g_pets)) {
        $_SESSION['avatar_err'] = 'У вас нет такого питомца.';
      } else {
        $core->set($uid, 'pet', $setId);
        $_SESSION['flash_ok'] = 'Вид питомца изменён на «' . $ava_list[$setId]['name'] . '»!';
      }
      header('Location: /avatars?page=' . $page_num);
      exit;
    }
  }
