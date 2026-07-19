<?php
$pageTitle  = 'لوحة التحكم';
$activeMenu = 'dashboard';
?>

<!-- KPI Grid -->
<div class="page-header">
    <div>
        <h2><i class="fas fa-tachometer-alt me-2 text-primary"></i>لوحة التحكم</h2>
        <div class="page-subtitle">آخر تحديث: <?= date('H:i - d/m/Y') ?></div>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/admin/analytics" class="btn btn-outline-primary btn-sm">
            <i class="fas fa-chart-bar me-1"></i>الإحصائيات التفصيلية
        </a>
        <a href="<?= BASE_URL ?>/admin/data" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-file-import me-1"></i>استيراد بيانات
        </a>
    </div>
</div>

<!-- KPI Cards -->
<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-icon blue"><i class="fas fa-route"></i></div>
        <div>
            <div class="kpi-value"><?= $stats['total_routes'] ?? 0 ?></div>
            <div class="kpi-label">إجمالي الخطوط</div>
            <div class="kpi-change up">
                <i class="fas fa-check-circle"></i>
                <?= $stats['active_routes'] ?? 0 ?> نشط
            </div>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon green"><i class="fas fa-map-marker-alt"></i></div>
        <div>
            <div class="kpi-value"><?= $stats['total_stations'] ?? 0 ?></div>
            <div class="kpi-label">المحطات</div>
            <div class="kpi-change up">
                <i class="fas fa-qrcode"></i>
                <?= $stats['stations_with_qr'] ?? 0 ?> بـ QR
            </div>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon orange"><i class="fas fa-bus"></i></div>
        <div>
            <div class="kpi-value"><?= $stats['total_vehicles'] ?? 0 ?></div>
            <div class="kpi-label">المركبات</div>
            <div class="kpi-change up">
                <i class="fas fa-circle text-success" style="font-size:0.5rem"></i>
                <?= $stats['active_vehicles'] ?? 0 ?> نشطة
            </div>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon purple"><i class="fas fa-users"></i></div>
        <div>
            <div class="kpi-value"><?= $stats['total_users'] ?? 0 ?></div>
            <div class="kpi-label">المستخدمون</div>
            <div class="kpi-change up">
                <i class="fas fa-user-plus"></i>
                مسجلون
            </div>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon red"><i class="fas fa-flag"></i></div>
        <div>
            <div class="kpi-value"><?= $stats['open_reports'] ?? 0 ?></div>
            <div class="kpi-label">بلاغات مفتوحة</div>
            <div class="kpi-change <?= ($stats['open_reports'] ?? 0) > 5 ? 'down' : 'up' ?>">
                <i class="fas fa-<?= ($stats['open_reports'] ?? 0) > 5 ? 'arrow-up' : 'check' ?>"></i>
                <?= ($stats['open_reports'] ?? 0) > 5 ? 'تحتاج مراجعة' : 'جيد' ?>
            </div>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon teal"><i class="fas fa-star"></i></div>
        <div>
            <div class="kpi-value"><?= number_format($stats['avg_rating'] ?? 0, 1) ?></div>
            <div class="kpi-label">متوسط التقييم</div>
            <div class="kpi-change up">
                <i class="fas fa-comment"></i>
                <?= $stats['total_feedback'] ?? 0 ?> تقييم
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-3">
    <!-- Line Chart: Daily Scans -->
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <span><i class="fas fa-chart-line me-2 text-primary"></i>مسح QR يومياً (آخر 14 يوم)</span>
                <span class="text-muted" style="font-size:0.75rem;font-weight:400">إجمالي: <?= array_sum($chartData['daily_scans'] ?? [0]) ?></span>
            </div>
            <div class="admin-card-body">
                <div class="chart-container">
                    <canvas id="scanChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Pie: Route Types -->
    <div class="col-lg-4">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <span><i class="fas fa-chart-pie me-2 text-success"></i>توزيع أنواع الخطوط</span>
            </div>
            <div class="admin-card-body d-flex align-items-center justify-content-center">
                <canvas id="routeTypeChart" style="max-height:230px"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Row -->
<div class="row g-3">

    <!-- Recent Activity -->
    <div class="col-lg-5">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <span><i class="fas fa-history me-2 text-warning"></i>آخر الأحداث</span>
                <a href="<?= BASE_URL ?>/admin/audit-logs" class="btn btn-outline-secondary btn-sm" style="font-size:0.72rem">عرض الكل</a>
            </div>
            <div class="admin-card-body p-0">
                <div class="activity-feed px-3">
                    <?php if (!empty($recentActivity)): ?>
                        <?php foreach ($recentActivity as $log): ?>
                        <?php
                        $dotColor = match($log['action'] ?? '') {
                            'create' => 'green',
                            'update' => 'blue',
                            'delete' => 'red',
                            default  => 'orange'
                        };
                        $icon = match($log['action'] ?? '') {
                            'create' => 'plus',
                            'update' => 'edit',
                            'delete' => 'trash',
                            'login'  => 'sign-in-alt',
                            default  => 'info'
                        };
                        ?>
                        <div class="activity-item">
                            <div class="activity-dot <?= $dotColor ?>">
                                <i class="fas fa-<?= $icon ?>"></i>
                            </div>
                            <div class="activity-text">
                                <strong><?= htmlspecialchars($log['user_name'] ?? 'النظام') ?></strong>
                                <span class="text-muted">
                                    <?= $log['action'] === 'create' ? 'أضاف' : ($log['action'] === 'update' ? 'عدّل' : ($log['action'] === 'delete' ? 'حذف' : $log['action'])) ?>
                                </span>
                                <?= htmlspecialchars($log['table_name'] ?? '') ?>
                                <?php if ($log['record_id']): ?>
                                <small class="text-muted">#<?= $log['record_id'] ?></small>
                                <?php endif; ?>
                            </div>
                            <div class="activity-time" data-time="<?= $log['created_at'] ?>">
                                <?= date('H:i', strtotime($log['created_at'])) ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted text-center py-4">لا توجد أحداث حديثة</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Open Reports -->
    <div class="col-lg-4">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <span><i class="fas fa-flag me-2 text-danger"></i>بلاغات تحتاج مراجعة</span>
                <a href="<?= BASE_URL ?>/admin/reports" class="btn btn-outline-danger btn-sm" style="font-size:0.72rem">كل البلاغات</a>
            </div>
            <div class="admin-card-body p-0">
                <?php if (!empty($openReports)): ?>
                    <?php foreach (array_slice($openReports, 0, 6) as $rep): ?>
                    <div class="d-flex align-items-center gap-2 px-3 py-2" style="border-bottom:1px solid #f7fafc;font-size:0.82rem">
                        <i class="fas fa-<?= $rep['type'] === 'delay' ? 'clock' : ($rep['type'] === 'accident' ? 'car-crash' : 'exclamation-circle') ?> text-danger"></i>
                        <div class="flex-1">
                            <div><?= htmlspecialchars($rep['description'] ? mb_substr($rep['description'], 0, 45) . '...' : ($rep['type'] ?? '')) ?></div>
                            <small class="text-muted"><?= htmlspecialchars($rep['route_code'] ?? 'عام') ?> · <?= date('d/m H:i', strtotime($rep['created_at'])) ?></small>
                        </div>
                        <a href="<?= BASE_URL ?>/admin/reports/<?= $rep['id'] ?>" class="btn-action view">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted text-center py-4 small">
                        <i class="fas fa-check-circle text-success fa-2x d-block mb-2"></i>
                        لا توجد بلاغات مفتوحة
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Routes Status Summary -->
    <div class="col-lg-3">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <span><i class="fas fa-route me-2 text-primary"></i>حالة الخطوط</span>
            </div>
            <div class="admin-card-body">
                <?php if (!empty($routesSummary)): ?>
                    <?php foreach ($routesSummary as $route): ?>
                    <div class="route-stat-bar">
                        <div class="rs-header">
                            <span>
                                <span class="route-code-badge-sm"
                                      style="background:<?= htmlspecialchars($route['color_hex'] ?? '#1565C0') ?>;color:<?= htmlspecialchars($route['text_color_hex'] ?? '#fff') ?>">
                                    <?= htmlspecialchars($route['code']) ?>
                                </span>
                            </span>
                            <span class="status-pill <?= $route['status'] ?>">
                                <?= ['active'=>'نشط','suspended'=>'معلق','maintenance'=>'صيانة','inactive'=>'متوقف'][$route['status']] ?? $route['status'] ?>
                            </span>
                        </div>
                        <div class="d-flex justify-content-between text-muted" style="font-size:0.72rem">
                            <span><?= $route['stations_count'] ?? 0 ?> محطة</span>
                            <span>كل <?= $route['frequency_minutes'] ?? '?' ?> دق.</span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                <div class="text-center mt-2">
                    <a href="<?= BASE_URL ?>/admin/routes" class="btn btn-outline-primary btn-sm w-100">
                        إدارة كل الخطوط
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Active Alerts Banner -->
<?php if (!empty($activeAlerts)): ?>
<div class="admin-card mt-3">
    <div class="admin-card-header">
        <span><i class="fas fa-exclamation-triangle me-2 text-warning"></i>تنبيهات الخدمة النشطة</span>
        <a href="<?= BASE_URL ?>/admin/alerts" class="btn btn-outline-warning btn-sm" style="font-size:0.72rem">إدارة التنبيهات</a>
    </div>
    <div class="admin-card-body">
        <div class="row g-2">
            <?php foreach ($activeAlerts as $alert): ?>
            <div class="col-md-4">
                <div class="d-flex align-items-start gap-2 p-2 rounded" style="background:#fff7ed;font-size:0.82rem">
                    <i class="fas fa-exclamation-circle text-warning mt-1"></i>
                    <div>
                        <div class="fw-bold"><?= htmlspecialchars($alert['title_ar']) ?></div>
                        <div class="text-muted small">
                            <span class="severity-badge <?= $alert['severity'] ?>"><?= $alert['severity'] ?></span>
                            <?php if ($alert['route_code']): ?>
                            · <?= htmlspecialchars($alert['route_code']) ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <a href="<?= BASE_URL ?>/admin/alerts/<?= $alert['id'] ?>/edit" class="btn-action edit me-0 ms-auto">
                        <i class="fas fa-edit"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Inline Charts JS -->
<script>
(function() {
    // Daily scan chart
    const scanCtx = document.getElementById('scanChart');
    if (scanCtx) {
        const labels = <?= json_encode($chartData['labels'] ?? []) ?>;
        const data   = <?= json_encode($chartData['daily_scans'] ?? []) ?>;

        new Chart(scanCtx, {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    label: 'عمليات مسح QR',
                    data,
                    borderColor: '#1565C0',
                    backgroundColor: 'rgba(21,101,192,0.08)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#1565C0',
                    pointRadius: 4,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: { rtl: true }
                },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f0f4f8' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    // Route type pie
    const typeCtx = document.getElementById('routeTypeChart');
    if (typeCtx) {
        const types  = <?= json_encode($chartData['route_types'] ?? []) ?>;
        const counts = <?= json_encode($chartData['route_type_counts'] ?? []) ?>;
        const colors = ['#1565C0','#2E7D32','#C62828','#E65100','#6A1B9A'];

        new Chart(typeCtx, {
            type: 'doughnut',
            data: {
                labels: types,
                datasets: [{
                    data: counts,
                    backgroundColor: colors,
                    borderWidth: 2,
                    borderColor: '#fff',
                }]
            },
            options: {
                responsive: true,
                cutout: '60%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { font: { family: 'Cairo' }, padding: 12, boxWidth: 12 }
                    }
                }
            }
        });
    }
})();
</script>
