<?php
$collModel = new \core\Collection();
$myId = (int)($core->user['id'] ?? 0);

$page_title = 'Мои Артефакты';
$flash = \core\Core::getFlash('artifacts');
$error = is_array($flash) ? ($flash['error'] ?? false) : false;
$success = is_array($flash) ? ($flash['success'] ?? false) : false;

if (isset($_GET['collect'])) {
  $cid = (int)$_GET['collect'];
  $res = $collModel->assembleCollection($myId, $cid);
  if (is_array($res) && !empty($res['success'])) {
    \core\Core::setFlash('artifacts', ['success' => 'Артефакт успешно улучшен до ' . $res['new_level'] . ' уровня!']);
  } else {
    \core\Core::setFlash('artifacts', ['error' => is_string($res) ? $res : 'Ошибка улучшения артефакта.']);
  }
  header('Location: /artifacts');
  exit;
}

$artData = $collModel->getUserArtifacts($myId);
$artifacts = $artData['artifacts'];
$totalBeauty = $artData['totalBeauty'];
