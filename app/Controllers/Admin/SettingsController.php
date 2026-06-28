<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Setting;

class SettingsController extends Controller
{
    public function index(array $params = []): void
    {
        $settingModel = new Setting();
        $settings     = $settingModel->allGrouped();

        $this->view('admin.settings.index', [
            'title'    => 'إعدادات النظام',
            'settings' => $settings,
        ], 'admin');
    }

    public function update(array $params = []): void
    {
        if (!$this->verifyCsrf()) { $this->flash('error', 'CSRF'); $this->redirect('admin/settings'); return; }

        $settingModel = new Setting();
        $allSettings  = $this->db->fetchAll("SELECT `key`, `type` FROM settings");

        foreach ($allSettings as $s) {
            $value = $this->input($s['key'], '');
            if ($s['type'] === 'boolean') {
                $value = isset($_POST[$s['key']]) ? '1' : '0';
            }
            $settingModel->set($s['key'], $value, Auth::id());
        }

        Auth::logAction('UPDATE', 'settings', Auth::id());
        $this->flash('success', 'تم حفظ الإعدادات');
        $this->redirect('admin/settings');
    }

    public function languages(array $params = []): void
    {
        $translations = $this->db->fetchAll("SELECT * FROM translations ORDER BY lang, module, `key`");

        $this->view('admin.settings.languages', [
            'title'        => 'إدارة الترجمات',
            'translations' => $translations,
        ], 'admin');
    }
}
