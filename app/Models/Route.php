<?php
namespace App\Models;

use App\Core\Model;

/**
 * نموذج خطوط النقل
 */
class Route extends Model
{
    protected string $table = 'routes';

    /**
     * جلب جميع الخطوط مع الإحصائيات
     */
    public function allWithStats(): array
    {
        return $this->db->fetchAll("
            SELECT r.*,
                   os.name_ar as origin_name,
                   ds.name_ar as destination_name,
                   COUNT(DISTINCT rs.station_id) as stations_count,
                   COUNT(DISTINCT v.id) as vehicles_count,
                   COUNT(DISTINCT sc.id) as schedules_count,
                   ROUND(AVG(f.rating_overall), 1) as avg_rating,
                   COUNT(DISTINCT f.id) as feedback_count
            FROM routes r
            LEFT JOIN stations os ON r.origin_station_id = os.id
            LEFT JOIN stations ds ON r.destination_station_id = ds.id
            LEFT JOIN route_stations rs ON r.id = rs.route_id
            LEFT JOIN vehicles v ON v.assigned_route_id = r.id AND v.current_status = 'active'
            LEFT JOIN schedules sc ON sc.route_id = r.id AND sc.is_active = 1
            LEFT JOIN feedback f ON f.route_id = r.id AND f.status = 'approved'
            GROUP BY r.id
            ORDER BY r.sort_order, r.code
        ");
    }

    /**
     * جلب خط مع تفاصيل كاملة
     */
    public function findWithDetails(int $id): ?array
    {
        $route = $this->db->fetchOne("
            SELECT r.*,
                   os.name_ar as origin_name_ar, os.name_en as origin_name_en,
                   ds.name_ar as dest_name_ar, ds.name_en as dest_name_en,
                   ROUND(AVG(f.rating_overall), 1) as avg_rating,
                   COUNT(DISTINCT f.id) as feedback_count
            FROM routes r
            LEFT JOIN stations os ON r.origin_station_id = os.id
            LEFT JOIN stations ds ON r.destination_station_id = ds.id
            LEFT JOIN feedback f ON f.route_id = r.id AND f.status = 'approved'
            WHERE r.id = :id
            GROUP BY r.id
        ", ['id' => $id]);

        if (!$route) return null;

        // إضافة محطات الخط
        $route['stations'] = $this->getStations($id);

        // إضافة المركبات
        $route['vehicles'] = $this->getVehicles($id);

        // إضافة التنبيهات النشطة
        $route['alerts'] = $this->getAlerts($id);

        // إضافة مسار الخريطة
        $route['path'] = $this->getPath($id);

        return $route;
    }

    /**
     * جلب محطات الخط مرتبة
     */
    public function getStations(int $routeId): array
    {
        return $this->db->fetchAll("
            SELECT s.*, rs.stop_order, rs.distance_from_start_km,
                   rs.avg_travel_time_from_prev, rs.is_major_stop
            FROM stations s
            INNER JOIN route_stations rs ON s.id = rs.station_id
            WHERE rs.route_id = :rid AND s.status = 'active'
            ORDER BY rs.stop_order ASC
        ", ['rid' => $routeId]);
    }

    /**
     * جلب مركبات الخط
     */
    public function getVehicles(int $routeId): array
    {
        return $this->db->fetchAll("
            SELECT * FROM vehicles
            WHERE assigned_route_id = :rid AND current_status != 'out_of_service'
            ORDER BY vehicle_code
        ", ['rid' => $routeId]);
    }

    /**
     * جلب تنبيهات الخط
     */
    public function getAlerts(int $routeId): array
    {
        return $this->db->fetchAll("
            SELECT * FROM service_alerts
            WHERE (route_id = :rid OR route_id IS NULL)
            AND is_active = 1
            AND (ends_at IS NULL OR ends_at > NOW())
            ORDER BY severity DESC, created_at DESC
            LIMIT 5
        ", ['rid' => $routeId]);
    }

    /**
     * جلب مسار الخط الجغرافي
     */
    public function getPath(int $routeId, string $direction = 'outbound'): ?string
    {
        $row = $this->db->fetchOne(
            "SELECT path_json FROM route_paths WHERE route_id = :rid AND direction = :dir",
            ['rid' => $routeId, 'dir' => $direction]
        );
        return $row ? $row['path_json'] : null;
    }

    /**
     * جلب جميع الخطوط للخريطة
     */
    public function forMap(): array
    {
        $routes = $this->db->fetchAll("
            SELECT r.id, r.code, r.name_ar, r.name_en, r.color_hex, r.text_color_hex,
                   r.status, r.type, r.fare, r.frequency_minutes,
                   rp.path_json
            FROM routes r
            LEFT JOIN route_paths rp ON r.id = rp.route_id AND rp.direction = 'outbound'
            WHERE r.status != 'inactive'
            ORDER BY r.sort_order, r.code
        ");

        foreach ($routes as &$route) {
            $route['stations'] = $this->getStations($route['id']);
        }
        return $routes;
    }

    /**
     * البحث في الخطوط
     */
    public function search(array $filters): array
    {
        $sql = "SELECT r.*, os.name_ar as origin_name, ds.name_ar as dest_name
                FROM routes r
                LEFT JOIN stations os ON r.origin_station_id = os.id
                LEFT JOIN stations ds ON r.destination_station_id = ds.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['code'])) {
            $sql .= " AND r.code LIKE :code";
            $params['code'] = '%' . $filters['code'] . '%';
        }

        if (!empty($filters['name'])) {
            $sql .= " AND (r.name_ar LIKE :name OR r.name_en LIKE :name2)";
            $params['name']  = '%' . $filters['name'] . '%';
            $params['name2'] = '%' . $filters['name'] . '%';
        }

        if (!empty($filters['status'])) {
            $sql .= " AND r.status = :status";
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['type'])) {
            $sql .= " AND r.type = :type";
            $params['type'] = $filters['type'];
        }

        if (!empty($filters['station_id'])) {
            $sql .= " AND r.id IN (SELECT route_id FROM route_stations WHERE station_id = :station_id)";
            $params['station_id'] = $filters['station_id'];
        }

        $sql .= " ORDER BY r.sort_order, r.code LIMIT 50";
        return $this->db->fetchAll($sql, $params);
    }

    /**
     * إحصائيات الخط
     */
    public function getStats(int $routeId): array
    {
        $today = date('Y-m-d');
        $weekAgo = date('Y-m-d', strtotime('-7 days'));

        return [
            'today'   => $this->db->fetchOne("SELECT * FROM daily_stats WHERE route_id = :id AND stat_date = :d", ['id' => $routeId, 'd' => $today]),
            'weekly'  => $this->db->fetchAll("SELECT * FROM daily_stats WHERE route_id = :id AND stat_date >= :d ORDER BY stat_date", ['id' => $routeId, 'd' => $weekAgo]),
            'reports' => $this->db->count("SELECT COUNT(*) FROM issue_reports WHERE route_id = :id", ['id' => $routeId]),
            'feedback'=> $this->db->count("SELECT COUNT(*) FROM feedback WHERE route_id = :id AND status = 'approved'", ['id' => $routeId]),
        ];
    }

    /**
     * تحديث حالة الخط
     */
    public function updateStatus(int $id, string $status): bool
    {
        $valid = ['active', 'inactive', 'suspended', 'maintenance'];
        if (!in_array($status, $valid)) return false;
        return $this->update($id, ['status' => $status]) > 0;
    }

    /**
     * جلب الخطوط النشطة
     */
    public function active(): array
    {
        return $this->where('status', 'active', 'sort_order');
    }

    /**
     * إجمالي الخطوط حسب الحالة
     */
    public function countByStatus(): array
    {
        return $this->db->fetchAll("
            SELECT status, COUNT(*) as count
            FROM routes
            GROUP BY status
        ");
    }
}
