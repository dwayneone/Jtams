<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;

/**
 * Sends transactional email through authenticated SMTP using PHPMailer (installed by Composer).
 * SMTP settings come from the environment (.env), never from the repository.
 * Failures are logged and reported as `false`; they never crash the request or reveal credentials.
 *
 * MAIL_DRIVER=log writes messages to storage/logs/mail.log instead (used by the automated tests).
 */
final class Mailer
{
    /** Render an email template from app/views/emails and send it. */
    public static function sendTemplate(string $to, string $toName, string $subject, string $template, array $data = []): bool
    {
        $data['appUrl'] = config('app')['url'];
        ob_start();
        view('emails/' . $template, $data);
        $html = (string) ob_get_clean();
        return self::send($to, $toName, $subject, $html);
    }

    public static function send(string $to, string $toName, string $subject, string $html): bool
    {
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) { error_log("Mailer: not sent \"$subject\" - invalid recipient address"); return false; }
        $c = config('mail');
        $plain = strtr($html, ['</td><td>' => ': ', '<br>' => "\n", '</p>' => "\n", '</tr>' => "\n", '</h2>' => "\n"]);
        $text = trim(preg_replace("/\n{3,}/", "\n\n", html_entity_decode(strip_tags($plain), ENT_QUOTES, 'UTF-8')));

        if ($c['driver'] === 'log') {
            $entry = sprintf("[%s] To: %s <%s>\nSubject: %s\n\n%s\n%s\n", now(), $toName, $to, $subject, $text, str_repeat('-', 60));
            return file_put_contents(APP_ROOT . '/storage/logs/mail.log', $entry, FILE_APPEND | LOCK_EX) !== false;
        }

        if (!class_exists(PHPMailer::class)) {
            error_log('Mailer: PHPMailer is not installed. Run `composer install`.');
            return false;
        }
        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = (string) $c['host'];
            $mail->Port = $c['port'];
            $mail->SMTPAuth = true;                       // authenticated SMTP
            $mail->Username = (string) $c['username'];
            $mail->Password = (string) $c['password'];
            if ($c['encryption'] === 'ssl') $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            elseif ($c['encryption'] === 'tls') $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            else { $mail->SMTPSecure = ''; $mail->SMTPAutoTLS = false; }
            $mail->Timeout = 10;
            $mail->CharSet = 'UTF-8';
            $mail->setFrom((string) $c['from_address'], (string) $c['from_name']);
            $mail->addAddress($to, $toName);
            $mail->Subject = $subject;
            $mail->isHTML(true);
            $mail->Body = $html;
            $mail->AltBody = $text;
            $mail->send();
            error_log("Mailer: sent \"$subject\" to $to via {$c['host']}:{$c['port']}"); // delivery record in the server log
            return true;
        } catch (Throwable $e) {
            // Log the reason for developers; the user only sees a friendly message.
            error_log('Mailer: could not send "' . $subject . '" - ' . $e->getMessage());
            return false;
        }
    }
}
