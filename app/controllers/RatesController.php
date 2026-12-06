<?php
declare(strict_types=1);

/** Payment rates used by the payroll calculator. */
final class RatesController extends Controller
{
    public function handle(string $page): void
    {
        if (is_post()) $this->post();
        $this->render('rates/index', ['list' => PaymentRate::all(), 'act' => PaymentRate::active(), 'types' => PaymentRate::TYPES]);
    }

    private function post(): never
    {
        $act = post('action'); $id = (int) post('id');
        if ($act === 'delete') {
            PaymentRate::delete($id) ? flash('success', 'Rate deleted.') : flash('error', 'That rate is in use and cannot be deleted.');
            redirect('rates');
        }
        if ($act === 'save') {
            $rate = post('rate');
            $d = ['name' => post('name'), 'rate_type' => post('rate_type'), 'rate' => (float) $rate, 'active' => post('active') ? 1 : 0];
            $err = [];
            if ($d['name'] === '') $err[] = 'Name is required.';
            elseif (mb_strlen($d['name']) > 80) $err[] = 'Name must be 80 characters or fewer.';
            if (!isset(PaymentRate::TYPES[$d['rate_type']])) $err[] = 'Choose a rate type.';
            if (!is_numeric($rate)) $err[] = 'Rate must be a number.';
            elseif ($d['rate'] < 0) $err[] = 'Rate cannot be negative.';
            if ($err) { flash_errors($err); redirect('rates'); }
            PaymentRate::save($id, $d);
            flash('success', 'Rate saved.');
            redirect('rates');
        }
        forbid();
    }
}
