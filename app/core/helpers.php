<?php
declare(strict_types=1);

/* Small shared utilities: request input, output escaping, redirects, flash messages, dates, CSRF. */

function config(string $section): array { return $GLOBALS['APP_CONFIG'][$section] ?? []; }

/* ---------- Output / request helpers ---------- */
function e($v): string { return htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8'); }
function nn($v) { $v = is_string($v) ? trim($v) : $v; return ($v === '' || $v === null) ? null : $v; }
function post(string $k, string $d = ''): string { $v = $_POST[$k] ?? $d; return is_string($v) ? trim($v) : $d; }
function get(string $k, string $d = ''): string { $v = $_GET[$k] ?? $d; return is_string($v) ? trim($v) : $d; }
function is_post(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }
function money($n): string { return 'J$' . number_format((float) $n, 2); }
function url(string $page, array $params = []): string { return 'index.php?' . http_build_query(['page' => $page] + $params); }
function redirect(string $page, array $params = []): never { header('Location: ' . url($page, $params)); exit; }

/** One-time messages stored in the session and shown by the layout on the next page view. */
function flash(string $type, string $msg): void { $_SESSION['flash'][] = [$type, $msg]; }
function flash_errors(array $errors): void { foreach ($errors as $m) flash('error', $m); }

/* ---------- Dates ---------- */
function valid_date(string $d): bool { $x = DateTime::createFromFormat('Y-m-d', $d); return $x && $x->format('Y-m-d') === $d; }
function today(): string { return date('Y-m-d'); }
function now(): string { return date('Y-m-d H:i:s'); }
function ymd(string $d, string $mod): string { return (new DateTime($d))->modify($mod)->format('Y-m-d'); }
function week_start(string $d): string { return ymd($d, 'monday this week'); }
function business_days(string $from, string $to): int
{
    $n = 0;
    for ($d = new DateTime($from), $end = new DateTime($to); $d <= $end; $d->modify('+1 day')) {
        if ((int) $d->format('N') < 6) $n++;
    }
    return $n;
}

/* ---------- CSRF ---------- */
function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(24));
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_valid(): bool { return hash_equals(csrf_token(), (string) ($_POST['csrf'] ?? '')); }

/* ---------- Auth shortcuts used by views and controllers ---------- */
function user(): ?array { return Auth::user(); }
function is_role(string ...$roles): bool { return Auth::hasRole(...$roles); }

/** Render a view file from app/views with the given variables. */
function view(string $__view, array $__data = []): void
{
    extract($__data, EXTR_SKIP); // the odd parameter names avoid clashing with template variables
    require APP_ROOT . '/app/views/' . $__view . '.php';
}

function forbid(): never { http_response_code(403); view('errors/403'); exit; }
function not_found(string $what = 'Record'): never { http_response_code(404); view('errors/404', ['what' => $what]); exit; }
