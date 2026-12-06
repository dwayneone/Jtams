<?php
declare(strict_types=1);

/**
 * SMTP diagnostic: sends one test email and prints the full SMTP conversation.
 * Usage (Docker):  docker compose exec web php app/cli/mail_test.php you@example.com
 */
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

define('APP_ROOT', dirname(__DIR__, 2));
$GLOBALS['APP_CONFIG'] = require APP_ROOT . '/app/config/config.php';
$c = $GLOBALS['APP_CONFIG']['mail'];
$to = $argv[1] ?? 'test@example.com';

echo "MAIL_DRIVER     = {$c['driver']}\n";
echo "MAIL_HOST:PORT  = {$c['host']}:{$c['port']}\n";
echo "MAIL_ENCRYPTION = {$c['encryption']}\n";
echo "MAIL_USERNAME   = " . ($c['username'] ? 'set' : 'EMPTY') . ", MAIL_PASSWORD = " . ($c['password'] ? 'set' : 'EMPTY') . "\n";

if ($c['driver'] !== 'smtp') { echo "\nMAIL_DRIVER is not 'smtp' - emails are written to storage/logs/mail.log instead of being sent.\n"; exit(1); }
if (!is_file(APP_ROOT . '/vendor/autoload.php')) { echo "\nPHPMailer is not installed (vendor/ missing). Rebuild: docker compose up -d --build\n"; exit(1); }
require APP_ROOT . '/vendor/autoload.php';

$mail = new PHPMailer\PHPMailer\PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->SMTPDebug = 2; // print the SMTP conversation
    $mail->Host = (string) $c['host'];
    $mail->Port = $c['port'];
    $mail->SMTPAuth = true;
    $mail->Username = (string) $c['username'];
    $mail->Password = (string) $c['password'];
    if ($c['encryption'] === 'ssl') $mail->SMTPSecure = 'ssl';
    elseif ($c['encryption'] === 'tls') $mail->SMTPSecure = 'tls';
    else { $mail->SMTPSecure = ''; $mail->SMTPAutoTLS = false; }
    $mail->Timeout = 10;
    $mail->setFrom((string) $c['from_address'], (string) $c['from_name']);
    $mail->addAddress($to);
    $mail->Subject = 'JTAMS SMTP test';
    $mail->Body = 'If you can read this, JTAMS email is working.';
    $mail->send();
    echo "\nSUCCESS - check the inbox (Mailpit: http://localhost:8025)\n";
} catch (Throwable $e) {
    echo "\nFAILED: " . $mail->ErrorInfo . "\n";
    exit(1);
}
