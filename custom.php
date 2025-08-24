<?php
require_once 'php/config.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// استعلام لجلب معلومات المستخدم
$user_id = $_SESSION['user_id'];
$sql_user = "SELECT name, email FROM users WHERE id = ?";
$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();
$user_data = $result_user->fetch_assoc();
$stmt_user->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];

    // باقي كود معالجة النموذج
    $project_title = $_POST['projectTitle']; // عنوان المشروع
    $project_type = $_POST['projectType']; // نوع المشروع
    $description = $_POST['projectDescription']; // وصف المشروع
    $budget = $_POST['budget']; // الميزانية
    $timeline = $_POST['timeline']; // الجدول الزمني
    $other = isset($_POST['other']) ? $_POST['other'] : ''; // حقل إضافي
    $status = 'pending'; // الحالة

    // معالجة الصورة
    $image = '';
    if (isset($_FILES['projectImage']) && $_FILES['projectImage']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['projectImage']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = uniqid() . '_' . $filename;
            $upload_path = 'images/projects/' . $new_filename;
            
            if (move_uploaded_file($_FILES['projectImage']['tmp_name'], $upload_path)) {
                $image = $new_filename;
            }
        }
    }

    // التحقق من القيم المدخلة
    if (empty($user_data['name']) || empty($user_data['email']) || empty($project_title) || empty($project_type) || empty($description) || empty($budget) || empty($timeline)) {
        $_SESSION['error_message'] = 'يرجى ملء جميع الحقول المطلوبة.';
        header('Location: custom.php');
        exit;
    }

    // إعداد الاستعلام لإدخال البيانات
    $sql = "INSERT INTO custom_projects (user_id, project_title, project_type, description, budget, timeline, other, status, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    // إعداد وتنفيذ الاستعلام المجهز
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("issssssss", $user_id, $project_title, $project_type, $description, $budget, $timeline, $other, $status, $image);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = 'تم إرسال طلبك بنجاح! سنقوم بالتواصل معك قريباً.';
        } else {
            $_SESSION['error_message'] = 'عذراً، حدث خطأ أثناء إرسال طلبك. الرجاء المحاولة مرة أخرى.';
            error_log("Error executing query: " . $stmt->error); // تسجيل الخطأ
        }
        
        $stmt->close();
    } else {
        $_SESSION['error_message'] = 'عذراً، حدث خطأ في النظام. الرجاء المحاولة مرة أخرى.';
    }
    
    header('Location: profile.php');
    exit;
}
?>
<?php
require_once 'nav.php';
?>
<!-- المحتوى الرئيسي -->
<div class="container mt-5 pt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="card-title text-center mb-4">طلب مشروع مخصص</h2>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <!-- معلومات العميل -->
                        <div class="mb-4">
                            <h5 class="mb-3">معلومات العميل</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="clientName" class="form-label">الاسم الكامل<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="clientName" name="clientName" value="<?php echo htmlspecialchars($user_data['name']); ?>" readonly>
                                    <div class="invalid-feedback">يرجى إدخال اسمك الكامل</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="clientEmail" class="form-label">البريد الإلكتروني<span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="clientEmail" name="clientEmail" value="<?php echo htmlspecialchars($user_data['email']); ?>" readonly>
                                    <div class="invalid-feedback">يرجى إدخال بريد إلكتروني صحيح</div>
                                </div>
                            </div>
                        </div>

                        <!-- تفاصيل المشروع -->
                        <div class="mb-4">
                            <h5 class="mb-3">تفاصيل المشروع</h5>
                            <div class="mb-3">
                                <label for="projectTitle" class="form-label">عنوان المشروع<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="projectTitle" name="projectTitle" required>
                                <div class="invalid-feedback">يرجى إدخال عنوان للمشروع</div>
                            </div>
                            <div class="mb-3">
                                <label for="projectType" class="form-label">نوع المشروع<span class="text-danger">*</span></label>
                                <select class="form-select" id="projectType" name="projectType" required>
                                    <option value="">اختر نوع المشروع</option>
                                    <option value="موقع إلكتروني">موقع إلكتروني</option>
                                    <option value="متجر إلكتروني">متجر إلكتروني</option>
                                    <option value="تطبيق موبايل">تطبيق موبايل</option>
                                    <option value="نظام إداري">نظام إداري</option>
                                    <option value="أخرى">أخرى</option>
                                </select>
                                <div class="invalid-feedback">يرجى اختيار نوع المشروع</div>
                            </div>
                            <div class="mb-3">
                                <label for="projectDescription" class="form-label">وصف المشروع<span class="text-danger">*</span></label>
                                <textarea class="form-control" id="projectDescription" name="projectDescription" rows="4" required></textarea>
                                <div class="invalid-feedback">يرجى إدخال وصف للمشروع</div>
                            </div>
                            <div class="mb-3">
                                <label for="projectImage" class="form-label">صورة المشروع</label>
                                <input type="file" class="form-control" id="projectImage" name="projectImage" accept="image/*">
                                <small class="text-muted">يمكنك رفع صورة توضيحية للمشروع (اختياري)</small>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="budget" class="form-label">الميزانية المتوقعة</label>
                                    <select class="form-select" id="budget" name="budget">
                                        <option value="">اختر الميزانية المتوقعة</option>
                                        <option value="1">أقل من 5000 ريال</option>
                                        <option value="2">5000 - 10000 ريال</option>
                                        <option value="3">10000 - 20000 ريال</option>
                                        <option value="4">أكثر من 20000 ريال</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="timeline" class="form-label">الموعد النهائي المتوقع</label>
                                    <input type="date" class="form-control" id="deadline" name="timeline">
                                </div>
                            </div>
                        </div>

                        <!-- زر الإرسال -->
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                <i class="fas fa-paper-plane me-2"></i>
                                إرسال الطلب
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'footer.php';
?>
