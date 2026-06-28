<?php $pageTitle = 'تقييمات الخط — ' . htmlspecialchars($route['code'] ?? ''); ?>

<div class="container py-5" style="max-width:860px">

    <!-- رأس الصفحة -->
    <div class="d-flex align-items-center gap-3 mb-5">
        <a href="<?= BASE_URL ?>/routes/<?= $route['id'] ?>" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-right me-1"></i>العودة للخط
        </a>
        <?php if ($route): ?>
        <span class="badge fw-bold fs-5 px-3 py-2"
              style="background:<?= htmlspecialchars($route['color_hex'] ?? '#1565C0') ?>;color:<?= htmlspecialchars($route['text_color_hex'] ?? '#fff') ?>">
            <?= htmlspecialchars($route['code']) ?>
        </span>
        <div>
            <h4 class="fw-black mb-0"><?= htmlspecialchars($route['name_ar'] ?? '') ?></h4>
            <p class="text-muted small mb-0">تقييمات المستخدمين</p>
        </div>
        <?php endif; ?>
    </div>

    <?php if (empty($feedback)): ?>
    <div class="text-center py-5">
        <i class="fas fa-star fa-3x text-muted mb-3 d-block opacity-25"></i>
        <h5 class="text-muted">لا توجد تقييمات لهذا الخط بعد</h5>
        <p class="text-muted">كن أول من يقيّم!</p>
        <a href="<?= BASE_URL ?>/feedback" class="btn btn-warning px-4">
            <i class="fas fa-star me-2"></i>أضف تقييمك
        </a>
    </div>
    <?php else: ?>

    <!-- ملخص التقييمات -->
    <?php
    $avgOverall  = round(array_sum(array_column($feedback, 'rating_overall'))  / count($feedback), 1);
    $avgPunct    = round(array_sum(array_column($feedback, 'rating_punctuality')) / count($feedback), 1);
    $avgComfort  = round(array_sum(array_column($feedback, 'rating_comfort'))  / count($feedback), 1);
    ?>
    <div class="card border-0 shadow-sm mb-5">
        <div class="card-body p-4">
            <div class="row g-4 text-center">
                <div class="col-4">
                    <div style="font-size:3rem;font-weight:900;color:#f59e0b;line-height:1"><?= $avgOverall ?></div>
                    <div class="text-warning fs-5">
                        <?php for ($i=1;$i<=5;$i++): ?>
                        <i class="fas fa-star<?= $i <= round($avgOverall) ? '' : '-half-alt' ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <div class="text-muted small mt-1">التقييم العام<br><?= count($feedback) ?> تقييم</div>
                </div>
                <div class="col-4 border-start border-end">
                    <div style="font-size:3rem;font-weight:900;color:#3b82f6;line-height:1"><?= $avgPunct ?></div>
                    <div class="text-primary fs-5">
                        <?php for ($i=1;$i<=5;$i++): ?>
                        <i class="fas fa-star<?= $i <= round($avgPunct) ? '' : '' ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <div class="text-muted small mt-1">الالتزام بالمواعيد</div>
                </div>
                <div class="col-4">
                    <div style="font-size:3rem;font-weight:900;color:#22c55e;line-height:1"><?= $avgComfort ?></div>
                    <div class="text-success fs-5">
                        <?php for ($i=1;$i<=5;$i++): ?>
                        <i class="fas fa-star<?= $i <= round($avgComfort) ? '' : '' ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <div class="text-muted small mt-1">مستوى الراحة</div>
                </div>
            </div>
        </div>
    </div>

    <!-- قائمة التقييمات -->
    <div class="d-flex flex-column gap-3">
        <?php foreach ($feedback as $fb): ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:36px;height:36px;border-radius:50%;background:#eff6ff;
                             display:flex;align-items:center;justify-content:center;font-weight:700;color:#1565C0">
                            <?= mb_substr($fb['user_name'] ?? '?', 0, 1) ?>
                        </div>
                        <div>
                            <div class="fw-medium small"><?= htmlspecialchars($fb['user_name'] ?? 'مجهول') ?></div>
                            <div class="text-muted" style="font-size:.7rem">
                                <?= date('Y/m/d', strtotime($fb['created_at'])) ?>
                            </div>
                        </div>
                    </div>
                    <div class="text-warning">
                        <?php for ($i=1;$i<=5;$i++): ?>
                        <i class="fas fa-star<?= $i <= $fb['rating_overall'] ? '' : ' text-muted opacity-25' ?>"></i>
                        <?php endfor; ?>
                    </div>
                </div>
                <?php if (!empty($fb['comment'])): ?>
                <p class="mb-2" style="font-size:.9rem;line-height:1.7">
                    <?= htmlspecialchars($fb['comment']) ?>
                </p>
                <?php endif; ?>
                <div class="d-flex gap-3 flex-wrap">
                    <small class="text-muted">
                        <i class="fas fa-clock text-primary me-1"></i>
                        المواعيد: <strong class="text-dark"><?= $fb['rating_punctuality'] ?>/5</strong>
                    </small>
                    <small class="text-muted">
                        <i class="fas fa-couch text-success me-1"></i>
                        الراحة: <strong class="text-dark"><?= $fb['rating_comfort'] ?>/5</strong>
                    </small>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="text-center mt-4">
        <a href="<?= BASE_URL ?>/feedback" class="btn btn-warning px-5">
            <i class="fas fa-star me-2"></i>أضف تقييمك أنت أيضاً
        </a>
    </div>

    <?php endif; ?>
</div>
