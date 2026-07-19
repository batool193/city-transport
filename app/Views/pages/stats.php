<?php $pageTitle = 'الإحصاءات العامة'; ?>

<div class="container py-5">

    <div class="d-flex align-items-center mb-4 gap-3">
        <div style="width:48px;height:48px;border-radius:12px;background:#eff6ff;display:flex;align-items:center;justify-content:center">
            <i class="fas fa-chart-bar text-primary fa-lg"></i>
        </div>
        <div>
            <h2 class="fw-black mb-0">الإحصاءات العامة</h2>
            <p class="text-muted mb-0 small">نظرة شاملة على أداء شبكة النقل العام</p>
        </div>
    </div>

    <!-- KPIs -->
    <div class="row g-3 mb-5">
        <?php
        $kpis = [
            ['fas fa-route',       'primary', 'خطوط نشطة',       $stats['routes']],
            ['fas fa-map-marker-alt','success','محطات',            $stats['stations']],
            ['fas fa-bus',         'warning', 'مركبات',           $stats['vehicles']],
            ['fas fa-qrcode',      'info',    'مسح QR',           number_format($stats['scans'])],
            ['fas fa-star',        'danger',  'تقييمات معتمدة',   $stats['feedback']],
            ['fas fa-flag',        'secondary','بلاغات مقدَّمة',   $stats['reports']],
        ];
        foreach ($kpis as [$icon, $color, $label, $value]):
        ?>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm h-100 text-center py-3 px-2">
                <div style="width:44px;height:44px;border-radius:10px;margin:0 auto 0.6rem;
                     background:var(--bs-<?= $color ?>-bg-subtle,#f1f5f9);
                     display:flex;align-items:center;justify-content:center">
                    <i class="<?= $icon ?> text-<?= $color ?>"></i>
                </div>
                <div style="font-size:1.8rem;font-weight:900;line-height:1"><?= $value ?></div>
                <div class="text-muted small mt-1"><?= $label ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-4 mb-5">

        <!-- أكثر المحطات مسحاً -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-qrcode text-primary me-2"></i>
                        أكثر المحطات مسحاً للـ QR
                    </h6>
                </div>
                <div class="card-body">
                    <?php if (empty($topStations)): ?>
                    <p class="text-muted text-center py-3">لا توجد بيانات مسح بعد</p>
                    <?php else: ?>
                    <?php
                    $maxScan = max(array_column($topStations, 'scan_count')) ?: 1;
                    foreach ($topStations as $st):
                        $pct = round($st['scan_count'] / $maxScan * 100);
                    ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-medium small"><?= htmlspecialchars($st['name_ar']) ?></span>
                            <span class="badge bg-primary rounded-pill"><?= number_format($st['scan_count']) ?></span>
                        </div>
                        <div class="progress" style="height:6px;border-radius:3px">
                            <div class="progress-bar bg-primary" style="width:<?= $pct ?>%"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- أفضل الخطوط تقييماً -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-star text-warning me-2"></i>
                        أفضل الخطوط تقييماً
                    </h6>
                </div>
                <div class="card-body">
                    <?php if (empty($topRoutes)): ?>
                    <p class="text-muted text-center py-3">لا توجد تقييمات بعد</p>
                    <?php else: ?>
                    <?php foreach ($topRoutes as $rt): ?>
                    <div class="d-flex align-items-center gap-3 mb-3 pb-2 border-bottom">
                        <span class="badge fw-bold fs-6 px-3 py-2"
                              style="background:<?= htmlspecialchars($rt['color_hex']) ?>;color:#fff;min-width:60px;text-align:center">
                            <?= htmlspecialchars($rt['code']) ?>
                        </span>
                        <div class="flex-fill">
                            <div class="fw-medium small"><?= htmlspecialchars($rt['name_ar']) ?></div>
                            <div class="text-muted" style="font-size:.75rem"><?= $rt['reviews'] ?> تقييم</div>
                        </div>
                        <div class="text-end">
                            <div style="font-size:1.2rem;font-weight:900;color:#f59e0b"><?= $rt['avg_rating'] ?? '—' ?></div>
                            <div class="text-warning" style="font-size:.7rem">
                                <?php for ($i=1;$i<=5;$i++): ?>
                                <i class="fas fa-star<?= $i<=round($rt['avg_rating']??0)?'':'-o' ?>"></i>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">

        <!-- توزيع أنواع الخطوط -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-bus text-success me-2"></i>
                        توزيع أنواع الخطوط
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="routeTypesChart" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- توزيع البلاغات -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-flag text-danger me-2"></i>
                        توزيع البلاغات حسب النوع
                    </h6>
                </div>
                <div class="card-body">
                    <?php if (empty($reportTypes)): ?>
                    <p class="text-muted text-center py-5">لا توجد بلاغات بعد</p>
                    <?php else: ?>
                    <canvas id="reportTypesChart" height="200"></canvas>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- رسالة تشجيعية -->
    <div class="card border-0 shadow-sm"
         style="background:linear-gradient(135deg,#1565C0,#0D47A1);color:#fff">
        <div class="card-body text-center py-4">
            <i class="fas fa-city fa-3x mb-3 opacity-75"></i>
            <h5 class="fw-bold mb-2">شكراً لاستخدامكم خدمة نقل حمص</h5>
            <p class="opacity-75 mb-3">نعمل باستمرار على تحسين الخدمة بناءً على ملاحظاتكم وتقييماتكم</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="<?= BASE_URL ?>/feedback" class="btn btn-light btn-sm px-4">
                    <i class="fas fa-star me-1"></i>قيّم الخدمة
                </a>
                <a href="<?= BASE_URL ?>/report" class="btn btn-outline-light btn-sm px-4">
                    <i class="fas fa-flag me-1"></i>أبلغ عن مشكلة
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function() {
    const typeLabels = <?= json_encode(array_column($routeTypes, 'type')) ?>;
    const typeCounts = <?= json_encode(array_column($routeTypes, 'cnt')) ?>;

    if (typeLabels.length) {
        const typeMap = { bus:'باص', minibus:'ميني باص', tram:'ترام', other:'أخرى' };
        const ctx = document.getElementById('routeTypesChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: typeLabels.map(t => typeMap[t] || t),
                datasets: [{ data: typeCounts,
                    backgroundColor: ['#1565C0','#2196F3','#4CAF50','#FF9800','#9C27B0'],
                    borderWidth: 2 }]
            },
            options: { plugins: { legend: { position:'bottom' } }, cutout:'65%' }
        });
    }

    <?php if (!empty($reportTypes)): ?>
    const rLabels = <?= json_encode(array_column($reportTypes, 'type')) ?>;
    const rCounts = <?= json_encode(array_column($reportTypes, 'cnt')) ?>;
    const rMap = { delay:'تأخير', congestion:'ازدحام', accident:'حادث',
                   vehicle_problem:'عطل مركبة', station_problem:'مشكلة محطة',
                   driver_behavior:'سلوك سائق', other:'أخرى' };
    const rCtx = document.getElementById('reportTypesChart').getContext('2d');
    new Chart(rCtx, {
        type: 'bar',
        data: {
            labels: rLabels.map(l => rMap[l] || l),
            datasets: [{
                label: 'عدد البلاغات',
                data: rCounts,
                backgroundColor: '#ef4444aa',
                borderColor: '#ef4444',
                borderWidth: 1,
                borderRadius: 6
            }]
        },
        options: {
            indexAxis: 'y',
            plugins: { legend: { display:false } },
            scales: { x: { beginAtZero:true, ticks:{ stepSize:1 } } }
        }
    });
    <?php endif; ?>
})();
</script>
