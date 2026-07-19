<?php
// جلب متغير الـ CSRF لنماذج الصفحة
$csrfToken = $this->generateCsrf();
$lang = $_SESSION['lang'] ?? 'ar';
?>

<!-- ===== Hero Section ===== -->
<section class="hero-section">
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-7 mb-4 mb-lg-0">
                <h1 class="display-5 fw-black mb-3">
                    <i class="fas fa-bus-alt text-warning me-3"></i>
                    خطوط وسائل النقل في المدينة
                </h1>
                <p class="lead mb-4">
                    اعرف متى يصل باصك القادم بدقة — تتبع جميع الخطوط والمحطات في مدينة حمص بشكل فوري
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= BASE_URL ?>/stations" class="btn btn-warning btn-lg px-4 fw-bold">
                        <i class="fas fa-qrcode me-2"></i>
                        امسح QR محطتك
                    </a>
                    <a href="<?= BASE_URL ?>/map" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-map-marked-alt me-2"></i>
                        الخريطة التفاعلية
                    </a>
                </div>
            </div>
            <div class="col-lg-5 text-center">
                <div class="hero-illustration p-4">
                    <div class="qr-preview-card">
                        <div class="qr-preview-header">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            <span class="fw-bold">الساعة الجديدة</span>
                        </div>
                        <div class="qr-preview-list">
                            <div class="qr-preview-row">
                                <span class="qr-code-mini" style="background:#1565C0;color:#fff">H01</span>
                                <span class="flex-1">غوطة - وعر</span>
                                <span class="qr-eta-mini">3 دق.</span>
                            </div>
                            <div class="qr-preview-row">
                                <span class="qr-code-mini" style="background:#37474F;color:#fff">H07</span>
                                <span class="flex-1">كراج شمالي-جامعة حمص</span>
                                <span class="qr-eta-mini">7 دق.</span>
                            </div>
                            <div class="qr-preview-row">
                                <span class="qr-code-mini" style="background:#880E4F;color:#fff">H08</span>
                                <span class="flex-1">القصور-الساعة القديمة</span>
                                <span class="qr-eta-mini">12 دق.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== إحصائيات سريعة ===== -->
<section class="container">
    <div class="stats-grid">
        <div class="stat-card primary fade-in">
            <div class="stat-number text-primary"><?= $stats['active_routes'] ?></div>
            <div class="stat-label"><i class="fas fa-route me-1"></i> خط نشط</div>
        </div>
        <div class="stat-card success fade-in">
            <div class="stat-number text-success"><?= $stats['stations'] ?></div>
            <div class="stat-label"><i class="fas fa-map-marker-alt me-1"></i> محطة</div>
        </div>
        <div class="stat-card warning fade-in">
            <div class="stat-number" style="color:var(--secondary)">24/7</div>
            <div class="stat-label"><i class="fas fa-clock me-1"></i> خدمة مستمرة</div>
        </div>
        <div class="stat-card info fade-in">
            <div class="stat-number text-info"><?= $stats['alerts'] > 0 ? $stats['alerts'] : '0' ?></div>
            <div class="stat-label"><i class="fas fa-bell me-1"></i> تنبيه نشط</div>
        </div>
    </div>
</section>

<!-- ===== تنبيهات الخدمة ===== -->
<?php if (!empty($alerts)): ?>
<section class="container mt-5">
    <h3 class="section-title mb-3">
        <i class="fas fa-exclamation-triangle text-warning me-2"></i>
        تنبيهات الخدمة
    </h3>
    <div class="row g-3">
        <?php foreach (array_slice($alerts, 0, 3) as $alert): ?>
        <div class="col-md-4">
            <div class="alert alert-<?= $alert['severity'] === 'critical' ? 'danger' : ($alert['severity'] === 'high' ? 'warning' : 'info') ?> mb-0">
                <div class="d-flex align-items-start gap-2">
                    <i class="fas fa-<?= $alert['type'] === 'delay' ? 'clock' : ($alert['type'] === 'accident' ? 'car-crash' : 'exclamation-circle') ?> mt-1"></i>
                    <div>
                        <strong><?= htmlspecialchars($alert['title_ar']) ?></strong>
                        <?php if ($alert['route_code']): ?>
                        <span class="badge bg-dark ms-1"><?= htmlspecialchars($alert['route_code']) ?></span>
                        <?php endif; ?>
                        <?php if ($alert['description_ar']): ?>
                        <p class="mb-0 small mt-1 opacity-75"><?= htmlspecialchars($alert['description_ar']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- ===== الخطوط النشطة ===== -->
<section class="container mt-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h3 class="section-title mb-0">
            <i class="fas fa-route text-primary me-2"></i>
            الخطوط المتاحة
        </h3>
        <a href="<?= BASE_URL ?>/routes" class="btn btn-outline-primary btn-sm">
            عرض الكل <i class="fas fa-arrow-left ms-1"></i>
        </a>
    </div>

    <div class="row g-3">
        <?php foreach (array_slice($routes, 0, 6) as $route): ?>
        <div class="col-lg-4 col-md-6">
            <a href="<?= BASE_URL ?>/routes/<?= $route['id'] ?>" class="text-decoration-none">
                <div class="route-card h-100">
                    <div class="route-card-header">
                        <div class="route-code-large"
                             style="background:<?= htmlspecialchars($route['color_hex'] ?? '#1565C0') ?>;
                                    color:<?= htmlspecialchars($route['text_color_hex'] ?? '#fff') ?>">
                            <?= htmlspecialchars($route['code']) ?>
                        </div>
                        <div class="text-end">
                            <div class="<?= 'status-' . ($route['status'] ?? 'inactive') ?> status-badge">
                                <i class="fas fa-circle" style="font-size:0.5rem"></i>
                                <?php $statusMap = ['active'=>'نشط','suspended'=>'معلق','maintenance'=>'صيانة','inactive'=>'متوقف'];
                                echo $statusMap[$route['status']] ?? $route['status']; ?>
                            </div>
                            <?php if (!empty($route['avg_rating'])): ?>
                            <div class="mt-1">
                                <i class="fas fa-star text-warning" style="font-size:0.75rem"></i>
                                <small class="text-muted"><?= number_format($route['avg_rating'],1) ?></small>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="route-card-body">
                        <div class="fw-bold text-dark mb-1"><?= htmlspecialchars($route['name_ar']) ?></div>
                        <div class="text-muted small"><?= htmlspecialchars($route['name_en']) ?></div>
                    </div>
                    <div class="route-card-footer">
                        <?php if ($route['frequency_minutes']): ?>
                        <span class="small text-muted">
                            <i class="fas fa-clock me-1"></i>
                            كل <?= $route['frequency_minutes'] ?> دقيقة
                        </span>
                        <?php endif; ?>
                        <?php if ($route['stations_count']): ?>
                        <span class="small text-muted">
                            <i class="fas fa-map-marker-alt me-1"></i>
                            <?= $route['stations_count'] ?> محطة
                        </span>
                        <?php endif; ?>
                        <span class="route-type-badge type-<?= $route['type'] ?>">
                            <?= ['bus'=>'باص','minibus'=>'سرفيس','metro'=>'مترو','tram'=>'ترامواي','shared_taxi'=>'سيارة أجرة'][$route['type']] ?? $route['type'] ?>
                        </span>
                    </div>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ===== كيف يعمل النظام؟ ===== -->
<section class="bg-white py-5 mt-5">
    <div class="container">
        <h3 class="text-center mb-5">
            <i class="fas fa-question-circle text-primary me-2"></i>
            كيف تستخدم النظام؟
        </h3>
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="p-3">
                    <div class="step-circle bg-primary text-white mx-auto mb-3">
                        <i class="fas fa-qrcode fa-2x"></i>
                    </div>
                    <h6 class="fw-bold">1. امسح QR الموقف</h6>
                    <p class="text-muted small">وجّه كاميرا هاتفك نحو رمز QR الموجود في محطة الانتظار</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3">
                    <div class="step-circle bg-success text-white mx-auto mb-3">
                        <i class="fas fa-list-alt fa-2x"></i>
                    </div>
                    <h6 class="fw-bold">2. اعرف الوقت الفعلي</h6>
                    <p class="text-muted small">ستظهر قائمة بجميع الباصات القادمة مع وقت الوصول المتوقع</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3">
                    <div class="step-circle bg-warning text-white mx-auto mb-3">
                        <i class="fas fa-map-marked-alt fa-2x"></i>
                    </div>
                    <h6 class="fw-bold">3. خطط مسارك</h6>
                    <p class="text-muted small">استخدم الخريطة والبحث لتخطيط رحلتك بكفاءة</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3">
                    <div class="step-circle bg-info text-white mx-auto mb-3">
                        <i class="fas fa-star fa-2x"></i>
                    </div>
                    <h6 class="fw-bold">4. قيّم الخدمة</h6>
                    <p class="text-muted small">شاركنا تجربتك لتحسين الخدمة لجميع المواطنين</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== أحدث التقييمات ===== -->
<?php if (!empty($feedback)): ?>
<section class="container py-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h3 class="mb-0">
            <i class="fas fa-star text-warning me-2"></i>
            آراء المستخدمين
        </h3>
        <a href="<?= BASE_URL ?>/feedback" class="btn btn-outline-warning btn-sm">عرض الكل</a>
    </div>
    <div class="row g-3">
        <?php foreach (array_slice($feedback, 0, 3) as $fb): ?>
        <div class="col-md-4">
            <div class="feedback-card h-100">
                <div class="d-flex justify-content-between mb-2">
                    <div class="star-rating">
                        <?php for($i=1;$i<=5;$i++): ?>
                        <i class="fas fa-star <?= $i <= ($fb['rating_overall']??0) ? '' : 'star-rating empty' ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <?php if ($fb['route_code']): ?>
                    <span class="badge bg-primary"><?= htmlspecialchars($fb['route_code']) ?></span>
                    <?php endif; ?>
                </div>
                <p class="text-muted small mb-2">
                    "<?= htmlspecialchars(mb_substr($fb['comment'] ?? '', 0, 120)) ?>..."
                </p>
                <div class="text-muted small">
                    <i class="fas fa-user-circle me-1"></i>
                    <?= htmlspecialchars($fb['user_name'] ?? 'مستخدم مجهول') ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<style>
.hero-illustration { max-width: 350px; margin: 0 auto; }
.qr-preview-card {
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 16px; overflow: hidden;
    backdrop-filter: blur(10px);
}
.qr-preview-header {
    background: rgba(255,255,255,0.15);
    padding: 0.75rem 1rem;
    color: #fff; font-weight: 700; font-size: 0.95rem;
}
.qr-preview-list { padding: 0.5rem; }
.qr-preview-row {
    display: flex; align-items: center; gap: 0.75rem;
    padding: 0.6rem 0.75rem; color: #fff;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}
.qr-preview-row:last-child { border-bottom: none; }
.qr-code-mini {
    padding: 3px 10px; border-radius: 8px;
    font-weight: 800; font-size: 0.85rem; min-width: 48px; text-align: center;
}
.qr-eta-mini {
    background: rgba(255,255,255,0.9); color: #1565C0;
    padding: 2px 10px; border-radius: 20px;
    font-weight: 700; font-size: 0.82rem;
}
.flex-1 { flex: 1; font-size: 0.85rem; }
.section-title { font-size: 1.3rem; font-weight: 800; }
.step-circle {
    width: 70px; height: 70px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
}
</style>
