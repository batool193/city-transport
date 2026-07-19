<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Route;
use App\Models\Station;

class RouteController extends Controller
{
    private Route $routeModel;

    public function __construct()
    {
        parent::__construct();
        $this->routeModel = new Route();
    }

    public function index(array $params = []): void
    {
        $routes = $this->routeModel->allWithStats();
        $this->view('admin.routes.index', [
            'title'  => 'إدارة الخطوط',
            'routes' => $routes,
        ], 'admin');
    }

    public function create(array $params = []): void
    {
        $stationModel = new Station();
        $this->view('admin.routes.form', [
            'title'    => 'إضافة خط جديد',
            'route'    => null,
            'stations' => $stationModel->all('name_ar'),
        ], 'admin');
    }

    public function store(array $params = []): void
    {
        if (!$this->verifyCsrf()) {
            $this->flash('error', 'خطأ في الحماية');
            $this->redirect('admin/routes/create');
            return;
        }

        $data = $this->getFormData();
        $errors = $this->validate($data);

        if ($errors) {
            foreach ($errors as $e) $this->flash('error', $e);
            $this->redirect('admin/routes/create');
            return;
        }

        $data['created_by'] = Auth::id();
        $id = $this->routeModel->create($data);

        // حفظ المسار الجغرافي
        $pathJson = $this->input('path_json', '');
        if ($pathJson) {
            $this->db->insert('route_paths', [
                'route_id'  => $id,
                'path_json' => $pathJson,
                'direction' => 'outbound',
            ]);
        }

        Auth::logAction('CREATE', 'routes', Auth::id(), $id, null, $data);
        $this->flash('success', 'تم إضافة الخط بنجاح');
        $this->redirect('admin/routes');
    }

    public function edit(array $params = []): void
    {
        $id    = (int) ($params['id'] ?? 0);
        $route = $this->routeModel->findWithDetails($id);

        if (!$route) {
            $this->flash('error', 'الخط غير موجود');
            $this->redirect('admin/routes');
            return;
        }

        $stationModel = new Station();
        $this->view('admin.routes.form', [
            'title'    => 'تعديل الخط: ' . $route['code'],
            'route'    => $route,
            'stations' => $stationModel->all('name_ar'),
        ], 'admin');
    }

    public function update(array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        if (!$this->verifyCsrf()) {
            $this->flash('error', 'خطأ في الحماية');
            $this->redirect("admin/routes/{$id}/edit");
            return;
        }

        $data   = $this->getFormData();
        $old    = $this->routeModel->find($id);
        $errors = $this->validate($data, $id);

        if ($errors) {
            foreach ($errors as $e) $this->flash('error', $e);
            $this->redirect("admin/routes/{$id}/edit");
            return;
        }

        $this->routeModel->update($id, $data);

        // تحديث المسار الجغرافي
        $pathJson = $this->input('path_json', '');
        if ($pathJson) {
            $existing = $this->db->fetchOne("SELECT id FROM route_paths WHERE route_id = :rid AND direction = 'outbound'", ['rid' => $id]);
            if ($existing) {
                $this->db->update('route_paths', ['path_json' => $pathJson], 'id = :id', ['id' => $existing['id']]);
            } else {
                $this->db->insert('route_paths', ['route_id' => $id, 'path_json' => $pathJson, 'direction' => 'outbound']);
            }
        }

        Auth::logAction('UPDATE', 'routes', Auth::id(), $id, $old, $data);
        $this->flash('success', 'تم تحديث الخط بنجاح');
        $this->redirect('admin/routes');
    }

    public function delete(array $params = []): void
    {
        $id  = (int) ($params['id'] ?? 0);
        $old = $this->routeModel->find($id);
        $this->routeModel->delete($id);

        Auth::logAction('DELETE', 'routes', Auth::id(), $id, $old, null);
        $this->json(['success' => true]);
    }

    public function updateStatus(array $params = []): void
    {
        $id     = (int) ($params['id'] ?? 0);
        $status = $this->input('status', 'active');
        $this->routeModel->updateStatus($id, $status);

        Auth::logAction('UPDATE_STATUS', 'routes', Auth::id(), $id);
        $this->json(['success' => true]);
    }

    private function getFormData(): array
    {
        return [
            'code'                    => strtoupper($this->sanitize($this->input('code', ''))),
            'name_ar'                 => $this->sanitize($this->input('name_ar', '')),
            'name_en'                 => $this->sanitize($this->input('name_en', '')),
            'description_ar'          => $this->sanitize($this->input('description_ar', '')) ?: null,
            'description_en'          => $this->sanitize($this->input('description_en', '')) ?: null,
            'type'                    => $this->input('type', 'bus'),
            'color_hex'               => $this->input('color_hex', '#1565C0'),
            'text_color_hex'          => $this->input('text_color_hex', '#FFFFFF'),
            'origin_station_id'       => (int) $this->input('origin_station_id', 0) ?: null,
            'destination_station_id'  => (int) $this->input('destination_station_id', 0) ?: null,
            'avg_duration_minutes'    => (int) $this->input('avg_duration_minutes', 0) ?: null,
            'frequency_minutes'       => (int) $this->input('frequency_minutes', 0) ?: null,
            'status'                  => $this->input('status', 'active'),
            'is_night_service'        => (int) $this->input('is_night_service', 0),
            'fare'                    => (float) $this->input('fare', 0),
            'sort_order'              => (int) $this->input('sort_order', 0),
        ];
    }

    private function validate(array $data, ?int $excludeId = null): array
    {
        $errors = [];
        if (empty($data['code']))    $errors[] = 'رمز الخط مطلوب';
        if (empty($data['name_ar'])) $errors[] = 'اسم الخط بالعربية مطلوب';
        if (empty($data['name_en'])) $errors[] = 'اسم الخط بالإنجليزية مطلوب';

        // التحقق من تفرد الكود
        $existing = $this->routeModel->findBy('code', $data['code']);
        if ($existing && $existing['id'] != $excludeId) {
            $errors[] = 'رمز الخط مستخدم مسبقاً';
        }

        return $errors;
    }
}
