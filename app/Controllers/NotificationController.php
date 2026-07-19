<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;

class NotificationController extends Controller
{
    public function index(array $params = []): void
    {
        $userId = Auth::id();

        $notifications = $this->db->fetchAll("
            SELECT n.*, un.is_read, un.read_at
            FROM notifications n
            LEFT JOIN user_notifications un ON n.id = un.notification_id AND un.user_id = :uid
            WHERE n.is_published = 1
            AND (n.target = 'all' OR n.target = 'registered')
            AND (n.expires_at IS NULL OR n.expires_at > NOW())
            ORDER BY n.published_at DESC
            LIMIT 50
        ", ['uid' => $userId]);

        // عدد غير المقروءة
        $unread = count(array_filter($notifications, fn($n) => !$n['is_read']));

        $this->view('pages.notifications', [
            'title'         => 'الإشعارات',
            'notifications' => $notifications,
            'unread'        => $unread,
        ]);
    }

    public function markRead(array $params = []): void
    {
        $id     = (int) ($params['id'] ?? 0);
        $userId = Auth::id();

        $existing = $this->db->fetchOne(
            "SELECT * FROM user_notifications WHERE user_id = :uid AND notification_id = :nid",
            ['uid' => $userId, 'nid' => $id]
        );

        if ($existing) {
            $this->db->update('user_notifications', ['is_read' => 1, 'read_at' => date('Y-m-d H:i:s')],
                'user_id = :uid AND notification_id = :nid',
                ['uid' => $userId, 'nid' => $id]
            );
        } else {
            $this->db->insert('user_notifications', [
                'user_id'         => $userId,
                'notification_id' => $id,
                'is_read'         => 1,
                'read_at'         => date('Y-m-d H:i:s'),
            ]);
        }

        $this->json(['success' => true]);
    }
}
