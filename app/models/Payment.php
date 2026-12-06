<?php
declare(strict_types=1);

/** Driver payroll: trips x trip rate + tons x weight rate + km x distance rate. */
final class Payment extends Model
{
    public static function unpaidTrips(int $driverId, string $from, string $to): array
    {
        return self::rows('SELECT * FROM trips WHERE driver_id=? AND payment_id IS NULL AND trip_date BETWEEN ? AND ? ORDER BY trip_date', [$driverId, $from, $to]);
    }

    public static function calculate(array $trips): array
    {
        $r = PaymentRate::active();
        $w = array_sum(array_column($trips, 'weight_tons'));
        $d = array_sum(array_column($trips, 'distance_km'));
        $ta = round(count($trips) * $r['trip'], 2);
        $wa = round($w * $r['weight'], 2);
        $da = round($d * $r['distance'], 2);
        return ['count' => count($trips), 'weight' => $w, 'distance' => $d, 'trip_amount' => $ta, 'weight_amount' => $wa, 'distance_amount' => $da, 'total' => $ta + $wa + $da];
    }

    /** Create a pending payment for all unpaid trips in the period. Returns [payment id, calc] or null if none. */
    public static function generate(int $driverId, string $from, string $to, int $userId): ?array
    {
        return Database::transaction(function () use ($driverId, $from, $to, $userId) {
            $trips = self::unpaidTrips($driverId, $from, $to);
            if (!$trips) return null;
            $c = self::calculate($trips);
            $pid = self::insert('payments', ['driver_id' => $driverId, 'period_start' => $from, 'period_end' => $to, 'trip_count' => $c['count'], 'total_weight' => $c['weight'], 'total_distance' => $c['distance'],
                'trip_amount' => $c['trip_amount'], 'weight_amount' => $c['weight_amount'], 'distance_amount' => $c['distance_amount'], 'total' => $c['total'], 'status' => 'Pending', 'created_by' => $userId]);
            foreach ($trips as $tr) self::update('trips', (int) $tr['id'], ['payment_id' => $pid]);
            return [$pid, $c];
        });
    }

    public static function find(int $id): ?array { return self::row('SELECT * FROM payments WHERE id=?', [$id]); }

    public static function findWithDriver(int $id): ?array
    {
        return self::row('SELECT p.*, d.name AS driver, d.license_no FROM payments p JOIN drivers d ON d.id=p.driver_id WHERE p.id=?', [$id]);
    }

    public static function trips(int $paymentId): array
    {
        return self::rows('SELECT t.*, tr.plate_no FROM trips t JOIN trucks tr ON tr.id=t.truck_id WHERE t.payment_id=? ORDER BY t.trip_date', [$paymentId]);
    }

    public static function allWithDriver(): array
    {
        return self::rows('SELECT p.*, d.name AS driver FROM payments p JOIN drivers d ON d.id=p.driver_id ORDER BY p.id DESC');
    }

    public static function unpaidTripCount(): int { return (int) self::val('SELECT COUNT(*) FROM trips WHERE payment_id IS NULL'); }

    public static function markPaid(int $id): void { self::update('payments', $id, ['status' => 'Paid', 'paid_at' => now()]); }

    /** Void a pending payment and release its trips. */
    public static function void(int $id): void
    {
        Database::transaction(function () use ($id) {
            self::q('UPDATE trips SET payment_id=NULL WHERE payment_id=?', [$id]);
            self::q('DELETE FROM payments WHERE id=?', [$id]);
        });
    }
}
