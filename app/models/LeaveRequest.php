<?php
declare(strict_types=1);

final class LeaveRequest extends Model
{
    public const STATUSES = ['Pending', 'Approved', 'Rejected', 'Cancelled'];

    public static function find(int $id): ?array { return self::row('SELECT * FROM leave_requests WHERE id=?', [$id]); }

    public static function findWithType(int $id): ?array
    {
        return self::row('SELECT r.*, t.name AS type, t.days_allowed FROM leave_requests r JOIN leave_types t ON t.id=r.leave_type_id WHERE r.id=?', [$id]);
    }

    /** Allowed / used / pending / remaining days per leave type for one employee and year. */
    public static function balances(int $empId, ?int $year = null): array
    {
        $year ??= (int) date('Y');
        $out = [];
        foreach (LeaveType::all() as $t) {
            $used = (int) self::val("SELECT COALESCE(SUM(days),0) FROM leave_requests WHERE employee_id=? AND leave_type_id=? AND status='Approved' AND SUBSTR(start_date,1,4)=?", [$empId, $t['id'], (string) $year]);
            $pend = (int) self::val("SELECT COALESCE(SUM(days),0) FROM leave_requests WHERE employee_id=? AND leave_type_id=? AND status='Pending' AND SUBSTR(start_date,1,4)=?", [$empId, $t['id'], (string) $year]);
            $out[] = ['type' => $t['name'], 'type_id' => $t['id'], 'allowed' => (int) $t['days_allowed'], 'used' => $used, 'pending' => $pend, 'remaining' => (int) $t['days_allowed'] - $used];
        }
        return $out;
    }

    /** Remaining days of one type in the year the leave starts, or null if not found. */
    public static function remaining(int $empId, int $typeId, string $startDate): ?int
    {
        foreach (self::balances($empId, (int) substr($startDate, 0, 4)) as $b) {
            if ((int) $b['type_id'] === $typeId) return $b['remaining'];
        }
        return null;
    }

    /**
     * Validate a new request. Returns [errors, working days].
     * Rules: valid employee and type, end >= start, no past dates for staff, at least one working day,
     * no overlap with pending/approved leave, and enough balance (remaining minus already pending).
     */
    public static function validate(int $empId, int $typeId, string $s, string $e, bool $manager): array
    {
        $err = [];
        $type = LeaveType::find($typeId);
        if (!$empId || !Employee::exists($empId)) $err[] = 'No employee selected (your account must be linked to an employee record).';
        if (!$type) $err[] = 'Choose a leave type.';
        if (!valid_date($s) || !valid_date($e)) $err[] = 'Enter valid start and end dates.';
        elseif ($e < $s) $err[] = 'End date cannot be before the start date.';
        elseif ($s < today() && !$manager) $err[] = 'Leave cannot start in the past.';
        $days = 0;
        if (!$err) {
            $days = business_days($s, $e);
            if ($days < 1) $err[] = 'The selected range contains no working days.';
            if (self::val("SELECT COUNT(*) FROM leave_requests WHERE employee_id=? AND status IN ('Pending','Approved') AND start_date<=? AND end_date>=?", [$empId, $e, $s])) $err[] = 'This overlaps an existing pending or approved leave request.';
            if ($type['days_allowed'] > 0) {
                foreach (self::balances($empId, (int) substr($s, 0, 4)) as $b) {
                    if ($b['type_id'] == $typeId && $days > $b['remaining'] - $b['pending']) $err[] = "Insufficient {$type['name']} leave balance: {$b['remaining']} day(s) left, {$b['pending']} already pending, {$days} requested.";
                }
            }
        }
        return [$err, $days];
    }

    public static function create(array $d): int { return self::insert('leave_requests', $d + ['status' => 'Pending']); }

    public static function cancel(int $id): void { self::update('leave_requests', $id, ['status' => 'Cancelled']); }

    /** Leave list: everything for managers, only one employee's requests otherwise. */
    public static function search(?int $employeeId, string $status): array
    {
        $sql = 'SELECT r.*, t.name AS type, e.first_name, e.last_name, e.employee_no FROM leave_requests r JOIN leave_types t ON t.id=r.leave_type_id JOIN employees e ON e.id=r.employee_id WHERE 1=1';
        $p = [];
        if ($employeeId !== null) { $sql .= ' AND r.employee_id=?'; $p[] = $employeeId; }
        if ($status !== '') { $sql .= ' AND r.status=?'; $p[] = $status; }
        return self::rows($sql . ' ORDER BY r.created_at DESC, r.id DESC', $p);
    }

    public static function forEmployee(int $empId): array
    {
        return self::rows('SELECT r.*, t.name AS type FROM leave_requests r JOIN leave_types t ON t.id=r.leave_type_id WHERE r.employee_id=? ORDER BY r.start_date DESC', [$empId]);
    }

    /** Pending requests with the remaining balance for each (for the approvals dashboard). */
    public static function pendingWithBalance(): array
    {
        $rows = self::rows("SELECT r.*, t.name AS type, t.days_allowed, e.first_name, e.last_name, e.employee_no FROM leave_requests r JOIN leave_types t ON t.id=r.leave_type_id JOIN employees e ON e.id=r.employee_id WHERE r.status='Pending' ORDER BY r.start_date");
        foreach ($rows as &$r) $r['left'] = self::remaining((int) $r['employee_id'], (int) $r['leave_type_id'], $r['start_date']) ?? '—'; unset($r);
        return $rows;
    }

    public static function recentlyDecided(int $limit = 10): array
    {
        return self::rows("SELECT r.*, t.name AS type, e.first_name, e.last_name FROM leave_requests r JOIN leave_types t ON t.id=r.leave_type_id JOIN employees e ON e.id=r.employee_id WHERE r.status IN ('Approved','Rejected') ORDER BY r.reviewed_at DESC, r.id DESC LIMIT " . (int) $limit);
    }

    public static function decide(array $r, string $status, ?string $note, int $reviewerId): void
    {
        Database::transaction(function () use ($r, $status, $note, $reviewerId) {
            self::update('leave_requests', (int) $r['id'], ['status' => $status, 'reviewed_by' => $reviewerId, 'review_note' => $note, 'reviewed_at' => now()]);
            Employee::logHistory((int) $r['employee_id'], "$status {$r['type']} leave", "{$r['start_date']} to {$r['end_date']} ({$r['days']} days)");
        });
    }
}
