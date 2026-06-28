<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Route;
use App\Models\Feedback;

class RouteController extends Controller
{
    public function index(array $params = []): void
    {
        $routeModel = new Route();
        $routes     = $routeModel->allWithStats();

        $this->view('pages.routes', [
            'title'  => $this->t('routes.title'),
            'routes' => $routes,
        ]);
    }

    public function show(array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        $routeModel = new Route();
        $route = $routeModel->findWithDetails($id);

        if (!$route) {
            $this->redirect('routes');
            return;
        }

        $stats    = $routeModel->getStats($id);
        $feedback = (new Feedback())->forRoute($id);

        // استخراج البيانات المضمّنة في $route
        $stations      = $route['stations']      ?? [];
        $routeAlerts   = $route['alerts']        ?? [];
        $activeVehicles = array_filter(
            $route['vehicles'] ?? [],
            fn($v) => $v['current_status'] === 'active'
        );

        // جلب الجدول الزمني من جدول schedules
        $schedule = $this->db->fetchAll(
            "SELECT * FROM schedules
             WHERE route_id = :id AND is_active = 1
             ORDER BY departure_time ASC",
            ['id' => $id]
        );

        $this->view('pages.route_detail', [
            'title'         => $route['code'] . ' - ' . $route['name_ar'],
            'route'         => $route,
            'stations'      => $stations,
            'schedule'      => $schedule,
            'routeAlerts'   => $routeAlerts,
            'activeVehicles'=> array_values($activeVehicles),
            'stats'         => $stats,
            'feedback'      => $feedback,
        ]);
    }

    public function map(array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        $routeModel = new Route();
        $route = $routeModel->findWithDetails($id);

        if (!$route) {
            $this->redirect('routes');
            return;
        }

        $this->view('pages.route_map', [
            'title' => $this->t('map.title') . ' - ' . $route['code'],
            'route' => $route,
        ]);
    }
}
