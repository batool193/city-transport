<?php
$isEdit     = !empty($vehicle);
$pageTitle  = $isEdit ? 'تعديل المركبة: ' . ($vehicle['vehicle_code'] ?? '') : 'إضافة مركبة جديدة';
$activeMenu = 'vehicles';
$breadcrumbs = [
    ['label' => 'المركبات', 'url' => BASE_URL . '/admin/vehicles'],
    ['label' => $pageTitle]
];
?>

<div class="page-header">
    <h2><?= $pageTitle ?></h2>
    <a href="<?= BASE_URL ?>/admin/vehicles" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-right me-1"></i>العودة
    </a>
</div>

<form action="<?= BASE_URL ?>/admin/vehicles/<?= $isEdit ? $vehicle['id'] . '/update' : 'store' ?>"
      method="POST">
    <input type="hidden" name="ct_csrf_token" value="<?= $csrfToken ?>">

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="admin-form-card mb-4">
                <div class="form-section-title"><i class="fas fa-bus me-2"></i>معلومات المركبة</div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">رمز المركبة <span class="text-danger">*</span></label>
                        <input type="text" name="vehicle_code" class="form-control"
                               value="<?= htmlspecialchars($vehicle['vehicle_code'] ?? '') ?>"
                               placeholder="BUS001" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">لوحة التسجيل <span class="text-danger">*</span></label>
                        <input type="text" name="plate_number" class="form-control"
                               value="<?= htmlspecialchars($vehicle['plate_number'] ?? '') ?>"
                               placeholder="123-ع-4567" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">نوع المركبة</label>
                        <select name="vehicle_type" class="form-select">
                            <option value="bus" <?= ($vehicle['vehicle_type'] ?? 'bus') === 'bus' ? 'selected' : '' ?>>باص</option>
                            <option value="minibus" <?= ($vehicle['vehicle_type'] ?? '') === 'minibus' ? 'selected' : '' ?>>سرفيس</option>
                            <option value="midi_bus" <?= ($vehicle['vehicle_type'] ?? '') === 'midi_bus' ? 'selected' : '' ?>>ميدي باص</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">الخط المعين</label>
                        <select name="route_id" class="form-select">
                            <option value="">غير معين</option>
                            <?php foreach ($routes as $r): ?>
                            <option value="<?= $r['id'] ?>"
                                <?= ($vehicle['route_id'] ?? 0) == $r['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($r['code']) ?> — <?= htmlspecialchars($r['name_ar']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">الحالة</label>
                        <select name="status" class="form-select">
                            <option value="active" <?= ($vehicle['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>نشط</option>
                            <option value="inactive" <?= ($vehicle['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>متوقف</option>
                            <option value="maintenance" <?= ($vehicle['status'] ?? '') === 'maintenance' ? 'selected' : '' ?>>صيانة</option>
                            <option value="breakdown" <?= ($vehicle['status'] ?? '') === 'breakdown' ? 'selected' : '' ?>>عطل</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">سعة المقاعد</label>
                        <input type="number" name="capacity" class="form-control"
                               value="<?= $vehicle['capacity'] ?? 30 ?>" min="1" max="100">
                    </div>
                </div>
            </div>

            <!-- Driver Info -->
            <div class="admin-form-card mb-4">
                <div class="form-section-title"><i class="fas fa-user me-2"></i>معلومات السائق</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">اسم السائق</label>
                        <input type="text" name="driver_name" class="form-control"
                               value="<?= htmlspecialchars($vehicle['driver_name'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">هاتف السائق</label>
                        <input type="tel" name="driver_phone" class="form-control"
                               value="<?= htmlspecialchars($vehicle['driver_phone'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <!-- GPS Simulation -->
            <div class="admin-form-card">
                <div class="form-section-title"><i class="fas fa-location-arrow me-2"></i>موقع GPS (محاكاة)</div>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">خط العرض</label>
                        <input type="number" name="gps_lat" class="form-control"
                               value="<?= $vehicle['gps_lat'] ?? '' ?>"
                               step="0.000001">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">خط الطول</label>
                        <input type="number" name="gps_lng" class="form-control"
                               value="<?= $vehicle['gps_lng'] ?? '' ?>"
                               step="0.000001">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">الاتجاه (°)</label>
                        <input type="number" name="heading" class="form-control"
                               value="<?= $vehicle['heading'] ?? 0 ?>"
                               min="0" max="360">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">السرعة (كم/س)</label>
                        <input type="number" name="speed_kmh" class="form-control"
                               value="<?= $vehicle['speed_kmh'] ?? 0 ?>"
                               min="0" max="120">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">مستوى الازدحام</label>
                        <select name="current_congestion" class="form-select">
                            <option value="empty" <?= ($vehicle['current_congestion'] ?? '') === 'empty' ? 'selected' : '' ?>>فارغة</option>
                            <option value="normal" <?= ($vehicle['current_congestion'] ?? 'normal') === 'normal' ? 'selected' : '' ?>>عادي</option>
                            <option value="crowded" <?= ($vehicle['current_congestion'] ?? '') === 'crowded' ? 'selected' : '' ?>>مزدحم</option>
                            <option value="very_crowded" <?= ($vehicle['current_congestion'] ?? '') === 'very_crowded' ? 'selected' : '' ?>>مزدحم جداً</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-form-card">
                <button type="submit" class="btn btn-primary w-100 mb-2">
                    <i class="fas fa-save me-2"></i>
                    <?= $isEdit ? 'تحديث المركبة' : 'إضافة المركبة' ?>
                </button>
                <a href="<?= BASE_URL ?>/admin/vehicles" class="btn btn-outline-secondary w-100">إلغاء</a>
            </div>
        </div>
    </div>
</form>
