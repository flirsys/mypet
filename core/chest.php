<?php
namespace core;

use PDO;
class Chest {
  public $db;
  private static ?array $setsCache = null;

  public function __construct(){
    $this->db = DB::get();
  }

  public function setSql() {
    $this->db->query("CREATE TABLE IF NOT EXISTS chest(
      `id`    INTEGER PRIMARY KEY AUTOINCREMENT,
      `owner` INTEGER NOT NULL,
      `type`  TEXT NOT NULL,
      `item`  TEXT NOT NULL,
      `time`  INTEGER DEFAULT 0
    );");
    $this->db->exec("CREATE INDEX IF NOT EXISTS idx_chest_owner ON chest(`owner`);");
  }

  public function getAll($ownerId) {
    $sql = "SELECT * FROM chest WHERE owner = :owner ORDER BY time";
    $stmt =  $this->db->prepare($sql);
    $stmt->bindValue(':owner', $ownerId, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
  public function getAllC($ownerId) {
    $sql = "SELECT COUNT(*) FROM chest WHERE owner = :owner";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':owner', $ownerId, PDO::PARAM_INT);
    $stmt->execute();
    return (int)$stmt->fetchColumn();
  }

  
  public function get($id, $userID) {
    $sql = "SELECT * FROM `chest` WHERE `id` = :id LIMIT 1";
    $stmt = $this->db->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$item || $item['owner'] != $userID) return false;
    return $item;
  }

  public function add($owner, $type, $item) {
    $stmtReg = $this->db->prepare("INSERT INTO chest(
      `owner`, `type`, `item`, `time`
    ) VALUES (
      :owner, :type, :item, :time
    )");
    $stmtReg->execute([
      ':owner' => $owner,
      ':type' => $type,
      ':item' => $item,
      ':time' => time()
    ]);
    return $this->db->lastInsertId();
  }

  public function remove($id) {
    $sql = "DELETE FROM chest WHERE id = :id";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    return $stmt->execute();
  }

  public function getItem($type, $item) {
    if (!empty($type) && $type[0] === 'c') {
      if (self::$setsCache === null) {
        require DIR . '/icl/sets.php';
        self::$setsCache = $sets_list ?? [];
      }
      $str = (int) substr($type, 1);
      if (isset(self::$setsCache[$item][$str])) {
        $i = self::$setsCache[$item][$str];
        $icon = $i['name'];
        $name = $i['ru'];
        $beauty = self::$setsCache[$item]['beauty'] ?? 0;
        return ['type' => 'cloth', 'icon' => $icon, 'name' => $name, 'beauty' => $beauty, 'price' => floor((self::$setsCache[$item]['price'] ?? 0) * 0.75)];
      }
    }
    return null;
  }

}