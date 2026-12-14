<?php
declare(strict_types=1);

namespace App\Core;

use PDO;

/**
 * Satu koneksi PDO untuk seluruh aplikasi. Semua query memakai prepared statement.
 */
final class Database
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        $opsi = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        // DB_DRIVER=sqlite hanya dipakai untuk pengujian otomatis tanpa server MySQL.
        if (Config::get('DB_DRIVER') === 'sqlite') {
            self::$pdo = new PDO('sqlite:' . Config::get('DB_SQLITE'), null, null, $opsi);
            self::$pdo->exec('PRAGMA foreign_keys = ON');
            return self::$pdo;
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            Config::get('DB_HOST', '127.0.0.1'),
            Config::get('DB_PORT', '3306'),
            Config::get('DB_NAME', 'simagang_pkl')
        );
        self::$pdo = new PDO($dsn, Config::get('DB_USER', 'root'), Config::get('DB_PASS', ''), $opsi);
        return self::$pdo;
    }

    /** Jalankan query dan kembalikan statement-nya. */
    public static function query(string $sql, array $param = []): \PDOStatement
    {
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute($param);
        return $stmt;
    }
}
