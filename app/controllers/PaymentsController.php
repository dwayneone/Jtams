<?php
declare(strict_types=1);

/** Driver payroll: calculator, payment generation, pay slips, mark paid / void. */
final class PaymentsController extends Controller
{
    public function handle(string $page): void
    {
        if (is_post()) $this->post();

        if (get('view')) {
            $p = Payment::findWithDriver((int) get('view'));
            if (!$p) not_found('Payment');
            $this->render('payments/slip', ['p' => $p, 'trips' => Payment::trips((int) $p['id'])]);
            return;
        }

        $did = (int) get('driver_id');
        $f = valid_date(get('from')) ? get('from') : date('Y-m-01');
        $t = valid_date(get('to')) ? get('to') : today();
        $preview = null;
        if ($did) {
            if ($t < $f) flash('error', 'The "To" date must be on or after the "From" date.');
            else { $trips = Payment::unpaidTrips($did, $f, $t); $preview = ['trips' => $trips, 'calc' => Payment::calculate($trips)]; }
        }
        $list = Payment::allWithDriver();
        $sum = ['pending' => 0, 'paid' => 0];
        foreach ($list as $x) $sum[$x['status'] === 'Paid' ? 'paid' : 'pending'] += (float) $x['total'];

        $this->render('payments/index', [
            'drivers' => Driver::options(), 'did' => $did, 'f' => $f, 't' => $t, 'preview' => $preview, 'rate' => PaymentRate::active(),
            'list' => $list, 'sum' => $sum, 'unpaidTrips' => Payment::unpaidTripCount(),
        ]);
    }

    private function post(): never
    {
        $act = post('action');
        if ($act === 'generate') {
            $did = (int) post('driver_id'); $f = post('from'); $t = post('to');
            if (!Driver::find($did) || !valid_date($f) || !valid_date($t) || $t < $f) { flash('error', 'Choose a driver and a valid period.'); redirect('payments'); }
            $result = Payment::generate($did, $f, $t, (int) $this->user['id']);
            if (!$result) { flash('error', 'No unpaid trips for that driver in this period.'); redirect('payments', ['driver_id' => $did, 'from' => $f, 'to' => $t]); }
            [$pid, $c] = $result;
            flash('success', 'Payment ' . money($c['total']) . ' generated.');
            redirect('payments', ['view' => $pid]);
        }
        if ($act === 'paid') {
            $p = Payment::find((int) post('id'));
            if ($p && $p['status'] === 'Pending') { Payment::markPaid((int) $p['id']); flash('success', 'Marked as paid.'); }
            else flash('error', 'Only pending payments can be marked as paid.');
            redirect('payments');
        }
        if ($act === 'void') {
            $p = Payment::find((int) post('id'));
            if ($p && $p['status'] === 'Pending') { Payment::void((int) $p['id']); flash('success', 'Pending payment voided; its trips are available again.'); }
            else flash('error', 'Only pending payments can be voided.');
            redirect('payments');
        }
        forbid();
    }
}
