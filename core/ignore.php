<?php
namespace core;

use PDO;

class Ignore {
  public static function isIgnored(int $userId, int $targetId): bool {
    if ($userId <= 0 || $targetId <= 0 || $userId === $targetId) return false;
    $db = DB::get();
    $stmt = $db->prepare("SELECT 1 FROM user_ignores WHERE user_id = :uid AND target_id = :tid");
    $stmt->execute([':uid' => $userId, ':tid' => $targetId]);
    return (bool)$stmt->fetchColumn();
  }

  public static function toggleIgnore(int $userId, int $targetId): bool {
    if ($userId <= 0 || $targetId <= 0 || $userId === $targetId) return false;
    $db = DB::get();
    if (self::isIgnored($userId, $targetId)) {
      $stmt = $db->prepare("DELETE FROM user_ignores WHERE user_id = :uid AND target_id = :tid");
      $stmt->execute([':uid' => $userId, ':tid' => $targetId]);
      return false; // Now not ignored
    } else {
      $stmt = $db->prepare("INSERT OR IGNORE INTO user_ignores (user_id, target_id, created_at) VALUES (:uid, :tid, :time)");
      $stmt->execute([':uid' => $userId, ':tid' => $targetId, ':time' => time()]);
      return true; // Now ignored
    }
  }

  public static function getIgnoredIds(int $userId): array {
    if ($userId <= 0) return [];
    $db = DB::get();
    $stmt = $db->prepare("SELECT target_id FROM user_ignores WHERE user_id = :uid");
    $stmt->execute([':uid' => $userId]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN) ?: [];
  }
}
