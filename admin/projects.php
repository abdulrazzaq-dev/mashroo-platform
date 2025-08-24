<?php
require_once '../php/config.php';


// التحقق من صلاحيات المسؤول
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// حذف مشروع
if (isset($_POST['delete_project'])) {
    $project_id = $_POST['project_id'];
    $sql = "DELETE FROM projects WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $project_id);
    if ($stmt->execute()) {
        $_SESSION['success_message'] = 'تم حذف المشروع بنجاح';
    } else {
        $_SESSION['error_message'] = 'حدث خطأ أثناء حذف المشروع';
    }
    header('Location: projects.php');
    exit;
}

// جلب جميع المشاريع
$sql = "SELECT * FROM projects ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المشاريع - لوحة التحكم</title>
    <!-- Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php
require_once 'list.php';
?>

    <!-- المحتوى الرئيسي -->
    <div class="container mt-5 pt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>إدارة المشاريع</h2>
            <a href="add_project.php" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>
                إضافة مشروع جديد
            </a>
        </div>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php 
                echo $_SESSION['success_message'];
                unset($_SESSION['success_message']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php 
                echo $_SESSION['error_message'];
                unset($_SESSION['error_message']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>الصورة</th>
                                <th>اسم المشروع</th>
                                <th>النوع</th>
                                <th>السعر</th>
                                <th>تاريخ الإضافة</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($project = $result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <img src="../images/projects/<?php echo $project['image']; ?>" 
                                             alt="<?php echo htmlspecialchars($project['name']); ?>"
                                             class="img-thumbnail" style="width: 50px;">
                                    </td>
                                    <td><?php echo htmlspecialchars($project['name']); ?></td>
                                    <td><?php echo htmlspecialchars($project['type']); ?></td>
                                    <td><?php echo number_format($project['price'], 2); ?> ريال</td>
                                    <td><?php echo date('Y/m/d', strtotime($project['created_at'])); ?></td>
                                    <td>
                                        <a href="../php/edit_project.php?id=<?php echo $project['id']; ?>" 
                                           class="btn btn-sm btn-info">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="" method="POST" class="d-inline" 
                                              onsubmit="return confirm('هل أنت متأكد من حذف هذا المشروع؟');">
                                            <input type="hidden" name="project_id" value="<?php echo $project['id']; ?>">
                                            <button type="submit" name="delete_project" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
