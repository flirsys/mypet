<?php
  $page_title = 'Поиск питомца';
  $type = isset($_GET['back']) ? min(max((int)$_GET['back'], 1), 2) : 1;
  if ($type === 1) {
    $back = ['игрокам онлайн', 'online'];
  } else {
    $back = ['рейтингу', 'best'];
  }
  $error = false;
  $old_query = '';
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
    $name = trim((string)($_POST['name'] ?? ''));
    $old_query = $name;
    if ($name === '') {
      $error = 'Введите имя питомца.';
    } else {
      $find = $core->getUser(null, $name, false);
      if (!$find) {
        $error = 'Питомец с таким именем не найден.';
      } else {
        header('Location: /view_profile?pet_id=' . (int)$find['id']);
        exit;
      }
    }
  }