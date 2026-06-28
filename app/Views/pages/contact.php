<?php $pageTitle = 'تواصل معنا'; ?>

<div class="container py-5" style="max-width:860px">

    <div class="text-center mb-5">
        <div class="d-inline-flex align-items-center justify-content-center mb-3"
             style="width:64px;height:64px;border-radius:16px;background:#eff6ff">
            <i class="fas fa-envelope text-primary fa-xl"></i>
        </div>
        <h2 class="fw-black mb-1">تواصل معنا</h2>
        <p class="text-muted">لديك سؤال أو اقتراح؟ نحن هنا للمساعدة</p>
    </div>

    <?php if ($flash = $_SESSION['flash'] ?? null): unset($_SESSION['flash']); ?>
    <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show mb-4">
        <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?> me-2"></i>
        <?= htmlspecialchars($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="row g-4">

        <!-- نموذج التواصل -->
        <div class="col-md-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">إرسال رسالة</h5>
                    <form method="POST" action="<?= BASE_URL ?>/contact" novalidate>
                        <input type="hidden" name="ct_csrf_token" value="<?= $this->generateCsrf() ?>">

                        <div class="mb-3">
                            <label class="form-label fw-medium">الاسم الكامل <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control"
                                   placeholder="مثال: محمد الأحمد"
                                   value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium">البريد الإلكتروني <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control"
                                   placeholder="your@email.com"
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium">الموضوع</label>
                            <select name="subject" class="form-select">
                                <option value="">— اختر الموضوع —</option>
                                <option value="suggestion">اقتراح لتحسين الخدمة</option>
                                <option value="technical">مشكلة تقنية</option>
                                <option value="complaint">شكوى</option>
                                <option value="other">أخرى</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">الرسالة <span class="text-danger">*</span></label>
                            <textarea name="message" class="form-control" rows="5"
                                      placeholder="اكتب رسالتك هنا..." required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2">
                            <i class="fas fa-paper-plane me-2"></i>إرسال الرسالة
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- معلومات الاتصال -->
        <div class="col-md-5">
            <div class="card border-0 bg-primary text-white mb-3" style="border-radius:12px">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-4 opacity-75 text-uppercase" style="font-size:.75rem;letter-spacing:.1em">
                        معلومات الاتصال
                    </h6>
                    <?php
                    $info = [
                        ['fas fa-map-marker-alt', 'العنوان',      'حمص — المعهد التقاني للحاسوب، قسم البرمجيات'],
                        ['fas fa-phone',           'الهاتف',       '+963-31-123456'],
                        ['fas fa-envelope',        'البريد',       'transport@homs.edu.sy'],
                        ['fas fa-clock',           'ساعات العمل',  'السبت – الخميس: 8ص – 4م'],
                    ];
                    foreach ($info as [$icon, $label, $value]):
                    ?>
                    <div class="d-flex gap-3 mb-3">
                        <div style="width:36px;height:36px;border-radius:8px;background:rgba(255,255,255,.15);
                             display:flex;align-items:center;justify-content:center;flex-shrink:0">
                            <i class="<?= $icon ?> fa-sm"></i>
                        </div>
                        <div>
                            <div style="font-size:.7rem;opacity:.7"><?= $label ?></div>
                            <div class="fw-medium small"><?= $value ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">روابط مفيدة</h6>
                    <div class="d-flex flex-column gap-2">
                        <a href="<?= BASE_URL ?>/report" class="btn btn-outline-danger btn-sm text-start">
                            <i class="fas fa-flag me-2"></i>أبلغ عن مشكلة في الخدمة
                        </a>
                        <a href="<?= BASE_URL ?>/feedback" class="btn btn-outline-warning btn-sm text-start">
                            <i class="fas fa-star me-2"></i>قيّم جودة الخدمة
                        </a>
                        <a href="<?= BASE_URL ?>/map" class="btn btn-outline-primary btn-sm text-start">
                            <i class="fas fa-map me-2"></i>خريطة الخطوط التفاعلية
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
