<?php
$clubModel = new \core\Club();
$myId = (int)($core->user['id'] ?? 0);

$clubId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$club = $clubId ? $clubModel->getClub($clubId) : $clubModel->getUserClub($myId);

if (!$club) {
  header('Location: /club');
  exit;
}

$member = $clubModel->getMember((int)$club['id'], $myId);
if (!$member) {
  header('Location: /club?id=' . $club['id']);
  exit;
}

$myRole = (int)$member['role'];
$member['role_name'] = \core\Club::$roleNames[$myRole] ?? 'Участник';
$roleRankNum = \core\Club::$roleToRank[$myRole] ?? 6;
$roleDesc = \core\Club::$rankDescriptions[$roleRankNum] ?? '';
$club['members_count'] = $clubModel->getMembersCount((int)$club['id']);
$pendingRequestsCount = ($myRole >= \core\Club::ROLE_CURATOR) ? $clubModel->getPendingRequestsCount((int)$club['id']) : 0;

$page_title = 'Настройки клуба';
$tab = $_GET['tab'] ?? 'main';
$tabMinRole = [
  'main' => \core\Club::ROLE_NOVICE,
  'members' => \core\Club::ROLE_CURATOR,
  'hint' => \core\Club::ROLE_CURATOR,
  'about' => \core\Club::ROLE_DEPUTY,
  'gerb' => \core\Club::ROLE_DEPUTY,
  'rename' => \core\Club::ROLE_DIRECTOR,
];
if (!isset($tabMinRole[$tab]) || $myRole < $tabMinRole[$tab]) {
  $tab = 'main';
}

$flash = \core\Core::getFlash('club_settings');
$error = is_array($flash) ? ($flash['error'] ?? false) : false;
$success = is_array($flash) ? ($flash['success'] ?? false) : false;

$isBanned = $core->isBanned();
$canClaimLead = $clubModel->canClaimLeadership((int)$club['id'], $myId);
$settingsUrl = '/club_settings?id=' . (int)$club['id'] . ($tab !== 'main' ? '&tab=' . $tab : '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!\core\Security::verifyCsrfToken()) {
    \core\Core::setFlash('club_settings', ['error' => 'Недействительный токен запроса.']);
    header('Location: ' . $settingsUrl);
    exit;
  }

  $action = $_POST['action'] ?? '';
  $isPublishingAction = ($action === 'rename' || isset($_POST['club_rename']) || $action === 'about' || isset($_POST['club_about']) || $action === 'hint' || isset($_POST['club_hint']));
  if ($isBanned && $isPublishingAction) {
    \core\Core::setFlash('club_settings', ['error' => $core->getBanMessage()]);
    header('Location: ' . $settingsUrl);
    exit;
  }

  if (isset($_POST['buy_gerb'])) {
    if ((int)$member['role'] >= \core\Club::ROLE_DEPUTY) {
      $gerbId = (int)$_POST['buy_gerb'];
      $res = $clubModel->setGerb((int)$club['id'], $myId, $gerbId);
      if (is_array($res) && !empty($res['success'])) {
        \core\Core::setFlash('club_settings', ['success' => 'Герб клуба успешно установлен!']);
      } else {
        \core\Core::setFlash('club_settings', ['error' => is_string($res) ? $res : 'Ошибка смены герба.']);
      }
    }
    header('Location: /club_settings?id=' . (int)$club['id'] . '&tab=gerb');
    exit;
  }

  if (isset($_POST['claim_leader'])) {
    if ($canClaimLead) {
      $res = $clubModel->claimLeadership((int)$club['id'], $myId);
      if (is_array($res) && !empty($res['success'])) {
        \core\Core::setFlash('club_settings', ['success' => 'Вы стали новым Директором клуба!']);
      } else {
        \core\Core::setFlash('club_settings', ['error' => is_string($res) ? $res : 'Не удалось принять руководство.']);
      }
    }
    header('Location: /club_settings?id=' . (int)$club['id']);
    exit;
  }

  if (($action === 'rename' || isset($_POST['club_rename'])) && (int)$member['role'] >= \core\Club::ROLE_DIRECTOR) {
    $newName = trim((string)($_POST['new_name'] ?? $_POST['name'] ?? ''));
    $res = $clubModel->renameClub((int)$club['id'], $myId, $newName);
    if (is_array($res) && !empty($res['success'])) {
      \core\Core::setFlash('club_settings', ['success' => 'Название клуба успешно изменено!']);
    } else {
      \core\Core::setFlash('club_settings', ['error' => is_string($res) ? $res : 'Ошибка переименования.']);
    }
    header('Location: /club_settings?id=' . (int)$club['id'] . '&tab=rename');
    exit;
  }

  if (($action === 'about' || isset($_POST['club_about'])) && (int)$member['role'] >= \core\Club::ROLE_DEPUTY) {
    $aboutText = trim((string)($_POST['about'] ?? ''));
    $res = $clubModel->setAbout((int)$club['id'], $myId, $aboutText);
    if (is_array($res) && !empty($res['success'])) {
      \core\Core::setFlash('club_settings', ['success' => 'Информация о клубе обновлена!']);
    } else {
      \core\Core::setFlash('club_settings', ['error' => is_string($res) ? $res : 'Ошибка сохранения.']);
    }
    header('Location: /club_settings?id=' . (int)$club['id'] . '&tab=about');
    exit;
  }

  if (($action === 'hint' || isset($_POST['club_hint'])) && (int)$member['role'] >= \core\Club::ROLE_CURATOR) {
    $text = trim((string)($_POST['hint'] ?? $_POST['text'] ?? ''));
    $res = $clubModel->setHint((int)$club['id'], $myId, $text);
    if (is_array($res) && !empty($res['success'])) {
      \core\Core::setFlash('club_settings', ['success' => 'Объявление клуба обновлено!']);
    } else {
      \core\Core::setFlash('club_settings', ['error' => is_string($res) ? $res : 'Ошибка создания объявления.']);
    }
    header('Location: /club_settings?id=' . (int)$club['id'] . '&tab=hint');
    exit;
  }

  header('Location: ' . $settingsUrl);
  exit;
}

$clubMembers = [];
if ($tab === 'members') {
  $clubMembers = $clubModel->getMembers((int)$club['id'], 1, 100);
}
