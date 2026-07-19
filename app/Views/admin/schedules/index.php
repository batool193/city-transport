<?php
$pageTitle  = 'الجداول الزمنية';
$activeMenu = 'schedules';
$breadcrumbs = [['label' => 'الجداول الزمنية']];
?>

<div class="page-header">
    <div>
        <h2><i class="fas fa-clock me-2 text-primary"></i>الجداول الزمنية</h2>
        <div class="page-subtitle"><?= count($schedules) ?> جدول</div>
    </div>
    <div class="d-flex gap-2">
        <!-- Filter by Route -->
        <form method="GET" class="d-flex gap-2">
            <select name="route_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">كل الخطوط</option>
                <?php foreach ($routes as $r): ?>
                <option value="<?= $r['id'] ?>" <?= (($_GET['route_id'] ?? '') == $r['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($r['code']) ?> — <?= htmlspecialchars($r['name_ar']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </form>
        <a href="<?= BASE_URL ?>/admin/schedules/create<?= !empty($_GET['route_id']) ? '?route_id=' . $_GET['route_id'] : '' ?>"
           class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>إضافة
        </a>
    </div>
</div>

<div class="admin-table-wrap">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>الخط</th>
                    <th>وقت الانطلاق</th>
                    <th>وقت الوصول</th>
                    <th>أيام التشغيل</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($schedules as $sch): ?>
                <tr>
                    <td>
                        <?php if ($sch['route_code']): ?>
                        <span class="route-code-badge-sm"
                              style="background:<?= htmlspecialchars($sch['color_hex'] ?? '#1565C0') ?>;color:<?= htmlspecialchars($sch['text_color_hex'] ?? '#fff') ?>">
                            <?= htmlspecialchars($sch['route_code']) ?>
                        </span>
                        <small class="text-muted d-block mt-1"><?= htmlspecialchars($sch['route_name_ar'] ?? '') ?></small>
                        <?php else: ?>
                        <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <strong><?= substr($sch['departure_time'] ?? '', 0, 5) ?></strong>
                    </td>
                    <td class="text-muted">
                        <?= $sch['arrival_time'] ? substr($sch['arrival_time'], 0, 5) : '—' ?>
                    </td>
                    <td>
                        <?php
                        $days = $sch['days_of_week'] ?? 'sat,sun,mon,tue,wed,thu,fri';
                        $dayMap = ['sat'=>'س','sun'=>'أ','mon'=>'ن','tue'=>'ث','wed'=>'ر','thu'=>'خ','fri'=>'ج'];
                        $activeDays = explode(',', $days);
                        foreach ($dayMap as $d => $label):
                        ?>
                        <span class="badge <?= in_array($d, $activeDays) ? 'bg-primary' : 'bg-light text-muted border' ?>"
                              style="font-size:0.65rem;padding:3px 5px">
                            <?= $label ?>
                        </span>
                        <?php endforeach; ?>
                    </td>
                    <td>
                        <span class="status-pill <?= $sch['is_active'] ? 'active' : 'inactive' ?>">
                            <?= $sch['is_active'] ? 'مفعّل' : 'معطّل' ?>
                        </span>
                    </td>
                    <td>
                        <div class="action-btns">
                            <a href="<?= BASE_URL ?>/admin/schedules/<?= $sch['id'] ?>/edit" class="btn-action edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="<?= BASE_URL ?>/admin/schedules/<?= $sch['id'] ?>/delete"
                               class="btn-action delete"
                               data-confirm="حذف هذا الجدول؟">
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
