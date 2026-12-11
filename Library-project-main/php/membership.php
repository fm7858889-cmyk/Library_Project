<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../html/index.html");
    exit();
}

require 'db.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName = trim($_POST['fullName'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $type     = $_POST['membershipType'] ?? '';

    $allowedTypes = ['student', 'standard', 'premium'];

    if ($fullName !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && in_array($type, $allowedTypes, true)) {
        $stmt = $conn->prepare("INSERT INTO memberships (full_name, email, phone, membership_type) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $fullName, $email, $phone, $type);

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: membership.php?success=1");
            exit();
        } else {
            $error = "حصل خطأ أثناء الحفظ: " . $stmt->error;
            $stmt->close();
        }
    } else {
        $error = "من فضلك املا البيانات بشكل صحيح.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>المكتبة | طلب عضوية</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="../css/dashboard.css">
  <style>
    .membership-section {
      padding: 80px 20px;
      background-color: #fdf9f2;
      min-height: 70vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .membership-form-container {
      background: #fff;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 600px;
      border: 1px solid #eee0c8;
    }
    .membership-form-container h2 {
      text-align: center;
      color: #d9a441;
      margin-bottom: 25px;
      font-size: 2rem;
    }
    .form-group {
      margin-bottom: 20px;
    }
    .form-group label {
      display: block;
      margin-bottom: 8px;
      color: #4a4038;
      font-weight: 600;
    }
    .form-group input, .form-group select {
      width: 100%;
      padding: 12px 15px;
      border: 1px solid #e0d4c3;
      border-radius: 8px;
      font-family: 'Cairo', sans-serif;
      font-size: 1rem;
      background-color: #fdf9f2;
      color: #2c2620;
    }
    .form-group input:focus, .form-group select:focus {
      outline: none;
      border-color: #d9a441;
      box-shadow: 0 0 5px rgba(217, 164, 65, 0.3);
    }
    .submit-btn {
      width: 100%;
      background-color: #d9a441;
      color: #2c2620;
      border: none;
      padding: 14px;
      border-radius: 8px;
      font-weight: 700;
      font-size: 1.1rem;
      cursor: pointer;
      font-family: 'Cairo', sans-serif;
      transition: background 0.3s;
      margin-top: 10px;
    }
    .submit-btn:hover {
      background-color: #c78f2f;
    }
  </style>
</head>
<body>
  <header class="header">
    <nav class="navbar">
      <div class="logo"><i class="fa-solid fa-book"></i> المكتبة</div>
      <ul class="nav-links">
        <li><a href="dashboard.php">الرئيسية</a></li>
        <li><a href="books.php">التصنيفات</a></li>
        <li><a href="books.php">الكتب</a></li>
        <li><a href="about.php">من نحن</a></li>
        <li><a href="contact.php">تواصل معنا</a></li>
        <li><a href="logout.php" style="color: #d94141;">تسجيل خروج</a></li>
      </ul>
      <button class="menu-toggle" id="menuToggle">☰</button>
    </nav>
  </header>

  <section class="membership-section">
    <div class="membership-form-container">
      <h2>طلب عضوية جديدة</h2>

      <?php if (isset($_GET['success'])): ?>
        <p id="successMsg" style="color:green;">تم تسجيل العضوية بنجاح!</p>
        <script>
          // بعد 5 ثواني الرسالة تختفي، والرابط يتنظف من ?success=1
          setTimeout(function () {
            var msg = document.getElementById('successMsg');
            if (msg) msg.style.display = 'none';
            if (window.history.replaceState) {
              window.history.replaceState(null, '', 'membership.php');
            }
          }, 5000);
        </script>
      <?php endif; ?>

      <?php if (!empty($error)): ?>
        <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
      <?php endif; ?>

      <form action="membership.php" method="POST">
        <div class="form-group">
          <label for="fullName">الاسم الرباعي</label>
          <input type="text" id="fullName" name="fullName" placeholder="أدخل اسمك بالكامل" required>
        </div>
        <div class="form-group">
          <label for="email">البريد الإلكتروني</label>
          <input type="email" id="email" name="email" placeholder="example@email.com" required>
        </div>
        <div class="form-group">
          <label for="phone">رقم الهاتف</label>
          <input type="tel" id="phone" name="phone" placeholder="أدخل رقم هاتفك" required>
        </div>
        <div class="form-group">
          <label for="membershipType">نوع العضوية</label>
          <select id="membershipType" name="membershipType" required>
            <option value="" disabled selected>اختر نوع العضوية</option>
            <option value="student">عضوية طالب (مجانية)</option>
            <option value="standard">عضوية عادية</option>
            <option value="premium">عضوية ذهبية</option>
          </select>
        </div>
        <button type="submit" class="submit-btn">تأكيد طلب العضوية</button>
      </form>
    </div>
  </section>

  <!-- الفوتر -->
  <footer class="footer">
    <div class="footer-bottom">
      <p>© 2026 المكتبة. جميع الحقوق محفوظة.</p>
    </div>
  </footer>

  <script src="../js/navbar.js"></script>
</body>
</html>
