<?php $pageTitle = 'الإشعارات'; ?>

<div class="container py-4" style="max-width:700px">
    <h2 class="fw-black mb-4">
        <i class="fas fa-bell text-primary me-2"></i>الإشعارات
    </h2>

    <?php if (empty($notifications)): ?>
    <div class="text-center py-5">
        <i class="fas fa-bell-slash fa-4x text-muted mb-3 d-block opacity-30"></i>
        <h5 class="text-muted">لا توجد إشعارات</h5>
    </div>
    <?php else: ?>
    <div class="d-flex flex-column gap-2">
        <?php foreach ($notifications as $notif): ?>
        <?php
        $iconMap = [
            'alert'   => ['fas fa-exclamation-triangle text-warning', '#fff7ed'],
            'info'    => ['fas fa-info-circle text-primary',           '#eff6ff'],
            'success' => ['fas fa-check-circle text-success',          '#f0fdf4'],
            'warning' => ['fas fa-exclamation-circle text-orange',     '#fff7ed'],
        ];
        [$icon, $bg] = $iconMap[$notif['type']] ?? ['fas fa-bell text-muted', '#f9fafb'];
        ?>
        <div class="d-flex gap-3 p-3 rounded border" style="background:<?= $bg ?>">
            <div style="width:38px;height:38px;border-radius:50%;background:rgba(255,255,255,0.7);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="<?= $icon ?>"></i>
            </div>
            <div class="flex-1">
                <div class="fw-bold"><?= htmlspecialchars($notif['title_ar']) ?></div>
                <?php if ($notif['message_ar']): ?>
                <p class="text-muted small mb-0 mt-1"><?= htmlspecialchars($notif['message_ar']) ?></p>
                <?php endif; ?>
            </div>
            <small class="text-muted text-nowrap"><?= date('d/m H:i', strtotime($notif['created_at'])) ?></small>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
