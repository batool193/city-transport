<?php $pageTitle = 'إعادة تعيين كلمة المرور'; ?>

<div class="auth-page-wrapper">
    <div class="auth-card">
        <div class="text-center mb-4">
            <div class="auth-icon"><i class="fas fa-lock"></i></div>
            <h4 class="fw-black mt-3 mb-1">إعادة تعيين كلمة المرور</h4>
        </div>

        <?php foreach ($_SESSION['flash'] ?? [] as $msg): ?>
        <div class="alert alert-<?= $msg['type'] === 'error' ? 'danger' : 'success' ?>">
            <?= htmlspecialchars($msg['message']) ?>
        </div>
        <?php endforeach; unset($_SESSION['flash']); ?>

        <?php if (!empty($validToken)): ?>
        <form action="<?= BASE_URL ?>/reset-password" method="POST">
            <input type="hidden" name="ct_csrf_token" value="<?= $csrfToken ?>">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token ?? '') ?>">
            <div class="mb-3">
                <label class="form-label fw-bold">كلمة المرور الجديدة</label>
                <input type="password" name="password" class="form-control form-control-lg"
                       placeholder="8 أحرف على الأقل" required minlength="8">
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold">تأكيد كلمة المرور</label>
                <input type="password" name="password_confirm" class="form-control form-control-lg"
                       placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">
                <i class="fas fa-save me-2"></i>حفظ كلمة المرور الجديدة
            </button>
        </form>
        <?php else: ?>
        <div class="alert alert-danger">الرابط غير صالح أو منتهي الصلاحية.</div>
        <a href="<?= BASE_URL ?>/forgot-password" class="btn btn-primary w-100">طلب رابط جديد</a>
        <?php endif; ?>

        <div class="text-center mt-3">
            <a href="<?= BASE_URL ?>/login" class="text-muted small">
                <i class="fas fa-arrow-right me-1"></i>العودة لتسجيل الدخول
            </a>
        </div>
    </div>
</div>

<style>
.auth-page-wrapper { min-height:calc(100vh - 65px); display:flex; align-items:center; justify-content:center; background:linear-gradient(135deg,#0D47A1 0%,#1565C0 100%); padding:2rem 1rem; }
.auth-card { background:#fff; border-radius:20px; padding:2rem; width:100%; max-width:420px; box-shadow:0 20px 60px rgba(0,0,0,0.25); }
.auth-icon { width:70px; height:70px; background:linear-gradient(135deg,#1565C0,#0D47A1); border-radius:20px; display:flex; align-items:center; justify-content:center; font-size:1.8rem; color:#fff; margin:0 auto; }
</style>
