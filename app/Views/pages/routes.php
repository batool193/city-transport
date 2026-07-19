<?php $pageTitle = 'الخطوط'; ?>

<div class="container py-4">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-black mb-1">
                <i class="fas fa-route text-primary me-2"></i>
                الخطوط المتاحة
            </h2>
            <p class="text-muted mb-0">جميع خطوط النقل العام في مدينة حمص</p>
        </div>
        <a href="<?= BASE_URL ?>/map" class="btn btn-outline-primary">
            <i class="fas fa-map me-1"></i>عرض على الخريطة
        </a>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body py-3">
            <form method="GET" action="<?= BASE_URL ?>/routes" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">بحث</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" name="q" class="form-control"
                               placeholder="اسم الخط أو رمزه..."
                               value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">النوع</label>
                    <select name="type" class="form-select">
                        <option value="">الكل</option>
                        <?php foreach (['bus'=>'باص','minibus'=>'سرفيس','metro'=>'مترو','tram'=>'ترامواي','shared_taxi'=>'سيارة أجرة'] as $val => $label): ?>
                        <option value="<?= $val ?>" <?= ($_GET['type'] ?? '') === $val ? 'selected' : '' ?>>
                            <?= $label ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">الحالة</label>
                    <select name="status" class="form-select">
                        <option value="">الكل</option>
                        <?php foreach (['active'=>'نشط','suspended'=>'معلق','maintenance'=>'صيانة','inactive'=>'متوقف'] as $val => $label): ?>
                        <option value="<?= $val ?>" <?= ($_GET['status'] ?? '') === $val ? 'selected' : '' ?>>
                            <?= $label ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">الترتيب</label>
                    <select name="sort" class="form-select">
                        <option value="code" <?= ($_GET['sort'] ?? 'code') === 'code' ? 'selected' : '' ?>>الرمز</option>
                        <option value="rating" <?= ($_GET['sort'] ?? '') === 'rating' ? 'selected' : '' ?>>التقييم</option>
                        <option value="stations" <?= ($_GET['sort'] ?? '') === 'stations' ? 'selected' : '' ?>>عدد المحطات</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-1"></i>تصفية
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Stats Bar -->
    <div class="d-flex gap-3 mb-3 flex-wrap">
        <span class="badge bg-success py-2 px-3">
            <i class="fas fa-circle me-1" style="font-size:0.5rem"></i>
            <?= $routeCounts['active'] ?? 0 ?> نشط
        </span>
        <span class="badge bg-warning text-dark py-2 px-3">
            <i class="fas fa-pause me-1"></i>
            <?= $routeCounts['suspended'] ?? 0 ?> معلق
        </span>
        <span class="badge bg-info text-dark py-2 px-3">
            <i class="fas fa-wrench me-1"></i>
            <?= $routeCounts['maintenance'] ?? 0 ?> صيانة
        </span>
        <span class="badge bg-secondary py-2 px-3">
            <?= count($routes) ?> إجمالي
        </span>
    </div>

    <!-- Routes Grid -->
    <?php if (empty($routes)): ?>
    <div class="text-center py-5">
        <i class="fas fa-route fa-4x text-muted mb-3 d-block"></i>
        <h5 class="text-muted">لا توجد خطوط مطابقة</h5>
        <a href="<?= BASE_URL ?>/routes" class="btn btn-outline-primary mt-2">عرض الكل</a>
    </div>
    <?php else: ?>
    <div class="row g-3">
        <?php foreach ($routes as $route): ?>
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
                                <small class="text-muted"><?= number_format($route['avg_rating'], 1) ?></small>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="route-card-body">
                        <div class="fw-bold text-dark mb-1"><?= htmlspecialchars($route['name_ar']) ?></div>
                        <div class="text-muted small"><?= htmlspecialchars($route['name_en'] ?? '') ?></div>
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
    <?php endif; ?>
</div>
