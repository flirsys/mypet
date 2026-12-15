<?php
  $error = false;
  $old_name = '';
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name']) && isset($_POST['password'])) {
    $old_name = trim((string)($_POST['name'] ?? ''));
    if (!\core\Security::verifyCsrfToken()) {
      $error = 'Недействительный токен безопасности. Обновите страницу.';
    } else {
      $p_pw = (string)($_POST['password'] ?? '');
      $error = $core->login($old_name, $p_pw);
    }
  }