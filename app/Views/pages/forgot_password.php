<?php $pageTitle = 'استعادة كلمة المرور'; ?>

<div class="auth-page-wrapper">
    <div class="auth-card">
        <div class="text-center mb-4">
            <div class="auth-icon"><i class="fas fa-key"></i></div>
            <h4 class="fw-black mt-3 mb-1">استعادة كلمة المرور</h4>
            <p class="text-muted small">أدخل بريدك الإلكتروني وسنرسل لك رابط الاستعادة</p>
        </div>

        <?php foreach ($_SESSION['flash'] ?? [] as $msg): ?>
        <div class="alert alert-<?= $msg['type'] === 'error' ? 'danger' : 'success' ?>">
            <?= htmlspecialchars($msg['message']) ?>
        </div>
        <?php endforeach; unset($_SESSION['flash']); ?>

        <form action="<?= BASE_URL ?>/forgot-password" method="POST">
            <input type="hidden" name="ct_csrf_token" value="<?= $csrfToken ?>">
            <div class="mb-3">
                <label class="form-label fw-bold">البريد الإلكتروني</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control form-control-lg"
                           placeholder="example@email.com" required autofocus>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">
                <i class="fas fa-paper-plane me-2"></i>إرسال رابط الاستعادة
            </button>
        </form>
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
