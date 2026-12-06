<?php
declare(strict_types=1);

final class Location extends Model
{
    public const PARISHES = ['Kingston', 'St. Andrew', 'St. Thomas', 'Portland', 'St. Mary', 'St. Ann', 'Trelawny', 'St. James', 'Hanover', 'Westmoreland', 'St. Elizabeth', 'Manchester', 'Clarendon', 'St. Catherine'];

    public static function find(int $id): ?array { return self::row('SELECT * FROM locations WHERE id=?', [$id]); }

    /** Company users see their own locations plus shared ones; staff see all. */
    public static function listFor(?int $companyId): array
    {
        return $companyId !== null
            ? self::rows('SELECT l.*, c.name AS company FROM locations l LEFT JOIN companies c ON c.id=l.company_id WHERE l.company_id=? OR l.company_id IS NULL ORDER BY l.name', [$companyId])
            : self::rows('SELECT l.*, c.name AS company FROM locations l LEFT JOIN companies c ON c.id=l.company_id ORDER BY l.name');
    }

    /** Pickup/destination choices for a company's request form, labelled "Name (Parish)". */
    public static function choicesFor(int $companyId): array
    {
        $locs = self::rows('SELECT id, name, parish FROM locations WHERE company_id=? OR company_id IS NULL ORDER BY name', [$companyId]);
        foreach ($locs as &$l) $l['label'] = $l['name'] . ($l['parish'] ? ' (' . $l['parish'] . ')' : ''); unset($l);
        return $locs;
    }

    public static function usableBy(int $locationId, int $companyId): bool
    {
        return (bool) self::val('SELECT COUNT(*) FROM locations WHERE id=? AND (company_id=? OR company_id IS NULL)', [$locationId, $companyId]);
    }

    /** Ownership rule: staff may change any location; a company user only its own (not shared ones). */
    public static function canEdit(?array $l, array $user): bool
    {
        if (!$l) return false;
        return $user['role'] !== 'company' || ($l['company_id'] !== null && (int) $l['company_id'] === (int) $user['company_id']);
    }

    public static function create(array $d): int { return self::insert('locations', $d); }

    public static function save(int $id, array $d): void { self::update('locations', $id, $d); }

    public static function delete(int $id): bool { return self::deleteById('locations', $id); }
}
