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

$member['role_name'] = \core\Club::$roleNames[(int)$member['role']] ?? 'Участник';
$club['members_count'] = $clubModel->getMembersCount((int)$club['id']);

$page_title = 'Настройки клуба';
$tab = $_GET['tab'] ?? 'main';
$allowedTabs = ['main', 'about', 'hint', 'gerb', 'rename'];
if (!in_array($tab, $allowedTabs, true)) $tab = 'main';

$flash = \core\Core::getFlash('club_settings');
$error = is_array($flash) ? ($flash['error'] ?? false) : false;
$success = is_array($flash) ? ($flash['success'] ?? false) : false;

$settingsUrl = '/club_settings?id=' . (int)$club['id'] . ($tab !== 'main' ? '&tab=' . $tab : '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!\core\Security::verifyCsrfToken()) {
    \core\Core::setFlash('club_settings', ['error' => 'Недействительный токен запроса.']);
  } else {
    $action = $_POST['action'] ?? $tab;

    if ($action === 'rename' && (int)$member['role'] >= \core\Club::ROLE_DIRECTOR) {
      $newName = trim($_POST['name'] ?? '');
      $res = $clubModel->renameClub((int)$club['id'], $myId, $newName);
      if (is_array($res) && !empty($res['success'])) {
        \core\Core::setFlash('club_settings', ['success' => 'Название клуба успешно изменено!']);
      } else {
        \core\Core::setFlash('club_settings', ['error' => is_string($res) ? $res : 'Ошибка переименования.']);
      }
    } elseif ($action === 'about' && (int)$member['role'] >= \core\Club::ROLE_DEPUTY) {
      $aboutText = trim($_POST['about'] ?? '');
      $res = $clubModel->setAbout((int)$club['id'], $myId, $aboutText);
      if (is_array($res) && !empty($res['success'])) {
        \core\Core::setFlash('club_settings', ['success' => 'Информация о клубе обновлена!']);
      } else {
        \core\Core::setFlash('club_settings', ['error' => is_string($res) ? $res : 'Ошибка сохранения.']);
      }
    } elseif ($action === 'hint' && (int)$member['role'] >= \core\Club::ROLE_CURATOR) {
      $text = trim($_POST['text'] ?? '');
      $res = $clubModel->setHint((int)$club['id'], $myId, $text);
      if (is_array($res) && !empty($res['success'])) {
        \core\Core::setFlash('club_settings', ['success' => 'Объявление клуба обновлено!']);
      } else {
        \core\Core::setFlash('club_settings', ['error' => is_string($res) ? $res : 'Ошибка создания объявления.']);
      }
    }
  }
  header('Location: ' . $settingsUrl);
  exit;
}

$canClaimLead = $clubModel->canClaimLeadership((int)$club['id'], $myId);
if (isset($_GET['claim_leader'])) {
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

if (isset($_GET['gerb_id'])) {
  if ((int)$member['role'] >= \core\Club::ROLE_DEPUTY) {
    $gerbId = (int)$_GET['gerb_id'];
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
