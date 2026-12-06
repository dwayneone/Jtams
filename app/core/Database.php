<?php
declare(strict_types=1);

/** Single shared PDO connection. Credentials come only from the environment (see app/config/config.php). */
final class Database
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo) return self::$pdo;
        $c = config('db');
        $opts = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];
        if ($c['driver'] === 'sqlite') { // used only by the local automated tests
            self::$pdo = new PDO('sqlite:' . $c['file'], null, null, $opts);
            self::$pdo->exec('PRAGMA foreign_keys = ON');
        } else {
            if (!$c['name'] || !$c['user']) throw new RuntimeException('Database is not configured. Copy .env.example to .env.');
            $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $c['host'], $c['port'], $c['name']);
            self::$pdo = new PDO($dsn, $c['user'], (string) $c['pass'], $opts + [PDO::ATTR_EMULATE_PREPARES => false]);
        }
        return self::$pdo;
    }

    /** Run $fn inside a transaction; rolls back and rethrows on any error. */
    public static function transaction(callable $fn)
    {
        $pdo = self::pdo();
        $pdo->beginTransaction();
        try {
            $result = $fn();
            $pdo->commit();
            return $result;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }
}
