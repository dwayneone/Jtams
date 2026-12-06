<?php
declare(strict_types=1);

final class DriversController extends Controller
{
    public function handle(string $page): void
    {
        if (is_post()) {
            $act = post('action'); $id = (int) post('id');
            if ($act === 'delete') {
                if (Driver::delete($id)) flash('success', 'Driver deleted.');
                else flash('error', 'Driver has dispatch/payment history and cannot be deleted. Set to Inactive instead.');
                redirect('drivers');
            }
            if ($act === 'save') { $this->save($id); return; }
        }
        if (get('new') || get('edit')) {
            $r = get('edit') ? Driver::find((int) get('edit')) : null;
            if (get('edit') && !$r) not_found('Driver');
            $this->form($r ?? ['id' => 0, 'name' => '', 'license_no' => '', 'license_expiry' => '', 'phone' => '', 'employee_id' => '', 'status' => 'Active']);
            return;
        }
        $list = Driver::allWithStats();
        $soonDate = ymd(today(), '+30 days');
        foreach ($list as &$r) { $r['expired'] = $r['license_expiry'] < today(); $r['expiring'] = !$r['expired'] && $r['license_expiry'] <= $soonDate; } unset($r);
        $this->render('drivers/index', ['list' => $list]);
    }

    private function form(array $r): void
    {
        $this->render('drivers/form', ['r' => $r, 'emps' => Employee::labelled()]);
    }

    private function save(int $id): void
    {
        $d = ['name' => post('name'), 'license_no' => strtoupper(post('license_no')), 'license_expiry' => post('license_expiry'), 'phone' => nn(post('phone')), 'employee_id' => nn(post('employee_id')), 'status' => post('status')];
        $err = [];
        if ($d['name'] === '') $err[] = 'Driver name is required.';
        if ($d['license_no'] === '') $err[] = 'License number is required.';
        if (!valid_date($d['license_expiry'])) $err[] = 'A valid license expiry date is required.';
        if (!in_array($d['status'], ['Active', 'Inactive'], true)) $err[] = 'Invalid status.';
        if ($d['phone'] !== null && !preg_match('/^[0-9 +()\-]{7,20}$/', $d['phone'])) $err[] = 'Phone number may only contain digits, spaces, +, ( ) and dashes.';
        if (Driver::licenceTaken($d['license_no'], $id)) $err[] = 'License number already registered.';
        if (!$err && $id && $d['status'] === 'Inactive' && Driver::hasActiveDispatch($id)) $err[] = 'Driver has active/scheduled dispatches. Reassign them first.';
        if ($id && !Driver::find($id)) not_found('Driver');
        if ($err) {
            $this->failValidation($err);
            $this->form(['id' => $id] + $d);
            return;
        }
        $id ? Driver::save($id, $d) : Driver::create($d);
        flash('success', 'Driver saved.');
        redirect('drivers');
    }
}
