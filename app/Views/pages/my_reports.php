<?php $pageTitle = 'بلاغاتي'; ?>

<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h2 class="fw-black mb-0">
            <i class="fas fa-flag text-danger me-2"></i>بلاغاتي
        </h2>
        <a href="<?= BASE_URL ?>/report" class="btn btn-outline-danger">
            <i class="fas fa-plus me-1"></i>بلاغ جديد
        </a>
    </div>

    <?php if (empty($reports)): ?>
    <div class="text-center py-5">
        <i class="fas fa-flag fa-4x text-muted mb-3 d-block opacity-30"></i>
        <h5 class="text-muted">لم تقدم أي بلاغات حتى الآن</h5>
        <a href="<?= BASE_URL ?>/report" class="btn btn-outline-danger mt-2">
            <i class="fas fa-flag me-1"></i>تقديم بلاغ
        </a>
    </div>
    <?php else: ?>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>النوع</th>
                        <th>الخط / المحطة</th>
                        <th>الوصف</th>
                        <th>الحالة</th>
                        <th>التاريخ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reports as $rep): ?>
                    <?php
                    $typeLabels = [
                        'delay'           => ['fas fa-clock text-warning',   'تأخير'],
                        'accident'        => ['fas fa-car-crash text-danger', 'حادث'],
                        'breakdown'       => ['fas fa-tools text-secondary',  'عطل'],
                        'overcrowding'    => ['fas fa-people-arrows text-info','ازدحام'],
                        'driver_behavior' => ['fas fa-user-times text-danger','سلوك السائق'],
                        'station_problem' => ['fas fa-map-marker-times text-secondary','مشكلة محطة'],
                        'other'           => ['fas fa-ellipsis-h text-muted', 'أخرى'],
                    ];
                    [$typeIcon, $typeLabel] = $typeLabels[$rep['type']] ?? ['fas fa-flag text-muted', $rep['type']];
                    $statusLabels = ['open'=>['danger','مفتوح'],'under_review'=>['warning','قيد المراجعة'],'resolved'=>['success','محلول'],'closed'=>['secondary','مغلق']];
                    [$statusColor, $statusLabel] = $statusLabels[$rep['status']] ?? ['secondary', $rep['status']];
                    ?>
                    <tr>
                        <td>
                            <i class="<?= $typeIcon ?> me-1"></i>
                            <?= $typeLabel ?>
                        </td>
                        <td>
                            <?php if ($rep['route_code']): ?>
                            <span class="badge bg-primary"><?= htmlspecialchars($rep['route_code']) ?></span>
                            <?php endif; ?>
                            <?php if ($rep['station_name']): ?>
                            <small class="text-muted d-block"><?= htmlspecialchars($rep['station_name']) ?></small>
                            <?php endif; ?>
                            <?php if (!$rep['route_code'] && !$rep['station_name']): ?>
                            <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span title="<?= htmlspecialchars($rep['description'] ?? '') ?>">
                                <?= htmlspecialchars(mb_substr($rep['description'] ?? '', 0, 60)) ?>
                                <?= mb_strlen($rep['description'] ?? '') > 60 ? '...' : '' ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-<?= $statusColor ?>"><?= $statusLabel ?></span>
                            <?php if ($rep['resolution_notes']): ?>
                            <small class="d-block text-success mt-1">
                                <i class="fas fa-check-circle me-1"></i>
                                <?= htmlspecialchars(mb_substr($rep['resolution_notes'], 0, 40)) ?>
                            </small>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted small"><?= date('d/m/Y', strtotime($rep['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>
