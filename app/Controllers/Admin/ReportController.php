<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\IssueReport;

class ReportController extends Controller
{
    public function index(array $params = []): void
    {
        $status = trim($_GET['status'] ?? '');
        $type   = trim($_GET['type']   ?? '');
        $model  = new IssueReport();
        $reports = $model->filtered($status ?: null, $type ?: null);

        $this->view('admin.reports.index', [
            'title'   => 'إدارة البلاغات',
            'reports' => $reports,
            'status'  => $status,
            'type'    => $type,
            'counts'  => $model->countByStatus(),
        ], 'admin');
    }

    public function show(array $params = []): void
    {
        $id     = (int) ($params['id'] ?? 0);
        $model  = new IssueReport();
        $report = $model->findWithDetails($id);
        if (!$report) { $this->redirect('admin/reports'); return; }

        $this->view('admin.reports.show', [
            'title'  => 'تفاصيل البلاغ #' . $id,
            'report' => $report,
        ], 'admin');
    }

    public function update(array $params = []): void
    {
        $id     = (int) ($params['id'] ?? 0);
        $status = $this->input('status', 'under_review');
        $notes  = $this->sanitize($this->input('resolution_notes', ''));

        $data = ['status' => $status, 'resolution_notes' => $notes ?: null];

        if (in_array($status, ['resolved', 'rejected'])) {
            $data['resolved_by'] = Auth::id();
            $data['resolved_at'] = date('Y-m-d H:i:s');
        }

        (new IssueReport())->update($id, $data);
        Auth::logAction('UPDATE', 'reports', Auth::id(), $id);

        $this->flash('success', 'تم تحديث حالة البلاغ');
        $this->redirect('admin/reports');
    }
}
