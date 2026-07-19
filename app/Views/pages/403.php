<?php $pageTitle = '403 - غير مصرح'; ?>

<div class="container text-center py-5 my-5">
    <div class="mb-4">
        <div style="font-size:6rem;font-weight:900;color:#fee2e2;line-height:1">403</div>
        <i class="fas fa-ban fa-4x text-danger mb-3 d-block" style="margin-top:-1rem;opacity:0.4"></i>
    </div>
    <h2 class="fw-black mb-2 text-danger">غير مصرح بالوصول</h2>
    <p class="text-muted mb-4">
        ليس لديك صلاحية للوصول إلى هذه الصفحة.
        <?php if (!\App\Core\Auth::check()): ?>
        يرجى تسجيل الدخول أولاً.
        <?php endif; ?>
    </p>
    <div class="d-flex gap-3 justify-content-center flex-wrap">
        <?php if (!\App\Core\Auth::check()): ?>
        <a href="<?= BASE_URL ?>/login" class="btn btn-primary btn-lg px-4">
            <i class="fas fa-sign-in-alt me-2"></i>تسجيل الدخول
        </a>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>/" class="btn btn-outline-secondary btn-lg px-4">
            <i class="fas fa-home me-2"></i>الصفحة الرئيسية
        </a>
    </div>
</div>
