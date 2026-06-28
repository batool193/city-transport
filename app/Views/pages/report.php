<?php $pageTitle = 'الإبلاغ عن مشكلة'; ?>

<div class="container py-4" style="max-width:700px">
    <div class="d-flex align-items-center gap-3 mb-4">
        <div style="width:50px;height:50px;border-radius:12px;background:#fee2e2;display:flex;align-items:center;justify-content:center">
            <i class="fas fa-flag text-danger fa-lg"></i>
        </div>
        <div>
            <h2 class="fw-black mb-0">الإبلاغ عن مشكلة</h2>
            <p class="text-muted mb-0 small">ساعدنا في تحسين الخدمة بالإبلاغ عن أي مشكلة</p>
        </div>
    </div>

    <?php foreach ($_SESSION['flash'] ?? [] as $msg): ?>
    <div class="alert alert-<?= $msg['type'] === 'error' ? 'danger' : 'success' ?>">
        <?= htmlspecialchars($msg['message']) ?>
    </div>
    <?php endforeach; unset($_SESSION['flash']); ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="<?= BASE_URL ?>/report" method="POST">
                <input type="hidden" name="ct_csrf_token" value="<?= $csrfToken ?>">

                <!-- Type -->
                <div class="mb-4">
                    <label class="form-label fw-bold">نوع المشكلة <span class="text-danger">*</span></label>
                    <div class="row g-2">
                        <?php
                        $reportTypes = [
                            'delay'            => ['fas fa-clock',           'تأخير في الموعد',    'warning'],
                            'accident'         => ['fas fa-car-crash',       'حادث مروري',         'danger'],
                            'breakdown'        => ['fas fa-tools',           'عطل في المركبة',     'secondary'],
                            'overcrowding'     => ['fas fa-people-arrows',   'ازدحام شديد',        'info'],
                            'safety_issue'     => ['fas fa-shield-alt',      'مشكلة أمان',         'dark'],
                            'driver_behavior'  => ['fas fa-user-times',      'سلوك السائق',        'danger'],
                            'route_deviation'  => ['fas fa-random',          'انحراف عن المسار',   'warning'],
                            'station_problem'  => ['fas fa-map-marker-times','مشكلة في المحطة',    'secondary'],
                            'other'            => ['fas fa-ellipsis-h',      'أخرى',               'light'],
                        ];
                        foreach ($reportTypes as $val => [$icon, $label, $color]):
                        ?>
                        <div class="col-4 col-md-3">
                            <input type="radio" name="type" value="<?= $val ?>" id="type_<?= $val ?>"
                                   class="report-type-radio d-none"
                                   <?= (($_GET['type'] ?? '') === $val || ($_POST['type'] ?? '') === $val) ? 'checked' : '' ?>>
                            <label for="type_<?= $val ?>" class="report-type-label d-block text-center p-2 border rounded cursor-pointer">
                                <i class="<?= $icon ?> fa-lg mb-1 d-block text-<?= $color === 'light' ? 'muted' : $color ?>"></i>
                                <small class="d-block"><?= $label ?></small>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Route -->
                <div class="mb-3">
                    <label class="form-label fw-bold">الخط المتأثر <span class="text-muted fw-normal">(اختياري)</span></label>
                    <select name="route_id" class="form-select">
                        <option value="">اختر الخط...</option>
                        <?php foreach ($routes as $r): ?>
                        <option value="<?= $r['id'] ?>"
                            <?= (($_GET['route_id'] ?? '') == $r['id'] || ($_POST['route_id'] ?? '') == $r['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($r['code']) ?> — <?= htmlspecialchars($r['name_ar']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Station -->
                <div class="mb-3">
                    <label class="form-label fw-bold">المحطة المتأثرة <span class="text-muted fw-normal">(اختياري)</span></label>
                    <select name="station_id" class="form-select">
                        <option value="">اختر المحطة...</option>
                        <?php foreach ($stations as $st): ?>
                        <option value="<?= $st['id'] ?>"
                            <?= (($_GET['station_id'] ?? '') == $st['id'] || ($_POST['station_id'] ?? '') == $st['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($st['name_ar']) ?> (<?= htmlspecialchars($st['code']) ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Severity -->
                <div class="mb-3">
                    <label class="form-label fw-bold">درجة الخطورة</label>
                    <select name="severity" class="form-select">
                        <option value="low">منخفضة</option>
                        <option value="medium" selected>متوسطة</option>
                        <option value="high">مرتفعة</option>
                        <option value="critical">حرجة</option>
                    </select>
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label fw-bold">وصف المشكلة <span class="text-danger">*</span></label>
                    <textarea name="description" class="form-control" rows="4"
                              placeholder="صف المشكلة بتفصيل لمساعدتنا في حلها..."
                              required minlength="10" maxlength="2000"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                </div>

                <!-- Reporter name (optional if not logged in) -->
                <?php if (!\App\Core\Auth::check()): ?>
                <div class="mb-3">
                    <label class="form-label fw-bold">اسمك <span class="text-muted fw-normal">(اختياري)</span></label>
                    <input type="text" name="reporter_name" class="form-control"
                           placeholder="الاسم..."
                           value="<?= htmlspecialchars($_POST['reporter_name'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">رقم هاتفك <span class="text-muted fw-normal">(اختياري)</span></label>
                    <input type="tel" name="reporter_phone" class="form-control"
                           placeholder="09XXXXXXXX"
                           value="<?= htmlspecialchars($_POST['reporter_phone'] ?? '') ?>">
                </div>
                <?php endif; ?>

                <button type="submit" class="btn btn-danger btn-lg w-100 fw-bold">
                    <i class="fas fa-paper-plane me-2"></i>إرسال البلاغ
                </button>
                <p class="text-muted small text-center mt-2">
                    سيتم مراجعة البلاغ من قبل فريق العمل في أسرع وقت ممكن
                </p>
            </form>
        </div>
    </div>

    <?php if (\App\Core\Auth::check()): ?>
    <div class="text-center mt-3">
        <a href="<?= BASE_URL ?>/my-reports" class="text-muted small">
            <i class="fas fa-list me-1"></i>عرض بلاغاتي السابقة
        </a>
    </div>
    <?php endif; ?>
</div>

<style>
.report-type-label {
    cursor: pointer; transition: all 0.15s;
    user-select: none;
}
.report-type-label:hover { background: #f8faff; border-color: #1565C0 !important; }
.report-type-radio:checked + .report-type-label {
    background: #eff6ff; border-color: #1565C0 !important;
    box-shadow: 0 0 0 2px #1565C0;
}
</style>
