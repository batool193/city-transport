<?php
namespace App\Core;

/**
 * Middlewares للحماية والصلاحيات
 */

/**
 * Middleware: يتحقق من تسجيل دخول المستخدم
 */
class AuthMiddleware
{
    public function handle(): bool
    {
        if (!Auth::check()) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }
        return true;
    }
}

/**
 * Middleware: يتحقق من صلاحيات المسؤول (كل الأدوار غير role_id=3)
 * يسمح لـ: super_admin(1), operator(2), moderator(4), data_manager(5)
 */
class AdminMiddleware
{
    public function handle(): bool
    {
        if (!Auth::check()) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }
        if (!in_array(Auth::role(), [1, 2, 4, 5])) {
            http_response_code(403);
            require APP_PATH . '/Views/pages/403.php';
            exit;
        }
        return true;
    }
}

/**
 * Middleware: يتحقق من صلاحية Super Admin فقط (role_id=1)
 */
class SuperAdminMiddleware
{
    public function handle(): bool
    {
        if (!Auth::check()) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }
        if (!Auth::isSuperAdmin()) {
            http_response_code(403);
            require APP_PATH . '/Views/pages/403.php';
            exit;
        }
        return true;
    }
}

/**
 * Middleware: مشغّل النظام — يسمح لـ super_admin(1) و operator(2)
 */
class OperatorMiddleware
{
    public function handle(): bool
    {
        if (!Auth::check()) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }
        if (!in_array(Auth::role(), [1, 2])) {
            http_response_code(403);
            require APP_PATH . '/Views/pages/403.php';
            exit;
        }
        return true;
    }
}

/**
 * Middleware: مشرف المحتوى — يسمح لـ super_admin(1) و moderator(4)
 */
class ModeratorMiddleware
{
    public function handle(): bool
    {
        if (!Auth::check()) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }
        if (!Auth::isModerator()) {
            http_response_code(403);
            require APP_PATH . '/Views/pages/403.php';
            exit;
        }
        return true;
    }
}

/**
 * Middleware: مدير البيانات — يسمح لـ super_admin(1) و data_manager(5)
 */
class DataManagerMiddleware
{
    public function handle(): bool
    {
        if (!Auth::check()) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }
        if (!Auth::isDataManager()) {
            http_response_code(403);
            require APP_PATH . '/Views/pages/403.php';
            exit;
        }
        return true;
    }
}

/**
 * Middleware: التحقق من CSRF Token
 */
class CsrfMiddleware
{
    public function handle(): bool
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST[CSRF_TOKEN_NAME] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
            if (!isset($_SESSION[CSRF_TOKEN_NAME]) || !hash_equals($_SESSION[CSRF_TOKEN_NAME], $token)) {
                http_response_code(403);
                die(json_encode(['error' => 'CSRF token mismatch'], JSON_UNESCAPED_UNICODE));
            }
        }
        return true;
    }
}

/**
 * Middleware: Rate Limiting
 */
class RateLimitMiddleware
{
    private int $maxRequests = 60;
    private int $perSeconds  = 60;

    public function handle(): bool
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $key = 'rate_limit_' . md5($ip);

        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = ['count' => 0, 'start' => time()];
        }

        $data = &$_SESSION[$key];

        if (time() - $data['start'] > $this->perSeconds) {
            $data = ['count' => 0, 'start' => time()];
        }

        $data['count']++;

        if ($data['count'] > $this->maxRequests) {
            http_response_code(429);
            die(json_encode(['error' => 'Too many requests'], JSON_UNESCAPED_UNICODE));
        }

        return true;
    }
}
