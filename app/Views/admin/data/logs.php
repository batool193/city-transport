<?php
$pageTitle  = 'سجل الاستيراد';
$activeMenu = 'data';
$breadcrumbs = [
    ['label' => 'استيراد البيانات', 'url' => BASE_URL . '/admin/data'],
    ['label' => 'سجل الاستيراد']
];
?>

<div class="page-header">
    <h2><i class="fas fa-history me-2 text-primary"></i>سجل الاستيراد</h2>
    <a href="<?= BASE_URL ?>/admin/data" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-right me-1"></i>العودة
    </a>
</div>

<div class="admin-table-wrap">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>نوع البيانات</th>
                    <th>اسم الملف</th>
                    <th>الحالة</th>
                    <th>مستورد</th>
                    <th>فشل</th>
                    <th>رسالة الخطأ</th>
                    <th>المستخدم</th>
                    <th>التاريخ</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $log): ?>
                <tr class="import-log-row <?= $log['status'] === 'failed' ? 'failed' : ($log['status'] === 'completed' ? 'success' : '') ?>">
                    <td class="fw-bold"><?= htmlspecialchars($log['data_type']) ?></td>
                    <td class="text-muted small"><?= htmlspecialchars(basename($log['file_name'] ?? '')) ?></td>
                    <td>
                        <span class="badge bg-<?= $log['status'] === 'completed' ? 'success' : ($log['status'] === 'failed' ? 'danger' : 'warning text-dark') ?>">
                            <?= ['completed'=>'مكتمل','failed'=>'فشل','processing'=>'جاري'][$log['status']] ?? $log['status'] ?>
                        </span>
                    </td>
                    <td class="text-success fw-bold"><?= $log['records_imported'] ?? 0 ?></td>
                    <td class="<?= ($log['records_failed'] ?? 0) > 0 ? 'text-danger fw-bold' : 'text-muted' ?>">
                        <?= $log['records_failed'] ?? 0 ?>
                    </td>
                    <td>
                        <?php if ($log['error_message']): ?>
                        <small class="text-danger"><?= htmlspecialchars(mb_substr($log['error_message'], 0, 60)) ?>...</small>
                        <?php endif; ?>
                    </td>
                    <td class="text-muted small"><?= htmlspecialchars($log['user_name'] ?? 'النظام') ?></td>
                    <td class="text-muted small"><?= date('d/m/Y H:i', strtotime($log['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
