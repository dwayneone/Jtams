<?php
declare(strict_types=1);

final class Employee extends Model
{
    public const STATUSES = ['Active' => 'Active', 'On Leave' => 'On Leave', 'Inactive' => 'Inactive', 'Terminated' => 'Terminated'];

    public static function find(int $id): ?array { return self::row('SELECT * FROM employees WHERE id=?', [$id]); }

    public static function exists(int $id): bool { return (bool) self::row('SELECT id FROM employees WHERE id=?', [$id]); }

    public static function findWithDepartment(int $id): ?array
    {
        return self::row('SELECT e.*, d.name AS dept FROM employees e LEFT JOIN departments d ON d.id=e.department_id WHERE e.id=?', [$id]);
    }

    /** Search & filter: keyword (name, number, email), department and status. */
    public static function search(string $q, string $dept, string $status): array
    {
        $sql = 'SELECT e.*, d.name AS dept FROM employees e LEFT JOIN departments d ON d.id=e.department_id WHERE 1=1';
        $p = [];
        if ($q !== '') { $sql .= ' AND (e.first_name LIKE ? OR e.last_name LIKE ? OR e.employee_no LIKE ? OR e.email LIKE ?)'; $p = array_fill(0, 4, "%$q%"); }
        if ($dept !== '') { $sql .= ' AND e.department_id=?'; $p[] = (int) $dept; }
        if ($status !== '') { $sql .= ' AND e.status=?'; $p[] = $status; }
        return self::rows($sql . ' ORDER BY e.last_name, e.first_name', $p);
    }

    /** Options labelled "Last, First (EMP-0001)". */
    public static function labelled(bool $excludeTerminated = false): array
    {
        $emps = $excludeTerminated
            ? self::rows("SELECT id, employee_no, first_name, last_name FROM employees WHERE status<>'Terminated' ORDER BY last_name, first_name")
            : self::rows('SELECT id, first_name, last_name, employee_no FROM employees ORDER BY last_name');
        foreach ($emps as &$x) $x['label'] = $x['last_name'] . ', ' . $x['first_name'] . ' (' . $x['employee_no'] . ')'; unset($x);
        return $emps;
    }

    public static function emailTaken(string $email, int $exceptId = 0): bool
    {
        return (bool) self::val('SELECT id FROM employees WHERE email=? AND id<>?', [$email, $exceptId]);
    }

    /** Register a new employee, assign the EMP-#### number and record the hire in the work history. */
    public static function create(array $d): int
    {
        return Database::transaction(function () use ($d) {
            $d['employee_no'] = 'TMP' . bin2hex(random_bytes(6));
            $id = self::insert('employees', $d);
            self::update('employees', $id, ['employee_no' => sprintf('EMP-%04d', $id)]);
            self::logHistory($id, 'Hired', 'Joined as ' . ($d['job_title'] ?: 'employee'));
            return $id;
        });
    }

    /** Update and record department / role / status changes in the work history. */
    public static function save(int $id, array $d): void
    {
        Database::transaction(function () use ($id, $d) {
            $old = self::find($id);
            self::update('employees', $id, $d);
            if (!$old) return;
            if ((string) $old['department_id'] !== (string) $d['department_id']) {
                self::logHistory($id, 'Department change', Department::nameOf($d['department_id'] ? (int) $d['department_id'] : null) ?: 'None');
            }
            if ((string) $old['job_title'] !== (string) $d['job_title']) self::logHistory($id, 'Role change', (string) $d['job_title']);
            if ($old['status'] !== $d['status']) self::logHistory($id, 'Status: ' . $d['status']);
        });
    }

    public static function delete(int $id): bool { return self::deleteById('employees', $id); }

    public static function logHistory(int $empId, string $event, ?string $notes = null): void
    {
        self::insert('employee_history', ['employee_id' => $empId, 'event_date' => today(), 'event' => $event, 'notes' => $notes]);
    }

    public static function history(int $empId): array
    {
        return self::rows('SELECT * FROM employee_history WHERE employee_id=? ORDER BY event_date DESC, id DESC', [$empId]);
    }
}
