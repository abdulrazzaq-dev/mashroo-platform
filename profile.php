<?php
require_once 'php/config.php';


// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin' || $_SESSION['role'] === 'superadmin';

// جلب معلومات المستخدم
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Error preparing statement: " . $conn->error);
}
if (!$stmt->bind_param("i", $user_id)) {
    die("Error binding parameters: " . $stmt->error);
}
if (!$stmt->execute()) {
    die("Error executing statement: " . $stmt->error);
}
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    header('Location: logout.php');
    exit;
}

// جلب الطلبات (للمسؤول: جميع الطلبات، للمستخدم العادي: طلباته فقط)
if ($is_admin) {
    $sql = "SELECT orders.*, 
                   users.name as user_name,
                   users.email as user_email,
                   projects.name as project_name, 
                   projects.price 
            FROM orders 
            JOIN users ON orders.user_id = users.id
            JOIN projects ON orders.project_id = projects.id 
            ORDER BY orders.created_at DESC";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Error preparing statement: " . $conn->error);
    }
} else {
    $sql = "SELECT orders.*, 
                   projects.name as project_name, 
                   projects.price 
            FROM orders 
            JOIN projects ON orders.project_id = projects.id 
            WHERE orders.user_id = ? 
            ORDER BY orders.created_at DESC";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Error preparing statement: " . $conn->error);
    }
    if (!$stmt->bind_param("i", $user_id)) {
        die("Error binding parameters: " . $stmt->error);
    }
}

if (!$stmt->execute()) {
    die("Error executing statement: " . $stmt->error);
}
$orders = $stmt->get_result();

// إضافة تعليمات برمجية للتأكد من حالة المستخدم والطلبات
echo "<!--";
echo "User ID: " . $user_id . "\n";
echo "Is Admin: " . ($is_admin ? "Yes" : "No") . "\n";
echo "Role: " . $_SESSION['role'] . "\n";
echo "Number of orders: " . $orders->num_rows . "\n";
echo "-->";

?>
<?php
require_once 'nav.php';
?>

    <!-- المحتوى الرئيسي -->
    <div class="container mt-5 pt-5">
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php 
                echo $_SESSION['success_message'];
                unset($_SESSION['success_message']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- معلومات المستخدم -->
            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-body text-center">
                        <!-- <img src="https://via.placeholder.com/150" class="rounded-circle mb-3" alt="صورة المستخدم"> -->
                        <h4><?php echo htmlspecialchars($user['name']); ?></h4>
                        <p class="text-muted"><?php echo htmlspecialchars($user['email']); ?></p>
                        <p class="badge bg-<?php echo $is_admin ? 'warning' : 'primary'; ?>">
                            <?php echo $is_admin ? 'مسؤول النظام' : 'مستخدم'; ?>
                        </p>
                        <button class="btn btn-outline-primary mt-2" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                            <i class="fas fa-edit me-2"></i>تعديل الملف الشخصي
                        </button>
                    </div>
                </div>
            </div>

            <!-- قائمة الطلبات -->
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><?php echo $is_admin ? 'جميع الطلبات' : 'طلباتي'; ?></h5>
                    </div>
                    <div class="card-body">
                        <?php if ($orders->num_rows === 0): ?>
                            <div class="text-center text-muted py-5">
                                <i class="fas fa-shopping-cart fa-3x mb-3"></i>
                                <p>لا توجد طلبات حتى الآن</p>
                                <a href="projects.php" class="btn btn-primary">تصفح المشاريع</a>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>رقم الطلب</th>
                                            <?php if ($is_admin): ?>
                                                <th>العميل</th>
                                            <?php endif; ?>
                                            <th>المشروع</th>
                                            <th>السعر</th>
                                            <th>الحالة</th>
                                            <th>تاريخ الطلب</th>
                                            <?php if ($is_admin): ?>
                                                <th>الإجراءات</th>
                                            <?php endif; ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($order = $orders->fetch_assoc()): ?>
                                            <tr>
                                                <td>#<?php echo $order['id']; ?></td>
                                                <?php if ($is_admin): ?>
                                                    <td>
                                                        <div><?php echo htmlspecialchars($order['user_name']); ?></div>
                                                        <small class="text-muted"><?php echo htmlspecialchars($order['user_email']); ?></small>
                                                    </td>
                                                <?php endif; ?>
                                                <td><?php echo htmlspecialchars($order['project_name']); ?></td>
                                                <td><?php echo number_format($order['price'], 2); ?> ريال</td>
                                                <td>
                                                    <?php
                                                    $status_class = [
                                                        'pending' => 'bg-warning',
                                                        'processing' => 'bg-info',
                                                        'completed' => 'bg-success',
                                                        'cancelled' => 'bg-danger'
                                                    ];
                                                    $status_text = [
                                                        'pending' => 'قيد الانتظار',
                                                        'processing' => 'قيد التنفيذ',
                                                        'completed' => 'مكتمل',
                                                        'cancelled' => 'ملغي'
                                                    ];
                                                    ?>
                                                    <span class="badge <?php echo $status_class[$order['status']]; ?>">
                                                        <?php echo $status_text[$order['status']]; ?>
                                                    </span>
                                                </td>
                                                <td><?php echo date('Y/m/d', strtotime($order['created_at'])); ?></td>
                                                <?php if ($is_admin): ?>
                                                    <td>
                                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" 
                                                                data-bs-target="#orderModal<?php echo $order['id']; ?>">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                    </td>
                                                <?php endif; ?>
                                            </tr>

                                            <?php if ($is_admin): ?>
                                                <!-- Modal تفاصيل الطلب -->
                                                <div class="modal fade" id="orderModal<?php echo $order['id']; ?>" tabindex="-1">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">تفاصيل الطلب #<?php echo $order['id']; ?></h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <h6>معلومات العميل</h6>
                                                                    <p>
                                                                        <strong>الاسم:</strong> <?php echo htmlspecialchars($order['user_name']); ?><br>
                                                                        <strong>البريد الإلكتروني:</strong> <?php echo htmlspecialchars($order['user_email']); ?>
                                                                    </p>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <h6>معلومات المشروع</h6>
                                                                    <p>
                                                                        <strong>اسم المشروع:</strong> <?php echo htmlspecialchars($order['project_name']); ?><br>
                                                                        <strong>السعر:</strong> <?php echo number_format($order['price'], 2); ?> ريال
                                                                    </p>
                                                                </div>
                                                                <?php if (!empty($order['notes'])): ?>
                                                                    <div class="mb-3">
                                                                        <h6>ملاحظات إضافية</h6>
                                                                        <p><?php echo nl2br(htmlspecialchars($order['notes'])); ?></p>
                                                                    </div>
                                                                <?php endif; ?>
                                                                <div class="mb-3">
                                                                    <h6>تحديث الحالة</h6>
                                                                    <form action="admin/update_order.php" method="POST">
                                                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                                        <select name="status" class="form-select mb-2">
                                                                            <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>
                                                                                قيد الانتظار
                                                                            </option>
                                                                            <option value="processing" <?php echo $order['status'] === 'processing' ? 'selected' : ''; ?>>
                                                                                قيد التنفيذ
                                                                            </option>
                                                                            <option value="completed" <?php echo $order['status'] === 'completed' ? 'selected' : ''; ?>>
                                                                                مكتمل
                                                                            </option>
                                                                            <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>
                                                                                ملغي
                                                                            </option>
                                                                        </select>
                                                                        <button type="submit" class="btn btn-primary">
                                                                            تحديث الحالة
                                                                        </button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal تعديل الملف الشخصي -->
    <div class="modal fade" id="editProfileModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">تعديل الملف الشخصي</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="update_profile.php" method="POST">
                        <div class="mb-3">
                            <label for="name" class="form-label">الاسم</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?php echo htmlspecialchars($user['name']); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">البريد الإلكتروني</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo htmlspecialchars($user['email']); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="new_password" class="form-label">كلمة المرور الجديدة (اختياري)</label>
                            <input type="password" class="form-control" id="new_password" name="new_password">
                        </div>
                        <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php
require_once 'footer.php';