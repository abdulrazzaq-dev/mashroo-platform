
<?php
require_once 'php/config.php';

?>
<?php
require_once 'nav.php';
?>
    <!-- القسم الرئيسي -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-up">
                    <h1 class="hero-title">ابدأ مشروعك البرمجي معنا</h1>
                    <p class="hero-text">نقدم لك حلول برمجية متكاملة من خلال مشاريع جاهزة أو تطوير مشاريع مخصصة تناسب احتياجاتك</p>
                    <div class="hero-buttons">
                        <a href="projects.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-laptop-code"></i>
                            تصفح المشاريع
                        </a>
                        <a href="custom.php" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-pencil-ruler"></i>
                            طلب مشروع مخصص
                        </a>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <img src="./images/2.png" alt="برمجة المشاريع" class="hero-image img-fluid">
                </div>
            </div>
        </div>
    </section>



    <!-- قسم الخدمات -->
    <section class="services">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up">
                <h2>خدماتنا</h2>
                <p>نقدم مجموعة متنوعة من الخدمات لتلبية احتياجاتك</p>
            </div>
            <div class="row">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-box-open"></i>
                        </div>
                        <h3>مشاريع جاهزة</h3>
                        <p>مجموعة متنوعة من المشاريع الجاهزة عالية الجودة والقابلة للتخصيص</p>
                        <a href="projects.php" class="btn btn-outline-primary">اكتشف المشاريع</a>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-code"></i>
                        </div>
                        <h3>مشاريع مخصصة</h3>
                        <p>نطور مشروعك من الصفر حسب متطلباتك الخاصة مع دعم فني متكامل</p>
                        <a href="custom.php" class="btn btn-outline-primary">طلب مشروع</a>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h3>دعم فني</h3>
                        <p>نقدم دعماً فنياً شاملاً لجميع مشاريعنا مع ضمان الجودة والأداء</p>
                        <a href="contact.php" class="btn btn-outline-primary">تواصل معنا</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

        <!-- قسم المميزات -->
        <section class="features">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up">
                <h2>لماذا تختارنا؟</h2>
                <p>نتميز بمجموعة من المزايا التي تجعلنا خيارك الأول</p>
            </div>
            <div class="row">
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-rocket"></i>
                        </div>
                        <h3>سرعة في التنفيذ</h3>
                        <p>نلتزم بتسليم مشروعك في الوقت المحدد مع الحفاظ على الجودة</p>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3>ضمان الجودة</h3>
                        <p>نقدم ضماناً شاملاً على جميع مشاريعنا مع دعم فني متواصل</p>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                        <h3>أسعار تنافسية</h3>
                        <p>نقدم أسعاراً مناسبة لجميع الميزانيات مع خطط دفع مرنة</p>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3>فريق محترف</h3>
                        <p>يعمل معنا نخبة من المطورين ذوي الخبرة في مختلف التقنيات</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- قسم الاتصال -->
    <section class="cta">
        <div class="container text-center" data-aos="fade-up">
            <h2>هل أنت جاهز لبدء مشروعك؟</h2>
            <p>تواصل معنا الآن واحصل على استشارة مجانية</p>
            <a href="contact.php" class="btn btn-primary btn-lg">
                <i class="fas fa-envelope"></i>
                تواصل معنا
            </a>
        </div>
    </section>
<?php
require_once 'footer.php';
?>

