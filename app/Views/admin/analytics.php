<?php
$pageTitle  = 'الإحصائيات والتحليل';
$activeMenu = 'analytics';
$breadcrumbs = [['label' => 'الإحصائيات']];
?>

<div class="page-header">
    <div>
        <h2><i class="fas fa-chart-bar me-2 text-primary"></i>الإحصائيات والتحليل</h2>
    </div>
    <div class="analytics-period-selector">
        <a href="?period=week"
           class="btn <?= ($period ?? 'week') === 'week' ? 'btn-primary' : 'btn-outline-secondary' ?>">
            أسبوع
        </a>
        <a href="?period=month"
           class="btn <?= ($period ?? '') === 'month' ? 'btn-primary' : 'btn-outline-secondary' ?>">
            شهر
        </a>
        <a href="?period=year"
           class="btn <?= ($period ?? '') === 'year' ? 'btn-primary' : 'btn-outline-secondary' ?>">
            سنة
        </a>
    </div>
</div>

<!-- KPI Row -->
<div class="kpi-grid mb-4">
    <div class="kpi-card">
        <div class="kpi-icon blue"><i class="fas fa-qrcode"></i></div>
        <div>
            <div class="kpi-value"><?= number_format($stats['total_scans'] ?? 0) ?></div>
            <div class="kpi-label">مسح QR</div>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon green"><i class="fas fa-star"></i></div>
        <div>
            <div class="kpi-value"><?= number_format($stats['total_feedback'] ?? 0) ?></div>
            <div class="kpi-label">تقييم</div>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon orange"><i class="fas fa-flag"></i></div>
        <div>
            <div class="kpi-value"><?= number_format($stats['total_reports'] ?? 0) ?></div>
            <div class="kpi-label">بلاغ</div>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon teal"><i class="fas fa-user-check"></i></div>
        <div>
            <div class="kpi-value"><?= number_format($stats['new_users'] ?? 0) ?></div>
            <div class="kpi-label">مستخدم جديد</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- QR Scans Chart -->
    <div class="col-lg-8">
        <div class="analytics-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="fw-bold mb-0"><i class="fas fa-chart-line me-2 text-primary"></i>مسح QR عبر الزمن</h6>
            </div>
            <canvas id="scansChart"></canvas>
        </div>
    </div>

    <!-- Reports by Type -->
    <div class="col-lg-4">
        <div class="analytics-card h-100">
            <h6 class="fw-bold mb-3"><i class="fas fa-chart-pie me-2 text-danger"></i>البلاغات حسب النوع</h6>
            <canvas id="reportTypeChart" style="max-height:220px"></canvas>
        </div>
    </div>

    <!-- Feedback Trend -->
    <div class="col-lg-6">
        <div class="analytics-card">
            <h6 class="fw-bold mb-3"><i class="fas fa-star me-2 text-warning"></i>متوسط التقييم بمرور الوقت</h6>
            <canvas id="ratingChart" style="max-height:200px"></canvas>
        </div>
    </div>

    <!-- Top Routes by Feedback -->
    <div class="col-lg-6">
        <div class="analytics-card">
            <h6 class="fw-bold mb-3"><i class="fas fa-trophy me-2 text-warning"></i>أفضل الخطوط تقييماً</h6>
            <?php if (!empty($topRoutes)): ?>
            <?php foreach ($topRoutes as $i => $route): ?>
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="badge bg-light text-dark border" style="width:22px;text-align:center"><?= $i+1 ?></span>
                <span class="route-code-badge-sm"
                      style="background:<?= htmlspecialchars($route['color_hex'] ?? '#1565C0') ?>;color:#fff">
                    <?= htmlspecialchars($route['code']) ?>
                </span>
                <span class="small flex-1"><?= htmlspecialchars($route['name_ar']) ?></span>
                <div class="text-warning small">
                    <?php for($i2=1;$i2<=5;$i2++): ?>
                    <i class="fas fa-star <?= $i2 <= round($route['avg_rating']) ? '' : 'opacity-25' ?>" style="font-size:0.65rem"></i>
                    <?php endfor; ?>
                    <span class="ms-1 text-dark fw-bold" style="font-size:0.78rem"><?= number_format($route['avg_rating'], 1) ?></span>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Top Stations by Scan -->
    <div class="col-lg-6">
        <div class="analytics-card">
            <h6 class="fw-bold mb-3"><i class="fas fa-qrcode me-2 text-primary"></i>أكثر المحطات مسحاً</h6>
            <?php if (!empty($topStations)): ?>
            <?php foreach ($topStations as $st): ?>
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="fas fa-map-marker-alt text-primary"></i>
                <span class="small flex-1"><?= htmlspecialchars($st['name_ar']) ?></span>
                <div class="d-flex align-items-center gap-1">
                    <div class="progress" style="width:60px;height:6px">
                        <div class="progress-bar bg-primary"
                             style="width:<?= min(($st['scan_count'] / max(1, $topStations[0]['scan_count'])) * 100, 100) ?>%"></div>
                    </div>
                    <small class="text-muted"><?= number_format($st['scan_count'] ?? 0) ?></small>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Congestion Heatmap -->
    <div class="col-lg-6">
        <div class="analytics-card">
            <h6 class="fw-bold mb-3"><i class="fas fa-fire me-2 text-danger"></i>أكثر المحطات ازدحاماً</h6>
            <?php if (!empty($congestionStats)): ?>
            <?php foreach (array_slice($congestionStats, 0, 6) as $cs): ?>
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="fas fa-map-marker-alt text-danger"></i>
                <span class="small flex-1"><?= htmlspecialchars($cs['name_ar']) ?></span>
                <?php
                $congColor = ['empty'=>'info','normal'=>'success','crowded'=>'warning','very_crowded'=>'danger'];
                $congLabel = ['empty'=>'فارغ','normal'=>'عادي','crowded'=>'مزدحم','very_crowded'=>'مزدحم جداً'];
                $cong = $cs['avg_congestion_label'] ?? 'normal';
                ?>
                <span class="badge bg-<?= $congColor[$cong] ?? 'secondary' ?>">
                    <?= $congLabel[$cong] ?? $cong ?>
                </span>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
(function() {
    // Scans Chart
    const scansCtx = document.getElementById('scansChart');
    if (scansCtx) {
        new Chart(scansCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($chartData['labels'] ?? []) ?>,
                datasets: [{
                    label: 'مسح QR',
                    data: <?= json_encode($chartData['scans'] ?? []) ?>,
                    backgroundColor: 'rgba(21,101,192,0.7)',
                    borderRadius: 4,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f0f4f8' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    // Report Type Pie
    const rTypeCtx = document.getElementById('reportTypeChart');
    if (rTypeCtx) {
        new Chart(rTypeCtx, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($chartData['report_types'] ?? []) ?>,
                datasets: [{
                    data: <?= json_encode($chartData['report_counts'] ?? []) ?>,
                    backgroundColor: ['#C62828','#E65100','#F57F17','#1565C0','#6A1B9A','#2E7D32'],
                    borderWidth: 2, borderColor: '#fff'
                }]
            },
            options: {
                cutout: '55%',
                plugins: { legend: { position: 'bottom', labels: { font: { family: 'Cairo' }, boxWidth: 10 } } }
            }
        });
    }

    // Rating Chart
    const ratingCtx = document.getElementById('ratingChart');
    if (ratingCtx) {
        new Chart(ratingCtx, {
            type: 'line',
            data: {
                labels: <?= json_encode($chartData['rating_labels'] ?? []) ?>,
                datasets: [{
                    label: 'متوسط التقييم',
                    data: <?= json_encode($chartData['avg_ratings'] ?? []) ?>,
                    borderColor: '#F59E0B',
                    backgroundColor: 'rgba(245,158,11,0.1)',
                    fill: true, tension: 0.4,
                    pointBackgroundColor: '#F59E0B',
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { min: 0, max: 5, grid: { color: '#f0f4f8' } },
                    x: { grid: { display: false } }
                },
                plugins: { legend: { display: false } }
            }
        });
    }
})();
</script>
