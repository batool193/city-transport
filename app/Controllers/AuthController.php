<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function loginForm(array $params = []): void
    {
        if (Auth::check()) {
            $this->redirect(Auth::isAdmin() ? 'admin/dashboard' : '');
        }
        $this->view('pages.login', ['title' => $this->t('auth.login'), 'csrfToken' => $this->generateCsrf()]);
    }

    public function login(array $params = []): void
    {
        if (!$this->verifyCsrf()) {
            $this->flash('error', 'خطأ في الحماية، حاول مجدداً');
            $this->redirect('auth/login');
            return;
        }

        $email    = $this->sanitize($this->input('email', ''));
        $password = $this->input('password', '');
        $remember = $this->input('remember', false);

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user || !Auth::verifyPassword($password, $user['password_hash'])) {
            $this->flash('error', 'البريد الإلكتروني أو كلمة المرور غير صحيحة');
            $this->redirect('auth/login');
            return;
        }

        if (!$user['is_active']) {
            $this->flash('error', 'حسابك موقوف. تواصل مع الإدارة.');
            $this->redirect('auth/login');
            return;
        }

        Auth::login($user);

        if ($remember) {
            $token = bin2hex(random_bytes(32));
            $userModel->update($user['id'], ['remember_token' => $token]);
            setcookie('remember_token', $token, time() + 3600 * 24 * 30, '/', '', false, true);
        }

        $this->flash('success', 'أهلاً بك ' . $user['full_name']);
        $this->redirect(Auth::isAdmin() ? 'admin/dashboard' : '');
    }

    public function registerForm(array $params = []): void
    {
        if (Auth::check()) $this->redirect('');
        $this->view('pages.register', ['title' => $this->t('auth.register'), 'csrfToken' => $this->generateCsrf()]);
    }

    public function register(array $params = []): void
    {
        if (!$this->verifyCsrf()) {
            $this->flash('error', 'خطأ في الحماية');
            $this->redirect('auth/register');
            return;
        }

        $name     = $this->sanitize($this->input('full_name', ''));
        $email    = filter_var($this->input('email', ''), FILTER_VALIDATE_EMAIL);
        $password = $this->input('password', '');
        $confirm  = $this->input('password_confirm', '');
        $lang     = $this->input('lang', 'ar');

        $errors = [];
        if (empty($name))          $errors[] = 'الاسم مطلوب';
        if (!$email)               $errors[] = 'البريد الإلكتروني غير صالح';
        if (strlen($password) < 8) $errors[] = 'كلمة المرور يجب أن تكون 8 أحرف أو أكثر';
        if ($password !== $confirm) $errors[] = 'كلمتا المرور غير متطابقتين';

        $userModel = new User();
        if ($email && $userModel->findByEmail($email)) {
            $errors[] = 'هذا البريد الإلكتروني مسجل مسبقاً';
        }

        if ($errors) {
            foreach ($errors as $err) {
                $this->flash('error', $err);
            }
            $this->redirect('auth/register');
            return;
        }

        $id = $userModel->register([
            'full_name' => $name,
            'email'     => $email,
            'password'  => $password,
            'lang'      => $lang,
        ]);

        $user = $userModel->find($id);
        Auth::login($user);

        $this->flash('success', 'تم إنشاء حسابك بنجاح. مرحباً ' . $name);
        $this->redirect('');
    }

    public function logout(array $params = []): void
    {
        Auth::logout();
        $this->redirect('auth/login');
    }

    public function forgotForm(array $params = []): void
    {
        $this->view('pages.forgot_password', ['title' => 'استرجاع كلمة المرور', 'csrfToken' => $this->generateCsrf()]);
    }

    public function forgot(array $params = []): void
    {
        $email = filter_var($this->input('email', ''), FILTER_VALIDATE_EMAIL);

        if (!$email) {
            $this->flash('error', 'البريد الإلكتروني غير صالح');
            $this->redirect('auth/forgot');
            return;
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if ($user) {
            $token = $userModel->createResetToken($email);
            // في بيئة الإنتاج: إرسال بريد برابط الإعادة
            // mail($email, 'إعادة ضبط كلمة المرور', BASE_URL . '/auth/reset/' . $token);
        }

        // نُظهر نفس الرسالة سواء وجد الحساب أم لا (أمان)
        $this->flash('success', 'إذا كان البريد مسجلاً، ستصلك رسالة باستعادة كلمة المرور.');
        $this->redirect('auth/forgot');
    }

    public function resetForm(array $params = []): void
    {
        $token = $params['token'] ?? '';
        $userModel = new User();
        $reset = $userModel->findByResetToken($token);

        if (!$reset) {
            $this->flash('error', 'رمز الاسترجاع غير صالح أو منتهي الصلاحية');
            $this->redirect('auth/forgot');
            return;
        }

        $this->view('pages.reset_password', ['title' => 'ضبط كلمة مرور جديدة', 'token' => $token, 'csrfToken' => $this->generateCsrf()]);
    }

    public function reset(array $params = []): void
    {
        $token    = $params['token'] ?? '';
        $password = $this->input('password', '');
        $confirm  = $this->input('password_confirm', '');

        if (strlen($password) < 8 || $password !== $confirm) {
            $this->flash('error', 'كلمة المرور غير صالحة أو غير متطابقة');
            $this->redirect("auth/reset/{$token}");
            return;
        }

        $userModel = new User();
        $reset = $userModel->findByResetToken($token);

        if (!$reset) {
            $this->flash('error', 'رمز غير صالح');
            $this->redirect('auth/forgot');
            return;
        }

        $user = $userModel->findByEmail($reset['email']);
        if ($user) {
            $userModel->update($user['id'], ['password_hash' => Auth::hashPassword($password)]);
            $this->db->update('password_resets', ['used' => 1], 'token = :t', ['t' => $token]);
        }

        $this->flash('success', 'تم تغيير كلمة المرور. يمكنك تسجيل الدخول الآن.');
        $this->redirect('auth/login');
    }

    public function profile(array $params = []): void
    {
        $user = Auth::user();
        $this->view('pages.profile', ['title' => 'ملفي الشخصي', 'user' => $user, 'csrfToken' => $this->generateCsrf()]);
    }

    public function updateProfile(array $params = []): void
    {
        if (!$this->verifyCsrf()) {
            $this->flash('error', 'خطأ في الحماية');
            $this->redirect('profile');
            return;
        }

        $name  = $this->sanitize($this->input('full_name', ''));
        $phone = $this->sanitize($this->input('phone', ''));
        $lang  = $this->input('preferred_lang', 'ar');

        $data = ['full_name' => $name, 'phone' => $phone, 'preferred_lang' => $lang];

        $password = $this->input('password', '');
        if ($password) {
            if (strlen($password) < 8) {
                $this->flash('error', 'كلمة المرور يجب أن تكون 8 أحرف أو أكثر');
                $this->redirect('profile');
                return;
            }
            $data['password_hash'] = Auth::hashPassword($password);
        }

        $userModel = new User();
        $userModel->update(Auth::id(), $data);
        $_SESSION['user_name'] = $name;
        $_SESSION['user_lang'] = $lang;

        $this->flash('success', 'تم تحديث الملف الشخصي');
        $this->redirect('profile');
    }
}
