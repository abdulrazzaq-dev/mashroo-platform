<?php
session_start();
// معلومات الاتصال بقاعدة البيانات
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'modern_templates';

// إنشاء اتصال جديد
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


















// تعيين ترميز الاتصال
$conn->set_charset("utf8mb4");

// تعيين المنطقة الزمنية
date_default_timezone_set('Asia/Riyadh');

// تعيين مدة الجلسة إلى 30 ثانية
$timeout_duration = 30; // 30 ثانية

// تحقق مما إذا كانت الجلسة نشطة
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY']) > $timeout_duration) {
    // إذا كانت الجلسة قد انتهت، قم بتدميرها
    session_unset(); // إلغاء جميع المتغيرات الجلسة
    session_destroy(); // تدمير الجلسة
}

// تحديث الوقت الأخير للنشاط
$_SESSION['LAST_ACTIVITY'] = time();
?>
