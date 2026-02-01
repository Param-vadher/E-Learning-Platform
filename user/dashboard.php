<?php
require_once '../includes/config.php';
require_once '../includes/session.php';
requireUserLogin();

$page_title = 'User Dashboard';

// Get user statistics
$user_id = $_SESSION['user_id'];

$enrolled_query = "SELECT COUNT(*) as total FROM enrollments WHERE user_id = $user_id";
$enrolled_result = mysqli_query($conn, $enrolled_query);
$enrolled_count = mysqli_fetch_assoc($enrolled_result)['total'];

$active_query = "SELECT COUNT(*) as total FROM enrollments WHERE user_id = $user_id AND status = 'active'";
$active_result = mysqli_query($conn, $active_query);
$active_count = mysqli_fetch_assoc($active_result)['total'];

$completed_query = "SELECT COUNT(*) as total FROM enrollments WHERE user_id = $user_id AND status = 'completed'";
$completed_result = mysqli_query($conn, $completed_query);
$completed_count = mysqli_fetch_assoc($completed_result)['total'];

// Get recent enrollments
$recent_query = "SELECT e.*, c.course_name, c.course_code, c.instructor, c.image 
                 FROM enrollments e 
                 JOIN courses c ON e.course_id = c.id 
                 WHERE e.user_id = $user_id 
                 ORDER BY e.enrolled_at DESC 
                 LIMIT 5";
$recent_result = mysqli_query($conn, $recent_query);
?>

<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">
                <i class="bi bi-speedometer2"></i> Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!
            </h1>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="dashboard-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-2">Total Enrolled</h6>
                        <h3 class="mb-0"><?php echo $enrolled_count; ?></h3>
                    </div>
                    <i class="bi bi-journal-bookmark"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="dashboard-card success">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-2">Active Courses</h6>
                        <h3 class="mb-0"><?php echo $active_count; ?></h3>
                    </div>
                    <i class="bi bi-play-circle"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="dashboard-card warning">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-2">Completed</h6>
                        <h3 class="mb-0"><?php echo $completed_count; ?></h3>
                    </div>
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-lg">
                <div class="card-body">
                    <h4 class="card-title mb-4"><i class="bi bi-lightning"></i> Quick Actions</h4>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="view_courses.php" class="btn btn-outline-primary w-100">
                                <i class="bi bi-search"></i><br>Browse Courses
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="my_courses.php" class="btn btn-outline-success w-100">
                                <i class="bi bi-collection"></i><br>My Courses
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?php echo SITE_URL; ?>about.php" class="btn btn-outline-info w-100">
                                <i class="bi bi-info-circle"></i><br>About Us
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?php echo SITE_URL; ?>contact.php" class="btn btn-outline-warning w-100">
                                <i class="bi bi-envelope"></i><br>Contact Support
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Enrollments -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg">
                <div class="card-body">
                    <h4 class="card-title mb-4"><i class="bi bi-clock-history"></i> Recent Enrollments</h4>
                    
                    <?php if (mysqli_num_rows($recent_result) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Course</th>
                                        <th>Code</th>
                                        <th>Instructor</th>
                                        <th>Enrolled Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($enrollment = mysqli_fetch_assoc($recent_result)): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($enrollment['course_name']); ?></strong>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary">
                                                    <?php echo htmlspecialchars($enrollment['course_code']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($enrollment['instructor']); ?></td>
                                            <td><?php echo date('M d, Y', strtotime($enrollment['enrolled_at'])); ?></td>
                                            <td>
                                                <?php
                                                $badge_class = 'bg-secondary';
                                                if ($enrollment['status'] == 'active') $badge_class = 'bg-success';
                                                elseif ($enrollment['status'] == 'completed') $badge_class = 'bg-info';
                                                elseif ($enrollment['status'] == 'dropped') $badge_class = 'bg-danger';
                                                ?>
                                                <span class="badge <?php echo $badge_class; ?>">
                                                    <?php echo ucfirst($enrollment['status']); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center mt-3">
                            <a href="my_courses.php" class="btn btn-primary">
                                View All Courses <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info text-center">
                            <i class="bi bi-info-circle"></i> You haven't enrolled in any courses yet.
                            <a href="view_courses.php" class="alert-link">Browse courses now!</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
