<?php
$pageTitle  = 'استيراد البيانات';
$activeMenu = 'data';
$breadcrumbs = [['label' => 'استيراد البيانات']];
?>

<div class="page-header">
    <div>
        <h2><i class="fas fa-file-import me-2 text-primary"></i>استيراد البيانات</h2>
        <div class="page-subtitle">رفع ملفات CSV / JSON / GTFS</div>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/admin/data/logs" class="btn btn-outline-secondary">
            <i class="fas fa-history me-1"></i>سجل الاستيراد
        </a>
        <a href="<?= BASE_URL ?>/admin/data/validate" class="btn btn-outline-warning">
            <i class="fas fa-check-circle me-1"></i>تحقق من البيانات
        </a>
    </div>
</div>

<?php foreach ($_SESSION['flash'] ?? [] as $msg): ?>
<div class="alert alert-<?= $msg['type'] === 'error' ? 'danger' : 'success' ?>">
    <?= htmlspecialchars($msg['message']) ?>
</div>
<?php endforeach; unset($_SESSION['flash']); ?>

<div class="row g-4">

    <!-- Import Stations -->
    <div class="col-md-6">
        <div class="admin-card">
            <div class="admin-card-header">
                <i class="fas fa-map-marker-alt me-2 text-success"></i>
                استيراد المحطات
            </div>
            <div class="admin-card-body">
                <form action="<?= BASE_URL ?>/admin/data/import" method="POST"
                      enctype="multipart/form-data">
                    <input type="hidden" name="ct_csrf_token" value="<?= $csrfToken ?>">
                    <input type="hidden" name="type" value="stations">

                    <label class="upload-zone d-block" id="stationsZone">
                        <i class="fas fa-cloud-upload-alt d-block mb-2"></i>
                        <div class="fw-bold">اسحب وأفلت الملف هنا</div>
                        <div class="text-muted small mt-1">أو انقر للاختيار</div>
                        <div class="text-muted small mt-2">يدعم: CSV, JSON</div>
                        <input type="file" name="file" accept=".csv,.json" class="d-none" required id="stationsFile">
                    </label>
                    <div id="stationsFileName" class="text-muted small mt-1 text-center"></div>

                    <div class="mt-3">
                        <label class="form-label small fw-bold">تصرف عند التكرار</label>
                        <select name="duplicate_action" class="form-select form-select-sm">
                            <option value="skip">تجاهل المكرر</option>
                            <option value="update">تحديث المكرر</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success w-100 mt-3">
                        <i class="fas fa-upload me-2"></i>استيراد المحطات
                    </button>
                </form>

                <details class="mt-3">
                    <summary class="text-muted small cursor-pointer">صيغة CSV المطلوبة</summary>
                    <pre class="bg-light p-2 mt-2 rounded" style="font-size:0.68rem;direction:ltr">code,name_ar,name_en,latitude,longitude,zone,is_transfer_hub,is_terminal
STA001,ساحة الساعة,Clock Square,34.7324,36.7211,المركز,1,0</pre>
                </details>
            </div>
        </div>
    </div>

    <!-- Import Routes -->
    <div class="col-md-6">
        <div class="admin-card">
            <div class="admin-card-header">
                <i class="fas fa-route me-2 text-primary"></i>
                استيراد الخطوط
            </div>
            <div class="admin-card-body">
                <form action="<?= BASE_URL ?>/admin/data/import" method="POST"
                      enctype="multipart/form-data">
                    <input type="hidden" name="ct_csrf_token" value="<?= $csrfToken ?>">
                    <input type="hidden" name="type" value="routes">

                    <label class="upload-zone d-block">
                        <i class="fas fa-cloud-upload-alt d-block mb-2"></i>
                        <div class="fw-bold">اسحب وأفلت الملف هنا</div>
                        <div class="text-muted small mt-1">أو انقر للاختيار</div>
                        <div class="text-muted small mt-2">يدعم: CSV, JSON</div>
                        <input type="file" name="file" accept=".csv,.json" class="d-none" required>
                    </label>

                    <div class="mt-3">
                        <label class="form-label small fw-bold">تصرف عند التكرار</label>
                        <select name="duplicate_action" class="form-select form-select-sm">
                            <option value="skip">تجاهل المكرر</option>
                            <option value="update">تحديث المكرر</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mt-3">
                        <i class="fas fa-upload me-2"></i>استيراد الخطوط
                    </button>
                </form>

                <details class="mt-3">
                    <summary class="text-muted small cursor-pointer">صيغة CSV المطلوبة</summary>
                    <pre class="bg-light p-2 mt-2 rounded" style="font-size:0.68rem;direction:ltr">code,name_ar,name_en,type,color_hex,frequency_minutes,fare
H01,خط الجامعة,University Route,bus,#1565C0,15,1000</pre>
                </details>
            </div>
        </div>
    </div>

    <!-- Import GTFS -->
    <div class="col-md-6">
        <div class="admin-card">
            <div class="admin-card-header">
                <i class="fas fa-file-archive me-2 text-purple"></i>
                استيراد GTFS
            </div>
            <div class="admin-card-body">
                <p class="text-muted small mb-3">
                    استيراد بيانات بصيغة GTFS القياسية (stops.txt, routes.txt, trips.txt, stop_times.txt)
                </p>
                <form action="<?= BASE_URL ?>/admin/data/import" method="POST"
                      enctype="multipart/form-data">
                    <input type="hidden" name="ct_csrf_token" value="<?= $csrfToken ?>">
                    <input type="hidden" name="type" value="gtfs">

                    <label class="upload-zone d-block">
                        <i class="fas fa-file-archive d-block mb-2"></i>
                        <div class="fw-bold">ملف GTFS (ZIP)</div>
                        <div class="text-muted small mt-1">يحتوي على stops.txt, routes.txt...</div>
                        <input type="file" name="file" accept=".zip" class="d-none" required>
                    </label>

                    <button type="submit" class="btn btn-outline-primary w-100 mt-3">
                        <i class="fas fa-upload me-2"></i>استيراد GTFS
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Import JSON Schedules -->
    <div class="col-md-6">
        <div class="admin-card">
            <div class="admin-card-header">
                <i class="fas fa-clock me-2 text-warning"></i>
                استيراد الجداول الزمنية
            </div>
            <div class="admin-card-body">
                <form action="<?= BASE_URL ?>/admin/data/import" method="POST"
                      enctype="multipart/form-data">
                    <input type="hidden" name="ct_csrf_token" value="<?= $csrfToken ?>">
                    <input type="hidden" name="type" value="schedules">

                    <label class="upload-zone d-block">
                        <i class="fas fa-cloud-upload-alt d-block mb-2"></i>
                        <div class="fw-bold">جداول الرحلات</div>
                        <div class="text-muted small mt-1">CSV أو JSON</div>
                        <input type="file" name="file" accept=".csv,.json" class="d-none" required>
                    </label>

                    <button type="submit" class="btn btn-warning text-dark w-100 mt-3">
                        <i class="fas fa-upload me-2"></i>استيراد الجداول
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Recent Imports -->
<?php if (!empty($recentImports)): ?>
<div class="admin-card mt-4">
    <div class="admin-card-header">
        <i class="fas fa-history me-2"></i>آخر عمليات الاستيراد
        <a href="<?= BASE_URL ?>/admin/data/logs" class="btn btn-sm btn-outline-secondary ms-auto" style="font-size:0.72rem">عرض الكل</a>
    </div>
    <div class="admin-card-body p-0">
        <table class="table mb-0" style="font-size:0.82rem">
            <thead>
                <tr>
                    <th>النوع</th>
                    <th>الملف</th>
                    <th>الحالة</th>
                    <th>مستورد</th>
                    <th>رفض</th>
                    <th>التاريخ</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentImports as $log): ?>
                <tr class="import-log-row <?= $log['status'] ?>">
                    <td><?= htmlspecialchars($log['data_type']) ?></td>
                    <td class="text-muted"><?= htmlspecialchars(basename($log['file_name'] ?? '')) ?></td>
                    <td>
                        <span class="badge bg-<?= $log['status'] === 'completed' ? 'success' : ($log['status'] === 'failed' ? 'danger' : 'warning text-dark') ?>">
                            <?= ['completed'=>'مكتمل','failed'=>'فشل','processing'=>'جاري'][$log['status']] ?? $log['status'] ?>
                        </span>
                    </td>
                    <td class="text-success"><?= $log['records_imported'] ?? 0 ?></td>
                    <td class="text-danger"><?= $log['records_failed'] ?? 0 ?></td>
                    <td class="text-muted"><?= date('d/m H:i', strtotime($log['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<script>
// Upload zone drag&drop
document.querySelectorAll('.upload-zone').forEach(zone => {
    const input = zone.querySelector('input[type="file"]');

    zone.addEventListener('click', () => input.click());
    zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('dragover'); });
    zone.addEventListener('dragleave', () => zone.classList.remove('dragover'));
    zone.addEventListener('drop', e => {
        e.preventDefault();
        zone.classList.remove('dragover');
        if (e.dataTransfer.files.length) {
            input.files = e.dataTransfer.files;
            const nameEl = zone.parentElement.querySelector('[id$="FileName"]');
            if (nameEl) nameEl.textContent = '✓ ' + e.dataTransfer.files[0].name;
        }
    });

    input.addEventListener('change', function() {
        if (this.files.length) {
            zone.querySelector('.fw-bold').textContent = '✓ ' + this.files[0].name;
            zone.style.borderColor = '#2E7D32';
            zone.style.background = '#f0fdf4';
        }
    });
});
</script>
