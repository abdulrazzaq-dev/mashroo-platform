<?php
require_once 'php/config.php';


// التحقق من وجود معرف المشروع
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: projects.php');
    exit;
}

$project_id = (int)$_GET['id'];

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
?>
<?php
require_once 'nav.php';
?>

    <!-- تفاصيل المشروع -->
    <div class="container mt-5 pt-5">
        <div class="row">
            <div class="col-md-6">
                <?php if (!empty($project['image'])): ?>
                    <img src="<?php echo htmlspecialchars($project['image']); ?>" 
                         class="img-fluid rounded shadow" 
                         alt="<?php echo htmlspecialchars($project['name']); ?>"
                         onerror='this.src="images\\projects\\<?php echo htmlspecialchars($project['image']); ?>"'>
                <?php else: ?>
                    <img src="images/placeholder.jpg" 
                         class="img-fluid rounded shadow" 
                         alt="<?php echo htmlspecialchars($project['name']); ?>">
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <h1 class="mb-4"><?php echo htmlspecialchars($project['name']); ?></h1>
                <div class="badge bg-primary mb-3"><?php echo htmlspecialchars($project['type']); ?></div>
                <h4 class="text-primary mb-3"><?php echo number_format($project['price'], 2); ?> ريال</h4>
                
                <div class="mb-4">
                    <h5>وصف المشروع</h5>
                    <p><?php echo nl2br(htmlspecialchars($project['description'])); ?></p>
                </div>

                <?php if (!empty($project['features'])): ?>
                <div class="mb-4">
                    <h5>المميزات</h5>
                    <ul class="list-group">
                        <?php foreach(explode(',', $project['features']) as $feature): ?>
                            <li class="list-group-item">
                                <i class="fas fa-check text-success me-2"></i>
                                <?php echo htmlspecialchars(trim($feature)); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <?php if (!empty($project['technologies'])): ?>
                <div class="mb-4">
                    <h5>التقنيات المستخدمة</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach(explode(',', $project['technologies']) as $tech): ?>
                            <span class="badge bg-secondary"><?php echo htmlspecialchars(trim($tech)); ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="row mb-4">
                    <div class="col-6">
                        <h5>مدة التركيب</h5>
                        <p><i class="fas fa-clock me-2"></i><?php echo htmlspecialchars($project['setup_time']); ?></p>
                    </div>
                    <div class="col-6">
                        <h5>فترة الدعم</h5>
                        <p><i class="fas fa-headset me-2"></i><?php echo htmlspecialchars($project['support_period']); ?></p>
                    </div>
                </div>

                <?php if (!empty($project['includes'])): ?>
                <div class="mb-4">
                    <h5>المشروع يشمل</h5>
                    <ul class="list-group">
                        <?php foreach(explode(',', $project['includes']) as $item): ?>
                            <li class="list-group-item">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <?php echo htmlspecialchars(trim($item)); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <div class="mt-4">
                    <a href="order.php?project_id=<?php echo $project['id']; ?>" class="btn btn-primary btn-lg">
                        <i class="fas fa-shopping-cart me-2"></i>
                        طلب المشروع
                    </a>
                </div>
            </div>
        </div>
    </div>

<?php
require_once 'footer.php';
?>
