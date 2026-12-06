<?php
declare(strict_types=1);

final class Truck extends Model
{
    public const STATUSES = ['Available' => 'Available', 'Maintenance' => 'Maintenance'];

    public static function find(int $id): ?array { return self::row('SELECT * FROM trucks WHERE id=?', [$id]); }

    public static function allWithNextDispatch(): array
    {
        return self::rows("SELECT t.*, (SELECT MIN(a.dispatch_date) FROM dispatch_assignments a WHERE a.truck_id=t.id AND a.status='Scheduled' AND a.dispatch_date>=?) AS next_dispatch FROM trucks t ORDER BY t.plate_no", [today()]);
    }

    public static function plateTaken(string $plate, int $exceptId = 0): bool
    {
        return (bool) self::val('SELECT id FROM trucks WHERE plate_no=? AND id<>?', [$plate, $exceptId]);
    }

    public static function hasActiveDispatch(int $id): bool
    {
        return (bool) self::val("SELECT COUNT(*) FROM dispatch_assignments WHERE truck_id=? AND status IN ('Scheduled','In Transit')", [$id]);
    }

    public static function bookedOn(int $id, string $date): bool
    {
        return (bool) self::val("SELECT COUNT(*) FROM dispatch_assignments WHERE truck_id=? AND dispatch_date=? AND status IN ('Scheduled','In Transit')", [$id, $date]);
    }

    /** Trucks not in maintenance, big enough, and with no other active assignment that day. */
    public static function freeOn(string $date, float $minCap = 0): array
    {
        return self::rows("SELECT * FROM trucks WHERE status<>'Maintenance' AND capacity_tons>=? AND id NOT IN (SELECT truck_id FROM dispatch_assignments WHERE dispatch_date=? AND status IN ('Scheduled','In Transit')) ORDER BY plate_no", [$minCap, $date]);
    }

    public static function inService(): array { return self::rows("SELECT * FROM trucks WHERE status<>'Maintenance' ORDER BY plate_no"); }

    public static function maxCapacity(): float { return (float) self::val('SELECT COALESCE(MAX(capacity_tons),0) FROM trucks'); }

    public static function create(array $d): int { return self::insert('trucks', $d); }

    public static function save(int $id, array $d): void { self::update('trucks', $id, $d); }

    public static function delete(int $id): bool { return self::deleteById('trucks', $id); }

    /** Keep the truck's status in step with its dispatches (On Dispatch while in transit). */
    public static function syncStatus(int $truckId): void
    {
        $t = self::row('SELECT status FROM trucks WHERE id=?', [$truckId]);
        if (!$t || $t['status'] === 'Maintenance') return;
        $busy = self::val("SELECT COUNT(*) FROM dispatch_assignments WHERE truck_id=? AND status='In Transit'", [$truckId]);
        self::update('trucks', $truckId, ['status' => $busy ? 'On Dispatch' : 'Available']);
    }
}
