<?php

declare(strict_types=1);

namespace App\Database;

use App\Config\Env;
use PDO;
use RuntimeException;

final class Connection
{
    private static ?PDO $pdo = null;

    public static function get(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $driver = strtolower(Env::get('DB_DRIVER', 'sqlite'));

        if ($driver === 'mysql') {
            $host = Env::get('DB_HOST', '127.0.0.1');
            $port = Env::get('DB_PORT', '3306');
            $name = Env::get('DB_NAME', 'elzaguan');
            $user = Env::get('DB_USER', '');
            $pass = Env::get('DB_PASS', '');
            $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            self::$pdo = $pdo;
            return self::$pdo;
        }

        if ($driver === 'sqlite') {
            $root = dirname(__DIR__, 2);
            $relPath = Env::get('DB_SQLITE_PATH', 'storage/database/elzaguan.sqlite');
            $fullPath = str_starts_with($relPath, '/') || preg_match('/^[A-Za-z]:\\\\/', $relPath)
                ? $relPath
                : $root . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relPath);

            $dir = dirname($fullPath);
            if (!is_dir($dir)) {
                mkdir($dir, 0750, true);
            }

            $pdo = new PDO('sqlite:' . $fullPath, null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            $pdo->exec('PRAGMA foreign_keys = ON;');
            $pdo->exec('PRAGMA journal_mode = WAL;');
            self::$pdo = $pdo;
            return self::$pdo;
        }

        throw new RuntimeException('Unsupported database driver.');
    }
}
