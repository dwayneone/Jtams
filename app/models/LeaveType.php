<?php
declare(strict_types=1);

final class LeaveType extends Model
{
    public static function all(): array { return self::rows('SELECT * FROM leave_types ORDER BY id'); }

    public static function find(int $id): ?array { return self::row('SELECT * FROM leave_types WHERE id=?', [$id]); }

    public static function save(int $id, array $d): void { $id ? self::update('leave_types', $id, $d) : self::insert('leave_types', $d); }

    public static function delete(int $id): bool { return self::deleteById('leave_types', $id); }
}
