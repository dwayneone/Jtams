<?php
declare(strict_types=1);

/** Delivery jobs created when a service request is approved. */
final class Job extends Model
{
    public const STATUSES = ['Pending Dispatch', 'Dispatched', 'In Transit', 'Delivered', 'Cancelled'];
    public const STEPS = ['Pending Dispatch', 'Dispatched', 'In Transit', 'Delivered'];

    private const BASE = 'SELECT j.*, r.cargo_description, r.weight_tons, r.distance_km, r.requested_date, r.company_id, c.name AS company, p.name AS pickup, d.name AS dest FROM delivery_jobs j JOIN service_requests r ON r.id=j.request_id JOIN companies c ON c.id=r.company_id JOIN locations p ON p.id=r.pickup_location_id JOIN locations d ON d.id=r.dest_location_id';

    /** A job by id; when $companyId is given the job must belong to that company (ownership check). */
    public static function find(int $id, ?int $companyId = null): ?array
    {
        if ($companyId !== null) return self::row(self::BASE . ' WHERE j.id=? AND r.company_id=?', [$id, $companyId]);
        return self::row(self::BASE . ' WHERE j.id=?', [$id]);
    }

    public static function search(?int $companyId, string $status): array
    {
        $sql = self::BASE . ' WHERE 1=1'; $p = [];
        if ($companyId !== null) { $sql .= ' AND r.company_id=?'; $p[] = $companyId; }
        if ($status !== '') { $sql .= ' AND j.status=?'; $p[] = $status; }
        return self::rows($sql . ' ORDER BY j.id DESC', $p);
    }

    public static function assignments(int $jobId): array
    {
        return self::rows('SELECT a.*, t.plate_no, dr.name AS driver FROM dispatch_assignments a JOIN trucks t ON t.id=a.truck_id JOIN drivers dr ON dr.id=a.driver_id WHERE a.job_id=? ORDER BY a.id DESC', [$jobId]);
    }

    /** Approved jobs waiting for a truck, oldest wanted date first. */
    public static function awaitingDispatch(): array
    {
        return self::rows("SELECT j.id, r.weight_tons, r.requested_date, c.name AS company, p.name AS pickup, d.name AS dest FROM delivery_jobs j JOIN service_requests r ON r.id=j.request_id JOIN companies c ON c.id=r.company_id JOIN locations p ON p.id=r.pickup_location_id JOIN locations d ON d.id=r.dest_location_id WHERE j.status='Pending Dispatch' ORDER BY r.requested_date");
    }

    public static function findWithWeight(int $id): ?array
    {
        return self::row('SELECT j.*, r.weight_tons FROM delivery_jobs j JOIN service_requests r ON r.id=j.request_id WHERE j.id=?', [$id]);
    }

    public static function canCancel(array $job): bool { return in_array($job['status'], ['Pending Dispatch', 'Dispatched'], true); }

    /** Cancel a job that is not yet in transit, releasing scheduled assignments and roster entries. */
    public static function cancel(int $id): void
    {
        Database::transaction(function () use ($id) {
            foreach (self::rows("SELECT id FROM dispatch_assignments WHERE job_id=? AND status='Scheduled'", [$id]) as $a) {
                self::update('dispatch_assignments', (int) $a['id'], ['status' => 'Cancelled']);
                self::q('DELETE FROM rosters WHERE assignment_id=?', [(int) $a['id']]);
            }
            self::update('delivery_jobs', $id, ['status' => 'Cancelled', 'updated_at' => now()]);
        });
    }
}
