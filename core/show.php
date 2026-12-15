<?php
namespace core;

use PDO;
class Show {
  public $db;
  public $user = false;

  public function __construct(){
    $this->db = DB::get();
  }

  public function setSql() {
    $this->db->query("CREATE TABLE IF NOT EXISTS show(
      `id`     INTEGER NOT NULL UNIQUE,
      `type`   INTEGER DEFAULT 0,
      `final`  INTEGER DEFAULT 1,
      `go`     INTEGER DEFAULT 0,
      `rating` INTEGER DEFAULT 0,
      `coin`  INTEGER DEFAULT 0
    );");
    $this->db->exec("CREATE INDEX IF NOT EXISTS idx_show_type_final_rating ON show(`type`, `final`, `rating` DESC);");
  }

  function getPage($type, $final, $page, $need_rating = 0): array {
    $limit = 10;
    $offset = ($page - 1) * $limit;
    $sql = "SELECT s.*, u.name as user_name, u.pet as user_pet 
            FROM show s 
            LEFT JOIN users u ON s.id = u.id 
            WHERE s.type = :type AND s.final = :final 
            ORDER BY s.rating DESC, s.id ASC 
            LIMIT :limit OFFSET :offset";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':type', $type, PDO::PARAM_INT);
    $stmt->bindValue(':final', $final, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // If on page 1 and no player has reached need_rating, inject benchmark rivals ahead
    if ($page === 1 && $need_rating > 0) {
      $hasWinner = false;
      foreach ($rows as $r) {
        if ((int)$r['rating'] >= $need_rating) {
          $hasWinner = true;
          break;
        }
      }

      if (!$hasWinner) {
        $benchmarks = [
          [
            'id' => -101,
            'type' => $type,
            'final' => $final,
            'rating' => (int)round($need_rating * 1.05),
            'user_name' => 'Чемпион выставки',
            'user_pet' => 1
          ]
        ];
        $topPlayerRating = !empty($rows) ? (int)$rows[0]['rating'] : 0;
        if ($topPlayerRating < $need_rating * 0.6) {
          $benchmarks[] = [
            'id' => -102,
            'type' => $type,
            'final' => $final,
            'rating' => (int)round($need_rating * 0.85),
            'user_name' => 'Призёр выставки',
            'user_pet' => 2
          ];
        }

        $rows = array_merge($benchmarks, $rows);
        if (count($rows) > $limit) {
          $rows = array_slice($rows, 0, $limit);
        }
      }
    }

    return $rows;
  }

  function getPositionById($id, $type, $final, $need_rating = 0): int {
    $sql = "SELECT rating FROM show WHERE id = :id AND type = :type AND final = :final";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':id' => $id, ':type' => $type, ':final' => $final]);
    $rating = $stmt->fetchColumn();
    if ($rating === false) {
      return -1;
    }
    $rating = (int)$rating;

    $sql = "SELECT COUNT(*) FROM show WHERE type = :type AND final = :final AND (rating > :rating OR (rating = :rating2 AND id < :id))";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':type' => $type, ':rating' => $rating, ':rating2' => $rating, ':id' => $id, ':final' => $final]);
    $count = (int)$stmt->fetchColumn();

    // If player has not reached the winning target rating, they cannot be in 1st place
    if ($need_rating > 0 && $rating < $need_rating) {
      $stmtWin = $this->db->prepare("SELECT COUNT(*) FROM show WHERE type = :type AND final = :final AND rating >= :need_rating");
      $stmtWin->execute([':type' => $type, ':final' => $final, ':need_rating' => $need_rating]);
      $realWinners = (int)$stmtWin->fetchColumn();

      if ($realWinners === 0) {
        $benchmarkRivals = 1;
        if ($rating < $need_rating * 0.6) {
          $benchmarkRivals = 2;
        }
        return $count + 1 + $benchmarkRivals;
      }
    }

    return $count + 1;
  }

  function getPageById($id, $type, $final, $need_rating = 0, $rowsPerPage = 10): int {
    $position = $this->getPositionById($id, $type, $final, $need_rating);
    if ($position === -1) {
      return -1;
    }
    return (int)ceil($position / $rowsPerPage);
  }

  function getMaxPages($type, $final, $rowsPerPage = 10): int {
    $sql = "SELECT COUNT(*) FROM show WHERE type = :type AND final = :final";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':type' => $type, ':final' => $final]);
    $totalRows = $stmt->fetchColumn();  
    return (int) ceil($totalRows / $rowsPerPage);
  }

  // add, set, get
  public function add($id, $what, $value) {
    $allowed = ['final', 'type', 'rating', 'coin'];
    if (!in_array($what, $allowed)) return 'Недопустимое имя';
    $sql = "UPDATE `show` SET `$what` = `$what` + :value WHERE `id` = :id";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':value', (int)$value, PDO::PARAM_INT);
    $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
    $stmt->execute();
    if (is_array($this->user)) {
      $this->user[$what] = (int)($this->user[$what] ?? 0) + (int)$value;
    }
  }
  public function set($id, $what, $value) {
    $allowed = ['final', 'type', 'go', 'rating', 'coin'];
    if (!in_array($what, $allowed)) return 'Недопустимое имя';
    $sql = "UPDATE `show` SET `$what` = :value WHERE `id` = :id";
    $stmt = $this->db->prepare($sql);
    $stmt->bindParam(':value', $value);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    if (is_array($this->user)) {
      $this->user[$what] = $value;
    }
  }
  public function get($id, $what) {
    $allowed = ['final', 'type', 'go', 'rating', 'coin'];
    if (!in_array($what, $allowed)) return 'Недопустимое имя';
    $sql = "SELECT `$what` FROM `show` WHERE `id` = :id LIMIT 1";
    $stmt = $this->db->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ? $result[$what] : null;
  }
  // add, set, get
  
  public function getUser($id, $last = 0) {
    $sql = "SELECT * FROM `show` WHERE `id` = :id LIMIT 1";
    $stmt = $this->db->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if($user == false && $last == false){
      $this->register($id);
      return $this->getUser($id, 1);
    }
    return $user ?: false;
  }

  public function register($id) {
    $stmtReg = $this->db->prepare("INSERT INTO show(`id`) VALUES (:id)");
    $stmtReg->execute([':id' => $id]);
    return $id;
  }
}