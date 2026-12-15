<?php
$clubModel = new \core\Club();
$myId = (int)($core->user['id'] ?? 0);

$requestedId = isset($_GET['id']) ? (int)$_GET['id'] : null;
$club = $requestedId ? $clubModel->getClub($requestedId) : $clubModel->getUserClub($myId);

if (!$club || !$clubModel->getMember((int)$club['id'], $myId)) {
  header('Location: /club' . ($club ? '?id=' . (int)$club['id'] : ''));
  exit;
}

$page_title = 'Копилка клуба ' . htmlspecialchars($club['name']);
$flash = \core\Core::getFlash('club_budget');
$error = is_array($flash) ? ($flash['error'] ?? false) : false;
$success = is_array($flash) ? ($flash['success'] ?? false) : false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!\core\Security::verifyCsrfToken()) {
    \core\Core::setFlash('club_budget', ['error' => 'Недействительный токен запроса.']);
  } else {
    $coin = max(0, (int)($_POST['coin'] ?? 0));
    $heart = max(0, (int)($_POST['heart'] ?? 0));
    $res = $clubModel->addBudget((int)$club['id'], $myId, $coin, $heart);
    if (is_array($res) && !empty($res['success'])) {
      \core\Core::setFlash('club_budget', ['success' => 'Копилка успешно пополнена!']);
    } else {
      \core\Core::setFlash('club_budget', ['error' => is_string($res) ? $res : 'Ошибка при пополнении копилки.']);
    }
  }
  header('Location: /club_budget?id=' . (int)$club['id']);
  exit;
}
