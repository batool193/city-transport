<?php
$isEdit     = !empty($route);
$pageTitle  = $isEdit ? 'تعديل الخط ' . ($route['code'] ?? '') : 'إضافة خط جديد';
$activeMenu = 'routes';
$breadcrumbs = [
    ['label' => 'الخطوط', 'url' => BASE_URL . '/admin/routes'],
    ['label' => $pageTitle]
];
?>

<div class="page-header">
    <div>
        <h2>
            <?php if ($isEdit): ?>
            <span class="me-2 px-2 py-1 rounded text-white fw-black"
                  style="background:<?= htmlspecialchars($route['color_hex'] ?? '#1565C0') ?>">
                <?= htmlspecialchars($route['code']) ?>
            </span>
            <?php endif; ?>
            <?= $pageTitle ?>
        </h2>
    </div>
    <a href="<?= BASE_URL ?>/admin/routes" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-right me-1"></i>العودة
    </a>
</div>

<form action="<?= BASE_URL ?>/admin/routes/<?= $isEdit ? $route['id'] . '/update' : 'store' ?>"
      method="POST" id="routeForm">
    <input type="hidden" name="ct_csrf_token" value="<?= $csrfToken ?>">

    <div class="row g-4">
        <!-- Main Info -->
        <div class="col-lg-8">
            <div class="admin-form-card mb-4">
                <div class="form-section-title"><i class="fas fa-info-circle me-2"></i>المعلومات الأساسية</div>

                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">رمز الخط <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control"
                               value="<?= htmlspecialchars($route['code'] ?? '') ?>"
                               placeholder="H01" required maxlength="10">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">الاسم بالعربية <span class="text-danger">*</span></label>
                        <input type="text" name="name_ar" class="form-control"
                               value="<?= htmlspecialchars($route['name_ar'] ?? '') ?>"
                               required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">الاسم بالإنجليزية</label>
                        <input type="text" name="name_en" class="form-control"
                               value="<?= htmlspecialchars($route['name_en'] ?? '') ?>">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">نوع الخط <span class="text-danger">*</span></label>
                        <select name="type" class="form-select" required>
                            <?php foreach (['bus'=>'باص','minibus'=>'سرفيس','metro'=>'مترو','tram'=>'ترامواي','shared_taxi'=>'سيارة أجرة'] as $val => $label): ?>
                            <option value="<?= $val ?>" <?= ($route['type'] ?? 'bus') === $val ? 'selected' : '' ?>>
                                <?= $label ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">الحالة</label>
                        <select name="status" class="form-select">
                            <?php foreach (['active'=>'نشط','suspended'=>'معلق','maintenance'=>'صيانة','inactive'=>'متوقف'] as $val => $label): ?>
                            <option value="<?= $val ?>" <?= ($route['status'] ?? 'active') === $val ? 'selected' : '' ?>>
                                <?= $label ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">التكرار (دقيقة)</label>
                        <input type="number" name="frequency_minutes" class="form-control"
                               value="<?= $route['frequency_minutes'] ?? '' ?>"
                               min="1" max="120" placeholder="15">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">وقت بداية الخدمة</label>
                        <input type="time" name="operating_hours_start" class="form-control"
                               value="<?= $route['operating_hours_start'] ?? '06:00' ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">وقت نهاية الخدمة</label>
                        <input type="time" name="operating_hours_end" class="form-control"
                               value="<?= $route['operating_hours_end'] ?? '22:00' ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">التعرفة (ل.س)</label>
                        <input type="number" name="fare" class="form-control"
                               value="<?= $route['fare'] ?? '' ?>"
                               min="0" step="100" placeholder="1000">
                    </div>
                </div>
            </div>

            <!-- Colors -->
            <div class="admin-form-card mb-4">
                <div class="form-section-title"><i class="fas fa-palette me-2"></i>الألوان</div>
                <div class="row g-3 align-items-center">
                    <div class="col-md-4">
                        <label class="form-label">لون الخط</label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="color" name="color_hex" id="color_hex"
                                   class="form-control form-control-color"
                                   value="<?= $route['color_hex'] ?? '#1565C0' ?>">
                            <span class="color-preview" id="color_hex_preview"
                                  style="background:<?= $route['color_hex'] ?? '#1565C0' ?>"></span>
                            <input type="text" id="colorHexText" class="form-control"
                                   value="<?= $route['color_hex'] ?? '#1565C0' ?>"
                                   pattern="^#[0-9A-Fa-f]{6}$" placeholder="#1565C0">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">لون النص</label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="color" name="text_color_hex" id="text_color_hex"
                                   class="form-control form-control-color"
                                   value="<?= $route['text_color_hex'] ?? '#ffffff' ?>">
                            <span class="color-preview" id="text_color_hex_preview"
                                  style="background:<?= $route['text_color_hex'] ?? '#ffffff' ?>"></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">معاينة</label>
                        <div id="badgePreview"
                             class="px-3 py-2 rounded fw-black d-inline-block"
                             style="background:<?= $route['color_hex'] ?? '#1565C0' ?>;color:<?= $route['text_color_hex'] ?? '#fff' ?>;font-size:1.1rem">
                            <?= htmlspecialchars($route['code'] ?? 'H01') ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="admin-form-card">
                <div class="form-section-title"><i class="fas fa-align-left me-2"></i>الوصف</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">الوصف (عربي)</label>
                        <textarea name="description_ar" class="form-control" rows="3"
                                  placeholder="وصف الخط بالعربية..."><?= htmlspecialchars($route['description_ar'] ?? '') ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">الوصف (إنجليزي)</label>
                        <textarea name="description_en" class="form-control" rows="3"
                                  placeholder="Route description in English..."><?= htmlspecialchars($route['description_en'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="admin-form-card mb-4">
                <div class="form-section-title"><i class="fas fa-map me-2"></i>مسار الخط (JSON)</div>
                <textarea name="path_json" class="form-control font-monospace" rows="8"
                          placeholder='[[34.7324, 36.7211], [34.7300, 36.7180]]'
                          style="font-size:0.75rem"><?= htmlspecialchars($route['path_json'] ?? '') ?></textarea>
                <small class="text-muted mt-1 d-block">
                    صفيف إحداثيات JSON: [[lat, lng], ...]
                </small>
            </div>

            <?php if ($isEdit): ?>
            <!-- Associated Stations -->
            <div class="admin-form-card mb-4">
                <div class="form-section-title"><i class="fas fa-map-marker-alt me-2"></i>محطات الخط</div>
                <?php if (!empty($routeStations)): ?>
                <?php foreach ($routeStations as $rs): ?>
                <div class="d-flex align-items-center gap-2 py-1 border-bottom">
                    <span class="badge bg-secondary"><?= $rs['stop_order'] ?></span>
                    <span class="small"><?= htmlspecialchars($rs['name_ar']) ?></span>
                    <small class="text-muted ms-auto"><?= $rs['avg_travel_time_from_prev'] ? '+' . $rs['avg_travel_time_from_prev'] . ' دق.' : '' ?></small>
                </div>
                <?php endforeach; ?>
                <?php else: ?>
                <p class="text-muted small">لا توجد محطات</p>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>/admin/schedules?route_id=<?= $route['id'] ?>" class="btn btn-sm btn-outline-primary w-100 mt-2">
                    <i class="fas fa-clock me-1"></i>إدارة الجداول
                </a>
            </div>
            <?php endif; ?>

            <!-- Submit -->
            <div class="admin-form-card">
                <button type="submit" class="btn btn-primary w-100 mb-2">
                    <i class="fas fa-save me-2"></i>
                    <?= $isEdit ? 'تحديث الخط' : 'إضافة الخط' ?>
                </button>
                <a href="<?= BASE_URL ?>/admin/routes" class="btn btn-outline-secondary w-100">
                    إلغاء
                </a>
            </div>
        </div>
    </div>
</form>

<script>
// Color preview sync
const colorHex     = document.getElementById('color_hex');
const colorHexText = document.getElementById('colorHexText');
const preview      = document.getElementById('badgePreview');
const textColor    = document.getElementById('text_color_hex');
const codeInput    = document.querySelector('[name="code"]');

function updatePreview() {
    const bg  = colorHex.value;
    const txt = textColor.value;
    preview.style.background = bg;
    preview.style.color = txt;
    colorHexText.value = bg;
    document.getElementById('color_hex_preview').style.background = bg;
    document.getElementById('text_color_hex_preview').style.background = txt;
}

colorHex.addEventListener('input', updatePreview);
textColor.addEventListener('input', updatePreview);
colorHexText.addEventListener('input', function() {
    if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
        colorHex.value = this.value;
        updatePreview();
    }
});
if (codeInput) {
    codeInput.addEventListener('input', function() {
        preview.textContent = this.value || 'H01';
    });
}
</script>
