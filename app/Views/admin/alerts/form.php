<?php
$isEdit     = !empty($alert);
$pageTitle  = $isEdit ? 'تعديل تنبيه' : 'إضافة تنبيه جديد';
$activeMenu = 'alerts';
$breadcrumbs = [
    ['label' => 'التنبيهات', 'url' => BASE_URL . '/admin/alerts'],
    ['label' => $pageTitle]
];
?>

<div class="page-header">
    <h2><?= $pageTitle ?></h2>
    <a href="<?= BASE_URL ?>/admin/alerts" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-right me-1"></i>العودة
    </a>
</div>

<div class="row justify-content-center">
<div class="col-lg-8">
<form action="<?= BASE_URL ?>/admin/alerts/<?= $isEdit ? $alert['id'] . '/update' : 'store' ?>"
      method="POST">
    <input type="hidden" name="ct_csrf_token" value="<?= $csrfToken ?>">

    <div class="admin-form-card mb-4">
        <div class="form-section-title"><i class="fas fa-exclamation-triangle me-2"></i>بيانات التنبيه</div>

        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">العنوان (عربي) <span class="text-danger">*</span></label>
                <input type="text" name="title_ar" class="form-control"
                       value="<?= htmlspecialchars($alert['title_ar'] ?? '') ?>"
                       required placeholder="مثال: تأخير في خط H01">
            </div>
            <div class="col-md-4">
                <label class="form-label">النوع <span class="text-danger">*</span></label>
                <select name="type" class="form-select" required>
                    <?php foreach (['delay'=>'تأخير','cancellation'=>'إلغاء','route_change'=>'تغيير مسار','congestion'=>'ازدحام','accident'=>'حادث','maintenance'=>'صيانة','info'=>'معلومة'] as $v => $l): ?>
                    <option value="<?= $v ?>" <?= ($alert['type'] ?? '') === $v ? 'selected' : '' ?>><?= $l ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">الخطورة</label>
                <select name="severity" class="form-select">
                    <?php foreach (['low'=>'منخفضة','medium'=>'متوسطة','high'=>'مرتفعة','critical'=>'حرجة'] as $v => $l): ?>
                    <option value="<?= $v ?>" <?= ($alert['severity'] ?? 'medium') === $v ? 'selected' : '' ?>><?= $l ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">الخط المتأثر</label>
                <select name="route_id" class="form-select">
                    <option value="">عام (كل الشبكة)</option>
                    <?php foreach ($routes as $r): ?>
                    <option value="<?= $r['id'] ?>" <?= ($alert['route_id'] ?? '') == $r['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($r['code']) ?> — <?= htmlspecialchars($r['name_ar']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">الحالة</label>
                <select name="status" class="form-select">
                    <option value="active" <?= ($alert['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>نشط</option>
                    <option value="resolved" <?= ($alert['status'] ?? '') === 'resolved' ? 'selected' : '' ?>>محلول</option>
                    <option value="expired" <?= ($alert['status'] ?? '') === 'expired' ? 'selected' : '' ?>>منتهي</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">تاريخ البدء</label>
                <input type="datetime-local" name="starts_at" class="form-control"
                       value="<?= !empty($alert['starts_at']) ? date('Y-m-d\TH:i', strtotime($alert['starts_at'])) : date('Y-m-d\TH:i') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">تاريخ الانتهاء</label>
                <input type="datetime-local" name="ends_at" class="form-control"
                       value="<?= !empty($alert['ends_at']) ? date('Y-m-d\TH:i', strtotime($alert['ends_at'])) : '' ?>">
            </div>
            <div class="col-12">
                <label class="form-label">الوصف (عربي)</label>
                <textarea name="description_ar" class="form-control" rows="3"
                          placeholder="وصف تفصيلي للتنبيه..."><?= htmlspecialchars($alert['description_ar'] ?? '') ?></textarea>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-warning text-dark fw-bold">
            <i class="fas fa-save me-2"></i><?= $isEdit ? 'تحديث التنبيه' : 'إضافة التنبيه' ?>
        </button>
        <a href="<?= BASE_URL ?>/admin/alerts" class="btn btn-outline-secondary">إلغاء</a>
    </div>
</form>
</div>
</div>
