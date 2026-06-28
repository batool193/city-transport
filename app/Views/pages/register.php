<?php $pageTitle = 'إنشاء حساب'; ?>

<div class="auth-page-wrapper">
    <div class="auth-card">
        <div class="auth-logo text-center mb-4">
            <div class="auth-icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <h4 class="fw-black mt-3 mb-1">إنشاء حساب جديد</h4>
            <p class="text-muted small">انضم لمنصة نقل حمص</p>
        </div>

        <?php foreach ($_SESSION['flash'] ?? [] as $msg): ?>
        <div class="alert alert-<?= $msg['type'] === 'error' ? 'danger' : htmlspecialchars($msg['type']) ?> alert-dismissible fade show">
            <?= htmlspecialchars($msg['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endforeach; ?>

        <form action="<?= BASE_URL ?>/auth/register" method="POST" novalidate>
            <input type="hidden" name="ct_csrf_token" value="<?= $csrfToken ?>">

            <div class="mb-3">
                <label class="form-label fw-bold">الاسم الكامل</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" name="full_name" class="form-control"
                           placeholder="محمد أحمد"
                           value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>"
                           required minlength="3" maxlength="100">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">البريد الإلكتروني</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control"
                           placeholder="example@email.com"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">رقم الهاتف <span class="text-muted fw-normal">(اختياري)</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                    <input type="tel" name="phone" class="form-control"
                           placeholder="09XXXXXXXX"
                           value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">كلمة المرور</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" id="pass1"
                           class="form-control"
                           placeholder="8 أحرف على الأقل"
                           required minlength="8">
                    <button type="button" class="btn btn-outline-secondary" onclick="togglePass('pass1','eye1')">
                        <i class="fas fa-eye" id="eye1"></i>
                    </button>
                </div>
                <div class="form-text">يجب أن تكون 8 أحرف على الأقل</div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">تأكيد كلمة المرور</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password_confirm" id="pass2"
                           class="form-control" placeholder="••••••••" required>
                    <button type="button" class="btn btn-outline-secondary" onclick="togglePass('pass2','eye2')">
                        <i class="fas fa-eye" id="eye2"></i>
                    </button>
                </div>
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="agree_terms" id="agreeTerms" required>
                <label class="form-check-label small" for="agreeTerms">
                    أوافق على <a href="#" class="text-primary">شروط الاستخدام وسياسة الخصوصية</a>
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">
                <i class="fas fa-user-plus me-2"></i>إنشاء الحساب
            </button>
        </form>

        <div class="text-center mt-4">
            <p class="text-muted small mb-2">لديك حساب بالفعل؟</p>
            <a href="<?= BASE_URL ?>/auth/login" class="btn btn-outline-primary">
                <i class="fas fa-sign-in-alt me-2"></i>تسجيل الدخول
            </a>
        </div>
        <div class="text-center mt-2">
            <a href="<?= BASE_URL ?>/" class="text-muted small">
                <i class="fas fa-arrow-right me-1"></i>العودة للرئيسية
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
    background: #fff; border-radius: 20px; padding: 2rem;
    width: 100%; max-width: 440px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.25);
}
.auth-icon {
    width: 70px; height: 70px;
    background: linear-gradient(135deg, #1565C0, #0D47A1);
    border-radius: 20px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.8rem; color: #fff; margin: 0 auto;
}
</style>

<script>
function togglePass(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    input.type = input.type === 'password' ? 'text' : 'password';
    icon.className = input.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
}

// Password match validation
document.querySelector('form').addEventListener('submit', function(e) {
    const p1 = document.getElementById('pass1').value;
    const p2 = document.getElementById('pass2').value;
    if (p1 !== p2) {
        e.preventDefault();
        alert('كلمات المرور غير متطابقة!');
    }
});
</script>
