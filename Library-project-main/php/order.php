<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../html/index.html");
    exit();
}

require 'db.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: books.php");
    exit();
}

$userId = (int) $_SESSION['user_id'];
$action = $_POST['action_type'] ?? '';
$books  = $_POST['books'] ?? [];

if (!in_array($action, ['buy', 'rent'], true) || empty($books)) {
    header("Location: books.php?msg=error");
    exit();
}

// تأكد إن المستخدم موجود فعلاً في جدول users
$check = $conn->prepare("SELECT id FROM users WHERE id = ?");
$check->bind_param("i", $userId);
$check->execute();
$check->store_result();
if ($check->num_rows === 0) {
    $check->close();
    // الـ session قديمة: سجل خروج وادخل تاني
    header("Location: logout.php");
    exit();
}
$check->close();

$stmt = $conn->prepare("INSERT INTO purchases (user_id, book_id, action_type) VALUES (?, ?, ?)");
if (!$stmt) {
    error_log("Prepare failed: " . $conn->error);
    header("Location: books.php?msg=error");
    exit();
}

$saved = 0;
foreach ($books as $bookId) {
    $bookId = (int) $bookId;
    $stmt->bind_param("iis", $userId, $bookId, $action);
    if ($stmt->execute()) {
        $saved++;
    } else {
        error_log("Insert failed for book $bookId: " . $stmt->error);
    }
}
$stmt->close();

if ($saved > 0) {
    header("Location: books.php?msg=success");
} else {
    header("Location: books.php?msg=error");
}
exit();