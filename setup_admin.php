<?php
require_once 'config.php';

// إضافة عمود role إلى جدول users إذا لم يكن موجوداً
$sql = "ALTER TABLE users ADD COLUMN IF NOT EXISTS role ENUM('user', 'admin') DEFAULT 'user'";
if ($conn->query($sql) === TRUE) {
    echo "تمت إضافة العمود role بنجاح<br>";
} else {
    echo "حدث خطأ أثناء إضافة العمود role: " . $conn->error . "<br>";
}

// إنشاء حساب المسؤول
$admin_email = 'admin@example.com';
$admin_password = 'admin123';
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
    $hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $admin_name, $admin_email, $hashed_password);
    
    if ($stmt->execute()) {
        echo "Account created successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }
} else {
    echo "حساب المسؤول موجود بالفعل";
}
?>
