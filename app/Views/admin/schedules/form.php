<?php
$isEdit     = !empty($schedule);
$pageTitle  = $isEdit ? 'تعديل جدول' : 'إضافة جدول زمني';
$activeMenu = 'schedules';
$breadcrumbs = [
    ['label' => 'الجداول الزمنية', 'url' => BASE_URL . '/admin/schedules'],
    ['label' => $pageTitle]
];
?>

<div class="page-header">
    <h2><?= $pageTitle ?></h2>
    <a href="<?= BASE_URL ?>/admin/schedules" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-right me-1"></i>العودة
    </a>
</div>

<div class="row justify-content-center">
<div class="col-lg-7">
<form action="<?= BASE_URL ?>/admin/schedules/<?= $isEdit ? $schedule['id'] . '/update' : 'store' ?>"
      method="POST">
    <input type="hidden" name="ct_csrf_token" value="<?= $csrfToken ?>">

    <div class="admin-form-card">
        <div class="form-section-title"><i class="fas fa-clock me-2"></i>بيانات الجدول</div>

        <div class="mb-3">
            <label class="form-label">الخط <span class="text-danger">*</span></label>
            <select name="route_id" class="form-select" required>
                <option value="">اختر الخط...</option>
                <?php foreach ($routes as $r): ?>
                <option value="<?= $r['id'] ?>"
                    <?= ($schedule['route_id'] ?? $_GET['route_id'] ?? '') == $r['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($r['code']) ?> — <?= htmlspecialchars($r['name_ar']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">وقت الانطلاق <span class="text-danger">*</span></label>
                <input type="time" name="departure_time" class="form-control"
                       value="<?= $schedule['departure_time'] ?? '06:00' ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">وقت الوصول</label>
                <input type="time" name="arrival_time" class="form-control"
                       value="<?= $schedule['arrival_time'] ?? '' ?>">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">أيام التشغيل</label>
            <div class="d-flex flex-wrap gap-2">
                <?php
                $daysOfWeek = ['sat'=>'السبت','sun'=>'الأحد','mon'=>'الاثنين','tue'=>'الثلاثاء','wed'=>'الأربعاء','thu'=>'الخميس','fri'=>'الجمعة'];
                $activeDays = explode(',', $schedule['days_of_week'] ?? 'sat,sun,mon,tue,wed,thu,fri');
                foreach ($daysOfWeek as $val => $label):
                ?>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox"
                           name="days[]" value="<?= $val ?>" id="day_<?= $val ?>"
                           <?= in_array($val, $activeDays) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="day_<?= $val ?>"><?= $label ?></label>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="mt-2">
                <button type="button" class="btn btn-sm btn-outline-secondary"
                        onclick="checkAll(true)">تحديد الكل</button>
                <button type="button" class="btn btn-sm btn-outline-secondary"
                        onclick="checkAll(false)">إلغاء الكل</button>
                <button type="button" class="btn btn-sm btn-outline-secondary"
                        onclick="checkWeekdays()">أيام الأسبوع فقط</button>
            </div>
        </div>

        <div class="mb-3">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" id="isActive"
                       <?= ($schedule['is_active'] ?? 1) ? 'checked' : '' ?>>
                <label class="form-check-label" for="isActive">مفعّل</label>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-2"></i><?= $isEdit ? 'تحديث' : 'إضافة' ?>
            </button>
            <a href="<?= BASE_URL ?>/admin/schedules" class="btn btn-outline-secondary">إلغاء</a>
        </div>
    </div>
</form>
</div>
</div>

<script>
function checkAll(checked) {
    document.querySelectorAll('[name="days[]"]').forEach(cb => cb.checked = checked);
}
function checkWeekdays() {
    const weekdays = ['sat','sun','mon','tue','wed','thu'];
    document.querySelectorAll('[name="days[]"]').forEach(cb => {
        cb.checked = weekdays.includes(cb.value);
    });
}
</script>
