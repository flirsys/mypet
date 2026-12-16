<?php
  $uid = (int)$core->user['id'];
  $isTempAccount = $core->isTemporaryAccount();
  $confirmLogout = isset($_GET['confirm_logout']);

  $type = isset($_GET['change_name']) ? 'change_name' : (isset($_GET['change_pw']) ? 'change_pw' : ($confirmLogout ? 'confirm_logout' : false));
  switch ($type) {
    case 'change_name':
      $name = 'Смена имени';
      break;
    case 'change_pw':
      $name = 'Смена пароля';
      break;
    case 'confirm_logout':
      $name = 'Выход из игры';
      break;
    default:
      $name = 'Настройки';
      $type = false;
      break;
  }
  $page_title = $name;

  $flash = \core\Core::getFlash('settings');
  $error = is_array($flash) ? ($flash['error'] ?? false) : false;
  $success = is_array($flash) ? ($flash['success'] ?? false) : false;
  $old_name = is_array($flash) ? ($flash['old_name'] ?? '') : '';
  $old_email = is_array($flash) ? ($flash['old_email'] ?? '') : '';

  // Logout ONLY via POST + CSRF
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'logout') {
    if (!\core\Security::verifyCsrfToken()) {
      \core\Core::setFlash('settings', ['error' => 'Недействительный токен запроса.']);
      header('Location: /settings?confirm_logout=1');
      exit;
    }
    \core\Security::initSession();
    session_unset();
    if (PHP_SAPI !== 'cli' && !headers_sent()) {
      session_regenerate_id(true);
    }
    \core\Security::clearAuthCookie('token');
    \core\Security::clearAuthCookie('id');
    header('Location: /');
    exit;
  }

  // Initial account setup if password is still temporary ('time')
  if ($isTempAccount && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password']) && isset($_POST['name'])) {
    $newName = trim((string)($_POST['name'] ?? ''));
    $password = trim((string)($_POST['password'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));

    if (!\core\Security::verifyCsrfToken()) {
      \core\Core::setFlash('settings', ['error' => 'Недействительный токен запроса.', 'old_name' => $newName, 'old_email' => $email]);
    } else {
      $len_name = mb_strlen($newName);
      $len_pass = mb_strlen($password);
      $err = false;
      if ($len_name > 13 || $len_name < 3) {
        $err = 'Имя может быть от 3 до 13 символов.';
      } elseif ($len_pass > 42 || $len_pass < 8) {
        $err = 'Пароль может быть от 8 до 42 символов.';
      } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err = 'Указан неверный E-mail.';
      } else {
        $db = $core->db;
        $db->exec('BEGIN IMMEDIATE');
        try {
          $stmtSelf = $db->prepare("SELECT password FROM users WHERE id = :uid LIMIT 1");
          $stmtSelf->execute([':uid' => $uid]);
          $curPass = (string)($stmtSelf->fetchColumn() ?: '');
          if (!\core\Security::verifyPassword('time', $curPass)) {
            $db->exec('ROLLBACK');
            $err = 'Профиль уже сохранён.';
          } else {
            $stmtDup = $db->prepare("SELECT id FROM users WHERE LOWER(`name`) = LOWER(:name) AND id != :uid LIMIT 1");
            $stmtDup->execute([':name' => $newName, ':uid' => $uid]);
            if ($stmtDup->fetchColumn()) {
              $db->exec('ROLLBACK');
              $err = 'Это имя уже занято.';
            } else {
              $hashedPass = \core\Security::hashPassword($password);
              $stmtUpd = $db->prepare("UPDATE users SET `name` = :name, `password` = :pass, `email` = CASE WHEN :email != '' THEN :email ELSE `email` END, `coin` = `coin` + 15 WHERE `id` = :uid AND `password` = :old_pass");
              $stmtUpd->execute([
                ':name'     => $newName,
                ':pass'     => $hashedPass,
                ':email'    => $email,
                ':uid'      => $uid,
                ':old_pass' => $curPass,
              ]);
              if ($stmtUpd->rowCount() > 0) {
                $db->exec('COMMIT');
                \core\Core::setFlash('settings', ['success' => 'Профиль успешно сохранён! Вам начислено 15 монет.']);
              } else {
                $db->exec('ROLLBACK');
                $err = 'Профиль уже сохранён.';
              }
            }
          }
        } catch (\Throwable $e) {
          try { $db->exec('ROLLBACK'); } catch (\Throwable $_) {}
          $err = 'Ошибка сохранения профиля.';
        }
      }
      if ($err !== false) {
        \core\Core::setFlash('settings', ['error' => $err, 'old_name' => $newName, 'old_email' => $email]);
      }
    }
    header('Location: /settings');
    exit;
  }

  $isBanned = $core->isBanned();
  if ((int)$core->user['level'] >= 5 || $isTempAccount) {
    if ($type === 'change_name' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
      $p_name = trim((string)($_POST['name'] ?? ''));
      if ($isBanned) {
        \core\Core::setFlash('settings', ['error' => $core->getBanMessage(), 'old_name' => $p_name]);
      } elseif (!\core\Security::verifyCsrfToken()) {
        \core\Core::setFlash('settings', ['error' => 'Недействительный токен запроса.', 'old_name' => $p_name]);
      } elseif ($core->user['name'] !== $p_name) {
        $len_name = mb_strlen($p_name);
        if ($len_name > 13 || $len_name < 3) {
          \core\Core::setFlash('settings', ['error' => 'Имя может быть от 3 до 13 символов.', 'old_name' => $p_name]);
        } else {
          $db = $core->db;
          $db->exec('BEGIN IMMEDIATE');
          try {
            $stmtDup = $db->prepare("SELECT id FROM users WHERE LOWER(`name`) = LOWER(:name) AND id != :uid LIMIT 1");
            $stmtDup->execute([':name' => $p_name, ':uid' => $uid]);
            if ($stmtDup->fetchColumn()) {
              $db->exec('ROLLBACK');
              \core\Core::setFlash('settings', ['error' => 'Это имя уже занято.', 'old_name' => $p_name]);
            } else {
              $stmtUpd = $db->prepare("UPDATE users SET `name` = :name, `coin` = `coin` - 1000 WHERE `id` = :uid AND `coin` >= 1000");
              $stmtUpd->execute([':name' => $p_name, ':uid' => $uid]);
              if ($stmtUpd->rowCount() > 0) {
                $db->exec('COMMIT');
                \core\Core::setFlash('settings', ['success' => 'Имя питомца изменено на «' . $p_name . '»!']);
              } else {
                $curCoin = (int)$db->query("SELECT coin FROM users WHERE id = " . $uid)->fetchColumn();
                $db->exec('ROLLBACK');
                $n = max(1, 1000 - $curCoin);
                \core\Core::setFlash('settings', ['error' => 'Вам не хватает ' . $n . ' ' . \core\Core::numWord($n, 'монеты', 'монет', 'монет') . '.', 'old_name' => $p_name]);
              }
            }
          } catch (\Throwable $e) {
            try { $db->exec('ROLLBACK'); } catch (\Throwable $_) {}
            \core\Core::setFlash('settings', ['error' => 'Ошибка смены имени.', 'old_name' => $p_name]);
          }
        }
      }
      header('Location: /settings?change_name');
      exit;
    } elseif ($type === 'change_pw' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pw'])) {
      if (!\core\Security::verifyCsrfToken()) {
        \core\Core::setFlash('settings', ['error' => 'Недействительный токен запроса.']);
      } else {
        $p_pw = trim((string)($_POST['pw'] ?? ''));
        $len_pass = mb_strlen($p_pw);
        if ($len_pass > 42 || $len_pass < 8) {
          \core\Core::setFlash('settings', ['error' => 'Пароль может быть от 8 до 42 символов.']);
        } else {
          $core->set($uid, 'password', $p_pw);
          \core\Core::setFlash('settings', ['success' => 'Пароль успешно изменён!']);
        }
      }
      header('Location: /settings?change_pw');
      exit;
    }
  }
