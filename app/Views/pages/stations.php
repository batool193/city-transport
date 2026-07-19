<?php $pageTitle = 'المحطات'; ?>

<div class="container py-4">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-black mb-1">
                <i class="fas fa-map-marker-alt text-primary me-2"></i>
                المحطات
            </h2>
            <p class="text-muted mb-0">تصفح جميع محطات مدينة حمص ومعرفة الخطوط المارة بها</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= BASE_URL ?>/map" class="btn btn-outline-primary">
                <i class="fas fa-map me-1"></i>الخريطة
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body py-3">
            <form method="GET" action="<?= BASE_URL ?>/stations" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">بحث</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" name="q" class="form-control"
                               placeholder="اسم المحطة أو الرمز..."
                               value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">المنطقة</label>
                    <select name="zone" class="form-select">
                        <option value="">كل المناطق</option>
                        <?php foreach ($zones as $zone): ?>
                        <option value="<?= htmlspecialchars($zone) ?>" <?= ($_GET['zone'] ?? '') === $zone ? 'selected' : '' ?>>
                            <?= htmlspecialchars($zone) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">نوع المحطة</label>
                    <select name="type" class="form-select">
                        <option value="">الكل</option>
                        <option value="hub" <?= ($_GET['type'] ?? '') === 'hub' ? 'selected' : '' ?>>محطة تحويل</option>
                        <option value="terminal" <?= ($_GET['type'] ?? '') === 'terminal' ? 'selected' : '' ?>>محطة رئيسية</option>
                        <option value="regular" <?= ($_GET['type'] ?? '') === 'regular' ? 'selected' : '' ?>>عادية</option>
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

    <!-- Results count -->
    <p class="text-muted small mb-3">
        <i class="fas fa-info-circle me-1"></i>
        عرض <?= count($stations) ?> محطة
        <?php if (!empty($_GET['q']) || !empty($_GET['zone'])): ?>
        <a href="<?= BASE_URL ?>/stations" class="text-danger ms-2">
            <i class="fas fa-times-circle me-1"></i>إلغاء الفلتر
        </a>
        <?php endif; ?>
    </p>

    <!-- Stations Grid -->
    <?php if (empty($stations)): ?>
    <div class="text-center py-5">
        <i class="fas fa-map-marker-alt fa-4x text-muted mb-3 d-block"></i>
        <h5 class="text-muted">لا توجد محطات مطابقة للبحث</h5>
        <a href="<?= BASE_URL ?>/stations" class="btn btn-outline-primary mt-2">عرض الكل</a>
    </div>
    <?php else: ?>
    <div class="row g-3">
        <?php foreach ($stations as $station): ?>
        <div class="col-lg-4 col-md-6">
            <a href="<?= BASE_URL ?>/stations/<?= $station['id'] ?>" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 station-card position-relative">
                    <?php if ($station['is_transfer_hub']): ?>
                    <span class="position-absolute top-0 start-0 mt-2 ms-2 badge bg-purple">
                        <i class="fas fa-arrows-alt me-1"></i>تحويل
                    </span>
                    <?php elseif ($station['is_terminal']): ?>
                    <span class="position-absolute top-0 start-0 mt-2 ms-2 badge bg-danger">
                        <i class="fas fa-flag-checkered me-1"></i>رئيسية
                    </span>
                    <?php endif; ?>

                    <div class="card-body pt-4">
                        <!-- Station Code -->
                        <div class="d-flex align-items-start gap-3">
                            <div class="station-icon-wrap">
                                <div class="station-dot <?= $station['is_transfer_hub'] ? 'hub' : ($station['is_terminal'] ? 'terminal' : '') ?>">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                            </div>
                            <div class="flex-1">
                                <h6 class="fw-bold text-dark mb-1"><?= htmlspecialchars($station['name_ar']) ?></h6>
                                <p class="text-muted small mb-2"><?= htmlspecialchars($station['name_en'] ?? '') ?></p>
                                <div class="d-flex flex-wrap gap-1 mb-2">
                                    <span class="badge bg-light text-dark border">
                                        <i class="fas fa-hashtag me-1"></i><?= htmlspecialchars($station['code']) ?>
                                    </span>
                                    <?php if ($station['zone']): ?>
                                    <span class="badge bg-light text-muted border">
                                        <i class="fas fa-map me-1"></i><?= htmlspecialchars($station['zone']) ?>
                                    </span>
                                    <?php endif; ?>
                                </div>

                                <!-- Routes passing -->
                                <?php if (!empty($station['routes'])): ?>
                                <div class="d-flex flex-wrap gap-1">
                                    <?php foreach (explode(',', $station['routes']) as $rCode): ?>
                                    <span class="badge" style="background:#1565C0;font-size:0.7rem">
                                        <?= htmlspecialchars(trim($rCode)) ?>
                                    </span>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-transparent border-top-0 pt-0 pb-3 px-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="fas fa-route me-1"></i>
                                <?= $station['routes_count'] ?? 0 ?> خط
                            </small>
                            <?php if ($station['qr_token']): ?>
                            <span class="badge bg-success-subtle text-success border border-success">
                                <i class="fas fa-qrcode me-1"></i>QR متاح
                            </span>
                            <?php endif; ?>
                            <small class="text-primary fw-bold">
                                عرض الوصول <i class="fas fa-arrow-left me-1"></i>
                            </small>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if (isset($pagination) && $pagination['total_pages'] > 1): ?>
    <nav class="mt-4">
        <ul class="pagination justify-content-center">
            <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
            <li class="page-item <?= $i === ($pagination['current_page'] ?? 1) ? 'active' : '' ?>">
                <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>">
                    <?= $i ?>
                </a>
            </li>
            <?php endfor; ?>
        </ul>
    </nav>
    <?php endif; ?>
    <?php endif; ?>
</div>

<style>
.station-card { transition: transform 0.2s, box-shadow 0.2s; cursor: pointer; }
.station-card:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important; }
.station-dot {
    width: 42px; height: 42px; border-radius: 50%;
    background: #1565C0; color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem; flex-shrink: 0;
}
.station-dot.hub      { background: #7B1FA2; }
.station-dot.terminal { background: #C62828; }
.bg-purple { background: #7B1FA2 !important; }
.bg-success-subtle { background: #dcfce7 !important; }
</style>
