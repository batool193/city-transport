<?php
$pageTitle  = 'إدارة المستخدمين';
$activeMenu = 'users';
$breadcrumbs = [['label' => 'المستخدمون']];
?>

<div class="page-header">
    <div>
        <h2><i class="fas fa-users me-2 text-primary"></i>المستخدمون</h2>
        <div class="page-subtitle"><?= $pagination['total'] ?? count($users) ?> مستخدم</div>
    </div>
    <a href="<?= BASE_URL ?>/admin/users/create" class="btn btn-primary">
        <i class="fas fa-user-plus me-1"></i>إضافة مستخدم
    </a>
</div>

<div class="admin-table-wrap">
    <div class="admin-table-header">
        <div class="admin-table-title">قائمة المستخدمين</div>
        <div class="admin-table-toolbar">
            <input type="text" id="tableSearch" class="admin-search-input"
                   placeholder="بحث بالاسم أو البريد..."
                   oninput="filterTable('tableSearch','usersTable')">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table" id="usersTable">
            <thead>
                <tr>
                    <th>المستخدم</th>
                    <th>البريد الإلكتروني</th>
                    <th>الدور</th>
                    <th>الهاتف</th>
                    <th>الحالة</th>
                    <th>تاريخ التسجيل</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:32px;height:32px;border-radius:50%;background:#4f8ef7;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.85rem;flex-shrink:0">
                                <?= mb_strtoupper(mb_substr($user['name'] ?? 'U', 0, 1)) ?>
                            </div>
                            <div>
                                <div class="fw-bold"><?= htmlspecialchars($user['name']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="text-muted small"><?= htmlspecialchars($user['email']) ?></td>
                    <td>
                        <?php
                        $roleBg = ['super_admin'=>'danger','operator'=>'warning','data_manager'=>'info','moderator'=>'secondary','user'=>'light text-dark'];
                        $role = $user['role_name'] ?? 'user';
                        ?>
                        <span class="badge bg-<?= $roleBg[$role] ?? 'secondary' ?>">
                            <?= htmlspecialchars($role) ?>
                        </span>
                    </td>
                    <td class="text-muted small"><?= htmlspecialchars($user['phone'] ?? '—') ?></td>
                    <td>
                        <span class="status-pill <?= $user['is_active'] ? 'active' : 'inactive' ?>">
                            <?= $user['is_active'] ? 'نشط' : 'معطّل' ?>
                        </span>
                    </td>
                    <td class="text-muted small"><?= date('d/m/Y', strtotime($user['created_at'])) ?></td>
                    <td>
                        <div class="action-btns">
                            <a href="<?= BASE_URL ?>/admin/users/<?= $user['id'] ?>/edit" class="btn-action edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <?php if ($user['id'] != \App\Core\Auth::id()): ?>
                            <a href="<?= BASE_URL ?>/admin/users/<?= $user['id'] ?>/delete"
                               class="btn-action delete"
                               data-confirm="حذف المستخدم <?= htmlspecialchars($user['name']) ?>؟">
                                <i class="fas fa-trash"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if (isset($pagination) && $pagination['total_pages'] > 1): ?>
    <div class="admin-pagination">
        <span>عرض <?= count($users) ?> من <?= $pagination['total'] ?></span>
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
