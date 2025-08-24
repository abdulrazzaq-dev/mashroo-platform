<?php
require_once 'php/config.php';


// التحقق من وجود جلسة
if(isset($_SESSION['user_id'])) {
    // حذف جميع متغيرات الجلسة
    $_SESSION = array();

    // حذف كوكيز الجلسة
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }

    // تدمير الجلسة
    session_destroy();
}

// تحديد المسار النسبي للصفحة الرئيسية
$home_path = 'index.php';

// إعادة التوجيه إلى الصفحة الرئيسية
header("Location: $home_path");
exit();