<?php $pageTitle = '404 - الصفحة غير موجودة'; ?>

<div class="container text-center py-5 my-5">
    <div class="mb-4">
        <div style="font-size:6rem;font-weight:900;color:#e2e8f0;line-height:1">404</div>
        <i class="fas fa-map-signs fa-4x text-muted mb-3 d-block" style="margin-top:-1rem;opacity:0.3"></i>
    </div>
    <h2 class="fw-black mb-2">الصفحة غير موجودة</h2>
    <p class="text-muted mb-4">
        عذراً، الصفحة التي تبحث عنها غير موجودة أو تم نقلها.
    </p>
    <div class="d-flex gap-3 justify-content-center flex-wrap">
        <a href="<?= BASE_URL ?>/" class="btn btn-primary btn-lg px-4">
            <i class="fas fa-home me-2"></i>الصفحة الرئيسية
        </a>
        <a href="javascript:history.back()" class="btn btn-outline-secondary btn-lg px-4">
            <i class="fas fa-arrow-right me-2"></i>الصفحة السابقة
        </a>
        <a href="<?= BASE_URL ?>/routes" class="btn btn-outline-primary btn-lg px-4">
            <i class="fas fa-route me-2"></i>استعراض الخطوط
        </a>
    </div>
</div>
