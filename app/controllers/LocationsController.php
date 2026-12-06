<?php
declare(strict_types=1);

/** Pickup points and destinations. Company users may only change their own (not shared) locations. */
final class LocationsController extends Controller
{
    public function handle(string $page): void
    {
        if (is_post()) {
            $act = post('action'); $id = (int) post('id');
            $existing = $id ? Location::find($id) : null;
            if ($id && !Location::canEdit($existing, $this->user)) forbid(); // ownership enforced on the server
            if ($act === 'delete') {
                if (!$id) forbid();
                if (Location::delete($id)) flash('success', 'Location deleted.');
                else flash('error', 'Location is used by service requests and cannot be deleted.');
                redirect('locations');
            }
            if ($act === 'save') { $this->save($id); return; }
        }

        if (get('new') || get('edit')) {
            $l = get('edit') ? Location::find((int) get('edit')) : null;
            if (get('edit') && !$l) not_found('Location');
            if ($l && !Location::canEdit($l, $this->user)) forbid();
            $this->form($l ?? ['id' => 0, 'name' => '', 'parish' => '', 'address' => '', 'company_id' => '']);
            return;
        }
        $list = Location::listFor($this->isCompany() ? $this->companyId() : null);
        foreach ($list as &$l) $l['can_edit'] = Location::canEdit($l, $this->user); unset($l);
        $this->render('locations/index', ['list' => $list]);
    }

    private function form(array $l): void
    {
        $this->render('locations/form', ['l' => $l, 'isCo' => $this->isCompany(), 'parishes' => Location::PARISHES, 'companies' => $this->isCompany() ? [] : Company::options()]);
    }

    private function save(int $id): void
    {
        $d = ['name' => post('name'), 'parish' => nn(post('parish')), 'address' => nn(post('address'))];
        $d['company_id'] = $this->isCompany() ? $this->companyId() : nn(post('company_id'));
        $err = [];
        if ($d['name'] === '') $err[] = 'Location name is required.';
        elseif (mb_strlen($d['name']) > 120) $err[] = 'Location name must be 120 characters or fewer.';
        if ($d['parish'] !== null && !in_array($d['parish'], Location::PARISHES, true)) $err[] = 'Choose a parish from the list.';
        if ($err) {
            $this->failValidation($err);
            $this->form(['id' => $id] + $d);
            return;
        }
        $id ? Location::save($id, $d) : Location::create($d);
        flash('success', 'Location saved.');
        redirect('locations');
    }
}
