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
  <title>المكتبة | تواصل معنا</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="../css/dashboard.css">
  <link rel="stylesheet" href="../css/contact.css">
</head>
<body style="background-color: #ffffff; font-family: 'Cairo', sans-serif;">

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

  <div class="contact-container">
    <!-- معلومات التواصل -->
    <div class="contact-info">
      <h2>مكتبة المعرفة</h2>
      <p class="subtitle">
        هل لديك استفسار عن كتاب معين؟ أو تريد الانضمام لنادي القراءة؟ تواصل معنا وسنسعد بالرد عليك.
      </p>

      <div class="info-item">
        <span>📍 القاهرة، شارع الثقافة، مبنى رقم 5</span>
      </div>
      <div class="info-item">
        <span>📞 01234567890+</span>
      </div>
      <div class="info-item">
        <span>✉️ info@library.com</span>
      </div>
      <div class="info-item">
        <span>🕒 يومياً من 9 صباحاً حتى 10 مساءً</span>
      </div>
    </div>

    <!-- نموذج المراسلة -->
    <div class="contact-form">
      <h2>أرسل لنا رسالة</h2>
      <?php if (isset($_GET['msg'])): ?>
  <p id="msgBox" style="color:<?php echo $_GET['msg'] === 'success' ? 'green' : 'red'; ?>;">
    <?php echo $_GET['msg'] === 'success' ? 'تم إرسال رسالتك بنجاح!' : 'من فضلك راجع البيانات وحاول تاني.'; ?>
  </p>
  <script>
    setTimeout(function () {
      var msg = document.getElementById('msgBox');
      if (msg) msg.style.display = 'none';
      if (window.history.replaceState) {
        window.history.replaceState(null, '', 'contact.php');
      }
    }, 5000);
  </script>
<?php endif; ?>
    <form action="send_contact.php" method="POST">
        <div class="form-group">
          <label for="name">الاسم بالكامل</label>
          <input type="text" id="name" name="name" placeholder="أدخل اسمك هنا" required>
        </div>

        <div class="form-group">
          <label for="email">البريد الإلكتروني</label>
          <input type="email" id="email" name="email" placeholder="example@email.com" required>
        </div>

        <div class="form-group">
          <label for="subject">عنوان الرسالة</label>
          <input type="text" id="subject" name="subject" placeholder="مثال: استفسار عن توفر كتاب" required>
        </div>

        <div class="form-group">
          <label for="message">الرسالة</label>
          <textarea id="message" name="message" placeholder="اكتب رسالتك هنا..." required></textarea>
        </div>

        <button type="submit" class="submit-btn">إرسال الرسالة</button>
      </form>
    </div>
  </div>

  <script>
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.querySelector('.nav-links');
    menuToggle.addEventListener('click', () => {
      navLinks.classList.toggle('show');
    });
  </script>
</body>
</html>