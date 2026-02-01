<?php
require_once '../includes/config.php';
require_once '../includes/session.php';
requireAdminLogin();

$page_title = 'Admin Dashboard';

// Get statistics
$users_query = "SELECT COUNT(*) as total FROM users";
$users_result = mysqli_query($conn, $users_query);
$total_users = mysqli_fetch_assoc($users_result)['total'];

$courses_query = "SELECT COUNT(*) as total FROM courses";
$courses_result = mysqli_query($conn, $courses_query);
$total_courses = mysqli_fetch_assoc($courses_result)['total'];

$enrollments_query = "SELECT COUNT(*) as total FROM enrollments";
$enrollments_result = mysqli_query($conn, $enrollments_query);
$total_enrollments = mysqli_fetch_assoc($enrollments_result)['total'];

$active_enrollments_query = "SELECT COUNT(*) as total FROM enrollments WHERE status = 'active'";
$active_enrollments_result = mysqli_query($conn, $active_enrollments_query);
$active_enrollments = mysqli_fetch_assoc($active_enrollments_result)['total'];

// Get recent enrollments
$recent_query = "SELECT e.*, u.full_name, c.course_name, c.course_code 
                 FROM enrollments e 
                 JOIN users u ON e.user_id = u.id 
                 JOIN courses c ON e.course_id = c.id 
                 ORDER BY e.enrolled_at DESC 
                 LIMIT 10";
$recent_result = mysqli_query($conn, $recent_query);
?>

<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">
                <i class="bi bi-speedometer2"></i> Admin Dashboard
            </h1>
            <p class="lead">Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="dashboard-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-2">Total Users</h6>
                        <h3 class="mb-0"><?php echo $total_users; ?></h3>
                    </div>
                    <i class="bi bi-people"></i>
                </div>
                <div class="mt-3">
                    <a href="manage_users.php" class="text-white text-decoration-none">
                        View All <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="dashboard-card success">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-2">Total Courses</h6>
                        <h3 class="mb-0"><?php echo $total_courses; ?></h3>
                    </div>
                    <i class="bi bi-journal-bookmark"></i>
                </div>
                <div class="mt-3">
                    <a href="manage_courses.php" class="text-white text-decoration-none">
                        Manage <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="dashboard-card warning">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-2">Total Enrollments</h6>
                        <h3 class="mb-0"><?php echo $total_enrollments; ?></h3>
                    </div>
                    <i class="bi bi-clipboard-check"></i>
                </div>
                <div class="mt-3">
                    <a href="manage_enrollments.php" class="text-white text-decoration-none">
                        View All <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="dashboard-card info">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-2">Active Enrollments</h6>
                        <h3 class="mb-0"><?php echo $active_enrollments; ?></h3>
                    </div>
                    <i class="bi bi-play-circle"></i>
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
                            <a href="manage_users.php" class="btn btn-outline-primary w-100">
                                <i class="bi bi-people"></i><br>Manage Users
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="manage_courses.php" class="btn btn-outline-success w-100">
                                <i class="bi bi-journal-bookmark"></i><br>Manage Courses
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="manage_enrollments.php" class="btn btn-outline-warning w-100">
                                <i class="bi bi-clipboard-check"></i><br>Manage Enrollments
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?php echo SITE_URL; ?>index.php" class="btn btn-outline-info w-100">
                                <i class="bi bi-house"></i><br>View Site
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
                                        <th>ID</th>
                                        <th>Student</th>
                                        <th>Course</th>
                                        <th>Enrolled Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($enrollment = mysqli_fetch_assoc($recent_result)): ?>
                                        <tr>
                                            <td><?php echo $enrollment['id']; ?></td>
                                            <td><?php echo htmlspecialchars($enrollment['full_name']); ?></td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($enrollment['course_name']); ?></strong>
                                                <br>
                                                <small class="text-muted"><?php echo htmlspecialchars($enrollment['course_code']); ?></small>
                                            </td>
                                            <td><?php echo date('M d, Y H:i', strtotime($enrollment['enrolled_at'])); ?></td>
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
                            <a href="manage_enrollments.php" class="btn btn-primary">
                                View All Enrollments <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info text-center">
                            <i class="bi bi-info-circle"></i> No enrollments yet.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
