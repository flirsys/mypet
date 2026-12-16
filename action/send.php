<?php
  $gifts = new core\Gifts();

  $my_id = (int)$core->user['id'];
  $targetId = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_GET['pet_id']) ? (int)$_GET['pet_id'] : $my_id);
  if ($targetId === $my_id) {
    header('Location: /messages');
    exit;
  }
  $user = $core->getUser($targetId, null, false);
  if (!$user) {
    header('Location: /');
    exit;
  }

  include DIR . '/icl/gifts.php';
  $isBanned = $core->isBanned();
  $is_gift = !$isBanned && isset($_GET['gifts']);
  if ($isBanned && (isset($_GET['gifts']) || isset($_GET['gift']))) {
    \core\Core::setFlash('send_' . (int)$user['id'], $core->getBanMessage());
    header('Location: /send?id=' . (int)$user['id']);
    exit;
  }
  if (!$is_gift) {
    $page_num = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $page_num = max(1, $page_num);

    $maxpage = max(1, $mess->getTotalMessagePages($my_id, (int)$user['id']));
    $page_num = max(1, min($page_num, $maxpage));

    $error = \core\Core::getFlash('send_' . (int)$user['id'], false);
    $gift = $_GET['gift'] ?? false;

    // Allow deleting dialogs for BOTH normal users AND System (id=0) via POST + CSRF
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['del_dialog']) || (isset($_GET['delete']) && isset($_POST['yes'])))) {
      if (!\core\Security::verifyCsrfToken()) {
        \core\Core::setFlash('send_' . (int)$user['id'], 'Недействительный токен запроса.');
        header('Location: /send?id=' . (int)$user['id']);
        exit;
      }
      $mess->deleteDialog($my_id, (int)$user['id']);
      $_SESSION['flash_ok'] = 'Диалог очищен.';
      header('Location: /messages');
      exit;
    }

    if ((int)$user['id'] === 0) {
      $is_gift = false;
      $gift = false;
      $price = ['heart', 0];
    } else {
      if ($gift !== false) {
        $gift_i = max(1, min(52, (int)$gift));
        $gift = [];
        if (array_key_exists($gift_i, $gifts_list['default'])) {
          $gift['id'] = $gift_i;
          $gift['price'] = 25;
        } elseif (array_key_exists($gift_i, $gifts_list['premium'])) {
          $gift['id'] = $gift_i;
          $gift['price'] = 275;
        } elseif (array_key_exists($gift_i, $gifts_list['vip'])) {
          $gift['id'] = $gift_i;
          $gift['price'] = 700;
        } else {
          $gift = false;
        }
      }
      $price = ($gift === false) ? ['heart', 5] : ['coin', (int)$gift['price']];
      $redirectBase = '/send?id=' . (int)$user['id'] . ($gift !== false ? '&gift=' . (int)$gift['id'] : '');

      if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message_text'])) {
        if (!\core\Security::verifyCsrfToken()) {
          \core\Core::setFlash('send_' . (int)$user['id'], 'Недействительный токен запроса.');
          header('Location: ' . $redirectBase);
          exit;
        } elseif ($isBanned) {
          \core\Core::setFlash('send_' . (int)$user['id'], $core->getBanMessage());
          header('Location: ' . $redirectBase);
          exit;
        } elseif (\core\Ignore::isIgnored((int)$user['id'], $my_id)) {
          \core\Core::setFlash('send_' . (int)$user['id'], 'Пользователь добавил вас в чёрный список.');
          header('Location: ' . $redirectBase);
          exit;
        }

        $text = $_POST['message_text'] ?? '';
        // Pre-validate plain text length before spending
        if ($gift === false && (mb_strlen(trim($text)) < 2 || mb_strlen(trim($text)) > 2555)) {
          \core\Core::setFlash('send_' . (int)$user['id'], 'Длина сообщения должна быть от 2 до 2555 символов.');
          header('Location: ' . $redirectBase);
          exit;
        }

        if (!$core->spend($my_id, $price[0], (int)$price[1])) {
          $n = max(1, (int)$price[1] - (int)$core->user[$price[0]]);
          $unit = $price[0] === 'heart'
            ? \core\Core::numWord($n, 'сердечка', 'сердечек', 'сердечек')
            : \core\Core::numWord($n, 'монеты', 'монет', 'монет');
          \core\Core::setFlash('send_' . (int)$user['id'], 'Вам не хватает ' . $n . ' ' . $unit . '.');
          header('Location: ' . $redirectBase);
          exit;
        }

        $giftid = null;
        if ($gift !== false) {
          $giftid = $gifts->send($my_id, (int)$user['id'], (int)$gift['id'], $text);
          $text = '';
          \core\Event::addScore($my_id, 'care', 3);
        }

        $sendErr = $mess->send($my_id, (int)$user['id'], $text, $giftid);
        if ($sendErr !== false) {
          // Refund if message insert unexpectedly failed
          $core->add($my_id, $price[0], (int)$price[1]);
          \core\Core::setFlash('send_' . (int)$user['id'], $sendErr);
          header('Location: ' . $redirectBase);
          exit;
        }

        header('Location: /send?id=' . (int)$user['id']);
        exit;
      }
    }
  }
