<?php
$page_title = 'Друзья';
$myId = (int)$core->user['id'];
$db = \core\DB::get();
$flash = \core\Core::getFlash('friend_list');
$error = is_array($flash) ? ($flash['error'] ?? null) : null;
$success = is_array($flash) ? ($flash['success'] ?? null) : null;

$isBanned = $core->isBanned();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $backProfile = (($_POST['back'] ?? '') === 'profile');

  if ($isBanned) {
    if ($backProfile && !empty($_POST['add_id'] ?? $_POST['del_id'])) {
      $_SESSION['flash_err'] = $core->getBanMessage();
      header('Location: /view_profile?pet_id=' . (int)($_POST['add_id'] ?? $_POST['del_id']));
      exit;
    }
    \core\Core::setFlash('friend_list', ['error' => $core->getBanMessage()]);
    header('Location: /friend_list');
    exit;
  }

  if (!\core\Security::verifyCsrfToken()) {
    if ($backProfile && !empty($_POST['add_id'] ?? $_POST['del_id'])) {
      $_SESSION['flash_err'] = 'Недействительный токен запроса.';
      header('Location: /view_profile?pet_id=' . (int)($_POST['add_id'] ?? $_POST['del_id']));
      exit;
    }
    \core\Core::setFlash('friend_list', ['error' => 'Недействительный токен запроса.']);
    header('Location: /friend_list');
    exit;
  }

  if (isset($_POST['del_id'])) {
    $remId = (int)$_POST['del_id'];
    $db->prepare("DELETE FROM user_friends WHERE user_id = :uid AND friend_id = :fid")
      ->execute([':uid' => $myId, ':fid' => $remId]);
    if ($backProfile && $remId > 0) {
      $_SESSION['flash_ok'] = 'Игрок удалён из друзей.';
      header('Location: /view_profile?pet_id=' . $remId);
      exit;
    }
    \core\Core::setFlash('friend_list', ['success' => 'Игрок удалён из списка друзей.']);
    header('Location: /friend_list');
    exit;
  }

  if (isset($_POST['add_id'])) {
    $addId = (int)$_POST['add_id'];
    if ($addId > 0 && $addId !== $myId) {
      $target = $core->getUser($addId, null, false);
      if ($target) {
        $db->prepare("INSERT OR IGNORE INTO user_friends (user_id, friend_id, created_at) VALUES (:uid, :fid, :t)")
          ->execute([':uid' => $myId, ':fid' => $addId, ':t' => time()]);
        $msg = 'Игрок ' . $target['name'] . ' добавлен в друзья.';
        if ($backProfile) {
          $_SESSION['flash_ok'] = $msg;
          header('Location: /view_profile?pet_id=' . $addId);
          exit;
        }
        \core\Core::setFlash('friend_list', ['success' => $msg]);
      }
    }
    header('Location: ' . ($backProfile && $addId > 0 ? '/view_profile?pet_id=' . $addId : '/friend_list'));
    exit;
  }

  if (isset($_POST['friend_name'])) {
    $fname = trim((string)($_POST['friend_name'] ?? ''));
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
    header('Location: /friend_list');
    exit;
  }
}

$stmtList = $db->prepare("
  SELECT uf.friend_id, u.name, u.pet, u.online_time, u.level, u.settings
  FROM user_friends uf
  JOIN users u ON uf.friend_id = u.id
  WHERE uf.user_id = :uid
  ORDER BY u.online_time DESC, u.name ASC
");
$stmtList->execute([':uid' => $myId]);
$friends = $stmtList->fetchAll(\PDO::FETCH_ASSOC);
