-- ============================================================
-- بيانات تجريبية لمدينة حمص
-- City Transport Routes - Seed Data
-- ============================================================

USE `city_transport`;

-- ============================================================
-- الأدوار
-- ============================================================
INSERT INTO `roles` (`id`, `name`, `name_ar`, `description`) VALUES
(1, 'super_admin', 'مدير النظام', 'صلاحيات كاملة على النظام'),
(2, 'operator', 'مشغّل النظام', 'إدارة الخطوط والمحطات والمركبات'),
(3, 'user', 'مستخدم عادي', 'استعراض وإرسال بلاغات وتقييمات'),
(4, 'moderator', 'مشرف محتوى', 'مراجعة التعليقات والبلاغات'),
(5, 'data_manager', 'مدير البيانات', 'استيراد وتنظيف البيانات');

-- ============================================================
-- الصلاحيات
-- ============================================================
INSERT INTO `permissions` (`name`, `description`, `module`) VALUES
('routes.view','عرض الخطوط','routes'),
('routes.create','إنشاء خط جديد','routes'),
('routes.edit','تعديل خط','routes'),
('routes.delete','حذف خط','routes'),
('stations.view','عرض المحطات','stations'),
('stations.create','إنشاء محطة','stations'),
('stations.edit','تعديل محطة','stations'),
('stations.delete','حذف محطة','stations'),
('vehicles.view','عرض المركبات','vehicles'),
('vehicles.create','إنشاء مركبة','vehicles'),
('vehicles.edit','تعديل مركبة','vehicles'),
('vehicles.delete','حذف مركبة','vehicles'),
('reports.view','عرض البلاغات','reports'),
('reports.manage','إدارة البلاغات','reports'),
('feedback.view','عرض التقييمات','feedback'),
('feedback.manage','إدارة التقييمات','feedback'),
('users.view','عرض المستخدمين','users'),
('users.manage','إدارة المستخدمين','users'),
('alerts.create','إنشاء تنبيهات','alerts'),
('data.import','استيراد البيانات','data'),
('settings.manage','إدارة الإعدادات','settings');

-- ============================================================
-- المستخدمون (كلمة المرور: Admin@2026 مشفرة)
-- ============================================================
INSERT INTO `users` (`id`, `role_id`, `full_name`, `email`, `phone`, `password_hash`, `is_active`, `is_verified`, `preferred_lang`) VALUES
(1, 1, 'مدير النظام', 'admin@citytransport.sy', '0911000001', '$2y$12$gseUVUtcAH7ODRFQgTGP5uEzSgBdMp1gXvuOlAOCNTYAUfPNm7NH.', 1, 1, 'ar'),
(2, 2, 'محمد الخليل', 'operator@citytransport.sy', '0911000002', '$2y$12$gseUVUtcAH7ODRFQgTGP5uEzSgBdMp1gXvuOlAOCNTYAUfPNm7NH.', 1, 1, 'ar'),
(3, 3, 'سارة أحمد', 'sara@example.com', '0911000003', '$2y$12$gseUVUtcAH7ODRFQgTGP5uEzSgBdMp1gXvuOlAOCNTYAUfPNm7NH.', 1, 1, 'ar'),
(4, 4, 'خالد عمر', 'khaled@example.com', '0911000004', '$2y$12$gseUVUtcAH7ODRFQgTGP5uEzSgBdMp1gXvuOlAOCNTYAUfPNm7NH.', 1, 1, 'ar'),
(5, 5, 'نادية مسعود', 'nadia@citytransport.sy', '0911000005', '$2y$12$gseUVUtcAH7ODRFQgTGP5uEzSgBdMp1gXvuOlAOCNTYAUfPNm7NH.', 1, 1, 'ar');

-- ملاحظة: كلمة المرور الافتراضية للجميع = 12345678 (مشفرة bcrypt)

-- ============================================================
-- المحطات (حمص)
-- ============================================================
INSERT INTO `stations` (`id`, `code`, `name_ar`, `name_en`, `latitude`, `longitude`, `address_ar`, `zone`, `district`, `status`, `is_terminal`, `is_transfer_hub`, `qr_token`) VALUES
(1,  'STA001', 'ساحة الساعة المركزية',    'Clock Square Central',        34.7314, 36.7232, 'ساحة الساعة - حمص', 'وسط المدينة', 'المنطقة المركزية', 'active', 1, 1, 'qr_sta001_abc123def456'),
(2,  'STA002', 'حي الوعر',               'Al-Waar District',            34.7180, 36.6950, 'حي الوعر - حمص',   'غرب',        'الوعر',           'active', 0, 0, 'qr_sta002_bcd234efg567'),
(3,  'STA003', 'منطقة الزهراء',          'Al-Zahraa Area',              34.7450, 36.7150, 'الزهراء - حمص',    'شمال',       'الزهراء',         'active', 0, 0, 'qr_sta003_cde345fgh678'),
(4,  'STA004', 'المستشفى الوطني',        'National Hospital',           34.7290, 36.7280, 'المستشفى الوطني',  'وسط',        'المركز',          'active', 0, 0, 'qr_sta004_def456ghi789'),
(5,  'STA005', 'جامعة البعث',            'Al-Baath University',         34.7500, 36.7100, 'جامعة البعث',      'شمال غرب',   'الأكاديميات',     'active', 0, 1, 'qr_sta005_efg567hij890'),
(6,  'STA006', 'حي إنشاءات',            'Inshaaat District',           34.7100, 36.7300, 'حي إنشاءات',       'جنوب',       'إنشاءات',         'active', 0, 0, 'qr_sta006_fgh678ijk901'),
(7,  'STA007', 'حي عكرمة',              'Akrama District',             34.7350, 36.7350, 'حي عكرمة',         'شرق',        'عكرمة',           'active', 0, 0, 'qr_sta007_ghi789jkl012'),
(8,  'STA008', 'الملعب البلدي',          'Municipal Stadium',           34.7250, 36.7200, 'الملعب البلدي',    'وسط',        'المركز',          'active', 0, 0, 'qr_sta008_hij890klm123'),
(9,  'STA009', 'ميدان الحرية',           'Al-Hurriyya Square',         34.7200, 36.7250, 'ميدان الحرية',     'وسط',        'القديمة',         'active', 0, 1, 'qr_sta009_ijk901lmn234'),
(10, 'STA010', 'المطار القديم',          'Old Airport Road',            34.7050, 36.7400, 'طريق المطار القديم','جنوب شرق',  'المطار',          'active', 1, 0, 'qr_sta010_jkl012mno345'),
(11, 'STA011', 'حي الخالدية',           'Khalidiyya District',         34.7380, 36.7280, 'الخالدية - حمص',   'وسط شرق',   'الخالدية',        'active', 0, 0, 'qr_sta011_klm123nop456'),
(12, 'STA012', 'معمل الكونسروة',         'Cannery Factory',             34.7150, 36.7050, 'منطقة الكونسروة',  'جنوب غرب',  'الصناعي',         'active', 0, 0, 'qr_sta012_lmn234opq567'),
(13, 'STA013', 'حديقة الأمير',          'Prince Park',                 34.7420, 36.7320, 'حديقة الأمير',     'شرق',        'القصور',          'active', 0, 0, 'qr_sta013_mno345pqr678'),
(14, 'STA014', 'باب السباع',            'Bab Al-Sibaa',                34.7320, 36.7260, 'باب السباع - المدينة القديمة','وسط','القديمة', 'active', 0, 0, 'qr_sta014_nop456qrs789'),
(15, 'STA015', 'حي الميدان',            'Al-Midan District',           34.7260, 36.7350, 'حي الميدان',       'جنوب شرق',  'الميدان',         'active', 1, 0, 'qr_sta015_opq567rst890');

-- ============================================================
-- مرافق المحطات
-- ============================================================
INSERT INTO `station_facilities` (`station_id`, `has_seats`, `seats_count`, `has_shelter`, `has_lighting`, `has_accessibility`, `has_display_board`, `has_camera`) VALUES
(1,  1, 12, 1, 1, 1, 1, 1),
(2,  1, 6,  1, 1, 0, 0, 0),
(3,  1, 8,  1, 1, 0, 1, 0),
(4,  1, 10, 1, 1, 1, 0, 1),
(5,  1, 8,  1, 1, 1, 1, 1),
(6,  0, 0,  0, 1, 0, 0, 0),
(7,  1, 4,  1, 1, 0, 0, 0),
(8,  1, 6,  1, 1, 0, 0, 0),
(9,  1, 10, 1, 1, 1, 1, 1),
(10, 1, 8,  1, 1, 0, 0, 0),
(11, 1, 6,  1, 1, 0, 0, 0),
(12, 0, 0,  0, 0, 0, 0, 0),
(13, 1, 4,  1, 1, 0, 0, 0),
(14, 1, 6,  1, 1, 0, 0, 0),
(15, 1, 8,  1, 1, 1, 0, 0);

-- ============================================================
-- خطوط النقل
-- ============================================================
INSERT INTO `routes` (`id`, `code`, `name_ar`, `name_en`, `type`, `color_hex`, `text_color_hex`, `origin_station_id`, `destination_station_id`, `avg_duration_minutes`, `frequency_minutes`, `status`, `fare`) VALUES
(1,  'H01', 'ساحة الساعة - جامعة البعث',           'Clock Sq - Al-Baath Univ',    'bus',      '#1565C0', '#FFFFFF', 1,  5,  35, 15, 'active', 100),
(2,  'H02', 'الوعر - ميدان الحرية',                'Al-Waar - Hurriyya Sq',       'bus',      '#2E7D32', '#FFFFFF', 2,  9,  40, 20, 'active', 100),
(3,  'H03', 'المطار القديم - الزهراء',             'Old Airport - Zahraa',        'bus',      '#E65100', '#FFFFFF', 10, 3,  45, 20, 'active', 100),
(4,  'H04', 'دائرية المدينة الكبرى',              'City Circle Line',             'bus',      '#6A1B9A', '#FFFFFF', 1,  1,  60, 25, 'active', 150),
(5,  'M01', 'خط سريع: المركز - الجامعة',          'Express: Center - Univ',       'minibus',  '#C62828', '#FFFFFF', 1,  5,  25, 10, 'active', 75),
(6,  'H05', 'حي إنشاءات - ساحة الساعة',           'Inshaaat - Clock Sq',          'bus',      '#00838F', '#FFFFFF', 6,  1,  30, 15, 'active', 100),
(7,  'H06', 'عكرمة - الميدان',                    'Akrama - Midan',               'bus',      '#F57F17', '#FFFFFF', 7,  15, 30, 20, 'active', 100),
(8,  'H07', 'الخالدية - المطار القديم',            'Khalidiyya - Old Airport',     'bus',      '#37474F', '#FFFFFF', 11, 10, 40, 25, 'active', 100),
(9,  'N01', 'خط ليلي: المركز - الوعر',            'Night: Center - Waar',         'bus',      '#1A237E', '#FFFFFF', 1,  2,  50, 60, 'active', 125),
(10, 'H08', 'جولة المستشفيات',                    'Hospitals Loop',               'bus',      '#880E4F', '#FFFFFF', 4,  9,  35, 20, 'active', 100);

-- ============================================================
-- محطات الخطوط (ترتيب المحطات)
-- ============================================================
-- خط H01: ساحة الساعة → باب السباع → الملعب → الخالدية → المستشفى → جامعة البعث
INSERT INTO `route_stations` (`route_id`, `station_id`, `stop_order`, `distance_from_start_km`, `avg_travel_time_from_prev`, `is_major_stop`) VALUES
(1, 1,  1, 0.0,  0,  1),
(1, 14, 2, 0.8,  4,  0),
(1, 8,  3, 1.5,  5,  0),
(1, 11, 4, 2.3,  5,  0),
(1, 4,  5, 3.1,  5,  1),
(1, 5,  6, 4.5,  8,  1);

-- خط H02: الوعر → الزهراء → ميدان الحرية
INSERT INTO `route_stations` (`route_id`, `station_id`, `stop_order`, `distance_from_start_km`, `avg_travel_time_from_prev`, `is_major_stop`) VALUES
(2, 2, 1, 0.0, 0,  1),
(2, 3, 2, 2.5, 10, 0),
(2, 9, 3, 5.2, 15, 1);

-- خط H03: المطار القديم → إنشاءات → الميدان → الزهراء
INSERT INTO `route_stations` (`route_id`, `station_id`, `stop_order`, `distance_from_start_km`, `avg_travel_time_from_prev`, `is_major_stop`) VALUES
(3, 10, 1, 0.0, 0,  1),
(3, 6,  2, 2.0, 8,  0),
(3, 15, 3, 3.5, 7,  0),
(3, 3,  4, 5.5, 10, 1);

-- خط H04: دائري عبر جميع المحطات الرئيسية
INSERT INTO `route_stations` (`route_id`, `station_id`, `stop_order`, `distance_from_start_km`, `avg_travel_time_from_prev`, `is_major_stop`) VALUES
(4, 1,  1, 0.0,  0,  1),
(4, 9,  2, 1.5,  6,  0),
(4, 8,  3, 2.2,  4,  0),
(4, 11, 4, 3.0,  5,  0),
(4, 7,  5, 4.0,  5,  0),
(4, 13, 6, 4.8,  5,  0),
(4, 5,  7, 6.0,  7,  1),
(4, 3,  8, 7.5,  8,  0),
(4, 2,  9, 9.0,  8,  0),
(4, 12, 10,10.5, 8,  0),
(4, 6,  11,12.0, 8,  0),
(4, 10, 12,13.5, 8,  1);

-- خط M01: مركز سريع
INSERT INTO `route_stations` (`route_id`, `station_id`, `stop_order`, `distance_from_start_km`, `avg_travel_time_from_prev`, `is_major_stop`) VALUES
(5, 1, 1, 0.0, 0,  1),
(5, 4, 2, 3.0, 7,  0),
(5, 5, 3, 4.5, 6,  1);

-- ============================================================
-- المركبات
-- ============================================================
INSERT INTO `vehicles` (`id`, `vehicle_code`, `plate_number`, `internal_name`, `type`, `capacity`, `assigned_route_id`, `driver_name`, `current_status`, `congestion_level`, `gps_lat`, `gps_lng`, `fuel_type`) VALUES
(1,  'BUS-H01-01', '12-ح-1001', 'النسر الأول',    'bus', 45, 1, 'أحمد محمود',   'active', 'normal',      34.7300, 36.7200, 'diesel'),
(2,  'BUS-H01-02', '12-ح-1002', 'النسر الثاني',   'bus', 45, 1, 'خالد سمير',    'active', 'crowded',     34.7350, 36.7150, 'diesel'),
(3,  'BUS-H02-01', '12-ح-2001', 'الفالكون',       'bus', 40, 2, 'عمر حسين',     'active', 'normal',      34.7200, 36.7000, 'diesel'),
(4,  'BUS-H03-01', '12-ح-3001', 'البرق',          'bus', 50, 3, 'محمد علي',     'active', 'very_crowded',34.7100, 36.7200, 'diesel'),
(5,  'MIN-M01-01', '12-م-5001', 'السهم الأحمر',   'minibus', 25, 5, 'رامي خضر', 'active', 'normal',      34.7280, 36.7220, 'gasoline'),
(6,  'MIN-M01-02', '12-م-5002', 'السهم الثاني',   'minibus', 25, 5, 'سامر أيوب', 'active', 'empty',       34.7350, 36.7100, 'gasoline'),
(7,  'BUS-H04-01', '12-ح-4001', 'الدائري الأول',  'bus', 55, 4, 'حسن عبدو',    'active', 'crowded',     34.7230, 36.7280, 'diesel'),
(8,  'BUS-H05-01', '12-ح-6001', 'الجنوبي',        'bus', 45, 6, 'ياسر سلمان',  'active', 'normal',      34.7120, 36.7250, 'diesel'),
(9,  'BUS-H06-01', '12-ح-7001', 'الشرقي',         'bus', 40, 7, 'فراس نصر',    'maintenance', 'empty',   NULL,    NULL,    'diesel'),
(10, 'BUS-H07-01', '12-ح-8001', 'الشمالي',        'bus', 45, 8, 'غسان كيلاني', 'active', 'normal',      34.7360, 36.7300, 'diesel'),
(11, 'BUS-N01-01', '12-ح-9001', 'نجمة الليل',     'bus', 40, 9, 'وليد ضيف',    'inactive','empty',       NULL,    NULL,    'diesel'),
(12, 'BUS-H08-01', '12-ح-0001', 'طبيب الطريق',    'bus', 45, 10,'أيهم بركات',  'active', 'normal',      34.7260, 36.7270, 'diesel');

-- ============================================================
-- الجداول الزمنية - خط H01
-- ============================================================
INSERT INTO `schedules` (`route_id`, `vehicle_id`, `departure_station_id`, `arrival_station_id`, `departure_time`, `arrival_time`, `days_of_week`, `is_active`, `trip_duration_minutes`) VALUES
(1, 1, 1, 5, '06:00:00', '06:35:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 35),
(1, 1, 1, 5, '06:15:00', '06:50:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 35),
(1, 1, 1, 5, '06:30:00', '07:05:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 35),
(1, 2, 1, 5, '07:00:00', '07:35:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 35),
(1, 2, 1, 5, '07:15:00', '07:50:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 35),
(1, 1, 1, 5, '08:00:00', '08:35:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 35),
(1, 2, 1, 5, '09:00:00', '09:35:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 35),
(1, 1, 1, 5, '10:00:00', '10:35:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 35),
(1, 2, 1, 5, '11:00:00', '11:35:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 35),
(1, 1, 1, 5, '12:00:00', '12:35:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 35),
(1, 2, 1, 5, '13:00:00', '13:35:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 35),
(1, 1, 1, 5, '14:00:00', '14:35:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 35),
(1, 2, 1, 5, '15:00:00', '15:35:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 35),
(1, 1, 1, 5, '16:00:00', '16:35:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 35),
(1, 2, 1, 5, '17:00:00', '17:35:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 35),
(1, 1, 1, 5, '18:00:00', '18:35:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 35),
(1, 2, 1, 5, '19:00:00', '19:35:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 35),
(1, 1, 1, 5, '20:00:00', '20:35:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 35),
(1, 2, 1, 5, '21:00:00', '21:35:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 35),
(1, 1, 1, 5, '22:00:00', '22:35:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 35);

-- جداول خط H02
INSERT INTO `schedules` (`route_id`, `vehicle_id`, `departure_station_id`, `arrival_station_id`, `departure_time`, `arrival_time`, `days_of_week`, `is_active`, `trip_duration_minutes`) VALUES
(2, 3, 2, 9, '06:00:00', '06:40:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 40),
(2, 3, 2, 9, '06:20:00', '07:00:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 40),
(2, 3, 2, 9, '07:00:00', '07:40:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 40),
(2, 3, 2, 9, '08:00:00', '08:40:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 40),
(2, 3, 2, 9, '10:00:00', '10:40:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 40),
(2, 3, 2, 9, '12:00:00', '12:40:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 40),
(2, 3, 2, 9, '14:00:00', '14:40:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 40),
(2, 3, 2, 9, '16:00:00', '16:40:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 40),
(2, 3, 2, 9, '18:00:00', '18:40:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 40),
(2, 3, 2, 9, '20:00:00', '20:40:00', 'mon,tue,wed,thu,fri,sat,sun', 1, 40);

-- ============================================================
-- تنبيهات الخدمة
-- ============================================================
INSERT INTO `service_alerts` (`route_id`, `station_id`, `type`, `severity`, `title_ar`, `title_en`, `description_ar`, `description_en`, `is_active`, `created_by`) VALUES
(1,  NULL, 'delay',        'medium', 'تأخير على خط H01',           'Delay on H01',           'يشهد الخط تأخيراً بسبب الازدحام المروري في منطقة الملعب', 'H01 experiencing delays due to congestion near the stadium', 1, 1),
(NULL, 4,  'maintenance',  'low',    'صيانة محطة المستشفى',         'Hospital Station Maintenance', 'تجري أعمال صيانة على مظلة انتظار محطة المستشفى الوطني', 'Maintenance work on shelter at National Hospital stop', 1, 1),
(4,  NULL, 'congestion',   'high',   'ازدحام شديد على الخط الدائري','Heavy Congestion on Circle Line','الخط الدائري يشهد ازدحاماً شديداً بسبب فعالية في وسط المدينة','Circle line heavily congested due to city center event', 1, 1),
(NULL,NULL,'info',         'low',    'إضافة رحلات جديدة',           'New Trips Added',         'تم إضافة رحلات مسائية جديدة على جميع الخطوط الرئيسية','New evening trips added to all major routes', 1, 1);

-- ============================================================
-- التقييمات والتعليقات
-- ============================================================
INSERT INTO `feedback` (`user_id`, `route_id`, `station_id`, `rating_overall`, `rating_punctuality`, `rating_cleanliness`, `rating_comfort`, `comment`, `status`) VALUES
(3, 1, NULL, 4, 4, 3, 4, 'الخط منتظم بشكل جيد لكن أحياناً يكون الباص مزدحماً في ساعات الذروة', 'approved'),
(3, 2, NULL, 3, 2, 3, 3, 'التأخير متكرر في فترة الصباح، نأمل بتحسين الجدول الزمني', 'approved'),
(4, NULL, 1, 5, NULL, 5, NULL, 'المحطة المركزية نظيفة ومنظمة جداً وتوفر كل المرافق', 'approved'),
(3, 5, NULL, 5, 5, 4, 4, 'الخط السريع ممتاز ويوفر الوقت كثيراً', 'approved'),
(NULL, 1, NULL, 3, 3, 2, 3, 'يحتاج إلى تنظيف أكثر للمركبات، بالخلاف الخدمة معقولة', 'approved'),
(3, 3, NULL, 4, 4, 4, 3, 'خط جيد لكن تكرار الرحلات قليل في أوقات الظهر', 'pending');

-- ============================================================
-- البلاغات
-- ============================================================
INSERT INTO `issue_reports` (`user_id`, `route_id`, `station_id`, `vehicle_id`, `type`, `description`, `status`, `priority`) VALUES
(3, 1,  NULL, 1, 'congestion',      'الباص مكتظ جداً في الصباح، عدد الركاب يتجاوز الطاقة الاستيعابية', 'under_review', 'high'),
(3, NULL, 6, NULL, 'station_problem','مقاعد الانتظار في محطة إنشاءات مكسورة ولا مظلة للحماية من الشمس', 'new', 'medium'),
(4, 2,  NULL, 3, 'delay',           'الباص تأخر أكثر من 30 دقيقة عن موعده المحدد', 'resolved', 'medium'),
(3, 4,  NULL, 7, 'vehicle_problem', 'الباكج لا يشتغل والروائح داخل الباص غير مقبولة', 'new', 'high'),
(NULL, 3, NULL, 4, 'accident',      'حادث صغير قرب محطة الميدان أدى لتعطل الخط', 'resolved', 'critical');

-- ============================================================
-- الإشعارات
-- ============================================================
INSERT INTO `notifications` (`type`, `title_ar`, `title_en`, `message_ar`, `message_en`, `target`, `route_id`, `is_published`, `created_by`) VALUES
('warning', 'تغيير مؤقت في خط H01', 'Temporary Change on H01', 'بسبب أعمال الطريق، سيسلك خط H01 مساراً بديلاً لمدة 3 أيام', 'Due to road works, H01 will use an alternate route for 3 days', 'all', 1, 1, 1),
('info',    'إضافة خط ليلي جديد',   'New Night Line Added',    'تم إضافة خط ليلي N01 يعمل من الساعة 10م حتى 2ص',             'Night line N01 now operates from 10pm to 2am',            'all', 9, 1, 1),
('alert',   'إلغاء رحلات H06',      'H06 Trips Cancelled',     'تم إلغاء رحلات خط H06 اليوم بسبب صيانة المركبة',             'H06 trips cancelled today due to vehicle maintenance',    'all', 7, 1, 1),
('success', 'انتهاء أعمال الصيانة', 'Maintenance Completed',   'انتهت أعمال صيانة محطة المستشفى وعادت للعمل بشكل كامل',      'Hospital station maintenance completed, fully operational','all', NULL,1, 1);

-- ============================================================
-- مصادر البيانات
-- ============================================================
INSERT INTO `data_sources` (`name`, `type`, `description`, `is_active`) VALUES
('إدخال يدوي - فريق التشغيل', 'manual', 'بيانات مدخلة يدوياً من فريق إدارة الخدمة', 1),
('ملفات GTFS - شركة النقل', 'gtfs', 'ملفات GTFS المستوردة من مزود الخدمة الرئيسي', 1),
('بيانات GPS المركبات', 'api', 'بيانات الموقع المباشر من أجهزة GPS في المركبات', 0),
('تقارير المستخدمين', 'manual', 'بيانات تُستخرج من تقارير ومشاركات المستخدمين', 1);

-- ============================================================
-- رموز QR للمحطات
-- ============================================================
INSERT INTO `qr_codes` (`station_id`, `token`, `url`, `is_active`, `generated_by`) VALUES
(1,  'qr_sta001_abc123def456', 'http://localhost/city-transport/station/qr/qr_sta001_abc123def456', 1, 1),
(2,  'qr_sta002_bcd234efg567', 'http://localhost/city-transport/station/qr/qr_sta002_bcd234efg567', 1, 1),
(3,  'qr_sta003_cde345fgh678', 'http://localhost/city-transport/station/qr/qr_sta003_cde345fgh678', 1, 1),
(4,  'qr_sta004_def456ghi789', 'http://localhost/city-transport/station/qr/qr_sta004_def456ghi789', 1, 1),
(5,  'qr_sta005_efg567hij890', 'http://localhost/city-transport/station/qr/qr_sta005_efg567hij890', 1, 1),
(6,  'qr_sta006_fgh678ijk901', 'http://localhost/city-transport/station/qr/qr_sta006_fgh678ijk901', 1, 1),
(7,  'qr_sta007_ghi789jkl012', 'http://localhost/city-transport/station/qr/qr_sta007_ghi789jkl012', 1, 1),
(8,  'qr_sta008_hij890klm123', 'http://localhost/city-transport/station/qr/qr_sta008_hij890klm123', 1, 1),
(9,  'qr_sta009_ijk901lmn234', 'http://localhost/city-transport/station/qr/qr_sta009_ijk901lmn234', 1, 1),
(10, 'qr_sta010_jkl012mno345', 'http://localhost/city-transport/station/qr/qr_sta010_jkl012mno345', 1, 1),
(11, 'qr_sta011_klm123nop456', 'http://localhost/city-transport/station/qr/qr_sta011_klm123nop456', 1, 1),
(12, 'qr_sta012_lmn234opq567', 'http://localhost/city-transport/station/qr/qr_sta012_lmn234opq567', 1, 1),
(13, 'qr_sta013_mno345pqr678', 'http://localhost/city-transport/station/qr/qr_sta013_mno345pqr678', 1, 1),
(14, 'qr_sta014_nop456qrs789', 'http://localhost/city-transport/station/qr/qr_sta014_nop456qrs789', 1, 1),
(15, 'qr_sta015_opq567rst890', 'http://localhost/city-transport/station/qr/qr_sta015_opq567rst890', 1, 1);

-- ============================================================
-- إعدادات النظام
-- ============================================================
INSERT INTO `settings` (`key`, `value`, `type`, `group`, `label_ar`, `label_en`, `is_public`) VALUES
('site_name_ar',       'نظام خطوط النقل - حمص',        'text',    'general', 'اسم الموقع بالعربية',     'Site Name Arabic',     1),
('site_name_en',       'City Transport Routes - Homs',   'text',    'general', 'اسم الموقع بالإنجليزية',  'Site Name English',    1),
('default_lang',       'ar',                             'text',    'general', 'اللغة الافتراضية',        'Default Language',     1),
('map_center_lat',     '34.7314',                        'number',  'map',     'مركز الخريطة - خط العرض', 'Map Center Latitude',  1),
('map_center_lng',     '36.7232',                        'number',  'map',     'مركز الخريطة - خط الطول', 'Map Center Longitude', 1),
('map_default_zoom',   '13',                             'number',  'map',     'مستوى التكبير الافتراضي', 'Default Zoom Level',   1),
('refresh_interval',   '30',                             'number',  'general', 'فترة التحديث (ثانية)',    'Refresh Interval (s)', 1),
('city_name_ar',       'حمص',                            'text',    'general', 'اسم المدينة بالعربية',    'City Name Arabic',     1),
('city_name_en',       'Homs',                           'text',    'general', 'اسم المدينة بالإنجليزية', 'City Name English',    1),
('contact_email',      'info@citytransport.sy',           'text',    'contact', 'بريد التواصل',            'Contact Email',        1),
('contact_phone',      '+963-31-000000',                  'text',    'contact', 'هاتف التواصل',            'Contact Phone',        1),
('require_approval',   '1',                              'boolean', 'feedback','الموافقة قبل نشر التقييم','Require Approval',     0),
('max_upload_size',    '5',                              'number',  'upload',  'أقصى حجم للرفع (ميجا)',   'Max Upload Size (MB)', 0),
('maintenance_mode',   '0',                              'boolean', 'general', 'وضع الصيانة',             'Maintenance Mode',     0),
('primary_color',      '#1565C0',                        'color',   'design',  'اللون الرئيسي',           'Primary Color',        1),
('google_analytics',   '',                               'text',    'analytics','Google Analytics ID',     'Google Analytics ID',  0);

-- ============================================================
-- مسارات الخطوط الجغرافية (نقاط تقريبية لحمص)
-- ============================================================
INSERT INTO `route_paths` (`route_id`, `path_json`, `direction`) VALUES
(1, '[[34.7314,36.7232],[34.7320,36.7250],[34.7290,36.7280],[34.7300,36.7310],[34.7350,36.7200],[34.7400,36.7150],[34.7450,36.7120],[34.7500,36.7100]]', 'outbound'),
(2, '[[34.7180,36.6950],[34.7200,36.7050],[34.7250,36.7100],[34.7230,36.7200],[34.7210,36.7240],[34.7200,36.7250]]', 'outbound'),
(3, '[[34.7050,36.7400],[34.7080,36.7350],[34.7100,36.7300],[34.7120,36.7250],[34.7150,36.7200],[34.7200,36.7150],[34.7350,36.7150],[34.7450,36.7150]]', 'outbound');

-- ============================================================
-- التحويلات بين المحطات
-- ============================================================
INSERT INTO `transfers` (`from_station_id`, `to_station_id`, `from_route_id`, `to_route_id`, `transfer_type`, `walking_minutes`, `avg_wait_minutes`, `notes_ar`, `notes_en`, `is_active`) VALUES
(1, 1, 1, 2, 'same_station', 0,  5,  'نقل مباشر في ساحة الساعة', 'Direct transfer at Clock Square', 1),
(1, 1, 1, 4, 'same_station', 0,  5,  'نقل مباشر في ساحة الساعة', 'Direct transfer at Clock Square', 1),
(5, 5, 1, 5, 'same_station', 0,  3,  'نقل في محطة الجامعة',      'Transfer at University stop',     1),
(9, 9, 2, 4, 'same_station', 0,  8,  'نقل في ميدان الحرية',      'Transfer at Hurriyya Square',     1),
(9, 1, 2, 1, 'walking',      7,  10, 'مشي 7 دقائق من الميدان للساعة', 'Walk 7 min from Midan to Clock Sq', 1),
(4, 5, 1, 5, 'walking',      3,  5,  'مشي 3 دقائق من المستشفى للجامعة', 'Walk 3 min Hospital to Univ', 1);

-- ============================================================
-- إحصائيات يومية تجريبية
-- ============================================================
INSERT INTO `daily_stats` (`stat_date`, `route_id`, `total_trips`, `completed_trips`, `cancelled_trips`, `delayed_trips`, `avg_delay_minutes`, `total_passengers`, `punctuality_rate`, `avg_congestion`, `reports_count`, `feedback_count`, `avg_rating`) VALUES
(CURDATE() - INTERVAL 6 DAY, 1, 20, 19, 0, 3, 8.5, 760, 85.0, 2.1, 2, 3, 3.8),
(CURDATE() - INTERVAL 6 DAY, 2, 10, 10, 0, 1, 5.0, 300, 90.0, 1.8, 0, 1, 4.0),
(CURDATE() - INTERVAL 5 DAY, 1, 20, 18, 1, 4, 12.0,720, 80.0, 2.5, 3, 2, 3.5),
(CURDATE() - INTERVAL 5 DAY, 2, 10, 9,  0, 2, 7.0, 280, 85.0, 2.0, 1, 0, 3.7),
(CURDATE() - INTERVAL 4 DAY, 1, 20, 20, 0, 1, 3.0, 800, 95.0, 1.5, 0, 4, 4.2),
(CURDATE() - INTERVAL 4 DAY, 2, 10, 10, 0, 0, 0.0, 320, 100.0,1.2, 0, 2, 4.5),
(CURDATE() - INTERVAL 3 DAY, 1, 20, 17, 2, 5, 15.0,640, 75.0, 3.0, 4, 1, 3.2),
(CURDATE() - INTERVAL 2 DAY, 1, 20, 19, 0, 2, 6.0, 780, 88.0, 1.9, 1, 3, 3.9),
(CURDATE() - INTERVAL 1 DAY, 1, 20, 20, 0, 2, 4.0, 820, 90.0, 2.0, 0, 2, 4.1),
(CURDATE(),                  1, 20, 15, 0, 2, 6.0, 600, 88.0, 2.2, 1, 1, 4.0);

-- ============================================================
-- رحلات تجريبية
-- ============================================================
INSERT INTO `trips` (`route_id`, `vehicle_id`, `schedule_id`, `actual_departure`, `actual_arrival`, `planned_departure`, `planned_arrival`, `delay_minutes`, `status`, `passengers_count`, `trip_date`) VALUES
(1, 1, 1, NOW() - INTERVAL 2 HOUR, NOW() - INTERVAL 85 MINUTE, NOW() - INTERVAL 2 HOUR, NOW() - INTERVAL 85 MINUTE, 0, 'completed', 35, CURDATE()),
(1, 2, 4, NOW() - INTERVAL 1 HOUR, NOW() - INTERVAL 25 MINUTE, NOW() - INTERVAL 1 HOUR, NOW() - INTERVAL 25 MINUTE, 0, 'completed', 42, CURDATE()),
(1, 1, 7, NOW() - INTERVAL 30 MINUTE, NULL, NOW() - INTERVAL 30 MINUTE, NOW() + INTERVAL 5 MINUTE, 0, 'in_progress', 28, CURDATE()),
(2, 3, 21, NOW() - INTERVAL 3 HOUR, NOW() - INTERVAL 140 MINUTE, NOW() - INTERVAL 3 HOUR, NOW() - INTERVAL 140 MINUTE, 5, 'completed', 22, CURDATE()),
(5, 5, NULL, NOW() - INTERVAL 20 MINUTE, NULL, NOW() - INTERVAL 20 MINUTE, NOW() + INTERVAL 5 MINUTE, 0, 'in_progress', 18, CURDATE());
