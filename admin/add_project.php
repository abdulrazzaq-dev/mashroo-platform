<?php
require_once '../php/config.php';

// التحقق من صلاحيات المسؤول
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $category = $_POST['type']; 
    $price = $_POST['price'];
    $description = $_POST['description'];
    $features = isset($_POST['features']) ? json_encode(explode("\n", $_POST['features'])) : json_encode([]);
    $technologies = isset($_POST['technologies']) ? json_encode(explode("\n", $_POST['technologies'])) : json_encode([]);
    $setup_time = isset($_POST['setup_time']) ? $_POST['setup_time'] : '';
    $support_period = isset($_POST['support_period']) ? $_POST['support_period'] : '';
    $includes = isset($_POST['includes']) ? json_encode(explode("\n", $_POST['includes'])) : json_encode([]);
    
    // معالجة الصورة
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image = $_FILES['image'];
        
        // التحقق من حجم الصورة (800 كيلوبايت)
        if ($image['size'] > 800 * 1024) {
            $_SESSION['error_message'] = 'حجم الصورة يجب أن لا يتجاوز 800 كيلوبايت.';
            header('Location: add_project.php');
            exit;
        }

        // التحقق من نوع الصورة
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        $file_extension = pathinfo($image['name'], PATHINFO_EXTENSION);
        
        if (!in_array(strtolower($file_extension), $allowed_extensions)) {
            $_SESSION['error_message'] = 'نوع الملف غير مدعوم. يجب أن يكون JPG أو JPEG أو PNG أو GIF.';
            header('Location: add_project.php');
            exit;
        }

        // التأكد من أن الصورة ليست مزيفة
        $check = getimagesize($image['tmp_name']);
        if ($check === false) {
            $_SESSION['error_message'] = 'الملف المرفوع ليس صورة.';
            header('Location: add_project.php');
            exit;
        }

        // إعداد اسم الصورة بشكل فريد
        $image_name = uniqid('project_', true) . '.' . $file_extension;
        $target_path = '../images/projects/' . $image_name;

        // التأكد من وجود المجلد
        if (!file_exists('../images/projects/')) {
            mkdir('../images/projects/', 0777, true);
        }

        // نقل الصورة إلى المجلد المستهدف
        if (move_uploaded_file($image['tmp_name'], $target_path)) {
            // إضافة المشروع إلى قاعدة البيانات
            $sql = "INSERT INTO projects (name, category, price, description, features, image, technologies, setup_time, support_period, includes) 
                   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssdsssssss", $name, $category, $price, $description, $features, $image_name, $technologies, $setup_time, $support_period, $includes);
            
            if ($stmt->execute()) {
                $_SESSION['success_message'] = 'تم إضافة المشروع بنجاح';
                header('Location: projects.php');
                exit;
            } else {
                $_SESSION['error_message'] = 'حدث خطأ أثناء إضافة المشروع: ' . $stmt->error;
            }
        } else {
            $_SESSION['error_message'] = 'حدث خطأ أثناء رفع الصورة';
        }
    } else {
        $_SESSION['error_message'] = 'الرجاء اختيار صورة للمشروع';
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة مشروع جديد - لوحة التحكم</title>
    <!-- Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <!-- القائمة العلوية -->
    <nav class="navbar navbar-expand-lg fixed-top bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="../index.php">منصة مشروعك</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="orders.php">الطلبات</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="projects.php">المشاريع</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="users.php">المستخدمين</a>
                    </li>
                </ul>
                <div class="me-auto">
                    <a href="../logout.php" class="btn btn-outline-danger">
                        <i class="fas fa-sign-out-alt"></i>
                        تسجيل الخروج
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- المحتوى الرئيسي -->
    <div class="container mt-5 pt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>إضافة مشروع جديد</h2>
            <a href="projects.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-right me-1"></i>
                العودة للمشاريع
            </a>
        </div>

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
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="name" class="form-label">اسم المشروع</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>

                    <div class="mb-3">
                        <label for="type" class="form-label">نوع المشروع</label>
                        <select class="form-select" id="type" name="type" required>
                            <option value="">اختر نوع المشروع</option>
                            <option value="متاجر إلكترونية">متجر إلكتروني</option>
                            <option value="مواقع شخصية">موقع شخصي</option>
                            <option value="أنظمة إدارية">نظام إداري</option>
                            <option value="تطبيقات موبايل">تطبيق موبايل</option>
                            <option value="أخرى">أخرى</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label">السعر (ريال)</label>
                        <input type="number" class="form-control" id="price" name="price" min="0" step="0.01" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">وصف المشروع</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="features" class="form-label">مميزات المشروع (كل ميزة في سطر جديد)</label>
                        <textarea class="form-control" id="features" name="features" rows="4" placeholder="ميزة 1&#10;ميزة 2&#10;ميزة 3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="technologies" class="form-label">التقنيات المستخدمة (كل تقنية في سطر جديد)</label>
                        <textarea class="form-control" id="technologies" name="technologies" rows="4" placeholder="PHP&#10;MySQL&#10;JavaScript"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="setup_time" class="form-label">وقت التركيب</label>
                                <input type="text" class="form-control" id="setup_time" name="setup_time" placeholder="مثال: 3-5 أيام">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="support_period" class="form-label">فترة الدعم</label>
                                <input type="text" class="form-control" id="support_period" name="support_period" placeholder="مثال: 6 أشهر">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="includes" class="form-label">المشمولات (كل عنصر في سطر جديد)</label>
                        <textarea class="form-control" id="includes" name="includes" rows="4" placeholder="تركيب كامل&#10;دليل المستخدم&#10;دعم فني"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">صورة المشروع</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                        <small class="text-muted">الحد الأقصى لحجم الصورة: 800 كيلوبايت</small>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>
                            إضافة المشروع
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>