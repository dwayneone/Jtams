<?php
declare(strict_types=1);

final class ServiceRequest extends Model
{
    public const STATUSES = ['Pending', 'Approved', 'Rejected', 'Cancelled'];
    public const UPLOAD_DIR = 'requests';

    public static function find(int $id): ?array { return self::row('SELECT * FROM service_requests WHERE id=?', [$id]); }

    /** Full row with company/location names (used for emails and attachment downloads). */
    public static function findDetailed(int $id): ?array
    {
        return self::row('SELECT r.*, c.name AS company, c.email AS company_email, c.contact_person, p.name AS pickup, d.name AS dest FROM service_requests r JOIN companies c ON c.id=r.company_id JOIN locations p ON p.id=r.pickup_location_id JOIN locations d ON d.id=r.dest_location_id WHERE r.id=?', [$id]);
    }

    public static function findForCompany(int $id, int $companyId): ?array
    {
        return self::row('SELECT * FROM service_requests WHERE id=? AND company_id=?', [$id, $companyId]);
    }

    /** Request list, optionally limited to one company (ownership) and filtered by status. */
    public static function search(?int $companyId, string $status): array
    {
        $sql = 'SELECT r.*, c.name AS company, p.name AS pickup, d.name AS dest, j.id AS job_id, j.status AS job_status FROM service_requests r JOIN companies c ON c.id=r.company_id JOIN locations p ON p.id=r.pickup_location_id JOIN locations d ON d.id=r.dest_location_id LEFT JOIN delivery_jobs j ON j.request_id=r.id WHERE 1=1';
        $p = [];
        if ($companyId !== null) { $sql .= ' AND r.company_id=?'; $p[] = $companyId; }
        if ($status !== '') { $sql .= ' AND r.status=?'; $p[] = $status; }
        return self::rows($sql . " ORDER BY (r.status='Pending') DESC, r.created_at DESC, r.id DESC", $p);
    }

    /** Business rules for a new request. Returns a list of error messages (empty = valid). */
    public static function validate(array $d, int $companyId): array
    {
        $err = [];
        if (!$companyId) $err[] = 'Your account is not linked to a company.';
        if (!Location::usableBy($d['pickup_location_id'], $companyId) || !Location::usableBy($d['dest_location_id'], $companyId)) $err[] = 'Choose a valid pickup and destination.';
        elseif ($d['pickup_location_id'] === $d['dest_location_id']) $err[] = 'Pickup and destination must be different.';
        if ($d['cargo_description'] === '') $err[] = 'Describe the cargo.';
        elseif (mb_strlen($d['cargo_description']) > 255) $err[] = 'Cargo description must be 255 characters or fewer.';
        if ($d['weight_tons'] <= 0) $err[] = 'Weight must be greater than 0.';
        $max = Truck::maxCapacity();
        if ($d['weight_tons'] > $max) $err[] = 'Load exceeds the capacity of our largest truck (' . $max . ' t). Split the load into multiple requests.';
        if ($d['distance_km'] < 0) $err[] = 'Distance cannot be negative.';
        if (!valid_date($d['requested_date']) || $d['requested_date'] < today()) $err[] = 'Requested date must be today or later.';
        return $err;
    }

    public static function create(array $d): int { return self::insert('service_requests', $d + ['status' => 'Pending']); }

    public static function cancel(int $id): void { self::update('service_requests', $id, ['status' => 'Cancelled']); }

    /** Approve: mark approved and create the delivery job that enters the dispatch queue. */
    public static function approve(int $id, float $distanceKm, ?string $note, int $userId): void
    {
        Database::transaction(function () use ($id, $distanceKm, $note, $userId) {
            self::update('service_requests', $id, ['status' => 'Approved', 'distance_km' => max(0, $distanceKm), 'review_note' => $note, 'reviewed_by' => $userId]);
            self::insert('delivery_jobs', ['request_id' => $id, 'status' => 'Pending Dispatch']);
        });
    }

    public static function reject(int $id, ?string $note, int $userId): void
    {
        self::update('service_requests', $id, ['status' => 'Rejected', 'review_note' => $note, 'reviewed_by' => $userId]);
    }

    /** People to notify about a request: the company's contact email plus its active company users. */
    public static function contacts(array $request): array
    {
        $to = [];
        if ($request['company_email']) $to[strtolower($request['company_email'])] = $request['contact_person'] ?: $request['company'];
        foreach (User::companyContacts((int) $request['company_id']) as $u) $to[strtolower($u['email'])] ??= $u['full_name'];
        return $to;
    }
}
