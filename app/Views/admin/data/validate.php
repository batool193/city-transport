<?php
$pageTitle  = 'التحقق من جودة البيانات';
$activeMenu = 'data';
$breadcrumbs = [
    ['label' => 'استيراد البيانات', 'url' => BASE_URL . '/admin/data'],
    ['label' => 'التحقق']
];
?>

<div class="page-header">
    <h2><i class="fas fa-check-circle me-2 text-warning"></i>التحقق من جودة البيانات</h2>
    <a href="<?= BASE_URL ?>/admin/data" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-right me-1"></i>العودة
    </a>
</div>

<!-- Summary -->
<?php
$hasIssues = !empty($issues['stations_no_coords']) || !empty($issues['routes_no_stations']) || !empty($issues['routes_no_schedules']) || !empty($issues['vehicles_no_route']);
?>
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon <?= empty($issues['stations_no_coords']) ? 'green' : 'red' ?>">
                <i class="fas fa-<?= empty($issues['stations_no_coords']) ? 'check' : 'times' ?>"></i>
            </div>
            <div>
                <div class="kpi-value"><?= count($issues['stations_no_coords'] ?? []) ?></div>
                <div class="kpi-label">محطات بلا إحداثيات</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon <?= empty($issues['routes_no_stations']) ? 'green' : 'orange' ?>">
                <i class="fas fa-<?= empty($issues['routes_no_stations']) ? 'check' : 'exclamation' ?>"></i>
            </div>
            <div>
                <div class="kpi-value"><?= count($issues['routes_no_stations'] ?? []) ?></div>
                <div class="kpi-label">خطوط بلا محطات</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon <?= empty($issues['routes_no_schedules']) ? 'green' : 'orange' ?>">
                <i class="fas fa-<?= empty($issues['routes_no_schedules']) ? 'check' : 'clock' ?>"></i>
            </div>
            <div>
                <div class="kpi-value"><?= count($issues['routes_no_schedules'] ?? []) ?></div>
                <div class="kpi-label">خطوط بلا جداول</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-icon <?= empty($issues['vehicles_no_route']) ? 'green' : 'orange' ?>">
                <i class="fas fa-<?= empty($issues['vehicles_no_route']) ? 'check' : 'bus' ?>"></i>
            </div>
            <div>
                <div class="kpi-value"><?= count($issues['vehicles_no_route'] ?? []) ?></div>
                <div class="kpi-label">مركبات بلا خط</div>
            </div>
        </div>
    </div>
</div>

<?php if (!$hasIssues): ?>
<div class="text-center py-5">
    <i class="fas fa-check-circle fa-4x text-success mb-3 d-block"></i>
    <h4 class="text-success">جودة البيانات ممتازة!</h4>
    <p class="text-muted">لم يتم العثور على أي مشاكل في البيانات.</p>
</div>
<?php else: ?>

<!-- Issues Details -->
<?php if (!empty($issues['stations_no_coords'])): ?>
<div class="admin-card mb-3">
    <div class="admin-card-header">
        <i class="fas fa-exclamation-circle me-2 text-danger"></i>
        محطات بدون إحداثيات جغرافية
        <span class="badge bg-danger ms-1"><?= count($issues['stations_no_coords']) ?></span>
    </div>
    <div class="admin-card-body p-0">
        <table class="table mb-0" style="font-size:0.82rem">
            <thead><tr><th>الرمز</th><th>الاسم</th><th>إجراء</th></tr></thead>
            <tbody>
                <?php foreach ($issues['stations_no_coords'] as $st): ?>
                <tr>
                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($st['code']) ?></span></td>
                    <td><?= htmlspecialchars($st['name_ar']) ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>/admin/stations/<?= $st['id'] ?>/edit" class="btn-action edit">
                            <i class="fas fa-edit"></i> تعديل
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php if (!empty($issues['routes_no_stations'])): ?>
<div class="admin-card mb-3">
    <div class="admin-card-header">
        <i class="fas fa-exclamation-circle me-2 text-warning"></i>
        خطوط بدون محطات
        <span class="badge bg-warning text-dark ms-1"><?= count($issues['routes_no_stations']) ?></span>
    </div>
    <div class="admin-card-body p-0">
        <table class="table mb-0" style="font-size:0.82rem">
            <thead><tr><th>الرمز</th><th>الاسم</th><th>إجراء</th></tr></thead>
            <tbody>
                <?php foreach ($issues['routes_no_stations'] as $r): ?>
                <tr>
                    <td>
                        <span class="route-code-badge-sm"
                              style="background:<?= htmlspecialchars($r['color_hex'] ?? '#1565C0') ?>;color:#fff">
                            <?= htmlspecialchars($r['code']) ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($r['name_ar']) ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>/admin/routes/<?= $r['id'] ?>/edit" class="btn-action edit">
                            <i class="fas fa-edit"></i> تعديل
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php if (!empty($issues['routes_no_schedules'])): ?>
<div class="admin-card mb-3">
    <div class="admin-card-header">
        <i class="fas fa-clock me-2 text-warning"></i>
        خطوط بدون جداول زمنية
        <span class="badge bg-warning text-dark ms-1"><?= count($issues['routes_no_schedules']) ?></span>
    </div>
    <div class="admin-card-body">
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($issues['routes_no_schedules'] as $r): ?>
            <a href="<?= BASE_URL ?>/admin/schedules/create?route_id=<?= $r['id'] ?>" class="text-decoration-none">
                <span class="route-code-badge-sm"
                      style="background:<?= htmlspecialchars($r['color_hex'] ?? '#1565C0') ?>;color:#fff">
                    <?= htmlspecialchars($r['code']) ?>
                </span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<?php endif; // has issues ?>
