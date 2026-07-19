<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\IssueReport;
use App\Models\Route;
use App\Models\Station;
use App\Models\Vehicle;

class ReportController extends Controller
{
    public function form(array $params = []): void
    {
        $this->view('pages.report', [
            'title'     => $this->t('report.title'),
            'routes'    => (new Route())->active(),
            'stations'  => (new Station())->all('name_ar'),
            'vehicles'  => (new Vehicle())->all('vehicle_code'),
            'csrfToken' => $this->generateCsrf(),
        ]);
    }

    public function submit(array $params = []): void
    {
        $type        = $this->sanitize($this->input('type', 'other'));
        $description = $this->sanitize($this->input('description', ''));
        $routeId     = (int) $this->input('route_id', 0) ?: null;
        $stationId   = (int) $this->input('station_id', 0) ?: null;
        $vehicleId   = (int) $this->input('vehicle_id', 0) ?: null;
        $locDesc     = $this->sanitize($this->input('location_description', ''));
        $lat         = $this->input('lat', null);
        $lng         = $this->input('lng', null);

        if (empty($description) || strlen($description) < 10) {
            $this->flash('error', 'يرجى كتابة وصف للمشكلة (10 أحرف أو أكثر)');
            $this->redirect('report');
            return;
        }

        // رفع الصورة
        $imagePath = null;
        if (!empty($_FILES['image']['tmp_name'])) {
            $imagePath = $this->uploadImage($_FILES['image']);
        }

        $data = [
            'user_id'              => Auth::id(),
            'route_id'             => $routeId,
            'station_id'           => $stationId,
            'vehicle_id'           => $vehicleId,
            'type'                 => $type,
            'description'          => $description,
            'location_description' => $locDesc ?: null,
            'location_lat'         => $lat ?: null,
            'location_lng'         => $lng ?: null,
            'image_path'           => $imagePath,
            'ip_address'           => $_SERVER['REMOTE_ADDR'] ?? null,
            'status'               => 'new',
            'priority'             => $this->determinePriority($type),
        ];

        $reportModel = new IssueReport();
        $reportModel->create($data);

        $this->flash('success', 'تم إرسال بلاغك بنجاح. شكراً لمساهمتك في تحسين الخدمة.');
        $this->redirect('report');
    }

    public function myReports(array $params = []): void
    {
        $userId = Auth::id();
        $reports = $this->db->fetchAll("
            SELECT ir.*, r.code as route_code, s.name_ar as station_name
            FROM issue_reports ir
            LEFT JOIN routes r ON ir.route_id = r.id
            LEFT JOIN stations s ON ir.station_id = s.id
            WHERE ir.user_id = :uid
            ORDER BY ir.created_at DESC
        ", ['uid' => $userId]);

        $this->view('pages.my_reports', [
            'title'   => 'بلاغاتي',
            'reports' => $reports,
        ]);
    }

    private function uploadImage(array $file): ?string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) return null;
        if ($file['size'] > MAX_UPLOAD_SIZE) return null;

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ALLOWED_IMAGES)) return null;

        $filename = 'report_' . uniqid() . '.' . $ext;
        $dest = UPLOAD_PATH . '/reports/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $dest)) {
            return 'reports/' . $filename;
        }
        return null;
    }

    private function determinePriority(string $type): string
    {
        return match($type) {
            'accident'                  => 'critical',
            'security'                  => 'high',
            'congestion'                => 'high',
            'delay', 'vehicle_problem'  => 'medium',
            default                     => 'low',
        };
    }
}
