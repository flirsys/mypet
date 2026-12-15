<?php
  $gifts = new core\Gifts();
  $myId = (int)$core->user['id'];

  if (isset($_GET['mark_all'])) {
    $mess->db->prepare("UPDATE messages SET `read` = 1 WHERE `for` = :uid AND `read` = 0")
      ->execute([':uid' => $myId]);
    header('Location: /messages');
    exit;
  }

  if (isset($_GET['del_read'])) {
    $mess->db->prepare("UPDATE messages SET `del` = :uid WHERE `for` = :uid AND `read` = 1 AND `del` IS NULL")
      ->execute([':uid' => $myId]);
    header('Location: /messages');
    exit;
  }

  $page_num = isset($_GET['page']) ? (int)$_GET['page'] : 1;
  $page_num = max(1, $page_num);
  $maxpage = max(1, $mess->getTotalChatPages($myId));
  $page_num = max(1, min($page_num, $maxpage));
