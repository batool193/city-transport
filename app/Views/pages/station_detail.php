<?php $pageTitle = htmlspecialchars($station['name_ar']); ?>

<!-- Station Header -->
<div class="station-detail-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center gap-3">
                    <div class="station-header-icon <?= $station['is_transfer_hub'] ? 'hub' : ($station['is_terminal'] ? 'terminal' : '') ?>">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <h1 class="mb-1"><?= htmlspecialchars($station['name_ar']) ?></h1>
                        <p class="mb-1 opacity-75"><?= htmlspecialchars($station['name_en'] ?? '') ?></p>
                        <div class="d-flex gap-2 flex-wrap">
                            <span class="badge bg-light text-dark">
                                <i class="fas fa-hashtag me-1"></i><?= htmlspecialchars($station['code']) ?>
                            </span>
                            <?php if ($station['zone']): ?>
                            <span class="badge bg-light text-dark">
                                <i class="fas fa-map me-1"></i><?= htmlspecialchars($station['zone']) ?>
                            </span>
                            <?php endif; ?>
                            <?php if ($station['is_transfer_hub']): ?>
                            <span class="badge bg-warning text-dark">
                                <i class="fas fa-arrows-alt me-1"></i>محطة تحويل
                            </span>
                            <?php endif; ?>
                            <?php if ($station['is_terminal']): ?>
                            <span class="badge bg-danger">
                                <i class="fas fa-flag-checkered me-1"></i>محطة رئيسية
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <?php if ($station['qr_token']): ?>
                <a href="<?= BASE_URL ?>/station/qr/<?= $station['qr_token'] ?>"
                   class="btn btn-light btn-lg me-2">
                    <i class="fas fa-qrcode me-2"></i>صفحة QR
                </a>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>/map?station=<?= $station['id'] ?>"
                   class="btn btn-outline-light">
                    <i class="fas fa-map me-1"></i>الخريطة
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">

    <!-- Active Alerts for this Station -->
    <?php if (!empty($stationAlerts)): ?>
    <div class="mb-4">
        <?php foreach ($stationAlerts as $alert): ?>
        <div class="alert alert-<?= $alert['severity'] === 'critical' ? 'danger' : 'warning' ?> d-flex gap-2">
            <i class="fas fa-exclamation-triangle mt-1"></i>
            <div>
                <strong><?= htmlspecialchars($alert['title_ar']) ?></strong>
                <?php if ($alert['description_ar']): ?>
                <p class="mb-0 small mt-1"><?= htmlspecialchars($alert['description_ar']) ?></p>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="row g-4">

        <!-- LEFT: Arrivals -->
        <div class="col-lg-8">
            <!-- Arrivals Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white d-flex align-items-center justify-content-between">
                    <div>
                        <i class="fas fa-bus me-2"></i>
                        <strong>الباصات القادمة</strong>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-white text-primary" id="refreshCounter" style="font-size:0.8rem">
                            <?= REFRESH_INTERVAL ?>
                        </span>
                        <span class="text-white opacity-75 small">ثانية</span>
                        <button onclick="refreshArrivalsPage()" class="btn btn-sm btn-outline-light">
                            <i class="fas fa-sync-alt" id="refreshIcon"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-0" id="arrivalsList">
                    <?php if (!empty($arrivals)): ?>
                    <!-- Header Row -->
                    <div class="arrival-header d-flex px-3 py-2 border-bottom bg-light">
                        <div style="min-width:90px;font-weight:700;font-size:0.78rem;color:#888">الخط</div>
                        <div class="flex-1" style="font-weight:700;font-size:0.78rem;color:#888">الوجهة</div>
                        <div style="min-width:100px;text-align:center;font-weight:700;font-size:0.78rem;color:#888">الوصول</div>
                    </div>
                    <?php foreach ($arrivals as $arr): ?>
                    <?php
                    $etaMin   = (int)($arr['eta_minutes'] ?? 99);
                    $isNow    = $etaMin <= 1;
                    $isCancelled = ($arr['route_status'] ?? '') === 'suspended';
                    ?>
                    <div class="d-flex align-items-center px-3 py-3 border-bottom arrival-row-detail <?= $isNow ? 'bg-success-light' : '' ?>">
                        <!-- Route Code -->
                        <div style="min-width:90px">
                            <div class="d-inline-block px-2 py-1 rounded fw-black text-white"
                                 style="background:<?= htmlspecialchars($arr['color_hex'] ?? '#1565C0') ?>;font-size:0.9rem;min-width:50px;text-align:center">
                                <?= htmlspecialchars($arr['route_code']) ?>
                            </div>
                            <?php if (($arr['congestion_level'] ?? 'normal') === 'crowded'): ?>
                            <div class="badge bg-warning text-dark mt-1 d-block" style="font-size:0.62rem">مزدحم</div>
                            <?php elseif (($arr['congestion_level'] ?? '') === 'very_crowded'): ?>
                            <div class="badge bg-danger mt-1 d-block" style="font-size:0.62rem">مزدحم جداً</div>
                            <?php endif; ?>
                        </div>

                        <!-- Route Name -->
                        <div class="flex-1">
                            <div class="fw-bold text-dark"><?= htmlspecialchars($arr['route_name_ar'] ?? $arr['route_code']) ?></div>
                            <?php if (!empty($arr['destination_name_ar'])): ?>
                            <small class="text-muted">
                                <i class="fas fa-arrow-left me-1"></i>
                                <?= htmlspecialchars($arr['destination_name_ar']) ?>
                            </small>
                            <?php endif; ?>
                            <?php if (!empty($arr['vehicle_code'])): ?>
                            <div class="text-muted" style="font-size:0.65rem">
                                <i class="fas fa-bus me-1"></i><?= htmlspecialchars($arr['vehicle_code']) ?>
                            </div>
                            <?php endif; ?>
                        </div>

                        <!-- ETA -->
                        <div style="min-width:100px;text-align:center">
                            <?php if ($isCancelled): ?>
                            <div class="badge bg-danger py-2 px-3">
                                <i class="fas fa-times-circle me-1"></i>ملغى
                            </div>
                            <?php elseif ($isNow): ?>
                            <div class="badge bg-success py-2 px-3 eta-pulse">
                                <i class="fas fa-circle me-1"></i>الآن
                            </div>
                            <?php else: ?>
                            <div class="d-flex align-items-baseline justify-content-center gap-1" style="color:#1565C0">
                                <span style="font-size:1.6rem;font-weight:900;line-height:1"><?= $etaMin ?></span>
                                <span style="font-size:0.75rem;font-weight:600">دق.</span>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-bus fa-3x text-muted mb-3 d-block"></i>
                        <p class="text-muted">لا توجد رحلات قادمة حالياً</p>
                        <small class="text-muted">يرجى مراجعة الجدول الزمني</small>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Passing Routes -->
            <?php if (!empty($passingRoutes)): ?>
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white fw-bold">
                    <i class="fas fa-route me-2 text-primary"></i>
                    الخطوط المارة بهذه المحطة
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($passingRoutes as $route): ?>
                        <a href="<?= BASE_URL ?>/routes/<?= $route['id'] ?>" class="text-decoration-none">
                            <div class="d-flex align-items-center gap-2 p-2 border rounded">
                                <span class="fw-black px-2 py-1 rounded text-white"
                                      style="background:<?= htmlspecialchars($route['color_hex'] ?? '#1565C0') ?>;font-size:0.85rem">
                                    <?= htmlspecialchars($route['code']) ?>
                                </span>
                                <div>
                                    <div class="fw-bold text-dark small"><?= htmlspecialchars($route['name_ar']) ?></div>
                                    <div class="text-muted" style="font-size:0.7rem">كل <?= $route['frequency_minutes'] ?? '?' ?> دقيقة</div>
                                </div>
                                <span class="status-<?= $route['status'] ?? 'inactive' ?> status-badge ms-1" style="font-size:0.65rem">
                                    <?= ['active'=>'نشط','suspended'=>'معلق','maintenance'=>'صيانة'][$route['status']] ?? $route['status'] ?>
                                </span>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- RIGHT: Info + Actions -->
        <div class="col-lg-4">

            <!-- QR Code Widget -->
            <?php if ($station['qr_token']): ?>
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body text-center py-4">
                    <div id="stationQrCode" class="mx-auto mb-3" style="max-width:150px"></div>
                    <div class="fw-bold mb-1">رمز QR المحطة</div>
                    <p class="text-muted small mb-3">امسح الرمز لفتح صفحة المواعيد الفورية</p>
                    <a href="<?= BASE_URL ?>/station/qr/<?= $station['qr_token'] ?>"
                       class="btn btn-primary btn-sm w-100 mb-2">
                        <i class="fas fa-external-link-alt me-1"></i>فتح صفحة QR
                    </a>
                </div>
            </div>
            <?php endif; ?>

            <!-- Station Info -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white fw-bold">
                    <i class="fas fa-info-circle me-2 text-primary"></i>معلومات المحطة
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted small">الرمز</span>
                        <strong><?= htmlspecialchars($station['code']) ?></strong>
                    </li>
                    <?php if ($station['zone']): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted small">المنطقة</span>
                        <strong><?= htmlspecialchars($station['zone']) ?></strong>
                    </li>
                    <?php endif; ?>
                    <?php if ($station['latitude'] && $station['longitude']): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted small">الإحداثيات</span>
                        <small class="text-muted" dir="ltr">
                            <?= round($station['latitude'], 4) ?>, <?= round($station['longitude'], 4) ?>
                        </small>
                    </li>
                    <?php endif; ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted small">نوع المحطة</span>
                        <span>
                            <?= $station['is_transfer_hub'] ? 'محطة تحويل' : ($station['is_terminal'] ? 'محطة رئيسية' : 'عادية') ?>
                        </span>
                    </li>
                </ul>
            </div>

            <!-- Facilities -->
            <?php if (!empty($facilities)): ?>
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white fw-bold">
                    <i class="fas fa-concierge-bell me-2 text-success"></i>المرافق
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <?php
                        $facilityIcons = [
                            'has_seats'          => ['fas fa-chair',         'كراسي'],
                            'has_shelter'         => ['fas fa-umbrella',      'مظلة'],
                            'has_lighting'        => ['fas fa-lightbulb',     'إضاءة'],
                            'is_accessible'       => ['fas fa-wheelchair',    'وصول ذوي إعاقة'],
                            'has_wifi'            => ['fas fa-wifi',          'واي فاي'],
                            'has_display_board'   => ['fas fa-tv',            'لوحة عرض'],
                        ];
                        foreach ($facilityIcons as $key => [$icon, $label]):
                            $hasIt = !empty($facilities[$key]);
                        ?>
                        <div class="col-6">
                            <div class="d-flex align-items-center gap-2 p-2 rounded <?= $hasIt ? 'bg-success-light text-success' : 'bg-light text-muted' ?>">
                                <i class="<?= $icon ?> small"></i>
                                <small><?= $label ?></small>
                                <?php if (!$hasIt): ?><i class="fas fa-times-circle ms-auto small opacity-50"></i><?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Actions -->
            <div class="card border-0 shadow-sm">
                <div class="card-body d-grid gap-2">
                    <a href="<?= BASE_URL ?>/report?station_id=<?= $station['id'] ?>"
                       class="btn btn-outline-danger">
                        <i class="fas fa-flag me-2"></i>الإبلاغ عن مشكلة
                    </a>
                    <?php if (!empty($station['latitude'])): ?>
                    <a href="https://www.google.com/maps?q=<?= $station['latitude'] ?>,<?= $station['longitude'] ?>"
                       target="_blank" rel="noopener noreferrer"
                       class="btn btn-outline-secondary">
                        <i class="fas fa-directions me-2"></i>الوصول إلى المحطة
                    </a>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
.station-detail-header {
    background: linear-gradient(135deg, #1565C0 0%, #0D47A1 100%);
    color: #fff; padding: 2rem 0;
}
.station-header-icon {
    width: 60px; height: 60px; border-radius: 50%;
    background: rgba(255,255,255,0.2);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.5rem; color: #fff; flex-shrink: 0;
}
.station-header-icon.hub      { background: rgba(123,31,162,0.6); }
.station-header-icon.terminal { background: rgba(198,40,40,0.6); }
.arrival-row-detail { transition: background 0.2s; }
.arrival-row-detail:hover { background: #f8faff; }
.bg-success-light { background: #f0fdf4; }
.eta-pulse { animation: pulse 2s infinite; }
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50%       { opacity: 0.6; }
}
</style>

<script>
const BASE_URL    = '<?= BASE_URL ?>';
const STATION_ID  = <?= (int)$station['id'] ?>;
const REFRESH_INTERVAL = <?= REFRESH_INTERVAL ?>;

let refreshTimer, countdownTimer, secondsLeft = REFRESH_INTERVAL;

function startCountdown() {
    secondsLeft = REFRESH_INTERVAL;
    clearInterval(countdownTimer);
    countdownTimer = setInterval(() => {
        secondsLeft--;
        const el = document.getElementById('refreshCounter');
        if (el) el.textContent = secondsLeft;
        if (secondsLeft <= 0) clearInterval(countdownTimer);
    }, 1000);
}

async function refreshArrivalsPage() {
    const icon = document.getElementById('refreshIcon');
    if (icon) icon.classList.add('fa-spin');

    try {
        const res  = await fetch(`${BASE_URL}/api/stations/${STATION_ID}/arrivals?limit=10&_t=${Date.now()}`);
        const data = await res.json();
        if (data.success && data.arrivals) {
            // Rebuild via AJAX - simple reload for now
            location.reload();
        }
    } catch(e) {}

    if (icon) icon.classList.remove('fa-spin');
    startCountdown();
    clearTimeout(refreshTimer);
    refreshTimer = setTimeout(refreshArrivalsPage, REFRESH_INTERVAL * 1000);
}

// QR Code generation
<?php if ($station['qr_token']): ?>
(function() {
    const qrEl = document.getElementById('stationQrCode');
    if (qrEl && typeof QRCode !== 'undefined') {
        new QRCode(qrEl, {
            text: '<?= BASE_URL ?>/station/qr/<?= $station['qr_token'] ?>',
            width: 150, height: 150,
            colorDark: '#1565C0', colorLight: '#ffffff',
        });
    }
})();
<?php endif; ?>

document.addEventListener('DOMContentLoaded', function() {
    startCountdown();
    refreshTimer = setTimeout(refreshArrivalsPage, REFRESH_INTERVAL * 1000);
});
</script>
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
