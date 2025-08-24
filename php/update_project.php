<?php
require_once 'config.php';


// التحقق من صلاحيات المسؤول
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("ليس لديك الصلاحيات اللازمة لتعديل المشاريع.");
}

// التحقق من وجود المعرف
if (isset($_POST['id'])) {
    $project_id = $_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];


    // استعلام لتحديث بيانات المشروع
    $sql = "UPDATE projects SET name = ?, description = ?, price = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssis", $name, $description, $price, $project_id);

    if ($stmt->execute()) {
        echo "✅ تم تحديث المشروع بنجاح!";
    } else {
        echo "❌ حدث خطأ أثناء تحديث المشروع: " . $stmt->error;
    }
} else {
    die("المعرف غير موجود.");
}
?>