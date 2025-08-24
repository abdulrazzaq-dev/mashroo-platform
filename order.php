<?php
require_once 'php/config.php';


// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit;
}

// التحقق من وجود معرف المشروع
if (!isset($_GET['project_id']) || !is_numeric($_GET['project_id'])) {
    header('Location: projects.php');
    exit;
}

$project_id = (int)$_GET['project_id'];
$user_id = $_SESSION['user_id'];

// جلب تفاصيل المشروع
$sql = "SELECT * FROM projects WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $project_id);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows === 0) {
    header('Location: projects.php');
    exit;
}

$project = $result->fetch_assoc();

// معالجة تقديم الطلب
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // إنشاء جدول الطلبات إذا لم يكن موجوداً
    $sql = "CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        project_id INT NOT NULL,
        notes TEXT,
        status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id),
        FOREIGN KEY (project_id) REFERENCES projects(id)
    )";
    $conn->query($sql);

    // إضافة الطلب
    $notes = isset($_POST['notes']) ? trim($_POST['notes']) : '';
    $sql = "INSERT INTO orders (user_id, project_id, notes) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iis", $user_id, $project_id, $notes);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "تم تقديم طلبك بنجاح! سنقوم بالتواصل معك قريباً.";
        header('Location: profile.php');
        exit;
    } else {
        $error = "حدث خطأ أثناء تقديم الطلب. الرجاء المحاولة مرة أخرى.";
    }
}
?>
<?php
require_once 'nav.php';
?>

    <!-- نموذج الطلب -->
    <div class="container mt-5 pt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">طلب مشروع: <?php echo htmlspecialchars($project['name']); ?></h4>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <div class="mb-4">
                            <h5>تفاصيل المشروع</h5>
                            <p><?php echo nl2br(htmlspecialchars($project['description'])); ?></p>
                            <div class="d-flex justify-content-between">
                                <span>السعر:</span>
                                <strong class="text-primary"><?php echo number_format($project['price'], 2); ?> ريال</strong>
                            </div>
                        </div>

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="notes" class="form-label">ملاحظات إضافية</label>
                                <textarea class="form-control" id="notes" name="notes" rows="4" 
                                    placeholder="أضف أي ملاحظات أو متطلبات خاصة للمشروع"></textarea>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane me-2"></i>
                                    تأكيد الطلب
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