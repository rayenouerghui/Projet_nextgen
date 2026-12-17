<?php

class config
{
  private static $pdo = null;

  public static function getConnexion()
  {
    if (!isset(self::$pdo)) {
      // Support both Docker (env vars), Render (PostgreSQL), and XAMPP (defaults)
      $dbType = getenv('DB_TYPE') ?: 'mysql';
      $host = getenv('DB_HOST') ?: 'localhost';
      $port = getenv('DB_PORT') ?: ($dbType === 'pgsql' ? '5432' : '3306');
      $dbname = getenv('DB_NAME') ?: 'nextgen_db';
      $user = getenv('DB_USER') ?: 'root';
      $pass = getenv('DB_PASS') ?: '';

      // Debug: Log environment variables
      error_log("DB_TYPE: " . $dbType);
      error_log("DB_HOST: " . $host);
      error_log("DB_PORT: " . $port);
      error_log("DB_NAME: " . $dbname);
      error_log("DB_USER: " . $user);

      try {
        if ($dbType === 'pgsql') {
          // PostgreSQL connection (for Render)
          self::$pdo = new PDO(
            "pgsql:host={$host};port={$port};dbname={$dbname}",
            $user,
            $pass,
            [
              PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
              PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
          );
        } else {
          // MySQL connection (for local development)
          self::$pdo = new PDO(
            "mysql:host={$host};port={$port};dbname={$dbname}",
            $user,
            $pass,
            [
              PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
              PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
          );
        }
      } catch (Exception $e) {
        die('Database Error: ' . $e->getMessage() . ' (DB_TYPE: ' . $dbType . ', HOST: ' . $host . ')');
      }
    }
    return self::$pdo;
  }
}