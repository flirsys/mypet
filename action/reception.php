<?php
$reqLevel = \core\Core::getLevelGate('club');
if ((int)($core->user['level'] ?? 1) < $reqLevel) {
  $_SESSION['flash_err'] = 'Клубы доступны с ' . $reqLevel . ' уровня.';
  header('Location: /');
  exit;
}

$clubModel = new \core\Club();
$myId = (int)($core->user['id'] ?? 0);

$clubId = isset($_POST['club_id']) ? (int)$_POST['club_id'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);
$club = $clubId ? $clubModel->getClub($clubId) : $clubModel->getUserClub($myId);

if (!$club) {
  header('Location: /club');
  exit;
}

$isBanned = $core->isBanned();
// Handle non-member applying to join the club via POST + CSRF BEFORE officer check
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply'])) {
  if ($isBanned) {
    $_SESSION['flash_err'] = $core->getBanMessage();
  } elseif (!\core\Security::verifyCsrfToken()) {
    $_SESSION['club_notice'] = 'Недействительный токен запроса.';
  } elseif ((int)$core->user['level'] < $reqLevel) {
    $_SESSION['club_notice'] = 'Вступать в клубы можно с ' . $reqLevel . ' уровня.';
  } else {
    $res = $clubModel->requestJoin((int)$club['id'], $myId);
    $_SESSION['club_notice'] = (is_array($res) && !empty($res['success']))
      ? 'Заявка на вступление в клуб успешно отправлена!'
      : (is_string($res) ? $res : 'Не удалось отправить заявку.');
  }
  header('Location: /club?id=' . (int)$club['id']);
  exit;
}

$member = $clubModel->getMember((int)$club['id'], $myId);
if (!$member || (int)$member['role'] < \core\Club::ROLE_CURATOR) {
  header('Location: /club?id=' . (int)$club['id']);
  exit;
}

$page_title = 'Желающие вступить в клуб';
$flash = \core\Core::getFlash('reception');
$error = is_array($flash) ? ($flash['error'] ?? false) : false;
$success = is_array($flash) ? ($flash['success'] ?? false) : false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if ($isBanned) {
    \core\Core::setFlash('reception', ['error' => $core->getBanMessage()]);
  } elseif (!\core\Security::verifyCsrfToken()) {
    \core\Core::setFlash('reception', ['error' => 'Недействительный токен запроса.']);
  } elseif (isset($_POST['accept_user'])) {
    $applicantId = (int)$_POST['accept_user'];
    $res = $clubModel->acceptRequest((int)$club['id'], $myId, $applicantId);
    if (is_array($res) && !empty($res['success'])) {
      \core\Core::setFlash('reception', ['success' => 'Игрок принят в клуб!']);
    } else {
      \core\Core::setFlash('reception', ['error' => is_string($res) ? $res : 'Ошибка при приёме игрока.']);
    }
  } elseif (isset($_POST['reject_user'])) {
    $applicantId = (int)$_POST['reject_user'];
    $clubModel->rejectRequest((int)$club['id'], $myId, $applicantId);
    \core\Core::setFlash('reception', ['success' => 'Заявка отклонена.']);
  }
  header('Location: /reception?id=' . (int)$club['id']);
  exit;
}

$requests = $clubModel->getRequests((int)$club['id']);
