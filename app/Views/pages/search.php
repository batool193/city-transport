<?php $pageTitle = 'نتائج البحث'; ?>

<div class="container py-4">
    <!-- Search Bar -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body py-3">
            <form method="GET" action="<?= BASE_URL ?>/search">
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <div class="input-group input-group-lg">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" name="q" class="form-control"
                                   placeholder="ابحث عن خط أو محطة..."
                                   value="<?= htmlspecialchars($query ?? '') ?>"
                                   autofocus>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="type" class="form-select form-select-lg">
                            <option value="all" <?= ($searchType ?? 'all') === 'all' ? 'selected' : '' ?>>كل النتائج</option>
                            <option value="routes" <?= ($searchType ?? '') === 'routes' ? 'selected' : '' ?>>الخطوط فقط</option>
                            <option value="stations" <?= ($searchType ?? '') === 'stations' ? 'selected' : '' ?>>المحطات فقط</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary btn-lg w-100">بحث</button>
                    </div>
                    <div class="col-md-2">
                        <?php if (!empty($query)): ?>
                        <a href="<?= BASE_URL ?>/search" class="btn btn-outline-secondary btn-lg w-100">مسح</a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php if (empty($query)): ?>
    <!-- Empty State - Show suggestions -->
    <div class="text-center py-5">
        <i class="fas fa-search fa-4x text-muted mb-3 d-block opacity-50"></i>
        <h5 class="text-muted">ابحث عن خط أو محطة</h5>
        <p class="text-muted small">يمكنك البحث بالاسم أو الرمز</p>
    </div>

    <!-- Quick Navigation -->
    <div class="row g-3 mt-2">
        <div class="col-md-6">
            <a href="<?= BASE_URL ?>/routes" class="card border-0 shadow-sm text-decoration-none h-100">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div style="width:45px;height:45px;border-radius:10px;background:#eff6ff;display:flex;align-items:center;justify-content:center">
                        <i class="fas fa-route text-primary fa-lg"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-dark">استعراض الخطوط</div>
                        <small class="text-muted">عرض جميع خطوط النقل</small>
                    </div>
                    <i class="fas fa-arrow-left text-muted ms-auto"></i>
                </div>
            </a>
        </div>
        <div class="col-md-6">
            <a href="<?= BASE_URL ?>/stations" class="card border-0 shadow-sm text-decoration-none h-100">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div style="width:45px;height:45px;border-radius:10px;background:#f0fdf4;display:flex;align-items:center;justify-content:center">
                        <i class="fas fa-map-marker-alt text-success fa-lg"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-dark">استعراض المحطات</div>
                        <small class="text-muted">عرض جميع محطات المدينة</small>
                    </div>
                    <i class="fas fa-arrow-left text-muted ms-auto"></i>
                </div>
            </a>
        </div>
    </div>

    <?php else: ?>
    <!-- Results -->
    <?php $totalResults = count($results['routes'] ?? []) + count($results['stations'] ?? []); ?>
    <p class="text-muted mb-4">
        <i class="fas fa-info-circle me-1"></i>
        <?= $totalResults ?> نتيجة للبحث عن:
        <strong>"<?= htmlspecialchars($query) ?>"</strong>
    </p>

    <?php if ($totalResults === 0): ?>
    <div class="text-center py-5">
        <i class="fas fa-search fa-4x text-muted mb-3 d-block opacity-50"></i>
        <h5 class="text-muted">لا توجد نتائج</h5>
        <p class="text-muted small">جرّب كلمات بحث مختلفة</p>
    </div>
    <?php else: ?>

    <!-- Routes Results -->
    <?php if (!empty($results['routes'])): ?>
    <div class="mb-5">
        <h5 class="fw-bold mb-3">
            <i class="fas fa-route text-primary me-2"></i>
            الخطوط (<?= count($results['routes']) ?>)
        </h5>
        <div class="row g-3">
            <?php foreach ($results['routes'] as $route): ?>
            <div class="col-lg-4 col-md-6">
                <a href="<?= BASE_URL ?>/routes/<?= $route['id'] ?>" class="text-decoration-none">
                    <div class="route-card h-100">
                        <div class="route-card-header">
                            <div class="route-code-large"
                                 style="background:<?= htmlspecialchars($route['color_hex'] ?? '#1565C0') ?>;color:<?= htmlspecialchars($route['text_color_hex'] ?? '#fff') ?>">
                                <?= htmlspecialchars($route['code']) ?>
                            </div>
                            <div class="<?= 'status-' . ($route['status'] ?? 'inactive') ?> status-badge">
                                <?= ['active'=>'نشط','suspended'=>'معلق','maintenance'=>'صيانة','inactive'=>'متوقف'][$route['status']] ?? $route['status'] ?>
                            </div>
                        </div>
                        <div class="route-card-body">
                            <div class="fw-bold text-dark"><?= htmlspecialchars($route['name_ar']) ?></div>
                            <div class="text-muted small"><?= htmlspecialchars($route['name_en'] ?? '') ?></div>
                        </div>
                        <div class="route-card-footer">
                            <?php if ($route['frequency_minutes']): ?>
                            <span class="small text-muted">
                                <i class="fas fa-clock me-1"></i>كل <?= $route['frequency_minutes'] ?> دق.
                            </span>
                            <?php endif; ?>
                            <?php if ($route['stations_count']): ?>
                            <span class="small text-muted">
                                <i class="fas fa-map-marker-alt me-1"></i><?= $route['stations_count'] ?> محطة
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Stations Results -->
    <?php if (!empty($results['stations'])): ?>
    <div class="mb-4">
        <h5 class="fw-bold mb-3">
            <i class="fas fa-map-marker-alt text-success me-2"></i>
            المحطات (<?= count($results['stations']) ?>)
        </h5>
        <div class="row g-3">
            <?php foreach ($results['stations'] as $st): ?>
            <div class="col-lg-4 col-md-6">
                <a href="<?= BASE_URL ?>/stations/<?= $st['id'] ?>" class="text-decoration-none">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-start gap-3">
                                <div style="width:40px;height:40px;border-radius:50%;background:#1565C0;color:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($st['name_ar']) ?></div>
                                    <div class="text-muted small"><?= htmlspecialchars($st['name_en'] ?? '') ?></div>
                                    <div class="mt-1">
                                        <span class="badge bg-light text-dark border"><?= htmlspecialchars($st['code']) ?></span>
                                        <?php if ($st['zone']): ?>
                                        <span class="badge bg-light text-muted border ms-1"><?= htmlspecialchars($st['zone']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-top-0 pt-0">
                            <div class="d-flex justify-content-between">
                                <small class="text-muted"><i class="fas fa-route me-1"></i><?= $st['routes_count'] ?? 0 ?> خط</small>
                                <?php if ($st['qr_token']): ?>
                                <small class="text-success"><i class="fas fa-qrcode me-1"></i>QR متاح</small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <?php endif; // end totalResults > 0 ?>
    <?php endif; // end query ?>
</div>
