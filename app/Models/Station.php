<?php
namespace App\Models;

use App\Core\Model;

/**
 * نموذج المحطات
 */
class Station extends Model
{
    protected string $table = 'stations';

    /**
     * جلب المحطات مع مرافقها
     */
    public function allWithFacilities(): array
    {
        return $this->db->fetchAll("
            SELECT s.*, sf.has_seats, sf.has_shelter, sf.has_lighting,
                   sf.has_accessibility, sf.has_display_board,
                   GROUP_CONCAT(DISTINCT r.code ORDER BY r.code SEPARATOR ', ') as routes_codes,
                   COUNT(DISTINCT rs.route_id) as routes_count
            FROM stations s
            LEFT JOIN station_facilities sf ON s.id = sf.station_id
            LEFT JOIN route_stations rs ON s.id = rs.station_id
            LEFT JOIN routes r ON rs.route_id = r.id AND r.status = 'active'
            WHERE s.status = 'active'
            GROUP BY s.id
            ORDER BY s.name_ar
        ");
    }

    /**
     * جلب محطة بالرمز
     */
    public function findByCode(string $code): ?array
    {
        return $this->db->fetchOne("SELECT * FROM stations WHERE code = :code", ['code' => $code]);
    }

    /**
     * جلب محطة بـ QR Token
     */
    public function findByQrToken(string $token): ?array
    {
        return $this->db->fetchOne("SELECT * FROM stations WHERE qr_token = :token", ['token' => $token]);
    }

    /**
     * جلب الخطوط التي تمر بالمحطة
     */
    public function getRoutes(int $stationId): array
    {
        return $this->db->fetchAll("
            SELECT r.*, MIN(rs.stop_order) as stop_order,
                   ROUND(AVG(f.rating_overall), 1) as avg_rating
            FROM routes r
            INNER JOIN route_stations rs ON r.id = rs.route_id
            LEFT JOIN feedback f ON f.route_id = r.id AND f.status = 'approved'
            WHERE rs.station_id = :sid AND r.status = 'active'
            GROUP BY r.id
            ORDER BY r.code
        ", ['sid' => $stationId]);
    }

    /**
     * حساب أوقات الوصول المتوقعة للمحطة
     * يحسب ETA بناءً على الجداول الزمنية + التأخير
     */
    public function getArrivals(int $stationId, int $limit = 10): array
    {
        $now = date('H:i:s');
        $today = date('N'); // 1=Monday, 7=Sunday
        $dayMap = [1=>'mon',2=>'tue',3=>'wed',4=>'thu',5=>'fri',6=>'sat',7=>'sun'];
        $todayName = $dayMap[$today];

        // جلب الرحلات القادمة بناءً على الجداول
        $schedules = $this->db->fetchAll("
            SELECT
                r.id as route_id,
                r.code as route_code,
                r.color_hex,
                r.text_color_hex,
                r.name_ar as route_name_ar,
                r.name_en as route_name_en,
                r.type as route_type,
                r.status as route_status,
                s.departure_time,
                s.vehicle_id,
                s.id as schedule_id,
                rs.stop_order,
                rs.avg_travel_time_from_prev,
                dep_sta.name_ar as departure_name_ar,
                arr_sta.name_ar as destination_name_ar,
                v.current_status as vehicle_status,
                v.congestion_level,
                v.vehicle_code,
                v.plate_number,
                -- حساب وقت الوصول المتوقع للمحطة
                SEC_TO_TIME(
                    TIME_TO_SEC(s.departure_time) +
                    (
                        SELECT SUM(rs2.avg_travel_time_from_prev) * 60
                        FROM route_stations rs2
                        WHERE rs2.route_id = r.id
                        AND rs2.stop_order <= rs.stop_order
                    )
                ) as eta_time
            FROM schedules s
            INNER JOIN routes r ON s.route_id = r.id
            INNER JOIN route_stations rs ON r.id = rs.route_id AND rs.station_id = :sid
            LEFT JOIN stations dep_sta ON s.departure_station_id = dep_sta.id
            LEFT JOIN stations arr_sta ON s.arrival_station_id = arr_sta.id
            LEFT JOIN vehicles v ON s.vehicle_id = v.id
            WHERE
                s.is_active = 1
                AND r.status IN ('active', 'delayed')
                AND FIND_IN_SET(:day, s.days_of_week)
                AND (
                    SEC_TO_TIME(
                        TIME_TO_SEC(s.departure_time) +
                        (
                            SELECT SUM(rs3.avg_travel_time_from_prev) * 60
                            FROM route_stations rs3
                            WHERE rs3.route_id = r.id
                            AND rs3.stop_order <= rs.stop_order
                        )
                    ) >= :now
                    OR TIME_TO_SEC(:now2) < 7200  -- أول ساعتين بعد منتصف الليل
                )
            GROUP BY s.id, rs.stop_order
            ORDER BY eta_time ASC
            LIMIT :lim
        ", [
            'sid'  => $stationId,
            'day'  => $todayName,
            'now'  => $now,
            'now2' => $now,
            'lim'  => $limit,
        ]);

        // حساب الدقائق المتبقية لكل رحلة
        $now_ts = strtotime($now);
        foreach ($schedules as &$sc) {
            $eta_ts = strtotime($sc['eta_time']);
            $diff_min = (int) round(($eta_ts - $now_ts) / 60);

            if ($diff_min < 0) $diff_min += 1440; // اليوم التالي

            $sc['eta_minutes'] = $diff_min;
            $sc['eta_label']   = $this->getEtaLabel($diff_min, $sc['vehicle_status'] ?? 'active', $sc['route_status']);
        }
        unset($sc);

        // ترتيب بالوقت المتبقي
        usort($schedules, fn($a, $b) => $a['eta_minutes'] - $b['eta_minutes']);

        return $schedules;
    }

    /**
     * الحصول على تسمية ETA
     */
    private function getEtaLabel(int $minutes, string $vehicleStatus, string $routeStatus): string
    {
        if ($routeStatus === 'suspended') return 'ملغى';
        if ($vehicleStatus === 'maintenance') return 'في الصيانة';
        if ($minutes <= 1) return 'قادم الآن';
        if ($minutes <= 60) return "بعد {$minutes} دقيقة";
        return 'لاحقاً';
    }

    /**
     * جلب مرافق المحطة
     */
    public function getFacilities(int $stationId): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM station_facilities WHERE station_id = :id",
            ['id' => $stationId]
        );
    }

    /**
     * جلب المحطات القريبة (في نطاق km)
     */
    public function getNearby(float $lat, float $lng, float $radius = 0.5): array
    {
        return $this->db->fetchAll("
            SELECT *,
                (6371 * ACOS(
                    COS(RADIANS(:lat)) * COS(RADIANS(latitude)) *
                    COS(RADIANS(longitude) - RADIANS(:lng)) +
                    SIN(RADIANS(:lat2)) * SIN(RADIANS(latitude))
                )) AS distance_km
            FROM stations
            WHERE status = 'active'
            HAVING distance_km < :radius
            ORDER BY distance_km ASC
            LIMIT 10
        ", ['lat' => $lat, 'lng' => $lng, 'lat2' => $lat, 'radius' => $radius]);
    }

    /**
     * جلب كل المحطات للخريطة
     */
    public function forMap(): array
    {
        return $this->db->fetchAll("
            SELECT s.id, s.code, s.name_ar, s.name_en, s.latitude, s.longitude,
                   s.status, s.is_terminal, s.is_transfer_hub, s.zone, s.qr_token,
                   sf.has_seats, sf.has_shelter, sf.has_accessibility,
                   GROUP_CONCAT(DISTINCT r.code ORDER BY r.code SEPARATOR ',') as routes,
                   COUNT(DISTINCT rs.route_id) as routes_count
            FROM stations s
            LEFT JOIN station_facilities sf ON s.id = sf.station_id
            LEFT JOIN route_stations rs ON s.id = rs.station_id
            LEFT JOIN routes r ON rs.route_id = r.id AND r.status = 'active'
            WHERE s.status = 'active'
            GROUP BY s.id
        ");
    }

    /**
     * توليد QR Token فريد
     */
    public function generateQrToken(): string
    {
        do {
            $token = 'qr_' . bin2hex(random_bytes(16));
        } while ($this->findByQrToken($token));
        return $token;
    }

    /**
     * إحصائيات المحطة
     */
    public function getStats(int $stationId): array
    {
        $reports  = $this->db->count("SELECT COUNT(*) FROM issue_reports WHERE station_id = :id", ['id' => $stationId]);
        $feedback = $this->db->count("SELECT COUNT(*) FROM feedback WHERE station_id = :id AND status = 'approved'", ['id' => $stationId]);
        $avgRating= $this->db->fetchOne("SELECT ROUND(AVG(rating_overall), 1) as avg FROM feedback WHERE station_id = :id AND status='approved'", ['id' => $stationId]);
        $routes   = $this->db->count("SELECT COUNT(*) FROM route_stations WHERE station_id = :id", ['id' => $stationId]);

        return [
            'reports_count'  => $reports,
            'feedback_count' => $feedback,
            'avg_rating'     => $avgRating['avg'] ?? null,
            'routes_count'   => $routes,
        ];
    }

    /**
     * البحث في المحطات
     */
    public function search(string $query, string $lang = 'ar'): array
    {
        $field = $lang === 'ar' ? 'name_ar' : 'name_en';
        return $this->db->fetchAll("
            SELECT s.*, COUNT(DISTINCT rs.route_id) as routes_count
            FROM stations s
            LEFT JOIN route_stations rs ON s.id = rs.station_id
            WHERE s.{$field} LIKE :q OR s.code LIKE :q2 OR s.district LIKE :q3
            GROUP BY s.id
            ORDER BY s.{$field}
            LIMIT 20
        ", ['q' => "%{$query}%", 'q2' => "%{$query}%", 'q3' => "%{$query}%"]);
    }
}
