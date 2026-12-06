<?php
declare(strict_types=1);

/** The signed-in user's own account: profile details and password change. */
final class AccountController extends Controller
{
    public function handle(string $page): void
    {
        $u = $this->user;
        if (is_post()) {
            $new = post('new_password');
            if (!password_verify(post('current_password'), $u['password_hash'])) flash('error', 'Current password is incorrect.');
            elseif (strlen($new) < 8) flash('error', 'New password must be at least 8 characters.');
            elseif ($new !== post('confirm_password')) flash('error', 'New passwords do not match.');
            else {
                User::setPassword((int) $u['id'], $new);
                flash('success', 'Password changed.');
            }
            redirect('account');
        }
        $this->render('account/index', ['u' => $u]);
    }
}
