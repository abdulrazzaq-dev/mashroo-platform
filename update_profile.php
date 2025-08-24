<?php
require_once 'php/config.php';


// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $new_password = trim($_POST['new_password']);

    // التحقق من البريد الإلكتروني
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error_message'] = "البريد الإلكتروني غير صالح";
        header('Location: profile.php');
        exit;
    }

    // التحقق من عدم وجود البريد الإلكتروني لمستخدم آخر
    $sql = "SELECT id FROM users WHERE email = ? AND id != ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $email, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['error_message'] = "البريد الإلكتروني مستخدم بالفعل";
        header('Location: profile.php');
        exit;
    }

    // تحديث المعلومات
    if (!empty($new_password)) {
        // تحديث المعلومات مع كلمة المرور
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $name, $email, $hashed_password, $user_id);
    } else {
        // تحديث المعلومات بدون كلمة المرور
        $sql = "UPDATE users SET name = ?, email = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $name, $email, $user_id);
    }

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "تم تحديث معلومات الملف الشخصي بنجاح";
    } else {
        $_SESSION['error_message'] = "حدث خطأ أثناء تحديث المعلومات";
    }
}

header('Location: profile.php');
exit;
