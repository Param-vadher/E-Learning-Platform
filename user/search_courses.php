<?php
require_once '../includes/config.php';
require_once '../includes/session.php';
$page_title = 'Search Courses';

// Get search parameters
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';
$category = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : '';
$level = isset($_GET['level']) ? mysqli_real_escape_string($conn, $_GET['level']) : '';
$sort = isset($_GET['sort']) ? mysqli_real_escape_string($conn, $_GET['sort']) : 'latest';

// Build query
$query = "SELECT * FROM courses WHERE 1=1";

if (!empty($search)) {
    $query .= " AND (course_name LIKE '%$search%' OR description LIKE '%$search%' OR instructor LIKE '%$search%')";
}

if (!empty($category)) {
    $query .= " AND category = '$category'";
}

if (!empty($level)) {
    $query .= " AND level = '$level'";
}

// Sorting
switch($sort) {
    case 'name':
        $query .= " ORDER BY course_name ASC";
        break;
    case 'price_low':
        $query .= " ORDER BY price ASC";
        break;
    case 'price_high':
        $query .= " ORDER BY price DESC";
        break;
    default:
        $query .= " ORDER BY created_at DESC";
}

$result = mysqli_query($conn, $query);

// Get all categories for filter
$categories_query = "SELECT DISTINCT category FROM courses ORDER BY category";
$categories_result = mysqli_query($conn, $categories_query);
?>

<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <h2 class="mb-4"><i class="bi bi-search"></i> Search & Filter Courses</h2>
    
    <!-- Search and Filter Form -->
    <div class="card mb-4" style="border-radius: 20px; box-shadow: 0 4px 6px rgba(79, 70, 229, 0.1);">
        <div class="card-body p-4">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Search</label>
                    <input type="text" class="form-control" name="search" 
                           placeholder="Course name, instructor..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
                
                <div class="col-md-3">
                    <label class="form-label fw-bold">Category</label>
                    <select class="form-select" name="category">
                        <option value="">All Categories</option>
                        <?php while($cat = mysqli_fetch_assoc($categories_result)): ?>
                            <option value="<?php echo htmlspecialchars($cat['category']); ?>"
                                    <?php echo $category == $cat['category'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['category']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label fw-bold">Level</label>
                    <select class="form-select" name="level">
                        <option value="">All Levels</option>
                        <option value="Beginner" <?php echo $level == 'Beginner' ? 'selected' : ''; ?>>Beginner</option>
                        <option value="Intermediate" <?php echo $level == 'Intermediate' ? 'selected' : ''; ?>>Intermediate</option>
                        <option value="Advanced" <?php echo $level == 'Advanced' ? 'selected' : ''; ?>>Advanced</option>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label fw-bold">Sort By</label>
                    <select class="form-select" name="sort">
                        <option value="latest" <?php echo $sort == 'latest' ? 'selected' : ''; ?>>Latest</option>
                        <option value="name" <?php echo $sort == 'name' ? 'selected' : ''; ?>>Name</option>
                        <option value="price_low" <?php echo $sort == 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                        <option value="price_high" <?php echo $sort == 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                    </select>
                </div>
                
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Results -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">
            <?php 
            $count = mysqli_num_rows($result);
            echo $count . ' Course' . ($count != 1 ? 's' : '') . ' Found';
            ?>
        </h5>
        <?php if(!empty($search) || !empty($category) || !empty($level)): ?>
            <a href="search_courses.php" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-x-circle"></i> Clear Filters
            </a>
        <?php endif; ?>
    </div>
    
    <div class="row">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($course = mysqli_fetch_assoc($result)): ?>
                <div class="col-md-4 mb-4">
                    <div class="card course-card h-100">
                        <img src="<?php echo SITE_URL; ?>assets/img/<?php echo htmlspecialchars($course['image']); ?>" 
                             class="card-img-top" 
                             alt="<?php echo htmlspecialchars($course['course_name']); ?>"
                             onerror="this.src='<?php echo SITE_URL; ?>assets/img/default-course.svg'">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="badge bg-primary">
                                    <?php echo htmlspecialchars($course['course_code']); ?>
                                </span>
                                <span class="badge bg-info">
                                    <?php echo htmlspecialchars($course['level']); ?>
                                </span>
                            </div>
                            <h5 class="card-title"><?php echo htmlspecialchars($course['course_name']); ?></h5>
                            <p class="card-text text-muted flex-grow-1">
                                <?php echo substr(htmlspecialchars($course['description']), 0, 100) . '...'; ?>
                            </p>
                            <div class="mb-3">
                                <small class="text-muted">
                                    <i class="bi bi-clock"></i> <?php echo htmlspecialchars($course['duration']); ?>
                                </small><br>
                                <small class="text-muted">
                                    <i class="bi bi-person"></i> <?php echo htmlspecialchars($course['instructor']); ?>
                                </small><br>
                                <small class="text-muted">
                                    <i class="bi bi-tag"></i> <?php echo htmlspecialchars($course['category']); ?>
                                </small>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0" style="color: var(--primary-color);">
                                    $<?php echo number_format($course['price'], 2); ?>
                                </h5>
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <a href="enroll_course.php?id=<?php echo $course['id']; ?>" class="btn btn-primary btn-sm">
                                        Enroll Now
                                    </a>
                                <?php else: ?>
                                    <a href="login.php" class="btn btn-primary btn-sm">
                                        Login to Enroll
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="bi bi-info-circle"></i> No courses found matching your criteria. Try adjusting your filters.
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
