<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../html/index.html");
    exit();
}

require 'db.php';

$sql = "SELECT c.id AS cat_id, c.name AS cat_name, b.id, b.title, b.image, b.cover_style
        FROM categories c
        LEFT JOIN books b ON b.category_id = c.id
        ORDER BY c.id, b.id";
$result = $conn->query($sql);

$categories = [];
$icons = [1 => 'fa-book-open', 2 => 'fa-laptop-code', 3 => 'fa-landmark', 4 => 'fa-lightbulb', 5 => 'fa-palette', 6 => 'fa-child'];

while ($row = $result->fetch_assoc()) {
    $cid = $row['cat_id'];
    if (!isset($categories[$cid])) {
        $categories[$cid] = ['name' => $row['cat_name'], 'books' => []];
    }
    if ($row['id'] !== null) {
        $categories[$cid]['books'][] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مكتبة المعرفة | معرض الكتب</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
 
    <link rel="stylesheet" href="../css/bootstrap.min.css">
<link rel="stylesheet" href="../css/books.css">
<link rel="stylesheet" href="../css/dashboard.css">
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

  <?php if (isset($_GET['msg'])): ?>
  <p id="msgBox" style="color:<?php echo $_GET['msg'] === 'success' ? 'green' : 'red'; ?>; text-align:center;">
    <?php echo $_GET['msg'] === 'success' ? 'تم تسجيل طلبك بنجاح!' : 'حصل خطأ، حاول تاني.'; ?>
  </p>
  <script>
    setTimeout(function () {
      var msg = document.getElementById('msgBox');
      if (msg) msg.style.display = 'none';
      if (window.history.replaceState) {
        window.history.replaceState(null, '', 'books.php');
      }
    }, 5000);
  </script>
<?php endif; ?>
  <form method="POST" action="order.php" id="orderForm">
    <div class="main-container">
      <div class="card-box">
        <div style="text-align: center; margin-bottom: 30px;">
          <h2 style="color: #333; margin-bottom: 5px;">معرض الكتب والتصنيفات</h2>
          <p style="color: #666; font-size: 14px;">اختار الكتب اللي عايزها، ثم اضغط شراء أو استعارة</p>
        </div>

        <?php foreach ($categories as $cid => $cat): ?>
          <h3 class="category-title"><i class="fa-solid <?php echo $icons[$cid] ?? 'fa-book'; ?>"></i> <?php echo htmlspecialchars($cat['name']); ?></h3>
          <div class="books-grid">
            <?php foreach ($cat['books'] as $book): ?>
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
                  <div class="book-overlay">
                    <span><?php echo htmlspecialchars($book['title']); ?></span>
                    <button type="button" class="select-btn">اختر</button>
                  </div>
                  <input type="checkbox" name="books[]" value="<?php echo (int)$book['id']; ?>" class="book-check" hidden>
                </div>
                <div class="book-name"><?php echo htmlspecialchars($book['title']); ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endforeach; ?>

        <input type="hidden" name="action_type" id="actionType">
        <div class="buttons-container">
          <button type="button" class="btn-buy" id="btnBuy">شراء</button>
          <button type="button" class="btn-rent" id="btnRent">استعارة</button>
        </div>
      </div>
    </div>
  </form>

  <footer>
    <p style="margin: 0; font-size: 13px;">جميع الحقوق محفوظة © 2026 مكتبة المعرفة</p>
  </footer>

  <script src="../js/bootstrap.bundle.min.js"></script>
  <script>
 

    document.querySelectorAll('.select-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const check = btn.closest('.book-card').querySelector('.book-check');
        check.checked = !check.checked;
        btn.classList.toggle('selected', check.checked);
        btn.textContent = check.checked ? 'تم الاختيار' : 'اختر';
      });
    });

    function submitOrder(type) {
      const selected = document.querySelectorAll('.book-check:checked');
      if (selected.length === 0) {
        alert('اختار كتاب واحد على الأقل');
        return;
      }
      document.getElementById('actionType').value = type;
      document.getElementById('orderForm').submit();
    }

    document.getElementById('btnBuy').addEventListener('click', () => submitOrder('buy'));
    document.getElementById('btnRent').addEventListener('click', () => submitOrder('rent'));
  </script>
  <script src="../js/navbar.js"></script>
 
</body>
</html>
