<?php
require_once '../includes/config.php';
require_once '../includes/session.php';
requireUserLogin();

$page_title = 'Enroll in Course';
$error_message = '';
$success_message = '';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: view_courses.php");
    exit();
}

$course_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Get course details
$course_query = "SELECT * FROM courses WHERE id = $course_id";
$course_result = mysqli_query($conn, $course_query);

if (mysqli_num_rows($course_result) == 0) {
    header("Location: view_courses.php");
    exit();
}

$course = mysqli_fetch_assoc($course_result);

// Check if already enrolled
$check_query = "SELECT * FROM enrollments WHERE user_id = $user_id AND course_id = $course_id";
$check_result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($check_result) > 0) {
    $error_message = "You are already enrolled in this course.";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && empty($error_message)) {
    $enroll_query = "INSERT INTO enrollments (user_id, course_id, status) VALUES ($user_id, $course_id, 'active')";
    
    if (mysqli_query($conn, $enroll_query)) {
        $success_message = "Successfully enrolled in the course!";
    } else {
        $error_message = "Failed to enroll. Please try again.";
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <?php if ($success_message): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle"></i> <?php echo $success_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <div class="text-center">
                    <a href="my_courses.php" class="btn btn-primary btn-lg">
                        <i class="bi bi-collection"></i> View My Courses
                    </a>
                    <a href="view_courses.php" class="btn btn-outline-primary btn-lg">
                        <i class="bi bi-search"></i> Browse More Courses
                    </a>
                </div>
            <?php else: ?>
                <div class="card shadow-lg">
                    <img src="<?php echo SITE_URL; ?>assets/img/<?php echo htmlspecialchars($course['image']); ?>" 
                         class="card-img-top" 
                         alt="<?php echo htmlspecialchars($course['course_name']); ?>"
                         style="height: 300px; object-fit: cover;"
                         onerror="this.src='<?php echo SITE_URL; ?>assets/img/default-course.svg'">
                    <div class="card-body p-4">
                        <span class="badge bg-primary mb-3" style="font-size: 1rem;">
                            <?php echo htmlspecialchars($course['course_code']); ?>
                        </span>
                        <h2 class="card-title mb-4"><?php echo htmlspecialchars($course['course_name']); ?></h2>
                        
                        <?php if ($error_message): ?>
                            <div class="alert alert-warning alert-dismissible fade show">
                                <i class="bi bi-exclamation-triangle"></i> <?php echo $error_message; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mb-4">
                            <h5 class="text-primary"><i class="bi bi-info-circle"></i> Course Description</h5>
                            <p class="text-muted"><?php echo htmlspecialchars($course['description']); ?></p>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-clock text-primary me-2" style="font-size: 1.5rem;"></i>
                                    <div>
                                        <small class="text-muted d-block">Duration</small>
                                        <strong><?php echo htmlspecialchars($course['duration']); ?></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-person text-primary me-2" style="font-size: 1.5rem;"></i>
                                    <div>
                                        <small class="text-muted d-block">Instructor</small>
                                        <strong><?php echo htmlspecialchars($course['instructor']); ?></strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <?php if (empty($error_message)): ?>
                            <form method="POST" action="">
                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle"></i> 
                                    By clicking "Confirm Enrollment", you agree to participate in this course.
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="bi bi-check-circle"></i> Confirm Enrollment
                                    </button>
                                    <a href="view_courses.php" class="btn btn-outline-secondary">
                                        <i class="bi bi-arrow-left"></i> Back to Courses
                                    </a>
                                </div>
                            </form>
                        <?php else: ?>
                            <div class="d-grid gap-2">
                                <a href="my_courses.php" class="btn btn-success btn-lg">
                                    <i class="bi bi-collection"></i> Go to My Courses
                                </a>
                                <a href="view_courses.php" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left"></i> Back to All Courses
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
