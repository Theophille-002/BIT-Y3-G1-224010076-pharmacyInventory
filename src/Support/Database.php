<?php
namespace App\Support;
use PDO;
use PDOException;
final class Database {
    private static ?PDO $connection = null;
    public static function configure(array $settings): void {
        if (self::$connection) return;
        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', $settings['host'], $settings['port'], $settings['name'], $settings['charset']);
        self::$connection = new PDO($dsn, $settings['username'], $settings['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    public static function connection(): PDO {
        if (!self::$connection) throw new PDOException('Database is not configured.');
        return self::$connection;
    }
}
