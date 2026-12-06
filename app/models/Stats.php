<?php
declare(strict_types=1);

/** Dashboard statistics (counts and chart series). */
final class Stats extends Model
{
    /** Tiles for a company user: [label, value, colour, link]. */
    public static function companyTiles(int $cid): array
    {
        return [
            ['Pending requests', self::val("SELECT COUNT(*) FROM service_requests WHERE company_id=? AND status='Pending'", [$cid]), 'warning', 'requests'],
            ['Approved requests', self::val("SELECT COUNT(*) FROM service_requests WHERE company_id=? AND status='Approved'", [$cid]), 'success', 'requests'],
            ['Active deliveries', self::val("SELECT COUNT(*) FROM delivery_jobs j JOIN service_requests r ON r.id=j.request_id WHERE r.company_id=? AND j.status IN ('Pending Dispatch','Dispatched','In Transit')", [$cid]), 'primary', 'jobs'],
            ['Delivered', self::val("SELECT COUNT(*) FROM delivery_jobs j JOIN service_requests r ON r.id=j.request_id WHERE r.company_id=? AND j.status='Delivered'", [$cid]), 'info', 'jobs'],
        ];
    }

    public static function companyJobsByStatus(int $cid): array
    {
        return self::rows('SELECT j.status AS label, COUNT(*) AS n FROM delivery_jobs j JOIN service_requests r ON r.id=j.request_id WHERE r.company_id=? GROUP BY j.status', [$cid]);
    }

    public static function hrTiles(): array
    {
        return [
            ['Active employees', self::val("SELECT COUNT(*) FROM employees WHERE status='Active'"), 'primary', 'employees'],
            ['Pending leave', self::val("SELECT COUNT(*) FROM leave_requests WHERE status='Pending'"), 'warning', 'leave_approvals'],
        ];
    }

    public static function dispatchTiles(): array
    {
        return [
            ['Trucks available', self::val("SELECT COUNT(*) FROM trucks WHERE status='Available'") . ' / ' . self::val('SELECT COUNT(*) FROM trucks'), 'success', 'trucks'],
            ['Requests awaiting approval', self::val("SELECT COUNT(*) FROM service_requests WHERE status='Pending'"), 'warning', 'requests'],
            ['Jobs awaiting dispatch', self::val("SELECT COUNT(*) FROM delivery_jobs WHERE status='Pending Dispatch'"), 'danger', 'dispatch'],
            ['Dispatches today', self::val("SELECT COUNT(*) FROM dispatch_assignments WHERE dispatch_date=? AND status<>'Cancelled'", [today()]), 'info', 'dispatch'],
        ];
    }

    public static function unpaidDriverPay(): float
    {
        return (float) self::val("SELECT COALESCE(SUM(total),0) FROM payments WHERE status='Pending'");
    }

    public static function jobsByStatus(): array { return self::rows('SELECT status AS label, COUNT(*) AS n FROM delivery_jobs GROUP BY status'); }

    public static function tripsPerMonth(): array
    {
        return array_reverse(self::rows('SELECT SUBSTR(trip_date,1,7) AS label, COUNT(*) AS n FROM trips GROUP BY SUBSTR(trip_date,1,7) ORDER BY label DESC LIMIT 6'));
    }

    public static function approvedLeaveDays(string $year): array
    {
        return self::rows("SELECT t.name AS label, COALESCE(SUM(r.days),0) AS n FROM leave_types t LEFT JOIN leave_requests r ON r.leave_type_id=t.id AND r.status='Approved' AND SUBSTR(r.start_date,1,4)=? GROUP BY t.id, t.name ORDER BY t.id", [$year]);
    }

    public static function paymentsPerMonth(): array
    {
        return array_reverse(self::rows('SELECT SUBSTR(period_end,1,7) AS label, SUM(total) AS n FROM payments GROUP BY SUBSTR(period_end,1,7) ORDER BY label DESC LIMIT 6'));
    }
}
