<?php
$gifts = new core\Gifts();

[$user, $_my] = $core->resolveTargetUser($_GET['id'] ?? null);
$dop_href = $_my ? '' : ('?id=' . (int)$user['id']);
$controlMode = $_my && isset($_GET['control']);

// Handle gift deletion in edit mode (CSRF + PRG)
if ($_my && isset($_GET['del'])) {
  $delId = (int)$_GET['del'];
  if (!\core\Security::verifyCsrfToken($_GET['csrf'] ?? null)) {
    \core\Core::setFlash('gifts', ['error' => 'Недействительный токен запроса.']);
  } elseif ($gifts->deleteGift($delId, (int)$core->user['id'])) {
    \core\Core::setFlash('gifts', ['success' => 'Подарок удалён.']);
  } else {
    \core\Core::setFlash('gifts', ['error' => 'Подарок не найден.']);
  }
  $remCount = $gifts->getTotalGift((int)$core->user['id']);
  header('Location: /gifts' . ($remCount > 0 ? '?control=1' : ''));
  exit;
}

$flash = \core\Core::getFlash('gifts');
$giftSuccess = is_array($flash) ? ($flash['success'] ?? false) : false;
$giftError = is_array($flash) ? ($flash['error'] ?? false) : false;

$all_gifts = $gifts->getTotalGift((int)$user['id']);
$maxpage = max(1, $gifts->getTotalGiftPages((int)$user['id']));
$page_num = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page_num = max(1, min($maxpage, $page_num));

$list = $gifts->getGifts((int)$user['id'], $page_num);
