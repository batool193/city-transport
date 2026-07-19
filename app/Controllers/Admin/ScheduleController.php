<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Route;
use App\Models\Station;
use App\Models\Vehicle;

class ScheduleController extends Controller
{
    public function index(array $params = []): void
    {
        $routeId   = (int) ($_GET['route_id'] ?? 0);
        $sql       = "SELECT s.*, r.code as route_code, r.name_ar as route_name,
                             v.vehicle_code, dep.name_ar as dep_name, arr.name_ar as arr_name
                      FROM schedules s
                      JOIN routes r ON s.route_id = r.id
                      LEFT JOIN vehicles v ON s.vehicle_id = v.id
                      LEFT JOIN stations dep ON s.departure_station_id = dep.id
                      LEFT JOIN stations arr ON s.arrival_station_id = arr.id";

        $params_q  = [];
        if ($routeId) {
            $sql .= " WHERE s.route_id = :rid";
            $params_q['rid'] = $routeId;
        }
        $sql .= " ORDER BY r.code, s.departure_time";

        $schedules = $this->db->fetchAll($sql, $params_q);
        $routes    = (new Route())->active();

        $this->view('admin.schedules.index', [
            'title'     => 'إدارة الجداول الزمنية',
            'schedules' => $schedules,
            'routes'    => $routes,
            'routeId'   => $routeId,
        ], 'admin');
    }

    public function create(array $params = []): void
    {
        $this->view('admin.schedules.form', [
            'title'    => 'إضافة جدول',
            'schedule' => null,
            'routes'   => (new Route())->active(),
            'stations' => (new Station())->all('name_ar'),
            'vehicles' => (new Vehicle())->all('vehicle_code'),
        ], 'admin');
    }

    public function store(array $params = []): void
    {
        if (!$this->verifyCsrf()) { $this->flash('error', 'CSRF'); $this->redirect('admin/schedules/create'); return; }

        $data = $this->getFormData();

        if (empty($data['departure_time']) || empty($data['arrival_time'])) {
            $this->flash('error', 'أوقات الانطلاق والوصول مطلوبة');
            $this->redirect('admin/schedules/create');
            return;
        }

        $id = $this->db->insert('schedules', $data);
        Auth::logAction('CREATE', 'schedules', Auth::id(), $id);
        $this->flash('success', 'تم إضافة الجدول');
        $this->redirect('admin/schedules');
    }

    public function edit(array $params = []): void
    {
        $id       = (int) ($params['id'] ?? 0);
        $schedule = $this->db->fetchOne("SELECT * FROM schedules WHERE id = :id", ['id' => $id]);
        if (!$schedule) { $this->redirect('admin/schedules'); return; }

        $this->view('admin.schedules.form', [
            'title'    => 'تعديل جدول',
            'schedule' => $schedule,
            'routes'   => (new Route())->active(),
            'stations' => (new Station())->all('name_ar'),
            'vehicles' => (new Vehicle())->all('vehicle_code'),
        ], 'admin');
    }

    public function update(array $params = []): void
    {
        $id   = (int) ($params['id'] ?? 0);
        $data = $this->getFormData();
        $this->db->update('schedules', $data, 'id = :id', ['id' => $id]);
        Auth::logAction('UPDATE', 'schedules', Auth::id(), $id);
        $this->flash('success', 'تم التحديث');
        $this->redirect('admin/schedules');
    }

    public function delete(array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        $this->db->delete('schedules', 'id = :id', ['id' => $id]);
        $this->json(['success' => true]);
    }

    private function getFormData(): array
    {
        $days = array_filter([
            'mon','tue','wed','thu','fri','sat','sun'
        ], fn($d) => $this->input("day_{$d}", 0));

        return [
            'route_id'              => (int) $this->input('route_id', 0),
            'vehicle_id'            => (int) $this->input('vehicle_id', 0) ?: null,
            'departure_station_id'  => (int) $this->input('departure_station_id', 0),
            'arrival_station_id'    => (int) $this->input('arrival_station_id', 0),
            'departure_time'        => $this->input('departure_time', ''),
            'arrival_time'          => $this->input('arrival_time', ''),
            'days_of_week'          => implode(',', $days ?: ['mon','tue','wed','thu','fri','sat','sun']),
            'is_active'             => (int) $this->input('is_active', 1),
            'trip_duration_minutes' => (int) $this->input('trip_duration_minutes', 0) ?: null,
            'notes'                 => $this->sanitize($this->input('notes', '')) ?: null,
        ];
    }
}
