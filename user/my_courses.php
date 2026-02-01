<?php
require_once '../includes/config.php';
require_once '../includes/session.php';
requireUserLogin();

$page_title = 'My Courses';
$user_id = $_SESSION['user_id'];

// Handle status update
if (isset($_GET['action']) && isset($_GET['enrollment_id'])) {
    $enrollment_id = intval($_GET['enrollment_id']);
    $action = $_GET['action'];
    
    if ($action == 'drop') {
        $update_query = "UPDATE enrollments SET status = 'dropped' WHERE id = $enrollment_id AND user_id = $user_id";
        mysqli_query($conn, $update_query);
        header("Location: my_courses.php?msg=dropped");
        exit();
    } elseif ($action == 'complete') {
        $update_query = "UPDATE enrollments SET status = 'completed' WHERE id = $enrollment_id AND user_id = $user_id";
        mysqli_query($conn, $update_query);
        header("Location: my_courses.php?msg=completed");
        exit();
    }
}

// Get user's enrolled courses
$query = "SELECT e.*, c.course_name, c.course_code, c.description, c.duration, c.instructor, c.image 
          FROM enrollments e 
          JOIN courses c ON e.course_id = c.id 
          WHERE e.user_id = $user_id 
          ORDER BY e.enrolled_at DESC";
$result = mysqli_query($conn, $query);
?>

<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <div class="section-title">
        <h1><i class="bi bi-collection"></i> My Enrolled Courses</h1>
        <p class="text-muted">Manage your learning journey</p>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] == 'dropped'): ?>
            <div class="alert alert-warning alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle"></i> Course has been dropped.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php elseif ($_GET['msg'] == 'completed'): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle"></i> Course marked as completed!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <!-- Filter Tabs -->
        <ul class="nav nav-pills mb-4 justify-content-center">
            <li class="nav-item">
                <a class="nav-link active" data-filter="all" href="#">All Courses</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-filter="active" href="#">Active</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-filter="completed" href="#">Completed</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-filter="dropped" href="#">Dropped</a>
            </li>
        </ul>

        <div class="row" id="courses-container">
            <?php while ($enrollment = mysqli_fetch_assoc($result)): ?>
                <div class="col-md-6 mb-4 course-item" data-status="<?php echo $enrollment['status']; ?>">
                    <div class="card h-100 shadow">
                        <div class="row g-0 h-100">
                            <div class="col-md-4">
                                <img src="<?php echo SITE_URL; ?>assets/img/<?php echo htmlspecialchars($enrollment['image']); ?>" 
                                     class="img-fluid h-100" 
                                     style="object-fit: cover;"
                                     alt="<?php echo htmlspecialchars($enrollment['course_name']); ?>"
                                     onerror="this.src='<?php echo SITE_URL; ?>assets/img/default-course.svg'">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body d-flex flex-column h-100">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge bg-primary">
                                            <?php echo htmlspecialchars($enrollment['course_code']); ?>
                                        </span>
                                        <?php
                                        $badge_class = 'bg-secondary';
                                        if ($enrollment['status'] == 'active') $badge_class = 'bg-success';
                                        elseif ($enrollment['status'] == 'completed') $badge_class = 'bg-info';
                                        elseif ($enrollment['status'] == 'dropped') $badge_class = 'bg-danger';
                                        ?>
                                        <span class="badge <?php echo $badge_class; ?>">
                                            <?php echo ucfirst($enrollment['status']); ?>
                                        </span>
                                    </div>
                                    <h5 class="card-title"><?php echo htmlspecialchars($enrollment['course_name']); ?></h5>
                                    <p class="card-text text-muted small flex-grow-1">
                                        <?php echo substr(htmlspecialchars($enrollment['description']), 0, 80) . '...'; ?>
                                    </p>
                                    <div class="mb-2">
                                        <small class="text-muted d-block">
                                            <i class="bi bi-clock"></i> <?php echo htmlspecialchars($enrollment['duration']); ?>
                                        </small>
                                        <small class="text-muted d-block">
                                            <i class="bi bi-person"></i> <?php echo htmlspecialchars($enrollment['instructor']); ?>
                                        </small>
                                        <small class="text-muted d-block">
                                            <i class="bi bi-calendar"></i> Enrolled: <?php echo date('M d, Y', strtotime($enrollment['enrolled_at'])); ?>
                                        </small>
                                    </div>
                                    
                                    <?php if ($enrollment['status'] == 'active'): ?>
                                        <div class="btn-group btn-group-sm">
                                            <a href="?action=complete&enrollment_id=<?php echo $enrollment['id']; ?>" 
                                               class="btn btn-success"
                                               onclick="return confirm('Mark this course as completed?')">
                                                <i class="bi bi-check"></i> Complete
                                            </a>
                                            <a href="?action=drop&enrollment_id=<?php echo $enrollment['id']; ?>" 
                                               class="btn btn-danger" data-confirm-delete>
                                                <i class="bi bi-x"></i> Drop
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="card shadow-lg">
            <div class="card-body text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
                <h4 class="mt-3">No Courses Yet</h4>
                <p class="text-muted">You haven't enrolled in any courses yet. Start exploring!</p>
                <a href="view_courses.php" class="btn btn-primary btn-lg mt-3">
                    <i class="bi bi-search"></i> Browse Courses
                </a>
            </div>
        </div>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="dashboard.php" class="btn btn-outline-primary me-2">
            <i class="bi bi-arrow-left"></i> Back to Dashboard
        </a>
        <a href="view_courses.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Enroll in More Courses
        </a>
    </div>
</div>

<script>
// Course filtering
document.addEventListener('DOMContentLoaded', function() {
    const filterLinks = document.querySelectorAll('.nav-pills .nav-link');
    const courseItems = document.querySelectorAll('.course-item');
    
    filterLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Update active link
            filterLinks.forEach(l => l.classList.remove('active'));
            this.classList.add('active');
            
            // Get filter value
            const filter = this.getAttribute('data-filter');
            
            // Show/hide courses
            courseItems.forEach(item => {
                if (filter === 'all' || item.getAttribute('data-status') === filter) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
});
</script>

<?php include '../includes/footer.php'; ?>
