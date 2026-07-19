<?php
/**
 * ملف الإعداد الرئيسي
 * Main Configuration File
 * City Transport Routes - حمص
 */

// ============================================================
// إعدادات قاعدة البيانات
// ============================================================
define('DB_HOST',     'localhost');
define('DB_NAME',     'city_transport');
define('DB_USER',     'root');
define('DB_PASS',     '');
define('DB_CHARSET',  'utf8mb4');

// ============================================================
// إعدادات الموقع
// ============================================================
define('BASE_URL',    'http://localhost/city-transport/public');
define('BASE_PATH',   dirname(__DIR__));
define('PUBLIC_PATH', BASE_PATH . '/public');
define('APP_PATH',    BASE_PATH . '/app');
define('UPLOAD_PATH', BASE_PATH . '/uploads');
define('LANG_PATH',   BASE_PATH . '/lang');

// ============================================================
// إعدادات الجلسة
// ============================================================
define('SESSION_NAME',     'ct_session');
define('SESSION_LIFETIME', 3600 * 24 * 7); // أسبوع واحد

// ============================================================
// إعدادات الأمان
// ============================================================
define('CSRF_TOKEN_NAME', 'ct_csrf_token');
define('HASH_SALT',       'ct_secure_salt_2026_homs');
define('JWT_SECRET',      'ct_jwt_secret_2026_homs_university');

// ============================================================
// إعدادات التطبيق
// ============================================================
define('APP_NAME_AR', 'نظام خطوط النقل في المدينة');
define('APP_NAME_EN', 'City Transport Routes');
define('APP_VERSION', '1.0.0');
define('APP_YEAR',    '2026');
define('APP_ENV',     'development'); // development | production

// ============================================================
// إعدادات الخريطة
// ============================================================
define('MAP_CENTER_LAT',  34.7314);
define('MAP_CENTER_LNG',  36.7232);
define('MAP_DEFAULT_ZOOM', 13);

// ============================================================
// إعدادات التحديث
// ============================================================
define('REFRESH_INTERVAL', 30); // ثانية

// ============================================================
// إعدادات الرفع
// ============================================================
define('MAX_UPLOAD_SIZE',  5 * 1024 * 1024); // 5 ميجا
define('ALLOWED_IMAGES',   ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// ============================================================
// وضع التطوير / الإنتاج
// ============================================================
if (APP_ENV === 'development') {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

// ============================================================
// ضبط المنطقة الزمنية
// ============================================================
date_default_timezone_set('Asia/Damascus');

// ============================================================
// ضبط الترميز
// ============================================================
mb_internal_encoding('UTF-8');
