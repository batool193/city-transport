-- ============================================================
-- City Transport Routes - قاعدة بيانات نظام خطوط النقل
-- جامعة حمص - المعهد التقاني للحاسوب - قسم البرمجيات
-- الإصدار: 1.0.0 - 2026
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+03:00";
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

CREATE DATABASE IF NOT EXISTS `city_transport`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `city_transport`;

-- ============================================================
-- جدول الأدوار
-- ============================================================
CREATE TABLE `roles` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(50) NOT NULL COMMENT 'اسم الدور بالإنجليزية',
  `name_ar` VARCHAR(100) NOT NULL COMMENT 'اسم الدور بالعربية',
  `description` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_roles_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='أدوار المستخدمين في النظام';

-- ============================================================
-- جدول الصلاحيات
-- ============================================================
CREATE TABLE `permissions` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `module` VARCHAR(50) NOT NULL COMMENT 'الوحدة: routes, stations, vehicles...',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_permissions_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- جدول صلاحيات الأدوار
-- ============================================================
CREATE TABLE `role_permissions` (
  `role_id` INT UNSIGNED NOT NULL,
  `permission_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`role_id`, `permission_id`),
  FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`permission_id`) REFERENCES `permissions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- جدول المستخدمين
-- ============================================================
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_id` INT UNSIGNED NOT NULL DEFAULT 3 COMMENT '1=superadmin,2=operator,3=user,4=moderator,5=data_manager',
  `full_name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(191) NOT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `avatar` VARCHAR(255) DEFAULT NULL,
  `preferred_lang` CHAR(2) DEFAULT 'ar' COMMENT 'ar أو en',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `is_verified` TINYINT(1) NOT NULL DEFAULT 0,
  `email_notifications` TINYINT(1) DEFAULT 1,
  `push_notifications` TINYINT(1) DEFAULT 1,
  `remember_token` VARCHAR(100) DEFAULT NULL,
  `last_login` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_role` (`role_id`),
  FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='جدول المستخدمين';

-- ============================================================
-- جدول المحطات / المواقف
-- ============================================================
CREATE TABLE `stations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(20) NOT NULL COMMENT 'كود المحطة مثل STA001',
  `name_ar` VARCHAR(150) NOT NULL COMMENT 'اسم المحطة بالعربية',
  `name_en` VARCHAR(150) NOT NULL COMMENT 'اسم المحطة بالإنجليزية',
  `description_ar` TEXT DEFAULT NULL,
  `description_en` TEXT DEFAULT NULL,
  `latitude` DECIMAL(10,8) NOT NULL COMMENT 'خط العرض',
  `longitude` DECIMAL(11,8) NOT NULL COMMENT 'خط الطول',
  `address_ar` VARCHAR(255) DEFAULT NULL,
  `address_en` VARCHAR(255) DEFAULT NULL,
  `zone` VARCHAR(50) DEFAULT NULL COMMENT 'المنطقة',
  `district` VARCHAR(100) DEFAULT NULL COMMENT 'الحي',
  `status` ENUM('active','inactive','maintenance') DEFAULT 'active',
  `is_terminal` TINYINT(1) DEFAULT 0 COMMENT 'هل هي نهاية خط',
  `is_transfer_hub` TINYINT(1) DEFAULT 0 COMMENT 'هل هي محطة تحويل رئيسية',
  `image` VARCHAR(255) DEFAULT NULL,
  `qr_token` VARCHAR(64) UNIQUE DEFAULT NULL COMMENT 'رمز QR الفريد',
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_stations_code` (`code`),
  KEY `idx_stations_status` (`status`),
  KEY `idx_stations_zone` (`zone`),
  KEY `idx_stations_coords` (`latitude`, `longitude`),
  FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='محطات ومواقف النقل العام';

-- ============================================================
-- جدول مرافق المحطات
-- ============================================================
CREATE TABLE `station_facilities` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `station_id` INT UNSIGNED NOT NULL,
  `has_seats` TINYINT(1) DEFAULT 0 COMMENT 'مقاعد للانتظار',
  `seats_count` INT DEFAULT 0,
  `has_shelter` TINYINT(1) DEFAULT 0 COMMENT 'مظلة',
  `has_lighting` TINYINT(1) DEFAULT 0 COMMENT 'إنارة',
  `has_accessibility` TINYINT(1) DEFAULT 0 COMMENT 'إمكانية وصول ذوي الاحتياجات',
  `has_wifi` TINYINT(1) DEFAULT 0,
  `has_display_board` TINYINT(1) DEFAULT 0 COMMENT 'لوحة عرض رقمية',
  `has_camera` TINYINT(1) DEFAULT 0 COMMENT 'كاميرا مراقبة',
  `has_trash_can` TINYINT(1) DEFAULT 0 COMMENT 'صندوق مهملات',
  `notes` TEXT DEFAULT NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_station_facilities` (`station_id`),
  FOREIGN KEY (`station_id`) REFERENCES `stations`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- جدول خطوط النقل
-- ============================================================
CREATE TABLE `routes` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(20) NOT NULL COMMENT 'رمز الخط مثل B57, M19',
  `name_ar` VARCHAR(150) NOT NULL,
  `name_en` VARCHAR(150) NOT NULL,
  `description_ar` TEXT DEFAULT NULL,
  `description_en` TEXT DEFAULT NULL,
  `type` ENUM('bus','minibus','metro','tram','shared_taxi') DEFAULT 'bus',
  `color_hex` VARCHAR(7) DEFAULT '#1565C0' COMMENT 'لون الخط على الخريطة',
  `text_color_hex` VARCHAR(7) DEFAULT '#FFFFFF',
  `origin_station_id` INT UNSIGNED DEFAULT NULL COMMENT 'محطة الانطلاق',
  `destination_station_id` INT UNSIGNED DEFAULT NULL COMMENT 'محطة النهاية',
  `total_distance_km` DECIMAL(8,2) DEFAULT NULL,
  `avg_duration_minutes` INT DEFAULT NULL COMMENT 'متوسط زمن الرحلة الكاملة',
  `frequency_minutes` INT DEFAULT NULL COMMENT 'تكرار مرور الباص بالدقائق',
  `status` ENUM('active','inactive','suspended','maintenance') DEFAULT 'active',
  `is_night_service` TINYINT(1) DEFAULT 0,
  `fare` DECIMAL(8,2) DEFAULT 0.00 COMMENT 'سعر التذكرة',
  `currency` VARCHAR(10) DEFAULT 'SYP',
  `sort_order` INT DEFAULT 0,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_routes_code` (`code`),
  KEY `idx_routes_status` (`status`),
  KEY `idx_routes_type` (`type`),
  FOREIGN KEY (`origin_station_id`) REFERENCES `stations`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`destination_station_id`) REFERENCES `stations`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='خطوط النقل العام';

-- ============================================================
-- جدول محطات الخط (ترتيب المحطات على الخط)
-- ============================================================
CREATE TABLE `route_stations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `route_id` INT UNSIGNED NOT NULL,
  `station_id` INT UNSIGNED NOT NULL,
  `stop_order` INT NOT NULL COMMENT 'ترتيب المحطة على الخط',
  `distance_from_start_km` DECIMAL(8,2) DEFAULT 0,
  `avg_travel_time_from_prev` INT DEFAULT 0 COMMENT 'متوسط الوقت من المحطة السابقة بالدقائق',
  `is_major_stop` TINYINT(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_route_station_order` (`route_id`, `stop_order`),
  KEY `idx_rs_station` (`station_id`),
  FOREIGN KEY (`route_id`) REFERENCES `routes`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`station_id`) REFERENCES `stations`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='ترتيب المحطات على كل خط نقل';

-- ============================================================
-- جدول المركبات
-- ============================================================
CREATE TABLE `vehicles` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `vehicle_code` VARCHAR(30) NOT NULL COMMENT 'كود المركبة الداخلي',
  `plate_number` VARCHAR(30) NOT NULL COMMENT 'رقم اللوحة',
  `internal_name` VARCHAR(100) DEFAULT NULL COMMENT 'الاسم الكودي الداخلي',
  `type` ENUM('bus','minibus','metro','tram','shared_taxi') DEFAULT 'bus',
  `capacity` INT DEFAULT 40 COMMENT 'السعة الاستيعابية',
  `manufacture_year` YEAR DEFAULT NULL,
  `brand` VARCHAR(50) DEFAULT NULL,
  `model` VARCHAR(50) DEFAULT NULL,
  `color` VARCHAR(30) DEFAULT NULL,
  `assigned_route_id` INT UNSIGNED DEFAULT NULL,
  `driver_name` VARCHAR(150) DEFAULT NULL,
  `driver_phone` VARCHAR(20) DEFAULT NULL,
  `current_status` ENUM('active','inactive','maintenance','out_of_service') DEFAULT 'active',
  `congestion_level` ENUM('normal','crowded','very_crowded','empty') DEFAULT 'normal',
  `gps_lat` DECIMAL(10,8) DEFAULT NULL,
  `gps_lng` DECIMAL(11,8) DEFAULT NULL,
  `heading` DECIMAL(5,2) DEFAULT NULL COMMENT 'اتجاه المركبة 0-360',
  `speed_kmh` DECIMAL(5,2) DEFAULT NULL,
  `last_gps_update` TIMESTAMP NULL DEFAULT NULL,
  `fuel_type` ENUM('diesel','gasoline','electric','hybrid') DEFAULT 'diesel',
  `image` VARCHAR(255) DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_vehicles_code` (`vehicle_code`),
  UNIQUE KEY `uq_vehicles_plate` (`plate_number`),
  KEY `idx_vehicles_route` (`assigned_route_id`),
  KEY `idx_vehicles_status` (`current_status`),
  FOREIGN KEY (`assigned_route_id`) REFERENCES `routes`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='مركبات النقل العام';

-- ============================================================
-- جدول تتبع موقع المركبات (سجل الحركة)
-- ============================================================
CREATE TABLE `vehicle_tracking` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `vehicle_id` INT UNSIGNED NOT NULL,
  `route_id` INT UNSIGNED DEFAULT NULL,
  `latitude` DECIMAL(10,8) NOT NULL,
  `longitude` DECIMAL(11,8) NOT NULL,
  `speed_kmh` DECIMAL(5,2) DEFAULT 0,
  `heading` DECIMAL(5,2) DEFAULT NULL,
  `next_station_id` INT UNSIGNED DEFAULT NULL,
  `eta_minutes` INT DEFAULT NULL COMMENT 'وقت الوصول للمحطة القادمة',
  `passengers_count` INT DEFAULT 0,
  `recorded_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_tracking_vehicle` (`vehicle_id`),
  KEY `idx_tracking_route` (`route_id`),
  KEY `idx_tracking_time` (`recorded_at`),
  FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`route_id`) REFERENCES `routes`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`next_station_id`) REFERENCES `stations`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='سجل تتبع المركبات';

-- ============================================================
-- جدول الجداول الزمنية
-- ============================================================
CREATE TABLE `schedules` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `route_id` INT UNSIGNED NOT NULL,
  `vehicle_id` INT UNSIGNED DEFAULT NULL,
  `departure_station_id` INT UNSIGNED NOT NULL,
  `arrival_station_id` INT UNSIGNED NOT NULL,
  `departure_time` TIME NOT NULL COMMENT 'وقت الانطلاق',
  `arrival_time` TIME NOT NULL COMMENT 'وقت الوصول',
  `days_of_week` SET('mon','tue','wed','thu','fri','sat','sun') DEFAULT 'mon,tue,wed,thu,fri,sat,sun',
  `valid_from` DATE DEFAULT NULL,
  `valid_until` DATE DEFAULT NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `trip_duration_minutes` INT DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_schedules_route` (`route_id`),
  KEY `idx_schedules_vehicle` (`vehicle_id`),
  KEY `idx_schedules_departure` (`departure_station_id`),
  KEY `idx_schedules_departure_time` (`departure_time`),
  FOREIGN KEY (`route_id`) REFERENCES `routes`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`departure_station_id`) REFERENCES `stations`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`arrival_station_id`) REFERENCES `stations`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='الجداول الزمنية لرحلات النقل';

-- ============================================================
-- جدول الرحلات الفعلية
-- ============================================================
CREATE TABLE `trips` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `schedule_id` INT UNSIGNED DEFAULT NULL,
  `route_id` INT UNSIGNED NOT NULL,
  `vehicle_id` INT UNSIGNED DEFAULT NULL,
  `actual_departure` DATETIME DEFAULT NULL,
  `actual_arrival` DATETIME DEFAULT NULL,
  `planned_departure` DATETIME DEFAULT NULL,
  `planned_arrival` DATETIME DEFAULT NULL,
  `delay_minutes` INT DEFAULT 0 COMMENT 'التأخير بالدقائق',
  `status` ENUM('scheduled','in_progress','completed','cancelled','delayed') DEFAULT 'scheduled',
  `passengers_count` INT DEFAULT 0,
  `notes` TEXT DEFAULT NULL,
  `trip_date` DATE NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_trips_route` (`route_id`),
  KEY `idx_trips_date` (`trip_date`),
  KEY `idx_trips_status` (`status`),
  KEY `idx_trips_vehicle` (`vehicle_id`),
  FOREIGN KEY (`schedule_id`) REFERENCES `schedules`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`route_id`) REFERENCES `routes`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='الرحلات الفعلية المنجزة أو المجدولة';

-- ============================================================
-- جدول تنبيهات الخدمة
-- ============================================================
CREATE TABLE `service_alerts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `route_id` INT UNSIGNED DEFAULT NULL COMMENT 'NULL = ينطبق على الكل',
  `station_id` INT UNSIGNED DEFAULT NULL,
  `type` ENUM('delay','cancellation','route_change','congestion','accident','maintenance','info') DEFAULT 'info',
  `severity` ENUM('low','medium','high','critical') DEFAULT 'medium',
  `title_ar` VARCHAR(255) NOT NULL,
  `title_en` VARCHAR(255) NOT NULL,
  `description_ar` TEXT DEFAULT NULL,
  `description_en` TEXT DEFAULT NULL,
  `starts_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `ends_at` DATETIME DEFAULT NULL COMMENT 'NULL = مستمر حتى إلغائه',
  `is_active` TINYINT(1) DEFAULT 1,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_alerts_route` (`route_id`),
  KEY `idx_alerts_active` (`is_active`),
  KEY `idx_alerts_type` (`type`),
  FOREIGN KEY (`route_id`) REFERENCES `routes`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`station_id`) REFERENCES `stations`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='تنبيهات وتحذيرات الخدمة';

-- ============================================================
-- جدول التقييمات والتعليقات
-- ============================================================
CREATE TABLE `feedback` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED DEFAULT NULL COMMENT 'NULL = ضيف',
  `route_id` INT UNSIGNED DEFAULT NULL,
  `station_id` INT UNSIGNED DEFAULT NULL,
  `trip_id` BIGINT UNSIGNED DEFAULT NULL,
  `rating_overall` TINYINT UNSIGNED DEFAULT NULL COMMENT '1-5',
  `rating_punctuality` TINYINT UNSIGNED DEFAULT NULL COMMENT '1-5 الالتزام بالمواعيد',
  `rating_cleanliness` TINYINT UNSIGNED DEFAULT NULL COMMENT '1-5 النظافة',
  `rating_comfort` TINYINT UNSIGNED DEFAULT NULL COMMENT '1-5 الراحة',
  `comment` TEXT DEFAULT NULL,
  `status` ENUM('pending','approved','rejected','spam') DEFAULT 'pending',
  `is_anonymous` TINYINT(1) DEFAULT 0,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `approved_by` INT UNSIGNED DEFAULT NULL,
  `approved_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_feedback_route` (`route_id`),
  KEY `idx_feedback_station` (`station_id`),
  KEY `idx_feedback_status` (`status`),
  KEY `idx_feedback_user` (`user_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`route_id`) REFERENCES `routes`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`station_id`) REFERENCES `stations`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`approved_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='تقييمات وتعليقات المستخدمين';

-- ============================================================
-- جدول البلاغات والمشكلات
-- ============================================================
CREATE TABLE `issue_reports` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `route_id` INT UNSIGNED DEFAULT NULL,
  `station_id` INT UNSIGNED DEFAULT NULL,
  `vehicle_id` INT UNSIGNED DEFAULT NULL,
  `type` ENUM('delay','congestion','accident','vehicle_problem','station_problem','security','other') DEFAULT 'other',
  `description` TEXT NOT NULL,
  `location_lat` DECIMAL(10,8) DEFAULT NULL,
  `location_lng` DECIMAL(11,8) DEFAULT NULL,
  `location_description` VARCHAR(255) DEFAULT NULL,
  `image_path` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('new','under_review','resolved','rejected') DEFAULT 'new',
  `priority` ENUM('low','medium','high','critical') DEFAULT 'medium',
  `resolved_by` INT UNSIGNED DEFAULT NULL,
  `resolved_at` TIMESTAMP NULL DEFAULT NULL,
  `resolution_notes` TEXT DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_reports_status` (`status`),
  KEY `idx_reports_type` (`type`),
  KEY `idx_reports_route` (`route_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`route_id`) REFERENCES `routes`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`station_id`) REFERENCES `stations`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`resolved_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='بلاغات ومشكلات المستخدمين';

-- ============================================================
-- جدول الإشعارات
-- ============================================================
CREATE TABLE `notifications` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `type` ENUM('alert','info','warning','success') DEFAULT 'info',
  `title_ar` VARCHAR(255) NOT NULL,
  `title_en` VARCHAR(255) NOT NULL,
  `message_ar` TEXT NOT NULL,
  `message_en` TEXT NOT NULL,
  `target` ENUM('all','registered','specific') DEFAULT 'all',
  `route_id` INT UNSIGNED DEFAULT NULL,
  `station_id` INT UNSIGNED DEFAULT NULL,
  `is_published` TINYINT(1) DEFAULT 1,
  `published_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `expires_at` DATETIME DEFAULT NULL,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_notif_published` (`is_published`),
  KEY `idx_notif_route` (`route_id`),
  FOREIGN KEY (`route_id`) REFERENCES `routes`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- جدول إشعارات المستخدمين (قراءة/لم تُقرأ)
-- ============================================================
CREATE TABLE `user_notifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `notification_id` INT UNSIGNED NOT NULL,
  `is_read` TINYINT(1) DEFAULT 0,
  `read_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_un_user` (`user_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`notification_id`) REFERENCES `notifications`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- جدول مصادر البيانات
-- ============================================================
CREATE TABLE `data_sources` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `type` ENUM('gtfs','csv','json','api','manual') DEFAULT 'manual',
  `url` VARCHAR(500) DEFAULT NULL,
  `description` TEXT DEFAULT NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `last_sync` TIMESTAMP NULL DEFAULT NULL,
  `sync_frequency_hours` INT DEFAULT 24,
  `credentials` TEXT DEFAULT NULL COMMENT 'مشفرة',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- جدول سجل استيراد البيانات
-- ============================================================
CREATE TABLE `import_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `source_id` INT UNSIGNED DEFAULT NULL,
  `file_name` VARCHAR(255) DEFAULT NULL,
  `type` ENUM('routes','stations','vehicles','schedules','gtfs') DEFAULT 'routes',
  `status` ENUM('pending','processing','success','failed','partial') DEFAULT 'pending',
  `total_records` INT DEFAULT 0,
  `imported_records` INT DEFAULT 0,
  `failed_records` INT DEFAULT 0,
  `duplicate_records` INT DEFAULT 0,
  `error_log` TEXT DEFAULT NULL,
  `imported_by` INT UNSIGNED DEFAULT NULL,
  `started_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `completed_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`source_id`) REFERENCES `data_sources`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`imported_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- جدول إحصائيات الازدحام
-- ============================================================
CREATE TABLE `congestion_stats` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `route_id` INT UNSIGNED NOT NULL,
  `station_id` INT UNSIGNED DEFAULT NULL,
  `vehicle_id` INT UNSIGNED DEFAULT NULL,
  `congestion_level` ENUM('normal','crowded','very_crowded','empty') DEFAULT 'normal',
  `passengers_estimated` INT DEFAULT 0,
  `recorded_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `hour_of_day` TINYINT DEFAULT NULL,
  `day_of_week` TINYINT DEFAULT NULL COMMENT '0=Sunday,6=Saturday',
  PRIMARY KEY (`id`),
  KEY `idx_cong_route` (`route_id`),
  KEY `idx_cong_station` (`station_id`),
  KEY `idx_cong_time` (`recorded_at`),
  KEY `idx_cong_hour` (`hour_of_day`, `day_of_week`),
  FOREIGN KEY (`route_id`) REFERENCES `routes`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`station_id`) REFERENCES `stations`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- جدول الإحصائيات اليومية
-- ============================================================
CREATE TABLE `daily_stats` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `stat_date` DATE NOT NULL,
  `route_id` INT UNSIGNED DEFAULT NULL COMMENT 'NULL = إجمالي كل الخطوط',
  `total_trips` INT DEFAULT 0,
  `completed_trips` INT DEFAULT 0,
  `cancelled_trips` INT DEFAULT 0,
  `delayed_trips` INT DEFAULT 0,
  `avg_delay_minutes` DECIMAL(6,2) DEFAULT 0,
  `total_passengers` INT DEFAULT 0,
  `punctuality_rate` DECIMAL(5,2) DEFAULT 0 COMMENT 'نسبة الالتزام بالمواعيد %',
  `avg_congestion` DECIMAL(3,1) DEFAULT 0,
  `reports_count` INT DEFAULT 0,
  `feedback_count` INT DEFAULT 0,
  `avg_rating` DECIMAL(3,2) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_daily_stats` (`stat_date`, `route_id`),
  KEY `idx_ds_date` (`stat_date`),
  FOREIGN KEY (`route_id`) REFERENCES `routes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- جدول محطات التحويل (الانتقال بين وسائل النقل)
-- ============================================================
CREATE TABLE `transfers` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `from_station_id` INT UNSIGNED NOT NULL,
  `to_station_id` INT UNSIGNED NOT NULL,
  `from_route_id` INT UNSIGNED DEFAULT NULL,
  `to_route_id` INT UNSIGNED DEFAULT NULL,
  `transfer_type` ENUM('same_station','walking','connecting') DEFAULT 'same_station',
  `walking_minutes` INT DEFAULT 0 COMMENT 'وقت المشي بين المحطتين',
  `avg_wait_minutes` INT DEFAULT 5 COMMENT 'متوسط وقت الانتظار',
  `notes_ar` TEXT DEFAULT NULL,
  `notes_en` TEXT DEFAULT NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_transfers_from` (`from_station_id`),
  KEY `idx_transfers_to` (`to_station_id`),
  FOREIGN KEY (`from_station_id`) REFERENCES `stations`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`to_station_id`) REFERENCES `stations`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`from_route_id`) REFERENCES `routes`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`to_route_id`) REFERENCES `routes`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- جدول رموز QR
-- ============================================================
CREATE TABLE `qr_codes` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `station_id` INT UNSIGNED NOT NULL,
  `token` VARCHAR(64) NOT NULL COMMENT 'الرمز الفريد المشفر',
  `qr_image_path` VARCHAR(255) DEFAULT NULL COMMENT 'مسار صورة QR المولدة',
  `url` VARCHAR(500) NOT NULL COMMENT 'الرابط الكامل',
  `scan_count` INT DEFAULT 0 COMMENT 'عدد مرات المسح',
  `last_scanned` TIMESTAMP NULL DEFAULT NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `generated_by` INT UNSIGNED DEFAULT NULL,
  `generated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `printed_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_qr_token` (`token`),
  FOREIGN KEY (`station_id`) REFERENCES `stations`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`generated_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- جدول سجلات التدقيق
-- ============================================================
CREATE TABLE `audit_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `action` VARCHAR(100) NOT NULL COMMENT 'CREATE, UPDATE, DELETE, LOGIN...',
  `module` VARCHAR(50) NOT NULL,
  `record_id` INT UNSIGNED DEFAULT NULL,
  `old_values` JSON DEFAULT NULL,
  `new_values` JSON DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` VARCHAR(500) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_audit_user` (`user_id`),
  KEY `idx_audit_action` (`action`),
  KEY `idx_audit_time` (`created_at`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- جدول الإعدادات
-- ============================================================
CREATE TABLE `settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `key` VARCHAR(100) NOT NULL,
  `value` TEXT DEFAULT NULL,
  `type` ENUM('text','number','boolean','json','color') DEFAULT 'text',
  `group` VARCHAR(50) DEFAULT 'general',
  `label_ar` VARCHAR(200) DEFAULT NULL,
  `label_en` VARCHAR(200) DEFAULT NULL,
  `is_public` TINYINT(1) DEFAULT 0 COMMENT 'هل يمكن قراءته من API العامة',
  `updated_by` INT UNSIGNED DEFAULT NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_settings_key` (`key`),
  FOREIGN KEY (`updated_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- جدول الترجمات
-- ============================================================
CREATE TABLE `translations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `lang` CHAR(2) NOT NULL COMMENT 'ar, en',
  `key` VARCHAR(200) NOT NULL,
  `value` TEXT NOT NULL,
  `module` VARCHAR(50) DEFAULT 'general',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_trans_lang_key` (`lang`, `key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- جدول إعدادات خط المسار الجغرافي (GeoJSON Polyline)
-- ============================================================
CREATE TABLE `route_paths` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `route_id` INT UNSIGNED NOT NULL,
  `path_json` LONGTEXT NOT NULL COMMENT 'مصفوفة نقاط [[lat,lng],...]',
  `direction` ENUM('outbound','return') DEFAULT 'outbound',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_route_path_dir` (`route_id`, `direction`),
  FOREIGN KEY (`route_id`) REFERENCES `routes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- جدول password_resets
-- ============================================================
CREATE TABLE `password_resets` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(191) NOT NULL,
  `token` VARCHAR(100) NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `used` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_pr_email` (`email`),
  KEY `idx_pr_token` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
