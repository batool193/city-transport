<?php
$pageTitle  = 'البلاغ #' . $report['id'];
$activeMenu = 'reports';
$breadcrumbs = [
    ['label' => 'البلاغات', 'url' => BASE_URL . '/admin/reports'],
    ['label' => 'البلاغ #' . $report['id']]
];
?>

<div class="page-header">
    <h2>البلاغ #<?= $report['id'] ?></h2>
    <a href="<?= BASE_URL ?>/admin/reports" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-right me-1"></i>العودة
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card mb-4">
            <div class="admin-card-header">
                <i class="fas fa-flag me-2 text-danger"></i>
                تفاصيل البلاغ
            </div>
            <div class="admin-card-body">
                <dl class="row mb-0" style="font-size:0.875rem">
                    <dt class="col-sm-3 text-muted">النوع</dt>
                    <dd class="col-sm-9">
                        <?php
                        $tl = ['delay'=>'تأخير','accident'=>'حادث','breakdown'=>'عطل','overcrowding'=>'ازدحام','driver_behavior'=>'سلوك السائق','station_problem'=>'مشكلة محطة','other'=>'أخرى'];
                        echo $tl[$report['type']] ?? $report['type'];
                        ?>
                    </dd>
                    <dt class="col-sm-3 text-muted">الخطورة</dt>
                    <dd class="col-sm-9">
                        <span class="severity-badge <?= $report['priority'] ?? '' ?>">
                            <?= ['low'=>'منخفضة','medium'=>'متوسطة','high'=>'مرتفعة','critical'=>'حرجة'][$report['priority'] ?? ''] ?? ($report['priority'] ?? '—') ?>
                        </span>
                    </dd>
                    <?php if ($report['route_code']): ?>
                    <dt class="col-sm-3 text-muted">الخط</dt>
                    <dd class="col-sm-9">
                        <span class="badge bg-primary"><?= htmlspecialchars($report['route_code']) ?></span>
                    </dd>
                    <?php endif; ?>
                    <?php if ($report['station_name']): ?>
                    <dt class="col-sm-3 text-muted">المحطة</dt>
                    <dd class="col-sm-9"><?= htmlspecialchars($report['station_name']) ?></dd>
                    <?php endif; ?>
                    <dt class="col-sm-3 text-muted">الوصف</dt>
                    <dd class="col-sm-9"><?= htmlspecialchars($report['description'] ?? '—') ?></dd>
                    <dt class="col-sm-3 text-muted">المُبلِّغ</dt>
                    <dd class="col-sm-9">
                        <?= htmlspecialchars($report['reporter_name'] ?? ($report['user_name'] ?? 'مجهول')) ?>
                        <?php if ($report['reporter_phone']): ?>
                        <small class="text-muted"> · <?= htmlspecialchars($report['reporter_phone']) ?></small>
                        <?php endif; ?>
                    </dd>
                    <dt class="col-sm-3 text-muted">التاريخ</dt>
                    <dd class="col-sm-9"><?= date('d/m/Y H:i', strtotime($report['created_at'])) ?></dd>
                </dl>
            </div>
        </div>

        <!-- Resolution Form -->
        <div class="admin-card">
            <div class="admin-card-header">
                <i class="fas fa-check-circle me-2 text-success"></i>
                تحديث حالة البلاغ
            </div>
            <div class="admin-card-body">
                <form action="<?= BASE_URL ?>/admin/reports/<?= $report['id'] ?>/update"
                      method="POST">
                    <input type="hidden" name="ct_csrf_token" value="<?= $csrfToken ?>">

                    <div class="mb-3">
                        <label class="form-label fw-bold">الحالة</label>
                        <select name="status" class="form-select">
                            <?php foreach (['new'=>'جديد','under_review'=>'قيد المراجعة','resolved'=>'محلول','rejected'=>'مرفوض'] as $v => $l): ?>
                            <option value="<?= $v ?>" <?= $report['status'] === $v ? 'selected' : '' ?>><?= $l ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">ملاحظات الحل</label>
                        <textarea name="resolution_notes" class="form-control" rows="3"
                                  placeholder="اشرح كيف تم حل المشكلة..."><?= htmlspecialchars($report['resolution_notes'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-2"></i>حفظ التحديث
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="admin-card">
            <div class="admin-card-header">الحالة الحالية</div>
            <div class="admin-card-body text-center">
                <?php
                $sc = ['new'=>'danger','under_review'=>'warning','resolved'=>'success','rejected'=>'secondary'];
                $sl = ['new'=>'جديد','under_review'=>'قيد المراجعة','resolved'=>'محلول','rejected'=>'مرفوض'];
                ?>
                <div class="badge bg-<?= $sc[$report['status']] ?? 'secondary' ?> py-2 px-4 fs-6 mb-3">
                    <?= $sl[$report['status']] ?? $report['status'] ?>
                </div>
                <?php if ($report['resolved_at']): ?>
                <p class="text-success small">
                    <i class="fas fa-check-circle me-1"></i>
                    تم الحل بتاريخ <?= date('d/m/Y', strtotime($report['resolved_at'])) ?>
                </p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
