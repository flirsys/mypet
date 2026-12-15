<?php
namespace core;

use PDO;

class SpamBlocker {
  private $pdo;
  private $rateWindowSec = 8;       // окно времени для rate (сек)
  private $rateThreshold = 6;       // сколько сообщений в окне = спам
  private $repeatWindowSec = 20;    // окно для повторов (сек)
  private $repeatThreshold = 3;     // сколько одинаковых сообщений за окно = спам
  private $maxMessageAge = 60 * 60; // держим логи сообщений 1 час (чистим)

  public function __construct() {
    $this->pdo = DB::get();
  }

  // Логируем сообщение и проверяем спам — возвращаем true если спам (заблокировано), false если сообщение принято
  public function handleMessage(string $userId, string $message): bool {
    $now = time();
    $stmt = $this->pdo->prepare("INSERT INTO spam_logs (user_id, message, created_at) VALUES (:uid, :msg, :t)");
    $stmt->execute([':uid' => $userId, ':msg' => $message, ':t' => $now]);
    $this->garbageCollectOldMessages();
    if ($this->checkRateSpam($userId, $now)) return true;
    if ($this->checkRepeatSpam($userId, $message, $now)) return true;
    return false;
  }

  private function checkRateSpam(string $userId, int $now): bool {
    $windowStart = $now - $this->rateWindowSec;
    $stmt = $this->pdo->prepare("SELECT COUNT(*) as cnt FROM spam_logs WHERE user_id = :uid AND created_at >= :ws");
    $stmt->execute([':uid' => $userId, ':ws' => $windowStart]);
    $cnt = (int)$stmt->fetchColumn();
    return $cnt >= $this->rateThreshold;
  }

  private function checkRepeatSpam(string $userId, string $message, int $now): bool {
    $windowStart = $now - $this->repeatWindowSec;
    $stmt = $this->pdo->prepare("SELECT COUNT(*) as cnt FROM spam_logs WHERE user_id = :uid AND created_at >= :ws AND message = :msg");
    $stmt->execute([':uid' => $userId, ':ws' => $windowStart, ':msg' => $message]);
    $cnt = (int)$stmt->fetchColumn();
    return $cnt >= $this->repeatThreshold;
  }

  private function garbageCollectOldMessages() {
    $cut = time() - $this->maxMessageAge;
    $stmt = $this->pdo->prepare("DELETE FROM spam_logs WHERE created_at < :cut");
    $stmt->execute([':cut' => $cut]);
  }
}
