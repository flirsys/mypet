<?php
$page_title = 'Сохранение';
$error = null;

if (!$core->isTemporaryAccount()) {
  header('Location: /settings');
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'], $_POST['password'])) {
  if (!\core\Security::verifyCsrfToken()) {
    $error = 'Недействительный токен безопасности. Обновите страницу.';
  } else {
    $name = trim($_POST['name'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $email = trim($_POST['email'] ?? '');

    $lenName = mb_strlen($name);
    $lenPass = mb_strlen($password);

    if ($lenName < 3 || $lenName > 13) {
      $error = 'Имя может быть от 3 до 13 символов.';
    } elseif ($lenPass < 8 || $lenPass > 42) {
      $error = 'Пароль может быть от 8 до 42 символов.';
    } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $error = 'Указан неверный E-mail.';
    } else {
      $existing = $core->getUser(null, $name, false);
      if ($existing && (int)$existing['id'] !== (int)$core->user['id']) {
        $error = 'Это имя уже занято другим игроком.';
      } else {
        $core->set($core->user['id'], 'name', $name);
        $core->set($core->user['id'], 'password', $password);
        if ($email !== '') {
          $core->set($core->user['id'], 'email', $email);
        }
        $core->add($core->user['id'], 'coin', 15);
        header('Location: /');
        exit;
      }
    }
  }
}
