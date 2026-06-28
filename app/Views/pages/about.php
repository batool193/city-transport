<?php $pageTitle = 'عن المشروع'; ?>

<div class="container py-5">
    <!-- Hero -->
    <div class="row align-items-center mb-5">
        <div class="col-md-7">
            <h1 class="fw-black mb-3">
                <i class="fas fa-bus-alt text-primary me-2"></i>
                خطوط وسائل النقل في المدينة
            </h1>
            <p class="lead text-muted">
                نظام تتبع فوري لخطوط النقل العام في مدينة حمص، يتيح للمواطنين معرفة مواعيد الباصات
                لحظياً من خلال مسح رمز QR في محطة الانتظار.
            </p>
            <div class="d-flex flex-wrap gap-3 mt-4">
                <a href="<?= BASE_URL ?>/stations" class="btn btn-primary">
                    <i class="fas fa-qrcode me-2"></i>ابدأ الاستخدام
                </a>
                <a href="<?= BASE_URL ?>/map" class="btn btn-outline-primary">
                    <i class="fas fa-map me-2"></i>الخريطة
                </a>
            </div>
        </div>
        <div class="col-md-5 text-center">
            <div class="about-icon-wrap">
                <i class="fas fa-bus-alt fa-7x text-primary opacity-10"></i>
            </div>
        </div>
    </div>

    <!-- Features -->
    <div class="row g-4 mb-5">
        <div class="col-12">
            <h3 class="fw-black mb-4 text-center">مزايا النظام</h3>
        </div>
        <?php
        $features = [
            ['fas fa-qrcode',         'primary',  'نظام QR للمحطات',     'امسح الرمز في أي محطة لمعرفة الباصات القادمة فوراً'],
            ['fas fa-clock',          'success',  'تحديث تلقائي',        'الأوقات تتحدث كل 30 ثانية دون الحاجة لإعادة تحميل الصفحة'],
            ['fas fa-map-marked-alt', 'warning',  'خريطة تفاعلية',       'عرض الخطوط والمحطات والمركبات على خريطة تفاعلية'],
            ['fas fa-star',           'info',     'نظام التقييم',         'قيّم الخدمة وساعدنا في تحسينها لجميع المواطنين'],
            ['fas fa-flag',           'danger',   'الإبلاغ عن مشاكل',    'أبلغ عن تأخير أو حادث أو أي مشكلة في الخدمة'],
            ['fas fa-shield-alt',     'secondary','آمن ومحمي',            'أمان كامل للبيانات والحسابات مع تشفير bcrypt'],
        ];
        foreach ($features as [$icon, $color, $title, $desc]):
        ?>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 p-3">
                <div class="d-flex gap-3">
                    <div style="width:50px;height:50px;border-radius:12px;background:var(--bs-<?= $color ?>-bg-subtle,#f8f9fa);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="<?= $icon ?> text-<?= $color ?> fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1"><?= $title ?></h6>
                        <p class="text-muted small mb-0"><?= $desc ?></p>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Stats -->
    <div class="card border-0 shadow-sm mb-5" style="background:linear-gradient(135deg,#1565C0,#0D47A1);color:#fff">
        <div class="card-body py-4">
            <div class="row g-4 text-center">
                <div class="col-6 col-md-3">
                    <div style="font-size:2.5rem;font-weight:900"><?= $stats['routes'] ?? '10' ?>+</div>
                    <div class="opacity-75">خط نشط</div>
                </div>
                <div class="col-6 col-md-3">
                    <div style="font-size:2.5rem;font-weight:900"><?= $stats['stations'] ?? '15' ?>+</div>
                    <div class="opacity-75">محطة</div>
                </div>
                <div class="col-6 col-md-3">
                    <div style="font-size:2.5rem;font-weight:900"><?= $stats['vehicles'] ?? '12' ?>+</div>
                    <div class="opacity-75">مركبة</div>
                </div>
                <div class="col-6 col-md-3">
                    <div style="font-size:2.5rem;font-weight:900">24/7</div>
                    <div class="opacity-75">خدمة مستمرة</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Team -->
    <div class="mb-5">
        <h3 class="fw-black mb-4 text-center">فريق العمل</h3>
        <div class="row g-3 justify-content-center">
            <?php
            $team = [
                ['أماني الزيدي',  'fas fa-laptop-code', 'مطورة واجهة أمامية'],
                ['محمد الكبير',   'fas fa-server',      'مطور باك إند'],
                ['ربى بركات',     'fas fa-database',    'مديرة قواعد البيانات'],
                ['ناديا الباشا',  'fas fa-tasks',       'اختبار وتوثيق'],
            ];
            foreach ($team as [$name, $icon, $role]):
            ?>
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm text-center p-3">
                    <div class="team-avatar mx-auto mb-3">
                        <i class="<?= $icon ?> fa-lg text-primary"></i>
                    </div>
                    <h6 class="fw-bold mb-1"><?= $name ?></h6>
                    <p class="text-muted small mb-0"><?= $role ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <p class="text-center text-muted mt-3">
            <strong>إشراف:</strong> المهندسة ملك شما
            <span class="mx-2">|</span>
            <strong>جامعة حمص</strong> — المعهد التقاني للحاسوب، قسم البرمجيات
        </p>
    </div>

    <!-- Tech Stack -->
    <div class="card border-0 bg-light">
        <div class="card-body text-center py-4">
            <h5 class="fw-bold mb-3">التقنيات المستخدمة</h5>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <?php
                $techs = ['PHP 8', 'MySQL', 'Bootstrap 5', 'Leaflet.js', 'Chart.js', 'JavaScript ES6+', 'HTML5', 'CSS3'];
                foreach ($techs as $tech):
                ?>
                <span class="badge bg-white text-dark border px-3 py-2"><?= $tech ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<style>
.team-avatar {
    width: 60px; height: 60px; border-radius: 50%;
    background: #eff6ff; display: flex; align-items: center; justify-content: center;
}
</style>
