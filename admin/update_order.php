<?php
require_once '../php/config.php';


// التحقق من صلاحيات المسؤول
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id']) && isset($_POST['status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    
    // التحقق من صحة الحالة
    $valid_statuses = ['pending', 'processing', 'completed', 'cancelled'];
    if (!in_array($status, $valid_statuses)) {
        $_SESSION['error_message'] = 'حالة الطلب غير صالحة';
        header('Location: ../profile.php');
        exit;
    }
    
    // تحديث حالة الطلب
    $sql = "UPDATE orders SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        $_SESSION['error_message'] = 'حدث خطأ أثناء تحديث حالة الطلب';
        header('Location: ../profile.php');
        exit;
    }
    
    if (!$stmt->bind_param("si", $status, $order_id)) {
        $_SESSION['error_message'] = 'حدث خطأ أثناء تحديث حالة الطلب';
        header('Location: ../profile.php');
        exit;
    }
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = 'تم تحديث حالة الطلب بنجاح';
    } else {
        $_SESSION['error_message'] = 'حدث خطأ أثناء تحديث حالة الطلب';
    }
} else {
    $_SESSION['error_message'] = 'طلب غير صالح';
}

header('Location: ../profile.php');
exit;
