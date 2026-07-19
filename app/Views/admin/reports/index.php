<?php
$pageTitle  = 'البلاغات';
$activeMenu = 'reports';
$breadcrumbs = [['label' => 'البلاغات']];
?>

<div class="page-header">
    <div>
        <h2><i class="fas fa-flag me-2 text-danger"></i>البلاغات</h2>
        <div class="page-subtitle"><?= $pagination['total'] ?? count($reports) ?> بلاغ</div>
    </div>
    <!-- Status Filter -->
    <form method="GET" class="d-flex gap-2">
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">كل الحالات</option>
            <option value="new"          <?= ($_GET['status'] ?? '') === 'new'          ? 'selected' : '' ?>>جديد</option>
            <option value="under_review" <?= ($_GET['status'] ?? '') === 'under_review' ? 'selected' : '' ?>>قيد المراجعة</option>
            <option value="resolved"     <?= ($_GET['status'] ?? '') === 'resolved'     ? 'selected' : '' ?>>محلول</option>
            <option value="rejected"     <?= ($_GET['status'] ?? '') === 'rejected'     ? 'selected' : '' ?>>مرفوض</option>
        </select>
        <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">كل الأنواع</option>
            <option value="delay"           <?= ($_GET['type'] ?? '') === 'delay'           ? 'selected' : '' ?>>تأخير</option>
            <option value="congestion"      <?= ($_GET['type'] ?? '') === 'congestion'      ? 'selected' : '' ?>>ازدحام</option>
            <option value="accident"        <?= ($_GET['type'] ?? '') === 'accident'        ? 'selected' : '' ?>>حادث</option>
            <option value="vehicle_problem" <?= ($_GET['type'] ?? '') === 'vehicle_problem' ? 'selected' : '' ?>>مشكلة مركبة</option>
            <option value="station_problem" <?= ($_GET['type'] ?? '') === 'station_problem' ? 'selected' : '' ?>>مشكلة محطة</option>
            <option value="security"        <?= ($_GET['type'] ?? '') === 'security'        ? 'selected' : '' ?>>أمن</option>
            <option value="other"           <?= ($_GET['type'] ?? '') === 'other'           ? 'selected' : '' ?>>أخرى</option>
        </select>
    </form>
</div>

<div class="admin-table-wrap">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>النوع</th>
                    <th>الخط / المحطة</th>
                    <th>الوصف</th>
                    <th>المُبلِّغ</th>
                    <th>الخطورة</th>
                    <th>الحالة</th>
                    <th>التاريخ</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reports as $rep): ?>
                <?php
                $typeIcons = [
                    'delay'           => 'fas fa-clock text-warning',
                    'accident'        => 'fas fa-car-crash text-danger',
                    'congestion'      => 'fas fa-people-arrows text-info',
                    'vehicle_problem' => 'fas fa-tools text-secondary',
                    'station_problem' => 'fas fa-map-marker-alt text-secondary',
                    'security'        => 'fas fa-shield-alt text-danger',
                    'other'           => 'fas fa-ellipsis-h text-muted',
                ];
                $typeLabels = [
                    'delay'           => 'تأخير',
                    'accident'        => 'حادث',
                    'congestion'      => 'ازدحام',
                    'vehicle_problem' => 'مشكلة مركبة',
                    'station_problem' => 'مشكلة محطة',
                    'security'        => 'أمن',
                    'other'           => 'أخرى',
                ];
                ?>
                <tr>
                    <td>
                        <i class="<?= $typeIcons[$rep['type']] ?? 'fas fa-flag text-muted' ?> me-1"></i>
                        <small><?= $typeLabels[$rep['type']] ?? $rep['type'] ?></small>
                    </td>
                    <td>
                        <?php if ($rep['route_code']): ?>
                        <span class="badge bg-primary"><?= htmlspecialchars($rep['route_code']) ?></span>
                        <?php endif; ?>
                        <?php if ($rep['station_name']): ?>
                        <small class="text-muted d-block"><?= htmlspecialchars($rep['station_name']) ?></small>
                        <?php endif; ?>
                        <?php if (!$rep['route_code'] && !$rep['station_name']): ?>
                        <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                    <td style="max-width:220px">
                        <small class="text-truncate d-block" title="<?= htmlspecialchars($rep['description'] ?? '') ?>">
                            <?= htmlspecialchars(mb_substr($rep['description'] ?? '', 0, 70)) ?>
                            <?= mb_strlen($rep['description'] ?? '') > 70 ? '...' : '' ?>
                        </small>
                    </td>
                    <td class="text-muted small">
                        <?= htmlspecialchars($rep['reporter_name'] ?? ($rep['user_name'] ?? 'مجهول')) ?>
                    </td>
                    <td>
                        <span class="severity-badge <?= $rep['priority'] ?? 'medium' ?>">
                            <?= ['low'=>'منخفضة','medium'=>'متوسطة','high'=>'مرتفعة','critical'=>'حرجة'][$rep['priority'] ?? ''] ?? ($rep['priority'] ?? '—') ?>
                        </span>
                    </td>
                    <td>
                        <?php
                        $sc = ['new'=>'danger','under_review'=>'warning','resolved'=>'success','rejected'=>'secondary'];
                        $sl = ['new'=>'جديد','under_review'=>'قيد المراجعة','resolved'=>'محلول','rejected'=>'مرفوض'];
                        ?>
                        <span class="badge bg-<?= $sc[$rep['status']] ?? 'secondary' ?>">
                            <?= $sl[$rep['status']] ?? $rep['status'] ?>
                        </span>
                    </td>
                    <td class="text-muted small"><?= date('d/m H:i', strtotime($rep['created_at'])) ?></td>
                    <td>
                        <div class="action-btns">
                            <a href="<?= BASE_URL ?>/admin/reports/<?= $rep['id'] ?>" class="btn-action view">
                                <i class="fas fa-eye"></i>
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
        <ul class="pagination pagination-sm ms-auto mb-0">
            <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
            <li class="page-item <?= $i === ($pagination['current_page'] ?? 1) ? 'active' : '' ?>">
                <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"><?= $i ?></a>
            </li>
            <?php endfor; ?>
        </ul>
    </div>
    <?php endif; ?>
</div>
