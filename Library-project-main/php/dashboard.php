<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../html/index.html");
    exit();
}

require 'db.php';

// أكتر 4 كتب طلباً (شراء + استعارة)
$topSql = "SELECT b.id, b.title, b.image, b.cover_style, COUNT(p.id) AS total
           FROM books b
           LEFT JOIN purchases p ON p.book_id = b.id
           GROUP BY b.id, b.title, b.image, b.cover_style
           ORDER BY total DESC, b.id ASC
           LIMIT 4";
$topResult = $conn->query($topSql);
$topBooks = [];
if ($topResult) {
    while ($row = $topResult->fetch_assoc()) {
        $topBooks[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>المكتبة | الصفحة الرئيسية</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>

  <!-- الهيدر -->
  <header class="header">
    <nav class="navbar">
      <div class="logo"><i class="fa-solid fa-book"></i> المكتبة</div>
      <ul class="nav-links">
        <li><a href="dashboard.php">الرئيسية</a></li>
        <li><a href="books.php">تصنيفات الكتب</a></li>
        <li><a href="about.php">من نحن</a></li>
        <li><a href="contact.php">تواصل معنا</a></li>
        <li><a href="logout.php" style="color: #d94141;">تسجيل خروج</a></li>
      </ul>
      <button class="menu-toggle" id="menuToggle">☰</button>
    </nav>
  </header>

  <!-- قسم البانر الرئيسي -->
  <section class="hero">
    <div class="hero-content">
      <h1>مرحبًا بك في عالم القراءة</h1>
      <p>اكتشفي آلاف الكتب في مختلف المجالات، واستعيري وابحثي بسهولة من أي مكان</p>
      <form class="search-box" method="GET" action="search.php">
        <input type="text" name="q" placeholder="ابحث عن كتاب، كاتب، أو تصنيف..." required>
        <button type="submit">بحث</button>
      </form>
      <div class="hero-buttons">
        <a href="books.php" class="btn btn-primary">تصفح الكتب</a>
        <a href="membership.php" class="btn btn-secondary">انضم الآن</a>
      </div>
    </div>
  </section>

  <!-- قسم ليه تختارنا -->
  <section class="features" id="about">
    <h2 class="section-title">ليه تختار مكتبتنا؟</h2>
    <div class="features-grid">
      <div class="feature-card">
        <div class="feature-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
        <h3>بحث سهل وسريع</h3>
        <p>وصلي لأي كتاب في ثواني من خلال محرك البحث الذكي</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon"><i class="fa-solid fa-book-open"></i></div>
        <h3>مكتبة ضخمة</h3>
        <p>آلاف العناوين في مختلف المجالات والتخصصات</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon"><i class="fa-solid fa-clock"></i></div>
        <h3>متاحة 24 ساعة</h3>
        <p>استعيري واقرئي في أي وقت ومن أي مكان تحبيه</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon"><i class="fa-solid fa-gift"></i></div>
        <h3>عضوية مجانية</h3>
        <p>سجلي حسابك مجانًا واستمتعي بكل المميزات</p>
      </div>
    </div>
  </section>

  <!-- قسم التصنيفات -->
  <section class="categories" id="categories">
    <h2 class="section-title">تصفح حسب التصنيف</h2>
    <div class="categories-grid">
      <div class="category-card">
        <div class="category-icon"><i class="fa-solid fa-feather-pointed"></i></div>
        <h3>روايات وأدب</h3>
      </div>
      <div class="category-card">
        <div class="category-icon"><i class="fa-solid fa-flask"></i></div>
        <h3>علوم وتكنولوجيا</h3>
      </div>
      <div class="category-card">
        <div class="category-icon"><i class="fa-solid fa-landmark"></i></div>
        <h3>تاريخ وحضارات</h3>
      </div>
      <div class="category-card">
        <div class="category-icon"><i class="fa-solid fa-lightbulb"></i></div>
        <h3>تنمية بشرية</h3>
      </div>
      <div class="category-card">
        <div class="category-icon"><i class="fa-solid fa-palette"></i></div>
        <h3>فنون وثقافة</h3>
      </div>
      <div class="category-card">
        <div class="category-icon"><i class="fa-solid fa-child"></i></div>
        <h3>كتب أطفال</h3>
      </div>
    </div>
  </section>

  <!-- قسم الأكثر قراءة -->
  <section class="books" id="books">
    <h2 class="section-title">الأكثر قراءة</h2>
    <div class="books-grid">
      <?php if (empty($topBooks)): ?>
        <p style="text-align:center; grid-column: 1 / -1;">لا توجد طلبات بعد.</p>
      <?php endif; ?>

      <?php foreach ($topBooks as $book): ?>
        <div class="book-card">
          <?php if (!empty($book['image'])): ?>
            <img src="../images/<?php echo htmlspecialchars($book['image']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>" style="width:100%; border-radius:8px;">
          <?php else:
              [$bg, $icon] = array_pad(explode('|', $book['cover_style'] ?? ''), 2, 'fa-book');
          ?>
            <div class="book-cover" style="background: <?php echo htmlspecialchars($bg); ?>;">
              <i class="fa-solid <?php echo htmlspecialchars($icon); ?>"></i>
            </div>
          <?php endif; ?>
          <h4><?php echo htmlspecialchars($book['title']); ?></h4>
          <p class="book-author">طلبات: <?php echo (int)$book['total']; ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- قسم الدعوة للانضمام -->
  <section class="join-cta">
    <h2>انضمي لأكتر من 25,000 قارئ</h2>
    <p>ابدئي رحلتك مع القراءة اليوم، وسجلي عضويتك المجانية</p>
    <a href="membership.php" class="btn btn-primary">سجل الآن مجانًا</a>
  </section>

  <!-- الفوتر -->
  <footer class="footer" id="contact">
    <div class="footer-content">
      <div class="footer-about">
        <h3><i class="fa-solid fa-book"></i> المكتبة</h3>
        <p>وجهتك الأولى لعالم القراءة والمعرفة</p>
      </div>
      <div class="footer-links">
        <h4>روابط سريعة</h4>
        <ul>
          <li><a href="#">الرئيسية</a></li>
          <li><a href="#books">الكتب</a></li>
          <li><a href="#categories">التصنيفات</a></li>
          <li><a href="#about">من نحن</a></li>
        </ul>
      </div>
      <div class="footer-contact">
        <h4>تواصل معنا</h4>
        <p>info@ourlibrary.com</p>
        <p>01000000000</p>
      </div>
    </div>
    <div class="footer-bottom">
      <p>© 2026 المكتبة. جميع الحقوق محفوظة.</p>
    </div>
  </footer>

  <script>
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.querySelector('.nav-links');
    menuToggle.addEventListener('click', () => {
      navLinks.classList.toggle('show');
    });
  </script>

  <script src="../js/navbar.js"></script>
  <script>
  const menuToggle = document.getElementById('menuToggle');
  const navLinks = document.querySelector('.nav-links');
  menuToggle.addEventListener('click', (e) => {
    e.stopPropagation();
    navLinks.classList.toggle('show');
  });
  document.addEventListener('click', (e) => {
    if (!navLinks.contains(e.target) && e.target !== menuToggle) {
      navLinks.classList.remove('show');
    }
  });
</script>
</body>
</html>
