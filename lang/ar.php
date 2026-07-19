<?php
/**
 * ملف اللغة العربية
 * Arabic Language File
 */
return [
    // عام
    'app.name'          => 'نظام خطوط النقل في المدينة',
    'app.tagline'       => 'تنقّل بذكاء، وصِل بأمان',
    'city.name'         => 'حمص',

    // التنقل
    'nav.home'          => 'الرئيسية',
    'nav.routes'        => 'الخطوط',
    'nav.stations'      => 'المحطات',
    'nav.map'           => 'الخريطة',
    'nav.search'        => 'البحث',
    'nav.about'         => 'عن المشروع',
    'nav.contact'       => 'تواصل معنا',
    'nav.login'         => 'تسجيل الدخول',
    'nav.register'      => 'إنشاء حساب',
    'nav.logout'        => 'تسجيل الخروج',
    'nav.profile'       => 'ملفي الشخصي',
    'nav.admin'         => 'لوحة التحكم',

    // الصفحة الرئيسية
    'home.title'        => 'الرئيسية - نظام النقل',
    'home.hero.title'   => 'خطوط وسائل النقل في المدينة',
    'home.hero.subtitle'=> 'اعرف متى يصل باصك القادم بدقة وفي الوقت المناسب',
    'home.routes.title' => 'الخطوط المتاحة',
    'home.stats.routes' => 'خط نشط',
    'home.stats.stations'=> 'محطة',
    'home.stats.vehicles'=> 'مركبة',
    'home.stats.daily'  => 'رحلة يومية',

    // الخطوط
    'routes.title'      => 'خطوط النقل',
    'routes.code'       => 'الرمز',
    'routes.name'       => 'اسم الخط',
    'routes.status'     => 'الحالة',
    'routes.frequency'  => 'التكرار',
    'routes.duration'   => 'مدة الرحلة',
    'routes.type'       => 'النوع',
    'routes.fare'       => 'السعر',
    'routes.active'     => 'نشط',
    'routes.inactive'   => 'متوقف',
    'routes.suspended'  => 'معلّق',
    'routes.maintenance'=> 'في الصيانة',
    'routes.stations'   => 'محطات الخط',
    'routes.vehicles'   => 'مركبات الخط',
    'routes.schedule'   => 'الجدول الزمني',

    // المحطات
    'stations.title'    => 'المحطات',
    'stations.code'     => 'الكود',
    'stations.name'     => 'اسم المحطة',
    'stations.zone'     => 'المنطقة',
    'stations.routes'   => 'الخطوط',
    'stations.facilities'=> 'المرافق',
    'stations.arrivals' => 'الباصات القادمة',
    'stations.scan_qr'  => 'امسح QR للمحطة',

    // صفحة QR
    'qr.arrivals'       => 'الباصات القادمة',
    'qr.minutes'        => 'دقيقة',
    'qr.arriving_now'   => 'قادم الآن',
    'qr.delayed'        => 'متأخر',
    'qr.cancelled'      => 'ملغى',
    'qr.no_arrivals'    => 'لا توجد رحلات قادمة حالياً',
    'qr.refresh'        => 'يتحدث تلقائياً كل',
    'qr.second'         => 'ثانية',
    'qr.status.normal'  => 'يعمل بشكل طبيعي',
    'qr.status.crowded' => 'مزدحم',
    'qr.status.very_crowded' => 'مزدحم جداً',
    'qr.status.empty'   => 'فارغ',
    'qr.report'         => 'إبلاغ عن مشكلة',
    'qr.feedback'       => 'تقييم الخدمة',

    // الخريطة
    'map.title'         => 'الخريطة التفاعلية',
    'map.filter.all'    => 'الكل',
    'map.filter.routes' => 'الخطوط',
    'map.filter.stations'=> 'المحطات',

    // البحث
    'search.title'      => 'البحث المتقدم',
    'search.placeholder'=> 'ابحث عن خط، محطة، وجهة...',
    'search.results'    => 'نتائج البحث',
    'search.no_results' => 'لم يتم العثور على نتائج',
    'search.by_route'   => 'حسب الخط',
    'search.by_station' => 'حسب المحطة',
    'search.by_time'    => 'حسب الوقت',
    'search.button'     => 'بحث',

    // المصادقة
    'auth.login'        => 'تسجيل الدخول',
    'auth.register'     => 'إنشاء حساب',
    'auth.email'        => 'البريد الإلكتروني',
    'auth.password'     => 'كلمة المرور',
    'auth.remember'     => 'تذكّرني',
    'auth.forgot'       => 'نسيت كلمة المرور؟',
    'auth.full_name'    => 'الاسم الكامل',
    'auth.phone'        => 'رقم الهاتف',
    'auth.confirm_pass' => 'تأكيد كلمة المرور',

    // التقييمات
    'feedback.title'    => 'التقييمات والتعليقات',
    'feedback.add'      => 'أضف تقييمك',
    'feedback.overall'  => 'التقييم العام',
    'feedback.punctuality'=>'الالتزام بالمواعيد',
    'feedback.cleanliness'=>'النظافة',
    'feedback.comfort'  => 'الراحة',
    'feedback.comment'  => 'تعليقك',
    'feedback.submit'   => 'إرسال التقييم',

    // البلاغات
    'report.title'      => 'تقديم بلاغ',
    'report.type'       => 'نوع المشكلة',
    'report.description'=> 'وصف المشكلة',
    'report.location'   => 'الموقع',
    'report.image'      => 'صورة (اختياري)',
    'report.submit'     => 'إرسال البلاغ',
    'report.types.delay'=> 'تأخير',
    'report.types.congestion'=> 'ازدحام',
    'report.types.accident'  => 'حادث',
    'report.types.vehicle_problem'  => 'مشكلة بالمركبة',
    'report.types.station_problem'  => 'مشكلة بالمحطة',
    'report.types.other'=> 'أخرى',

    // الإشعارات
    'notifications.title'=> 'الإشعارات',
    'notifications.unread'=> 'غير مقروءة',
    'notifications.mark_read'=> 'علّم كمقروء',

    // لوحة التحكم
    'admin.dashboard'   => 'لوحة التحكم',
    'admin.routes'      => 'إدارة الخطوط',
    'admin.stations'    => 'إدارة المحطات',
    'admin.vehicles'    => 'إدارة المركبات',
    'admin.schedules'   => 'الجداول الزمنية',
    'admin.users'       => 'المستخدمون',
    'admin.reports'     => 'البلاغات',
    'admin.feedback'    => 'التقييمات',
    'admin.alerts'      => 'التنبيهات',
    'admin.notifications'=> 'الإشعارات',
    'admin.data'        => 'استيراد البيانات',
    'admin.settings'    => 'الإعدادات',
    'admin.analytics'   => 'الإحصائيات',
    'admin.audit_logs'  => 'سجلات التدقيق',

    // أزرار عامة
    'btn.save'          => 'حفظ',
    'btn.cancel'        => 'إلغاء',
    'btn.edit'          => 'تعديل',
    'btn.delete'        => 'حذف',
    'btn.add'           => 'إضافة',
    'btn.view'          => 'عرض',
    'btn.back'          => 'رجوع',
    'btn.search'        => 'بحث',
    'btn.filter'        => 'تصفية',
    'btn.export'        => 'تصدير',
    'btn.import'        => 'استيراد',
    'btn.print'         => 'طباعة',
    'btn.refresh'       => 'تحديث',
    'btn.close'         => 'إغلاق',
    'btn.confirm'       => 'تأكيد',
    'btn.approve'       => 'موافقة',
    'btn.reject'        => 'رفض',

    // رسائل عامة
    'msg.success'       => 'تمت العملية بنجاح',
    'msg.error'         => 'حدث خطأ',
    'msg.confirm_delete'=> 'هل أنت متأكد من الحذف؟',
    'msg.no_data'       => 'لا توجد بيانات',
    'msg.loading'       => 'جاري التحميل...',
    'msg.saved'         => 'تم الحفظ بنجاح',
    'msg.deleted'       => 'تم الحذف',
    'msg.updated'       => 'تم التحديث',
    'msg.not_found'     => 'العنصر غير موجود',

    // مرافق المحطات
    'facility.seats'    => 'مقاعد انتظار',
    'facility.shelter'  => 'مظلة',
    'facility.lighting' => 'إنارة',
    'facility.accessibility'=> 'إمكانية وصول ذوي الاحتياجات',
    'facility.wifi'     => 'Wi-Fi',
    'facility.display'  => 'لوحة عرض رقمية',
    'facility.camera'   => 'كاميرا مراقبة',
    'facility.trash'    => 'صندوق مهملات',

    // التذييل
    'footer.about'      => 'عن المشروع',
    'footer.contact'    => 'تواصل معنا',
    'footer.privacy'    => 'سياسة الخصوصية',
    'footer.rights'     => 'جميع الحقوق محفوظة',
    'footer.university' => 'جامعة حمص - المعهد التقاني للحاسوب',

    // تاريخ ووقت
    'time.minutes_ago'  => 'منذ :n دقيقة',
    'time.hours_ago'    => 'منذ :n ساعة',
    'time.today'        => 'اليوم',
    'time.yesterday'    => 'أمس',
];
