<?php
session_start();
require 'db.php'; // جلب ملف الاتصال بقاعدة البيانات

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    if (!empty($email) && !empty($password)) {
        // استخدام prepared statements لحماية القاعدة من الاختراق
        $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $name, $hashed_password);
            $stmt->fetch();
            
            // التحقق من صحة كلمة المرور
            if (password_verify($password, $hashed_password)) {
                $_SESSION['user_id'] = $id;
                $_SESSION['user_name'] = $name;
                header("Location: dashboard.php");
                exit();
            } else {
                echo "<script>alert('كلمة المرور غير صحيحة!'); window.location.href='../html/index.html';</script>";
                exit();
            }
        } else {
            echo "<script>alert('هذا الإيميل غير مسجل لدينا!'); window.location.href='../html/index.html';</script>";
            exit();
        }
        $stmt->close();
    } else {
        echo "<script>alert('الرجاء إدخال البريد الإلكتروني وكلمة المرور.'); window.location.href='../html/index.html';</script>";
        exit();
    }
} else {
    header("Location: ../html/index.html");
    exit();
}
?>
