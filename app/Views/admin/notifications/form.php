<?php
$isEdit     = !empty($notification);
$pageTitle  = $isEdit ? 'تعديل إشعار' : 'إضافة إشعار جديد';
$activeMenu = 'notifications';
$breadcrumbs = [
    ['label' => 'الإشعارات', 'url' => BASE_URL . '/admin/notifications'],
    ['label' => $pageTitle]
];
?>

<div class="page-header">
    <h2><?= $pageTitle ?></h2>
    <a href="<?= BASE_URL ?>/admin/notifications" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-right me-1"></i>العودة
    </a>
</div>

<div class="row justify-content-center">
<div class="col-lg-7">
<form action="<?= BASE_URL ?>/admin/notifications/<?= $isEdit ? $notification['id'] . '/update' : 'store' ?>"
      method="POST">
    <input type="hidden" name="ct_csrf_token" value="<?= $csrfToken ?>">

    <div class="admin-form-card">
        <div class="form-section-title"><i class="fas fa-bell me-2"></i>بيانات الإشعار</div>

        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">العنوان (عربي) <span class="text-danger">*</span></label>
                <input type="text" name="title_ar" class="form-control"
                       value="<?= htmlspecialchars($notification['title_ar'] ?? '') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">النوع</label>
                <select name="type" class="form-select">
                    <option value="info" <?= ($notification['type'] ?? 'info') === 'info' ? 'selected' : '' ?>>معلومة</option>
                    <option value="alert" <?= ($notification['type'] ?? '') === 'alert' ? 'selected' : '' ?>>تنبيه</option>
                    <option value="success" <?= ($notification['type'] ?? '') === 'success' ? 'selected' : '' ?>>نجاح</option>
                    <option value="warning" <?= ($notification['type'] ?? '') === 'warning' ? 'selected' : '' ?>>تحذير</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">الرسالة (عربي)</label>
                <textarea name="message_ar" class="form-control" rows="3"><?= htmlspecialchars($notification['message_ar'] ?? '') ?></textarea>
            </div>
            <div class="col-12">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_published" id="isActive"
                           <?= ($notification['is_published'] ?? 1) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="isActive">إشعار نشط</label>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-2"></i><?= $isEdit ? 'تحديث' : 'إضافة' ?>
            </button>
            <a href="<?= BASE_URL ?>/admin/notifications" class="btn btn-outline-secondary">إلغاء</a>
        </div>
    </div>
</form>
</div>
</div>
