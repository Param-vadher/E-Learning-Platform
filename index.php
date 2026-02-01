<?php
require_once 'includes/config.php';
require_once 'includes/session.php';
$page_title = 'Home';

// Get featured courses
$query = "SELECT * FROM courses ORDER BY created_at DESC LIMIT 6";
$result = mysqli_query($conn, $query);
?>

<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container text-center">
        <h1 class="display-3 fw-bold">Welcome to PU Learning</h1>
        <p class="lead">Unlock your potential with our diverse range of online courses</p>
        <p class="mb-4">Learn at your own pace, anytime, anywhere</p>
        <div class="mt-4">
            <?php if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])): ?>
                <a href="user/register.php" class="btn btn-light btn-lg">Get Started</a>
                <a href="user/login.php" class="btn btn-outline-light btn-lg">Sign In</a>
            <?php else: ?>
                <a href="<?php echo isset($_SESSION['user_id']) ? 'user/view_courses.php' : 'admin/dashboard.php'; ?>" class="btn btn-light btn-lg">
                    Explore Courses
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <div class="section-title">
            <h2>Why Choose PU Learning?</h2>
            <p class="text-muted">Discover the benefits of learning with us</p>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="feature-box">
                    <i class="bi bi-clock-history"></i>
                    <h4>Learn at Your Pace</h4>
                    <p class="text-muted">Access course materials anytime and study at your convenience</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-box">
                    <i class="bi bi-people"></i>
                    <h4>Expert Instructors</h4>
                    <p class="text-muted">Learn from industry professionals and experienced educators</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-box">
                    <i class="bi bi-award"></i>
                    <h4>Certification</h4>
                    <p class="text-muted">Earn certificates upon successful completion of courses</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-box">
                    <i class="bi bi-laptop"></i>
                    <h4>Interactive Learning</h4>
                    <p class="text-muted">Engage with multimedia content and hands-on projects</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-box">
                    <i class="bi bi-chat-dots"></i>
                    <h4>Community Support</h4>
                    <p class="text-muted">Connect with fellow learners and instructors</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-box">
                    <i class="bi bi-phone"></i>
                    <h4>Mobile Friendly</h4>
                    <p class="text-muted">Access courses on any device, anywhere</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Courses Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="section-title">
            <h2>Featured Courses</h2>
            <p class="text-muted">Explore our most popular courses</p>
        </div>
        <div class="row">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($course = mysqli_fetch_assoc($result)): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card course-card h-100">
                            <img src="assets/img/<?php echo htmlspecialchars($course['image']); ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo htmlspecialchars($course['course_name']); ?>"
                                 onerror="this.src='assets/img/default-course.svg'">
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-primary mb-2 align-self-start">
                                    <?php echo htmlspecialchars($course['course_code']); ?>
                                </span>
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
                                    </small>
                                </div>
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <a href="user/enroll_course.php?id=<?php echo $course['id']; ?>" class="btn btn-primary">
                                        Enroll Now
                                    </a>
                                <?php else: ?>
                                    <a href="user/login.php" class="btn btn-primary">
                                        Login to Enroll
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="bi bi-info-circle"></i> No courses available at the moment.
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="text-center mt-4">
                <a href="<?php echo isset($_SESSION['user_id']) ? 'user/view_courses.php' : 'user/login.php'; ?>" 
                   class="btn btn-outline-primary btn-lg">
                    View All Courses <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-primary text-white">
    <div class="container text-center">
        <h2 class="mb-4">Ready to Start Learning?</h2>
        <p class="lead mb-4">Join thousands of students already learning on PU Learning</p>
        <?php if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])): ?>
            <a href="user/register.php" class="btn btn-light btn-lg">Register Now</a>
        <?php else: ?>
            <a href="<?php echo isset($_SESSION['user_id']) ? 'user/dashboard.php' : 'admin/dashboard.php'; ?>" 
               class="btn btn-light btn-lg">Go to Dashboard</a>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
