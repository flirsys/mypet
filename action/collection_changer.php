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
  $_SESSION['club_notice'] = 'Обменник коллекций доступен только участникам клуба. Вступите в клуб или создайте свой!';
  header('Location: /club');
  exit;
}

$backParam = (($_REQUEST['back'] ?? '') === 'club') ? '?back=club' : '';
$isBanned = $core->isBanned();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if ($isBanned) {
    $_SESSION['ex_error'] = $core->getBanMessage();
    header('Location: /collection_changer' . $backParam);
    exit;
  }
  if (!\core\Security::verifyCsrfToken()) {
    $_SESSION['ex_error'] = 'Недействительный токен запроса.';
    header('Location: /collection_changer' . $backParam);
    exit;
  }

  // Handle accept
  if (isset($_POST['accept_trade'])) {
    $exId = (int)$_POST['accept_trade'];
    $res = $collModel->acceptExchange($exId, $myId);
    if (is_array($res) && !empty($res['success'])) {
      $_SESSION['ex_success'] = 'Обмен успешно завершён!';
    } else {
      $_SESSION['ex_error'] = is_string($res) ? $res : 'Ошибка обмена.';
    }
    header('Location: /collection_changer' . $backParam);
    exit;
  }

  // Handle cancel
  if (isset($_POST['cancel_trade'])) {
    $exId = (int)$_POST['cancel_trade'];
    $res = $collModel->cancelExchange($exId, $myId);
    if (is_array($res) && !empty($res['success'])) {
      $_SESSION['ex_success'] = 'Предложение отменено, часть возвращена.';
    } else {
      $_SESSION['ex_error'] = is_string($res) ? $res : 'Ошибка отмены.';
    }
    header('Location: /collection_changer' . $backParam);
    exit;
  }

  // Handle create
  if (isset($_POST['create_trade']) || isset($_POST['create_offer'])) {
    $wantColl = (int)($_SESSION['changer_want_col'] ?? 0);
    $wantPart = (int)($_SESSION['changer_want_part'] ?? 0);
    $giveColl = (int)($_SESSION['changer_give_col'] ?? 0);
    $givePart = (int)($_SESSION['changer_give_part'] ?? 0);

    if (!$wantColl || !$wantPart || !$giveColl || !$givePart) {
      $_SESSION['ex_error'] = 'Выберите части, которые хотите получить и отдать.';
    } else {
      $res = $collModel->createExchange($clubId, $myId, $wantColl, $wantPart, $giveColl, $givePart);
      if (is_array($res) && !empty($res['success'])) {
        unset($_SESSION['changer_want_col'], $_SESSION['changer_want_part'], $_SESSION['changer_give_col'], $_SESSION['changer_give_part']);
        $_SESSION['ex_success'] = 'Предложение успешно размещено!';
      } else {
        $_SESSION['ex_error'] = is_string($res) ? $res : 'Ошибка размещения предложения.';
      }
    }
    header('Location: /collection_changer' . $backParam);
    exit;
  }
}

if (!empty($_SESSION['ex_success'])) {
  $success = $_SESSION['ex_success'];
  unset($_SESSION['ex_success']);
}
if (!empty($_SESSION['ex_error'])) {
  $error = $_SESSION['ex_error'];
  unset($_SESSION['ex_error']);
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
