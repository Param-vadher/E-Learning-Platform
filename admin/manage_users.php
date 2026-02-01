<?php
require_once '../includes/config.php';
require_once '../includes/session.php';
requireAdminLogin();

$page_title = 'Manage Users';
$success_message = '';
$error_message = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $user_id = intval($_GET['delete']);
    $delete_query = "DELETE FROM users WHERE id = $user_id";
    if (mysqli_query($conn, $delete_query)) {
        $success_message = "User deleted successfully!";
    } else {
        $error_message = "Failed to delete user.";
    }
}

// Get all users
$query = "SELECT u.*, COUNT(e.id) as enrollment_count 
          FROM users u 
          LEFT JOIN enrollments e ON u.id = e.user_id 
          GROUP BY u.id 
          ORDER BY u.created_at DESC";
$result = mysqli_query($conn, $query);
?>

<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="bi bi-people"></i> Manage Users</h1>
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

    <div class="card shadow-lg">
        <div class="card-body">
            <div class="mb-3">
                <input type="text" class="form-control table-search" placeholder="Search users...">
            </div>
            
            <?php if (mysqli_num_rows($result) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Enrollments</th>
                                <th>Registered</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($user = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($user['full_name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><?php echo htmlspecialchars($user['phone'] ?: 'N/A'); ?></td>
                                    <td>
                                        <span class="badge bg-primary">
                                            <?php echo $user['enrollment_count']; ?> courses
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                    <td>
                                        <a href="?delete=<?php echo $user['id']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           data-confirm-delete>
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center">
                    <i class="bi bi-info-circle"></i> No users found.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card shadow-lg mt-4">
        <div class="card-body">
            <h5 class="card-title"><i class="bi bi-info-circle"></i> User Management Tips</h5>
            <ul class="mb-0">
                <li>Users can register themselves through the registration page</li>
                <li>Deleting a user will also delete all their enrollments</li>
                <li>Use the search box to quickly find specific users</li>
                <li>Monitor enrollment counts to track user engagement</li>
            </ul>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
