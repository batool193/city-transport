<?php $pageTitle = 'تسجيل الدخول'; ?>

<div class="auth-page-wrapper">
    <div class="auth-card">
        <!-- Logo -->
        <div class="auth-logo text-center mb-4">
            <div class="auth-icon">
                <i class="fas fa-bus-alt"></i>
            </div>
            <h4 class="fw-black mt-3 mb-1">خطوط وسائل النقل</h4>
            <p class="text-muted small">مدينة حمص — نظام التتبع الفوري</p>
        </div>

        <!-- Flash Messages -->
        <?php foreach ($_SESSION['flash'] ?? [] as $msg): ?>
        <div class="alert alert-<?= $msg['type'] === 'error' ? 'danger' : 'success' ?> alert-dismissible">
            <?= htmlspecialchars($msg['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endforeach; unset($_SESSION['flash']); ?>

        <!-- Login Form -->
        <form action="<?= BASE_URL ?>/auth/login" method="POST">
            <input type="hidden" name="ct_csrf_token" value="<?= $csrfToken ?>">

            <div class="mb-3">
                <label class="form-label fw-bold">البريد الإلكتروني</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control form-control-lg"
                           placeholder="example@email.com"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">كلمة المرور</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" id="passwordInput"
                           class="form-control form-control-lg"
                           placeholder="••••••••" required>
                    <button type="button" class="btn btn-outline-secondary"
                            onclick="togglePassword()">
                        <i class="fas fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
                    <label class="form-check-label small" for="rememberMe">تذكرني</label>
                </div>
                <a href="<?= BASE_URL ?>/auth/forgot" class="text-muted small">
                    نسيت كلمة المرور؟
                </a>
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">
                <i class="fas fa-sign-in-alt me-2"></i>
                تسجيل الدخول
            </button>
        </form>

        <div class="text-center mt-4">
            <p class="text-muted small mb-2">ليس لديك حساب؟</p>
            <a href="<?= BASE_URL ?>/auth/register" class="btn btn-outline-primary">
                <i class="fas fa-user-plus me-2"></i>إنشاء حساب جديد
            </a>
        </div>

        <div class="text-center mt-3">
            <a href="<?= BASE_URL ?>/" class="text-muted small">
                <i class="fas fa-arrow-right me-1"></i>العودة للصفحة الرئيسية
            </a>
        </div>
    </div>
</div>

<style>
.auth-page-wrapper {
    min-height: calc(100vh - 65px);
    display: flex; align-items: center; justify-content: center;
    background: linear-gradient(135deg, #0D47A1 0%, #1565C0 40%, #1976D2 100%);
    padding: 2rem 1rem;
}
.auth-card {
    background: #fff;
    border-radius: 20px;
    padding: 2rem;
    width: 100%; max-width: 420px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.25);
}
.auth-icon {
    width: 70px; height: 70px;
    background: linear-gradient(135deg, #1565C0, #0D47A1);
    border-radius: 20px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.8rem; color: #fff;
    margin: 0 auto;
    box-shadow: 0 8px 20px rgba(21,101,192,0.4);
}
</style>

<script>
function togglePassword() {
    const input = document.getElementById('passwordInput');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'fas fa-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'fas fa-eye';
    }
}
</script>
