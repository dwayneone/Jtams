<?php
declare(strict_types=1);

/**
 * Application start-up: configuration, error handling, class autoloading and the session.
 * Included once by the front controller (public/index.php).
 */

define('APP_ROOT', dirname(__DIR__));

$GLOBALS['APP_CONFIG'] = require APP_ROOT . '/app/config/config.php';
date_default_timezone_set($GLOBALS['APP_CONFIG']['app']['timezone']);

/* ---------- Errors: never show technical details to users in production ---------- */
error_reporting(E_ALL);
ini_set('display_errors', $GLOBALS['APP_CONFIG']['app']['debug'] ? '1' : '0');
ini_set('log_errors', '1');

/* ---------- Autoload classes from core/, models/ and controllers/ ---------- */
if (is_file(APP_ROOT . '/vendor/autoload.php')) require APP_ROOT . '/vendor/autoload.php'; // PHPMailer
spl_autoload_register(function (string $class): void {
    foreach (['core', 'models', 'controllers'] as $dir) {
        $file = APP_ROOT . "/app/$dir/$class.php";
        if (is_file($file)) { require $file; return; }
    }
});
require APP_ROOT . '/app/core/helpers.php';
require APP_ROOT . '/app/core/Auth.php';            // defines the ROLES constant
require APP_ROOT . '/app/config/routes.php';
require APP_ROOT . '/app/views/helpers.php';
require APP_ROOT . '/app/views/layouts/layout.php';

/** Last-resort handler: log the real error, show a safe page. */
set_exception_handler(function (Throwable $e): void {
    error_log((string) $e);
    if (!headers_sent()) http_response_code(500);
    if ($GLOBALS['APP_CONFIG']['app']['debug']) { echo '<pre>' . e((string) $e) . '</pre>'; return; }
    try { view('errors/500'); } catch (Throwable) { echo 'Sorry, something went wrong. Please try again later.'; }
});

/* ---------- Session ---------- */
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
ini_set('session.use_strict_mode', '1');
session_name('JTAMSSESSID');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => $https]);
session_start();

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: same-origin');
