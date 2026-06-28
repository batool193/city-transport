<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\User;

class UserController extends Controller
{
    public function index(array $params = []): void
    {
        $users = (new User())->allWithRole();
        $this->view('admin.users.index', ['title' => 'إدارة المستخدمين', 'users' => $users], 'admin');
    }

    public function edit(array $params = []): void
    {
        $id   = (int) ($params['id'] ?? 0);
        $user = (new User())->find($id);
        if (!$user) { $this->redirect('admin/users'); return; }

        $roles = $this->db->fetchAll("SELECT * FROM roles ORDER BY id");
        $this->view('admin.users.form', ['title' => 'تعديل مستخدم', 'user' => $user, 'roles' => $roles], 'admin');
    }

    public function update(array $params = []): void
    {
        $id   = (int) ($params['id'] ?? 0);
        $data = [
            'full_name' => $this->sanitize($this->input('full_name', '')),
            'phone'     => $this->sanitize($this->input('phone', '')),
            'role_id'   => (int) $this->input('role_id', 3),
            'is_active' => (int) $this->input('is_active', 1),
        ];
        (new User())->update($id, $data);
        Auth::logAction('UPDATE', 'users', Auth::id(), $id);
        $this->flash('success', 'تم التحديث');
        $this->redirect('admin/users');
    }

    public function delete(array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        if ($id === Auth::id()) { $this->json(['success' => false, 'error' => 'لا يمكن حذف حسابك']); return; }
        (new User())->update($id, ['is_active' => 0]);
        $this->json(['success' => true]);
    }

    public function toggle(array $params = []): void
    {
        $id   = (int) ($params['id'] ?? 0);
        $user = (new User())->find($id);
        if ($user) {
            (new User())->update($id, ['is_active' => $user['is_active'] ? 0 : 1]);
        }
        $this->json(['success' => true]);
    }
}
