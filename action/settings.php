<?php
  $type = isset($_GET['change_name']) ? 'change_name' : (isset($_GET['change_pw']) ? 'change_pw' : (isset($_GET['logout']) ? 'logout' : false));
  switch ($type) {
    case 'change_name':
      $name = 'Смена имени';
      break;
    case 'change_pw':
      $name = 'Смена пароля';
      break;
    case 'logout':
      $name = 'Выход';
      break;
    default:
      $name = 'Настройки';
      $type = false;
      break;
  }

  $flash = \core\Core::getFlash('settings');
  $error = is_array($flash) ? ($flash['error'] ?? false) : false;
  $success = is_array($flash) ? ($flash['success'] ?? false) : false;

  // Initial account setup if password is still temporary ('time')
  if ($core->isTemporaryAccount() && isset($_POST['password']) && isset($_POST['name'])) {
    if (!\core\Security::verifyCsrfToken()) {
      \core\Core::setFlash('settings', ['error' => 'Недействительный токен запроса.']);
    } else {
      $newName = trim($_POST['name'] ?? '');
      $password = trim($_POST['password'] ?? '');
      $email = trim($_POST['email'] ?? '');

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
        $existing = $core->getUser(null, $newName, false);
        if ($existing && (int)$existing['id'] !== (int)$core->user['id']) {
          $err = 'Это имя уже занято.';
        } else {
          $core->set($core->user['id'], 'name', $newName);
          $core->set($core->user['id'], 'password', $password);
          if ($email !== '') $core->set($core->user['id'], 'email', $email);
          $core->add($core->user['id'], 'coin', 15);
          \core\Core::setFlash('settings', ['success' => 'Профиль успешно сохранен! Вам начислено 15 монет.']);
        }
      }
      if ($err !== false) {
        \core\Core::setFlash('settings', ['error' => $err]);
      }
    }
    header('Location: /settings');
    exit;
  }

  if ($core->user['level'] >= 5 || $core->isTemporaryAccount()) {
    if ($type === 'change_name' && isset($_POST['name'])) {
      if (!\core\Security::verifyCsrfToken()) {
        \core\Core::setFlash('settings', ['error' => 'Недействительный токен запроса.']);
      } else {
        $p_name = trim($_POST['name'] ?? '');
        if ($core->user['name'] !== $p_name) {
          $len_name = mb_strlen($p_name);
          if ($len_name > 13 || $len_name < 3) {
            \core\Core::setFlash('settings', ['error' => 'Имя может быть от 3 до 13 символов.']);
          } else {
            $existing = $core->getUser(null, $p_name, false);
            if ($existing && (int)$existing['id'] !== (int)$core->user['id']) {
              \core\Core::setFlash('settings', ['error' => 'Это имя уже занято.']);
            } elseif (!$core->spend((int)$core->user['id'], 'coin', 1000)) {
              $n = max(1, 1000 - (int)$core->user['coin']);
              \core\Core::setFlash('settings', ['error' => 'Вам не хватает ' . $n . ' монет.']);
            } else {
              $core->set($core->user['id'], 'name', $p_name);
              \core\Core::setFlash('settings', ['success' => 'Имя питомца изменено на «' . $p_name . '»!']);
            }
          }
        }
      }
      header('Location: /settings?change_name');
      exit;
    } elseif ($type === 'change_pw' && isset($_POST['pw'])) {
      if (!\core\Security::verifyCsrfToken()) {
        \core\Core::setFlash('settings', ['error' => 'Недействительный токен запроса.']);
      } else {
        $p_pw = trim($_POST['pw'] ?? '');
        $len_pass = mb_strlen($p_pw);
        if ($len_pass > 42 || $len_pass < 8) {
          \core\Core::setFlash('settings', ['error' => 'Пароль может быть от 8 до 42 символов.']);
        } else {
          $core->set($core->user['id'], 'password', $p_pw);
          \core\Core::setFlash('settings', ['success' => 'Пароль успешно изменен!']);
        }
      }
      header('Location: /settings?change_pw');
      exit;
    }
  }

  if ($type === 'logout') {
    \core\Security::clearAuthCookie('token');
    \core\Security::clearAuthCookie('id');
    header('Location: /');
    exit;
  }
