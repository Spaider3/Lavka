<?php
declare(strict_types=1);
namespace App\Core;

final class DB {
    private static ?\PDO $pdo = null;

    static function pdo(): \PDO {
        if (!self::$pdo) {
            $c = config('db');
            self::$pdo = new \PDO(
                "mysql:host={$c['host']};port={$c['port']};dbname={$c['name']};charset={$c['charset']}",
                $c['user'], $c['pass'],
                [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION, \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC, \PDO::ATTR_EMULATE_PREPARES => true]
            );
            self::$pdo->exec("SET time_zone = '+03:00'");
        }
        return self::$pdo;
    }
    static function run(string $sql, array $p = []): \PDOStatement { $s = self::pdo()->prepare($sql); $s->execute($p); return $s; }
    static function all(string $sql, array $p = []): array { return self::run($sql, $p)->fetchAll(); }
    static function one(string $sql, array $p = []): ?array { $r = self::run($sql, $p)->fetch(); return $r ?: null; }
    static function val(string $sql, array $p = []): mixed { $r = self::run($sql, $p)->fetchColumn(); return $r === false ? null : $r; }
    static function insert(string $sql, array $p = []): int { self::run($sql, $p); return (int)self::pdo()->lastInsertId(); }
    /** Выполняет колбэк в транзакции; при исключении — откат. */
    static function tx(callable $fn): mixed {
        $pdo = self::pdo(); $pdo->beginTransaction();
        try { $r = $fn(); $pdo->commit(); return $r; }
        catch (\Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
    }
}
