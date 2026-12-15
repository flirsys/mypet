<?php
$page_title = 'Черный список';
$myId = (int)$core->user['id'];
$db = \core\DB::get();
$flash = \core\Core::getFlash('black_list');
$error = is_array($flash) ? ($flash['error'] ?? null) : null;
$success = is_array($flash) ? ($flash['success'] ?? null) : null;

if (isset($_GET['remove'])) {
  $remId = (int)$_GET['remove'];
  if (\core\Ignore::isIgnored($myId, $remId)) {
    \core\Ignore::toggleIgnore($myId, $remId);
  }
  header('Location: /black_list');
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['target_name'])) {
  if (!\core\Security::verifyCsrfToken()) {
    \core\Core::setFlash('black_list', ['error' => 'Недействительный токен запроса.']);
  } else {
    $tname = trim($_POST['target_name'] ?? '');
    if ($tname === '') {
      \core\Core::setFlash('black_list', ['error' => 'Введите имя игрока.']);
    } else {
      $stmt = $db->prepare("SELECT id, name FROM users WHERE LOWER(name) = LOWER(:name) LIMIT 1");
      $stmt->execute([':name' => $tname]);
      $target = $stmt->fetch(\PDO::FETCH_ASSOC);
      if (!$target) {
        \core\Core::setFlash('black_list', ['error' => 'Игрок с таким именем не найден.']);
      } elseif ((int)$target['id'] === $myId) {
        \core\Core::setFlash('black_list', ['error' => 'Нельзя добавить в черный список самого себя.']);
      } else {
        if (!\core\Ignore::isIgnored($myId, (int)$target['id'])) {
          \core\Ignore::toggleIgnore($myId, (int)$target['id']);
        }
        \core\Core::setFlash('black_list', ['success' => 'Игрок ' . $target['name'] . ' добавлен в черный список.']);
      }
    }
  }
  header('Location: /black_list');
  exit;
}

$stmtList = $db->prepare("
  SELECT ui.target_id, u.name, u.pet
  FROM user_ignores ui
  JOIN users u ON ui.target_id = u.id
  WHERE ui.user_id = :uid
  ORDER BY ui.created_at DESC
");
$stmtList->execute([':uid' => $myId]);
$blocked = $stmtList->fetchAll(\PDO::FETCH_ASSOC);
