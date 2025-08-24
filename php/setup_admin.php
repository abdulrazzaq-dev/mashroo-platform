<?php
require_once 'config.php';

// إضافة عمود role إلى جدول users إذا لم يكن موجوداً
$sql = "ALTER TABLE users ADD COLUMN IF NOT EXISTS role ENUM('user', 'admin') DEFAULT 'user'";
$conn->query($sql);

// إنشاء حساب المسؤول
$admin_email = 'admin@example.com';
$admin_password = password_hash('admin123', PASSWORD_DEFAULT);
$admin_name = 'المسؤول';
$admin_role = 'admin';

// التحقق مما إذا كان حساب المسؤول موجوداً
$sql = "SELECT id FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $admin_email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // إنشاء حساب المسؤول إذا لم يكن موجوداً
    $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $admin_name, $admin_email, $admin_password, $admin_role);
    
    if ($stmt->execute()) {
        echo "تم إنشاء حساب المسؤول بنجاح<br>";
        echo "البريد الإلكتروني: admin@example.com<br>";
        echo "كلمة المرور: admin123";
    } else {// إعداد بيانات المسؤول
    $admin_email = 'admin@example.com'; // البريد الإلكتروني للمسؤول
    $admin_password = 'admin123'; // كلمة المرور للمسؤول
    $hashed_password = password_hash($admin_password, PASSWORD_DEFAULT); // تشفير كلمة المرور
    $admin_name = 'المسؤول'; // اسم المسؤول
    
    // استعلام لإضافة حساب المسؤول إلى جدول users
    $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $admin_name, $admin_email, $hashed_password);
    
    if ($stmt->execute()) {
        echo "تم إنشاء حساب المسؤول بنجاح<br>";
    } else {
        echo "حدث خطأ أثناء إنشاء حساب المسؤول: " . $stmt->error . "<br>";
    }
        echo "حدث خطأ أثناء إنشاء حساب المسؤول";
    }
} else {
    echo "حساب المسؤول موجود بالفعل";
}
?>
