<?php
namespace core;

use PDO;

class Chat {
  public PDO $db;
  private const TEXT_MIN_LENGTH = 2;
  private const TEXT_MAX_LENGTH = 1655;

  public function __construct() {
    $this->db = DB::get();
  }

  public function send(int $from, string $text, $for = null, int $clubId = 0) {
    $trimmedText = trim($text);
    if (mb_strlen($trimmedText) < self::TEXT_MIN_LENGTH || mb_strlen($trimmedText) > self::TEXT_MAX_LENGTH) {
      return 'Длина сообщения должна быть от ' . self::TEXT_MIN_LENGTH . ' до ' . self::TEXT_MAX_LENGTH . ' символов.';
    }

    $sanitizedText = htmlspecialchars($trimmedText, ENT_QUOTES, 'UTF-8');
    $sanitizedText = str_replace("\r\n", "[br]", $sanitizedText);

    if ($clubId > 0) {
      $stmt = $this->db->prepare("
        INSERT INTO club_chat (`club_id`, `from`, `for`, `text`, `time`)
        VALUES (:club_id, :from, :for, :text, :time)
      ");
      $stmt->execute([
        ':club_id' => $clubId,
        ':from'    => $from,
        ':for'     => $for,
        ':text'    => $sanitizedText,
        ':time'    => time()
      ]);
      return false;
    }

    $stmt = $this->db->prepare("
      INSERT INTO chat (`from`, `for`, `text`, `time`)
      VALUES (:from, :for, :text, :time)
    ");
    $stmt->execute([
      ':from' => $from,
      ':for'  => $for,
      ':text' => $sanitizedText,
      ':time' => time()
    ]);
    return false;
  }

  public function getMessages(int $page = 1, int $perPage = 14, int $clubId = 0): array {
    $offset = max(0, ($page - 1) * $perPage);
    if ($clubId > 0) {
      $stmt = $this->db->prepare("
        SELECT c.*, u.name as user_name, u.pet as user_pet, u.online_time as user_online_time, u.settings as user_settings
        FROM club_chat c
        LEFT JOIN users u ON c.`from` = u.id
        WHERE c.club_id = :club_id
        ORDER BY c.time DESC, c.id DESC
        LIMIT :limit OFFSET :offset
      ");
      $stmt->bindValue(':club_id', $clubId, PDO::PARAM_INT);
      $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
      $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
      $stmt->execute();
      return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    $stmt = $this->db->prepare("
      SELECT c.*, u.name as user_name, u.pet as user_pet, u.online_time as user_online_time, u.settings as user_settings
      FROM chat c
      LEFT JOIN users u ON c.`from` = u.id
      ORDER BY c.time DESC, c.id DESC
      LIMIT :limit OFFSET :offset
    ");
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function getTotalPages(int $perPage = 14, int $clubId = 0): int {
    if ($perPage <= 0) return 1;
    if ($clubId > 0) {
      $stmt = $this->db->prepare("SELECT COUNT(id) FROM club_chat WHERE club_id = :club_id");
      $stmt->execute([':club_id' => $clubId]);
    } else {
      $stmt = $this->db->prepare("SELECT COUNT(id) FROM chat");
      $stmt->execute();
    }
    $totalMessages = (int)$stmt->fetchColumn();
    return max(1, (int)ceil($totalMessages / $perPage));
  }
}
