<?php
require_once 'php/config.php';


// التحقق من وجود الاتصال بقاعدة البيانات
if (!isset($conn)) {
    die("خطأ: لم يتم العثور على اتصال بقاعدة البيانات");
}

try {
    // التحقق من وجود جدول المشاريع
    $check_table = "SHOW TABLES LIKE 'projects'";
    $table_exists = mysqli_query($conn, $check_table);
    
    if (!$table_exists || mysqli_num_rows($table_exists) == 0) {
        throw new Exception("خطأ: جدول المشاريع غير موجود");
    }
    
    // التحقق من وجود عمود category
    $check_column = "SHOW COLUMNS FROM projects LIKE 'category'";
    $column_exists = mysqli_query($conn, $check_column);
    
    if (!$column_exists || mysqli_num_rows($column_exists) == 0) {
        throw new Exception("خطأ: عمود التصنيف غير موجود في جدول المشاريع");
    }
    
    // استعلام لجلب التصنيفات الفريدة
    $sql = "SELECT DISTINCT category FROM projects WHERE category IS NOT NULL AND category != ''";
    $result = mysqli_query($conn, $sql);
    
    if (!$result) {
        throw new Exception("خطأ في استعلام التصنيفات: " . mysqli_error($conn));
    }
    
    $categories = [];
    while ($row = mysqli_fetch_assoc($result)) {
        if (!empty($row['category'])) {
            $categories[] = $row['category'];
        }
    }

    // استعلام لجلب جميع المشاريع مع الفلتر
    $category_filter = isset($_GET['category']) ? $_GET['category'] : '';
    $search_query = isset($_GET['search']) ? $_GET['search'] : '';
    // تحقق من وجود قيمة قبل الطباعة
    // if (!empty($category_filter) && $category_filter !== 'all') {
    //     echo "Selected Category: " . htmlspecialchars($category_filter); // تحقق من الفئة المحددة
    // }

    if ($category_filter && $category_filter !== 'all') {
        $stmt = $conn->prepare("SELECT * FROM projects WHERE category = ? AND name LIKE ? ORDER BY created_at DESC");
        $search_param = "%" . $search_query . "%"; // إضافة النسبة المئوية للبحث
        $stmt->bind_param("ss", $category_filter, $search_param);
    } else {
        $stmt = $conn->prepare("SELECT * FROM projects WHERE name LIKE ? ORDER BY created_at DESC");
        $search_param = "%" . $search_query . "%"; // إضافة النسبة المئوية للبحث
        $stmt->bind_param("s", $search_param);
    }

    // تنفيذ الاستعلام
    if (!$stmt->execute()) {
        throw new Exception("خطأ في تنفيذ الاستعلام: " . $stmt->error);
    }

    $result = $stmt->get_result();
    
    if (!$result) {
        throw new Exception("خطأ في استعلام قاعدة البيانات: " . mysqli_error($conn));
    }
    
    $projects = [];
    while ($row = $result->fetch_assoc()) {
        $projects[] = $row;
    }
} catch (Exception $e) {
    die("حدث خطأ: " . $e->getMessage());
}
?>

<?php require_once 'nav.php'; ?>

<!-- قسم العنوان -->
<section class="page-header bg-light py-5 mt-5">
    <div class="container">
        <h1 class="text-center mb-4">المشاريع الجاهزة</h1>
        <p class="text-center text-muted">اختر من مجموعتنا المتنوعة من المشاريع الجاهزة للتنفيذ الفوري</p>
        
        <!-- فلتر المشاريع -->
        <div class="row justify-content-center mt-4">
            <div class="col-md-8">
            <form method="GET" action="">
    <div class="input-group">
        <input type="text" name="search" id="searchInput" class="form-control" placeholder="ابحث عن مشروع...">
        <select name="category" id="categoryFilter" class="form-select" style="max-width: 200px;" onchange="this.form.submit();">
            <option value="all">جميع التصنيفات</option>
            <?php foreach($categories as $category): ?>
                <option value="<?php echo htmlspecialchars($category); ?>" <?php echo ($category == $category_filter) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($category); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary">بحث</button>
    </div>
</form>
            </div>
        </div>
    </div>
</section>

<!-- قسم عرض المشاريع -->
<section class="projects-section py-5">
    <div class="container">
        <?php if (empty($projects)): ?>
            <div class="alert alert-info text-center">
                لا توجد مشاريع متاحة حالياً
            </div>
        <?php else: ?>
            <div class="row g-4" id="projectsGrid">
                <?php foreach($projects as $project): ?>
                    <div class="col-md-4 mb-4 project-item" data-category="<?php echo htmlspecialchars($project['category']); ?>">
                        <div class="card h-100 project-card shadow-sm">
                            <?php if (!empty($project['image'])): ?>
                                <img src="images/projects/<?php echo htmlspecialchars($project['image']); ?>" 
                                     class="card-img-top" 
                                     alt="<?php echo htmlspecialchars($project['name']); ?>"
                                     style="height: 200px; object-fit: cover;">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/200x60/007bff/ffffff?text=منصة+مشروعك" 
                                     class="card-img-top" 
                                     alt="<?php echo htmlspecialchars($project['name']); ?>">
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($project['name']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars($project['description']); ?></p>
                                
                                <?php if (!empty($project['features'])): ?>
                                    <div class="features mb-3">
                                        <?php 
                                        $features = json_decode($project['features'], true);
                                        if($features && is_array($features)): 
                                            foreach(array_slice($features, 0, 3) as $feature): 
                                        ?>
                                            <span class="badge bg-light text-dark mb-1">
                                                <i class="fas fa-check text-success"></i>
                                                <?php echo htmlspecialchars($feature); ?>
                                            </span>
                                        <?php 
                                            endforeach; 
                                        endif; 
                                        ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($project['technologies'])): ?>
                                    <div class="technologies mt-2">
                                        <?php 
                                        $technologies = json_decode($project['technologies'], true);
                                        if($technologies && is_array($technologies)):
                                            foreach($technologies as $tech): 
                                        ?>
                                            <span class="badge bg-primary">
                                                <?php echo htmlspecialchars($tech); ?>
                                            </span>
                                        <?php 
                                            endforeach; 
                                        endif; 
                                        ?>
                                    </div>
                                <?php endif; ?>
                                <a href="project-details.php?id=<?php echo $project['id']; ?>" class="btn btn-primary">
                                    عرض التفاصيل
                                </a>
                            </div>
                            <div class="card-footer bg-white">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="price"><?php echo number_format($project['price'], 2); ?> ريال</span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'footer.php'; ?>