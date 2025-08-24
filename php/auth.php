<?php

require_once 'config.php';
require_once 'functions.php';


// تسجيل الدخول
if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($user = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            
            // إعادة التوجيه إلى الصفحة المطلوبة
            if (isset($_GET['redirect'])) {
                header('Location: ../' . $_GET['redirect']);
            } else {
                header('Location: ../index.php');
            }
            exit();
        }
    }
    
    $_SESSION['login_error'] = 'البريد الإلكتروني أو كلمة المرور غير صحيحة';
    header('Location: ../login.php' . (isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : ''));
    exit();
}

// تسجيل مستخدم جديد
if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // التحقق من عدم وجود البريد الإلكتروني مسبقاً
    $check_sql = "SELECT id FROM users WHERE email = ?";
    $check_stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($check_stmt, "s", $email);
    mysqli_stmt_execute($check_stmt);
    mysqli_stmt_store_result($check_stmt);
    
    if (mysqli_stmt_num_rows($check_stmt) > 0) {
        $_SESSION['register_error'] = 'البريد الإلكتروني مستخدم بالفعل';
        header('Location: ../register.php');
        exit();
    }
    
    // إضافة المستخدم الجديد
    $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $password);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['user_id'] = mysqli_insert_id($conn);
        $_SESSION['user_name'] = $name;
        header('Location: ../index.php');
        exit();
    } else {
        $_SESSION['register_error'] = 'حدث خطأ أثناء التسجيل. الرجاء المحاولة مرة أخرى.';
        header('Location: ../register.php');
        exit();
    }
}

// تسجيل الخروج
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: ../index.php');
    exit();
}
