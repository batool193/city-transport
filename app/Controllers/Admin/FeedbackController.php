<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Feedback;

class FeedbackController extends Controller
{
    public function index(array $params = []): void
    {
        $status   = trim($_GET['status'] ?? '');
        $model    = new Feedback();
        $feedback = $model->filtered($status ?: null);

        $this->view('admin.feedback.index', [
            'title'    => 'إدارة التقييمات',
            'feedback' => $feedback,
            'status'   => $status,
        ], 'admin');
    }

    public function approve(array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        (new Feedback())->update($id, [
            'status'      => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => date('Y-m-d H:i:s'),
        ]);
        Auth::logAction('APPROVE', 'feedback', Auth::id(), $id);
        $this->json(['success' => true]);
    }

    public function reject(array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        (new Feedback())->update($id, ['status' => 'rejected']);
        $this->json(['success' => true]);
    }

    public function delete(array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        (new Feedback())->delete($id);
        $this->json(['success' => true]);
    }
}
