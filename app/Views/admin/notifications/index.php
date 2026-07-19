<?php
$pageTitle  = 'الإشعارات';
$activeMenu = 'notifications';
$breadcrumbs = [['label' => 'الإشعارات']];
?>

<div class="page-header">
    <div>
        <h2><i class="fas fa-bell me-2 text-primary"></i>الإشعارات</h2>
        <div class="page-subtitle"><?= count($notifications) ?> إشعار</div>
    </div>
    <a href="<?= BASE_URL ?>/admin/notifications/create" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>إشعار جديد
    </a>
</div>

<div class="admin-table-wrap">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>العنوان</th>
                    <th>النوع</th>
                    <th>الرسالة</th>
                    <th>الحالة</th>
                    <th>التاريخ</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($notifications as $notif): ?>
                <tr>
                    <td class="fw-bold"><?= htmlspecialchars($notif['title_ar']) ?></td>
                    <td>
                        <span class="badge bg-<?= ['alert'=>'warning text-dark','info'=>'info text-dark','success'=>'success','warning'=>'warning text-dark'][$notif['type']] ?? 'secondary' ?>">
                            <?= htmlspecialchars($notif['type']) ?>
                        </span>
                    </td>
                    <td>
                        <small class="text-muted"><?= htmlspecialchars(mb_substr($notif['message_ar'] ?? '', 0, 80)) ?></small>
                    </td>
                    <td>
                        <span class="status-pill <?= ($notif['is_published'] ?? 0) ? 'active' : 'inactive' ?>">
                            <?= ($notif['is_published'] ?? 0) ? 'منشور' : 'غير منشور' ?>
                        </span>
                    </td>
                    <td class="text-muted small"><?= date('d/m/Y H:i', strtotime($notif['created_at'])) ?></td>
                    <td>
                        <div class="action-btns">
                            <a href="<?= BASE_URL ?>/admin/notifications/<?= $notif['id'] ?>/edit" class="btn-action edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="<?= BASE_URL ?>/admin/notifications/<?= $notif['id'] ?>/delete"
                                  onsubmit="return confirm('حذف هذا الإشعار؟')" style="display:inline">
                                <input type="hidden" name="ct_csrf_token" value="<?= $csrfToken ?>">
                                <button type="submit" class="btn-action delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
