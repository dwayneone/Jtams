<?php
declare(strict_types=1);

/** Dispatch assignments: a truck + driver scheduled for a job on a date. */
final class Dispatch extends Model
{
    public const STATUSES = ['Scheduled', 'In Transit', 'Completed', 'Cancelled'];

    /** Validate a proposed assignment against availability, capacity, licence and double-booking rules. */
    public static function validateAssignment(?array $job, ?array $truck, ?array $driver, string $date): array
    {
        $err = [];
        if (!$job || $job['status'] !== 'Pending Dispatch') $err[] = 'That job is not awaiting dispatch.';
        if (!valid_date($date)) $err[] = 'Choose a valid dispatch date.';
        elseif ($date < today()) $err[] = 'Dispatch date cannot be in the past.';
        if (!$truck || !$driver) $err[] = 'Select a truck and a driver.';
        if (!$err) {
            if ($truck['status'] === 'Maintenance') $err[] = 'That truck is in maintenance.';
            if ($driver['status'] !== 'Active') $err[] = 'That driver is inactive.';
            if ($driver['license_expiry'] < $date) $err[] = 'The driver\'s licence expires before the dispatch date.';
            if ((float) $truck['capacity_tons'] < (float) $job['weight_tons']) $err[] = "Truck capacity ({$truck['capacity_tons']} t) is below the load ({$job['weight_tons']} t).";
            if (Truck::bookedOn((int) $truck['id'], $date)) $err[] = 'That truck is already assigned on this date.';
            if (Driver::bookedOn((int) $driver['id'], $date)) $err[] = 'That driver is already assigned on this date.';
        }
        return $err;
    }

    /** Create the assignment, mark the job Dispatched and add the roster entry - all or nothing. */
    public static function assign(int $jobId, int $truckId, int $driverId, string $date, int $userId): int
    {
        return Database::transaction(function () use ($jobId, $truckId, $driverId, $date, $userId) {
            $aid = self::insert('dispatch_assignments', ['job_id' => $jobId, 'truck_id' => $truckId, 'driver_id' => $driverId, 'dispatch_date' => $date, 'status' => 'Scheduled', 'created_by' => $userId]);
            self::update('delivery_jobs', $jobId, ['status' => 'Dispatched', 'updated_at' => now()]);
            self::insert('rosters', ['roster_date' => $date, 'driver_id' => $driverId, 'truck_id' => $truckId, 'assignment_id' => $aid, 'shift' => 'Day', 'notes' => 'Job #' . $jobId]);
            return $aid;
        });
    }

    public static function findWithLoad(int $id): ?array
    {
        return self::row('SELECT a.*, r.weight_tons, r.distance_km FROM dispatch_assignments a JOIN delivery_jobs j ON j.id=a.job_id JOIN service_requests r ON r.id=j.request_id WHERE a.id=?', [$id]);
    }

    /**
     * Move an assignment through its life cycle: start (Scheduled -> In Transit),
     * complete (In Transit -> Completed, records a trip for payroll) or cancel.
     * Returns the success message, or null if the action is not valid for the current status.
     */
    public static function transition(array $a, string $action): ?string
    {
        $msg = Database::transaction(function () use ($a, $action) {
            if ($action === 'start' && $a['status'] === 'Scheduled') {
                self::update('dispatch_assignments', (int) $a['id'], ['status' => 'In Transit']);
                self::update('delivery_jobs', (int) $a['job_id'], ['status' => 'In Transit', 'updated_at' => now()]);
                return 'Dispatch started.';
            }
            if ($action === 'complete' && $a['status'] === 'In Transit') {
                self::update('dispatch_assignments', (int) $a['id'], ['status' => 'Completed']);
                self::update('delivery_jobs', (int) $a['job_id'], ['status' => 'Delivered', 'updated_at' => now()]);
                self::insert('trips', ['assignment_id' => (int) $a['id'], 'driver_id' => (int) $a['driver_id'], 'truck_id' => (int) $a['truck_id'], 'trip_date' => $a['dispatch_date'], 'weight_tons' => $a['weight_tons'], 'distance_km' => $a['distance_km']]);
                return 'Delivery completed and trip recorded for payroll.';
            }
            if ($action === 'cancel' && in_array($a['status'], ['Scheduled', 'In Transit'], true)) {
                self::update('dispatch_assignments', (int) $a['id'], ['status' => 'Cancelled']);
                self::update('delivery_jobs', (int) $a['job_id'], ['status' => 'Pending Dispatch', 'updated_at' => now()]);
                self::q('DELETE FROM rosters WHERE assignment_id=?', [(int) $a['id']]);
                return 'Assignment cancelled; job returned to the dispatch queue.';
            }
            return null;
        });
        Truck::syncStatus((int) $a['truck_id']);
        return $msg;
    }

    /** Dispatch board rows between two dates, optionally filtered by status. */
    public static function board(string $from, string $to, string $status): array
    {
        $sql = 'SELECT a.*, t.plate_no, d.name AS driver, c.name AS company, p.name AS pickup, dl.name AS dest, r.weight_tons FROM dispatch_assignments a JOIN trucks t ON t.id=a.truck_id JOIN drivers d ON d.id=a.driver_id JOIN delivery_jobs j ON j.id=a.job_id JOIN service_requests r ON r.id=j.request_id JOIN companies c ON c.id=r.company_id JOIN locations p ON p.id=r.pickup_location_id JOIN locations dl ON dl.id=r.dest_location_id WHERE a.dispatch_date BETWEEN ? AND ?';
        $p = [$from, $to];
        if ($status !== '') { $sql .= ' AND a.status=?'; $p[] = $status; }
        return self::rows($sql . ' ORDER BY a.dispatch_date DESC, a.id DESC', $p);
    }
}
