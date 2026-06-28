<?php $pageTitle = 'التقييمات والآراء'; ?>

<div class="container py-4">
    <div class="row">
        <!-- Feedback Form -->
        <div class="col-lg-4 order-lg-2 mb-4 mb-lg-0">
            <div class="card border-0 shadow-sm position-sticky" style="top:80px">
                <div class="card-header bg-warning text-dark fw-bold">
                    <i class="fas fa-star me-2"></i>
                    أضف تقييمك
                </div>
                <div class="card-body">
                    <?php if (!\App\Core\Auth::check()): ?>
                    <div class="text-center py-3">
                        <i class="fas fa-user-lock fa-2x text-muted mb-2 d-block"></i>
                        <p class="text-muted small">يجب تسجيل الدخول لإضافة تقييم</p>
                        <a href="<?= BASE_URL ?>/login" class="btn btn-primary btn-sm">
                            <i class="fas fa-sign-in-alt me-1"></i>تسجيل الدخول
                        </a>
                    </div>
                    <?php else: ?>

                    <?php foreach ($_SESSION['flash'] ?? [] as $msg): ?>
                    <div class="alert alert-<?= $msg['type'] === 'error' ? 'danger' : 'success' ?> py-2">
                        <small><?= htmlspecialchars($msg['message']) ?></small>
                    </div>
                    <?php endforeach; unset($_SESSION['flash']); ?>

                    <form action="<?= BASE_URL ?>/feedback" method="POST" id="feedbackForm">
                        <input type="hidden" name="ct_csrf_token" value="<?= $csrfToken ?>">

                        <!-- Route -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">الخط (اختياري)</label>
                            <select name="route_id" class="form-select form-select-sm">
                                <option value="">اختر الخط...</option>
                                <?php foreach ($routes as $r): ?>
                                <option value="<?= $r['id'] ?>"
                                    <?= (($_GET['route_id'] ?? '') == $r['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($r['code']) ?> — <?= htmlspecialchars($r['name_ar']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Overall Rating -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">التقييم العام <span class="text-danger">*</span></label>
                            <div class="star-picker" id="ratingPicker">
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                <input type="radio" name="rating_overall" value="<?= $i ?>" id="star<?= $i ?>">
                                <label for="star<?= $i ?>" title="<?= $i ?> نجوم">
                                    <i class="fas fa-star"></i>
                                </label>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <!-- Sub Ratings -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">تقييمات تفصيلية</label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="form-label small text-muted">الالتزام بالمواعيد</label>
                                    <select name="rating_punctuality" class="form-select form-select-sm">
                                        <option value="">—</option>
                                        <?php for($i=1;$i<=5;$i++): ?>
                                        <option value="<?= $i ?>"><?= $i ?> ⭐</option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small text-muted">النظافة</label>
                                    <select name="rating_cleanliness" class="form-select form-select-sm">
                                        <option value="">—</option>
                                        <?php for($i=1;$i<=5;$i++): ?>
                                        <option value="<?= $i ?>"><?= $i ?> ⭐</option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small text-muted">سلوك السائق</label>
                                    <select name="rating_driver" class="form-select form-select-sm">
                                        <option value="">—</option>
                                        <?php for($i=1;$i<=5;$i++): ?>
                                        <option value="<?= $i ?>"><?= $i ?> ⭐</option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small text-muted">الأمان</label>
                                    <select name="rating_safety" class="form-select form-select-sm">
                                        <option value="">—</option>
                                        <?php for($i=1;$i<=5;$i++): ?>
                                        <option value="<?= $i ?>"><?= $i ?> ⭐</option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Comment -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">تعليقك</label>
                            <textarea name="comment" class="form-control" rows="3"
                                      placeholder="شاركنا تجربتك..."
                                      maxlength="1000"></textarea>
                        </div>

                        <!-- Anonymous -->
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="is_anonymous" id="isAnon">
                            <label class="form-check-label small" for="isAnon">نشر بشكل مجهول</label>
                        </div>

                        <button type="submit" class="btn btn-warning w-100 fw-bold">
                            <i class="fas fa-paper-plane me-2"></i>إرسال التقييم
                        </button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Feedback List -->
        <div class="col-lg-8 order-lg-1">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h2 class="fw-black mb-1">
                        <i class="fas fa-star text-warning me-2"></i>آراء المستخدمين
                    </h2>
                    <p class="text-muted mb-0">
                        <?= $totalFeedback ?? 0 ?> تقييم
                        <?php if (!empty($avgRating)): ?>
                        · متوسط
                        <?php for($i=1;$i<=5;$i++): ?>
                        <i class="fas fa-star <?= $i <= round($avgRating) ? 'text-warning' : 'text-muted' ?>" style="font-size:0.8rem"></i>
                        <?php endfor; ?>
                        <?= number_format($avgRating, 1) ?>
                        <?php endif; ?>
                    </p>
                </div>
            </div>

            <!-- Filter -->
            <form method="GET" class="d-flex gap-2 mb-4 flex-wrap">
                <select name="route_id" class="form-select form-select-sm w-auto">
                    <option value="">كل الخطوط</option>
                    <?php foreach ($routes as $r): ?>
                    <option value="<?= $r['id'] ?>" <?= (($_GET['route_id'] ?? '') == $r['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($r['code']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <select name="rating" class="form-select form-select-sm w-auto">
                    <option value="">كل التقييمات</option>
                    <?php for($i=5;$i>=1;$i--): ?>
                    <option value="<?= $i ?>" <?= (($_GET['rating'] ?? '') == $i) ? 'selected' : '' ?>>
                        <?= str_repeat('⭐', $i) ?>
                    </option>
                    <?php endfor; ?>
                </select>
                <button type="submit" class="btn btn-sm btn-outline-secondary">تصفية</button>
                <?php if (!empty($_GET['route_id']) || !empty($_GET['rating'])): ?>
                <a href="<?= BASE_URL ?>/feedback" class="btn btn-sm btn-outline-danger">إلغاء</a>
                <?php endif; ?>
            </form>

            <?php if (empty($feedback)): ?>
            <div class="text-center py-5">
                <i class="fas fa-comment-slash fa-4x text-muted mb-3 d-block"></i>
                <p class="text-muted">لا توجد تقييمات حتى الآن. كن أول من يقيّم!</p>
            </div>
            <?php else: ?>
            <div class="row g-3">
                <?php foreach ($feedback as $fb): ?>
                <div class="col-md-6">
                    <div class="feedback-card h-100">
                        <!-- Header -->
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="star-rating">
                                <?php for($i=1;$i<=5;$i++): ?>
                                <i class="fas fa-star <?= $i <= ($fb['rating_overall'] ?? 0) ? 'text-warning' : 'text-muted' ?>"></i>
                                <?php endfor; ?>
                                <small class="text-muted ms-1"><?= number_format($fb['rating_overall'] ?? 0, 1) ?></small>
                            </div>
                            <?php if ($fb['route_code']): ?>
                            <span class="badge bg-primary">
                                <?= htmlspecialchars($fb['route_code']) ?>
                            </span>
                            <?php endif; ?>
                        </div>

                        <!-- Comment -->
                        <?php if ($fb['comment']): ?>
                        <p class="text-dark small mb-2">
                            "<?= htmlspecialchars(mb_substr($fb['comment'], 0, 150)) ?><?= mb_strlen($fb['comment']) > 150 ? '...' : '' ?>"
                        </p>
                        <?php endif; ?>

                        <!-- Sub-ratings -->
                        <?php if ($fb['rating_punctuality'] || $fb['rating_cleanliness']): ?>
                        <div class="d-flex gap-2 flex-wrap mb-2">
                            <?php if ($fb['rating_punctuality']): ?>
                            <small class="text-muted">
                                <i class="fas fa-clock me-1"></i>
                                <?= $fb['rating_punctuality'] ?>/5
                            </small>
                            <?php endif; ?>
                            <?php if ($fb['rating_cleanliness']): ?>
                            <small class="text-muted">
                                <i class="fas fa-broom me-1"></i>
                                <?= $fb['rating_cleanliness'] ?>/5
                            </small>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>

                        <!-- User + Date -->
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <small class="text-muted">
                                <i class="fas fa-user-circle me-1"></i>
                                <?= $fb['is_anonymous'] ? 'مستخدم مجهول' : htmlspecialchars($fb['user_name'] ?? 'مستخدم') ?>
                            </small>
                            <small class="text-muted" data-time="<?= $fb['created_at'] ?>">
                                <?= date('d/m/Y', strtotime($fb['created_at'])) ?>
                            </small>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if (isset($pagination) && $pagination['total_pages'] > 1): ?>
            <nav class="mt-4">
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                    <li class="page-item <?= $i === ($pagination['current_page'] ?? 1) ? 'active' : '' ?>">
                        <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"><?= $i ?></a>
                    </li>
                    <?php endfor; ?>
                </ul>
            </nav>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
/* Star Picker */
.star-picker { display: flex; flex-direction: row-reverse; justify-content: flex-end; gap: 2px; }
.star-picker input { display: none; }
.star-picker label { font-size: 1.6rem; color: #d1d5db; cursor: pointer; transition: color 0.15s; }
.star-picker input:checked ~ label,
.star-picker label:hover,
.star-picker label:hover ~ label { color: #f59e0b; }
</style>

<script>
// Prevent form submit without rating
document.getElementById('feedbackForm')?.addEventListener('submit', function(e) {
    const rating = document.querySelector('[name="rating_overall"]:checked');
    if (!rating) {
        e.preventDefault();
        alert('يرجى اختيار تقييم (1-5 نجوم)');
    }
});
</script>
