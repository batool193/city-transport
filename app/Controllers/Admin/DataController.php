<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;

class DataController extends Controller
{
    public function index(array $params = []): void
    {
        $sources = $this->db->fetchAll("SELECT * FROM data_sources ORDER BY name");
        $logs    = $this->db->fetchAll("
            SELECT il.*, ds.name as source_name, u.full_name as imported_by_name
            FROM import_logs il
            LEFT JOIN data_sources ds ON il.source_id = ds.id
            LEFT JOIN users u ON il.imported_by = u.id
            ORDER BY il.started_at DESC
            LIMIT 20
        ");

        $this->view('admin.data.index', [
            'title'   => 'إدارة البيانات والاستيراد',
            'sources' => $sources,
            'logs'    => $logs,
        ], 'admin');
    }

    public function import(array $params = []): void
    {
        if (!$this->verifyCsrf()) { $this->flash('error', 'CSRF'); $this->redirect('admin/data'); return; }

        $type = $this->input('type', 'csv');

        if (empty($_FILES['file']['tmp_name'])) {
            $this->flash('error', 'يرجى اختيار ملف للاستيراد');
            $this->redirect('admin/data');
            return;
        }

        $file     = $_FILES['file'];
        $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $logId    = $this->db->insert('import_logs', [
            'type'         => $type,
            'file_name'    => $file['name'],
            'status'       => 'processing',
            'imported_by'  => Auth::id(),
        ]);

        try {
            $result = match($type) {
                'stations' => $this->importStations($file['tmp_name']),
                'routes'   => $this->importRoutes($file['tmp_name']),
                'gtfs'     => $this->importGtfs($file['tmp_name']),
                default    => ['imported' => 0, 'failed' => 0, 'duplicates' => 0, 'errors' => []],
            };

            $this->db->update('import_logs', [
                'status'            => 'success',
                'total_records'     => $result['total'] ?? 0,
                'imported_records'  => $result['imported'],
                'failed_records'    => $result['failed'],
                'duplicate_records' => $result['duplicates'],
                'error_log'         => $result['errors'] ? implode("\n", $result['errors']) : null,
                'completed_at'      => date('Y-m-d H:i:s'),
            ], 'id = :id', ['id' => $logId]);

            $this->flash('success', "تم الاستيراد: {$result['imported']} سجل، {$result['failed']} فاشل، {$result['duplicates']} مكرر");
        } catch (\Exception $e) {
            $this->db->update('import_logs', [
                'status'    => 'failed',
                'error_log' => $e->getMessage(),
                'completed_at' => date('Y-m-d H:i:s'),
            ], 'id = :id', ['id' => $logId]);
            $this->flash('error', 'فشل الاستيراد: ' . $e->getMessage());
        }

        $this->redirect('admin/data');
    }

    public function logs(array $params = []): void
    {
        $logs = $this->db->fetchAll("
            SELECT il.*, u.full_name as imported_by_name
            FROM import_logs il
            LEFT JOIN users u ON il.imported_by = u.id
            ORDER BY il.started_at DESC
        ");

        $this->view('admin.data.logs', ['title' => 'سجل الاستيراد', 'logs' => $logs], 'admin');
    }

    public function validate(array $params = []): void
    {
        // فحص جودة البيانات
        $issues = [];

        // محطات بدون إحداثيات
        $noCoords = $this->db->fetchAll("SELECT code, name_ar FROM stations WHERE latitude = 0 OR longitude = 0");
        if ($noCoords) $issues[] = ['type' => 'error', 'msg' => 'محطات بدون إحداثيات: ' . count($noCoords), 'items' => $noCoords];

        // خطوط بدون محطات
        $noStations = $this->db->fetchAll("SELECT code, name_ar FROM routes WHERE id NOT IN (SELECT route_id FROM route_stations)");
        if ($noStations) $issues[] = ['type' => 'warning', 'msg' => 'خطوط بدون محطات: ' . count($noStations), 'items' => $noStations];

        // خطوط بدون جداول
        $noSchedules = $this->db->fetchAll("SELECT code, name_ar FROM routes WHERE status='active' AND id NOT IN (SELECT route_id FROM schedules WHERE is_active=1)");
        if ($noSchedules) $issues[] = ['type' => 'warning', 'msg' => 'خطوط نشطة بدون جداول: ' . count($noSchedules), 'items' => $noSchedules];

        // مركبات بدون خط
        $noRoute = $this->db->fetchAll("SELECT vehicle_code FROM vehicles WHERE assigned_route_id IS NULL AND current_status = 'active'");
        if ($noRoute) $issues[] = ['type' => 'info', 'msg' => 'مركبات نشطة بدون خط محدد: ' . count($noRoute), 'items' => $noRoute];

        $this->view('admin.data.validate', [
            'title'  => 'التحقق من جودة البيانات',
            'issues' => $issues,
        ], 'admin');
    }

    private function importStations(string $filePath): array
    {
        $result = ['total' => 0, 'imported' => 0, 'failed' => 0, 'duplicates' => 0, 'errors' => []];

        $handle = fopen($filePath, 'r');
        $header = fgetcsv($handle); // تخطي الرأس

        while (($row = fgetcsv($handle)) !== false) {
            $result['total']++;
            try {
                if (count($row) < 5) throw new \Exception("عدد الأعمدة غير كافٍ");

                $code = strtoupper(trim($row[0]));
                $existing = $this->db->fetchOne("SELECT id FROM stations WHERE code = :code", ['code' => $code]);

                if ($existing) {
                    $result['duplicates']++;
                    continue;
                }

                $this->db->insert('stations', [
                    'code'      => $code,
                    'name_ar'   => trim($row[1]),
                    'name_en'   => trim($row[2]),
                    'latitude'  => (float) trim($row[3]),
                    'longitude' => (float) trim($row[4]),
                    'zone'      => isset($row[5]) ? trim($row[5]) : null,
                    'qr_token'  => 'qr_' . bin2hex(random_bytes(16)),
                ]);
                $result['imported']++;
            } catch (\Exception $e) {
                $result['failed']++;
                $result['errors'][] = "صف {$result['total']}: " . $e->getMessage();
            }
        }
        fclose($handle);
        return $result;
    }

    private function importRoutes(string $filePath): array
    {
        // مشابه لـ importStations لكن للخطوط
        return ['total' => 0, 'imported' => 0, 'failed' => 0, 'duplicates' => 0, 'errors' => []];
    }

    private function importGtfs(string $filePath): array
    {
        // استيراد ملفات GTFS - يحتاج ZIP extract
        return ['total' => 0, 'imported' => 0, 'failed' => 0, 'duplicates' => 0, 'errors' => ['GTFS import requires ZIP extension']];
    }
}
