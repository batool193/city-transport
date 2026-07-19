<?php
$pageTitle  = 'إدارة المركبات';
$activeMenu = 'vehicles';
$breadcrumbs = [['label' => 'المركبات']];
?>

<div class="page-header">
    <div>
        <h2><i class="fas fa-bus me-2 text-warning"></i>المركبات</h2>
        <div class="page-subtitle"><?= count($vehicles) ?> مركبة مسجلة</div>
    </div>
    <a href="<?= BASE_URL ?>/admin/vehicles/create" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>إضافة مركبة
    </a>
</div>

<div class="admin-table-wrap">
    <div class="admin-table-header">
        <div class="admin-table-title">قائمة المركبات</div>
        <div class="admin-table-toolbar">
            <input type="text" id="tableSearch" class="admin-search-input"
                   placeholder="بحث سريع..."
                   oninput="filterTable('tableSearch','vehiclesTable')">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table" id="vehiclesTable">
            <thead>
                <tr>
                    <th>رمز المركبة</th>
                    <th>لوحة التسجيل</th>
                    <th>الخط</th>
                    <th>السائق</th>
                    <th>الحالة</th>
                    <th>الازدحام</th>
                    <th>GPS</th>
                    <th>السرعة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($vehicles as $v): ?>
                <tr>
                    <td>
                        <div class="fw-bold"><?= htmlspecialchars($v['vehicle_code']) ?></div>
                        <small class="text-muted"><?= htmlspecialchars($v['type'] ?? 'bus') ?></small>
                    </td>
                    <td>
                        <span class="badge bg-dark" style="font-family:monospace">
                            <?= htmlspecialchars($v['plate_number']) ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($v['route_code']): ?>
                        <span class="route-code-badge-sm"
                              style="background:<?= htmlspecialchars($v['color_hex'] ?? '#1565C0') ?>;color:<?= htmlspecialchars($v['text_color_hex'] ?? '#fff') ?>">
                            <?= htmlspecialchars($v['route_code']) ?>
                        </span>
                        <?php else: ?>
                        <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="small"><?= htmlspecialchars($v['driver_name'] ?? '—') ?></div>
                        <small class="text-muted"><?= htmlspecialchars($v['driver_phone'] ?? '') ?></small>
                    </td>
                    <td>
                        <span class="status-pill <?= $v['current_status'] ?? 'inactive' ?>">
                            <?= ['active'=>'نشط','inactive'=>'متوقف','maintenance'=>'صيانة','breakdown'=>'عطل'][$v['current_status'] ?? ''] ?? ($v['current_status'] ?? '—') ?>
                        </span>
                    </td>
                    <td>
                        <?php
                        $congColors = ['empty'=>'info','normal'=>'success','crowded'=>'warning','very_crowded'=>'danger'];
                        $congLabels = ['empty'=>'فارغة','normal'=>'عادي','crowded'=>'مزدحم','very_crowded'=>'مزدحم جداً'];
                        $cong = $v['congestion_level'] ?? 'normal';
                        ?>
                        <span class="badge bg-<?= $congColors[$cong] ?? 'secondary' ?> <?= in_array($cong, ['crowded','very_crowded']) ? '' : 'text-dark' ?>">
                            <?= $congLabels[$cong] ?? $cong ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($v['gps_lat'] && $v['gps_lng']): ?>
                        <span class="badge bg-success-subtle text-success border border-success" style="font-size:0.65rem">
                            <i class="fas fa-location-arrow me-1"></i>نشط
                        </span>
                        <?php else: ?>
                        <span class="text-muted small">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-muted small">
                        <?= ($v['speed_kmh'] ?? 0) > 0 ? $v['speed_kmh'] . ' كم/س' : '—' ?>
                    </td>
                    <td>
                        <div class="action-btns">
                            <a href="<?= BASE_URL ?>/admin/vehicles/<?= $v['id'] ?>/edit" class="btn-action edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="<?= BASE_URL ?>/admin/vehicles/<?= $v['id'] ?>/delete"
                               class="btn-action delete"
                               data-confirm="حذف المركبة <?= htmlspecialchars($v['vehicle_code']) ?>؟">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
