<?php
$pageTitle  = 'تنبيهات الخدمة';
$activeMenu = 'alerts';
$breadcrumbs = [['label' => 'التنبيهات']];
?>

<div class="page-header">
    <div>
        <h2><i class="fas fa-exclamation-triangle me-2 text-warning"></i>تنبيهات الخدمة</h2>
        <div class="page-subtitle"><?= count($alerts) ?> تنبيه</div>
    </div>
    <a href="<?= BASE_URL ?>/admin/alerts/create" class="btn btn-warning text-dark">
        <i class="fas fa-plus me-1"></i>تنبيه جديد
    </a>
</div>

<div class="admin-table-wrap">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>العنوان</th>
                    <th>النوع</th>
                    <th>الخطورة</th>
                    <th>الخط</th>
                    <th>الحالة</th>
                    <th>التواريخ</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($alerts as $alert): ?>
                <tr>
                    <td>
                        <div class="fw-bold"><?= htmlspecialchars($alert['title_ar']) ?></div>
                        <?php if ($alert['description_ar']): ?>
                        <small class="text-muted"><?= htmlspecialchars(mb_substr($alert['description_ar'], 0, 60)) ?>...</small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php
                        $typeIcons  = ['delay'=>'fas fa-clock','cancellation'=>'fas fa-ban','route_change'=>'fas fa-route','congestion'=>'fas fa-traffic-light','accident'=>'fas fa-car-crash','maintenance'=>'fas fa-tools','info'=>'fas fa-info-circle'];
                        $typeLabels = ['delay'=>'تأخير','cancellation'=>'إلغاء','route_change'=>'تغيير مسار','congestion'=>'ازدحام','accident'=>'حادث','maintenance'=>'صيانة','info'=>'معلومة'];
                        ?>
                        <i class="<?= $typeIcons[$alert['type']] ?? 'fas fa-info-circle' ?> me-1"></i>
                        <small><?= $typeLabels[$alert['type']] ?? $alert['type'] ?></small>
                    </td>
                    <td>
                        <span class="severity-badge <?= $alert['severity'] ?>">
                            <?= ['low'=>'منخفضة','medium'=>'متوسطة','high'=>'مرتفعة','critical'=>'حرجة'][$alert['severity']] ?? $alert['severity'] ?>
                        </span>
                    </td>
                    <td>
                        <?= $alert['route_code'] ? '<span class="badge bg-primary">' . htmlspecialchars($alert['route_code']) . '</span>' : '<span class="text-muted">عام</span>' ?>
                    </td>
                    <td>
                        <span class="status-pill <?= $alert['status'] ?>">
                            <?= ['active'=>'نشط','resolved'=>'محلول','expired'=>'منتهي'][$alert['status']] ?? $alert['status'] ?>
                        </span>
                    </td>
                    <td class="text-muted small">
                        <div><?= date('d/m H:i', strtotime($alert['starts_at'])) ?></div>
                        <?php if ($alert['ends_at']): ?>
                        <div>→ <?= date('d/m H:i', strtotime($alert['ends_at'])) ?></div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="action-btns">
                            <a href="<?= BASE_URL ?>/admin/alerts/<?= $alert['id'] ?>/edit" class="btn-action edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="<?= BASE_URL ?>/admin/alerts/<?= $alert['id'] ?>/delete"
                                  onsubmit="return confirm('حذف هذا التنبيه؟')" style="display:inline">
                                <input type="hidden" name="ct_csrf_token" value="<?= $csrfToken ?>">
                                <button type="submit" class="btn-action delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
