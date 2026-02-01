<?php
require_once '../includes/config.php';
require_once '../includes/session.php';
requireUserLogin();

$page_title = 'All Courses';

// Get all courses
$query = "SELECT * FROM courses ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

// Get user's enrolled courses
$user_id = $_SESSION['user_id'];
$enrolled_query = "SELECT course_id FROM enrollments WHERE user_id = $user_id";
$enrolled_result = mysqli_query($conn, $enrolled_query);
$enrolled_courses = array();
while ($row = mysqli_fetch_assoc($enrolled_result)) {
    $enrolled_courses[] = $row['course_id'];
}
?>

<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <div class="section-title">
        <h1><i class="bi bi-journal-bookmark"></i> Available Courses</h1>
        <p class="text-muted">Explore and enroll in courses that interest you</p>
    </div>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="row">
            <?php while ($course = mysqli_fetch_assoc($result)): ?>
                <?php $is_enrolled = in_array($course['id'], $enrolled_courses); ?>
                <div class="col-md-4 mb-4">
                    <div class="card course-card h-100">
                        <img src="<?php echo SITE_URL; ?>assets/img/<?php echo htmlspecialchars($course['image']); ?>" 
                             class="card-img-top" 
                             alt="<?php echo htmlspecialchars($course['course_name']); ?>"
                             onerror="this.src='<?php echo SITE_URL; ?>assets/img/default-course.svg'">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-primary">
                                    <?php echo htmlspecialchars($course['course_code']); ?>
                                </span>
                                <?php if ($is_enrolled): ?>
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle"></i> Enrolled
                                    </span>
                                <?php endif; ?>
                            </div>
                            <h5 class="card-title"><?php echo htmlspecialchars($course['course_name']); ?></h5>
                            <p class="card-text text-muted flex-grow-1">
                                <?php echo substr(htmlspecialchars($course['description']), 0, 100) . '...'; ?>
                            </p>
                            <div class="mb-3">
                                <small class="text-muted d-block">
                                    <i class="bi bi-clock"></i> <?php echo htmlspecialchars($course['duration']); ?>
                                </small>
                                <small class="text-muted d-block">
                                    <i class="bi bi-person"></i> <?php echo htmlspecialchars($course['instructor']); ?>
                                </small>
                            </div>
                            <div class="d-grid gap-2">
                                <a href="course_details.php?id=<?php echo $course['id']; ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-eye"></i> View Details
                                </a>
                                <?php if ($is_enrolled): ?>
                                    <a href="my_courses.php" class="btn btn-success btn-sm">
                                        <i class="bi bi-collection"></i> Go to My Courses
                                    </a>
                                <?php else: ?>
                                    <a href="enroll_course.php?id=<?php echo $course['id']; ?>" class="btn btn-primary btn-sm">
                                        <i class="bi bi-plus-circle"></i> Enroll Now
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">
            <i class="bi bi-info-circle"></i> No courses available at the moment. Please check back later.
        </div>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="dashboard.php" class="btn btn-outline-primary">
            <i class="bi bi-arrow-left"></i> Back to Dashboard
        </a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
