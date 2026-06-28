<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Route;
use App\Models\Station;
use App\Models\Vehicle;
use App\Models\IssueReport;
use App\Models\Feedback;
use App\Models\ServiceAlert;

class DashboardController extends Controller
{
    public function index(array $params = []): void
    {
        // إحصائيات رئيسية
        $stats = $this->db->fetchOne("
            SELECT
                (SELECT COUNT(*) FROM routes) as total_routes,
                (SELECT COUNT(*) FROM routes WHERE status = 'active') as active_routes,
                (SELECT COUNT(*) FROM stations) as total_stations,
                (SELECT COUNT(*) FROM stations WHERE qr_token IS NOT NULL) as stations_with_qr,
                (SELECT COUNT(*) FROM vehicles) as total_vehicles,
                (SELECT COUNT(*) FROM vehicles WHERE current_status = 'active') as active_vehicles,
                (SELECT COUNT(*) FROM users WHERE role_id = 3) as total_users,
                (SELECT COUNT(*) FROM issue_reports WHERE status IN ('new','under_review')) as open_reports,
                (SELECT COUNT(*) FROM feedback) as total_feedback,
                (SELECT ROUND(AVG(rating_overall),1) FROM feedback WHERE status = 'approved') as avg_rating
        ");

        // آخر الأحداث من سجل التدقيق
        $recentActivity = $this->db->fetchAll("
            SELECT al.*, u.full_name as user_name
            FROM audit_logs al
            LEFT JOIN users u ON al.user_id = u.id
            ORDER BY al.created_at DESC
            LIMIT 8
        ");

        // البلاغات المفتوحة
        $openReports = $this->db->fetchAll("
            SELECT ir.*, r.code as route_code
            FROM issue_reports ir
            LEFT JOIN routes r ON ir.route_id = r.id
            WHERE ir.status IN ('new', 'under_review')
            ORDER BY ir.created_at DESC
            LIMIT 6
        ");

        // ملخص الخطوط
        $routesSummary = $this->db->fetchAll("
            SELECT r.*,
                (SELECT COUNT(*) FROM route_stations rs WHERE rs.route_id = r.id) as stations_count
            FROM routes r
            ORDER BY r.sort_order, r.id
            LIMIT 8
        ");

        // التنبيهات النشطة
        $activeAlerts = $this->db->fetchAll("
            SELECT sa.*, r.code as route_code
            FROM service_alerts sa
            LEFT JOIN routes r ON sa.route_id = r.id
            WHERE sa.is_active = 1
            ORDER BY sa.severity DESC
            LIMIT 6
        ");

        // بيانات الرسم البياني — مسح QR آخر 14 يوم
        $dailyScanData = $this->db->fetchAll("
            SELECT DATE(last_scanned) as scan_date, COUNT(*) as cnt
            FROM qr_codes
            WHERE last_scanned >= DATE_SUB(CURDATE(), INTERVAL 14 DAY)
            GROUP BY DATE(last_scanned)
            ORDER BY scan_date
        ");

        $labels = [];
        $dailyScans = [];
        for ($i = 13; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $labels[] = date('d/m', strtotime($date));
            $found = array_filter($dailyScanData, fn($r) => $r['scan_date'] === $date);
            $dailyScans[] = $found ? array_values($found)[0]['cnt'] : 0;
        }

        // توزيع أنواع الخطوط
        $routeTypeData = $this->db->fetchAll("
            SELECT type, COUNT(*) as cnt FROM routes GROUP BY type ORDER BY cnt DESC
        ");

        $typeLabels = ['bus' => 'باص', 'minibus' => 'ميني باص', 'metro' => 'مترو', 'tram' => 'ترام', 'shared_taxi' => 'تاكسي مشترك'];
        $routeTypeNames = array_map(fn($t) => $typeLabels[$t] ?? $t, array_column($routeTypeData, 'type'));

        $chartData = [
            'labels'            => $labels,
            'daily_scans'       => $dailyScans,
            'route_types'       => $routeTypeNames,
            'route_type_counts' => array_map('intval', array_column($routeTypeData, 'cnt')),
        ];

        $this->view('admin.dashboard', [
            'title'          => 'لوحة التحكم',
            'stats'          => $stats,
            'recentActivity' => $recentActivity,
            'openReports'    => $openReports,
            'routesSummary'  => $routesSummary,
            'activeAlerts'   => $activeAlerts,
            'chartData'      => $chartData,
        ], 'admin');
    }

    public function stats(array $params = []): void
    {
        $period = $_GET['period'] ?? 'week';
        $days   = match($period) { 'month' => 30, 'year' => 365, default => 7 };

        // KPIs للفترة المحددة (PDO لا يدعم تكرار نفس الـ placeholder، نستخدم أسماء مختلفة)
        $kpi = $this->db->fetchOne("
            SELECT
                (SELECT COUNT(*) FROM qr_codes
                 WHERE last_scanned >= DATE_SUB(NOW(), INTERVAL :d1 DAY)) as total_scans,
                (SELECT COUNT(*) FROM feedback
                 WHERE created_at >= DATE_SUB(NOW(), INTERVAL :d2 DAY)) as total_feedback,
                (SELECT COUNT(*) FROM issue_reports
                 WHERE created_at >= DATE_SUB(NOW(), INTERVAL :d3 DAY)) as total_reports,
                (SELECT COUNT(*) FROM users
                 WHERE created_at >= DATE_SUB(NOW(), INTERVAL :d4 DAY) AND role_id = 3) as new_users
        ", ['d1' => $days, 'd2' => $days, 'd3' => $days, 'd4' => $days]);

        $stats = [
            'total_scans'    => (int)($kpi['total_scans']    ?? 0),
            'total_feedback' => (int)($kpi['total_feedback'] ?? 0),
            'total_reports'  => (int)($kpi['total_reports']  ?? 0),
            'new_users'      => (int)($kpi['new_users']      ?? 0),
        ];

        // أفضل الخطوط تقييماً (كل الوقت — التقييمات المعتمدة فقط)
        $topRoutes = $this->db->fetchAll("
            SELECT r.code, r.name_ar, r.color_hex,
                   ROUND(AVG(f.rating_overall), 1) as avg_rating
            FROM routes r
            INNER JOIN feedback f ON f.route_id = r.id AND f.status = 'approved'
            GROUP BY r.id, r.code, r.name_ar, r.color_hex
            ORDER BY avg_rating DESC
            LIMIT 5
        ");

        // أكثر المحطات مسحاً QR (كل الوقت)
        $topStations = $this->db->fetchAll("
            SELECT s.name_ar, COALESCE(SUM(q.scan_count), 0) as scan_count
            FROM stations s
            INNER JOIN qr_codes q ON q.station_id = s.id AND q.is_active = 1
            GROUP BY s.id, s.name_ar
            ORDER BY scan_count DESC
            LIMIT 5
        ");

        // أكثر المحطات ازدحاماً (من المركبات النشطة)
        $congestionStats = $this->db->fetchAll("
            SELECT s.name_ar, v.congestion_level as avg_congestion_label
            FROM vehicles v
            INNER JOIN route_stations rs ON rs.route_id = v.assigned_route_id AND rs.is_major_stop = 1
            INNER JOIN stations s ON s.id = rs.station_id
            WHERE v.current_status = 'active'
            GROUP BY s.id, s.name_ar, v.congestion_level
            ORDER BY FIELD(v.congestion_level, 'very_crowded', 'crowded', 'normal', 'empty')
            LIMIT 6
        ");

        // رسم QR يومياً
        $scansByDay = $this->db->fetchAll("
            SELECT DATE(last_scanned) as d, COUNT(*) as cnt
            FROM qr_codes
            WHERE last_scanned >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
            GROUP BY DATE(last_scanned)
            ORDER BY d
        ", ['days' => $days]);

        // أنواع البلاغات
        $reportTypes = $this->db->fetchAll("
            SELECT type, COUNT(*) as count FROM issue_reports
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL :days DAY)
            GROUP BY type ORDER BY count DESC
        ", ['days' => $days]);

        // اتجاه التقييمات من daily_stats (تواريخ نسبية — دائماً تحتوي بيانات)
        $ratingByDay = $this->db->fetchAll("
            SELECT stat_date, ROUND(AVG(avg_rating), 2) as avg_r
            FROM daily_stats
            WHERE stat_date >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
              AND avg_rating > 0
            GROUP BY stat_date
            ORDER BY stat_date
        ", ['days' => $days]);

        // بناء مصفوفات الرسم البياني
        $labels   = [];
        $scansArr = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date     = date('Y-m-d', strtotime("-{$i} days"));
            $labels[] = date('d/m', strtotime($date));
            $found    = array_filter($scansByDay, fn($r) => $r['d'] === $date);
            $scansArr[] = $found ? (int)array_values($found)[0]['cnt'] : 0;
        }

        $typeLabels = [
            'delay'           => 'تأخير',
            'congestion'      => 'ازدحام',
            'accident'        => 'حادث',
            'vehicle_problem' => 'مشكلة مركبة',
            'station_problem' => 'مشكلة محطة',
            'security'        => 'أمن',
            'other'           => 'أخرى',
        ];

        $chartData = [
            'labels'        => $labels,
            'scans'         => $scansArr,
            'report_types'  => array_map(fn($r) => $typeLabels[$r['type']] ?? $r['type'], $reportTypes),
            'report_counts' => array_map(fn($r) => (int)$r['count'], $reportTypes),
            'rating_labels' => array_map(fn($r) => date('d/m', strtotime($r['stat_date'])), $ratingByDay),
            'avg_ratings'   => array_map(fn($r) => (float)$r['avg_r'], $ratingByDay),
        ];

        $this->view('admin.analytics', [
            'title'           => 'الإحصائيات والتحليل',
            'period'          => $period,
            'stats'           => $stats,
            'topRoutes'       => $topRoutes,
            'topStations'     => $topStations,
            'congestionStats' => $congestionStats,
            'chartData'       => $chartData,
        ], 'admin');
    }

    public function analytics(array $params = []): void
    {
        $this->stats($params);
    }

    public function auditLogs(array $params = []): void
    {
        $logs = $this->db->fetchAll("
            SELECT al.*, u.full_name as user_name
            FROM audit_logs al
            LEFT JOIN users u ON al.user_id = u.id
            ORDER BY al.created_at DESC
            LIMIT 200
        ");

        $this->view('admin.audit_logs', [
            'title' => 'سجلات التدقيق',
            'logs'  => $logs,
        ], 'admin');
    }
}
