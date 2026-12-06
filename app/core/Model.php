<?php
declare(strict_types=1);

/**
 * Base class for all models. Every query goes through PDO prepared statements:
 * values are always passed as bound parameters, never concatenated into SQL.
 * Table and column names used by insert()/update() come from the model code, not from users.
 */
abstract class Model
{
    protected static function q(string $sql, array $params = []): PDOStatement
    {
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    protected static function rows(string $sql, array $params = []): array { return static::q($sql, $params)->fetchAll(); }

    protected static function row(string $sql, array $params = []): ?array { $r = static::q($sql, $params)->fetch(); return $r ?: null; }

    protected static function val(string $sql, array $params = [])
    {
        $r = static::q($sql, $params)->fetchColumn();
        return $r === false ? null : $r;
    }

    protected static function insert(string $table, array $data): int
    {
        $cols = implode(',', array_keys($data));
        $ph = implode(',', array_fill(0, count($data), '?'));
        static::q("INSERT INTO $table ($cols) VALUES ($ph)", array_values($data));
        return (int) Database::pdo()->lastInsertId();
    }

    protected static function update(string $table, int $id, array $data): void
    {
        $set = implode(',', array_map(fn($c) => "$c = ?", array_keys($data)));
        static::q("UPDATE $table SET $set WHERE id = ?", [...array_values($data), $id]);
    }

    /** Delete by id. Returns false when the row is still referenced by other records (FK violation). */
    protected static function deleteById(string $table, int $id): bool
    {
        try {
            static::q("DELETE FROM $table WHERE id = ?", [$id]);
            return true;
        } catch (PDOException $e) {
            if (in_array((string) $e->getCode(), ['23000', '19'], true) || str_contains($e->getMessage(), 'FOREIGN KEY')) return false;
            throw $e;
        }
    }
}
