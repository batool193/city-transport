<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Route;
use App\Models\Station;
use App\Models\ServiceAlert;
use App\Models\Feedback;

class HomeController extends Controller
{
    public function index(array $params = []): void
    {
        $routeModel   = new Route();
        $stationModel = new Station();
        $alertModel   = new ServiceAlert();
        $feedbackModel= new Feedback();

        $routes   = $routeModel->allWithStats();
        $stations = $stationModel->allWithFacilities();
        $alerts   = $alertModel->active();
        $feedback = $feedbackModel->approved();

        // إحصائيات سريعة
        $stats = [
            'routes'   => count($routes),
            'stations' => count($stations),
            'active_routes' => count(array_filter($routes, fn($r) => $r['status'] === 'active')),
            'alerts'   => count($alerts),
        ];

        $this->view('pages.home', [
            'title'    => $this->t('home.title'),
            'routes'   => $routes,
            'stations' => $stations,
            'alerts'   => $alerts,
            'feedback' => array_slice($feedback, 0, 6),
            'stats'    => $stats,
        ]);
    }

    public function about(array $params = []): void
    {
        $this->view('pages.about', ['title' => $this->t('about.title')]);
    }

    public function contact(array $params = []): void
    {
        $this->view('pages.contact', ['title' => $this->t('contact.title')]);
    }

    public function contactSubmit(array $params = []): void
    {
        // محاكاة إرسال الرسالة
        $name    = $this->sanitize($this->input('name', ''));
        $email   = $this->sanitize($this->input('email', ''));
        $message = $this->sanitize($this->input('message', ''));

        if (empty($name) || empty($email) || empty($message)) {
            $this->flash('error', 'يرجى ملء جميع الحقول');
        } else {
            // في بيئة الإنتاج: إرسال بريد إلكتروني هنا
            $this->flash('success', 'تم إرسال رسالتك بنجاح. سنتواصل معك قريباً.');
        }

        $this->redirect('contact');
    }

    public function switchLang(array $params = []): void
    {
        $lang = $params['code'] ?? 'ar';
        if (in_array($lang, ['ar', 'en'])) {
            $_SESSION['lang'] = $lang;
        }
        $referer = $_SERVER['HTTP_REFERER'] ?? BASE_URL;
        header("Location: {$referer}");
        exit;
    }
}
