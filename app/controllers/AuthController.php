<?php
declare(strict_types=1);

/** Login, company self-registration and logout. */
final class AuthController extends Controller
{
    public function handle(string $page): void
    {
        match ($page) {
            'login' => $this->login(),
            'register' => $this->register(),
            'logout' => $this->logout(),
        };
    }

    private function login(): void
    {
        if ($this->user) redirect('dashboard');
        if (is_post()) {
            if (Auth::attempt(post('username'), post('password'))) redirect('dashboard');
            flash('error', 'Invalid username or password, or the account is disabled.');
            redirect('login');
        }
        $this->render('auth/login');
    }

    private function register(): void
    {
        if ($this->user) redirect('dashboard');
        $v = ['company' => '', 'contact' => '', 'email' => '', 'phone' => '', 'address' => '', 'username' => '', 'full_name' => ''];

        if (is_post()) {
            foreach ($v as $k => $_) $v[$k] = post($k);
            $pw = post('password');
            $err = [];
            if ($v['company'] === '') $err[] = 'Company name is required.';
            elseif (mb_strlen($v['company']) > 150) $err[] = 'Company name must be 150 characters or fewer.';
            if ($v['full_name'] === '') $err[] = 'Your name is required.';
            if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $err[] = 'A valid email is required.';
            if (!preg_match('/^[A-Za-z0-9_.-]{3,30}$/', $v['username'])) $err[] = 'Username must be 3–30 letters, numbers, dot, dash or underscore.';
            if (strlen($pw) < 8) $err[] = 'Password must be at least 8 characters.';
            if ($pw !== post('password2')) $err[] = 'Passwords do not match.';
            if (!$err && User::findByUsername($v['username'])) $err[] = 'That username is taken.';
            if (!$err && Company::nameTaken($v['company'])) $err[] = 'A company with that name is already registered.';

            if (!$err) {
                Company::register(
                    ['name' => $v['company'], 'contact_person' => nn($v['contact']) ?? $v['full_name'], 'email' => $v['email'], 'phone' => nn($v['phone']), 'address' => nn($v['address'])],
                    ['username' => $v['username'], 'password_hash' => password_hash($pw, PASSWORD_DEFAULT), 'full_name' => $v['full_name'], 'email' => $v['email']]
                );
                // Required notification 1: welcome / registration confirmation email.
                $sent = Mailer::sendTemplate($v['email'], $v['full_name'], 'Welcome to JTAMS - your company account is ready', 'welcome',
                    ['name' => $v['full_name'], 'company' => $v['company'], 'username' => $v['username']]);
                flash('success', 'Company registered. You can now sign in.');
                if (!$sent) flash('warning', 'We could not send your welcome email right now, but your account is ready to use.');
                redirect('login');
            }
            $this->failValidation($err);
        }
        $this->render('auth/register', ['v' => $v]);
    }

    /** Logout must be a POST with a valid CSRF token (checked by the front controller). */
    private function logout(): void
    {
        if (!is_post()) redirect($this->user ? 'dashboard' : 'login');
        Auth::logout();
        header('Location: ' . url('login'));
        exit;
    }
}
