<?php
declare(strict_types=1);

/**
 * Application configuration.
 *
 * All secrets (database, SMTP) come from environment variables. In Docker they are
 * supplied by docker-compose from the .env file; when running with `php -S` the
 * .env file in the project root is read by load_env() below. The real .env is
 * excluded from Git - only .env.example (placeholders) is committed.
 */

function load_env(string $file): void
{
    if (!is_readable($file)) return;
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) continue;
        [$key, $value] = array_map('trim', explode('=', $line, 2));
        $value = trim($value, "\"'");
        if (getenv($key) === false) putenv("$key=$value"); // real environment wins over the file
    }
}

function env(string $key, ?string $default = null): ?string
{
    $v = getenv($key);
    return ($v === false || $v === '') ? $default : $v;
}

load_env(APP_ROOT . '/.env');

return [
    'app' => [
        'name' => 'JTAMS',
        'env' => env('APP_ENV', 'production'),
        'debug' => env('APP_DEBUG', 'false') === 'true',
        'url' => rtrim(env('APP_URL', 'http://localhost:8080'), '/'),
        'timezone' => env('APP_TIMEZONE', 'America/Jamaica'),
    ],
    'db' => [
        'driver' => env('DB_DRIVER', 'mysql'), // "sqlite" is only used by the automated tests
        'host' => env('DB_HOST', 'db'),
        'port' => env('DB_PORT', '3306'),
        'name' => env('DB_NAME'),
        'user' => env('DB_USER'),
        'pass' => env('DB_PASS'),
        'file' => env('DB_FILE'),
    ],
    'mail' => [
        'driver' => env('MAIL_DRIVER', 'smtp'), // smtp | log
        'host' => env('MAIL_HOST'),
        'port' => (int) env('MAIL_PORT', '587'),
        'username' => env('MAIL_USERNAME'),
        'password' => env('MAIL_PASSWORD'),
        'encryption' => env('MAIL_ENCRYPTION', 'tls'), // tls | ssl | none
        'from_address' => env('MAIL_FROM_ADDRESS', 'no-reply@jtams.example'),
        'from_name' => env('MAIL_FROM_NAME', 'JTAMS'),
    ],
    'uploads' => [
        'dir' => APP_ROOT . '/storage/uploads',
        'max_bytes' => 2 * 1024 * 1024, // 2 MB
        'types' => ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'],
    ],
];
