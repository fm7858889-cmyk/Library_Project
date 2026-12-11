<?php
session_start();
require 'db.php'; // جلب ملف الاتصال

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    if (!empty($name) && !empty($email) && !empty($password)) {
        
        // التحقق مما إذا كان الإيميل موجود مسبقاً
        $check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_stmt->store_result();
        
        if ($check_stmt->num_rows > 0) {
            echo "<script>alert('هذا الإيميل مسجل بالفعل! الرجاء استخدام إيميل آخر أو تسجيل الدخول.'); window.location.href='../html/signup.html';</script>";
            exit();
        }
        $check_stmt->close();
        
        // تشفير كلمة المرور قبل الحفظ
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // حفظ البيانات في القاعدة
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hashed_password);
        
        if ($stmt->execute()) {
            $_SESSION['user_id'] = $stmt->insert_id;
            $_SESSION['user_name'] = $name;
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<script>alert('حدث خطأ أثناء التسجيل. حاول مرة أخرى.'); window.location.href='../html/signup.html';</script>";
            exit();
        }
        $stmt->close();
    } else {
        echo "<script>alert('الرجاء ملء جميع الحقول.'); window.location.href='../html/signup.html';</script>";
        exit();
    }
} else {
    header("Location: ../html/signup.html");
    exit();
}
?>
