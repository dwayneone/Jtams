<?php
declare(strict_types=1);

final class User extends Model
{
    public static function findActive(int $id): ?array { return self::row('SELECT * FROM users WHERE id = ? AND active = 1', [$id]); }

    public static function findByUsername(string $username): ?array { return self::row('SELECT * FROM users WHERE username = ?', [$username]); }

    public static function find(int $id): ?array { return self::row('SELECT * FROM users WHERE id=?', [$id]); }

    public static function allWithCompany(): array
    {
        return self::rows('SELECT u.*, c.name AS company FROM users u LEFT JOIN companies c ON c.id=u.company_id ORDER BY u.role, u.username');
    }

    public static function usernameTaken(string $username, int $exceptId = 0): bool
    {
        return (bool) self::val('SELECT id FROM users WHERE username=? AND id<>?', [$username, $exceptId]);
    }

    /** Would changing user $id away from admin leave the system without an active administrator? */
    public static function isLastActiveAdmin(int $id): bool
    {
        $was = self::row('SELECT role FROM users WHERE id=?', [$id]);
        return $was && $was['role'] === 'admin' && !self::val("SELECT COUNT(*) FROM users WHERE role='admin' AND active=1 AND id<>?", [$id]);
    }

    public static function create(array $d): int { return self::insert('users', $d); }

    public static function save(int $id, array $d): void { self::update('users', $id, $d); }

    public static function setPassword(int $id, string $password): void
    {
        self::update('users', $id, ['password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
    }

    public static function delete(int $id): bool { return self::deleteById('users', $id); }

    /** Active company users' emails for notifications. */
    public static function companyContacts(int $companyId): array
    {
        return self::rows("SELECT full_name, email FROM users WHERE company_id=? AND role='company' AND active=1 AND email IS NOT NULL", [$companyId]);
    }
}
