<?php
$clubId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$sort = isset($_GET['sort']) ? (int)$_GET['sort'] : 1;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
header("Location: /club_budget_history?id={$clubId}&sort={$sort}&page={$page}&all=1");
exit;
