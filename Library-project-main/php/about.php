<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../html/index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>من نحن | المكتبة</title>

    <!-- Bootstrap RTL CSS (نسخة عربية) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/about.css">
    <link rel="stylesheet" href="../css/dashboard.css">
</head>

<body>
  <!-- الهيدر -->
  <header class="header">
    <nav class="navbar">
      <div class="logo"><i class="fa-solid fa-book"></i> المكتبة</div>
      <ul class="nav-links">
        <li><a href="dashboard.php">الرئيسية</a></li>
        <li><a href="books.php"> تصنيفات الكتب</a></li>
        <li><a href="about.php">من نحن</a></li>
        <li><a href="contact.php">تواصل معنا</a></li>
        <li><a href="logout.php" style="color: #d94141;">تسجيل خروج</a></li>
      </ul>
      <button class="menu-toggle" id="menuToggle">☰</button>
    </nav>
  </header>
    <section class="about-hero py-5">
        <div class="container py-4">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="image-slider">
                        <img src="https://assets.isu.pub/document-structure/221031175648-37c220883485861cbccee862f4c32477/v1/92179fe93a0895c1d087a0239cfdc968.jpeg"
                            class="slide-img" alt="المكتبة 1">
                        <img src="https://www.agati.com/wp-content/uploads/2018/01/FLP-Logan-0002.jpg"
                            class="slide-img active" alt="المكتبة 2">
                        <img src="https://thumbs.dreamstime.com/z/futuristic-modern-white-public-library-modern-bright-library-bookshelves-full-multicolored-books-space-reading-309507495.jpg"
                            class="slide-img" alt="المكتبة 3">
                        <img src="https://images.pexels.com/photos/415071/pexels-photo-415071.jpeg?cs=srgb&dl=pexels-pixabay-415071.jpg&fm=jpg"
                            class="slide-img" alt="المكتبة 4">
                    </div>
                </div>
                <div class="col-lg-6">
                    <span class="badge px-3 py-2 rounded-pill mb-3 custom-badge">عن مكتبتنا</span>
                    <h2 class="fw-bold display-6 mb-4">شغف بالقراءة.. ورحلة لا تنتهي</h2>
                    <p class="about-text mb-3">
                        بدأ مشروعنا كشغف بسيط وشخصي، ونما ليصبح وجهة موثوقة للقراء من جميع الأعمار. نختار كل عنوان على
                        أرففنا بعناية فائقة، لضمان الجودة والتنوع وتلبية تطلعات الجميع.
                    </p>
                    <p class="about-text mb-4">
                        من الكلاسيكيات الخالدة إلى أحدث الإصدارات، جمعنا لك تشكيلة تتحدث إلى شغفك، لأننا نؤمن تماماً بأن
                        العثور على الكتاب المناسب قادر على تغيير وجهتك بالكامل
                    </p>
                    <a href="books.php" class="btn btn-primary-custom btn-lg px-4 rounded-pill shadow-sm">استكشف المجموعة</a>
                </div>
            </div>
        </div>
    </section>
    <!-- Section:2 الإحصائيات -->
    <section class="stats-section py-5 my-3">
        <div class="container">
            <div class="row text-center g-4">

                <div class="col-6 col-md-3">
                    <i class="fa-solid fa-book fs-3 mb-2 stat-icon"></i>
                    <h3 class="display-5 fw-bold counter" data-target="10000">0</h3>
                    <p class="text-muted fw-semibold mb-0">كتاب متوفر</p>
                </div>

                <div class="col-6 col-md-3">
                    <i class="fa-solid fa-users fs-3 mb-2 stat-icon"></i>
                    <h3 class="display-5 fw-bold counter" data-target="5000">0</h3>
                    <p class="text-muted fw-semibold mb-0">قارئ سعيد</p>
                </div>

                <div class="col-6 col-md-3">
                    <i class="fa-solid fa-clock fs-3 mb-2 stat-icon"></i>
                    <h3 class="display-5 fw-bold counter" data-target="15">0</h3>
                    <p class="text-muted fw-semibold mb-0">سنوات من الخبرة</p>
                </div>

                <div class="col-6 col-md-3">
                    <i class="fa-solid fa-calendar-days fs-3 mb-2 stat-icon"></i>
                    <h3 class="display-5 fw-bold counter" data-target="100">0</h3>
                    <p class="text-muted fw-semibold mb-0">فعالية وثقافية</p>
                </div>

            </div>
        </div>
    </section>
    <!-- Section:3 أهدافنا الرئيسية -->
    <section class="objectives-section py-5">
        <div class="container py-4" dir="rtl">
            <div class="text-center mb-5">
                <h2 class="fw-bold display-6 text-dark-custom">أهدافنا الرئيسية</h2>
                <div class="title-line mx-auto mt-2"></div>
            </div>
            <div class="row g-4 text-end">

                <!-- كارت 1 -->
                <div class="col-md-4">
                    <div class="card border-0 p-4 rounded-4 shadow-sm goal-card text-end">
                        <div class="d-flex align-items-center mb-3 justify-content-start gap-3">
                            <div class="icon-box rounded-circle p-3 m-0">
                                <i class="fa-solid fa-book-open-reader fs-4"></i>
                            </div>
                            <h5 class="fw-bold text-dark-custom mb-0">إتاحة المعرفة للجميع</h5>
                        </div>
                        <ul class="list-unstyled p-0 m-0 small text-muted lh-lg text-end">
                            <li class="mb-2 d-flex align-items-start justify-content-start gap-2">
                                <i class="fa-solid fa-circle text-warning fs-6 mt-1"
                                    style="font-size: 8px !important; color: #e6a129 !important;"></i>
                                <span>تسهيل استعارة وقراءة الكتب بأسعار ميسره و بطرق وصول مرنه تناسب الجميع</span>
                            </li>
                            <li class="mb-2 d-flex align-items-start justify-content-start gap-2">
                                <i class="fa-solid fa-circle text-warning fs-6 mt-1"
                                    style="font-size: 8px !important; color: #e6a129 !important;"></i>
                                <span>تنوع كبير في التصنيفات يغطي جميع الأذواق والاهتمامات.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- كارت 2 -->
                <div class="col-md-4">
                    <div class="card border-0 p-4 rounded-4 shadow-sm goal-card text-end">
                        <div class="d-flex align-items-center mb-3 justify-content-start gap-3">
                            <div class="icon-box rounded-circle p-3 m-0">
                                <i class="fa-solid fa-pen-nib fs-4"></i>
                            </div>
                            <h5 class="fw-bold text-dark-custom mb-0">دعم الكُتّاب والمبدعين</h5>
                        </div>
                        <ul class="list-unstyled p-0 m-0 small text-muted lh-lg text-end">
                            <li class="mb-2 d-flex align-items-start justify-content-start gap-2">
                                <i class="fa-solid fa-circle text-warning fs-6 mt-1"
                                    style="font-size: 8px !important; color: #e6a129 !important;"></i>
                                <span>توفير منصة إلكترونية حديثة تساعد المواهب الجديدة على نشر اعمالهم وتوصيلها للقراء.</span>
                            </li>
                            <li class="mb-2 d-flex align-items-start justify-content-start gap-2">
                                <i class="fa-solid fa-circle text-warning fs-6 mt-1"
                                    style="font-size: 8px !important; color: #e6a129 !important;"></i>
                                <span>دعم النشر الذاتي وتسهيل التواصل بين الكاتب وقرائه.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- كارت 3 -->
                <div class="col-md-4">
                    <div class="card border-0 p-4 rounded-4 shadow-sm goal-card text-end">
                        <div class="d-flex align-items-center mb-3 justify-content-start gap-3">
                            <div class="icon-box rounded-circle p-3 m-0">
                                <i class="fa-solid fa-people-group fs-4"></i>
                            </div>
                            <h5 class="fw-bold text-dark-custom mb-0">بناء مجتمع تفاعلي</h5>
                        </div>
                        <ul class="list-unstyled p-0 m-0 small text-muted lh-lg text-end">
                            <li class="mb-2 d-flex align-items-start justify-content-start gap-2">
                                <i class="fa-solid fa-circle text-warning fs-6 mt-1"
                                    style="font-size: 8px !important; color: #e6a129 !important;"></i>
                                <span>مشاركة التقييمات والمراجعات بين القراء.</span>
                            </li>
                            <li class="mb-2 d-flex align-items-start justify-content-start gap-2">
                                <i class="fa-solid fa-circle text-warning fs-6 mt-1"
                                    style="font-size: 8px !important; color: #e6a129 !important;"></i>
                                <span>تنظيم فعاليات ونقاشات دورية بين أعضاء المكتبة.</span>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!--Section:4 فريق العمل -->
    <section class="team-section py-5" style="background-color: #fcfbf9;">
        <div class="container py-4" dir="rtl">

            <div class="text-center mb-5">
                <h2 class="fw-bold display-6 text-dark-custom">فريق العمل</h2>
                <div class="title-line mx-auto mt-2"></div>
            </div>

            <div id="teamCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">

                    <!-- الموظف 1 -->
                    <div class="carousel-item active">
                        <div class="card border-0 p-4 p-md-5 rounded-4 shadow-sm team-card">
                            <div class="row align-items-center g-4">
                                <div class="col-md-4 text-center">
                                    <img src="https://angelgrayphotography.com/wp-content/uploads/2018/04/AGP_0844-copy.jpg"
                                        class="rounded-4 team-img" alt="Sara Ali">
                                </div>
                                <div class="col-md-8 text-end">
                                    <h5 class="fw-bold text-dark-custom mb-1">Sara Ali</h5>
                                    <p class="mb-3" style="color: var(--accent-gold); font-weight: 600;">مديرة المكتبة
                                    </p>
                                    <p class="text-muted lh-lg mb-0">
                                        منذ توليها إدارة المكتبة، حرصت على أن تكون مساحة ترحب بكل قارئ، صغيراً كان أو
                                        كبيراً. تؤمن بأن الكتاب الجيد لا يقل قيمة عن أي كنز، وتعمل باستمرار على تطوير
                                        خدمات المكتبة لتواكب احتياجات الأجيال الجديدة من القراء.
                                    </p>

                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- الموظف 2 -->
                    <div class="carousel-item">
                        <div class="card border-0 p-4 p-md-5 rounded-4 shadow-sm team-card">
                            <div class="row align-items-center g-4">
                                <div class="col-md-4 text-center">
                                    <img src="https://i.pinimg.com/originals/f4/9d/58/f49d58b8c6a678be1e4ff288b98cc75b.jpg"
                                        class="rounded-4 team-img" alt="Ahmed Samy">
                                </div>
                                <div class="col-md-8 text-end">
                                    <h5 class="fw-bold text-dark-custom mb-1">Ahmed Samy</h5>
                                    <p class="mb-3" style="color: var(--accent-gold); font-weight: 600;">أمين المكتبة
                                    </p>
                                    <p class="text-muted lh-lg mb-0">
                                        يحرص على أن يجد كل زائر ضالته بسهولة بين الرفوف، فهو على دراية بكل زاوية من
                                        زوايا المكتبة وكل عنوان يحمل قصة. شغوف بمساعدة القراء الجدد على اكتشاف عوالم لم
                                        يعرفوها من قبل، ويؤمن أن القراءة رحلة تبدأ بخطوة بسيطة.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- الموظف 3 -->
                    <div class="carousel-item">
                        <div class="card border-0 p-4 p-md-5 rounded-4 shadow-sm team-card">
                            <div class="row align-items-center g-4">
                                <div class="col-md-4 text-center">
                                    <img src="https://media.istockphoto.com/id/1317804584/photo/one-businesswoman-studio-portrait-looking-at-the-camera.jpg?s=612x612&w=0&k=20&c=Tx3nGQfxaI781gi97Siw7DIEBbKg1oBxl8n0JEwMQ6s="
                                        class="rounded-4 team-img" alt="Alia Osama">
                                </div>
                                <div class="col-md-8 text-end">
                                    <h5 class="fw-bold text-dark-custom mb-1">Alia Osama</h5>
                                    <p class="mb-3" style="color: var(--accent-gold); font-weight: 600;">منسقة الفعاليات
                                    </p>
                                    <p class="text-muted lh-lg mb-0">
                                        تقف وراء كل ورشة قراءة ونقاش ثقافي تشهده المكتبة، ساعية لتحويلها من مجرد مكان
                                        للاستعارة إلى مساحة حية للحوار وتبادل الأفكار. تؤمن أن المكتبة الحقيقية هي التي
                                        تجمع الناس، لا التي تكتفي بجمع الكتب.
                                    </p>

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#teamCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#teamCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>

                <div class="carousel-indicators position-relative mt-4">
                    <button type="button" data-bs-target="#teamCarousel" data-bs-slide-to="0" class="active"></button>
                    <button type="button" data-bs-target="#teamCarousel" data-bs-slide-to="1"></button>
                    <button type="button" data-bs-target="#teamCarousel" data-bs-slide-to="2"></button>
                </div>
            </div>

        </div>
    </section>

    <!-- Section:5 تطلعتنا للمستقبل -->
    <section class="future-vision-section py-5 text-center" dir="rtl">
        <div class="container py-4">
            <span class="custom-badge px-3 py-1 rounded-pill small mb-3 d-inline-block">خطوتنا القادمة</span>
            <h3 class="fw-bold text-dark-custom mb-3">تطلعاتنا للمستقبل</h3>
            <p class="text-muted lh-lg mb-0 mx-auto" style="max-width: 700px;">
                رحلتنا لسه مستمرة، وطموحنا أكبر من رفوف الكتب. نسعى لتوسيع مكتبتنا الرقمية لتشمل مكتبة صوتية متكاملة،
                وتطبيقات ذكاء اصطناعي تفهم اهتمامات كل قارئ وتقترح عليه ما يناسبه، لنصل بالقراءة إلى كل بيت مهما كانت
                المسافة.
            </p>
        </div>
    </section>

    <script src="../js/bootstrap.bundle.min.js"></script>

    <script src="../js/main.js"></script>
    <script src="../js/navbar.js"></script>
</body>

</html>