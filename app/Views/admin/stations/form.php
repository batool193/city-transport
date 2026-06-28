<?php
$isEdit     = !empty($station);
$pageTitle  = $isEdit ? 'تعديل المحطة: ' . ($station['name_ar'] ?? '') : 'إضافة محطة جديدة';
$activeMenu = 'stations';
$breadcrumbs = [
    ['label' => 'المحطات', 'url' => BASE_URL . '/admin/stations'],
    ['label' => $pageTitle]
];
?>

<div class="page-header">
    <h2><?= $pageTitle ?></h2>
    <a href="<?= BASE_URL ?>/admin/stations" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-right me-1"></i>العودة
    </a>
</div>

<form action="<?= BASE_URL ?>/admin/stations/<?= $isEdit ? $station['id'] . '/update' : 'store' ?>"
      method="POST">
    <input type="hidden" name="ct_csrf_token" value="<?= $csrfToken ?>">

    <div class="row g-4">
        <div class="col-lg-8">
            <!-- Basic Info -->
            <div class="admin-form-card mb-4">
                <div class="form-section-title"><i class="fas fa-info-circle me-2"></i>المعلومات الأساسية</div>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">الرمز <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control"
                               value="<?= htmlspecialchars($station['code'] ?? '') ?>"
                               placeholder="STA001" required maxlength="20">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">الاسم بالعربية <span class="text-danger">*</span></label>
                        <input type="text" name="name_ar" class="form-control"
                               value="<?= htmlspecialchars($station['name_ar'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">الاسم بالإنجليزية</label>
                        <input type="text" name="name_en" class="form-control"
                               value="<?= htmlspecialchars($station['name_en'] ?? '') ?>">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">الإحداثية الشمالية (Latitude)</label>
                        <input type="number" name="latitude" class="form-control"
                               value="<?= $station['latitude'] ?? '' ?>"
                               step="0.000001" placeholder="34.7324">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">الإحداثية الشرقية (Longitude)</label>
                        <input type="number" name="longitude" class="form-control"
                               value="<?= $station['longitude'] ?? '' ?>"
                               step="0.000001" placeholder="36.7211">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">المنطقة</label>
                        <input type="text" name="zone" class="form-control"
                               value="<?= htmlspecialchars($station['zone'] ?? '') ?>"
                               placeholder="المركز / الغربية...">
                    </div>
                </div>
            </div>

            <!-- Map Picker -->
            <div class="admin-form-card mb-4">
                <div class="form-section-title"><i class="fas fa-map me-2"></i>تحديد الموقع على الخريطة</div>
                <div id="stationPickerMap" style="height:300px;border-radius:8px"></div>
                <small class="text-muted mt-1 d-block">
                    <i class="fas fa-info-circle me-1"></i>انقر على الخريطة لتحديد موقع المحطة تلقائياً
                </small>
            </div>

            <!-- Facilities -->
            <div class="admin-form-card">
                <div class="form-section-title"><i class="fas fa-concierge-bell me-2"></i>المرافق</div>
                <div class="row g-3">
                    <?php
                    $facilities = $station['facilities'] ?? [];
                    $facilityFields = [
                        'has_seats'       => 'كراسي انتظار',
                        'has_shelter'     => 'مظلة / سقف',
                        'has_lighting'    => 'إضاءة',
                        'is_accessible'   => 'وصول ذوي الإعاقة',
                        'has_wifi'        => 'واي فاي',
                        'has_display_board' => 'لوحة عرض',
                    ];
                    foreach ($facilityFields as $field => $label):
                    ?>
                    <div class="col-md-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox"
                                   name="facilities[<?= $field ?>]" id="fac_<?= $field ?>"
                                   <?= !empty($facilities[$field]) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="fac_<?= $field ?>">
                                <?= $label ?>
                            </label>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="admin-form-card mb-4">
                <div class="form-section-title"><i class="fas fa-cog me-2"></i>الخصائص</div>
                <div class="row g-3">
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox"
                                   name="is_transfer_hub" id="isHub"
                                   <?= !empty($station['is_transfer_hub']) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="isHub">
                                <i class="fas fa-arrows-alt text-purple me-1"></i>
                                محطة تحويل (Hub)
                            </label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox"
                                   name="is_terminal" id="isTerminal"
                                   <?= !empty($station['is_terminal']) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="isTerminal">
                                <i class="fas fa-flag-checkered text-danger me-1"></i>
                                محطة رئيسية (Terminal)
                            </label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label">وصف إضافي (عربي)</label>
                        <textarea name="description_ar" class="form-control" rows="2"><?= htmlspecialchars($station['description_ar'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <?php if ($isEdit && $station['qr_token']): ?>
            <div class="admin-form-card mb-4">
                <div class="form-section-title"><i class="fas fa-qrcode me-2"></i>رمز QR</div>
                <div id="stationQrPreview" class="text-center mb-2"></div>
                <div class="d-grid gap-2">
                    <a href="<?= BASE_URL ?>/admin/stations/<?= $station['id'] ?>/qr"
                       class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-qrcode me-1"></i>عرض وطباعة QR
                    </a>
                    <a href="<?= BASE_URL ?>/station/qr/<?= $station['qr_token'] ?>"
                       target="_blank" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-external-link-alt me-1"></i>صفحة QR المباشرة
                    </a>
                </div>
            </div>
            <?php elseif ($isEdit): ?>
            <div class="admin-form-card mb-4">
                <div class="form-section-title"><i class="fas fa-qrcode me-2"></i>رمز QR</div>
                <p class="text-muted small">لم يتم توليد رمز QR لهذه المحطة بعد.</p>
                <a href="<?= BASE_URL ?>/admin/stations/<?= $station['id'] ?>/generate-qr"
                   class="btn btn-sm btn-primary w-100">
                    <i class="fas fa-plus me-1"></i>توليد رمز QR
                </a>
            </div>
            <?php endif; ?>

            <div class="admin-form-card">
                <button type="submit" class="btn btn-primary w-100 mb-2">
                    <i class="fas fa-save me-2"></i>
                    <?= $isEdit ? 'تحديث المحطة' : 'إضافة المحطة' ?>
                </button>
                <a href="<?= BASE_URL ?>/admin/stations" class="btn btn-outline-secondary w-100">إلغاء</a>
            </div>
        </div>
    </div>
</form>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<?php if (!empty($station['qr_token'])): ?>
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<?php endif; ?>
<script>
const BASE_URL = '<?= BASE_URL ?>';
const initLat  = <?= $station['latitude'] ?? MAP_CENTER_LAT ?>;
const initLng  = <?= $station['longitude'] ?? MAP_CENTER_LNG ?>;

// Map picker
const pickerMap = L.map('stationPickerMap').setView([initLat, initLng], 14);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
}).addTo(pickerMap);

let marker = L.marker([initLat, initLng], { draggable: true }).addTo(pickerMap);

function updateCoords(lat, lng) {
    document.querySelector('[name="latitude"]').value  = lat.toFixed(6);
    document.querySelector('[name="longitude"]').value = lng.toFixed(6);
}

pickerMap.on('click', function(e) {
    marker.setLatLng(e.latlng);
    updateCoords(e.latlng.lat, e.latlng.lng);
});
marker.on('dragend', function() {
    const pos = marker.getLatLng();
    updateCoords(pos.lat, pos.lng);
});

<?php if (!empty($station['qr_token'])): ?>
// QR Preview
new QRCode(document.getElementById('stationQrPreview'), {
    text: '<?= BASE_URL ?>/station/qr/<?= $station['qr_token'] ?>',
    width: 120, height: 120,
    colorDark: '#1565C0',
});
<?php endif; ?>
</script>
