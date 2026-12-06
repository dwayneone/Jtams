<?php
declare(strict_types=1);

/**
 * Leave requests. Admin/HR can file and cancel for any employee; other staff only for the
 * employee record linked to their own account (ownership rule enforced here, not in the view).
 */
final class LeaveController extends Controller
{
    private bool $manager;

    public function handle(string $page): void
    {
        $this->manager = is_role('admin', 'hr');
        if (is_post()) {
            $act = post('action');
            if ($act === 'cancel') $this->cancel((int) post('id'));
            if ($act === 'submit') { $this->submit(); return; }
            forbid();
        }
        if (get('new')) { $this->form(['employee_id' => '', 'leave_type_id' => '', 'start_date' => '', 'end_date' => '', 'reason' => '']); return; }

        $st = get('status');
        if (!in_array($st, LeaveRequest::STATUSES, true)) $st = '';
        $this->render('leave/index', ['manager' => $this->manager, 'st' => $st, 'list' => LeaveRequest::search($this->manager ? null : (int) $this->user['employee_id'], $st)]);
    }

    private function form(array $v): void
    {
        $eid = (int) ($this->user['employee_id'] ?: 0);
        $this->render('leave/form', [
            'v' => $v, 'manager' => $this->manager, 'linked' => (bool) $this->user['employee_id'],
            'types' => LeaveType::all(), 'emps' => $this->manager ? Employee::labelled(true) : [],
            'ownBalance' => $eid ? LeaveRequest::balances($eid) : [],
        ]);
    }

    private function cancel(int $id): never
    {
        $r = LeaveRequest::find($id);
        if ($r && $r['status'] === 'Pending' && ($this->manager || (int) $r['employee_id'] === (int) $this->user['employee_id'])) {
            LeaveRequest::cancel((int) $r['id']);
            flash('success', 'Leave request cancelled.');
        } else flash('error', 'Only your own pending requests can be cancelled.');
        redirect('leave');
    }

    private function submit(): void
    {
        $empId = $this->manager ? (int) post('employee_id') : (int) $this->user['employee_id'];
        $typeId = (int) post('leave_type_id');
        $s = post('start_date'); $e = post('end_date');
        $reason = nn(post('reason'));
        [$err, $days] = LeaveRequest::validate($empId, $typeId, $s, $e, $this->manager);
        if ($reason !== null && mb_strlen($reason) > 255) $err[] = 'Reason must be 255 characters or fewer.';
        if ($err) {
            $this->failValidation($err);
            $this->form(['employee_id' => post('employee_id'), 'leave_type_id' => post('leave_type_id'), 'start_date' => $s, 'end_date' => $e, 'reason' => post('reason')]);
            return;
        }
        LeaveRequest::create(['employee_id' => $empId, 'leave_type_id' => $typeId, 'start_date' => $s, 'end_date' => $e, 'days' => $days, 'reason' => $reason]);
        flash('success', "Leave request submitted ($days working day(s)).");
        redirect('leave');
    }
}
