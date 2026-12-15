<?php
namespace core;

use PDO;

class Leaderboard {
  public PDO $db;

  public function __construct() {
    $this->db = DB::get();
  }

  public function getTopPets(int $page = 1, int $perPage = 15): array {
    $offset = max(0, ($page - 1) * $perPage);
    // Sort primarily by level DESC, exp DESC, id ASC
    $stmt = $this->db->prepare("
      SELECT id, name, pet, level, exp, online_time, settings
      FROM users
      WHERE pet IS NOT NULL
      ORDER BY level DESC, exp DESC, id ASC
      LIMIT :limit OFFSET :offset
    ");
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function getTotalPetsCount(): int {
    return (int)$this->db->query("SELECT COUNT(*) FROM users WHERE pet IS NOT NULL")->fetchColumn();
  }

  public function getUserRank(int $userId): int {
    $stmtUser = $this->db->prepare("SELECT level, exp FROM users WHERE id = :id LIMIT 1");
    $stmtUser->execute([':id' => $userId]);
    $user = $stmtUser->fetch(PDO::FETCH_ASSOC);
    if (!$user) return 0;

    $stmtCount = $this->db->prepare("
      SELECT COUNT(*) FROM users
      WHERE pet IS NOT NULL
        AND (level > :lvl OR (level = :lvl AND exp > :exp) OR (level = :lvl AND exp = :exp AND id < :id))
    ");
    $stmtCount->execute([
      ':lvl' => $user['level'],
      ':exp' => $user['exp'],
      ':id'  => $userId
    ]);
    return (int)$stmtCount->fetchColumn() + 1;
  }

  public function getTopClubs(int $page = 1, int $perPage = 15): array {
    $offset = max(0, ($page - 1) * $perPage);
    $stmt = $this->db->prepare("
      SELECT id, name, level, exp, avatar
      FROM clubs
      ORDER BY level DESC, exp DESC, id ASC
      LIMIT :limit OFFSET :offset
    ");
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function getTotalClubsCount(): int {
    return (int)$this->db->query("SELECT COUNT(*) FROM clubs")->fetchColumn();
  }

  public function getTopCharm(int $page = 1, int $perPage = 15): array {
    $offset = max(0, ($page - 1) * $perPage);
    $stmt = $this->db->prepare("
      SELECT c.user_id, c.rating, c.games_total, u.name, u.pet, u.level
      FROM user_charm c
      JOIN users u ON u.id = c.user_id
      ORDER BY c.rating DESC, c.games_total DESC, c.user_id ASC
      LIMIT :limit OFFSET :offset
    ");
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function getTotalCharmCount(): int {
    return (int)$this->db->query("SELECT COUNT(*) FROM user_charm")->fetchColumn();
  }

  public function getTopRaces(int $page = 1, int $perPage = 15): array {
    $offset = max(0, ($page - 1) * $perPage);
    $stmt = $this->db->prepare("
      SELECT r.user_id, r.rating, r.games_total, u.name, u.pet, u.level
      FROM user_races r
      JOIN users u ON u.id = r.user_id
      ORDER BY r.rating DESC, r.games_total DESC, r.user_id ASC
      LIMIT :limit OFFSET :offset
    ");
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function getTotalRacesCount(): int {
    return (int)$this->db->query("SELECT COUNT(*) FROM user_races")->fetchColumn();
  }
}
