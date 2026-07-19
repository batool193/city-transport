<!DOCTYPE html>
<html lang="<?= $_SESSION['lang'] ?? 'ar' ?>" dir="<?= ($_SESSION['lang'] ?? 'ar') === 'ar' ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="نظام خطوط النقل في مدينة حمص - City Transport Routes Homs">
    <title><?= htmlspecialchars($title ?? APP_NAME_AR) ?> | <?= APP_NAME_AR ?></title>

    <!-- Bootstrap 5 RTL/LTR -->
    <?php if (($_SESSION['lang'] ?? 'ar') === 'ar'): ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <?php else: ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <?php endif; ?>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Leaflet CSS — محلي بدون إنترنت -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/vendor/leaflet/leaflet.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/<?= ($_SESSION['lang'] ?? 'ar') === 'ar' ? 'rtl' : 'ltr' ?>.css">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="<?= ($_SESSION['lang'] ?? 'ar') === 'ar' ? 'rtl-body' : 'ltr-body' ?>">

<!-- ===== شريط التنبيهات العاجلة ===== -->
<?php
$urgentAlerts = $GLOBALS['db_alerts'] ?? [];
if (!empty($urgentAlerts)):
    $critical = array_filter($urgentAlerts, fn($a) => $a['severity'] === 'critical');
    if ($critical): $alert = reset($critical);
?>
<div class="alert-bar alert-bar-critical d-flex align-items-center justify-content-between px-3 py-2">
    <div>
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong><?= htmlspecialchars($alert[($_SESSION['lang']??'ar')==='ar'?'title_ar':'title_en']) ?></strong>
    </div>
    <button type="button" class="btn-close btn-close-white btn-sm" onclick="this.closest('.alert-bar').remove()"></button>
</div>
<?php endif; endif; ?>

<!-- ===== شريط التنقل ===== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <!-- الشعار -->
        <a class="navbar-brand d-flex align-items-center" href="<?= BASE_URL ?>">
            <div class="brand-icon me-2">
                <i class="fas fa-bus text-warning fa-lg"></i>
            </div>
            <div class="brand-text">
                <span class="fw-bold">نقل المدينة</span>
                <small class="d-block" style="font-size:0.65rem;opacity:0.8">City Transport</small>
            </div>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($_SERVER['REQUEST_URI'],'routes') ? 'active' : '' ?>" href="<?= BASE_URL ?>/routes">
                        <i class="fas fa-route me-1"></i> الخطوط
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($_SERVER['REQUEST_URI'],'station') ? 'active' : '' ?>" href="<?= BASE_URL ?>/stations">
                        <i class="fas fa-map-marker-alt me-1"></i> المحطات
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($_SERVER['REQUEST_URI'],'/map') ? 'active' : '' ?>" href="<?= BASE_URL ?>/map">
                        <i class="fas fa-map me-1"></i> الخريطة
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($_SERVER['REQUEST_URI'],'search') ? 'active' : '' ?>" href="<?= BASE_URL ?>/search">
                        <i class="fas fa-search me-1"></i> بحث
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/report">
                        <i class="fas fa-flag me-1"></i> إبلاغ
                    </a>
                </li>
            </ul>

            <!-- أدوات الجانب -->
            <div class="d-flex align-items-center gap-2">
                <!-- تبديل اللغة -->
                <a href="<?= BASE_URL ?>/lang/<?= ($_SESSION['lang']??'ar') === 'ar' ? 'en' : 'ar' ?>"
                   class="btn btn-outline-light btn-sm">
                    <?= ($_SESSION['lang']??'ar') === 'ar' ? 'EN' : 'ع' ?>
                </a>

                <?php if (isset($_SESSION['logged_in'])): ?>
                    <?php if (\App\Core\Auth::isAdmin()): ?>
                    <a href="<?= BASE_URL ?>/admin" class="btn btn-warning btn-sm">
                        <i class="fas fa-cog me-1"></i> الإدارة
                    </a>
                    <?php endif; ?>
                    <div class="dropdown">
                        <button class="btn btn-outline-light btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i>
                            <?= htmlspecialchars($_SESSION['user_name'] ?? 'مستخدم') ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/profile">
                                <i class="fas fa-user me-2"></i> ملفي الشخصي
                            </a></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/notifications">
                                <i class="fas fa-bell me-2"></i> الإشعارات
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="<?= BASE_URL ?>/auth/logout" method="post" style="margin:0">
                                    <input type="hidden" name="ct_csrf_token" value="<?= $csrfToken ?? '' ?>">
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt me-2"></i> تسجيل الخروج
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/auth/login" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-sign-in-alt me-1"></i> دخول
                    </a>
                    <a href="<?= BASE_URL ?>/auth/register" class="btn btn-light btn-sm text-primary fw-bold">
                        <i class="fas fa-user-plus me-1"></i> تسجيل
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- ===== رسائل Flash ===== -->
<?php if (!empty($_SESSION['flash'])): ?>
<div class="container mt-3">
    <?php foreach ($_SESSION['flash'] as $msg): ?>
    <div class="alert alert-<?= $msg['type'] === 'success' ? 'success' : ($msg['type'] === 'error' ? 'danger' : $msg['type']) ?> alert-dismissible fade show">
        <i class="fas fa-<?= $msg['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?> me-2"></i>
        <?= htmlspecialchars($msg['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endforeach; ?>
    <?php unset($_SESSION['flash']); ?>
</div>
<?php endif; ?>

<!-- ===== المحتوى الرئيسي ===== -->
<main class="main-content">
    <?= $content ?>
</main>

<!-- ===== التذييل ===== -->
<footer class="footer bg-dark text-light py-5 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="fw-bold mb-3">
                    <i class="fas fa-bus text-warning me-2"></i>
                    نظام خطوط النقل
                </h5>
                <p class="text-muted small">
                    منصة إلكترونية متكاملة لإدارة وعرض خطوط النقل العام في مدينة حمص،
                    توفر معلومات دقيقة ومحدّثة لتسهيل التنقل اليومي للمواطنين.
                </p>
                <div class="d-flex gap-2 mt-3">
                    <span class="badge bg-primary">PHP</span>
                    <span class="badge bg-success">MySQL</span>
                    <span class="badge bg-info">Leaflet</span>
                    <span class="badge bg-warning text-dark">Bootstrap</span>
                </div>
            </div>
            <div class="col-md-2">
                <h6 class="fw-bold mb-3">روابط سريعة</h6>
                <ul class="list-unstyled">
                    <li><a href="<?= BASE_URL ?>/routes" class="text-muted text-decoration-none footer-link">الخطوط</a></li>
                    <li><a href="<?= BASE_URL ?>/stations" class="text-muted text-decoration-none footer-link">المحطات</a></li>
                    <li><a href="<?= BASE_URL ?>/map" class="text-muted text-decoration-none footer-link">الخريطة</a></li>
                    <li><a href="<?= BASE_URL ?>/search" class="text-muted text-decoration-none footer-link">البحث</a></li>
                </ul>
            </div>
            <div class="col-md-2">
                <h6 class="fw-bold mb-3">المساعدة</h6>
                <ul class="list-unstyled">
                    <li><a href="<?= BASE_URL ?>/feedback" class="text-muted text-decoration-none footer-link">التقييمات</a></li>
                    <li><a href="<?= BASE_URL ?>/report" class="text-muted text-decoration-none footer-link">تقديم بلاغ</a></li>
                    <li><a href="<?= BASE_URL ?>/about" class="text-muted text-decoration-none footer-link">عن المشروع</a></li>
                    <li><a href="<?= BASE_URL ?>/contact" class="text-muted text-decoration-none footer-link">تواصل معنا</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="fw-bold mb-3">معلومات التواصل</h6>
                <div class="d-flex align-items-center mb-2 gap-2 text-muted small">
                    <i class="fas fa-university text-primary"></i>
                    <span>جامعة حمص - المعهد التقاني للحاسوب</span>
                </div>
                <div class="d-flex align-items-center mb-2 gap-2 text-muted small">
                    <i class="fas fa-code-branch text-success"></i>
                    <span>قسم البرمجيات</span>
                </div>
                <div class="d-flex align-items-center mb-2 gap-2 text-muted small">
                    <i class="fas fa-envelope text-warning"></i>
                    <span>info@citytransport.sy</span>
                </div>
                <div class="d-flex align-items-center gap-2 text-muted small">
                    <i class="fas fa-map-marker-alt text-danger"></i>
                    <span>حمص، سوريا</span>
                </div>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <div class="row align-items-center">
            <div class="col-md-6 text-muted small">
                &copy; <?= APP_YEAR ?> <?= APP_NAME_AR ?> - الإصدار <?= APP_VERSION ?>
            </div>
            <div class="col-md-6 text-end text-muted small">
                مشروع تخرج - إعداد: أماني الزيدي | محمد الكبير | ربى بركات | ناديا الباشا
                <br>إشراف: المهندسة ملك شما
            </div>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Leaflet JS — محلي بدون إنترنت -->
<script src="<?= BASE_URL ?>/assets/vendor/leaflet/leaflet.js"></script>
<script src="<?= BASE_URL ?>/assets/js/city-map-layer.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const BASE_URL = '<?= BASE_URL ?>';
    const CURRENT_LANG = '<?= $_SESSION['lang'] ?? 'ar' ?>';
</script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
