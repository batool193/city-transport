<?php
$isEdit     = !empty($user);
$pageTitle  = $isEdit ? 'تعديل المستخدم: ' . ($user['name'] ?? '') : 'إضافة مستخدم جديد';
$activeMenu = 'users';
$breadcrumbs = [
    ['label' => 'المستخدمون', 'url' => BASE_URL . '/admin/users'],
    ['label' => $pageTitle]
];
?>

<div class="page-header">
    <h2><?= $pageTitle ?></h2>
    <a href="<?= BASE_URL ?>/admin/users" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-right me-1"></i>العودة
    </a>
</div>

<div class="row justify-content-center">
<div class="col-lg-7">
<form action="<?= BASE_URL ?>/admin/users/<?= $isEdit ? $user['id'] . '/update' : 'store' ?>"
      method="POST">
    <input type="hidden" name="ct_csrf_token" value="<?= $csrfToken ?>">

    <div class="admin-form-card">
        <div class="form-section-title"><i class="fas fa-user me-2"></i>بيانات المستخدم</div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">الاسم الكامل <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control"
                       value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">البريد الإلكتروني <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control"
                       value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">
                    كلمة المرور <?= $isEdit ? '<span class="text-muted fw-normal">(اتركها فارغة للإبقاء)</span>' : '<span class="text-danger">*</span>' ?>
                </label>
                <input type="password" name="password" class="form-control"
                       <?= $isEdit ? '' : 'required' ?> minlength="8"
                       placeholder="<?= $isEdit ? 'اترك فارغاً للإبقاء على الحالية' : 'كلمة مرور قوية' ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">الهاتف</label>
                <input type="tel" name="phone" class="form-control"
                       value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">الدور <span class="text-danger">*</span></label>
                <select name="role_id" class="form-select" required>
                    <?php foreach ($roles as $role): ?>
                    <option value="<?= $role['id'] ?>"
                        <?= ($user['role_id'] ?? 5) == $role['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($role['name']) ?> — <?= htmlspecialchars($role['name_ar'] ?? $role['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">الحالة</label>
                <div class="mt-2">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="isActive"
                               <?= ($user['is_active'] ?? 1) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="isActive">حساب نشط</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-2"></i><?= $isEdit ? 'تحديث' : 'إضافة' ?>
            </button>
            <a href="<?= BASE_URL ?>/admin/users" class="btn btn-outline-secondary">إلغاء</a>
        </div>
    </div>
</form>
</div>
</div>
