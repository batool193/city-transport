<?php
$pageTitle  = 'سجل الأحداث';
$activeMenu = 'audit';
$breadcrumbs = [['label' => 'سجل الأحداث']];
?>

<div class="page-header">
    <div>
        <h2><i class="fas fa-history me-2 text-primary"></i>سجل الأحداث</h2>
        <div class="page-subtitle"><?= $pagination['total'] ?? count($logs) ?> حدث</div>
    </div>
    <form method="GET" class="d-flex gap-2">
        <select name="action" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">كل الإجراءات</option>
            <option value="create" <?= ($_GET['action'] ?? '') === 'create' ? 'selected' : '' ?>>إضافة</option>
            <option value="update" <?= ($_GET['action'] ?? '') === 'update' ? 'selected' : '' ?>>تعديل</option>
            <option value="delete" <?= ($_GET['action'] ?? '') === 'delete' ? 'selected' : '' ?>>حذف</option>
            <option value="login"  <?= ($_GET['action'] ?? '') === 'login'  ? 'selected' : '' ?>>تسجيل دخول</option>
        </select>
        <input type="text" name="table" class="form-control form-control-sm"
               placeholder="جدول..."
               value="<?= htmlspecialchars($_GET['table'] ?? '') ?>"
               style="max-width:120px">
        <button type="submit" class="btn btn-sm btn-outline-secondary">بحث</button>
    </form>
</div>

<div class="admin-table-wrap">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>الإجراء</th>
                    <th>الجدول</th>
                    <th>رقم السجل</th>
                    <th>المستخدم</th>
                    <th>عنوان IP</th>
                    <th>التاريخ</th>
                    <th>التفاصيل</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $log): ?>
                <tr class="audit-row">
                    <td>
                        <span class="audit-action-badge <?= $log['action'] ?>">
                            <?= ['create'=>'إضافة','update'=>'تعديل','delete'=>'حذف','login'=>'دخول','logout'=>'خروج'][$log['action']] ?? $log['action'] ?>
                        </span>
                    </td>
                    <td class="text-muted small"><?= htmlspecialchars($log['table_name'] ?? '—') ?></td>
                    <td class="text-muted small"><?= $log['record_id'] ? '#' . $log['record_id'] : '—' ?></td>
                    <td>
                        <div class="small fw-bold"><?= htmlspecialchars($log['user_name'] ?? 'النظام') ?></div>
                    </td>
                    <td class="text-muted small" dir="ltr"><?= htmlspecialchars($log['ip_address'] ?? '') ?></td>
                    <td class="text-muted small"><?= date('d/m/Y H:i', strtotime($log['created_at'])) ?></td>
                    <td>
                        <?php if ($log['new_values'] || $log['old_values']): ?>
                        <button class="btn-action view" onclick="showDetails(this)"
                                data-old='<?= htmlspecialchars($log['old_values'] ?? '{}') ?>'
                                data-new='<?= htmlspecialchars($log['new_values'] ?? '{}') ?>'>
                            <i class="fas fa-eye"></i>
                        </button>
                        <?php endif; ?>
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

<!-- Details Modal -->
<div class="modal fade" id="detailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تفاصيل التغيير</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <h6 class="text-danger fw-bold mb-2">القيمة القديمة</h6>
                        <pre id="oldValues" class="bg-light p-3 rounded" style="font-size:0.72rem;direction:ltr;max-height:300px;overflow:auto"></pre>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-success fw-bold mb-2">القيمة الجديدة</h6>
                        <pre id="newValues" class="bg-light p-3 rounded" style="font-size:0.72rem;direction:ltr;max-height:300px;overflow:auto"></pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showDetails(btn) {
    try {
        const oldVal = JSON.parse(btn.dataset.old || '{}');
        const newVal = JSON.parse(btn.dataset.new || '{}');
        document.getElementById('oldValues').textContent = JSON.stringify(oldVal, null, 2);
        document.getElementById('newValues').textContent = JSON.stringify(newVal, null, 2);
    } catch(e) {
        document.getElementById('oldValues').textContent = btn.dataset.old;
        document.getElementById('newValues').textContent = btn.dataset.new;
    }
    new bootstrap.Modal(document.getElementById('detailsModal')).show();
}
</script>
