<?php
$pageTitle  = 'إعدادات النظام';
$activeMenu = 'settings';
$breadcrumbs = [['label' => 'الإعدادات']];
?>

<div class="page-header">
    <h2><i class="fas fa-cog me-2 text-primary"></i>إعدادات النظام</h2>
</div>

<?php foreach ($_SESSION['flash'] ?? [] as $msg): ?>
<div class="alert alert-<?= $msg['type'] === 'error' ? 'danger' : 'success' ?>">
    <?= htmlspecialchars($msg['message']) ?>
</div>
<?php endforeach; unset($_SESSION['flash']); ?>

<div class="row g-4">
    <!-- Settings Nav -->
    <div class="col-lg-3">
        <div class="admin-card">
            <div class="admin-card-body p-2">
                <nav class="settings-nav">
                    <a href="#general" class="settings-nav-item active" onclick="showSection('general',this)">
                        <i class="fas fa-cog"></i>عام
                    </a>
                    <a href="#map" class="settings-nav-item" onclick="showSection('map',this)">
                        <i class="fas fa-map"></i>الخريطة
                    </a>
                    <a href="#refresh" class="settings-nav-item" onclick="showSection('refresh',this)">
                        <i class="fas fa-sync"></i>التحديث التلقائي
                    </a>
                    <a href="#appearance" class="settings-nav-item" onclick="showSection('appearance',this)">
                        <i class="fas fa-palette"></i>المظهر
                    </a>
                    <a href="#contact" class="settings-nav-item" onclick="showSection('contact',this)">
                        <i class="fas fa-envelope"></i>التواصل
                    </a>
                </nav>
            </div>
        </div>
    </div>

    <!-- Settings Form -->
    <div class="col-lg-9">
        <form action="<?= BASE_URL ?>/admin/settings" method="POST">
            <input type="hidden" name="ct_csrf_token" value="<?= $csrfToken ?>">

            <!-- General Settings -->
            <div class="admin-form-card mb-4 settings-section" id="section-general">
                <div class="form-section-title"><i class="fas fa-cog me-2"></i>الإعدادات العامة</div>

                <?php
                $generalSettings = ['site_name', 'site_name_en', 'city_name', 'city_name_en', 'timezone', 'default_lang'];
                foreach ($generalSettings as $key):
                    $setting = $settings[$key] ?? null;
                    if (!$setting) continue;
                ?>
                <div class="mb-3">
                    <label class="form-label fw-bold"><?= htmlspecialchars($setting['description'] ?? $key) ?></label>
                    <input type="text" name="settings[<?= $key ?>]"
                           class="form-control"
                           value="<?= htmlspecialchars($setting['value'] ?? '') ?>">
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Map Settings -->
            <div class="admin-form-card mb-4 settings-section d-none" id="section-map">
                <div class="form-section-title"><i class="fas fa-map me-2"></i>إعدادات الخريطة</div>

                <?php
                $mapSettings = ['map_center_lat', 'map_center_lng', 'map_zoom_default', 'map_tile_url'];
                foreach ($mapSettings as $key):
                    $setting = $settings[$key] ?? null;
                    if (!$setting) continue;
                ?>
                <div class="mb-3">
                    <label class="form-label fw-bold"><?= htmlspecialchars($setting['description'] ?? $key) ?></label>
                    <input type="<?= in_array($key, ['map_center_lat','map_center_lng']) ? 'number' : 'text' ?>"
                           name="settings[<?= $key ?>]"
                           class="form-control"
                           value="<?= htmlspecialchars($setting['value'] ?? '') ?>"
                           <?= in_array($key, ['map_center_lat','map_center_lng']) ? 'step="0.0001"' : '' ?>>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Refresh Settings -->
            <div class="admin-form-card mb-4 settings-section d-none" id="section-refresh">
                <div class="form-section-title"><i class="fas fa-sync me-2"></i>التحديث التلقائي</div>

                <div class="mb-3">
                    <label class="form-label fw-bold">فترة التحديث (ثانية)</label>
                    <input type="number" name="settings[refresh_interval]"
                           class="form-control" style="max-width:150px"
                           value="<?= htmlspecialchars($settings['refresh_interval']['value'] ?? '30') ?>"
                           min="10" max="300">
                    <div class="form-text">الحد الأدنى 10 ثوانٍ، الحد الأقصى 300 ثانية</div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">حد البيانات القديمة (ثانية)</label>
                    <input type="number" name="settings[stale_data_threshold]"
                           class="form-control" style="max-width:150px"
                           value="<?= htmlspecialchars($settings['stale_data_threshold']['value'] ?? '120') ?>"
                           min="30">
                </div>
            </div>

            <!-- Appearance -->
            <div class="admin-form-card mb-4 settings-section d-none" id="section-appearance">
                <div class="form-section-title"><i class="fas fa-palette me-2"></i>المظهر والألوان</div>

                <?php
                $colorSettings = ['primary_color', 'secondary_color', 'qr_header_bg', 'qr_header_text'];
                foreach ($colorSettings as $key):
                    $setting = $settings[$key] ?? null;
                    if (!$setting) continue;
                ?>
                <div class="mb-3">
                    <label class="form-label fw-bold"><?= htmlspecialchars($setting['description'] ?? $key) ?></label>
                    <div class="d-flex align-items-center gap-2">
                        <input type="color" id="color_<?= $key ?>"
                               class="form-control form-control-color"
                               value="<?= htmlspecialchars($setting['value'] ?? '#1565C0') ?>">
                        <span class="color-preview" id="color_<?= $key ?>_preview"
                              style="background:<?= htmlspecialchars($setting['value'] ?? '#1565C0') ?>"></span>
                        <input type="text" name="settings[<?= $key ?>]"
                               class="form-control"
                               value="<?= htmlspecialchars($setting['value'] ?? '#1565C0') ?>"
                               style="max-width:120px">
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Contact Settings -->
            <div class="admin-form-card mb-4 settings-section d-none" id="section-contact">
                <div class="form-section-title"><i class="fas fa-envelope me-2"></i>معلومات التواصل</div>

                <?php
                $contactSettings = ['contact_email', 'contact_phone', 'facebook_url', 'twitter_url'];
                foreach ($contactSettings as $key):
                    $setting = $settings[$key] ?? null;
                    if (!$setting) continue;
                ?>
                <div class="mb-3">
                    <label class="form-label fw-bold"><?= htmlspecialchars($setting['description'] ?? $key) ?></label>
                    <input type="text" name="settings[<?= $key ?>]"
                           class="form-control"
                           value="<?= htmlspecialchars($setting['value'] ?? '') ?>">
                </div>
                <?php endforeach; ?>
            </div>

            <button type="submit" class="btn btn-primary btn-lg px-5">
                <i class="fas fa-save me-2"></i>حفظ الإعدادات
            </button>
        </form>
    </div>
</div>

<script>
function showSection(id, link) {
    document.querySelectorAll('.settings-section').forEach(s => s.classList.add('d-none'));
    document.querySelectorAll('.settings-nav-item').forEach(l => l.classList.remove('active'));
    document.getElementById('section-' + id)?.classList.remove('d-none');
    link.classList.add('active');
    return false;
}
</script>
