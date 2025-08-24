<?php
session_start();
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

require_once 'config.php';

// التحقق من المستخدم الحالي
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

echo "<h2>معلومات المستخدم من قاعدة البيانات:</h2>";
echo "<pre>";
print_r($user);
echo "</pre>";

// التحقق من الطلبات
$sql = "SELECT * FROM orders";
$result = $conn->query($sql);
echo "<h2>الطلبات الموجودة:</h2>";
echo "<pre>";
while ($row = $result->fetch_assoc()) {
    print_r($row);
}
echo "</pre>";

?>
