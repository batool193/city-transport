<?php $pageTitle = htmlspecialchars($route['name_ar']); ?>

<!-- Route Header -->
<div class="route-detail-header" style="background:<?= htmlspecialchars($route['color_hex'] ?? '#1565C0') ?>">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center gap-3">
                    <div class="route-code-xl" style="color:<?= htmlspecialchars($route['color_hex'] ?? '#1565C0') ?>">
                        <?= htmlspecialchars($route['code']) ?>
                    </div>
                    <div>
                        <h1 class="mb-1"><?= htmlspecialchars($route['name_ar']) ?></h1>
                        <p class="mb-2 opacity-75"><?= htmlspecialchars($route['name_en'] ?? '') ?></p>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge bg-white <?= $route['status'] === 'active' ? 'text-success' : 'text-warning' ?>">
                                <i class="fas fa-circle me-1" style="font-size:0.5rem"></i>
                                <?= ['active'=>'نشط','suspended'=>'معلق','maintenance'=>'صيانة','inactive'=>'متوقف'][$route['status']] ?? $route['status'] ?>
                            </span>
                            <span class="badge bg-white text-dark">
                                <?= ['bus'=>'باص','minibus'=>'سرفيس','metro'=>'مترو','tram'=>'ترامواي','shared_taxi'=>'سيارة أجرة'][$route['type']] ?? $route['type'] ?>
                            </span>
                            <?php if ($route['frequency_minutes']): ?>
                            <span class="badge bg-white text-dark">
                                <i class="fas fa-clock me-1"></i>
                                كل <?= $route['frequency_minutes'] ?> دقيقة
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <?php if (!empty($route['avg_rating'])): ?>
                <div class="text-white mb-2">
                    <?php for($i=1;$i<=5;$i++): ?>
                    <i class="fas fa-star <?= $i <= round($route['avg_rating']) ? 'text-warning' : 'text-white opacity-50' ?>"></i>
                    <?php endfor; ?>
                    <span class="ms-1"><?= number_format($route['avg_rating'], 1) ?></span>
                </div>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>/map?route=<?= $route['code'] ?>" class="btn btn-light">
                    <i class="fas fa-map me-1"></i>عرض المسار
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="row g-4">

        <!-- LEFT: Stations + Schedule -->
        <div class="col-lg-8">

            <!-- Active Alerts -->
            <?php if (!empty($routeAlerts)): ?>
            <?php foreach ($routeAlerts as $alert): ?>
            <div class="alert alert-<?= $alert['severity'] === 'critical' ? 'danger' : 'warning' ?> d-flex gap-2 mb-3">
                <i class="fas fa-exclamation-triangle mt-1"></i>
                <div>
                    <strong><?= htmlspecialchars($alert['title_ar']) ?></strong>
                    <?php if ($alert['description_ar']): ?>
                    <p class="mb-0 small mt-1"><?= htmlspecialchars($alert['description_ar']) ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>

            <!-- Route Stations -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-bold">
                    <i class="fas fa-map-marker-alt me-2" style="color:<?= htmlspecialchars($route['color_hex'] ?? '#1565C0') ?>"></i>
                    محطات الخط (<?= count($stations) ?> محطة)
                </div>
                <div class="card-body p-0">
                    <?php if (empty($stations)): ?>
                    <p class="text-muted text-center py-4">لا توجد محطات مضافة لهذا الخط</p>
                    <?php else: ?>
                    <div class="route-stations-timeline p-3">
                        <?php foreach ($stations as $i => $st): ?>
                        <div class="station-timeline-item <?= $st['is_terminal'] ? 'terminal' : ($st['is_major_stop'] ? 'major' : '') ?>">
                            <div class="timeline-dot" style="border-color:<?= htmlspecialchars($route['color_hex'] ?? '#1565C0') ?>">
                                <span><?= $st['stop_order'] ?></span>
                            </div>
                            <div class="timeline-content">
                                <a href="<?= BASE_URL ?>/stations/<?= $st['id'] ?>" class="fw-bold text-dark text-decoration-none">
                                    <?= htmlspecialchars($st['name_ar']) ?>
                                </a>
                                <div class="d-flex gap-3 mt-1 flex-wrap">
                                    <small class="text-muted">
                                        <span class="badge bg-light text-dark border"><?= htmlspecialchars($st['code']) ?></span>
                                    </small>
                                    <?php if ($st['avg_travel_time_from_prev']): ?>
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        +<?= $st['avg_travel_time_from_prev'] ?> دق.
                                    </small>
                                    <?php endif; ?>
                                    <?php if ($st['qr_token']): ?>
                                    <a href="<?= BASE_URL ?>/station/qr/<?= $st['qr_token'] ?>"
                                       class="text-decoration-none">
                                        <small class="text-success">
                                            <i class="fas fa-qrcode me-1"></i>QR
                                        </small>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php if ($i < count($stations)-1): ?>
                            <div class="timeline-line" style="border-color:<?= htmlspecialchars($route['color_hex'] ?? '#1565C0') ?>"></div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Schedule -->
            <?php if (!empty($schedule)): ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-bold">
                    <i class="fas fa-calendar-alt me-2 text-primary"></i>
                    الجدول الزمني اليومي
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($schedule as $trip): ?>
                        <span class="badge bg-light text-dark border px-3 py-2" style="font-size:0.85rem">
                            <i class="fas fa-clock me-1 text-primary"></i>
                            <?= substr($trip['departure_time'], 0, 5) ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                    <p class="text-muted small mt-2 mb-0">
                        <i class="fas fa-info-circle me-1"></i>
                        أوقات الانطلاق من المحطة الأولى
                    </p>
                </div>
            </div>
            <?php endif; ?>

            <!-- Feedback Section -->
            <?php if (!empty($feedback)): ?>
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold d-flex justify-content-between">
                    <span><i class="fas fa-star me-2 text-warning"></i>تقييمات الخط</span>
                    <a href="<?= BASE_URL ?>/feedback?route_id=<?= $route['id'] ?>" class="btn btn-outline-warning btn-sm">تقييم</a>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <?php foreach (array_slice($feedback, 0, 3) as $fb): ?>
                        <div class="col-md-4">
                            <div class="p-3 border rounded">
                                <div class="mb-1">
                                    <?php for($i=1;$i<=5;$i++): ?>
                                    <i class="fas fa-star <?= $i <= ($fb['rating_overall'] ?? 0) ? 'text-warning' : 'text-muted' ?>" style="font-size:0.8rem"></i>
                                    <?php endfor; ?>
                                </div>
                                <p class="text-muted small mb-1">
                                    "<?= htmlspecialchars(mb_substr($fb['comment'] ?? '', 0, 80)) ?>..."
                                </p>
                                <small class="text-muted">
                                    <i class="fas fa-user me-1"></i>
                                    <?= htmlspecialchars($fb['user_name'] ?? 'مستخدم') ?>
                                </small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- RIGHT: Info -->
        <div class="col-lg-4">
            <!-- Route Info Card -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white fw-bold">
                    <i class="fas fa-info-circle me-2 text-primary"></i>معلومات الخط
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted small">الرمز</span>
                        <strong><?= htmlspecialchars($route['code']) ?></strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted small">النوع</span>
                        <span><?= ['bus'=>'باص','minibus'=>'سرفيس','metro'=>'مترو','tram'=>'ترامواي','shared_taxi'=>'سيارة أجرة'][$route['type']] ?? $route['type'] ?></span>
                    </li>
                    <?php if ($route['frequency_minutes']): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted small">التكرار</span>
                        <span>كل <?= $route['frequency_minutes'] ?> دقيقة</span>
                    </li>
                    <?php endif; ?>
                    <?php if ($route['fare'] ?? 0): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted small">التعرفة</span>
                        <strong><?= number_format($route['fare']) ?> ل.س</strong>
                    </li>
                    <?php endif; ?>
                    <?php if ($route['operating_hours_start'] ?? null): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted small">أوقات العمل</span>
                        <span dir="ltr">
                            <?= substr($route['operating_hours_start'], 0, 5) ?>
                            &ndash;
                            <?= substr($route['operating_hours_end'], 0, 5) ?>
                        </span>
                    </li>
                    <?php endif; ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted small">عدد المحطات</span>
                        <span><?= count($stations) ?> محطة</span>
                    </li>
                </ul>
            </div>

            <!-- Active Vehicles on Route -->
            <?php if (!empty($activeVehicles)): ?>
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white fw-bold">
                    <i class="fas fa-bus me-2 text-warning"></i>مركبات نشطة
                    <span class="badge bg-success ms-1"><?= count($activeVehicles) ?></span>
                </div>
                <div class="card-body p-0">
                    <?php foreach ($activeVehicles as $v): ?>
                    <div class="d-flex align-items-center gap-3 px-3 py-2 border-bottom">
                        <div style="width:36px;height:36px;border-radius:50%;background:#fff3e0;display:flex;align-items:center;justify-content:center">
                            <i class="fas fa-bus text-warning"></i>
                        </div>
                        <div>
                            <div class="fw-bold small"><?= htmlspecialchars($v['vehicle_code']) ?></div>
                            <div class="text-muted" style="font-size:0.72rem">
                                <?= htmlspecialchars($v['plate_number']) ?>
                                · <?= $v['speed_kmh'] ?? 0 ?> كم/س
                            </div>
                        </div>
                        <?php if ($v['congestion_level'] && $v['congestion_level'] !== 'normal'): ?>
                        <span class="badge bg-<?= $v['congestion_level'] === 'crowded' ? 'warning text-dark' : 'danger' ?> me-0 ms-auto">
                            <?= $v['congestion_level'] === 'crowded' ? 'مزدحم' : 'مزدحم جداً' ?>
                        </span>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Actions -->
            <div class="card border-0 shadow-sm">
                <div class="card-body d-grid gap-2">
                    <a href="<?= BASE_URL ?>/feedback?route_id=<?= $route['id'] ?>"
                       class="btn btn-outline-warning">
                        <i class="fas fa-star me-2"></i>تقييم هذا الخط
                    </a>
                    <a href="<?= BASE_URL ?>/report?route_id=<?= $route['id'] ?>"
                       class="btn btn-outline-danger">
                        <i class="fas fa-flag me-2"></i>الإبلاغ عن مشكلة
                    </a>
                    <a href="<?= BASE_URL ?>/map?route=<?= $route['code'] ?>"
                       class="btn btn-outline-primary">
                        <i class="fas fa-map me-2"></i>المسار على الخريطة
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.route-detail-header {
    color: #fff;
    padding: 2rem 0;
}
.route-code-xl {
    width: 70px; height: 70px;
    background: rgba(255,255,255,0.95);
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem; font-weight: 900;
    flex-shrink: 0; box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}
/* Timeline */
.route-stations-timeline { position: relative; }
.station-timeline-item { display: flex; position: relative; margin-bottom: 0; padding-bottom: 0; }
.timeline-dot {
    width: 32px; height: 32px; border-radius: 50%;
    background: #fff; border: 3px solid #1565C0;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.7rem; font-weight: 700; flex-shrink: 0;
    margin-top: 4px; position: relative; z-index: 1;
}
.station-timeline-item.terminal .timeline-dot { background: #C62828; border-color: #C62828; color: #fff; }
.station-timeline-item.major    .timeline-dot { background: #1565C0; color: #fff; }
.timeline-content { padding: 0.25rem 0 1.25rem 1rem; flex: 1; }
.timeline-line {
    position: absolute;
    top: 36px; right: 16px;
    width: 2px; height: calc(100% - 12px);
    border-right: 2px dashed #1565C0;
    z-index: 0;
}
.station-timeline-item:last-child .timeline-line { display: none; }
</style>
