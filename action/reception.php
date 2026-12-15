<?php
$clubModel = new \core\Club();
$myId = (int)($core->user['id'] ?? 0);

$clubId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$club = $clubId ? $clubModel->getClub($clubId) : $clubModel->getUserClub($myId);

if (!$club) {
  header('Location: /club');
  exit;
}

// Handle non-member applying to join the club BEFORE officer check
if (isset($_GET['apply'])) {
  if ((int)$core->user['level'] < 5) {
    $_SESSION['club_notice'] = 'Вступать в клубы можно с 5 уровня.';
  } else {
    $res = $clubModel->requestJoin((int)$club['id'], $myId);
    $_SESSION['club_notice'] = (is_array($res) && !empty($res['success']))
      ? 'Заявка на вступление в клуб успешно отправлена!'
      : (is_string($res) ? $res : 'Не удалось отправить заявку.');
  }
  header('Location: /club?id=' . $club['id']);
  exit;
}

$member = $clubModel->getMember((int)$club['id'], $myId);
if (!$member || (int)$member['role'] < \core\Club::ROLE_CURATOR) {
  header('Location: /club?id=' . $club['id']);
  exit;
}

$page_title = 'Желающие вступить в клуб';
$error = false;
$success = false;

if (isset($_GET['accept'])) {
  $applicantId = (int)$_GET['accept'];
  $res = $clubModel->acceptRequest((int)$club['id'], $myId, $applicantId);
  if (is_array($res) && !empty($res['success'])) {
    header('Location: /reception?id=' . $club['id']);
    exit;
  } else {
    $error = is_string($res) ? $res : 'Ошибка при приеме игрока.';
  }
} elseif (isset($_GET['reject'])) {
  $applicantId = (int)$_GET['reject'];
  $clubModel->rejectRequest((int)$club['id'], $myId, $applicantId);
  header('Location: /reception?id=' . $club['id']);
  exit;
}

$requests = $clubModel->getRequests((int)$club['id']);
