<?php
declare(strict_types=1);

final class TrucksController extends Controller
{
    public function handle(string $page): void
    {
        if (is_post()) {
            $act = post('action'); $id = (int) post('id');
            if ($act === 'delete') {
                if (Truck::delete($id)) flash('success', 'Truck deleted.');
                else flash('error', 'Truck has dispatch history and cannot be deleted. Put it in Maintenance instead.');
                redirect('trucks');
            }
            if ($act === 'save') { $this->save($id); return; }
        }
        if (get('new') || get('edit')) {
            $t = get('edit') ? Truck::find((int) get('edit')) : null;
            if (get('edit') && !$t) not_found('Truck');
            $this->render('trucks/form', ['t' => $t ?? ['id' => 0, 'plate_no' => '', 'make_model' => '', 'capacity_tons' => '', 'status' => 'Available'], 'statuses' => Truck::STATUSES]);
            return;
        }
        $this->render('trucks/index', ['list' => Truck::allWithNextDispatch()]);
    }

    private function save(int $id): void
    {
        $d = ['plate_no' => strtoupper(post('plate_no')), 'make_model' => nn(post('make_model')), 'capacity_tons' => (float) post('capacity_tons'), 'status' => post('status')];
        $err = [];
        if ($d['plate_no'] === '') $err[] = 'Plate number is required.';
        elseif (!preg_match('/^[A-Z0-9 -]{2,20}$/', $d['plate_no'])) $err[] = 'Plate number may only contain letters, numbers, spaces and dashes (max 20).';
        if ($d['capacity_tons'] <= 0) $err[] = 'Capacity must be greater than 0.';
        if (!isset(Truck::STATUSES[$d['status']]) && $d['status'] !== 'On Dispatch') $err[] = 'Invalid status.';
        if (Truck::plateTaken($d['plate_no'], $id)) $err[] = 'Plate number already registered.';
        if (!$err && $id && $d['status'] === 'Maintenance' && Truck::hasActiveDispatch($id)) $err[] = 'This truck has active/scheduled dispatches. Cancel or reassign them first.';
        if ($id && !Truck::find($id)) not_found('Truck');
        if ($err) {
            $this->failValidation($err);
            $this->render('trucks/form', ['t' => ['id' => $id, 'capacity_tons' => post('capacity_tons')] + $d, 'statuses' => Truck::STATUSES]);
            return;
        }
        if ($id) { Truck::save($id, $d); Truck::syncStatus($id); flash('success', 'Truck updated.'); }
        else { $d['status'] = $d['status'] === 'Maintenance' ? 'Maintenance' : 'Available'; Truck::create($d); flash('success', 'Truck registered.'); }
        redirect('trucks');
    }
}
