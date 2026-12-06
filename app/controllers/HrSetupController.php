<?php
declare(strict_types=1);

/** Departments and leave types (annual allowance). */
final class HrSetupController extends Controller
{
    public function handle(string $page): void
    {
        if (is_post()) $this->post();
        $this->render('hr_setup/index', ['depts' => Department::allWithCounts(), 'types' => LeaveType::all()]);
    }

    private function post(): never
    {
        $act = post('action'); $id = (int) post('id');
        $name = post('name');
        try {
            switch ($act) {
                case 'dept_save':
                    if ($name === '' || mb_strlen($name) > 100) { flash('error', 'Department name is required (max 100 characters).'); break; }
                    Department::save($id, ['name' => $name, 'description' => nn(post('description'))]);
                    flash('success', 'Department saved.'); break;
                case 'dept_delete':
                    Department::delete($id) ? flash('success', 'Department deleted.') : flash('error', 'Could not save/delete: name already exists or the record is in use.'); break;
                case 'type_save':
                    $days = post('days_allowed');
                    if ($name === '' || !ctype_digit($days)) { flash('error', 'Name and a non-negative allowance are required.'); break; }
                    LeaveType::save($id, ['name' => $name, 'days_allowed' => (int) $days]);
                    flash('success', 'Leave type saved.'); break;
                case 'type_delete':
                    LeaveType::delete($id) ? flash('success', 'Leave type deleted.') : flash('error', 'Could not save/delete: name already exists or the record is in use.'); break;
                default:
                    forbid();
            }
        } catch (PDOException $x) {
            error_log($x->getMessage());
            flash('error', 'Could not save/delete: name already exists or the record is in use.');
        }
        redirect('hr_setup');
    }
}
