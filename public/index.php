<?php
/**
 * نقطة الدخول الرئيسية
 * Main Entry Point - City Transport Routes
 */

// تحميل الإعداد
require_once dirname(__DIR__) . '/config/config.php';

// تشغيل الجلسة
session_name(SESSION_NAME);
session_start([
    'cookie_lifetime' => SESSION_LIFETIME,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
]);

// Autoloader بسيط
spl_autoload_register(function (string $class) {
    // تحويل App\X\Y => app/X/Y.php
    $path = str_replace(['App\\', '\\'], [APP_PATH . '/', '/'], $class);
    $file = $path . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

use App\Core\Router;
use App\Core\Lang;
use App\Core\AuthMiddleware;
use App\Core\AdminMiddleware;
use App\Core\SuperAdminMiddleware;
use App\Core\OperatorMiddleware;
use App\Core\ModeratorMiddleware;
use App\Core\DataManagerMiddleware;

// تحميل الـ Middlewares (كلها في ملف واحد)
require_once APP_PATH . '/Core/Middleware.php';

// تحميل الدوال المساعدة
require_once APP_PATH . '/Helpers/helpers.php';

// تهيئة اللغة
Lang::getInstance();

// ============================================================
// تعريف المسارات
// ============================================================
$router = new Router();

// --- الصفحة الرئيسية ---
$router->get('/',             'HomeController@index');
$router->get('/home',         'HomeController@index');
$router->get('/about',        'HomeController@about');
$router->get('/contact',      'HomeController@contact');
$router->post('/contact',     'HomeController@contactSubmit');
$router->get('/lang/{code}',  'HomeController@switchLang');

// --- المصادقة ---
$router->get('/auth/login',    'AuthController@loginForm');
$router->post('/auth/login',   'AuthController@login');
$router->get('/auth/register', 'AuthController@registerForm');
$router->post('/auth/register','AuthController@register');
$router->get('/auth/logout',   'AuthController@logout');
$router->post('/auth/logout',  'AuthController@logout');
$router->get('/auth/forgot',   'AuthController@forgotForm');
$router->post('/auth/forgot',  'AuthController@forgot');
$router->get('/auth/reset/{token}',  'AuthController@resetForm');
$router->post('/auth/reset/{token}', 'AuthController@reset');
$router->get('/profile',       'AuthController@profile',   [AuthMiddleware::class]);
$router->post('/profile',      'AuthController@updateProfile', [AuthMiddleware::class]);

// --- الخطوط ---
$router->get('/routes',           'RouteController@index');
$router->get('/routes/{id}',      'RouteController@show');
$router->get('/routes/{id}/map',  'RouteController@map');

// --- المحطات ---
$router->get('/stations',         'StationController@index');
$router->get('/stations/{id}',    'StationController@show');

// --- QR Code للمحطة (الصفحة الأساسية) ---
$router->get('/station/qr/{token}', 'StationController@qrPage');

// --- البحث ---
$router->get('/search',           'SearchController@index');
$router->post('/search',          'SearchController@search');

// --- الخريطة ---
$router->get('/map',              'MapController@index');

// --- الإشعارات ---
$router->get('/notifications',    'NotificationController@index', [AuthMiddleware::class]);
$router->post('/notifications/read/{id}', 'NotificationController@markRead', [AuthMiddleware::class]);

// --- التقييمات والتعليقات ---
$router->get('/feedback',         'FeedbackController@index');
$router->post('/feedback',        'FeedbackController@store', [AuthMiddleware::class]);
$router->get('/feedback/route/{id}', 'FeedbackController@byRoute');

// --- البلاغات ---
$router->get('/report',           'ReportController@form');
$router->post('/report',          'ReportController@submit');
$router->get('/reports/my',       'ReportController@myReports', [AuthMiddleware::class]);

// --- الإحصائيات العامة ---
$router->get('/stats',            'StatsController@index');

// ============================================================
// مسارات API
// ============================================================
$router->get('/api/routes',                    'ApiController@routes');
$router->get('/api/routes/{id}',               'ApiController@route');
$router->get('/api/stations',                  'ApiController@stations');
$router->get('/api/stations/{id}',             'ApiController@station');
$router->get('/api/stations/{id}/arrivals',    'ApiController@arrivals');
$router->get('/api/search',                    'ApiController@search');
$router->get('/api/vehicles',                  'ApiController@vehicles');
$router->get('/api/alerts',                    'ApiController@alerts');
$router->post('/api/reports',                  'ApiController@submitReport');
$router->post('/api/feedback',                 'ApiController@submitFeedback');
$router->get('/api/stats',                     'ApiController@stats');
$router->get('/api/transfers/{stationId}',     'ApiController@transfers');
$router->get('/api/qr/{token}',                'ApiController@qrStation');
$router->get('/api/routes/{id}/path',          'ApiController@routePath');
$router->get('/api/heatmap',                   'ApiController@heatmap');

// ============================================================
// مسارات لوحة التحكم (Admin)
// الصلاحيات: super_admin(1), operator(2), moderator(4), data_manager(5)
// ============================================================

// لوحة التحكم والإحصائيات — كل الأدوار الإدارية
$router->get('/admin',                         'Admin\DashboardController@index',   [AdminMiddleware::class]);
$router->get('/admin/dashboard',               'Admin\DashboardController@index',   [AdminMiddleware::class]);
$router->get('/admin/stats',                   'Admin\DashboardController@stats',   [AdminMiddleware::class]);
$router->get('/admin/analytics',               'Admin\DashboardController@analytics',[AdminMiddleware::class]);

// إدارة الخطوط — مشغّل النظام فقط [1,2]
$router->get('/admin/routes',                  'Admin\RouteController@index',       [OperatorMiddleware::class]);
$router->get('/admin/routes/create',           'Admin\RouteController@create',      [OperatorMiddleware::class]);
$router->post('/admin/routes/store',           'Admin\RouteController@store',       [OperatorMiddleware::class]);
$router->get('/admin/routes/{id}/edit',        'Admin\RouteController@edit',        [OperatorMiddleware::class]);
$router->post('/admin/routes/{id}/update',     'Admin\RouteController@update',      [OperatorMiddleware::class]);
$router->post('/admin/routes/{id}/delete',     'Admin\RouteController@delete',      [SuperAdminMiddleware::class]);
$router->post('/admin/routes/{id}/status',     'Admin\RouteController@updateStatus',[OperatorMiddleware::class]);

// إدارة المحطات — مشغّل النظام فقط [1,2]
$router->get('/admin/stations',                'Admin\StationController@index',     [OperatorMiddleware::class]);
$router->get('/admin/stations/create',         'Admin\StationController@create',    [OperatorMiddleware::class]);
$router->post('/admin/stations/store',         'Admin\StationController@store',     [OperatorMiddleware::class]);
$router->get('/admin/stations/{id}/edit',      'Admin\StationController@edit',      [OperatorMiddleware::class]);
$router->post('/admin/stations/{id}/update',   'Admin\StationController@update',    [OperatorMiddleware::class]);
$router->post('/admin/stations/{id}/delete',   'Admin\StationController@delete',    [SuperAdminMiddleware::class]);
$router->get('/admin/stations/{id}/qr',        'Admin\StationController@generateQr',[OperatorMiddleware::class]);
$router->get('/admin/stations/{id}/qr/print',  'Admin\StationController@printQr',   [OperatorMiddleware::class]);

// إدارة المركبات — مشغّل النظام فقط [1,2]
$router->get('/admin/vehicles',                'Admin\VehicleController@index',     [OperatorMiddleware::class]);
$router->get('/admin/vehicles/create',         'Admin\VehicleController@create',    [OperatorMiddleware::class]);
$router->post('/admin/vehicles/store',         'Admin\VehicleController@store',     [OperatorMiddleware::class]);
$router->get('/admin/vehicles/{id}/edit',      'Admin\VehicleController@edit',      [OperatorMiddleware::class]);
$router->post('/admin/vehicles/{id}/update',   'Admin\VehicleController@update',    [OperatorMiddleware::class]);
$router->post('/admin/vehicles/{id}/delete',   'Admin\VehicleController@delete',    [SuperAdminMiddleware::class]);

// إدارة الجداول الزمنية — مشغّل النظام فقط [1,2]
$router->get('/admin/schedules',               'Admin\ScheduleController@index',    [OperatorMiddleware::class]);
$router->get('/admin/schedules/create',        'Admin\ScheduleController@create',   [OperatorMiddleware::class]);
$router->post('/admin/schedules/store',        'Admin\ScheduleController@store',    [OperatorMiddleware::class]);
$router->get('/admin/schedules/{id}/edit',     'Admin\ScheduleController@edit',     [OperatorMiddleware::class]);
$router->post('/admin/schedules/{id}/update',  'Admin\ScheduleController@update',   [OperatorMiddleware::class]);
$router->post('/admin/schedules/{id}/delete',  'Admin\ScheduleController@delete',   [SuperAdminMiddleware::class]);

// إدارة المستخدمين — مدير النظام فقط [1]
$router->get('/admin/users',                   'Admin\UserController@index',        [SuperAdminMiddleware::class]);
$router->get('/admin/users/{id}/edit',         'Admin\UserController@edit',         [SuperAdminMiddleware::class]);
$router->post('/admin/users/{id}/update',      'Admin\UserController@update',       [SuperAdminMiddleware::class]);
$router->post('/admin/users/{id}/delete',      'Admin\UserController@delete',       [SuperAdminMiddleware::class]);
$router->post('/admin/users/{id}/toggle',      'Admin\UserController@toggle',       [SuperAdminMiddleware::class]);

// إدارة البلاغات — كل الأدوار الإدارية [1,2,4,5]
$router->get('/admin/reports',                 'Admin\ReportController@index',      [AdminMiddleware::class]);
$router->get('/admin/reports/{id}',            'Admin\ReportController@show',       [AdminMiddleware::class]);
$router->post('/admin/reports/{id}/update',    'Admin\ReportController@update',     [AdminMiddleware::class]);

// إدارة التقييمات — مشرف المحتوى [1,4]
$router->get('/admin/feedback',                'Admin\FeedbackController@index',    [ModeratorMiddleware::class]);
$router->post('/admin/feedback/{id}/approve',  'Admin\FeedbackController@approve',  [ModeratorMiddleware::class]);
$router->post('/admin/feedback/{id}/reject',   'Admin\FeedbackController@reject',   [ModeratorMiddleware::class]);
$router->post('/admin/feedback/{id}/delete',   'Admin\FeedbackController@delete',   [SuperAdminMiddleware::class]);

// إدارة التنبيهات — مشغّل النظام [1,2]
$router->get('/admin/alerts',                  'Admin\AlertController@index',       [OperatorMiddleware::class]);
$router->get('/admin/alerts/create',           'Admin\AlertController@create',      [OperatorMiddleware::class]);
$router->post('/admin/alerts/store',           'Admin\AlertController@store',       [OperatorMiddleware::class]);
$router->get('/admin/alerts/{id}/edit',        'Admin\AlertController@edit',        [OperatorMiddleware::class]);
$router->post('/admin/alerts/{id}/update',     'Admin\AlertController@update',      [OperatorMiddleware::class]);
$router->post('/admin/alerts/{id}/delete',     'Admin\AlertController@delete',      [SuperAdminMiddleware::class]);
$router->post('/admin/alerts/{id}/toggle',     'Admin\AlertController@toggle',      [OperatorMiddleware::class]);

// إدارة الإشعارات — مشغّل النظام [1,2]
$router->get('/admin/notifications',                    'Admin\NotificationController@index',  [OperatorMiddleware::class]);
$router->get('/admin/notifications/create',             'Admin\NotificationController@create', [OperatorMiddleware::class]);
$router->post('/admin/notifications/store',             'Admin\NotificationController@store',  [OperatorMiddleware::class]);
$router->get('/admin/notifications/{id}/edit',          'Admin\NotificationController@edit',   [OperatorMiddleware::class]);
$router->post('/admin/notifications/{id}/update',       'Admin\NotificationController@update', [OperatorMiddleware::class]);
$router->post('/admin/notifications/{id}/delete',       'Admin\NotificationController@delete', [SuperAdminMiddleware::class]);

// استيراد البيانات — مدير البيانات [1,5]
$router->get('/admin/data',                    'Admin\DataController@index',        [DataManagerMiddleware::class]);
$router->post('/admin/data/import',            'Admin\DataController@import',       [DataManagerMiddleware::class]);
$router->get('/admin/data/logs',               'Admin\DataController@logs',         [DataManagerMiddleware::class]);
$router->get('/admin/data/validate',           'Admin\DataController@validate',     [DataManagerMiddleware::class]);

// الإعدادات — مدير النظام فقط [1]
$router->get('/admin/settings',                'Admin\SettingsController@index',    [SuperAdminMiddleware::class]);
$router->post('/admin/settings',               'Admin\SettingsController@update',   [SuperAdminMiddleware::class]);
$router->get('/admin/settings/languages',      'Admin\SettingsController@languages',[SuperAdminMiddleware::class]);

// سجلات التدقيق — مدير النظام [1] ومدير البيانات [5]
$router->get('/admin/audit-logs',              'Admin\DashboardController@auditLogs',[DataManagerMiddleware::class]);

// API للمسؤول
$router->post('/api/admin/import',             'ApiController@adminImport',         [DataManagerMiddleware::class]);
$router->post('/api/admin/notifications',      'ApiController@adminNotify',         [OperatorMiddleware::class]);
$router->get('/api/admin/stats',               'ApiController@adminStats',          [AdminMiddleware::class]);

// تنفيذ التوجيه
$router->dispatch();
