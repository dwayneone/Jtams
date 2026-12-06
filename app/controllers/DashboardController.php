<?php
declare(strict_types=1);

/** Role-specific statistics tiles and charts. */
final class DashboardController extends Controller
{
    public function handle(string $page): void
    {
        $tiles = [];
        $charts = [];
        $series = fn(array $rows, string $cast) => [array_column($rows, 'label'), array_map($cast, array_column($rows, 'n'))];

        if ($this->isCompany()) {
            $cid = $this->companyId();
            $tiles = Stats::companyTiles($cid);
            $charts['jobs'] = ['Deliveries by status', ...$series(Stats::companyJobsByStatus($cid), 'intval'), 'doughnut'];
        } else {
            if (is_role('admin', 'hr')) array_push($tiles, ...Stats::hrTiles());
            if (is_role('admin', 'dispatcher')) array_push($tiles, ...Stats::dispatchTiles());
            if (is_role('admin')) $tiles[] = ['Unpaid driver pay', money(Stats::unpaidDriverPay()), 'danger', 'payments'];

            if (is_role('admin', 'dispatcher')) {
                $charts['jobs'] = ['Jobs by status', ...$series(Stats::jobsByStatus(), 'intval'), 'doughnut'];
                $charts['trips'] = ['Completed trips per month', ...$series(Stats::tripsPerMonth(), 'intval'), 'bar'];
            }
            if (is_role('admin', 'hr')) {
                $charts['leave'] = ['Approved leave days (' . date('Y') . ')', ...$series(Stats::approvedLeaveDays(date('Y')), 'intval'), 'bar'];
            }
            if (is_role('admin')) {
                $charts['pay'] = ['Driver payments per month (J$)', ...$series(Stats::paymentsPerMonth(), 'floatval'), 'bar'];
            }
        }
        $this->render('dashboard/index', ['u' => $this->user, 'tiles' => $tiles, 'charts' => $charts]);
    }
}
