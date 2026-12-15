<?php
$id = (int)($_GET['pet_id'] ?? $_GET['id'] ?? 0);
$myId = (int)($core->user['id'] ?? 0);
header('Location: /cups_medals?type=medals' . ($id > 0 && $id !== $myId ? '&id=' . $id : ''));
exit;
