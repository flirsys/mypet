<?php
[$user, $_my] = $core->resolveTargetUser($_GET['id'] ?? null);
$isBanned = $core->isBanned();

if ($_my && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save']) && $_POST['save'] == '1') {
  if ($isBanned) {
    \core\Core::setFlash('anketa', ['error' => $core->getBanMessage()]);
    header('Location: /anketa');
    exit;
  }
  if (!\core\Security::verifyCsrfToken()) {
    \core\Core::setFlash('anketa', ['error' => 'Недействительный токен запроса.']);
    header('Location: /anketa');
    exit;
  }

  $bio_me = trim($_POST['about'] ?? '');
  $bio_name = trim($_POST['real_name'] ?? '');
  $bio_gender = ($_POST['player_gender'] ?? '') === 'm' ? 'm' : (($_POST['player_gender'] ?? '') === 'f' ? 'f' : '');
  $bio_city = trim($_POST['city'] ?? '');
  $bio_date = trim($_POST['date'] ?? '');
  $bio_date_y = isset($_POST['show_date']) && $_POST['show_date'] == '1';
  $bio_bio = trim($_POST['status'] ?? '');

  if (mb_strlen($bio_me) > 42) $bio_me = mb_substr($bio_me, 0, 42);
  if (mb_strlen($bio_bio) > 255) $bio_bio = mb_substr($bio_bio, 0, 255);
  if (mb_strlen($bio_name) > 100) $bio_name = mb_substr($bio_name, 0, 100);
  if (mb_strlen($bio_city) > 100) $bio_city = mb_substr($bio_city, 0, 100);

  if ($bio_date !== '') {
    $dateParts = explode('.', $bio_date);
    if (count($dateParts) === 3) {
      $d = (int)$dateParts[0];
      $m = (int)$dateParts[1];
      $y = (int)$dateParts[2];
      if ($y < 1920 || $y > (int)date('Y') || !checkdate($m, $d, $y)) {
        $bio_date = '';
      }
    } else {
      $bio_date = '';
    }
  }

  $dataToSave = [
    'me'     => $bio_me,
    'name'   => $bio_name,
    'gender' => $bio_gender,
    'city'   => $bio_city,
    'date'   => $bio_date,
    'date_y' => $bio_date_y,
    'bio'    => $bio_bio,
  ];
  $core->saveG((int)$core->user['id'], ['bio' => json_encode($dataToSave, JSON_UNESCAPED_UNICODE)]);
  \core\Core::clearRuntimeCaches();
  \core\Core::setFlash('anketa', ['success' => 'Анкета сохранена!']);
  header('Location: /anketa');
  exit;
}

$flash = \core\Core::getFlash('anketa');
$anketaSuccess = is_array($flash) ? ($flash['success'] ?? false) : false;
$anketaError = is_array($flash) ? ($flash['error'] ?? false) : false;

$g_bio = $core->getAllG($user, 'bio') ?: [];
$bio_me     = trim((string)($g_bio['me'] ?? ''));
$bio_name   = trim((string)($g_bio['name'] ?? ''));
$bio_gender = trim((string)($g_bio['gender'] ?? ''));
$bio_city   = trim((string)($g_bio['city'] ?? ''));
$bio_date   = trim((string)($g_bio['date'] ?? ''));
$bio_date_y = !empty($g_bio['date_y']);
$bio_bio    = trim((string)($g_bio['bio'] ?? ''));

$hasAnketa = ($bio_me !== '' || $bio_name !== '' || $bio_gender !== '' || $bio_city !== '' || $bio_date !== '' || $bio_bio !== '');

// Do not allow opening an empty anketa of another player
if (!$_my && !$hasAnketa) {
  header('Location: /view_profile?pet_id=' . (int)$user['id']);
  exit;
}
