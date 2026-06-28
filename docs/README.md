# خطوط وسائل النقل في المدينة — City Transport Routes

**نظام تتبع خطوط النقل العام لمدينة حمص باستخدام تقنية QR**

---

## متطلبات النظام

- **PHP** 8.1 أو أحدث
- **MySQL** 5.7 أو أحدث (أو MariaDB 10.4+)
- **Apache** 2.4+ مع `mod_rewrite` مفعّل
- **XAMPP** (موصى به للتطوير المحلي)

---

## تثبيت المشروع (XAMPP)

### 1. نسخ الملفات

```
xcopy "city-transport" "C:\xampp\htdocs\city-transport" /E /I
```

### 2. تهيئة قاعدة البيانات

1. افتح phpMyAdmin: `http://localhost/phpmyadmin`
2. أنشئ قاعدة بيانات جديدة: `city_transport`
3. استورد الملفات بالترتيب:
   ```
   database/schema.sql   → تنفيذ أولاً
   database/seed.sql     → تنفيذ ثانياً
   ```

### 3. تعديل الإعدادات

افتح `config/config.php` وعدّل:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'city_transport');
define('DB_USER', 'root');
define('DB_PASS', '');              // كلمة مرور MySQL
define('BASE_URL', 'http://localhost/city-transport/public');
```

### 4. تفعيل mod_rewrite

تأكد أن `mod_rewrite` مفعّل في `httpd.conf`:
```
LoadModule rewrite_module modules/mod_rewrite.so
```

وتأكد أن `AllowOverride All` مضبوط للمجلد.

### 5. الوصول للموقع

- **الموقع العام:** `http://localhost/city-transport/public/`
- **لوحة التحكم:** `http://localhost/city-transport/public/admin`

### بيانات الدخول الافتراضية

| الدور | البريد | كلمة المرور |
|---|---|---|
| Super Admin | admin@transport.sy | Admin@2024 |
| مشغّل | operator@transport.sy | Oper@2024 |
| مدير بيانات | data@transport.sy | Data@2024 |
| مشرف محتوى | mod@transport.sy | Mod@2024 |

---

## هيكل المشروع

```
city-transport/
├── app/
│   ├── Controllers/          # المتحكمات (MVC)
│   │   ├── Admin/           # متحكمات لوحة التحكم
│   │   ├── AuthController.php
│   │   ├── HomeController.php
│   │   ├── StationController.php
│   │   ├── RouteController.php
│   │   ├── MapController.php
│   │   ├── ApiController.php
│   │   └── ...
│   ├── Core/                # قلب النظام
│   │   ├── Auth.php         # المصادقة و RBAC
│   │   ├── Controller.php   # متحكم أساسي
│   │   ├── Database.php     # PDO Singleton
│   │   ├── Lang.php         # i18n
│   │   ├── Middleware.php   # طبقات الحماية
│   │   ├── Model.php        # نموذج أساسي
│   │   └── Router.php       # توجيه الطلبات
│   ├── Helpers/
│   │   └── helpers.php      # دوال مساعدة
│   ├── Models/              # نماذج قاعدة البيانات
│   │   ├── Station.php
│   │   ├── Route.php
│   │   ├── Vehicle.php
│   │   ├── Feedback.php
│   │   ├── IssueReport.php
│   │   ├── ServiceAlert.php
│   │   ├── Setting.php
│   │   └── User.php
│   └── Views/
│       ├── layouts/         # قوالب التصميم
│       │   ├── main.php     # القالب الرئيسي
│       │   ├── admin.php    # قالب الإدارة
│       │   └── qr.php       # قالب صفحة QR
│       ├── pages/           # صفحات المستخدم
│       └── admin/           # صفحات الإدارة
│
├── config/
│   └── config.php           # إعدادات النظام
│
├── database/
│   ├── schema.sql           # هيكل قاعدة البيانات
│   └── seed.sql             # بيانات تجريبية لحمص
│
├── lang/
│   ├── ar.php               # ترجمة عربية
│   └── en.php               # ترجمة إنجليزية
│
├── public/
│   ├── index.php            # نقطة الدخول الوحيدة
│   ├── .htaccess            # إعادة توجيه Apache
│   └── assets/
│       ├── css/
│       │   ├── style.css    # الأنماط الرئيسية
│       │   ├── qr.css       # أنماط صفحة QR
│       │   ├── admin.css    # أنماط الإدارة
│       │   ├── rtl.css      # دعم RTL
│       │   └── ltr.css      # دعم LTR
│       ├── js/
│       │   ├── main.js           # JavaScript الرئيسي
│       │   ├── map.js            # وظائف الخريطة
│       │   ├── city-map-layer.js # طبقة الخريطة التخطيطية (offline)
│       │   └── qr-station.js     # وظائف صفحة QR
│       └── vendor/
│           └── leaflet/          # Leaflet 1.9.4 محلي (لا إنترنت)
│
└── docs/
    ├── README.md            # هذا الملف
    ├── user-guide.md        # دليل المستخدم
    └── developer-guide.md   # دليل المطور
```

---

## الميزات الرئيسية

### ✅ نظام QR للمحطات
- كل محطة لها رمز QR فريد
- مسح الرمز يفتح صفحة تُظهر الباصات القادمة بالوقت الفعلي
- تحديث تلقائي كل 30 ثانية
- واجهة مثل تطبيقات النقل التركية

### ✅ الخريطة التفاعلية (بدون إنترنت)
- Leaflet.js محلي (لا يحتاج CDN أو إنترنت)
- خلفية تخطيطية مرسومة برمجياً لأحياء مدينة حمص
- عرض مسارات الخطوط بألوان مختلفة
- عرض موقع المركبات بالوقت الفعلي (محاكاة)
- خريطة حرارية للازدحام

### ✅ لوحة التحكم
- إدارة كاملة لجميع الكيانات (CRUD)
- لوحة إحصاءات مع رسوم Chart.js
- سجل تدقيق لجميع الأحداث
- استيراد بيانات CSV/JSON/GTFS

### ✅ الأمان
- CSRF Token على جميع النماذج
- XSS Protection (htmlspecialchars)
- SQL Injection Prevention (PDO Prepared Statements)
- bcrypt لكلمات المرور (cost=12)
- RBAC مع 5 أدوار
- Rate Limiting للـ API

---

## الـ API

### GET /api/stations/{id}/arrivals
أوقات وصول الباصات لمحطة معينة
```json
{
  "success": true,
  "station": { "id": 1, "name_ar": "ساحة الساعة", ... },
  "arrivals": [
    {
      "route_code": "H01",
      "route_name_ar": "خط الجامعة",
      "eta_minutes": 5,
      "eta_label": "بعد 5 دقيقة",
      "color_hex": "#1565C0",
      "congestion_level": "normal"
    }
  ],
  "current_time": "14:30",
  "next_update": 30
}
```

### GET /api/stations/{id}/qr
الحصول على بيانات المحطة من خلال رمز QR

### GET /api/routes
قائمة جميع الخطوط

### GET /api/vehicles
قائمة المركبات مع مواقعها

### GET /api/heatmap
بيانات الازدحام للخريطة الحرارية

### POST /api/reports
إرسال بلاغ عن مشكلة

### POST /api/feedback
إضافة تقييم

---

## قاعدة البيانات

| الجدول | الوصف |
|---|---|
| `stations` | المحطات مع إحداثيات GPS |
| `routes` | خطوط النقل |
| `route_stations` | محطات كل خط بترتيب + أوقات انتقال |
| `vehicles` | المركبات + بيانات GPS |
| `schedules` | جداول رحلات يومية |
| `service_alerts` | تنبيهات الخدمة |
| `feedback` | تقييمات المستخدمين |
| `issue_reports` | بلاغات المشاكل |
| `qr_codes` | رموز QR للمحطات |
| `audit_logs` | سجل جميع أحداث الإدارة |
| `settings` | إعدادات النظام |

---

## مصفوفة التتبع (Traceability Matrix)

| المتطلب | الملفات |
|---|---|
| نظام QR | `StationController::qrPage()`, `Views/pages/qr_station.php`, `Views/layouts/qr.php`, `qr.css`, `qr-station.js` |
| الخريطة التفاعلية | `MapController.php`, `Views/pages/map.php`, `map.js`, `city-map-layer.js`, `vendor/leaflet/` |
| حساب وقت الوصول | `Station::getArrivals()`, `database/schema.sql` (route_stations.avg_travel_time_from_prev) |
| CSRF | `Core/Controller::generateCsrf()`, `Core/Middleware::CsrfMiddleware` |
| RBAC | `Core/Auth.php`, `Core/Middleware.php` |
| استيراد البيانات | `Admin/DataController.php`, `Views/admin/data/index.php` |
| تقييمات المستخدمين | `FeedbackController.php`, `Models/Feedback.php` |
| تنبيهات الخدمة | `Models/ServiceAlert.php`, `Admin/AlertController.php` |
| سجل التدقيق | `Core/Auth::logAction()`, `Views/admin/audit_logs.php` |
| البحث المتقدم | `SearchController.php`, `ApiController::search()` |

---

## المساهمون

- **أماني الزيدي** — تطوير الواجهة الأمامية وتصميم UX
- **محمد الكبير** — تطوير الباك إند والـ API
- **ربى بركات** — قاعدة البيانات وإدارة البيانات
- **ناديا الباشا** — الاختبار والتوثيق

**المشرفة:** المهندسة ملك شما

**المؤسسة:** جامعة حمص — المعهد التقاني للحاسوب، قسم البرمجيات
