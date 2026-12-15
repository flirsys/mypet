<?php
namespace core;

class Security {
  public static function initSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }
  }

  public static function getCsrfToken(): string {
    self::initSession();
    if (empty($_SESSION['csrf_token'])) {
      $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
  }

  public static function verifyCsrfToken(?string $token = null): bool {
    self::initSession();
    $provided = $token ?? ($_POST['csrf_token'] ?? $_GET['csrf_token'] ?? null);
    if (!$provided || empty($_SESSION['csrf_token'])) {
      return false;
    }
    return hash_equals($_SESSION['csrf_token'], (string)$provided);
  }

  public static function csrfField(): string {
    $token = htmlspecialchars(self::getCsrfToken(), ENT_QUOTES, 'UTF-8');
    return '<input type="hidden" name="csrf_token" value="' . $token . '">';
  }

  public static function hashPassword(string $password): string {
    return password_hash($password, PASSWORD_DEFAULT);
  }

  public static function verifyPassword(string $password, string $storedHashOrPlain): bool {
    if (password_verify($password, $storedHashOrPlain)) {
      return true;
    }
    // Backward compatibility for existing plaintext passwords
    return hash_equals($storedHashOrPlain, $password);
  }

  public static function needsRehash(string $storedHashOrPlain): bool {
    // If it's not a password_hash or uses old cost
    if (!str_starts_with($storedHashOrPlain, '$2y$') && !str_starts_with($storedHashOrPlain, '$2a$')) {
      return true;
    }
    return password_needs_rehash($storedHashOrPlain, PASSWORD_DEFAULT);
  }

  public static function setAuthCookie(string $name, string $value, int $expire = 0, string $path = '/'): void {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);
    setcookie($name, $value, [
      'expires'  => $expire,
      'path'     => $path,
      'domain'   => '',
      'secure'   => $isHttps,
      'httponly' => true,
      'samesite' => 'Lax'
    ]);
    $_COOKIE[$name] = $value;
  }

  public static function clearAuthCookie(string $name, string $path = '/'): void {
    self::setAuthCookie($name, '', time() - 3600, $path);
    unset($_COOKIE[$name]);
  }

  public static function cleanString(string $str, int $maxLength = 1000): string {
    $trimmed = trim($str);
    return mb_substr($trimmed, 0, $maxLength, 'UTF-8');
  }

  public static function escape(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
  }
}
