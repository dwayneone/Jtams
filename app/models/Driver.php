<?php
declare(strict_types=1);

final class Driver extends Model
{
    public static function find(int $id): ?array { return self::row('SELECT * FROM drivers WHERE id=?', [$id]); }

    public static function options(): array { return self::rows('SELECT id, name FROM drivers ORDER BY name'); }

    public static function active(): array { return self::rows("SELECT * FROM drivers WHERE status='Active' ORDER BY name"); }

    public static function allWithStats(): array
    {
        return self::rows("SELECT d.*, (SELECT COUNT(*) FROM trips t WHERE t.driver_id=d.id) AS trips, (SELECT COUNT(*) FROM dispatch_assignments a WHERE a.driver_id=d.id AND a.status IN ('Scheduled','In Transit')) AS active FROM drivers d ORDER BY d.name");
    }

    public static function licenceTaken(string $licence, int $exceptId = 0): bool
    {
        return (bool) self::val('SELECT id FROM drivers WHERE license_no=? AND id<>?', [$licence, $exceptId]);
    }

    public static function hasActiveDispatch(int $id): bool
    {
        return (bool) self::val("SELECT COUNT(*) FROM dispatch_assignments WHERE driver_id=? AND status IN ('Scheduled','In Transit')", [$id]);
    }

    public static function bookedOn(int $id, string $date): bool
    {
        return (bool) self::val("SELECT COUNT(*) FROM dispatch_assignments WHERE driver_id=? AND dispatch_date=? AND status IN ('Scheduled','In Transit')", [$id, $date]);
    }

    /** Active drivers with a valid licence and no other active assignment that day. */
    public static function freeOn(string $date): array
    {
        return self::rows("SELECT * FROM drivers WHERE status='Active' AND license_expiry>=? AND id NOT IN (SELECT driver_id FROM dispatch_assignments WHERE dispatch_date=? AND status IN ('Scheduled','In Transit')) ORDER BY name", [$date, $date]);
    }

    public static function create(array $d): int { return self::insert('drivers', $d); }

    public static function save(int $id, array $d): void { self::update('drivers', $id, $d); }

    public static function delete(int $id): bool { return self::deleteById('drivers', $id); }
}
