<?php $pageTitle = 'الملف الشخصي'; ?>

<div class="container py-4" style="max-width:800px">
    <h2 class="fw-black mb-4">
        <i class="fas fa-user-circle text-primary me-2"></i>الملف الشخصي
    </h2>

    <?php foreach ($_SESSION['flash'] ?? [] as $msg): ?>
    <div class="alert alert-<?= $msg['type'] === 'error' ? 'danger' : 'success' ?>">
        <?= htmlspecialchars($msg['message']) ?>
    </div>
    <?php endforeach; unset($_SESSION['flash']); ?>

    <div class="row g-4">
        <!-- Profile Form -->
        <div class="col-md-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold">
                    <i class="fas fa-edit me-2 text-primary"></i>تحديث البيانات
                </div>
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/profile" method="POST">
                        <input type="hidden" name="ct_csrf_token" value="<?= $csrfToken ?>">
                        <input type="hidden" name="action" value="update_profile">

                        <div class="mb-3">
                            <label class="form-label fw-bold">الاسم الكامل</label>
                            <input type="text" name="name" class="form-control"
                                   value="<?= htmlspecialchars($user['name'] ?? '') ?>"
                                   required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">البريد الإلكتروني</label>
                            <input type="email" name="email" class="form-control"
                                   value="<?= htmlspecialchars($user['email'] ?? '') ?>"
                                   required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">رقم الهاتف</label>
                            <input type="tel" name="phone" class="form-control"
                                   value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">اللغة المفضلة</label>
                            <select name="preferred_lang" class="form-select">
                                <option value="ar" <?= ($user['preferred_lang'] ?? 'ar') === 'ar' ? 'selected' : '' ?>>العربية</option>
                                <option value="en" <?= ($user['preferred_lang'] ?? '') === 'en' ? 'selected' : '' ?>>English</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>حفظ التغييرات
                        </button>
                    </form>
                </div>
            </div>

            <!-- Change Password -->
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-header bg-white fw-bold">
                    <i class="fas fa-lock me-2 text-warning"></i>تغيير كلمة المرور
                </div>
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/profile" method="POST">
                        <input type="hidden" name="ct_csrf_token" value="<?= $csrfToken ?>">
                        <input type="hidden" name="action" value="change_password">

                        <div class="mb-3">
                            <label class="form-label fw-bold">كلمة المرور الحالية</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">كلمة المرور الجديدة</label>
                            <input type="password" name="new_password" class="form-control" required minlength="8">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">تأكيد كلمة المرور</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-key me-2"></i>تغيير كلمة المرور
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Stats Sidebar -->
        <div class="col-md-5">
            <!-- User Info Card -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body text-center py-4">
                    <div class="profile-avatar mx-auto mb-3">
                        <?= mb_strtoupper(mb_substr($user['name'] ?? 'U', 0, 1)) ?>
                    </div>
                    <h5 class="fw-bold mb-0"><?= htmlspecialchars($user['name'] ?? '') ?></h5>
                    <p class="text-muted small mb-2"><?= htmlspecialchars($user['email'] ?? '') ?></p>
                    <span class="badge bg-primary"><?= htmlspecialchars($user['role_name'] ?? 'user') ?></span>
                    <div class="mt-3 text-muted small">
                        <i class="fas fa-calendar me-1"></i>
                        عضو منذ <?= date('d/m/Y', strtotime($user['created_at'] ?? 'now')) ?>
                    </div>
                </div>
            </div>

            <!-- Activity Stats -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white fw-bold">
                    <i class="fas fa-chart-bar me-2 text-primary"></i>نشاطي
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted"><i class="fas fa-star me-2 text-warning"></i>التقييمات</span>
                        <strong><?= $stats['feedbacks'] ?? 0 ?></strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted"><i class="fas fa-flag me-2 text-danger"></i>البلاغات</span>
                        <strong><?= $stats['reports'] ?? 0 ?></strong>
                    </li>
                </ul>
            </div>

            <!-- Quick Links -->
            <div class="card border-0 shadow-sm">
                <div class="card-body d-grid gap-2">
                    <a href="<?= BASE_URL ?>/my-reports" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-flag me-2"></i>بلاغاتي
                    </a>
                    <a href="<?= BASE_URL ?>/notifications" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-bell me-2"></i>الإشعارات
                    </a>
                    <form action="<?= BASE_URL ?>/auth/logout" method="POST">
                        <input type="hidden" name="ct_csrf_token" value="<?= $csrfToken ?>">
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                            <i class="fas fa-sign-out-alt me-2"></i>تسجيل الخروج
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.profile-avatar {
    width: 80px; height: 80px; border-radius: 50%;
    background: linear-gradient(135deg, #1565C0, #0D47A1);
    color: #fff; font-size: 2rem; font-weight: 700;
    display: flex; align-items: center; justify-content: center;
}
</style>
