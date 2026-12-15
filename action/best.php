<?php
$lb = new \core\Leaderboard();
$myId = (int)$core->user['id'];

$tab = 'pets';
if (isset($_GET['club'])) {
  $tab = 'club';
} elseif (isset($_GET['charm'])) {
  $tab = 'charm';
} elseif (isset($_GET['races'])) {
  $tab = 'races';
}

$page_num = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;
$page_title = 'Рейтинг лучших';
$myRank = 0;

if ($tab === 'pets') {
  $total = $lb->getTotalPetsCount();
  $maxPage = (int)ceil($total / $perPage);
  $page_num = min($page_num, max(1, $maxPage));
  $list = $lb->getTopPets($page_num, $perPage);
  $myRank = $lb->getUserRank($myId);
} elseif ($tab === 'club') {
  $total = $lb->getTotalClubsCount();
  $maxPage = (int)ceil($total / $perPage);
  $page_num = min($page_num, max(1, $maxPage));
  $list = $lb->getTopClubs($page_num, $perPage);
  $clubModel = new \core\Club();
  $myClub = $clubModel->getUserClub($myId);
  if ($myClub) {
    $stmtRank = $core->db->prepare("
      SELECT COUNT(*) FROM clubs
      WHERE level > :lvl
         OR (level = :lvl AND exp > :exp)
         OR (level = :lvl AND exp = :exp AND id < :cid)
    ");
    $stmtRank->execute([
      ':lvl' => (int)$myClub['level'],
      ':exp' => (int)$myClub['exp'],
      ':cid' => (int)$myClub['id'],
    ]);
    $myRank = (int)$stmtRank->fetchColumn() + 1;
  }
} elseif ($tab === 'charm') {
  $total = $lb->getTotalCharmCount();
  $maxPage = (int)ceil($total / $perPage);
  $page_num = min($page_num, max(1, $maxPage));
  $list = $lb->getTopCharm($page_num, $perPage);
  $stmtMe = $core->db->prepare("SELECT rating, games_total FROM user_charm WHERE user_id = :uid LIMIT 1");
  $stmtMe->execute([':uid' => $myId]);
  $meCh = $stmtMe->fetch(\PDO::FETCH_ASSOC);
  if ($meCh) {
    $stmtRank = $core->db->prepare("
      SELECT COUNT(*) FROM user_charm
      WHERE rating > :r
         OR (rating = :r AND games_total > :g)
         OR (rating = :r AND games_total = :g AND user_id < :uid)
    ");
    $stmtRank->execute([
      ':r'   => (int)$meCh['rating'],
      ':g'   => (int)$meCh['games_total'],
      ':uid' => $myId,
    ]);
    $myRank = (int)$stmtRank->fetchColumn() + 1;
  }
} elseif ($tab === 'races') {
  $total = $lb->getTotalRacesCount();
  $maxPage = (int)ceil($total / $perPage);
  $page_num = min($page_num, max(1, $maxPage));
  $list = $lb->getTopRaces($page_num, $perPage);
  $stmtMe = $core->db->prepare("SELECT rating, games_total FROM user_races WHERE user_id = :uid LIMIT 1");
  $stmtMe->execute([':uid' => $myId]);
  $meRc = $stmtMe->fetch(\PDO::FETCH_ASSOC);
  if ($meRc) {
    $stmtRank = $core->db->prepare("
      SELECT COUNT(*) FROM user_races
      WHERE rating > :r
         OR (rating = :r AND games_total > :g)
         OR (rating = :r AND games_total = :g AND user_id < :uid)
    ");
    $stmtRank->execute([
      ':r'   => (int)$meRc['rating'],
      ':g'   => (int)$meRc['games_total'],
      ':uid' => $myId,
    ]);
    $myRank = (int)$stmtRank->fetchColumn() + 1;
  }
}
