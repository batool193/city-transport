<?php
$pageTitle  = 'إدارة المحطات';
$activeMenu = 'stations';
$breadcrumbs = [['label' => 'المحطات']];
?>

<div class="page-header">
    <div>
        <h2><i class="fas fa-map-marker-alt me-2 text-success"></i>المحطات</h2>
        <div class="page-subtitle"><?= $pagination['total'] ?? count($stations) ?> محطة</div>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/admin/data?type=stations" class="btn btn-outline-secondary">
            <i class="fas fa-file-import me-1"></i>استيراد
        </a>
        <a href="<?= BASE_URL ?>/admin/stations/create" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>إضافة محطة
        </a>
    </div>
</div>

<!-- Quick Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon green"><i class="fas fa-map-marker-alt"></i></div>
            <div>
                <div class="kpi-value"><?= $stats['total'] ?? 0 ?></div>
                <div class="kpi-label">إجمالي</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon purple"><i class="fas fa-arrows-alt"></i></div>
            <div>
                <div class="kpi-value"><?= $stats['hubs'] ?? 0 ?></div>
                <div class="kpi-label">محطات تحويل</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon blue"><i class="fas fa-qrcode"></i></div>
            <div>
                <div class="kpi-value"><?= $stats['with_qr'] ?? 0 ?></div>
                <div class="kpi-label">لديها QR</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon red"><i class="fas fa-map-marker-slash"></i></div>
            <div>
                <div class="kpi-value"><?= $stats['without_coords'] ?? 0 ?></div>
                <div class="kpi-label">بدون إحداثيات</div>
            </div>
        </div>
    </div>
</div>

<div class="admin-table-wrap">
    <div class="admin-table-header">
        <div class="admin-table-title">قائمة المحطات</div>
        <div class="admin-table-toolbar">
            <input type="text" id="tableSearch" class="admin-search-input"
                   placeholder="بحث سريع..."
                   oninput="filterTable('tableSearch','stationsTable')">
            <!-- Zone Filter -->
            <select id="zoneFilter" class="admin-search-input" style="min-width:130px"
                    onchange="filterTable('zoneFilter','stationsTable')">
                <option value="">كل المناطق</option>
                <?php foreach ($zones ?? [] as $zone): ?>
                <option value="<?= htmlspecialchars($zone) ?>"><?= htmlspecialchars($zone) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table" id="stationsTable">
            <thead>
                <tr>
                    <th>الرمز</th>
                    <th>الاسم</th>
                    <th>المنطقة</th>
                    <th>الخطوط</th>
                    <th>الإحداثيات</th>
                    <th>QR</th>
                    <th>النوع</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stations as $st): ?>
                <tr>
                    <td>
                        <span class="badge bg-light text-dark border fw-bold"><?= htmlspecialchars($st['code']) ?></span>
                    </td>
                    <td>
                        <div class="fw-bold"><?= htmlspecialchars($st['name_ar']) ?></div>
                        <small class="text-muted"><?= htmlspecialchars($st['name_en'] ?? '') ?></small>
                    </td>
                    <td class="text-muted small"><?= htmlspecialchars($st['zone'] ?? '—') ?></td>
                    <td>
                        <?php if ($st['routes_codes'] ?? null): ?>
                        <?php foreach (explode(',', $st['routes_codes']) as $rc): ?>
                        <span class="badge bg-primary me-1" style="font-size:0.65rem"><?= trim($rc) ?></span>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <span class="text-muted small">—</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($st['latitude'] && $st['longitude']): ?>
                        <span class="badge bg-success-subtle text-success border border-success" style="font-size:0.65rem">
                            <i class="fas fa-check me-1"></i>متاحة
                        </span>
                        <?php else: ?>
                        <span class="badge bg-danger-subtle text-danger border border-danger" style="font-size:0.65rem">
                            <i class="fas fa-times me-1"></i>غير محددة
                        </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($st['qr_token']): ?>
                        <a href="<?= BASE_URL ?>/admin/stations/<?= $st['id'] ?>/qr"
                           class="badge bg-success text-white text-decoration-none">
                            <i class="fas fa-qrcode me-1"></i>QR
                        </a>
                        <?php else: ?>
                        <a href="<?= BASE_URL ?>/admin/stations/<?= $st['id'] ?>/generate-qr"
                           class="badge bg-light text-muted text-decoration-none border">
                            <i class="fas fa-plus me-1"></i>توليد
                        </a>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php
                        if ($st['is_transfer_hub']) echo '<span class="badge" style="background:#7B1FA2">تحويل</span>';
                        elseif ($st['is_terminal']) echo '<span class="badge bg-danger">رئيسية</span>';
                        else echo '<span class="badge bg-light text-muted border">عادية</span>';
                        ?>
                    </td>
                    <td>
                        <div class="action-btns">
                            <a href="<?= BASE_URL ?>/stations/<?= $st['id'] ?>" target="_blank" class="btn-action view">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="<?= BASE_URL ?>/admin/stations/<?= $st['id'] ?>/edit" class="btn-action edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <?php if ($st['qr_token']): ?>
                            <a href="<?= BASE_URL ?>/admin/stations/<?= $st['id'] ?>/qr" class="btn-action qr">
                                <i class="fas fa-qrcode"></i>
                            </a>
                            <?php endif; ?>
                            <a href="<?= BASE_URL ?>/admin/stations/<?= $st['id'] ?>/delete"
                               class="btn-action delete"
                               data-confirm="حذف المحطة <?= htmlspecialchars($st['name_ar']) ?> نهائياً؟">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if (isset($pagination) && $pagination['total_pages'] > 1): ?>
    <div class="admin-pagination">
        <span>عرض <?= count($stations) ?> من <?= $pagination['total'] ?></span>
        <ul class="pagination pagination-sm ms-auto mb-0">
            <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
            <li class="page-item <?= $i === ($pagination['current_page'] ?? 1) ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
            </li>
            <?php endfor; ?>
        </ul>
    </div>
    <?php endif; ?>
</div>
