<?php
declare(strict_types=1);

final class Department extends Model
{
    public static function all(): array { return self::rows('SELECT * FROM departments ORDER BY name'); }

    public static function allWithCounts(): array
    {
        return self::rows('SELECT d.*, (SELECT COUNT(*) FROM employees e WHERE e.department_id=d.id) AS n FROM departments d ORDER BY name');
    }

    public static function nameOf(?int $id): ?string { return $id ? self::val('SELECT name FROM departments WHERE id=?', [$id]) : null; }

    public static function save(int $id, array $d): void { $id ? self::update('departments', $id, $d) : self::insert('departments', $d); }

    public static function delete(int $id): bool { return self::deleteById('departments', $id); }
}
