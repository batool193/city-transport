<?php
$pageTitle  = 'إدارة اللغات';
$activeMenu = 'settings';
$breadcrumbs = [
    ['label' => 'الإعدادات', 'url' => BASE_URL . '/admin/settings'],
    ['label' => 'اللغات']
];
?>

<div class="page-header">
    <h2><i class="fas fa-language me-2 text-primary"></i>إدارة اللغات والترجمة</h2>
    <a href="<?= BASE_URL ?>/admin/settings" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-right me-1"></i>العودة
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="kpi-card">
            <div class="kpi-icon blue"><i class="fas fa-language"></i></div>
            <div>
                <div class="kpi-value">2</div>
                <div class="kpi-label">لغة مدعومة</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kpi-card">
            <div class="kpi-icon green"><i class="fas fa-check-circle"></i></div>
            <div>
                <div class="kpi-value"><?= count($translations ?? []) ?></div>
                <div class="kpi-label">مفتاح ترجمة</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="admin-card">
            <div class="admin-card-header">
                <i class="fas fa-flag me-2"></i>
                العربية (RTL) — الافتراضية
            </div>
            <div class="admin-card-body">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="badge bg-success">مفعّلة</span>
                    <span class="badge bg-primary">الافتراضية</span>
                    <span class="text-muted small">اتجاه RTL</span>
                </div>
                <p class="text-muted small mb-0">
                    ملف الترجمة: <code>lang/ar.php</code>
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="admin-card">
            <div class="admin-card-header">
                <i class="fas fa-flag me-2"></i>
                English (LTR)
            </div>
            <div class="admin-card-body">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="badge bg-success">مفعّلة</span>
                    <span class="text-muted small">LTR direction</span>
                </div>
                <p class="text-muted small mb-0">
                    ملف الترجمة: <code>lang/en.php</code>
                </p>
            </div>
        </div>
    </div>
</div>

<div class="admin-card mt-4">
    <div class="admin-card-header">
        <i class="fas fa-list me-2"></i>مفاتيح الترجمة
        <small class="text-muted fw-normal ms-2">للتعديل، عدّل ملفات lang/ar.php و lang/en.php مباشرة</small>
    </div>
    <div class="admin-card-body">
        <div class="table-responsive">
            <table class="table table-sm" style="font-size:0.82rem">
                <thead>
                    <tr>
                        <th>المفتاح</th>
                        <th>العربية</th>
                        <th>الإنجليزية</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_slice($translations ?? [], 0, 30) as $key => $ar): ?>
                    <tr>
                        <td><code style="font-size:0.7rem"><?= htmlspecialchars($key) ?></code></td>
                        <td><?= htmlspecialchars($ar) ?></td>
                        <td class="text-muted"><?= htmlspecialchars($translationsEn[$key] ?? '') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if (count($translations ?? []) > 30): ?>
        <p class="text-muted small text-center mt-2">... وأكثر من <?= count($translations) - 30 ?> مفتاح آخر</p>
        <?php endif; ?>
    </div>
</div>
