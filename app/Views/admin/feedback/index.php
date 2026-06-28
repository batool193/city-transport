<?php
$pageTitle  = 'التقييمات والآراء';
$activeMenu = 'feedback';
$breadcrumbs = [['label' => 'التقييمات']];
?>

<div class="page-header">
    <div>
        <h2><i class="fas fa-star me-2 text-warning"></i>التقييمات والآراء</h2>
        <div class="page-subtitle"><?= $pagination['total'] ?? count($feedback) ?> تقييم</div>
    </div>
    <form method="GET" class="d-flex gap-2">
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">كل الحالات</option>
            <option value="pending" <?= ($_GET['status'] ?? '') === 'pending' ? 'selected' : '' ?>>قيد المراجعة</option>
            <option value="approved" <?= ($_GET['status'] ?? '') === 'approved' ? 'selected' : '' ?>>معتمد</option>
            <option value="rejected" <?= ($_GET['status'] ?? '') === 'rejected' ? 'selected' : '' ?>>مرفوض</option>
        </select>
    </form>
</div>

<div class="admin-table-wrap">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>التقييم</th>
                    <th>الخط</th>
                    <th>التعليق</th>
                    <th>المستخدم</th>
                    <th>الحالة</th>
                    <th>التاريخ</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($feedback as $fb): ?>
                <tr>
                    <td>
                        <div>
                            <?php for($i=1;$i<=5;$i++): ?>
                            <i class="fas fa-star <?= $i <= ($fb['rating_overall'] ?? 0) ? 'text-warning' : 'text-muted' ?>"
                               style="font-size:0.8rem"></i>
                            <?php endfor; ?>
                            <span class="ms-1 fw-bold"><?= number_format($fb['rating_overall'] ?? 0, 1) ?></span>
                        </div>
                    </td>
                    <td>
                        <?= $fb['route_code'] ? '<span class="badge bg-primary">' . htmlspecialchars($fb['route_code']) . '</span>' : '<span class="text-muted">—</span>' ?>
                    </td>
                    <td style="max-width:200px">
                        <small class="text-truncate d-block" title="<?= htmlspecialchars($fb['comment'] ?? '') ?>">
                            <?= htmlspecialchars(mb_substr($fb['comment'] ?? '', 0, 80)) ?>
                        </small>
                    </td>
                    <td class="text-muted small">
                        <?= $fb['is_anonymous'] ? '<em>مجهول</em>' : htmlspecialchars($fb['user_name'] ?? '—') ?>
                    </td>
                    <td>
                        <span class="status-pill <?= $fb['status'] ?>">
                            <?= ['pending'=>'قيد المراجعة','approved'=>'معتمد','rejected'=>'مرفوض'][$fb['status']] ?? $fb['status'] ?>
                        </span>
                    </td>
                    <td class="text-muted small"><?= date('d/m/Y', strtotime($fb['created_at'])) ?></td>
                    <td>
                        <div class="action-btns">
                            <?php if ($fb['status'] === 'pending'): ?>
                            <a href="<?= BASE_URL ?>/admin/feedback/<?= $fb['id'] ?>/approve"
                               class="btn-action view" title="اعتماد">
                                <i class="fas fa-check"></i>
                            </a>
                            <a href="<?= BASE_URL ?>/admin/feedback/<?= $fb['id'] ?>/reject"
                               class="btn-action toggle" title="رفض">
                                <i class="fas fa-times"></i>
                            </a>
                            <?php endif; ?>
                            <a href="<?= BASE_URL ?>/admin/feedback/<?= $fb['id'] ?>/delete"
                               class="btn-action delete"
                               data-confirm="حذف هذا التقييم؟">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if (isset($pagination) && $pagination['total_pages'] > 1): ?>
    <div class="admin-pagination">
        <ul class="pagination pagination-sm ms-auto mb-0">
            <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
            <li class="page-item <?= $i === ($pagination['current_page'] ?? 1) ? 'active' : '' ?>">
                <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"><?= $i ?></a>
            </li>
            <?php endfor; ?>
        </ul>
    </div>
    <?php endif; ?>
</div>
