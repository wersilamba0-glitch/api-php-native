<?php
namespace Src\Config;

use PDO;
use PDOException;

class Database {
    public static function conn(array $cfg): PDO {
        try {
            $host = $cfg['host'] ?? 'localhost';
            $db   = $cfg['dbname'] ?? 'api_php_native';
            $user = $cfg['user'] ?? 'root';
            $pass = $cfg['pass'] ?? '';
            $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);

            return $pdo;
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }
}
