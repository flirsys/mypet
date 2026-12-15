<?php
$id = (int)($_GET['pet_id'] ?? $_GET['id'] ?? 0);
header('Location: /cups_medals' . ($id ? '?id=' . $id : ''));
exit;
