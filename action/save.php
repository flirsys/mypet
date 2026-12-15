<?php
$page_title = 'Сохранение';
$error = null;
$old_name = '';
$old_email = '';

if (!$core->isTemporaryAccount()) {
  header('Location: /settings');
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'], $_POST['password'])) {
  $name = trim((string)($_POST['name'] ?? ''));
  $password = trim((string)($_POST['password'] ?? ''));
  $email = trim((string)($_POST['email'] ?? ''));
  $old_name = $name;
  $old_email = $email;

  if (!\core\Security::verifyCsrfToken()) {
    $error = 'Недействительный токен безопасности. Обновите страницу.';
  } else {
    $lenName = mb_strlen($name);
    $lenPass = mb_strlen($password);

    if ($lenName < 3 || $lenName > 13) {
      $error = 'Имя может быть от 3 до 13 символов.';
    } elseif ($lenPass < 8 || $lenPass > 42) {
      $error = 'Пароль может быть от 8 до 42 символов.';
    } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $error = 'Указан неверный E-mail.';
    } else {
      $uid = (int)$core->user['id'];
      $db = $core->db;
      $db->exec('BEGIN IMMEDIATE');
      try {
        $stmtSelf = $db->prepare("SELECT password FROM users WHERE id = :uid LIMIT 1");
        $stmtSelf->execute([':uid' => $uid]);
        $curPass = (string)($stmtSelf->fetchColumn() ?: '');

        if (!\core\Security::verifyPassword('time', $curPass)) {
          $db->exec('ROLLBACK');
          header('Location: /settings');
          exit;
        }

        $stmtDup = $db->prepare("SELECT id FROM users WHERE LOWER(`name`) = LOWER(:name) AND id != :uid LIMIT 1");
        $stmtDup->execute([':name' => $name, ':uid' => $uid]);
        if ($stmtDup->fetchColumn()) {
          $db->exec('ROLLBACK');
          $error = 'Это имя уже занято другим игроком.';
        } else {
          $hashedPass = \core\Security::hashPassword($password);
          $stmtUpd = $db->prepare("UPDATE users SET `name` = :name, `password` = :pass, `email` = CASE WHEN :email != '' THEN :email ELSE `email` END, `coin` = `coin` + 15 WHERE `id` = :uid AND `password` = :old_pass");
          $stmtUpd->execute([
            ':name'     => $name,
            ':pass'     => $hashedPass,
            ':email'    => $email,
            ':uid'      => $uid,
            ':old_pass' => $curPass,
          ]);
          if ($stmtUpd->rowCount() > 0) {
            $db->exec('COMMIT');
            $_SESSION['flash_ok'] = 'Профиль успешно сохранён! Вам начислено 15 монет.';
            header('Location: /');
            exit;
          } else {
            $db->exec('ROLLBACK');
            header('Location: /settings');
            exit;
          }
        }
      } catch (\Throwable $e) {
        try { $db->exec('ROLLBACK'); } catch (\Throwable $_) {}
        $error = 'Ошибка при сохранении профиля.';
      }
    }
  }
}
