<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Route;
use App\Models\Station;

class StatsController extends Controller
{
    public function index(array $params = []): void
    {
        $db = Database::getInstance();

        // إحصاءات عامة
        $stats = [
            'routes'   => $db->count("SELECT COUNT(*) FROM routes WHERE status = 'active'"),
            'stations' => $db->count("SELECT COUNT(*) FROM stations"),
            'vehicles' => $db->count("SELECT COUNT(*) FROM vehicles WHERE status = 'active'"),
            'feedback' => $db->count("SELECT COUNT(*) FROM feedback WHERE status = 'approved'"),
            'reports'  => $db->count("SELECT COUNT(*) FROM issue_reports"),
            'scans'    => (int)($db->fetchOne("SELECT COALESCE(SUM(scan_count),0) AS t FROM qr_codes")['t'] ?? 0),
        ];

        // أكثر المحطات مسحاً للـ QR
        $topStations = $db->fetchAll(
            "SELECT s.name_ar, s.code, q.scan_count
             FROM qr_codes q
             JOIN stations s ON s.id = q.station_id
             ORDER BY q.scan_count DESC
             LIMIT 8"
        );

        // توزيع أنواع الخطوط
        $routeTypes = $db->fetchAll(
            "SELECT type, COUNT(*) AS cnt FROM routes GROUP BY type ORDER BY cnt DESC"
        );

        // أفضل الخطوط تقييماً
        $topRoutes = $db->fetchAll(
            "SELECT r.code, r.name_ar, r.color_hex,
                    ROUND(AVG(f.rating),1) AS avg_rating,
                    COUNT(f.id) AS reviews
             FROM routes r
             LEFT JOIN feedback f ON f.route_id = r.id AND f.status = 'approved'
             WHERE r.status = 'active'
             GROUP BY r.id
             ORDER BY avg_rating DESC, reviews DESC
             LIMIT 6"
        );

        // توزيع البلاغات حسب النوع
        $reportTypes = $db->fetchAll(
            "SELECT type, COUNT(*) AS cnt FROM issue_reports GROUP BY type ORDER BY cnt DESC"
        );

        // عمليات المسح اليومية (آخر 14 يوم)
        $scanHistory = $db->fetchAll(
            "SELECT DATE(created_at) AS day, COUNT(*) AS scans
             FROM audit_logs
             WHERE action = 'qr_scan' AND created_at >= DATE_SUB(NOW(), INTERVAL 14 DAY)
             GROUP BY DATE(created_at)
             ORDER BY day ASC"
        );

        $this->view('pages.stats', [
            'title'        => 'الإحصاءات العامة',
            'stats'        => $stats,
            'topStations'  => $topStations,
            'routeTypes'   => $routeTypes,
            'topRoutes'    => $topRoutes,
            'reportTypes'  => $reportTypes,
            'scanHistory'  => $scanHistory,
        ]);
    }
}
