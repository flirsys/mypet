<?php
$collModel = new \core\Collection();
$myId = (int)($core->user['id'] ?? 0);
if ($core->isBanned()) {
  $_SESSION['ex_error'] = $core->getBanMessage();
  header('Location: /collection_changer');
  exit;
}

$type = (isset($_GET['type']) && (int)$_GET['type'] === 1) ? 1 : 0; // 0 = want, 1 = give
$page_title = $type === 0 ? 'Хочу получить' : 'Отдам взамен';

// If user selected a part
if (isset($_GET['col']) && isset($_GET['part'])) {
  $col = (int)$_GET['col'];
  $part = (int)$_GET['part'];
  if ($type === 0) {
    $_SESSION['changer_want_col'] = $col;
    $_SESSION['changer_want_part'] = $part;
  } else {
    $_SESSION['changer_give_col'] = $col;
    $_SESSION['changer_give_part'] = $part;
  }
  header('Location: /collection_changer');
  exit;
}

$collections = $collModel->getUserCollections($myId);
