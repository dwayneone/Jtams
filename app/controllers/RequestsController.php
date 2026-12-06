<?php
declare(strict_types=1);

/**
 * Trucking service requests.
 *  - company users submit, cancel and view only their own requests (ownership enforced in every query)
 *  - dispatchers/admins approve (creates a delivery job) or reject; the company is emailed the decision
 *  - an optional supporting document can be attached and downloaded only by its owner or staff
 */
final class RequestsController extends Controller
{
    public function handle(string $page): void
    {
        $isCo = $this->isCompany();
        if (is_post()) {
            $act = post('action');
            if ($act === 'submit' && $isCo) { $this->submit(); return; }
            if ($act === 'cancel' && $isCo) { $this->cancel((int) post('id')); }
            if (in_array($act, ['approve', 'reject'], true) && !$isCo) { $this->decide($act, (int) post('id')); }
            forbid(); // any other combination (e.g. a company user posting "approve") is rejected
        }
        if (get('file')) { $this->download((int) get('file')); }
        if (get('new') && $isCo) {
            $this->form(['pickup_location_id' => '', 'dest_location_id' => '', 'cargo_description' => '', 'weight_tons' => '', 'distance_km' => '', 'requested_date' => '']);
            return;
        }
        $st = get('status');
        if (!in_array($st, ServiceRequest::STATUSES, true)) $st = '';
        $this->render('requests/index', ['isCo' => $isCo, 'st' => $st, 'list' => ServiceRequest::search($isCo ? $this->companyId() : null, $st)]);
    }

    private function form(array $v): void
    {
        $this->render('requests/form', ['v' => $v, 'locs' => Location::choicesFor($this->companyId()), 'maxMb' => config('uploads')['max_bytes'] / 1024 / 1024, 'maxBytes' => config('uploads')['max_bytes']]);
    }

    private function submit(): void
    {
        $cid = $this->companyId();
        $d = ['company_id' => $cid, 'pickup_location_id' => (int) post('pickup_location_id'), 'dest_location_id' => (int) post('dest_location_id'),
              'cargo_description' => post('cargo_description'), 'weight_tons' => (float) post('weight_tons'), 'distance_km' => (float) post('distance_km'),
              'requested_date' => post('requested_date')];
        $err = ServiceRequest::validate($d, $cid);
        if (!$err) {
            [$file, $uploadError] = Upload::store($_FILES['attachment'] ?? null, ServiceRequest::UPLOAD_DIR);
            if ($uploadError) $err[] = $uploadError;
            elseif ($file) $d += ['attachment_file' => $file['file'], 'attachment_name' => $file['name'], 'attachment_mime' => $file['mime']];
        }
        if ($err) {
            $this->failValidation($err);
            $this->form(['pickup_location_id' => post('pickup_location_id'), 'dest_location_id' => post('dest_location_id'), 'cargo_description' => post('cargo_description'),
                         'weight_tons' => post('weight_tons'), 'distance_km' => post('distance_km'), 'requested_date' => post('requested_date')]);
            return;
        }
        ServiceRequest::create($d);
        flash('success', 'Service request submitted. You will see its status here once reviewed.');
        redirect('requests');
    }

    private function cancel(int $id): never
    {
        $r = ServiceRequest::findForCompany($id, $this->companyId()); // ownership check
        if ($r && $r['status'] === 'Pending') { ServiceRequest::cancel((int) $r['id']); flash('success', 'Request cancelled.'); }
        else flash('error', 'Only pending requests can be cancelled.');
        redirect('requests');
    }

    private function decide(string $act, int $id): never
    {
        $r = ServiceRequest::find($id);
        if (!$r || $r['status'] !== 'Pending') { flash('error', 'That request is no longer pending.'); redirect('requests'); }
        $note = nn(post('note'));
        $dist = post('distance_km', (string) $r['distance_km']);
        if ($note !== null && mb_strlen($note) > 255) { flash('error', 'The note must be 255 characters or fewer.'); redirect('requests'); }
        if (!is_numeric($dist) || (float) $dist < 0) { flash('error', 'Confirmed distance must be a number of kilometres (0 or more).'); redirect('requests'); }

        if ($act === 'approve') {
            ServiceRequest::approve($id, (float) $dist, $note, (int) $this->user['id']);
            $msg = 'Request approved and added to the dispatch queue.';
            $status = 'Approved';
        } else {
            ServiceRequest::reject($id, $note, (int) $this->user['id']);
            $msg = 'Request rejected.';
            $status = 'Rejected';
        }
        // Required notification 2: application event - tell the company about the decision.
        $detail = ServiceRequest::findDetailed($id);
        $contacts = ServiceRequest::contacts($detail);
        $sent = 0;
        foreach ($contacts as $email => $name) {
            $sent += Mailer::sendTemplate($email, $name, "Service request #$id $status", 'request_decision',
                ['r' => $detail, 'status' => $status, 'note' => $note, 'name' => $name]) ? 1 : 0;
        }
        flash('success', $msg . ($sent ? ' The company was notified by email.' : ''));
        if ($contacts && !$sent) flash('warning', 'The decision was saved, but the notification email could not be sent.');
        redirect('requests');
    }

    /** Download an attachment: the owning company or staff only. */
    private function download(int $id): never
    {
        $r = $this->isCompany() ? ServiceRequest::findForCompany($id, $this->companyId()) : ServiceRequest::find($id);
        $path = $r ? Upload::path(ServiceRequest::UPLOAD_DIR, $r['attachment_file']) : null;
        if (!$path) not_found('Attachment');
        Upload::send($path, $r['attachment_mime'], $r['attachment_name'] ?: $r['attachment_file']);
    }
}
