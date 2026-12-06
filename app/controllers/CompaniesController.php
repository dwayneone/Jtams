<?php
declare(strict_types=1);

/**
 * Companies. Staff manage all companies; a company user may only view and edit its own profile
 * (the id in the request is ignored and replaced with the user's own company id).
 */
final class CompaniesController extends Controller
{
    public function handle(string $page): void
    {
        $isCo = $this->isCompany();
        if (is_post()) {
            $act = post('action');
            $id = $isCo ? $this->companyId() : (int) post('id'); // ownership: company users only touch their own record
            if ($act === 'delete') {
                if ($isCo) forbid();
                if (Company::delete($id)) flash('success', 'Company deleted.');
                else flash('error', 'Company has requests/jobs and cannot be deleted.');
                redirect('companies');
            }
            if ($act === 'save') { $this->save($id); return; }
        }

        if (get('new') || get('edit')) {
            if ($isCo && get('new')) redirect('companies');
            $eid = $isCo ? $this->companyId() : (int) get('edit');
            $c = $eid ? Company::find($eid) : null;
            if ($eid && !$c) not_found('Company');
            $this->render('companies/form', ['c' => $c ?? ['id' => 0, 'name' => '', 'contact_person' => '', 'email' => '', 'phone' => '', 'address' => '']]);
            return;
        }
        $this->render('companies/index', ['isCo' => $isCo, 'list' => Company::listFor($isCo ? $this->companyId() : null)]);
    }

    private function save(int $id): void
    {
        $d = ['name' => post('name'), 'contact_person' => nn(post('contact_person')), 'email' => nn(post('email')), 'phone' => nn(post('phone')), 'address' => nn(post('address'))];
        $err = [];
        if ($d['name'] === '') $err[] = 'Company name is required.';
        elseif (mb_strlen($d['name']) > 150) $err[] = 'Company name must be 150 characters or fewer.';
        if ($d['email'] && !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $err[] = 'Email is not valid.';
        if (Company::nameTaken($d['name'], $id)) $err[] = 'A company with that name already exists.';
        if ($this->isCompany() && !$id) $err[] = 'Your account is not linked to a company.';
        if ($id && !Company::find($id)) not_found('Company');
        if ($err) {
            $this->failValidation($err);
            $this->render('companies/form', ['c' => ['id' => $id] + $d]);
            return;
        }
        $id ? Company::save($id, $d) : Company::create($d);
        flash('success', 'Company saved.');
        redirect('companies');
    }
}
