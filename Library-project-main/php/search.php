<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../html/index.html");
    exit();
}

require 'db.php';

$q = trim($_GET['q'] ?? '');
$results = [];

if ($q !== '') {
   function normalizeAr($text) {
    $text = str_replace(['أ', 'إ', 'آ', 'ٱ'], 'ا', $text);
    $text = str_replace('ى', 'ي', $text);
    $text = str_replace('ة', 'ه', $text);
    $text = preg_replace('/[\x{064B}-\x{065F}]/u', '', $text); // شيل التشكيل
    return $text;
}

$qNorm = normalizeAr($q);
$like  = '%' . $qNorm . '%';
    $stmt = $conn->prepare("SELECT b.id, b.title, b.image, b.cover_style, c.name AS cat_name
                            FROM books b
                            LEFT JOIN categories c ON c.id = b.category_id
                           WHERE REPLACE(REPLACE(REPLACE(REPLACE(b.title, 'أ', 'ا'), 'إ', 'ا'), 'آ', 'ا'), 'ة', 'ه') LIKE ?
   OR REPLACE(REPLACE(REPLACE(REPLACE(c.name, 'أ', 'ا'), 'إ', 'ا'), 'آ', 'ا'), 'ة', 'ه') LIKE ?
                            ORDER BY b.title ASC");
  $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>المكتبة | نتائج البحث</title>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="../css/dashboard.css">
  <link rel="stylesheet" href="../css/books.css">
</head>
<body>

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

  <div class="main-container">
    <div class="card-box">
      <h2 style="text-align:center; color:#333;">نتائج البحث</h2>

      <form method="GET" action="search.php" style="text-align:center; margin-bottom:30px;">
        <input type="text" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="ابحث عن كتاب أو تصنيف..." required style="padding:10px; width:60%; max-width:400px; border-radius:8px; border:1px solid #ccc;">
        <button type="submit" style="padding:10px 20px; border-radius:8px; border:none; background:#d9a441; cursor:pointer;">بحث</button>
      </form>

      <?php if ($q === ''): ?>
        <p style="text-align:center;">اكتب كلمة للبحث.</p>
      <?php elseif (empty($results)): ?>
        <p style="text-align:center;">مفيش نتائج لـ "<?php echo htmlspecialchars($q); ?>".</p>
      <?php else: ?>
        <div class="books-grid">
          <?php foreach ($results as $book): ?>
            <div>
              <div class="book-card">
                <?php if (!empty($book['image'])): ?>
                  <img src="../images/<?php echo htmlspecialchars($book['image']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>">
                <?php else:
                    [$bg, $icon] = array_pad(explode('|', $book['cover_style'] ?? ''), 2, 'fa-book');
                ?>
                  <div class="book-cover-shape" style="background: <?php echo htmlspecialchars($bg); ?>;">
                    <i class="fa-solid <?php echo htmlspecialchars($icon); ?>"></i>
                    <div class="book-title-cover"><?php echo htmlspecialchars($book['title']); ?></div>
                  </div>
                <?php endif; ?>
              </div>
              <div class="book-name"><?php echo htmlspecialchars($book['title']); ?></div>
              <small style="display:block; text-align:center; color:#666;"><?php echo htmlspecialchars($book['cat_name'] ?? ''); ?></small>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <footer>
    <p style="margin: 0; font-size: 13px;">جميع الحقوق محفوظة © 2026 مكتبة المعرفة</p>
  </footer>

  <script src="../js/navbar.js"></script>
</body>
</html>