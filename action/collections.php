<?php
$collModel = new \core\Collection();
$myId = (int)($core->user['id'] ?? 0);

[$targetUser, $_my] = $core->resolveTargetUser($_GET['id'] ?? null);
$targetId = (int)$targetUser['id'];
$isOther = !$_my && $targetId !== $myId;

$page_title = $isOther ? ('Коллекции — ' . $targetUser['name']) : 'Мои Коллекции';
$flash = \core\Core::getFlash('collections');
$error = is_array($flash) ? ($flash['error'] ?? false) : false;
$success = is_array($flash) ? ($flash['success'] ?? false) : false;

if (!$isOther && isset($_GET['collect'])) {
  $cid = (int)$_GET['collect'];
  $res = $collModel->assembleCollection($myId, $cid);
  if (is_array($res) && !empty($res['success'])) {
    \core\Core::setFlash('collections', ['success' => 'Коллекция успешно собрана! Уровень артефакта повышен до ' . $res['new_level'] . '.']);
  } else {
    \core\Core::setFlash('collections', ['error' => is_string($res) ? $res : 'Ошибка сборки коллекции.']);
  }
  header('Location: /collections');
  exit;
}

$collections = $collModel->getUserCollections($targetId);
