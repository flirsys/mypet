<?php
$page_title = 'Друзья';
$myId = (int)$core->user['id'];
$db = \core\DB::get();
$flash = \core\Core::getFlash('friend_list');
$error = is_array($flash) ? ($flash['error'] ?? null) : null;
$success = is_array($flash) ? ($flash['success'] ?? null) : null;

if (isset($_GET['remove'])) {
  $remId = (int)$_GET['remove'];
  $db->prepare("DELETE FROM user_friends WHERE user_id = :uid AND friend_id = :fid")
    ->execute([':uid' => $myId, ':fid' => $remId]);
  header('Location: /friend_list');
  exit;
}

if (isset($_GET['add'])) {
  $addId = (int)$_GET['add'];
  if ($addId > 0 && $addId !== $myId) {
    $target = $core->getUser($addId, null, false);
    if ($target) {
      $db->prepare("INSERT OR IGNORE INTO user_friends (user_id, friend_id, created_at) VALUES (:uid, :fid, :t)")
        ->execute([':uid' => $myId, ':fid' => $addId, ':t' => time()]);
      \core\Core::setFlash('friend_list', ['success' => 'Игрок ' . $target['name'] . ' добавлен в друзья.']);
    }
  }
  header('Location: /friend_list');
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['friend_name'])) {
  if (!\core\Security::verifyCsrfToken()) {
    \core\Core::setFlash('friend_list', ['error' => 'Недействительный токен запроса.']);
  } else {
    $fname = trim($_POST['friend_name'] ?? '');
    if ($fname === '') {
      \core\Core::setFlash('friend_list', ['error' => 'Введите имя игрока.']);
    } else {
      $stmt = $db->prepare("SELECT id, name FROM users WHERE LOWER(name) = LOWER(:name) LIMIT 1");
      $stmt->execute([':name' => $fname]);
      $target = $stmt->fetch(\PDO::FETCH_ASSOC);
      if (!$target) {
        \core\Core::setFlash('friend_list', ['error' => 'Игрок с таким именем не найден.']);
      } elseif ((int)$target['id'] === $myId) {
        \core\Core::setFlash('friend_list', ['error' => 'Нельзя добавить в друзья самого себя.']);
      } else {
        $db->prepare("INSERT OR IGNORE INTO user_friends (user_id, friend_id, created_at) VALUES (:uid, :fid, :t)")
          ->execute([':uid' => $myId, ':fid' => (int)$target['id'], ':t' => time()]);
        \core\Core::setFlash('friend_list', ['success' => 'Игрок ' . $target['name'] . ' добавлен в друзья.']);
      }
    }
  }
  header('Location: /friend_list');
  exit;
}

$stmtList = $db->prepare("
  SELECT uf.friend_id, u.name, u.pet, u.online_time, u.level
  FROM user_friends uf
  JOIN users u ON uf.friend_id = u.id
  WHERE uf.user_id = :uid
  ORDER BY u.online_time DESC, u.name ASC
");
$stmtList->execute([':uid' => $myId]);
$friends = $stmtList->fetchAll(\PDO::FETCH_ASSOC);
