<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Station;
use App\Models\Feedback;
use App\Models\ServiceAlert;

class StationController extends Controller
{
    private Station $stationModel;

    public function __construct()
    {
        parent::__construct();
        $this->stationModel = new Station();
    }

    /**
     * قائمة جميع المحطات
     */
    public function index(array $params = []): void
    {
        $zone   = $this->input('zone');
        $search = $this->sanitize($this->input('search', ''));

        if ($search) {
            $stations = $this->stationModel->search($search, $this->getLang());
        } else {
            $stations = $this->stationModel->allWithFacilities();
        }

        // تجميع المناطق
        $zones = array_unique(array_column($stations, 'zone'));

        if ($zone) {
            $stations = array_filter($stations, fn($s) => $s['zone'] === $zone);
        }

        $this->view('pages.stations', [
            'title'    => $this->t('stations.title'),
            'stations' => array_values($stations),
            'zones'    => $zones,
            'search'   => $search,
            'zone'     => $zone,
        ]);
    }

    /**
     * تفاصيل محطة
     */
    public function show(array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        $station = $this->stationModel->find($id);

        if (!$station) {
            $this->redirect('stations');
            return;
        }

        $routes     = $this->stationModel->getRoutes($id);
        $facilities = $this->stationModel->getFacilities($id);
        $arrivals   = $this->stationModel->getArrivals($id, 8);
        $stats      = $this->stationModel->getStats($id);
        $alerts     = (new ServiceAlert())->active();

        $feedbackModel = new Feedback();
        $stationFeedback = $this->db->fetchAll("
            SELECT f.*, u.full_name as user_name
            FROM feedback f
            LEFT JOIN users u ON f.user_id = u.id
            WHERE f.station_id = :id AND f.status = 'approved'
            ORDER BY f.created_at DESC LIMIT 5
        ", ['id' => $id]);

        $this->view('pages.station_detail', [
            'title'     => $station['name_ar'] . ' - ' . $this->t('stations.title'),
            'station'   => $station,
            'routes'    => $routes,
            'facilities'=> $facilities,
            'arrivals'  => $arrivals,
            'stats'     => $stats,
            'alerts'    => $alerts,
            'feedback'  => $stationFeedback,
        ]);
    }

    /**
     * صفحة QR للمحطة (الصفحة الأساسية الأهم في المشروع)
     * تُفتح عند مسح QR Code
     */
    public function qrPage(array $params = []): void
    {
        $token = $params['token'] ?? '';

        // جلب المحطة بالرمز
        $station = $this->stationModel->findByQrToken($token);

        if (!$station) {
            http_response_code(404);
            $this->view('pages.404', ['title' => 'محطة غير موجودة']);
            return;
        }

        // تسجيل عملية المسح
        $this->db->query("
            UPDATE qr_codes
            SET scan_count = scan_count + 1, last_scanned = NOW()
            WHERE token = :token
        ", ['token' => $token]);

        // جلب الخطوط والأوقات
        $arrivals   = $this->stationModel->getArrivals($station['id'], 10);
        $facilities = $this->stationModel->getFacilities($station['id']);
        $alerts     = (new ServiceAlert())->activeForRoute(0); // كل التنبيهات العامة

        // صفحة QR لا تستخدم layout عادي - لها layout خاص
        $this->view('pages.qr_station', [
            'title'     => $station['name_ar'],
            'station'   => $station,
            'arrivals'  => $arrivals,
            'facilities'=> $facilities,
            'alerts'    => $alerts,
            'refresh'   => REFRESH_INTERVAL,
        ], 'qr'); // layout خاص للـ QR
    }
}
