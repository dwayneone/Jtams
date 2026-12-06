<?php
declare(strict_types=1);

const ROLES = ['admin' => 'Administrator', 'dispatcher' => 'Dispatcher', 'hr' => 'HR', 'company' => 'Company User'];

/**
 * Authentication state. Passwords are hashed with password_hash() and checked with
 * password_verify(); the session id is regenerated on login and the session destroyed on logout.
 */
final class Auth
{
    private static ?array $user = null;
    private static bool $loaded = false;

    public static function user(): ?array
    {
        if (!self::$loaded) {
            self::$loaded = true;
            if (!empty($_SESSION['uid'])) {
                self::$user = User::findActive((int) $_SESSION['uid']);
                if (!self::$user) unset($_SESSION['uid']);
            }
        }
        return self::$user;
    }

    public static function hasRole(string ...$roles): bool
    {
        $u = self::user();
        return $u && in_array($u['role'], $roles, true);
    }

    /** Returns true and starts an authenticated session when the credentials are valid. */
    public static function attempt(string $username, string $password): bool
    {
        $u = User::findByUsername($username);
        if (!$u || !$u['active'] || !password_verify($password, $u['password_hash'])) {
            usleep(300000); // small delay on failures to slow brute force
            return false;
        }
        if (password_needs_rehash($u['password_hash'], PASSWORD_DEFAULT)) {
            User::setPassword((int) $u['id'], $password);
        }
        session_regenerate_id(true);       // prevent session fixation
        unset($_SESSION['csrf']);           // fresh CSRF token for the new session
        $_SESSION['uid'] = (int) $u['id'];
        self::$loaded = false;
        return true;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        self::$user = null;
    }
}
