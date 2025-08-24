<?php
require_once 'php/functions.php';

// إذا كان المستخدم مسجل دخول بالفعل، نقوم بتحويله للصفحة الرئيسية
if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}

// التحقق من وجود رسالة خطأ
$error = isset($_SESSION['register_error']) ? $_SESSION['register_error'] : null;
unset($_SESSION['register_error']); // مسح رسالة الخطأ بعد عرضها
?>
<?php
require_once 'nav.php';
?>
    <!-- نموذج التسجيل -->
    <div class="container py-5 mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow">
                    <div class="card-body p-5">
                        <h2 class="text-center mb-4">إنشاء حساب جديد</h2>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger">
                                <?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php endif; ?>

                        <form action="php/auth.php" method="POST">
                            <div class="mb-3">
                                <label for="name" class="form-label">الاسم الكامل</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">البريد الإلكتروني</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">كلمة المرور</label>
                                <input type="password" class="form-control" id="password" name="password" required 
                                       minlength="6" pattern="(?=.*\d)(?=.*[a-zA-Z]).{6,}" 
                                       title="يجب أن تحتوي كلمة المرور على 6 أحرف على الأقل وتتضمن أرقاماً وحروفاً">
                                <div class="form-text">يجب أن تحتوي كلمة المرور على 6 أحرف على الأقل وتتضمن أرقاماً وحروفاً</div>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" name="register" class="btn btn-primary btn-lg">
                                    <i class="fas fa-user-plus me-2"></i>
                                    إنشاء حساب
                                </button>
                            </div>
                        </form>
                        
                        <div class="text-center mt-4">
                            <p class="mb-0">لديك حساب بالفعل؟ <a href="login.php">تسجيل الدخول</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
require_once 'footer.php';
