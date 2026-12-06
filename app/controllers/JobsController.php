<?php
declare(strict_types=1);

/** Delivery job tracking. Company users only ever see jobs for their own company. */
final class JobsController extends Controller
{
    public function handle(string $page): void
    {
        $isCo = $this->isCompany();
        $owner = $isCo ? $this->companyId() : null;

        if (is_post()) {
            if (post('action') !== 'cancel' || $isCo) forbid();
            $j = Job::find((int) post('id'));
            if ($j && Job::canCancel($j)) { Job::cancel((int) $j['id']); flash('success', 'Job cancelled.'); }
            else flash('error', 'Only jobs not yet in transit can be cancelled.');
            redirect('jobs');
        }

        if (get('id')) {
            $j = Job::find((int) get('id'), $owner); // ownership: another company's job is "not found"
            if (!$j) not_found('Job');
            $idx = array_search($j['status'], Job::STEPS, true);
            $this->render('jobs/show', ['j' => $j, 'as' => Job::assignments((int) $j['id']), 'steps' => Job::STEPS, 'idx' => $idx, 'isCo' => $isCo, 'canCancel' => !$isCo && Job::canCancel($j)]);
            return;
        }

        $st = get('status');
        if (!in_array($st, Job::STATUSES, true)) $st = '';
        $this->render('jobs/index', ['isCo' => $isCo, 'st' => $st, 'list' => Job::search($owner, $st)]);
    }
}
