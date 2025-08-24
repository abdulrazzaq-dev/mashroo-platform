<?php
require_once '../php/config.php';


// التحقق من صلاحيات المسؤول
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// تحديث حالة الطلب
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];
    
    $sql = "UPDATE orders SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $new_status, $order_id);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "تم تحديث حالة الطلب بنجاح";
    } else {
        $_SESSION['error_message'] = "حدث خطأ أثناء تحديث حالة الطلب";
    }
    
    header('Location: orders.php');
    exit;
}

// جلب جميع الطلبات مع معلومات المستخدم والمشروع
$sql = "SELECT orders.*, 
               users.name as user_name, 
               users.email as user_email,
               projects.name as project_name, 
               projects.price 
        FROM orders 
        JOIN users ON orders.user_id = users.id 
        JOIN projects ON orders.project_id = projects.id 
        ORDER BY orders.created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الطلبات - لوحة التحكم</title>
    <!-- Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <!-- القائمة الجانبية -->
    
       <?php
       require_once 'list.php';
       ?>

        <!-- المحتوى الرئيسي -->
        <div class="main-content p-4">
            <!-- <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>إدارة الطلبات</h2>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary" onclick="window.print()">
                        <i class="fas fa-print me-2"></i>
                        طباعة
                    </button>
                    <button class="btn btn-outline-success" onclick="exportToExcel()">
                        <i class="fas fa-file-excel me-2"></i>
                        تصدير Excel
                    </button>
                </div>
            </div> -->

            <!-- <--?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <--?php 
                    echo $_SESSION['success_message'];
                    unset($_SESSION['success_message']);
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <--?php endif; ?>

            <--?php if (isset($_SESSION['error_message'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <--?php 
                    echo $_SESSION['error_message'];
                    unset($_SESSION['error_message']);
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <--?php endif; ?> -->

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>رقم الطلب</th>
                                    <th>المستخدم</th>
                                    <th>المشروع</th>
                                    <th>السعر</th>
                                    <th>الحالة</th>
                                    <th>تاريخ الطلب</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($order = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td>#<?php echo $order['id']; ?></td>
                                        <td>
                                            <div><?php echo htmlspecialchars($order['user_name']); ?></div>
                                            <small class="text-muted"><?php echo htmlspecialchars($order['user_email']); ?></small>
                                        </td>
                                        <td><?php echo htmlspecialchars($order['project_name']); ?></td>
                                        <td><?php echo number_format($order['price'], 2); ?> ريال</td>
                                        <td>
                                            <form method="POST" class="status-form">
                                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                <input type="hidden" name="update_status" value="1">
                                                <select name="status" class="form-select form-select-sm status-select" 
                                                        onchange="this.form.submit()">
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
                                            </form>
                                        </td>
                                        <td><?php echo date('Y/m/d', strtotime($order['created_at'])); ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" 
                                                    data-bs-target="#orderModal<?php echo $order['id']; ?>">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>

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
                                                        <h6>معلومات المستخدم</h6>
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
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script>

        // تحديث تلقائي للحالة
        document.querySelectorAll('.status-select').forEach(select => {
            select.addEventListener('change', function() {
                this.closest('form').submit();
            });
        });
    </script>
</body>
</html>
