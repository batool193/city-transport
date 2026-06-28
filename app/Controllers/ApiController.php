<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Route;
use App\Models\Station;
use App\Models\Vehicle;
use App\Models\ServiceAlert;
use App\Models\IssueReport;
use App\Models\Feedback;

/**
 * واجهة برمجية (REST API)
 * City Transport Routes API
 */
class ApiController extends Controller
{
    /**
     * GET /api/routes
     */
    public function routes(array $params = []): void
    {
        $routeModel = new Route();
        $status     = $_GET['status'] ?? null;

        if ($status) {
            $routes = $routeModel->where('status', $status, 'sort_order');
        } else {
            $routes = $routeModel->allWithStats();
        }

        $this->json([
            'success' => true,
            'count'   => count($routes),
            'data'    => $routes,
        ]);
    }

    /**
     * GET /api/routes/{id}
     */
    public function route(array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        $route = (new Route())->findWithDetails($id);

        if (!$route) {
            $this->json(['success' => false, 'error' => 'الخط غير موجود'], 404);
        }

        $this->json(['success' => true, 'data' => $route]);
    }

    /**
     * GET /api/routes/{id}/path
     */
    public function routePath(array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        $dir = $_GET['direction'] ?? 'outbound';
        $path = (new Route())->getPath($id, $dir);

        $this->json([
            'success' => true,
            'data'    => $path ? json_decode($path) : [],
        ]);
    }

    /**
     * GET /api/stations
     */
    public function stations(array $params = []): void
    {
        $stationModel = new Station();
        $zone         = $_GET['zone'] ?? null;

        if ($zone) {
            $stations = $stationModel->where('zone', $zone, 'name_ar');
        } else {
            $stations = $stationModel->forMap();
        }

        $this->json([
            'success' => true,
            'count'   => count($stations),
            'data'    => $stations,
        ]);
    }

    /**
     * GET /api/stations/{id}
     */
    public function station(array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        $stationModel = new Station();
        $station = $stationModel->find($id);

        if (!$station) {
            $this->json(['success' => false, 'error' => 'المحطة غير موجودة'], 404);
        }

        $station['routes']     = $stationModel->getRoutes($id);
        $station['facilities'] = $stationModel->getFacilities($id);

        $this->json(['success' => true, 'data' => $station]);
    }

    /**
     * GET /api/stations/{id}/arrivals
     * الأوقات المتوقعة للباصات القادمة
     */
    public function arrivals(array $params = []): void
    {
        $id    = (int) ($params['id'] ?? 0);
        $limit = min((int) ($_GET['limit'] ?? 10), 20);

        $stationModel = new Station();
        $station      = $stationModel->find($id);

        if (!$station) {
            $this->json(['success' => false, 'error' => 'المحطة غير موجودة'], 404);
        }

        $arrivals = $stationModel->getArrivals($id, $limit);
        $alerts   = (new ServiceAlert())->active();

        $this->json([
            'success'     => true,
            'station'     => [
                'id'      => $station['id'],
                'code'    => $station['code'],
                'name_ar' => $station['name_ar'],
                'name_en' => $station['name_en'],
            ],
            'current_time'=> date('Y-m-d H:i:s'),
            'arrivals'    => $arrivals,
            'alerts'      => $alerts,
            'next_update' => REFRESH_INTERVAL,
        ]);
    }

    /**
     * GET /api/search
     */
    public function search(array $params = []): void
    {
        $q       = trim($_GET['q'] ?? '');
        $type    = $_GET['type'] ?? 'all';
        $lang    = $_GET['lang'] ?? 'ar';

        $results = [
            'routes'   => [],
            'stations' => [],
        ];

        if (strlen($q) >= 2) {
            if ($type === 'all' || $type === 'routes') {
                $results['routes'] = (new Route())->search(['code' => $q, 'name' => $q]);
            }
            if ($type === 'all' || $type === 'stations') {
                $results['stations'] = (new Station())->search($q, $lang);
            }
        }

        $this->json([
            'success' => true,
            'query'   => $q,
            'data'    => $results,
        ]);
    }

    /**
     * GET /api/vehicles
     */
    public function vehicles(array $params = []): void
    {
        $vehicleModel = new Vehicle();
        $vehicles     = $vehicleModel->forMap();

        $this->json([
            'success' => true,
            'count'   => count($vehicles),
            'data'    => $vehicles,
        ]);
    }

    /**
     * GET /api/alerts
     */
    public function alerts(array $params = []): void
    {
        $alertModel = new ServiceAlert();
        $routeId    = (int) ($_GET['route_id'] ?? 0);

        if ($routeId) {
            $alerts = $alertModel->activeForRoute($routeId);
        } else {
            $alerts = $alertModel->active();
        }

        $this->json([
            'success' => true,
            'count'   => count($alerts),
            'data'    => $alerts,
        ]);
    }

    /**
     * POST /api/reports
     */
    public function submitReport(array $params = []): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

        $description = trim($input['description'] ?? '');
        $type        = $input['type'] ?? 'other';

        if (strlen($description) < 10) {
            $this->json(['success' => false, 'error' => 'الوصف قصير جداً'], 400);
        }

        $reportModel = new IssueReport();
        $id = $reportModel->create([
            'user_id'     => Auth::id(),
            'route_id'    => $input['route_id'] ?? null,
            'station_id'  => $input['station_id'] ?? null,
            'vehicle_id'  => $input['vehicle_id'] ?? null,
            'type'        => $type,
            'description' => $description,
            'ip_address'  => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);

        $this->json(['success' => true, 'id' => $id, 'message' => 'تم إرسال البلاغ بنجاح']);
    }

    /**
     * POST /api/feedback
     */
    public function submitFeedback(array $params = []): void
    {
        if (!Auth::check()) {
            $this->json(['success' => false, 'error' => 'يجب تسجيل الدخول'], 401);
        }

        $input  = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $rating = (int) ($input['rating_overall'] ?? 0);

        if ($rating < 1 || $rating > 5) {
            $this->json(['success' => false, 'error' => 'التقييم يجب أن يكون من 1 إلى 5'], 400);
        }

        $feedbackModel = new Feedback();
        $id = $feedbackModel->create([
            'user_id'        => Auth::id(),
            'route_id'       => $input['route_id'] ?? null,
            'station_id'     => $input['station_id'] ?? null,
            'rating_overall' => $rating,
            'comment'        => $input['comment'] ?? null,
            'status'         => 'pending',
            'ip_address'     => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);

        $this->json(['success' => true, 'id' => $id, 'message' => 'شكراً للتقييم']);
    }

    /**
     * GET /api/stats
     */
    public function stats(array $params = []): void
    {
        $stats = $this->db->fetchOne("
            SELECT
                (SELECT COUNT(*) FROM routes WHERE status = 'active') as active_routes,
                (SELECT COUNT(*) FROM routes) as total_routes,
                (SELECT COUNT(*) FROM stations WHERE status = 'active') as active_stations,
                (SELECT COUNT(*) FROM vehicles WHERE current_status = 'active') as active_vehicles,
                (SELECT COUNT(*) FROM trips WHERE trip_date = CURDATE()) as today_trips,
                (SELECT COUNT(*) FROM issue_reports WHERE status = 'new') as new_reports,
                (SELECT COUNT(*) FROM service_alerts WHERE is_active = 1) as active_alerts,
                (SELECT ROUND(AVG(rating_overall),2) FROM feedback WHERE status = 'approved') as avg_rating
        ");

        $this->json(['success' => true, 'data' => $stats]);
    }

    /**
     * GET /api/transfers/{stationId}
     */
    public function transfers(array $params = []): void
    {
        $stationId = (int) ($params['stationId'] ?? 0);

        $transfers = $this->db->fetchAll("
            SELECT t.*,
                   fs.name_ar as from_station_name, fs.code as from_station_code,
                   ts.name_ar as to_station_name,   ts.code as to_station_code,
                   fr.code as from_route_code, tr.code as to_route_code
            FROM transfers t
            JOIN stations fs ON t.from_station_id = fs.id
            JOIN stations ts ON t.to_station_id = ts.id
            LEFT JOIN routes fr ON t.from_route_id = fr.id
            LEFT JOIN routes tr ON t.to_route_id = tr.id
            WHERE (t.from_station_id = :sid OR t.to_station_id = :sid2)
            AND t.is_active = 1
        ", ['sid' => $stationId, 'sid2' => $stationId]);

        $this->json([
            'success'   => true,
            'station_id'=> $stationId,
            'data'      => $transfers,
        ]);
    }

    /**
     * GET /api/qr/{token}
     * بيانات المحطة لعرض QR
     */
    public function qrStation(array $params = []): void
    {
        $token = $params['token'] ?? '';
        $stationModel = new Station();
        $station = $stationModel->findByQrToken($token);

        if (!$station) {
            $this->json(['success' => false, 'error' => 'QR غير صالح'], 404);
        }

        $arrivals = $stationModel->getArrivals($station['id'], 10);
        $alerts   = (new ServiceAlert())->active();

        $this->json([
            'success'      => true,
            'station'      => $station,
            'arrivals'     => $arrivals,
            'alerts'       => $alerts,
            'current_time' => date('Y-m-d H:i:s'),
            'next_update'  => REFRESH_INTERVAL,
        ]);
    }

    /**
     * GET /api/heatmap
     */
    public function heatmap(array $params = []): void
    {
        $data = $this->db->fetchAll("
            SELECT s.latitude, s.longitude,
                   COUNT(cs.id) as intensity,
                   ROUND(AVG(CASE cs.congestion_level
                       WHEN 'empty' THEN 1
                       WHEN 'normal' THEN 2
                       WHEN 'crowded' THEN 3
                       WHEN 'very_crowded' THEN 4
                   END), 1) as avg_congestion
            FROM stations s
            LEFT JOIN congestion_stats cs ON cs.station_id = s.id
            AND cs.recorded_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
            GROUP BY s.id
        ");

        $this->json(['success' => true, 'data' => $data]);
    }

    /**
     * POST /api/admin/import (للمسؤولين)
     */
    public function adminImport(array $params = []): void
    {
        if (!Auth::isAdmin()) {
            $this->json(['success' => false, 'error' => 'غير مصرح'], 403);
        }

        $this->json([
            'success' => true,
            'message' => 'استخدم صفحة /admin/data للاستيراد',
        ]);
    }

    /**
     * POST /api/admin/notifications (للمسؤولين)
     */
    public function adminNotify(array $params = []): void
    {
        if (!Auth::isAdmin()) {
            $this->json(['success' => false, 'error' => 'غير مصرح'], 403);
        }

        $input    = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $titleAr  = $input['title_ar'] ?? '';
        $messageAr= $input['message_ar'] ?? '';

        if (empty($titleAr) || empty($messageAr)) {
            $this->json(['success' => false, 'error' => 'العنوان والرسالة مطلوبان'], 400);
        }

        $id = $this->db->insert('notifications', [
            'type'       => $input['type'] ?? 'info',
            'title_ar'   => $titleAr,
            'title_en'   => $input['title_en'] ?? $titleAr,
            'message_ar' => $messageAr,
            'message_en' => $input['message_en'] ?? $messageAr,
            'target'     => $input['target'] ?? 'all',
            'route_id'   => $input['route_id'] ?? null,
            'created_by' => Auth::id(),
        ]);

        $this->json(['success' => true, 'id' => $id, 'message' => 'تم إرسال الإشعار']);
    }

    /**
     * GET /api/admin/stats
     */
    public function adminStats(array $params = []): void
    {
        if (!Auth::isAdmin()) {
            $this->json(['success' => false, 'error' => 'غير مصرح'], 403);
        }

        $period = $_GET['period'] ?? 'week';
        $days   = match($period) { 'month' => 30, 'year' => 365, default => 7 };

        $dailyStats = $this->db->fetchAll("
            SELECT stat_date, SUM(total_trips) as trips,
                   SUM(total_passengers) as passengers,
                   ROUND(AVG(punctuality_rate), 1) as punctuality,
                   SUM(reports_count) as reports
            FROM daily_stats
            WHERE stat_date >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
            GROUP BY stat_date
            ORDER BY stat_date
        ", ['days' => $days]);

        $this->json([
            'success' => true,
            'period'  => $period,
            'data'    => $dailyStats,
        ]);
    }
}
