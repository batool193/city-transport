<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Feedback;
use App\Models\Route;
use App\Models\Station;

class FeedbackController extends Controller
{
    public function index(array $params = []): void
    {
        $feedbackModel = new Feedback();
        $feedback = $feedbackModel->approved();

        $this->view('pages.feedback', [
            'title'      => $this->t('feedback.title'),
            'feedback'   => $feedback,
            'routes'     => (new Route())->active(),
            'stations'   => (new Station())->all('name_ar'),
            'csrfToken'  => $this->generateCsrf(),
        ]);
    }

    public function store(array $params = []): void
    {
        if (!Auth::check()) {
            $this->redirect('auth/login');
            return;
        }

        $routeId   = (int) $this->input('route_id', 0) ?: null;
        $stationId = (int) $this->input('station_id', 0) ?: null;
        $rating    = (int) $this->input('rating_overall', 0);
        $punct     = (int) $this->input('rating_punctuality', 0) ?: null;
        $clean     = (int) $this->input('rating_cleanliness', 0) ?: null;
        $comfort   = (int) $this->input('rating_comfort', 0) ?: null;
        $comment   = $this->sanitize($this->input('comment', ''));

        if (!$routeId && !$stationId) {
            $this->flash('error', 'يرجى اختيار خط أو محطة للتقييم');
            $this->redirect('feedback');
            return;
        }

        if ($rating < 1 || $rating > 5) {
            $this->flash('error', 'التقييم العام مطلوب (1-5)');
            $this->redirect('feedback');
            return;
        }

        $feedbackModel = new Feedback();
        $feedbackModel->create([
            'user_id'              => Auth::id(),
            'route_id'             => $routeId,
            'station_id'           => $stationId,
            'rating_overall'       => $rating,
            'rating_punctuality'   => $punct,
            'rating_cleanliness'   => $clean,
            'rating_comfort'       => $comfort,
            'comment'              => $comment ?: null,
            'status'               => 'pending',
            'ip_address'           => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);

        $this->flash('success', 'شكراً لتقييمك! سيظهر بعد مراجعته من الإدارة.');
        $this->redirect('feedback');
    }

    public function byRoute(array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        $feedbackModel = new Feedback();
        $feedback = $feedbackModel->forRoute($id);
        $route = (new Route())->find($id);

        $this->view('pages.route_feedback', [
            'title'    => 'تقييمات الخط ' . ($route['code'] ?? ''),
            'feedback' => $feedback,
            'route'    => $route,
        ]);
    }
}
