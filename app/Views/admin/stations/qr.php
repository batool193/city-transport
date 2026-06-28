<?php
$pageTitle  = 'QR المحطة: ' . ($station['name_ar'] ?? '');
$activeMenu = 'stations';
$breadcrumbs = [
    ['label' => 'المحطات', 'url' => BASE_URL . '/admin/stations'],
    ['label' => 'QR: ' . ($station['name_ar'] ?? '')]
];
?>

<div class="page-header">
    <div>
        <h2><i class="fas fa-qrcode me-2 text-primary"></i>رمز QR المحطة</h2>
        <div class="page-subtitle"><?= htmlspecialchars($station['name_ar']) ?></div>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/admin/stations/<?= $station['id'] ?>/print-qr"
           target="_blank" class="btn btn-outline-secondary">
            <i class="fas fa-print me-1"></i>طباعة
        </a>
        <a href="<?= BASE_URL ?>/admin/stations/<?= $station['id'] ?>/edit" class="btn btn-outline-primary">
            <i class="fas fa-edit me-1"></i>تعديل المحطة
        </a>
        <a href="<?= BASE_URL ?>/admin/stations" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-right me-1"></i>العودة
        </a>
    </div>
</div>

<div class="row g-4 justify-content-center">
    <!-- QR Display Card -->
    <div class="col-lg-5 col-md-7">
        <div class="admin-card">
            <div class="admin-card-header justify-content-center">
                <i class="fas fa-map-marker-alt text-primary me-2"></i>
                بطاقة رمز QR للمحطة
            </div>
            <div class="admin-card-body text-center py-4">
                <!-- Station Header (like actual QR card) -->
                <div class="qr-card-preview mb-4">
                    <div class="qr-card-header">
                        <div class="qr-card-city">حمص • خطوط وسائل النقل</div>
                        <div class="qr-card-station-name"><?= htmlspecialchars($station['name_ar']) ?></div>
                        <div class="qr-card-code"><?= htmlspecialchars($station['code']) ?></div>
                    </div>
                    <div class="qr-card-body">
                        <!-- QR Code -->
                        <div id="qrCodeContainer" class="mx-auto"></div>
                        <div class="qr-card-instruction">
                            <i class="fas fa-mobile-alt me-1"></i>
                            وجّه كاميرا هاتفك لمعرفة مواعيد الباصات
                        </div>
                    </div>
                </div>

                <!-- URL Display -->
                <div class="bg-light rounded p-2 mb-3">
                    <small class="text-muted d-block mb-1">رابط الصفحة المباشرة:</small>
                    <a href="<?= BASE_URL ?>/station/qr/<?= $station['qr_token'] ?>"
                       target="_blank" class="text-primary text-break" style="font-size:0.78rem">
                        <?= BASE_URL ?>/station/qr/<?= $station['qr_token'] ?>
                    </a>
                </div>

                <!-- Token -->
                <div class="bg-light rounded p-2 mb-3">
                    <small class="text-muted d-block mb-1">رمز التعريف (Token):</small>
                    <code style="font-size:0.72rem;word-break:break-all"><?= htmlspecialchars($station['qr_token']) ?></code>
                </div>

                <!-- Actions -->
                <div class="d-grid gap-2">
                    <a href="<?= BASE_URL ?>/station/qr/<?= $station['qr_token'] ?>"
                       target="_blank" class="btn btn-primary">
                        <i class="fas fa-external-link-alt me-2"></i>فتح الصفحة المباشرة
                    </a>
                    <a href="<?= BASE_URL ?>/admin/stations/<?= $station['id'] ?>/print-qr"
                       target="_blank" class="btn btn-outline-secondary">
                        <i class="fas fa-print me-2"></i>طباعة بطاقة QR
                    </a>
                    <a href="<?= BASE_URL ?>/admin/stations/<?= $station['id'] ?>/regenerate-qr"
                       class="btn btn-outline-warning"
                       data-confirm="إعادة توليد رمز QR ستُبطل الرمز القديم. هل أنت متأكد؟">
                        <i class="fas fa-sync-alt me-2"></i>إعادة توليد الرمز
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Station Info + Stats -->
    <div class="col-lg-4 col-md-5">
        <div class="admin-card mb-3">
            <div class="admin-card-header">
                <i class="fas fa-info-circle me-2"></i>معلومات المحطة
            </div>
            <div class="admin-card-body p-0">
                <ul class="list-group list-group-flush" style="font-size:0.85rem">
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">الرمز</span>
                        <strong><?= htmlspecialchars($station['code']) ?></strong>
                    </li>
                    <?php if ($station['zone']): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">المنطقة</span>
                        <span><?= htmlspecialchars($station['zone']) ?></span>
                    </li>
                    <?php endif; ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">نوع المحطة</span>
                        <span>
                            <?= $station['is_transfer_hub'] ? '<span class="badge" style="background:#7B1FA2">تحويل</span>' :
                               ($station['is_terminal'] ? '<span class="badge bg-danger">رئيسية</span>' :
                                '<span class="badge bg-secondary">عادية</span>') ?>
                        </span>
                    </li>
                    <?php if ($station['latitude']): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">الإحداثيات</span>
                        <small dir="ltr" class="text-muted">
                            <?= round($station['latitude'], 4) ?>,<?= round($station['longitude'], 4) ?>
                        </small>
                    </li>
                    <?php endif; ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">مسح QR</span>
                        <strong><?= $station['scan_count'] ?? 0 ?> مرة</strong>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Routes via station -->
        <div class="admin-card">
            <div class="admin-card-header">
                <i class="fas fa-route me-2"></i>الخطوط المارة
            </div>
            <div class="admin-card-body">
                <?php if (!empty($station['routes'])): ?>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach (explode(',', $station['routes']) as $rc): ?>
                    <span class="badge bg-primary"><?= trim($rc) ?></span>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <p class="text-muted small">لا توجد خطوط مرتبطة</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.qr-card-preview {
    border: 2px solid #1565C0; border-radius: 12px; overflow: hidden;
    max-width: 280px; margin: 0 auto;
}
.qr-card-header {
    background: #1565C0; color: #fff; padding: 1rem;
}
.qr-card-city { font-size: 0.7rem; opacity: 0.8; }
.qr-card-station-name { font-size: 1.1rem; font-weight: 800; }
.qr-card-code { font-size: 0.8rem; opacity: 0.8; }
.qr-card-body { padding: 1rem; background: #fff; }
.qr-card-instruction { font-size: 0.72rem; color: #888; margin-top: 0.5rem; }
#qrCodeContainer { display: flex; justify-content: center; }
</style>

<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
new QRCode(document.getElementById('qrCodeContainer'), {
    text: '<?= BASE_URL ?>/station/qr/<?= $station['qr_token'] ?>',
    width: 200,
    height: 200,
    colorDark: '#1565C0',
    colorLight: '#ffffff',
    correctLevel: QRCode.CorrectLevel.H
});
</script>
