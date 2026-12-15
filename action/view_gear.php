<?php
$id = (int)($_GET['pet_id'] ?? $_GET['id'] ?? 0);
header('Location: /gear' . ($id ? '?id=' . $id : ''));
exit;
