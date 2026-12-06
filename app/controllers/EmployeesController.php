<?php
declare(strict_types=1);

/** Employee records: list with search/filter, profile with leave balance and work history, create/edit/delete. */
final class EmployeesController extends Controller
{
    public function handle(string $page): void
    {
        if (is_post()) {
            $act = post('action');
            if ($act === 'delete') {
                if (Employee::delete((int) post('id'))) flash('success', 'Employee deleted.');
                else flash('error', 'Cannot delete: employee is linked to other records. Set status to Inactive instead.');
                redirect('employees');
            }
            if ($act === 'save') { $this->save((int) post('id')); return; }
        }

        if (get('new') || get('edit')) {
            $emp = get('edit') ? Employee::find((int) get('edit')) : null;
            if (get('edit') && !$emp) not_found('Employee');
            $this->form($emp ?? ['id' => 0, 'first_name' => '', 'last_name' => '', 'email' => '', 'phone' => '', 'address' => '', 'department_id' => '', 'job_title' => '', 'hire_date' => today(), 'status' => 'Active']);
            return;
        }

        if (get('id')) {
            $emp = Employee::findWithDepartment((int) get('id'));
            if (!$emp) not_found('Employee');
            $this->render('employees/show', ['emp' => $emp, 'hist' => Employee::history((int) $emp['id']), 'leaves' => LeaveRequest::forEmployee((int) $emp['id']), 'bal' => LeaveRequest::balances((int) $emp['id'])]);
            return;
        }

        $search = get('q'); $dep = get('dept'); $st = get('status');
        if (!isset(Employee::STATUSES[$st])) $st = '';
        if ($dep !== '' && !ctype_digit($dep)) $dep = '';
        $this->render('employees/index', ['search' => $search, 'dep' => $dep, 'st' => $st, 'depts' => Department::all(), 'statuses' => Employee::STATUSES, 'list' => Employee::search($search, $dep, $st)]);
    }

    private function form(array $emp): void
    {
        $this->render('employees/form', ['emp' => $emp, 'depts' => Department::all(), 'statuses' => Employee::STATUSES]);
    }

    private function save(int $id): void
    {
        $d = [
            'first_name' => post('first_name'), 'last_name' => post('last_name'), 'email' => post('email'),
            'phone' => nn(post('phone')), 'address' => nn(post('address')), 'department_id' => nn(post('department_id')),
            'job_title' => nn(post('job_title')), 'hire_date' => post('hire_date'), 'status' => post('status', 'Active'),
        ];
        $err = [];
        if ($d['first_name'] === '' || $d['last_name'] === '') $err[] = 'First and last name are required.';
        if (mb_strlen($d['first_name']) > 80 || mb_strlen($d['last_name']) > 80) $err[] = 'Names must be 80 characters or fewer.';
        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $err[] = 'A valid email is required.';
        if ($d['phone'] !== null && !preg_match('/^[0-9 +()\-]{7,20}$/', $d['phone'])) $err[] = 'Phone number may only contain digits, spaces, +, ( ) and dashes.';
        if (!valid_date($d['hire_date'])) $err[] = 'A valid hire date is required.';
        if (!isset(Employee::STATUSES[$d['status']])) $err[] = 'Invalid status.';
        if (Employee::emailTaken($d['email'], $id)) $err[] = 'That email is already used by another employee.';
        if ($id && !Employee::find($id)) not_found('Employee');
        if ($err) {
            $this->failValidation($err);
            $this->form(['id' => $id] + $d);
            return;
        }
        if ($id) {
            Employee::save($id, $d);
            flash('success', 'Employee updated.');
        } else {
            $id = Employee::create($d);
            flash('success', 'Employee registered.');
        }
        redirect('employees', ['id' => $id]);
    }
}
