<?php
require_once 'php/config.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    
    
    // حفظ الرسالة في قاعدة البيانات
    $sql = "INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ssss", $name, $email, $subject, $message);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = 'تم إرسال رسالتك بنجاح! سنقوم بالرد عليك في أقرب وقت.';
        } else {
            $_SESSION['error_message'] = 'عذراً، حدث خطأ أثناء إرسال رسالتك. الرجاء المحاولة مرة أخرى.';
        }
        
        $stmt->close();
    }
    
    header('Location: contact.php');
    exit;
}
?>
<?php
require_once 'nav.php';
?>

    <!-- المحتوى الرئيسي -->
    <div class="container mt-5 pt-5">
        <div class="row">
            <!-- معلومات التواصل -->
            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h3 class="card-title mb-4">معلومات التواصل</h3>
                        
                        <div class="mb-4">
                            <h5><i class="fas fa-map-marker-alt text-primary me-2"></i>العنوان</h5>
                            <p class="text-muted">صنعاء،اليمن</p>
                        </div>
                        
                        <div class="mb-4">
                            <h5><i class="fas fa-phone text-primary me-2"></i>الهاتف</h5>
                            <p class="text-muted">+967 773296973</p>
                        </div>
                        
                        <div class="mb-4">
                            <h5><i class="fas fa-envelope text-primary me-2"></i>البريد الإلكتروني</h5>
                            <p class="text-muted">ali@gmail.com</p>
                        </div>
                        
                        <div>
                            <h5><i class="fas fa-clock text-primary me-2"></i>ساعات العمل</h5>
                            <p class="text-muted">الأحد - الخميس: 9:00 صباحاً - 5:00 مساءً</p>
                        </div>
                    </div>
                </div>
                
                <!-- روابط التواصل الاجتماعي -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h3 class="card-title mb-4">تابعنا على</h3>
                        <div class="d-flex justify-content-around">
                            <a href="#" class="text-primary fs-4"><i class="fab fa-facebook"></i></a>
                            <a href="#" class="text-info fs-4"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="text-danger fs-4"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="text-primary fs-4"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- نموذج التواصل -->
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h3 class="card-title mb-4">راسلنا</h3>
                        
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
                        
                        <form action="" method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">الاسم</label>
                                    <input type="text" class="form-control" id="name" name="name" required
                                           value="<?php echo isset($_SESSION['user_id']) ? $_SESSION['name'] : ''; ?>">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">البريد الإلكتروني</label>
                                    <input type="email" class="form-control" id="email" name="email" required
                                           value="<?php echo isset($_SESSION['user_id']) ? $_SESSION['email'] : ''; ?>">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="subject" class="form-label">الموضوع</label>
                                <input type="text" class="form-control" id="subject" name="subject" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="message" class="form-label">الرسالة</label>
                                <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                            </div>
                            
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane me-1"></i>
                                    إرسال الرسالة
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
