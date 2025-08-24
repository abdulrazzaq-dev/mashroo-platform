<?php
require_once 'config.php';


// التحقق من صلاحيات المسؤول
if ($_SESSION['role'] !== 'admin') {
    die("ليس لديك الصلاحيات اللازمة لتعديل المشاريع.");
}

// التحقق من وجود المعرف
if (isset($_GET['id'])) {
    $project_id = $_GET['id'];

    // استعلام لاسترجاع بيانات المشروع
    $sql = "SELECT * FROM projects WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $project_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // التحقق من وجود المشروع
    if ($result->num_rows === 0) {
        die("المشروع غير موجود.");
    }

    // استرجاع بيانات المشروع
    $project = $result->fetch_assoc();
} else {
    die("المعرف غير موجود.");
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل المشروع - منصة مشروعك</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">تعديل المشروع</h2>
        <form action="update_project.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $project['id']; ?>">
            <div class="mb-3">
                <label for="name" class="form-label">اسم المشروع:</label>
                <input type="text" name="name" id="name" class="form-control" value="<?php echo htmlspecialchars($project['name']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">الوصف:</label>
                <textarea name="description" id="description" class="form-control" required><?php echo htmlspecialchars($project['description']); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">السعر:</label>
                <input type="number" name="price" id="price" class="form-control" value="<?php echo $project['price']; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">تعديل المشروع</button>
        </form>
    </div>
</body>
</html>