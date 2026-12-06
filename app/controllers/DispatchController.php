<?php
declare(strict_types=1);

/** Dispatch board: queue of approved jobs, truck/driver availability and assignment life cycle. */
final class DispatchController extends Controller
{
    public function handle(string $page): void
    {
        if (is_post()) {
            $act = post('action');
            if ($act === 'assign') $this->assign();
            if (in_array($act, ['start', 'complete', 'cancel'], true)) $this->transition($act);
            forbid();
        }
        if (get('new')) { $this->assignForm(); return; }
        $this->board();
    }

    private function assign(): never
    {
        $jobId = (int) post('job_id'); $truckId = (int) post('truck_id'); $driverId = (int) post('driver_id'); $date = post('dispatch_date');
        $err = Dispatch::validateAssignment(Job::findWithWeight($jobId), Truck::find($truckId), Driver::find($driverId), $date);
        if ($err) { flash_errors($err); redirect('dispatch', ['new' => 1, 'job' => $jobId, 'date' => $date]); }
        Dispatch::assign($jobId, $truckId, $driverId, $date, (int) $this->user['id']);
        flash('success', 'Truck and driver assigned.');
        redirect('dispatch');
    }

    private function transition(string $act): never
    {
        $a = Dispatch::findWithLoad((int) post('id'));
        if (!$a) { flash('error', 'Assignment not found.'); redirect('dispatch'); }
        $msg = Dispatch::transition($a, $act);
        $msg ? flash('success', $msg) : flash('error', 'That action is not valid for the assignment\'s current status.');
        redirect('dispatch');
    }

    private function assignForm(): void
    {
        $jobs = Job::awaitingDispatch();
        $jobId = (int) get('job');
        $sel = null; foreach ($jobs as $j) if ((int) $j['id'] === $jobId) $sel = $j;
        $date = valid_date(get('date')) ? get('date') : ($sel['requested_date'] ?? today());
        if ($date < today()) $date = today();
        $jobOpts = ['' => '— select job —'];
        foreach ($jobs as $j) $jobOpts[$j['id']] = "#{$j['id']} {$j['company']}: {$j['pickup']} → {$j['dest']} ({$j['weight_tons']} t, wanted {$j['requested_date']})";
        $this->render('dispatch/assign', [
            'jobs' => $jobs, 'jobId' => $jobId, 'sel' => $sel, 'date' => $date, 'jobOpts' => $jobOpts,
            'trucks' => Truck::freeOn($date, (float) ($sel['weight_tons'] ?? 0)), 'drivers' => Driver::freeOn($date),
        ]);
    }

    private function board(): void
    {
        $from = valid_date(get('from')) ? get('from') : ymd(today(), '-7 days');
        $to = valid_date(get('to')) ? get('to') : ymd(today(), '+30 days');
        $st = get('status');
        if (!in_array($st, Dispatch::STATUSES, true)) $st = '';
        $avDate = valid_date(get('avail')) ? get('avail') : today();
        $this->render('dispatch/index', [
            'from' => $from, 'to' => $to, 'st' => $st, 'avDate' => $avDate,
            'list' => Dispatch::board($from, $to, $st), 'queue' => Job::awaitingDispatch(),
            'freeTrucks' => Truck::freeOn($avDate), 'freeDrivers' => Driver::freeOn($avDate),
        ]);
    }
}
