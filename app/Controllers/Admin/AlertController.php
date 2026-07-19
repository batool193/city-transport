<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\ServiceAlert;
use App\Models\Route;

class AlertController extends Controller
{
    public function index(array $params = []): void
    {
        $alerts = (new ServiceAlert())->allWithDetails();
        $this->view('admin.alerts.index', ['title' => 'إدارة التنبيهات', 'alerts' => $alerts], 'admin');
    }

    public function create(array $params = []): void
    {
        $this->view('admin.alerts.form', [
            'title'  => 'إضافة تنبيه',
            'alert'  => null,
            'routes' => (new Route())->active(),
        ], 'admin');
    }

    public function store(array $params = []): void
    {
        if (!$this->verifyCsrf()) { $this->flash('error', 'CSRF'); $this->redirect('admin/alerts/create'); return; }

        $data = [
            'route_id'       => (int) $this->input('route_id', 0) ?: null,
            'type'           => $this->input('type', 'info'),
            'severity'       => $this->input('severity', 'medium'),
            'title_ar'       => $this->sanitize($this->input('title_ar', '')),
            'title_en'       => $this->sanitize($this->input('title_en', '')),
            'description_ar' => $this->sanitize($this->input('description_ar', '')) ?: null,
            'description_en' => $this->sanitize($this->input('description_en', '')) ?: null,
            'ends_at'        => $this->input('ends_at') ?: null,
            'is_active'      => 1,
            'created_by'     => Auth::id(),
        ];

        if (empty($data['title_ar'])) {
            $this->flash('error', 'عنوان التنبيه مطلوب');
            $this->redirect('admin/alerts/create');
            return;
        }

        (new ServiceAlert())->create($data);
        $this->flash('success', 'تم إضافة التنبيه');
        $this->redirect('admin/alerts');
    }

    public function edit(array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        $alert = (new ServiceAlert())->find($id);
        if (!$alert) { $this->flash('error', 'التنبيه غير موجود'); $this->redirect('admin/alerts'); return; }

        $this->view('admin.alerts.form', [
            'title'  => 'تعديل تنبيه',
            'alert'  => $alert,
            'routes' => (new Route())->active(),
        ], 'admin');
    }

    public function update(array $params = []): void
    {
        if (!$this->verifyCsrf()) { $this->flash('error', 'CSRF'); $this->redirect('admin/alerts'); return; }

        $id     = (int) ($params['id'] ?? 0);
        $status = $this->input('status', 'active');
        $titleAr = $this->sanitize($this->input('title_ar', ''));
        $titleEn = $this->sanitize($this->input('title_en', ''));

        if (empty($titleAr)) {
            $this->flash('error', 'عنوان التنبيه مطلوب');
            $this->redirect("admin/alerts/{$id}/edit");
            return;
        }

        (new ServiceAlert())->update($id, [
            'route_id'       => (int) $this->input('route_id', 0) ?: null,
            'type'           => $this->input('type', 'info'),
            'severity'       => $this->input('severity', 'medium'),
            'title_ar'       => $titleAr,
            'title_en'       => $titleEn ?: $titleAr,
            'description_ar' => $this->sanitize($this->input('description_ar', '')) ?: null,
            'description_en' => $this->sanitize($this->input('description_en', '')) ?: null,
            'starts_at'      => $this->input('starts_at') ?: null,
            'ends_at'        => $this->input('ends_at') ?: null,
            'is_active'      => $status === 'active' ? 1 : 0,
        ]);

        Auth::logAction('UPDATE', 'alerts', Auth::id(), $id);
        $this->flash('success', 'تم تحديث التنبيه');
        $this->redirect('admin/alerts');
    }

    public function delete(array $params = []): void
    {
        if (!$this->verifyCsrf()) { $this->flash('error', 'CSRF'); $this->redirect('admin/alerts'); return; }
        $id = (int) ($params['id'] ?? 0);
        (new ServiceAlert())->delete($id);
        Auth::logAction('DELETE', 'alerts', Auth::id(), $id);
        $this->flash('success', 'تم حذف التنبيه');
        $this->redirect('admin/alerts');
    }

    public function toggle(array $params = []): void
    {
        $id    = (int) ($params['id'] ?? 0);
        $alert = (new ServiceAlert())->find($id);
        if ($alert) {
            (new ServiceAlert())->update($id, ['is_active' => $alert['is_active'] ? 0 : 1]);
        }
        $this->json(['success' => true]);
    }
}
