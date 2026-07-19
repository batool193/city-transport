<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Vehicle;
use App\Models\Route;

class VehicleController extends Controller
{
    public function index(array $params = []): void
    {
        $vehicles = (new Vehicle())->allWithRoute();
        $this->view('admin.vehicles.index', ['title' => 'إدارة المركبات', 'vehicles' => $vehicles], 'admin');
    }

    public function create(array $params = []): void
    {
        $this->view('admin.vehicles.form', [
            'title'   => 'إضافة مركبة',
            'vehicle' => null,
            'routes'  => (new Route())->active(),
        ], 'admin');
    }

    public function store(array $params = []): void
    {
        if (!$this->verifyCsrf()) { $this->flash('error', 'CSRF'); $this->redirect('admin/vehicles/create'); return; }
        $data = $this->getFormData();
        $id   = (new Vehicle())->create($data);
        Auth::logAction('CREATE', 'vehicles', Auth::id(), $id);
        $this->flash('success', 'تمت إضافة المركبة');
        $this->redirect('admin/vehicles');
    }

    public function edit(array $params = []): void
    {
        $id      = (int) ($params['id'] ?? 0);
        $vehicle = (new Vehicle())->findWithDetails($id);
        if (!$vehicle) { $this->flash('error', 'المركبة غير موجودة'); $this->redirect('admin/vehicles'); return; }

        $this->view('admin.vehicles.form', [
            'title'   => 'تعديل: ' . $vehicle['vehicle_code'],
            'vehicle' => $vehicle,
            'routes'  => (new Route())->active(),
        ], 'admin');
    }

    public function update(array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        if (!$this->verifyCsrf()) { $this->flash('error', 'CSRF'); $this->redirect("admin/vehicles/{$id}/edit"); return; }
        $data = $this->getFormData();
        (new Vehicle())->update($id, $data);
        Auth::logAction('UPDATE', 'vehicles', Auth::id(), $id);
        $this->flash('success', 'تم التحديث');
        $this->redirect('admin/vehicles');
    }

    public function delete(array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        (new Vehicle())->update($id, ['current_status' => 'out_of_service']);
        Auth::logAction('DELETE', 'vehicles', Auth::id(), $id);
        $this->json(['success' => true]);
    }

    private function getFormData(): array
    {
        return [
            'vehicle_code'      => strtoupper($this->sanitize($this->input('vehicle_code', ''))),
            'plate_number'      => strtoupper($this->sanitize($this->input('plate_number', ''))),
            'internal_name'     => $this->sanitize($this->input('internal_name', '')) ?: null,
            'type'              => $this->input('type', 'bus'),
            'capacity'          => (int) $this->input('capacity', 40),
            'manufacture_year'  => $this->input('manufacture_year') ?: null,
            'brand'             => $this->sanitize($this->input('brand', '')) ?: null,
            'model'             => $this->sanitize($this->input('model', '')) ?: null,
            'color'             => $this->sanitize($this->input('color', '')) ?: null,
            'assigned_route_id' => (int) $this->input('assigned_route_id', 0) ?: null,
            'driver_name'       => $this->sanitize($this->input('driver_name', '')) ?: null,
            'driver_phone'      => $this->sanitize($this->input('driver_phone', '')) ?: null,
            'current_status'    => $this->input('current_status', 'active'),
            'fuel_type'         => $this->input('fuel_type', 'diesel'),
            'notes'             => $this->sanitize($this->input('notes', '')) ?: null,
        ];
    }
}
