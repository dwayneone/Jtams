<?php
declare(strict_types=1);

final class Report extends Model
{
    /** Report catalogue: type => [title, roles allowed]. */
    public const CATALOG = [
        'employees' => ['Employee list', ['admin', 'hr']],
        'leave' => ['Leave utilization', ['admin', 'hr']],
        'performance' => ['Driver / employee performance', ['admin', 'dispatcher', 'hr']],
        'dispatch' => ['Dispatch activity', ['admin', 'dispatcher']],
        'payments' => ['Payment summary', ['admin']],
    ];

    public static function allowedFor(string $role): array
    {
        return array_filter(self::CATALOG, fn($c) => in_array($role, $c[1], true));
    }

    /** Returns [header row, data rows]. */
    public static function build(string $type, string $from, string $to): array
    {
        switch ($type) {
            case 'employees':
                $r = self::rows('SELECT e.employee_no, e.first_name, e.last_name, d.name AS dept, e.job_title, e.hire_date, e.status FROM employees e LEFT JOIN departments d ON d.id=e.department_id ORDER BY e.last_name');
                return [['Employee #', 'First name', 'Last name', 'Department', 'Role', 'Hired', 'Status'], array_map('array_values', $r)];
            case 'leave':
                $r = self::rows("SELECT e.employee_no, e.first_name, e.last_name, t.name AS type, COUNT(l.id) AS n, COALESCE(SUM(l.days),0) AS days FROM leave_requests l JOIN employees e ON e.id=l.employee_id JOIN leave_types t ON t.id=l.leave_type_id WHERE l.status='Approved' AND l.start_date BETWEEN ? AND ? GROUP BY e.id, e.employee_no, e.first_name, e.last_name, t.id, t.name ORDER BY e.last_name, t.name", [$from, $to]);
                return [['Employee #', 'First name', 'Last name', 'Leave type', 'Approved requests', 'Days taken'], array_map('array_values', $r)];
            case 'performance':
                $r = self::rows("SELECT d.name, COUNT(t.id) AS trips, COALESCE(SUM(t.weight_tons),0) AS tons, COALESCE(SUM(t.distance_km),0) AS km FROM drivers d LEFT JOIN trips t ON t.driver_id=d.id AND t.trip_date BETWEEN ? AND ? GROUP BY d.id, d.name ORDER BY trips DESC, d.name", [$from, $to]);
                return [['Driver', 'Trips completed', 'Total tons', 'Total km'], array_map('array_values', $r)];
            case 'dispatch':
                $r = self::rows("SELECT a.dispatch_date, a.job_id, c.name AS company, p.name AS pickup, dl.name AS dest, tr.plate_no, d.name AS driver, a.status FROM dispatch_assignments a JOIN trucks tr ON tr.id=a.truck_id JOIN drivers d ON d.id=a.driver_id JOIN delivery_jobs j ON j.id=a.job_id JOIN service_requests r ON r.id=j.request_id JOIN companies c ON c.id=r.company_id JOIN locations p ON p.id=r.pickup_location_id JOIN locations dl ON dl.id=r.dest_location_id WHERE a.dispatch_date BETWEEN ? AND ? ORDER BY a.dispatch_date, a.id", [$from, $to]);
                return [['Date', 'Job', 'Company', 'Pickup', 'Destination', 'Truck', 'Driver', 'Status'], array_map('array_values', $r)];
            case 'payments':
                $r = self::rows("SELECT p.id, d.name, p.period_start, p.period_end, p.trip_count, p.total, p.status FROM payments p JOIN drivers d ON d.id=p.driver_id WHERE p.period_end BETWEEN ? AND ? ORDER BY p.id", [$from, $to]);
                return [['Payment #', 'Driver', 'Period start', 'Period end', 'Trips', 'Total (J$)', 'Status'], array_map('array_values', $r)];
        }
        return [[], []];
    }

    public static function log(string $title, string $type, string $from, string $to, int $rows, int $userId): void
    {
        self::insert('reports', ['title' => $title, 'report_type' => $type, 'date_from' => $from, 'date_to' => $to, 'row_count' => $rows, 'generated_by' => $userId]);
    }

    public static function recent(int $limit = 10): array
    {
        return self::rows('SELECT r.*, u.full_name FROM reports r LEFT JOIN users u ON u.id=r.generated_by ORDER BY r.id DESC LIMIT ' . (int) $limit);
    }
}
