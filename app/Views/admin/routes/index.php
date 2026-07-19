<?php
$pageTitle  = 'إدارة الخطوط';
$activeMenu = 'routes';
$breadcrumbs = [['label' => 'الخطوط']];
?>

<div class="page-header">
    <div>
        <h2><i class="fas fa-route me-2 text-primary"></i>الخطوط</h2>
        <div class="page-subtitle"><?= $pagination['total'] ?? count($routes) ?> خط مسجل</div>
    </div>
    <a href="<?= BASE_URL ?>/admin/routes/create" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>إضافة خط
    </a>
</div>

<div class="admin-table-wrap">
    <div class="admin-table-header">
        <div class="admin-table-title">قائمة الخطوط</div>
        <div class="admin-table-toolbar">
            <input type="text" id="tableSearch" class="admin-search-input"
                   placeholder="بحث سريع..." oninput="filterTable('tableSearch','routesTable')">
            <a href="<?= BASE_URL ?>/admin/routes?export=csv" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-download me-1"></i>CSV
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table" id="routesTable">
            <thead>
                <tr>
                    <th>الخط</th>
                    <th>الاسم</th>
                    <th>النوع</th>
                    <th>الحالة</th>
                    <th>المحطات</th>
                    <th>التكرار</th>
                    <th>التعرفة</th>
                    <th>التقييم</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($routes as $route): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="route-code-badge-sm"
                                  style="background:<?= htmlspecialchars($route['color_hex'] ?? '#1565C0') ?>;color:<?= htmlspecialchars($route['text_color_hex'] ?? '#fff') ?>">
                                <?= htmlspecialchars($route['code']) ?>
                            </span>
                        </div>
                    </td>
                    <td>
                        <div class="fw-bold"><?= htmlspecialchars($route['name_ar']) ?></div>
                        <small class="text-muted"><?= htmlspecialchars($route['name_en'] ?? '') ?></small>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border">
                            <?= ['bus'=>'باص','minibus'=>'سرفيس','metro'=>'مترو','tram'=>'ترامواي','shared_taxi'=>'سيارة أجرة'][$route['type']] ?? $route['type'] ?>
                        </span>
                    </td>
                    <td>
                        <span class="status-pill <?= $route['status'] ?>">
                            <?= ['active'=>'نشط','suspended'=>'معلق','maintenance'=>'صيانة','inactive'=>'متوقف'][$route['status']] ?? $route['status'] ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border"><?= $route['stations_count'] ?? 0 ?></span>
                    </td>
                    <td class="text-muted small">
                        <?= $route['frequency_minutes'] ? $route['frequency_minutes'] . ' دق.' : '—' ?>
                    </td>
                    <td class="text-muted small">
                        <?= ($route['fare'] ?? 0) ? number_format($route['fare']) . ' ل.س' : '—' ?>
                    </td>
                    <td>
                        <?php if ($route['avg_rating']): ?>
                        <span class="text-warning">
                            <i class="fas fa-star"></i>
                            <small><?= number_format($route['avg_rating'], 1) ?></small>
                        </span>
                        <?php else: ?>
                        <span class="text-muted small">—</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="action-btns">
                            <a href="<?= BASE_URL ?>/routes/<?= $route['id'] ?>" target="_blank" class="btn-action view">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="<?= BASE_URL ?>/admin/routes/<?= $route['id'] ?>/edit" class="btn-action edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn-action toggle"
                                    data-confirm="<?= $route['status'] === 'active' ? 'تعليق هذا الخط؟' : 'تفعيل هذا الخط؟' ?>"
                                    onclick="toggleStatus(<?= $route['id'] ?>, '<?= $route['status'] === 'active' ? 'suspended' : 'active' ?>')">
                                <i class="fas fa-<?= $route['status'] === 'active' ? 'pause' : 'play' ?>"></i>
                            </button>
                            <a href="<?= BASE_URL ?>/admin/routes/<?= $route['id'] ?>/delete"
                               class="btn-action delete"
                               data-confirm="حذف الخط <?= htmlspecialchars($route['code']) ?> نهائياً؟">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if (isset($pagination) && $pagination['total_pages'] > 1): ?>
    <div class="admin-pagination">
        <span>عرض <?= count($routes) ?> من <?= $pagination['total'] ?></span>
        <ul class="pagination pagination-sm ms-auto mb-0">
            <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
            <li class="page-item <?= $i === ($pagination['current_page'] ?? 1) ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
            </li>
            <?php endfor; ?>
        </ul>
    </div>
    <?php endif; ?>
</div>

<script>
function toggleStatus(id, status) {
    if (!confirm(status === 'suspended' ? 'تعليق هذا الخط؟' : 'تفعيل هذا الخط؟')) return;
    fetch(`${BASE_URL}/api/admin/routes/${id}/status`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('[name="csrf-token"]')?.content || '' },
        body: JSON.stringify({ status })
    })
    .then(r => r.json())
    .then(d => { if (d.success) location.reload(); });
}
</script>
