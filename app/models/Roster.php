<?php
declare(strict_types=1);

final class Roster extends Model
{
    public const SHIFTS = ['Day' => 'Day', 'Night' => 'Night', 'Standby' => 'Standby'];

    public static function between(string $from, string $to): array
    {
        return self::rows('SELECT r.*, d.name AS driver, t.plate_no FROM rosters r JOIN drivers d ON d.id=r.driver_id LEFT JOIN trucks t ON t.id=r.truck_id WHERE r.roster_date BETWEEN ? AND ? ORDER BY r.roster_date, d.name', [$from, $to]);
    }

    /**
     * Build roster entries from dispatch assignments in the period and, optionally, put free
     * active drivers (licence valid, not on approved leave) on standby for weekdays.
     * Returns the number of entries added.
     */
    public static function generate(string $from, string $to, bool $standby): int
    {
        return Database::transaction(function () use ($from, $to, $standby) {
            $added = 0;
            foreach (self::rows("SELECT * FROM dispatch_assignments WHERE dispatch_date BETWEEN ? AND ? AND status<>'Cancelled'", [$from, $to]) as $a) {
                if (!self::val('SELECT id FROM rosters WHERE assignment_id=?', [$a['id']])) {
                    self::insert('rosters', ['roster_date' => $a['dispatch_date'], 'driver_id' => $a['driver_id'], 'truck_id' => $a['truck_id'], 'assignment_id' => $a['id'], 'shift' => 'Day', 'notes' => 'Job #' . $a['job_id']]);
                    $added++;
                }
            }
            if ($standby) {
                for ($d = new DateTime($from); $d->format('Y-m-d') <= $to; $d->modify('+1 day')) {
                    if ((int) $d->format('N') > 5) continue;
                    $ds = $d->format('Y-m-d');
                    foreach (self::rows("SELECT id FROM drivers WHERE status='Active' AND license_expiry>=? AND id NOT IN (SELECT driver_id FROM rosters WHERE roster_date=?) AND (employee_id IS NULL OR employee_id NOT IN (SELECT employee_id FROM leave_requests WHERE status='Approved' AND start_date<=? AND end_date>=?))", [$ds, $ds, $ds, $ds]) as $dr) {
                        self::insert('rosters', ['roster_date' => $ds, 'driver_id' => $dr['id'], 'truck_id' => null, 'assignment_id' => null, 'shift' => 'Standby', 'notes' => 'Standby']);
                        $added++;
                    }
                }
            }
            return $added;
        });
    }

    public static function driverRostered(string $date, int $driverId): bool
    {
        return (bool) self::val('SELECT id FROM rosters WHERE roster_date=? AND driver_id=?', [$date, $driverId]);
    }

    public static function create(array $d): int { return self::insert('rosters', $d); }

    public static function delete(int $id): bool { return self::deleteById('rosters', $id); }
}
