<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Route;

class NotificationController extends Controller
{
    public function index(array $params = []): void
    {
        $notifications = $this->db->fetchAll("
            SELECT n.*, u.full_name as creator_name, r.code as route_code
            FROM notifications n
            LEFT JOIN users u ON n.created_by = u.id
            LEFT JOIN routes r ON n.route_id = r.id
            ORDER BY n.published_at DESC
            LIMIT 100
        ");

        $this->view('admin.notifications.index', [
            'title'         => 'إدارة الإشعارات',
            'notifications' => $notifications,
        ], 'admin');
    }

    public function create(array $params = []): void
    {
        $this->view('admin.notifications.form', [
            'title'  => 'إضافة إشعار',
            'routes' => (new Route())->active(),
        ], 'admin');
    }

    public function store(array $params = []): void
    {
        if (!$this->verifyCsrf()) { $this->flash('error', 'CSRF'); $this->redirect('admin/notifications/create'); return; }

        $titleAr  = $this->sanitize($this->input('title_ar', ''));
        $messageAr= $this->sanitize($this->input('message_ar', ''));

        if (empty($titleAr) || empty($messageAr)) {
            $this->flash('error', 'العنوان والرسالة مطلوبان');
            $this->redirect('admin/notifications/create');
            return;
        }

        $this->db->insert('notifications', [
            'type'       => $this->input('type', 'info'),
            'title_ar'   => $titleAr,
            'title_en'   => $this->sanitize($this->input('title_en', '')) ?: $titleAr,
            'message_ar' => $messageAr,
            'message_en' => $this->sanitize($this->input('message_en', '')) ?: $messageAr,
            'target'     => $this->input('target', 'all'),
            'route_id'   => (int) $this->input('route_id', 0) ?: null,
            'expires_at' => $this->input('expires_at') ?: null,
            'created_by' => Auth::id(),
        ]);

        Auth::logAction('CREATE', 'notifications', Auth::id());
        $this->flash('success', 'تم إرسال الإشعار');
        $this->redirect('admin/notifications');
    }

    public function edit(array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        $notification = $this->db->fetchOne("SELECT * FROM notifications WHERE id = :id", ['id' => $id]);
        if (!$notification) { $this->flash('error', 'الإشعار غير موجود'); $this->redirect('admin/notifications'); return; }

        $this->view('admin.notifications.form', [
            'title'        => 'تعديل إشعار',
            'notification' => $notification,
            'routes'       => (new Route())->active(),
        ], 'admin');
    }

    public function update(array $params = []): void
    {
        if (!$this->verifyCsrf()) { $this->flash('error', 'CSRF'); $this->redirect('admin/notifications'); return; }

        $id = (int) ($params['id'] ?? 0);
        $notification = $this->db->fetchOne("SELECT id FROM notifications WHERE id = :id", ['id' => $id]);
        if (!$notification) { $this->flash('error', 'الإشعار غير موجود'); $this->redirect('admin/notifications'); return; }

        $titleAr   = $this->sanitize($this->input('title_ar', ''));
        $messageAr = $this->sanitize($this->input('message_ar', ''));

        if (empty($titleAr) || empty($messageAr)) {
            $this->flash('error', 'العنوان والرسالة مطلوبان');
            $this->redirect("admin/notifications/{$id}/edit");
            return;
        }

        $this->db->update('notifications', [
            'type'         => $this->input('type', 'info'),
            'title_ar'     => $titleAr,
            'title_en'     => $this->sanitize($this->input('title_en', '')) ?: $titleAr,
            'message_ar'   => $messageAr,
            'message_en'   => $this->sanitize($this->input('message_en', '')) ?: $messageAr,
            'target'       => $this->input('target', 'all'),
            'route_id'     => (int) $this->input('route_id', 0) ?: null,
            'expires_at'   => $this->input('expires_at') ?: null,
            'is_published' => isset($_POST['is_published']) ? 1 : 0,
        ], 'id = :id', ['id' => $id]);

        Auth::logAction('UPDATE', 'notifications', Auth::id(), $id);
        $this->flash('success', 'تم تحديث الإشعار');
        $this->redirect('admin/notifications');
    }

    public function delete(array $params = []): void
    {
        if (!$this->verifyCsrf()) { $this->flash('error', 'CSRF'); $this->redirect('admin/notifications'); return; }

        $id = (int) ($params['id'] ?? 0);
        $this->db->delete('notifications', 'id = :id', ['id' => $id]);

        Auth::logAction('DELETE', 'notifications', Auth::id(), $id);
        $this->flash('success', 'تم حذف الإشعار');
        $this->redirect('admin/notifications');
    }
}
