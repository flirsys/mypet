<?php
$page_title = 'Чёрный список';
$myId = (int)$core->user['id'];
$db = \core\DB::get();
$flash = \core\Core::getFlash('black_list');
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
    \core\Core::setFlash('black_list', ['error' => $core->getBanMessage()]);
    header('Location: /black_list');
    exit;
  }

  if (!\core\Security::verifyCsrfToken()) {
    if ($backProfile && !empty($_POST['add_id'] ?? $_POST['del_id'])) {
      $_SESSION['flash_err'] = 'Недействительный токен запроса.';
      header('Location: /view_profile?pet_id=' . (int)($_POST['add_id'] ?? $_POST['del_id']));
      exit;
    }
    \core\Core::setFlash('black_list', ['error' => 'Недействительный токен запроса.']);
    header('Location: /black_list');
    exit;
  }

  if (isset($_POST['del_id'])) {
    $remId = (int)$_POST['del_id'];
    if (\core\Ignore::isIgnored($myId, $remId)) {
      \core\Ignore::toggleIgnore($myId, $remId);
    }
    if ($backProfile && $remId > 0) {
      $_SESSION['flash_ok'] = 'Игрок убран из чёрного списка.';
      header('Location: /view_profile?pet_id=' . $remId);
      exit;
    }
    \core\Core::setFlash('black_list', ['success' => 'Игрок убран из чёрного списка.']);
    header('Location: /black_list');
    exit;
  }

  if (isset($_POST['add_id'])) {
    $addId = (int)$_POST['add_id'];
    if ($addId > 0 && $addId !== $myId) {
      $target = $core->getUser($addId, null, false);
      if ($target) {
        if (!\core\Ignore::isIgnored($myId, $addId)) {
          \core\Ignore::toggleIgnore($myId, $addId);
        }
        $msg = 'Игрок ' . $target['name'] . ' добавлен в чёрный список.';
        if ($backProfile) {
          $_SESSION['flash_ok'] = $msg;
          header('Location: /view_profile?pet_id=' . $addId);
          exit;
        }
        \core\Core::setFlash('black_list', ['success' => $msg]);
      }
    }
    header('Location: ' . ($backProfile && $addId > 0 ? '/view_profile?pet_id=' . $addId : '/black_list'));
    exit;
  }

  if (isset($_POST['target_name'])) {
    $tname = trim((string)($_POST['target_name'] ?? ''));
    if ($tname === '') {
      \core\Core::setFlash('black_list', ['error' => 'Введите имя игрока.']);
    } else {
      $stmt = $db->prepare("SELECT id, name FROM users WHERE LOWER(name) = LOWER(:name) LIMIT 1");
      $stmt->execute([':name' => $tname]);
      $target = $stmt->fetch(\PDO::FETCH_ASSOC);
      if (!$target) {
        \core\Core::setFlash('black_list', ['error' => 'Игрок с таким именем не найден.']);
      } elseif ((int)$target['id'] === $myId) {
        \core\Core::setFlash('black_list', ['error' => 'Нельзя добавить в чёрный список самого себя.']);
      } else {
        if (!\core\Ignore::isIgnored($myId, (int)$target['id'])) {
          \core\Ignore::toggleIgnore($myId, (int)$target['id']);
        }
        \core\Core::setFlash('black_list', ['success' => 'Игрок ' . $target['name'] . ' добавлен в чёрный список.']);
      }
    }
    header('Location: /black_list');
    exit;
  }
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
