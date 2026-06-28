<?php
namespace App\Core;

/**
 * الكلاس الأساسي للـ Controllers
 */
abstract class Controller
{
    protected Database $db;
    protected Lang $lang;

    public function __construct()
    {
        $this->db   = Database::getInstance();
        $this->lang = Lang::getInstance();
    }

    /**
     * عرض View مع تمرير البيانات
     */
    protected function view(string $view, array $data = [], ?string $layout = 'main'): void
    {
        // استخراج البيانات إلى متغيرات
        extract($data);

        // تحديد مسار الـ view
        $viewPath = APP_PATH . '/Views/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewPath)) {
            http_response_code(500);
            die("View not found: {$view}");
        }

        if ($layout) {
            $layoutPath = APP_PATH . '/Views/layouts/' . $layout . '.php';
            if (file_exists($layoutPath)) {
                // تحميل محتوى الـ view في متغير $content
                ob_start();
                require $viewPath;
                $content = ob_get_clean();
                require $layoutPath;
                return;
            }
        }

        require $viewPath;
    }

    /**
     * إرجاع استجابة JSON
     */
    protected function json(mixed $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    /**
     * إعادة التوجيه
     */
    protected function redirect(string $url): void
    {
        if (!str_starts_with($url, 'http')) {
            $url = BASE_URL . '/' . ltrim($url, '/');
        }
        header("Location: {$url}");
        exit;
    }

    /**
     * الحصول على قيمة POST
     */
    protected function input(string $key, mixed $default = null): mixed
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }

    /**
     * تنظيف المدخلات من XSS
     */
    protected function sanitize(string $input): string
    {
        return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
    }

    /**
     * التحقق من رمز CSRF
     */
    protected function verifyCsrf(): bool
    {
        $token = $_POST[CSRF_TOKEN_NAME] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
    }

    /**
     * توليد رمز CSRF جديد
     */
    protected function generateCsrf(): string
    {
        if (empty($_SESSION[CSRF_TOKEN_NAME])) {
            $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
        }
        return $_SESSION[CSRF_TOKEN_NAME];
    }

    /**
     * ضبط رسالة Flash
     */
    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
    }

    /**
     * التحقق من صلاحية المستخدم
     */
    protected function requireAuth(): void
    {
        if (!Auth::check()) {
            $this->redirect('auth/login');
        }
    }

    /**
     * التحقق من صلاحية المسؤول
     */
    protected function requireAdmin(): void
    {
        if (!Auth::isAdmin()) {
            $this->redirect('auth/login');
        }
    }

    /**
     * الحصول على اللغة الحالية
     */
    protected function getLang(): string
    {
        return $_SESSION['lang'] ?? 'ar';
    }

    /**
     * تحديد اللغة
     */
    protected function t(string $key): string
    {
        return $this->lang->get($key);
    }
}
