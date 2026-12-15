<?php
  $gifts = new core\Gifts();
  $myId = (int)$core->user['id'];

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!\core\Security::verifyCsrfToken()) {
      $_SESSION['flash_err'] = 'Недействительный токен запроса.';
      header('Location: /messages');
      exit;
    }

    if (isset($_POST['mark_all'])) {
      $mess->db->prepare("UPDATE messages SET `read` = 1 WHERE `for` = :uid AND `read` = 0")
        ->execute([':uid' => $myId]);
      $_SESSION['flash_ok'] = 'Все сообщения отмечены как прочитанные.';
      header('Location: /messages');
      exit;
    }

    if (isset($_POST['del_read'])) {
      // Hard-delete read messages already deleted by partner
      $mess->db->prepare("DELETE FROM messages WHERE `for` = :uid AND `read` = 1 AND `del` IS NOT NULL AND `del` != '' AND `del` != :uid")
        ->execute([':uid' => $myId]);
      // Soft-delete remaining read messages for current user
      $mess->db->prepare("UPDATE messages SET `del` = :uid WHERE `for` = :uid AND `read` = 1 AND (`del` IS NULL OR `del` = '')")
        ->execute([':uid' => $myId]);
      $_SESSION['flash_ok'] = 'Прочитанные сообщения удалены.';
      header('Location: /messages');
      exit;
    }
  }

  $page_num = isset($_GET['page']) ? (int)$_GET['page'] : 1;
  $page_num = max(1, $page_num);
  $maxpage = max(1, $mess->getTotalChatPages($myId));
  $page_num = max(1, min($page_num, $maxpage));
