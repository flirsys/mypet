<?php
$collModel = new \core\Collection();
$clubModel = new \core\Club();
$myId = (int)($core->user['id'] ?? 0);

$page_title = 'Обменник Коллекций';
$error = false;
$success = false;

$userClub = $clubModel->getUserClub($myId);
$clubId = $userClub ? (int)$userClub['id'] : 0;

if (!$clubId) {
  header('Location: /club');
  exit;
}

// Handle accept
if (isset($_GET['accept'])) {
  $exId = (int)$_GET['accept'];
  $res = $collModel->acceptExchange($exId, $myId);
  if (is_array($res) && !empty($res['success'])) {
    $_SESSION['ex_success'] = 'Обмен успешно завершен!';
    header('Location: /collection_changer');
    exit;
  } else {
    $error = is_string($res) ? $res : 'Ошибка обмена.';
  }
}

// Handle cancel
if (isset($_GET['cancel'])) {
  $exId = (int)$_GET['cancel'];
  $res = $collModel->cancelExchange($exId, $myId);
  if (is_array($res) && !empty($res['success'])) {
    $_SESSION['ex_success'] = 'Предложение отменено, часть возвращена.';
    header('Location: /collection_changer');
    exit;
  } else {
    $error = is_string($res) ? $res : 'Ошибка отмены.';
  }
}

// Handle create
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_offer'])) {
  $wantColl = (int)($_SESSION['changer_want_col'] ?? 0);
  $wantPart = (int)($_SESSION['changer_want_part'] ?? 0);
  $giveColl = (int)($_SESSION['changer_give_col'] ?? 0);
  $givePart = (int)($_SESSION['changer_give_part'] ?? 0);

  if (!$wantColl || !$wantPart || !$giveColl || !$givePart) {
    $error = 'Выберите части, которые хотите получить и отдать.';
  } else {
    $res = $collModel->createExchange($clubId, $myId, $wantColl, $wantPart, $giveColl, $givePart);
    if (is_array($res) && !empty($res['success'])) {
      unset($_SESSION['changer_want_col'], $_SESSION['changer_want_part'], $_SESSION['changer_give_col'], $_SESSION['changer_give_part']);
      $_SESSION['ex_success'] = 'Предложение успешно размещено!';
      header('Location: /collection_changer');
      exit;
    } else {
      $error = is_string($res) ? $res : 'Ошибка размещения предложения.';
    }
  }
}

if (!empty($_SESSION['ex_success'])) {
  $success = $_SESSION['ex_success'];
  unset($_SESSION['ex_success']);
}

$myOffer = $collModel->getUserExchange($clubId, $myId);
$availableOffers = $collModel->getClubExchanges($clubId);

// Filter out my offer from available
$otherOffers = array_filter($availableOffers, fn($o) => (int)$o['user_id'] !== $myId);

// Check if user has selected want/give in session
$wantCol = $_SESSION['changer_want_col'] ?? null;
$wantPart = $_SESSION['changer_want_part'] ?? null;
$giveCol = $_SESSION['changer_give_col'] ?? null;
$givePart = $_SESSION['changer_give_part'] ?? null;
