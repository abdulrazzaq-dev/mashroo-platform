<?php

require_once 'config.php';

// دالة للتحقق من تسجيل الدخول
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// دالة لتنظيف المدخلات
function cleanInput($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return mysqli_real_escape_string($conn, $data);
}

// دالة للتحقق من صحة البريد الإلكتروني
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// دالة للتحقق من قوة كلمة المرور
function isStrongPassword($password) {
    // على الأقل 6 أحرف، وتحتوي على حرف وأرقام
    return strlen($password) >= 6 && 
           preg_match('/[A-Za-z]/', $password) && 
           preg_match('/[0-9]/', $password);
}

// دالة لإرسال رسالة من نموذج الاتصال
function sendContactMessage($name, $email, $message) {
    global $conn;
    $name = cleanInput($name);
    $email = cleanInput($email);
    $message = cleanInput($message);
    
    $sql = "INSERT INTO contact_messages (name, email, message, created_at) 
            VALUES ('$name', '$email', '$message', NOW())";
    
    return mysqli_query($conn, $sql);
}

// دالة لجلب المشاريع من قاعدة البيانات
function getProjects($category = null) {
    global $conn;
    
    $sql = "SELECT * FROM projects";
    if ($category) {
        $category = cleanInput($category);
        $sql .= " WHERE category = '$category'";
    }
    
    $result = mysqli_query($conn, $sql);
    $projects = [];
    
    while ($row = mysqli_fetch_assoc($result)) {
        $projects[] = $row;
    }
    
    return $projects;
}

// دالة لجلب تفاصيل مشروع معين
function getProjectDetails($id) {
    global $conn;
    $id = (int)$id;
    
    $sql = "SELECT * FROM projects WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    
    return mysqli_fetch_assoc($result);
}
?>
