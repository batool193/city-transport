<?php
namespace App\Core;

/**
 * كلاس المصادقة والصلاحيات
 * Authentication & Authorization
 */
class Auth
{
    /**
     * تسجيل الدخول
     */
    public static function login(array $user): void
    {
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_role'] = $user['role_id'];
        $_SESSION['user_email']= $user['email'];
        $_SESSION['user_lang'] = $user['preferred_lang'] ?? 'ar';
        $_SESSION['logged_in'] = true;

        // تحديث آخر تسجيل دخول
        $db = Database::getInstance();
        $db->update('users', ['last_login' => date('Y-m-d H:i:s')], 'id = :id', ['id' => $user['id']]);

        // تسجيل في Audit Log
        self::logAction('LOGIN', 'auth', $user['id']);
    }

    /**
     * تسجيل الخروج
     */
    public static function logout(): void
    {
        self::logAction('LOGOUT', 'auth', self::id());
        $_SESSION = [];
        session_destroy();
    }

    /**
     * هل المستخدم مسجل دخول؟
     */
    public static function check(): bool
    {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    /**
     * هل للمستخدم دور إداري (ليس مستخدماً عادياً)؟
     */
    public static function isAdmin(): bool
    {
        return self::check() && in_array($_SESSION['user_role'] ?? 0, [1, 2, 4, 5]);
    }

    /**
     * هل هو مشغّل النظام؟ (يدير الخطوط والمحطات والمركبات)
     */
    public static function isOperator(): bool
    {
        return self::check() && in_array($_SESSION['user_role'] ?? 0, [1, 2]);
    }

    /**
     * هل هو super admin؟
     */
    public static function isSuperAdmin(): bool
    {
        return self::check() && ($_SESSION['user_role'] ?? 0) == 1;
    }

    /**
     * هل هو مشرف محتوى؟
     */
    public static function isModerator(): bool
    {
        return self::check() && in_array($_SESSION['user_role'] ?? 0, [1, 4]);
    }

    /**
     * هل هو مدير بيانات؟
     */
    public static function isDataManager(): bool
    {
        return self::check() && in_array($_SESSION['user_role'] ?? 0, [1, 5]);
    }

    /**
     * الحصول على معرف المستخدم الحالي
     */
    public static function id(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * الحصول على اسم المستخدم
     */
    public static function name(): string
    {
        return $_SESSION['user_name'] ?? 'ضيف';
    }

    /**
     * الحصول على دور المستخدم
     */
    public static function role(): int
    {
        return $_SESSION['user_role'] ?? 3;
    }

    /**
     * الحصول على بيانات المستخدم الكاملة
     */
    public static function user(): ?array
    {
        if (!self::check()) return null;

        $db = Database::getInstance();
        return $db->fetchOne(
            "SELECT u.*, r.name as role_name, r.name_ar as role_name_ar
             FROM users u
             JOIN roles r ON u.role_id = r.id
             WHERE u.id = :id",
            ['id' => self::id()]
        );
    }

    /**
     * التحقق من كلمة المرور
     */
    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    /**
     * تشفير كلمة المرور
     */
    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    /**
     * توليد رمز إعادة ضبط كلمة المرور
     */
    public static function generateResetToken(): string
    {
        return bin2hex(random_bytes(32));
    }

    /**
     * تسجيل حدث في Audit Log
     */
    public static function logAction(string $action, string $module, ?int $userId = null, ?int $recordId = null, ?array $old = null, ?array $new = null): void
    {
        try {
            $db = Database::getInstance();
            $db->insert('audit_logs', [
                'user_id'    => $userId ?? self::id(),
                'action'     => $action,
                'module'     => $module,
                'record_id'  => $recordId,
                'old_values' => $old ? json_encode($old, JSON_UNESCAPED_UNICODE) : null,
                'new_values' => $new ? json_encode($new, JSON_UNESCAPED_UNICODE) : null,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
                'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 500),
            ]);
        } catch (\Exception $e) {
            // لا نوقف التطبيق بسبب خطأ في التسجيل
        }
    }
}
