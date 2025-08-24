<?php
require_once 'functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = cleanInput($_POST['name']);
    $email = cleanInput($_POST['email']);
    $message = cleanInput($_POST['message']);
    
    if (sendContactMessage($name, $email, $message)) {
        $response = [
            'status' => 'success',
            'message' => 'تم إرسال رسالتك بنجاح'
        ];
    } else {
        $response = [
            'status' => 'error',
            'message' => 'حدث خطأ أثناء إرسال الرسالة'
        ];
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}
?>
