<!-- ===================================================
     صفحة محطة QR - الصفحة الأساسية الأهم في المشروع
     مستوحاة من تطبيقات النقل التركية
     =================================================== -->

<?php
$lang = $_SESSION['lang'] ?? 'ar';
$isRtl = ($lang === 'ar');
$stationName = $isRtl ? $station['name_ar'] : $station['name_en'];
?>

<!-- ===== رأس الصفحة - Header Bar الأزرق ===== -->
<header class="qr-header">
    <div class="qr-header-content">
        <div class="qr-station-info">
            <div class="qr-station-icon">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <div>
                <h1 class="qr-station-name"><?= htmlspecialchars($stationName) ?></h1>
                <div class="qr-station-meta">
                    <span class="qr-station-code">
                        <i class="fas fa-qrcode me-1"></i>
                        <?= htmlspecialchars($station['code']) ?>
                    </span>
                    <?php if ($station['is_transfer_hub']): ?>
                    <span class="qr-badge-hub ms-2">
                        <i class="fas fa-exchange-alt me-1"></i>محطة تحويل
                    </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="qr-datetime">
            <div class="qr-date" id="qrDate"><?= date('Y/m/d') ?></div>
            <div class="qr-time" id="qrTime"><?= date('H:i') ?></div>
        </div>
    </div>

    <!-- شريط التنبيهات في الهيدر -->
    <?php if (!empty($alerts)): $alert = $alerts[0]; ?>
    <div class="qr-alert-strip">
        <i class="fas fa-exclamation-circle me-2"></i>
        <?= htmlspecialchars($alert['title_ar']) ?>
        <span class="qr-alert-type badge bg-<?= $alert['severity'] === 'critical' ? 'danger' : 'warning' ?> ms-2">
            <?= $alert['type'] === 'delay' ? 'تأخير' : ($alert['type'] === 'congestion' ? 'ازدحام' : 'تنبيه') ?>
        </span>
    </div>
    <?php endif; ?>
</header>

<!-- ===== قائمة الباصات القادمة ===== -->
<div class="qr-arrivals-container" id="arrivalsContainer">

    <!-- عنوان القسم -->
    <div class="qr-section-title">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-bus-alt text-primary"></i>
            <span>الباصات القادمة</span>
            <span class="qr-refresh-badge" id="refreshBadge">
                <i class="fas fa-sync-alt fa-spin me-1 d-none" id="refreshIcon"></i>
                يتحدث تلقائياً كل <?= REFRESH_INTERVAL ?> ثانية
            </span>
        </div>
        <div class="qr-counter">
            <div class="qr-counter-circle" id="refreshCounter"><?= REFRESH_INTERVAL ?></div>
        </div>
    </div>

    <!-- جدول الوصول -->
    <div class="arrivals-list" id="arrivalsList">
        <?php if (empty($arrivals)): ?>
        <div class="qr-empty-state">
            <i class="fas fa-bus-slash fa-3x text-muted mb-3"></i>
            <p class="text-muted">لا توجد رحلات قادمة حالياً</p>
            <small class="text-muted">يرجى التحقق من الجدول الزمني</small>
        </div>
        <?php else: ?>

        <!-- رأس الجدول -->
        <div class="arrival-header">
            <div class="col-route-code">الخط</div>
            <div class="col-route-name">الوجهة</div>
            <div class="col-eta">الوصول</div>
        </div>

        <?php foreach ($arrivals as $arrival):
            $etaMin = (int) $arrival['eta_minutes'];
            $isNow  = $etaMin <= 1;
            $isLate = str_contains($arrival['eta_label'] ?? '', 'متأخر');
            $isCancelled = ($arrival['route_status'] === 'suspended') || str_contains($arrival['eta_label'] ?? '', 'ملغى');

            $congestionClass = match($arrival['congestion_level'] ?? 'normal') {
                'crowded'      => 'congestion-crowded',
                'very_crowded' => 'congestion-very',
                'empty'        => 'congestion-empty',
                default        => '',
            };

            $congestionText = match($arrival['congestion_level'] ?? 'normal') {
                'crowded'      => 'مزدحم',
                'very_crowded' => 'مزدحم جداً',
                'empty'        => 'فارغ',
                default        => '',
            };
        ?>
        <div class="arrival-row <?= $isNow ? 'arrival-now' : '' ?> <?= $isCancelled ? 'arrival-cancelled' : '' ?>">

            <!-- كود الخط -->
            <div class="col-route-code">
                <div class="route-code-badge"
                     style="background:<?= htmlspecialchars($arrival['color_hex'] ?? '#1565C0') ?>;
                            color:<?= htmlspecialchars($arrival['text_color_hex'] ?? '#ffffff') ?>">
                    <?= htmlspecialchars($arrival['route_code']) ?>
                </div>
                <?php if ($congestionText): ?>
                <div class="congestion-indicator <?= $congestionClass ?>">
                    <?= $congestionText ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- اسم المسار / الوجهة -->
            <div class="col-route-name">
                <div class="route-name-primary">
                    <?= htmlspecialchars($arrival['route_name_ar'] ?? $arrival['route_code']) ?>
                </div>
                <?php if (!empty($arrival['destination_name_ar'])): ?>
                <div class="route-destination">
                    <i class="fas fa-arrow-left me-1 text-muted" style="font-size:0.65rem"></i>
                    <span class="text-muted small"><?= htmlspecialchars($arrival['destination_name_ar']) ?></span>
                </div>
                <?php endif; ?>
                <?php if (!empty($arrival['vehicle_code'])): ?>
                <div class="vehicle-id text-muted" style="font-size:0.65rem">
                    <i class="fas fa-id-badge me-1"></i><?= htmlspecialchars($arrival['vehicle_code']) ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- وقت الوصول -->
            <div class="col-eta">
                <?php if ($isCancelled): ?>
                    <div class="eta-badge eta-cancelled">
                        <i class="fas fa-times-circle me-1"></i>ملغى
                    </div>
                <?php elseif ($isNow): ?>
                    <div class="eta-badge eta-now animate-pulse">
                        <i class="fas fa-circle me-1 text-success"></i>الآن
                    </div>
                <?php elseif ($isLate): ?>
                    <div class="eta-badge eta-delayed">
                        <i class="fas fa-clock me-1"></i>متأخر
                    </div>
                <?php else: ?>
                    <div class="eta-badge eta-normal">
                        <span class="eta-minutes"><?= $etaMin ?></span>
                        <span class="eta-unit">دق.</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- ===== معلومات المحطة ===== -->
<?php if ($facilities): ?>
<div class="qr-facilities">
    <div class="qr-facilities-title">
        <i class="fas fa-info-circle me-2 text-primary"></i>مرافق المحطة
    </div>
    <div class="qr-facilities-list">
        <?php if ($facilities['has_seats']): ?>
        <div class="facility-item">
            <i class="fas fa-chair text-primary"></i>
            <span>مقاعد</span>
        </div>
        <?php endif; ?>
        <?php if ($facilities['has_shelter']): ?>
        <div class="facility-item">
            <i class="fas fa-umbrella text-info"></i>
            <span>مظلة</span>
        </div>
        <?php endif; ?>
        <?php if ($facilities['has_lighting']): ?>
        <div class="facility-item">
            <i class="fas fa-lightbulb text-warning"></i>
            <span>إنارة</span>
        </div>
        <?php endif; ?>
        <?php if ($facilities['has_accessibility']): ?>
        <div class="facility-item">
            <i class="fas fa-wheelchair text-success"></i>
            <span>إمكانية وصول</span>
        </div>
        <?php endif; ?>
        <?php if ($facilities['has_wifi']): ?>
        <div class="facility-item">
            <i class="fas fa-wifi text-primary"></i>
            <span>Wi-Fi</span>
        </div>
        <?php endif; ?>
        <?php if ($facilities['has_display_board']): ?>
        <div class="facility-item">
            <i class="fas fa-tv text-secondary"></i>
            <span>لوحة إعلانية</span>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<!-- ===== أزرار الإجراءات ===== -->
<div class="qr-actions">
    <a href="<?= BASE_URL ?>/report?station_id=<?= $station['id'] ?>"
       class="qr-action-btn qr-btn-report">
        <i class="fas fa-flag me-2"></i>
        إبلاغ عن مشكلة
    </a>
    <a href="<?= BASE_URL ?>/feedback?station_id=<?= $station['id'] ?>"
       class="qr-action-btn qr-btn-feedback">
        <i class="fas fa-star me-2"></i>
        تقييم الخدمة
    </a>
    <a href="<?= BASE_URL ?>/stations/<?= $station['id'] ?>"
       class="qr-action-btn qr-btn-info">
        <i class="fas fa-info me-2"></i>
        تفاصيل المحطة
    </a>
</div>

<!-- ===== ذيل الصفحة ===== -->
<footer class="qr-footer">
    <div class="qr-footer-content">
        <span class="qr-footer-brand">
            <i class="fas fa-bus me-1 text-warning"></i>
            نظام نقل المدينة - حمص
        </span>
        <span class="qr-footer-version">v<?= APP_VERSION ?></span>
    </div>
</footer>
