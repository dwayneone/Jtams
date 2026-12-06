<?php
declare(strict_types=1);

/** Admin/HR approve or reject pending leave (cannot approve their own; balance re-checked). */
final class LeaveApprovalsController extends Controller
{
    public function handle(string $page): void
    {
        if (is_post()) $this->decide();
        $this->render('leave_approvals/index', ['pending' => LeaveRequest::pendingWithBalance(), 'recent' => LeaveRequest::recentlyDecided()]);
    }

    private function decide(): never
    {
        $r = LeaveRequest::findWithType((int) post('id'));
        $decision = post('action');
        $note = nn(post('note'));
        if (!$r || $r['status'] !== 'Pending' || !in_array($decision, ['approve', 'reject'], true)) {
            flash('error', 'That request is no longer pending.');
        } elseif ((int) $r['employee_id'] === (int) $this->user['employee_id'] && $decision === 'approve') {
            flash('error', 'You cannot approve your own leave request.');
        } elseif ($note !== null && mb_strlen($note) > 255) {
            flash('error', 'The note must be 255 characters or fewer.');
        } else {
            $remaining = LeaveRequest::remaining((int) $r['employee_id'], (int) $r['leave_type_id'], $r['start_date']);
            if ($decision === 'approve' && $r['days_allowed'] > 0 && $remaining !== null && $r['days'] > $remaining) {
                flash('error', "Cannot approve: only {$remaining} {$r['type']} day(s) remain.");
            } else {
                $status = $decision === 'approve' ? 'Approved' : 'Rejected';
                LeaveRequest::decide($r, $status, $note, (int) $this->user['id']);
                flash('success', "Request $status.");
            }
        }
        redirect('leave_approvals');
    }
}
