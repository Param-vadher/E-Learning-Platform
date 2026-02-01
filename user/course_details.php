<?php
require_once '../includes/config.php';
require_once '../includes/session.php';
$page_title = 'Course Details';

// Get course ID
$course_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get course details
$query = "SELECT * FROM courses WHERE id = $course_id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header("Location: view_courses.php");
    exit();
}

$course = mysqli_fetch_assoc($result);

// Check if user is enrolled
$is_enrolled = false;
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $enrollment_check = "SELECT * FROM enrollments WHERE user_id = $user_id AND course_id = $course_id";
    $enrollment_result = mysqli_query($conn, $enrollment_check);
    $is_enrolled = mysqli_num_rows($enrollment_result) > 0;
}

// Get reviews and rating
$reviews_query = "SELECT cr.*, u.full_name 
                  FROM course_reviews cr 
                  JOIN users u ON cr.user_id = u.id 
                  WHERE cr.course_id = $course_id 
                  ORDER BY cr.created_at DESC";
$reviews_result = mysqli_query($conn, $reviews_query);

// Calculate average rating
$rating_query = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews 
                 FROM course_reviews WHERE course_id = $course_id";
$rating_result = mysqli_query($conn, $rating_query);
$rating_data = mysqli_fetch_assoc($rating_result);
$avg_rating = $rating_data['avg_rating'] ? round($rating_data['avg_rating'], 1) : 0;
$total_reviews = $rating_data['total_reviews'];

// Get enrolled students count
$enrolled_query = "SELECT COUNT(*) as enrolled_count FROM enrollments WHERE course_id = $course_id";
$enrolled_result = mysqli_query($conn, $enrolled_query);
$enrolled_data = mysqli_fetch_assoc($enrolled_result);
$enrolled_count = $enrolled_data['enrolled_count'];
?>

<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Course Header -->
            <div class="card mb-4" style="border-radius: 20px; box-shadow: 0 4px 6px rgba(79, 70, 229, 0.1);">
                <img src="<?php echo SITE_URL; ?>assets/img/<?php echo htmlspecialchars($course['image']); ?>" 
                     class="card-img-top" 
                     style="height: 400px; object-fit: cover; border-radius: 20px 20px 0 0;"
                     alt="<?php echo htmlspecialchars($course['course_name']); ?>"
                     onerror="this.src='<?php echo SITE_URL; ?>assets/img/default-course.svg'">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h2 class="mb-2"><?php echo htmlspecialchars($course['course_name']); ?></h2>
                            <div class="mb-2">
                                <span class="badge bg-primary"><?php echo htmlspecialchars($course['course_code']); ?></span>
                                <span class="badge bg-info"><?php echo htmlspecialchars($course['level']); ?></span>
                                <span class="badge bg-secondary"><?php echo htmlspecialchars($course['category']); ?></span>
                            </div>
                        </div>
                        <?php if ($is_enrolled): ?>
                            <span class="badge bg-success" style="font-size: 1rem; padding: 0.5rem 1rem;">
                                <i class="bi bi-check-circle"></i> Enrolled
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-4">
                            <i class="bi bi-star-fill" style="color: #F59E0B;"></i>
                            <strong><?php echo $avg_rating; ?></strong>
                            <small class="text-muted">(<?php echo $total_reviews; ?> reviews)</small>
                        </div>
                        <div class="me-4">
                            <i class="bi bi-people-fill" style="color: #10B981;"></i>
                            <strong><?php echo $enrolled_count; ?></strong>
                            <small class="text-muted">students</small>
                        </div>
                        <div>
                            <i class="bi bi-clock-fill" style="color: #3B82F6;"></i>
                            <strong><?php echo htmlspecialchars($course['duration']); ?></strong>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <h5>Instructor</h5>
                        <p><i class="bi bi-person-circle"></i> <strong><?php echo htmlspecialchars($course['instructor']); ?></strong></p>
                    </div>
                    
                    <div>
                        <h5>Course Description</h5>
                        <p class="text-muted"><?php echo nl2br(htmlspecialchars($course['description'])); ?></p>
                    </div>
                </div>
            </div>
            
            <!-- Reviews Section -->
            <div class="card" style="border-radius: 20px; box-shadow: 0 4px 6px rgba(79, 70, 229, 0.1);">
                <div class="card-body p-4">
                    <h4 class="mb-4">
                        <i class="bi bi-chat-left-text"></i> Student Reviews
                    </h4>
                    
                    <?php if ($total_reviews > 0): ?>
                        <?php while ($review = mysqli_fetch_assoc($reviews_result)): ?>
                            <div class="mb-4 pb-3 border-bottom">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <strong><?php echo htmlspecialchars($review['full_name']); ?></strong>
                                        <div>
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="bi bi-star<?php echo $i <= $review['rating'] ? '-fill' : ''; ?>" 
                                                   style="color: #F59E0B;"></i>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <small class="text-muted">
                                        <?php echo date('M d, Y', strtotime($review['created_at'])); ?>
                                    </small>
                                </div>
                                <p class="mb-0 text-muted"><?php echo nl2br(htmlspecialchars($review['review'])); ?></p>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-chat-left-text" style="font-size: 3rem; opacity: 0.3;"></i>
                            <p class="mt-2">No reviews yet. Be the first to review this course!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="card sticky-top" style="border-radius: 20px; box-shadow: 0 4px 6px rgba(79, 70, 229, 0.1); top: 100px;">
                <div class="card-body p-4">
                    <h3 class="mb-3" style="color: var(--primary-color);">
                        $<?php echo number_format($course['price'], 2); ?>
                    </h3>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($is_enrolled): ?>
                            <a href="my_courses.php" class="btn btn-success w-100 mb-2">
                                <i class="bi bi-play-circle"></i> Continue Learning
                            </a>
                            <a href="add_review.php?course_id=<?php echo $course_id; ?>" class="btn btn-outline-primary w-100">
                                <i class="bi bi-star"></i> Write a Review
                            </a>
                        <?php else: ?>
                            <a href="enroll_course.php?id=<?php echo $course_id; ?>" class="btn btn-primary w-100 mb-2">
                                <i class="bi bi-cart-plus"></i> Enroll Now
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-primary w-100 mb-2">
                            <i class="bi bi-box-arrow-in-right"></i> Login to Enroll
                        </a>
                    <?php endif; ?>
                    
                    <hr>
                    
                    <h6 class="mb-3">Course Includes:</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> Lifetime access</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> Certificate of completion</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> Expert instructor</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> <?php echo htmlspecialchars($course['duration']); ?> of content</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> Mobile friendly</li>
                    </ul>
                    
                    <hr>
                    
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-secondary" onclick="shareCourse()">
                            <i class="bi bi-share"></i> Share Course
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function shareCourse() {
    if (navigator.share) {
        navigator.share({
            title: '<?php echo htmlspecialchars($course['course_name']); ?>',
            text: 'Check out this course on PU Learning!',
            url: window.location.href
        });
    } else {
        alert('Share this course: ' + window.location.href);
    }
}
</script>

<?php include '../includes/footer.php'; ?>
