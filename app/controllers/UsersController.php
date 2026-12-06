<?php
declare(strict_types=1);

/** Administrator-only user and role management. */
final class UsersController extends Controller
{
    public function handle(string $page): void
    {
        if (is_post()) {
            $act = post('action');
            if ($act === 'delete') { $this->delete((int) post('id')); return; }
            if ($act === 'save') { $this->save((int) post('id')); return; }
        }
        if (get('new') || get('edit')) {
            $r = get('edit') ? User::find((int) get('edit')) : null;
            if (get('edit') && !$r) not_found('User');
            $this->form($r ?? ['id' => 0, 'username' => '', 'full_name' => '', 'email' => '', 'role' => 'dispatcher', 'employee_id' => '', 'company_id' => '', 'active' => 1]);
            return;
        }
        $this->render('users/index', ['list' => User::allWithCompany(), 'me' => $this->user]);
    }

    private function form(array $r): void
    {
        $this->render('users/form', ['r' => $r, 'emps' => Employee::labelled(), 'companies' => Company::options()]);
    }

    private function delete(int $id): void
    {
        if ($id === (int) $this->user['id']) flash('error', 'You cannot delete your own account.');
        elseif (User::delete($id)) flash('success', 'User deleted.');
        else flash('error', 'User is referenced by other records. Disable the account instead.');
        redirect('users');
    }

    private function save(int $id): void
    {
        $d = ['username' => post('username'), 'full_name' => post('full_name'), 'email' => nn(post('email')), 'role' => post('role'),
              'employee_id' => nn(post('employee_id')), 'company_id' => nn(post('company_id')), 'active' => post('active') ? 1 : 0];
        $pw = post('password');
        $err = [];
        if (!preg_match('/^[A-Za-z0-9_.-]{3,30}$/', $d['username'])) $err[] = 'Username must be 3–30 letters, numbers, dot, dash or underscore.';
        if ($d['full_name'] === '') $err[] = 'Full name is required.';
        if (!isset(ROLES[$d['role']])) $err[] = 'Choose a role.';
        if ($d['role'] === 'company' && !$d['company_id']) $err[] = 'Company users must be linked to a company.';
        if ($d['role'] !== 'company') $d['company_id'] = null; else $d['employee_id'] = null;
        if ($d['email'] && !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $err[] = 'Email is not valid.';
        if (!$id && strlen($pw) < 8) $err[] = 'A password of at least 8 characters is required for new users.';
        if ($id && $pw !== '' && strlen($pw) < 8) $err[] = 'New password must be at least 8 characters.';
        if (User::usernameTaken($d['username'], $id)) $err[] = 'Username already taken.';
        if ($id === (int) $this->user['id'] && (!$d['active'] || $d['role'] !== 'admin')) $err[] = 'You cannot disable or demote your own account.';
        if ($id && !$err && ($d['role'] !== 'admin' || !$d['active']) && User::isLastActiveAdmin($id)) $err[] = 'At least one active administrator is required.';
        if ($id && !User::find($id)) not_found('User');
        if ($err) {
            $this->failValidation($err);
            $this->form(['id' => $id] + $d);
            return;
        }
        if ($pw !== '') $d['password_hash'] = password_hash($pw, PASSWORD_DEFAULT);
        $id ? User::save($id, $d) : User::create($d);
        flash('success', 'User saved.');
        redirect('users');
    }
}
