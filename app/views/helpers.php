<?php
declare(strict_types=1);

/* Presentation helpers shared by the views. All dynamic values are escaped with e() (htmlspecialchars). */

function badge(string $status): string
{
    $map = [
        'Pending' => 'warning text-dark', 'Approved' => 'success', 'Rejected' => 'danger', 'Cancelled' => 'secondary',
        'Available' => 'success', 'On Dispatch' => 'primary', 'Maintenance' => 'danger',
        'Active' => 'success', 'Inactive' => 'secondary', 'On Leave' => 'info text-dark', 'Terminated' => 'dark',
        'Pending Dispatch' => 'warning text-dark', 'Dispatched' => 'info text-dark', 'In Transit' => 'primary', 'Delivered' => 'success',
        'Scheduled' => 'info text-dark', 'Completed' => 'success', 'Paid' => 'success', 'Standby' => 'secondary',
    ];
    return '<span class="badge bg-' . ($map[$status] ?? 'secondary') . '">' . e($status) . '</span>';
}

/** Message shown by Bootstrap under a field that fails client-side validation. */
function invalid_feedback(string $label): string
{
    return '<div class="invalid-feedback">' . e(preg_replace('/\s*\(.*$/', '', $label)) . ' is required or not valid.</div>';
}

/* form field helpers: every field gets a <label for> that matches its id */
function f_input(string $name, string $label, $val = '', string $type = 'text', string $attrs = '', string $col = 'col-md-6'): string
{
    return "<div class=\"$col\"><label class=\"form-label\" for=\"f_$name\">" . e($label) . "</label><input class=\"form-control\" id=\"f_$name\" name=\"$name\" type=\"$type\" value=\"" . e($val) . "\" $attrs>" . invalid_feedback($label) . '</div>';
}
function f_select(string $name, string $label, array $opts, $val = '', string $attrs = '', string $col = 'col-md-6'): string
{
    $h = "<div class=\"$col\"><label class=\"form-label\" for=\"f_$name\">" . e($label) . "</label><select class=\"form-select\" id=\"f_$name\" name=\"$name\" $attrs>";
    foreach ($opts as $k => $v) $h .= '<option value="' . e($k) . '"' . ((string) $k === (string) $val ? ' selected' : '') . '>' . e($v) . '</option>';
    return $h . '</select>' . invalid_feedback($label) . '</div>';
}
function f_text(string $name, string $label, $val = '', string $attrs = '', string $col = 'col-12'): string
{
    return "<div class=\"$col\"><label class=\"form-label\" for=\"f_$name\">" . e($label) . "</label><textarea class=\"form-control\" id=\"f_$name\" name=\"$name\" rows=\"2\" $attrs>" . e($val) . '</textarea>' . invalid_feedback($label) . '</div>';
}
function opts(array $rows, string $key = 'id', string $label = 'name', ?string $blank = null): array
{
    $o = $blank !== null ? ['' => $blank] : [];
    foreach ($rows as $r) $o[$r[$key]] = $r[$label];
    return $o;
}
/** Delete is always a POST form with a CSRF token - never a GET link. */
function delete_btn(string $page, int $id, string $msg = 'Delete this record?'): string
{
    return '<form method="post" class="d-inline" onsubmit="return confirm(\'' . e($msg) . '\')">' . csrf_field()
        . '<input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="' . $id . '">'
        . '<button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button></form>';
}

/** Flash messages (success / error / warning) consumed once by the page that shows them. */
function flash_messages(bool $dismissible = true): void
{
    foreach ($_SESSION['flash'] ?? [] as [$t, $m]) {
        $cls = $t === 'error' ? 'danger' : e($t);
        echo $dismissible
            ? '<div class="alert alert-' . $cls . ' alert-dismissible fade show">' . e($m) . '<button class="btn-close" data-bs-dismiss="alert"></button></div>' . "\n"
            : '<div class="alert alert-' . $cls . '">' . e($m) . '</div>';
    }
    unset($_SESSION['flash']);
}
