<?php
require_once '../includes/config.php';
require_once '../includes/session.php';
requireAdminLogin();

$page_title = 'Manage Enrollments';
$success_message = '';
$error_message = '';

// Handle status update
if (isset($_GET['action']) && isset($_GET['id'])) {
    $enrollment_id = intval($_GET['id']);
    $action = $_GET['action'];
    
    $allowed_statuses = ['active', 'completed', 'dropped'];
    if (in_array($action, $allowed_statuses)) {
        $update_query = "UPDATE enrollments SET status = '$action' WHERE id = $enrollment_id";
        if (mysqli_query($conn, $update_query)) {
            $success_message = "Enrollment status updated successfully!";
        } else {
            $error_message = "Failed to update enrollment status.";
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $enrollment_id = intval($_GET['delete']);
    $delete_query = "DELETE FROM enrollments WHERE id = $enrollment_id";
    if (mysqli_query($conn, $delete_query)) {
        $success_message = "Enrollment deleted successfully!";
    } else {
        $error_message = "Failed to delete enrollment.";
    }
}

// Get filter
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';

// Build query
$query = "SELECT e.*, u.full_name, u.email, c.course_name, c.course_code 
          FROM enrollments e 
          JOIN users u ON e.user_id = u.id 
          JOIN courses c ON e.course_id = c.id";

if ($status_filter != 'all') {
    $query .= " WHERE e.status = '$status_filter'";
}

$query .= " ORDER BY e.enrolled_at DESC";
$result = mysqli_query($conn, $query);

// Get statistics
$stats_query = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status = 'dropped' THEN 1 ELSE 0 END) as dropped
                FROM enrollments";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);
?>

<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="bi bi-clipboard-check"></i> Manage Enrollments</h1>
        <a href="dashboard.php" class="btn btn-outline-primary">
            <i class="bi bi-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <?php if ($success_message): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle"></i> <?php echo $success_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($error_message): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle"></i> <?php echo $error_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h3><?php echo $stats['total']; ?></h3>
                    <p class="mb-0">Total Enrollments</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h3><?php echo $stats['active']; ?></h3>
                    <p class="mb-0">Active</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h3><?php echo $stats['completed']; ?></h3>
                    <p class="mb-0">Completed</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <h3><?php echo $stats['dropped']; ?></h3>
                    <p class="mb-0">Dropped</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Enrollments List -->
    <div class="card shadow-lg">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="card-title mb-0">All Enrollments</h4>
                <div class="btn-group">
                    <a href="?status=all" class="btn btn-sm <?php echo $status_filter == 'all' ? 'btn-primary' : 'btn-outline-primary'; ?>">
                        All
                    </a>
                    <a href="?status=active" class="btn btn-sm <?php echo $status_filter == 'active' ? 'btn-success' : 'btn-outline-success'; ?>">
                        Active
                    </a>
                    <a href="?status=completed" class="btn btn-sm <?php echo $status_filter == 'completed' ? 'btn-info' : 'btn-outline-info'; ?>">
                        Completed
                    </a>
                    <a href="?status=dropped" class="btn btn-sm <?php echo $status_filter == 'dropped' ? 'btn-danger' : 'btn-outline-danger'; ?>">
                        Dropped
                    </a>
                </div>
            </div>
            
            <div class="mb-3">
                <input type="text" class="form-control table-search" placeholder="Search enrollments...">
            </div>
            
            <?php if (mysqli_num_rows($result) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Enrolled Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($enrollment = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?php echo $enrollment['id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($enrollment['full_name']); ?></strong>
                                        <br>
                                        <small class="text-muted"><?php echo htmlspecialchars($enrollment['email']); ?></small>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($enrollment['course_name']); ?></strong>
                                        <br>
                                        <small class="text-muted"><?php echo htmlspecialchars($enrollment['course_code']); ?></small>
                                    </td>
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
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <?php if ($enrollment['status'] != 'active'): ?>
                                                <a href="?action=active&id=<?php echo $enrollment['id']; ?>" 
                                                   class="btn btn-success" 
                                                   title="Mark as Active">
                                                    <i class="bi bi-play"></i>
                                                </a>
                                            <?php endif; ?>
                                            <?php if ($enrollment['status'] != 'completed'): ?>
                                                <a href="?action=completed&id=<?php echo $enrollment['id']; ?>" 
                                                   class="btn btn-info" 
                                                   title="Mark as Completed">
                                                    <i class="bi bi-check"></i>
                                                </a>
                                            <?php endif; ?>
                                            <?php if ($enrollment['status'] != 'dropped'): ?>
                                                <a href="?action=dropped&id=<?php echo $enrollment['id']; ?>" 
                                                   class="btn btn-warning" 
                                                   title="Mark as Dropped">
                                                    <i class="bi bi-x"></i>
                                                </a>
                                            <?php endif; ?>
                                            <a href="?delete=<?php echo $enrollment['id']; ?>" 
                                               class="btn btn-danger" 
                                               data-confirm-delete
                                               title="Delete Enrollment">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center">
                    <i class="bi bi-info-circle"></i> No enrollments found
                    <?php echo $status_filter != 'all' ? "with status: " . ucfirst($status_filter) : ''; ?>.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card shadow-lg mt-4">
        <div class="card-body">
            <h5 class="card-title"><i class="bi bi-info-circle"></i> Enrollment Management Guide</h5>
            <ul class="mb-0">
                <li><strong>Active:</strong> Student is currently enrolled and learning</li>
                <li><strong>Completed:</strong> Student has finished the course</li>
                <li><strong>Dropped:</strong> Student has withdrawn from the course</li>
                <li>Use filters to view specific enrollment statuses</li>
                <li>Update enrollment status using the action buttons</li>
            </ul>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
