<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= $this->generateCsrf() ?>">
    <title><?= $pageTitle ?? 'لوحة التحكم' ?> — إدارة خطوط النقل</title>

    <!-- Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts - Cairo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Admin CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
    <?php if (isset($extraCss)): ?>
        <?php foreach ((array)$extraCss as $css): ?>
        <link rel="stylesheet" href="<?= $css ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body class="admin-body">

<!-- Sidebar Overlay (mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="admin-wrapper">

    <!-- ===== Sidebar ===== -->
    <aside class="admin-sidebar" id="adminSidebar">

        <!-- Brand -->
        <a href="<?= BASE_URL ?>/admin" class="sidebar-brand">
            <div class="brand-icon"><i class="fas fa-bus-alt"></i></div>
            <div>
                <div class="brand-text">إدارة خطوط النقل</div>
                <div class="brand-sub">City Transport Admin</div>
            </div>
        </a>

        <!-- Navigation -->
        <nav class="sidebar-nav">

            <div class="sidebar-section">الرئيسية</div>
            <a href="<?= BASE_URL ?>/admin" class="sidebar-item <?= $activeMenu === 'dashboard' ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt nav-icon"></i>
                <span>لوحة التحكم</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/analytics" class="sidebar-item <?= $activeMenu === 'analytics' ? 'active' : '' ?>">
                <i class="fas fa-chart-bar nav-icon"></i>
                <span>الإحصائيات والتحليل</span>
            </a>

            <?php if (\App\Core\Auth::isOperator()): ?>
            <div class="sidebar-section">إدارة الشبكة</div>
            <a href="<?= BASE_URL ?>/admin/routes" class="sidebar-item <?= $activeMenu === 'routes' ? 'active' : '' ?>">
                <i class="fas fa-route nav-icon"></i>
                <span>الخطوط</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/stations" class="sidebar-item <?= $activeMenu === 'stations' ? 'active' : '' ?>">
                <i class="fas fa-map-marker-alt nav-icon"></i>
                <span>المحطات</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/vehicles" class="sidebar-item <?= $activeMenu === 'vehicles' ? 'active' : '' ?>">
                <i class="fas fa-bus nav-icon"></i>
                <span>المركبات</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/schedules" class="sidebar-item <?= $activeMenu === 'schedules' ? 'active' : '' ?>">
                <i class="fas fa-clock nav-icon"></i>
                <span>الجداول الزمنية</span>
            </a>
            <?php endif; ?>

            <div class="sidebar-section">الخدمة والتواصل</div>
            <?php if (\App\Core\Auth::isOperator()): ?>
            <a href="<?= BASE_URL ?>/admin/alerts" class="sidebar-item <?= $activeMenu === 'alerts' ? 'active' : '' ?>">
                <i class="fas fa-exclamation-triangle nav-icon"></i>
                <span>تنبيهات الخدمة</span>
                <?php
                $pendingAlerts = 0;
                try {
                    $pendingAlerts = \App\Core\Database::getInstance()->count('SELECT COUNT(*) FROM service_alerts WHERE is_active = 1');
                } catch(\Throwable $e) {}
                if ($pendingAlerts > 0): ?>
                <span class="nav-badge"><?= $pendingAlerts ?></span>
                <?php endif; ?>
            </a>
            <?php endif; ?>
            <a href="<?= BASE_URL ?>/admin/reports" class="sidebar-item <?= $activeMenu === 'reports' ? 'active' : '' ?>">
                <i class="fas fa-flag nav-icon"></i>
                <span>البلاغات</span>
                <?php
                $openReports = 0;
                try {
                    $openReports = \App\Core\Database::getInstance()->count('SELECT COUNT(*) FROM issue_reports WHERE status IN ("new","under_review")');
                } catch(\Throwable $e) {}
                if ($openReports > 0): ?>
                <span class="nav-badge"><?= $openReports ?></span>
                <?php endif; ?>
            </a>
            <?php if (\App\Core\Auth::isModerator()): ?>
            <a href="<?= BASE_URL ?>/admin/feedback" class="sidebar-item <?= $activeMenu === 'feedback' ? 'active' : '' ?>">
                <i class="fas fa-star nav-icon"></i>
                <span>التقييمات والآراء</span>
                <?php
                $pendingFb = 0;
                try {
                    $pendingFb = \App\Core\Database::getInstance()->count('SELECT COUNT(*) FROM feedback WHERE status = "pending"');
                } catch(\Throwable $e) {}
                if ($pendingFb > 0): ?>
                <span class="nav-badge"><?= $pendingFb ?></span>
                <?php endif; ?>
            </a>
            <?php endif; ?>
            <?php if (\App\Core\Auth::isOperator()): ?>
            <a href="<?= BASE_URL ?>/admin/notifications" class="sidebar-item <?= $activeMenu === 'notifications' ? 'active' : '' ?>">
                <i class="fas fa-bell nav-icon"></i>
                <span>الإشعارات</span>
            </a>
            <?php endif; ?>

            <div class="sidebar-section">المستخدمون والبيانات</div>
            <?php if (\App\Core\Auth::isSuperAdmin()): ?>
            <a href="<?= BASE_URL ?>/admin/users" class="sidebar-item <?= $activeMenu === 'users' ? 'active' : '' ?>">
                <i class="fas fa-users nav-icon"></i>
                <span>المستخدمون</span>
            </a>
            <?php endif; ?>
            <?php if (\App\Core\Auth::isDataManager()): ?>
            <a href="<?= BASE_URL ?>/admin/data" class="sidebar-item <?= $activeMenu === 'data' ? 'active' : '' ?>">
                <i class="fas fa-database nav-icon"></i>
                <span>استيراد البيانات</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/audit-logs" class="sidebar-item <?= $activeMenu === 'audit' ? 'active' : '' ?>">
                <i class="fas fa-history nav-icon"></i>
                <span>سجل الأحداث</span>
            </a>
            <?php endif; ?>

            <?php if (\App\Core\Auth::isSuperAdmin()): ?>
            <div class="sidebar-section">الإعدادات</div>
            <a href="<?= BASE_URL ?>/admin/settings" class="sidebar-item <?= $activeMenu === 'settings' ? 'active' : '' ?>">
                <i class="fas fa-cog nav-icon"></i>
                <span>إعدادات النظام</span>
            </a>
            <?php endif; ?>

            <div class="sidebar-section">روابط سريعة</div>
            <a href="<?= BASE_URL ?>/" class="sidebar-item" target="_blank">
                <i class="fas fa-external-link-alt nav-icon"></i>
                <span>الموقع العام</span>
            </a>
            <a href="<?= BASE_URL ?>/map" class="sidebar-item" target="_blank">
                <i class="fas fa-map nav-icon"></i>
                <span>الخريطة التفاعلية</span>
            </a>
        </nav>

        <!-- User info -->
        <div class="sidebar-user">
            <div class="user-avatar"><?= mb_substr(\App\Core\Auth::name() ?? 'A', 0, 1) ?></div>
            <div>
                <div class="user-name"><?= htmlspecialchars(\App\Core\Auth::name() ?? '') ?></div>
                <?php $roleNames = [1=>'مدير النظام',2=>'مشغّل النظام',3=>'مستخدم',4=>'مشرف محتوى',5=>'مدير بيانات']; ?>
                <div class="user-role"><?= $roleNames[\App\Core\Auth::role()] ?? 'مستخدم' ?></div>
            </div>
            <form action="<?= BASE_URL ?>/auth/logout" method="post" style="margin:0">
                <input type="hidden" name="ct_csrf_token" value="<?= $this->generateCsrf() ?>">
                <button type="submit" class="btn-logout" title="تسجيل الخروج">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </aside>

    <!-- ===== Main Content ===== -->
    <div class="admin-main">

        <!-- Topbar -->
        <header class="admin-topbar">
            <button class="topbar-toggle" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Breadcrumb -->
            <nav class="topbar-breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/admin">لوحة التحكم</a></li>
                    <?php if (isset($breadcrumbs)): ?>
                        <?php foreach ($breadcrumbs as $bc): ?>
                        <?php if (isset($bc['url'])): ?>
                        <li class="breadcrumb-item"><a href="<?= $bc['url'] ?>"><?= htmlspecialchars($bc['label']) ?></a></li>
                        <?php else: ?>
                        <li class="breadcrumb-item active"><?= htmlspecialchars($bc['label']) ?></li>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ol>
            </nav>

            <!-- Actions -->
            <div class="topbar-actions">
                <!-- Notifications Dropdown -->
                <?php
                $unreadNotifs = 0;
                $latestNotifs = [];
                try {
                    $unreadNotifs  = \App\Core\Database::getInstance()->count('SELECT COUNT(*) FROM notifications WHERE is_published = 1');
                    $latestNotifs  = \App\Core\Database::getInstance()->fetchAll('SELECT * FROM notifications WHERE is_published = 1 ORDER BY created_at DESC LIMIT 5');
                } catch(\Throwable $e) {}
                ?>
                <div class="dropdown">
                    <button class="topbar-btn dropdown-toggle" data-bs-toggle="dropdown"
                            data-bs-auto-close="outside" title="الإشعارات" id="notifBtn"
                            style="position:relative">
                        <i class="fas fa-bell"></i>
                        <?php if ($unreadNotifs > 0): ?>
                        <span class="badge-dot"></span>
                        <?php endif; ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" style="min-width:320px;max-width:360px">
                        <li class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
                            <strong style="font-size:0.9rem">الإشعارات</strong>
                            <?php if ($unreadNotifs > 0): ?>
                            <span class="badge bg-danger"><?= $unreadNotifs ?></span>
                            <?php endif; ?>
                        </li>
                        <?php if (empty($latestNotifs)): ?>
                        <li class="text-center text-muted py-3 small">لا توجد إشعارات</li>
                        <?php else: ?>
                            <?php foreach ($latestNotifs as $n): ?>
                            <?php
                            $iconClass = match($n['type'] ?? 'info') {
                                'warning' => 'text-warning fa-exclamation-triangle',
                                'alert'   => 'text-danger fa-bell',
                                'success' => 'text-success fa-check-circle',
                                default   => 'text-primary fa-info-circle',
                            };
                            ?>
                            <li>
                                <div class="dropdown-item d-flex gap-2 align-items-start py-2"
                                     style="white-space:normal;font-size:0.82rem;cursor:default">
                                    <i class="fas <?= $iconClass ?> mt-1 flex-shrink-0"></i>
                                    <div>
                                        <div class="fw-bold"><?= htmlspecialchars($n['title_ar']) ?></div>
                                        <div class="text-muted" style="font-size:0.75rem">
                                            <?= htmlspecialchars(mb_substr($n['message_ar'], 0, 60)) ?>...
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <li class="border-top">
                            <a class="dropdown-item text-center text-primary py-2" style="font-size:0.82rem"
                               href="<?= BASE_URL ?>/admin/notifications">
                                عرض كل الإشعارات
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Quick add -->
                <div class="dropdown">
                    <button class="topbar-btn dropdown-toggle" data-bs-toggle="dropdown" title="إضافة سريعة">
                        <i class="fas fa-plus"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/routes/create">
                            <i class="fas fa-route me-2 text-primary"></i>خط جديد
                        </a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/stations/create">
                            <i class="fas fa-map-marker-alt me-2 text-success"></i>محطة جديدة
                        </a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/vehicles/create">
                            <i class="fas fa-bus me-2 text-warning"></i>مركبة جديدة
                        </a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/alerts/create">
                            <i class="fas fa-exclamation-triangle me-2 text-danger"></i>تنبيه جديد
                        </a></li>
                    </ul>
                </div>

                <!-- User dropdown -->
                <div class="dropdown">
                    <button class="topbar-user-btn dropdown-toggle" data-bs-toggle="dropdown">
                        <div class="t-avatar"><?= mb_substr(\App\Core\Auth::name() ?? 'A', 0, 1) ?></div>
                        <span class="t-name d-none d-md-inline"><?= htmlspecialchars(\App\Core\Auth::name() ?? '') ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/profile">
                            <i class="fas fa-user me-2"></i>الملف الشخصي
                        </a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/settings">
                            <i class="fas fa-cog me-2"></i>الإعدادات
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="<?= BASE_URL ?>/auth/logout" method="post">
                                <input type="hidden" name="ct_csrf_token" value="<?= $this->generateCsrf() ?>">
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fas fa-sign-out-alt me-2"></i>تسجيل الخروج
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Flash Messages -->
        <div class="px-3 pt-2">
            <?php foreach ($_SESSION['flash'] ?? [] as $msg): ?>
            <div class="alert alert-<?= $msg['type'] === 'error' ? 'danger' : ($msg['type'] === 'success' ? 'success' : 'info') ?> alert-dismissible fade show" role="alert">
                <i class="fas fa-<?= $msg['type'] === 'success' ? 'check-circle' : ($msg['type'] === 'error' ? 'times-circle' : 'info-circle') ?> me-2"></i>
                <?= htmlspecialchars($msg['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endforeach; unset($_SESSION['flash']); ?>
        </div>

        <!-- Page Content -->
        <main class="admin-content">
            <?= $content ?>
        </main>

        <!-- Footer -->
        <footer class="text-center py-3 text-muted" style="font-size:0.75rem; border-top:1px solid #edf2f7; background:#fff">
            خطوط وسائل النقل في المدينة &mdash; نظام الإدارة &copy; <?= date('Y') ?>
            <span class="mx-2">|</span>
            <a href="<?= BASE_URL ?>/" class="text-muted">الموقع العام</a>
        </footer>

    </div><!-- /admin-main -->
</div><!-- /admin-wrapper -->

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const BASE_URL = '<?= BASE_URL ?>';

// Sidebar toggle (mobile)
document.getElementById('sidebarToggle').addEventListener('click', function() {
    document.getElementById('adminSidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('show');
});
document.getElementById('sidebarOverlay').addEventListener('click', function() {
    document.getElementById('adminSidebar').classList.remove('open');
    this.classList.remove('show');
});

// Auto-dismiss alerts
setTimeout(() => {
    document.querySelectorAll('.alert.fade.show').forEach(el => {
        bootstrap.Alert.getOrCreateInstance(el)?.close();
    });
}, 5000);

// Table filter helper
function filterTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    if (!input || !table) return;
    input.addEventListener('input', function() {
        const q = this.value.toLowerCase();
        table.querySelectorAll('tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });
}

// Confirm delete helper
document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', function(e) {
        if (!confirm(this.dataset.confirm || 'هل أنت متأكد؟')) {
            e.preventDefault();
        }
    });
});

// Color preview
document.querySelectorAll('input[type="color"]').forEach(input => {
    const preview = document.getElementById(input.id + '_preview');
    if (preview) {
        preview.style.background = input.value;
        input.addEventListener('input', function() {
            preview.style.background = this.value;
        });
    }
});
</script>
<?php if (isset($extraJs)): ?>
    <?php foreach ((array)$extraJs as $js): ?>
    <script src="<?= $js ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>
<?php if (isset($inlineJs)): ?>
<script><?= $inlineJs ?></script>
<?php endif; ?>
</body>
</html>
