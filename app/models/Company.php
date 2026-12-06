<?php
declare(strict_types=1);

final class Company extends Model
{
    public static function find(int $id): ?array { return self::row('SELECT * FROM companies WHERE id=?', [$id]); }

    public static function options(): array { return self::rows('SELECT id, name FROM companies ORDER BY name'); }

    /** Admin/dispatcher list with request counts; a company user only gets its own record. */
    public static function listFor(?int $companyId): array
    {
        return $companyId !== null
            ? self::rows('SELECT * FROM companies WHERE id=?', [$companyId])
            : self::rows('SELECT c.*, (SELECT COUNT(*) FROM service_requests r WHERE r.company_id=c.id) AS reqs FROM companies c ORDER BY c.name');
    }

    public static function nameTaken(string $name, int $exceptId = 0): bool
    {
        return (bool) self::val('SELECT id FROM companies WHERE name=? AND id<>?', [$name, $exceptId]);
    }

    public static function create(array $d): int { return self::insert('companies', $d); }

    public static function save(int $id, array $d): void { self::update('companies', $id, $d); }

    public static function delete(int $id): bool { return self::deleteById('companies', $id); }

    /** Self-registration: company + its first company-user account, in one transaction. Returns the new user id. */
    public static function register(array $company, array $user): int
    {
        return Database::transaction(function () use ($company, $user) {
            $cid = self::insert('companies', $company);
            return self::insert('users', $user + ['company_id' => $cid, 'role' => 'company', 'active' => 1]);
        });
    }
}
