<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Station;

class StationController extends Controller
{
    private Station $stationModel;

    public function __construct()
    {
        parent::__construct();
        $this->stationModel = new Station();
    }

    public function index(array $params = []): void
    {
        $stations = $this->stationModel->allWithFacilities();

        $rawStats = $this->db->fetchOne("
            SELECT
                (SELECT COUNT(*) FROM stations WHERE status = 'active') as total,
                (SELECT COUNT(*) FROM stations WHERE is_transfer_hub = 1 AND status = 'active') as hubs,
                (SELECT COUNT(*) FROM stations WHERE qr_token IS NOT NULL AND status = 'active') as with_qr,
                (SELECT COUNT(*) FROM stations WHERE (latitude IS NULL OR longitude IS NULL) AND status = 'active') as without_coords
        ");

        $stats = [
            'total'          => (int)($rawStats['total']          ?? 0),
            'hubs'           => (int)($rawStats['hubs']           ?? 0),
            'with_qr'        => (int)($rawStats['with_qr']        ?? 0),
            'without_coords' => (int)($rawStats['without_coords'] ?? 0),
        ];

        $this->view('admin.stations.index', [
            'title'    => 'إدارة المحطات',
            'stations' => $stations,
            'stats'    => $stats,
        ], 'admin');
    }

    public function create(array $params = []): void
    {
        $this->view('admin.stations.form', ['title' => 'إضافة محطة', 'station' => null, 'facilities' => null], 'admin');
    }

    public function store(array $params = []): void
    {
        if (!$this->verifyCsrf()) { $this->flash('error', 'CSRF'); $this->redirect('admin/stations/create'); return; }

        $data   = $this->getFormData();
        $errors = $this->validate($data);
        if ($errors) { foreach ($errors as $e) $this->flash('error', $e); $this->redirect('admin/stations/create'); return; }

        $data['created_by'] = Auth::id();
        $data['qr_token']   = $this->stationModel->generateQrToken();
        $id = $this->stationModel->create($data);

        // حفظ المرافق
        $this->saveFacilities($id);

        // إنشاء QR Code
        $this->generateQrRecord($id, $data['qr_token']);

        Auth::logAction('CREATE', 'stations', Auth::id(), $id);
        $this->flash('success', 'تم إضافة المحطة وتوليد QR Code بنجاح');
        $this->redirect('admin/stations');
    }

    public function edit(array $params = []): void
    {
        $id       = (int) ($params['id'] ?? 0);
        $station  = $this->stationModel->find($id);
        if (!$station) { $this->flash('error', 'المحطة غير موجودة'); $this->redirect('admin/stations'); return; }

        $facilities = $this->stationModel->getFacilities($id);
        $this->view('admin.stations.form', [
            'title'      => 'تعديل: ' . $station['name_ar'],
            'station'    => $station,
            'facilities' => $facilities,
        ], 'admin');
    }

    public function update(array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        if (!$this->verifyCsrf()) { $this->flash('error', 'CSRF'); $this->redirect("admin/stations/{$id}/edit"); return; }

        $data   = $this->getFormData();
        $errors = $this->validate($data, $id);
        if ($errors) { foreach ($errors as $e) $this->flash('error', $e); $this->redirect("admin/stations/{$id}/edit"); return; }

        $old = $this->stationModel->find($id);
        $this->stationModel->update($id, $data);
        $this->saveFacilities($id);

        Auth::logAction('UPDATE', 'stations', Auth::id(), $id, $old, $data);
        $this->flash('success', 'تم تحديث المحطة');
        $this->redirect('admin/stations');
    }

    public function delete(array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        $this->stationModel->delete($id);
        Auth::logAction('DELETE', 'stations', Auth::id(), $id);
        $this->json(['success' => true]);
    }

    /**
     * توليد QR Code للمحطة
     */
    public function generateQr(array $params = []): void
    {
        $id      = (int) ($params['id'] ?? 0);
        $station = $this->stationModel->find($id);
        if (!$station) { $this->flash('error', 'المحطة غير موجودة'); $this->redirect('admin/stations'); return; }

        // توليد token جديد إذا لم يوجد
        if (empty($station['qr_token'])) {
            $token = $this->stationModel->generateQrToken();
            $this->stationModel->update($id, ['qr_token' => $token]);
            $station['qr_token'] = $token;
        }

        // تحديث جدول qr_codes
        $this->generateQrRecord($id, $station['qr_token']);

        $qrData = $this->db->fetchOne("SELECT * FROM qr_codes WHERE station_id = :id", ['id' => $id]);

        $this->view('admin.stations.qr', [
            'title'   => 'QR Code - ' . $station['name_ar'],
            'station' => $station,
            'qr'      => $qrData,
            'qr_url'  => BASE_URL . '/station/qr/' . $station['qr_token'],
        ], 'admin');
    }

    /**
     * طباعة QR Code
     */
    public function printQr(array $params = []): void
    {
        $id      = (int) ($params['id'] ?? 0);
        $station = $this->stationModel->find($id);
        if (!$station) { $this->redirect('admin/stations'); return; }

        $qr_url = BASE_URL . '/station/qr/' . $station['qr_token'];
        $this->view('admin.stations.print_qr', [
            'title'   => 'طباعة QR - ' . $station['name_ar'],
            'station' => $station,
            'qr_url'  => $qr_url,
            'routes'  => $this->stationModel->getRoutes($id),
        ], null); // بدون layout للطباعة
    }

    private function getFormData(): array
    {
        return [
            'code'             => strtoupper($this->sanitize($this->input('code', ''))),
            'name_ar'          => $this->sanitize($this->input('name_ar', '')),
            'name_en'          => $this->sanitize($this->input('name_en', '')),
            'description_ar'   => $this->sanitize($this->input('description_ar', '')) ?: null,
            'description_en'   => $this->sanitize($this->input('description_en', '')) ?: null,
            'latitude'         => (float) $this->input('latitude', 0),
            'longitude'        => (float) $this->input('longitude', 0),
            'address_ar'       => $this->sanitize($this->input('address_ar', '')) ?: null,
            'address_en'       => $this->sanitize($this->input('address_en', '')) ?: null,
            'zone'             => $this->sanitize($this->input('zone', '')) ?: null,
            'district'         => $this->sanitize($this->input('district', '')) ?: null,
            'status'           => $this->input('status', 'active'),
            'is_terminal'      => (int) $this->input('is_terminal', 0),
            'is_transfer_hub'  => (int) $this->input('is_transfer_hub', 0),
        ];
    }

    private function validate(array $data, ?int $excludeId = null): array
    {
        $errors = [];
        if (empty($data['code']))     $errors[] = 'كود المحطة مطلوب';
        if (empty($data['name_ar']))  $errors[] = 'الاسم العربي مطلوب';
        if (empty($data['name_en']))  $errors[] = 'الاسم الإنجليزي مطلوب';
        if (!$data['latitude'])       $errors[] = 'خط العرض مطلوب';
        if (!$data['longitude'])      $errors[] = 'خط الطول مطلوب';

        $existing = $this->stationModel->findByCode($data['code']);
        if ($existing && $existing['id'] != $excludeId) {
            $errors[] = 'كود المحطة مستخدم مسبقاً';
        }
        return $errors;
    }

    private function saveFacilities(int $stationId): void
    {
        $fac = [
            'station_id'       => $stationId,
            'has_seats'        => (int) $this->input('has_seats', 0),
            'seats_count'      => (int) $this->input('seats_count', 0),
            'has_shelter'      => (int) $this->input('has_shelter', 0),
            'has_lighting'     => (int) $this->input('has_lighting', 0),
            'has_accessibility'=> (int) $this->input('has_accessibility', 0),
            'has_wifi'         => (int) $this->input('has_wifi', 0),
            'has_display_board'=> (int) $this->input('has_display_board', 0),
            'has_camera'       => (int) $this->input('has_camera', 0),
            'has_trash_can'    => (int) $this->input('has_trash_can', 0),
        ];

        $existing = $this->db->fetchOne("SELECT id FROM station_facilities WHERE station_id = :id", ['id' => $stationId]);
        if ($existing) {
            $this->db->update('station_facilities', $fac, 'station_id = :id', ['id' => $stationId]);
        } else {
            $this->db->insert('station_facilities', $fac);
        }
    }

    private function generateQrRecord(int $stationId, string $token): void
    {
        $url = BASE_URL . '/station/qr/' . $token;
        $existing = $this->db->fetchOne("SELECT id FROM qr_codes WHERE station_id = :id", ['id' => $stationId]);

        if (!$existing) {
            $this->db->insert('qr_codes', [
                'station_id'   => $stationId,
                'token'        => $token,
                'url'          => $url,
                'is_active'    => 1,
                'generated_by' => Auth::id(),
            ]);
        } else {
            $this->db->update('qr_codes', ['url' => $url, 'is_active' => 1], 'station_id = :id', ['id' => $stationId]);
        }
    }
}
