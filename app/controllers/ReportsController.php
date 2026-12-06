<?php
declare(strict_types=1);

/**
 * Reports with CSV export (selected enhancement). Each role only sees the reports it is allowed;
 * running a report (POST) records it in the report history; GET only displays / exports.
 */
final class ReportsController extends Controller
{
    public function handle(string $page): void
    {
        $allowed = Report::allowedFor($this->user['role']);
        $src = is_post() ? $_POST : $_GET;
        $type = trim((string) ($src['type'] ?? ''));
        $fromIn = trim((string) ($src['from'] ?? ''));
        $toIn = trim((string) ($src['to'] ?? ''));
        $from = valid_date($fromIn) ? $fromIn : date('Y-01-01');
        $to = valid_date($toIn) ? $toIn : today();

        $result = null;
        if ($type !== '' && !isset(Report::CATALOG[$type])) {
            flash('error', 'Choose a report from the list.');
            $type = '';
        } elseif ($type !== '' && !isset($allowed[$type])) {
            forbid(); // role is not allowed this report, even via a crafted URL
        } elseif ($type !== '') {
            if ($to < $from) {
                flash('error', 'The "To" date must be on or after the "From" date.');
                if (get('export') === 'csv') redirect('reports');
            } else {
                $result = Report::build($type, $from, $to);
                if (get('export') === 'csv') $this->csv($type, $from, $to, $result);
                if (is_post()) Report::log($allowed[$type][0], $type, $from, $to, count($result[1]), (int) $this->user['id']);
            }
        }
        $this->render('reports/index', ['allowed' => $allowed, 'type' => $type, 'from' => $from, 'to' => $to, 'result' => $result, 'history' => Report::recent()]);
    }

    private function csv(string $type, string $from, string $to, array $result): never
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="jtams_' . $type . '_' . $from . '_' . $to . '.csv"');
        $o = fopen('php://output', 'w');
        fputcsv($o, $result[0]);
        // Guard against CSV/formula injection when the file is opened in a spreadsheet.
        foreach ($result[1] as $line) fputcsv($o, array_map(fn($c) => preg_match('/^[=+\-@]/', (string) $c) ? "'" . $c : $c, $line));
        exit;
    }
}
