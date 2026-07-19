# دليل المطور — City Transport Routes

## المعمارية العامة

يعتمد المشروع على نمط MVC مخصص بدون framework:

```
HTTP Request
     │
     ▼
public/index.php  ──► Router (regex matching)
     │
     ▼
Middleware Stack (Auth, Admin, CSRF, RateLimit)
     │
     ▼
Controller (extends Core\Controller)
     │        │
     │        ▼
     │     Model (extends Core\Model)
     │        │
     │        ▼
     │     Database (PDO Singleton)
     │
     ▼
View (output buffer + layout injection)
```

---

## قراءة الكود

### Router

```php
// public/index.php
$router->get('/station/qr/{token}', 'StationController@qrPage');
$router->get('/api/stations/{id}/arrivals', 'ApiController@arrivals');
$router->post('/admin/routes/{id}/update', 'Admin\RouteController@update', [AdminMiddleware::class]);
```

- `{token}` يتحول إلى regex `([^/]+)` وتُمرَّر إلى الـ action كـ argument
- المسارات الإدارية تُضاف `[AdminMiddleware::class]` كمعامل ثالث

### Database

```php
$db = Database::getInstance();

// Query مع parameters
$rows = $db->fetchAll("SELECT * FROM routes WHERE status = ?", ['active']);
$row  = $db->fetchOne("SELECT * FROM stations WHERE qr_token = ?", [$token]);

// Insert (يرجع lastInsertId)
$id = $db->insert('routes', ['code' => 'H01', 'name_ar' => 'خط الجامعة']);

// Update
$db->update('routes', ['status' => 'suspended'], 'id = ?', [$id]);

// Paginate
$result = $db->paginate('SELECT * FROM stations WHERE 1', [], $page, $perPage);
// يرجع: ['data' => [], 'total' => N, 'total_pages' => N, 'current_page' => N]
```

### Controller Views

```php
class HomeController extends Controller {
    public function index(): void {
        $data = ['routes' => Route::getAll(), 'stats' => $this->getStats()];
        $this->view('pages/home', $data, 'main');  // view, data, layout
    }

    public function apiAction(): void {
        $this->json(['success' => true, 'data' => [...]]);
    }
}
```

### CSRF Protection

```php
// في النموذج (PHP View):
<input type="hidden" name="ct_csrf_token" value="<?= $this->generateCsrf() ?>">

// في الـ Controller:
if (!$this->verifyCsrf()) {
    $this->flash('error', 'رمز الأمان غير صالح');
    $this->redirect('/back');
}
```

---

## حساب وقت الوصول (ETA)

**الفكرة:** لا يوجد GPS حقيقي، لذا نحسب الوقت من:

```
ETA = departure_time + SUM(avg_travel_time_from_prev) لكل محطة حتى محطتنا
```

**في جدول `route_stations`:**
```sql
stop_order              INT    -- ترتيب المحطة في الخط (1, 2, 3...)
avg_travel_time_from_prev INT  -- متوسط وقت الانتقال من المحطة السابقة (دقيقة)
```

**الاستعلام الرئيسي في `Station::getArrivals()`:**
```sql
SELECT
    r.code AS route_code,
    SEC_TO_TIME(
        TIME_TO_SEC(s.departure_time) +
        (SELECT SUM(rs2.avg_travel_time_from_prev) * 60
         FROM route_stations rs2
         WHERE rs2.route_id = r.id
           AND rs2.stop_order <= rs.stop_order)
    ) AS estimated_arrival,
    TIMESTAMPDIFF(MINUTE, NOW(),
        DATE_ADD(CURDATE(), INTERVAL (
            TIME_TO_SEC(s.departure_time) +
            (SELECT IFNULL(SUM(rs3.avg_travel_time_from_prev),0) * 60
             FROM route_stations rs3
             WHERE rs3.route_id = r.id AND rs3.stop_order <= rs.stop_order)
        ) SECOND)
    ) AS eta_minutes
FROM schedules s
JOIN routes r ON r.id = s.route_id
JOIN route_stations rs ON rs.route_id = r.id AND rs.station_id = :station_id
WHERE FIND_IN_SET(:day, s.days_of_week)
  AND s.is_active = 1
  AND r.status = 'active'
ORDER BY eta_minutes
LIMIT :limit
```

---

## الخريطة التفاعلية (بدون إنترنت)

### المعمارية

```
الخريطة السابقة:          الخريطة الحالية:
OpenStreetMap tiles  →    city-map-layer.js
(تحتاج إنترنت)            (محلية بالكامل)
```

**Leaflet.js** محفوظ محلياً في `public/assets/vendor/leaflet/` ويُحمَّل من هناك دون الحاجة لأي CDN.

### `city-map-layer.js` — كيف يعمل

الملف ينشئ خلفية تخطيطية لحمص داخل Leaflet بثلاث طبقات مخصصة (Custom Panes):

| Pane | z-index | المحتوى |
|------|---------|---------|
| `cityBg` | 150 | مضلعات الأحياء + ساحات التقاطع |
| `cityRoads` | 155 | خطوط الشوارع الرئيسية والثانوية |
| `cityLabels` | 160 | تسميات الأحياء |

طبقات المحطات والخطوط والمركبات (z-index 400+) تبقى فوق هذه الطبقات تلقائياً.

### استدعاء الطبقة

```javascript
// في map.js — بدلاً من L.tileLayer(...)
initCityBackground(map);
```

الدالة `initCityBackground(map)` تُعرَّف في `city-map-layer.js` وتُحمَّل قبل `map.js` في layout.

### تعديل حدود الأحياء

إذا أردت تعديل حدود أو ألوان حي، افتح `city-map-layer.js` وعدّل مصفوفة `districts`:

```javascript
const districts = [
    {
        name: 'وسط المدينة',
        bounds: [[34.720, 36.715], [34.742, 36.736]],  // [SW, NE]
        color: '#D6E8F5',
        border: '#B8D0E8'
    },
    // ...
];
```

الإحداثيات مستخرجة من بيانات المحطات الحقيقية في `database/seed.sql`.

---

## نظام QR

**التدفق الكامل:**

```
[المحطة] → لوحة QR
    ↓
[مستخدم] → يمسح QR
    ↓
[رابط] → /station/qr/{token}
    ↓
[StationController::qrPage()]
    → Station::findByQrToken($token)
    → Station::getArrivals($id)
    → قاعدة البيانات: UPDATE qr_codes SET scan_count++
    ↓
[View] → qr_station.php + layout qr.php
    ↓
[JavaScript] → qr-station.js يُحدَّث كل 30 ثانية
    ↓
[API] → GET /api/stations/{id}/arrivals → JSON
    ↓
[View] → renderArrivals() تُعيد رسم القائمة
```

**توليد Token:**
```php
// في Station::generateQrToken()
do {
    $token = 'qr_' . strtolower($stationCode) . '_' . bin2hex(random_bytes(8));
} while (Database::getInstance()->count('qr_codes', "token = '$token'") > 0);
```

---

## API Endpoints

### Public APIs

| Method | URL | الوصف |
|--------|-----|-------|
| GET | `/api/routes` | قائمة الخطوط النشطة |
| GET | `/api/stations` | قائمة المحطات |
| GET | `/api/stations/{id}/arrivals` | وصول الباصات لمحطة |
| GET | `/api/station/qr/{token}` | بيانات محطة من QR token |
| GET | `/api/vehicles` | مواقع المركبات |
| GET | `/api/search?q=...&type=all` | بحث موحد |
| GET | `/api/heatmap` | بيانات الخريطة الحرارية |
| POST | `/api/reports` | إرسال بلاغ |
| POST | `/api/feedback` | إرسال تقييم |
| GET | `/api/map-data` | بيانات الخريطة الكاملة |

### Admin APIs (تتطلب Admin Session)

| Method | URL | الوصف |
|--------|-----|-------|
| POST | `/api/admin/routes/{id}/status` | تغيير حالة خط |
| GET | `/api/admin/stats?period=week` | إحصاءات لوحة التحكم |

---

## إضافة خط جديد

1. **أضف الخط** من لوحة التحكم أو SQL:
```sql
INSERT INTO routes (code, name_ar, name_en, type, color_hex, frequency_minutes, status)
VALUES ('H09', 'خط الصالحية', 'Salihiyya Route', 'bus', '#880E4F', 20, 'active');
```

2. **أضف محطاته** بالترتيب:
```sql
INSERT INTO route_stations (route_id, station_id, stop_order, avg_travel_time_from_prev, is_major_stop)
VALUES (11, 1, 1, 0, 1),   -- المحطة الأولى
       (11, 5, 2, 4, 0),   -- بعد 4 دقائق
       (11, 9, 3, 6, 1);   -- بعد 6 دقائق إضافية
```

3. **أضف جدول الرحلات:**
```sql
INSERT INTO schedules (route_id, departure_time, days_of_week, is_active)
VALUES (11, '07:00:00', 'sat,sun,mon,tue,wed,thu,fri', 1),
       (11, '07:20:00', 'sat,sun,mon,tue,wed,thu,fri', 1);
```

---

## الأمان

### CSRF
- كل POST يحتوي `ct_csrf_token` مخزن في session
- يُتحقق منه في `CsrfMiddleware::handle()` و `Controller::verifyCsrf()`

### XSS
- كل output يمر عبر `htmlspecialchars()` أو `escHtml()` في JavaScript
- لا يوجد output مباشر بدون تنظيف

### SQL Injection
- جميع queries تستخدم PDO Prepared Statements
- لا يوجد string concatenation في SQL

### Rate Limiting
- `RateLimitMiddleware` يحد طلبات الـ API بـ 60/دقيقة لكل IP

### bcrypt
- كلمات المرور مُشفَّرة بـ `password_hash($pass, PASSWORD_BCRYPT, ['cost' => 12])`

---

## اختبار API

```bash
# أوقات وصول المحطة 1
curl http://localhost/city-transport/public/api/stations/1/arrivals

# بحث عن "ساحة"
curl "http://localhost/city-transport/public/api/search?q=%D8%B3%D8%A7%D8%AD%D8%A9&type=all"

# إرسال بلاغ
curl -X POST http://localhost/city-transport/public/api/reports \
  -H "Content-Type: application/json" \
  -d '{"type":"delay","route_id":1,"description":"تأخير 20 دقيقة"}'
```

---

## التطوير المستقبلي

1. **Android/iOS App** — استخدام نفس الـ API مع Flutter أو React Native
2. **GPS حقيقي** — ربط أجهزة GPS بالمركبات وتحديث `vehicles.gps_lat/lng` في الوقت الفعلي
3. **WebSockets** — بدلاً من polling كل 30 ثانية لتحديث فوري
4. **تكامل GTFS كامل** — قراءة وكتابة بصيغة GTFS القياسية
5. **إشعارات Push** — للتأخيرات والطوارئ
6. **خوارزمية مسار** — "من أين إلى أين؟" مع التحويلات
7. **نظام بطاقات** — تتبع الرسوم ومبيعات التذاكر
8. **تفعيل كامل بدون إنترنت** — تنزيل Bootstrap وFont Awesome محلياً للعمل الكامل offline
