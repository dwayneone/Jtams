<?php
declare(strict_types=1);

/** Daily / weekly driver rosters, the roster generator and manual entries. */
final class RostersController extends Controller
{
    public function handle(string $page): void
    {
        if (is_post()) $this->post();

        $start = valid_date(get('start')) ? week_start(get('start')) : week_start(today());
        $view = get('view') === 'day' ? 'day' : 'week';
        $day = valid_date(get('day')) ? get('day') : today();
        $from = $view === 'day' ? $day : $start;
        $to = $view === 'day' ? $day : ymd($start, '+6 days');

        $byDay = [];
        foreach (Roster::between($from, $to) as $x) $byDay[$x['roster_date']][] = $x;
        $days = [];
        for ($d = new DateTime($from); $d->format('Y-m-d') <= $to; $d->modify('+1 day')) $days[] = $d->format('Y-m-d');

        $this->render('rosters/index', [
            'start' => $start, 'view' => $view, 'day' => $day, 'from' => $from, 'to' => $to, 'byDay' => $byDay, 'days' => $days,
            'drivers' => Driver::active(), 'trucks' => Truck::inService(), 'keep' => ['view' => $view, 'start' => $start, 'day' => $day],
        ]);
    }

    private function post(): never
    {
        $act = post('action');
        $back = ['view' => post('view'), 'start' => post('start'), 'day' => post('day')];
        if ($act === 'generate') {
            $f = post('from'); $t = post('to');
            if (!valid_date($f) || !valid_date($t) || $t < $f || business_days($f, $t) > 400) { flash('error', 'Choose a valid date range.'); redirect('rosters', $back); }
            $added = Roster::generate($f, $t, (bool) post('standby'));
            flash('success', "Roster generated: $added entr" . ($added === 1 ? 'y' : 'ies') . ' added.');
        } elseif ($act === 'add') {
            $date = post('roster_date'); $driver = (int) post('driver_id'); $truck = nn(post('truck_id'));
            if (!valid_date($date) || !$driver) flash('error', 'Date and driver are required.');
            elseif (Roster::driverRostered($date, $driver)) flash('error', 'That driver is already rostered on that date.');
            else {
                Roster::create(['roster_date' => $date, 'driver_id' => $driver, 'truck_id' => $truck, 'shift' => isset(Roster::SHIFTS[post('shift')]) ? post('shift') : 'Day', 'notes' => nn(post('notes'))]);
                flash('success', 'Roster entry added.');
            }
        } elseif ($act === 'delete') {
            Roster::delete((int) post('id'));
            flash('success', 'Entry removed.');
        } else {
            forbid();
        }
        redirect('rosters', $back);
    }
}
