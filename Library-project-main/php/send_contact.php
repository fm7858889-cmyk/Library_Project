<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../html/index.html");
    exit();
}

require 'db.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contact.php");
    exit();
}

$userId  = (int) $_SESSION['user_id'];
$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === '' || $message === '') {
    header("Location: contact.php?msg=error");
    exit();
}

$stmt = $conn->prepare("INSERT INTO contact_messages (user_id, name, email, subject, message) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("issss", $userId, $name, $email, $subject, $message);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: contact.php?msg=success");
} else {
    error_log("Contact insert failed: " . $stmt->error);
    $stmt->close();
    header("Location: contact.php?msg=error");
}
exit();