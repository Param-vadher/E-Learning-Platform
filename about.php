<?php
require_once 'includes/config.php';
require_once 'includes/session.php';
$page_title = 'About Us';
?>

<?php include 'includes/header.php'; ?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="section-title">
                <h1>About PU Learning</h1>
                <p class="text-muted">Empowering Education for a Better Tomorrow</p>
            </div>

            <div class="card shadow-lg mb-4">
                <div class="card-body p-5">
                    <h3 class="text-primary mb-4">Our Mission</h3>
                    <p class="lead">
                        At PU Learning, we are committed to providing accessible, high-quality education to students 
                        around the world. Our mission is to empower learners with the knowledge and skills they need 
                        to succeed in their personal and professional lives.
                    </p>
                </div>
            </div>

            <div class="card shadow-lg mb-4">
                <div class="card-body p-5">
                    <h3 class="text-primary mb-4">Our Vision</h3>
                    <p>
                        We envision a world where education is not limited by geography, time, or resources. 
                        Through innovative online learning experiences, we aim to bridge the gap between 
                        traditional education and the demands of the modern world.
                    </p>
                </div>
            </div>

            <div class="card shadow-lg mb-4">
                <div class="card-body p-5">
                    <h3 class="text-primary mb-4">What We Offer</h3>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <strong>Diverse Course Catalog:</strong> From web development to data science, 
                            we offer courses across multiple disciplines.
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <strong>Expert Instructors:</strong> Learn from industry professionals and 
                            experienced educators.
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <strong>Flexible Learning:</strong> Study at your own pace with 24/7 access 
                            to course materials.
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <strong>Certification:</strong> Earn recognized certificates upon course completion.
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <strong>Community Support:</strong> Join a vibrant community of learners and mentors.
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card shadow-lg mb-4">
                <div class="card-body p-5">
                    <h3 class="text-primary mb-4">Our Values</h3>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <h5><i class="bi bi-star text-warning"></i> Excellence</h5>
                            <p class="text-muted">We strive for excellence in everything we do.</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h5><i class="bi bi-lightbulb text-info"></i> Innovation</h5>
                            <p class="text-muted">We embrace innovation and continuous improvement.</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h5><i class="bi bi-heart text-danger"></i> Integrity</h5>
                            <p class="text-muted">We operate with honesty and transparency.</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h5><i class="bi bi-people text-primary"></i> Inclusivity</h5>
                            <p class="text-muted">We welcome learners from all backgrounds.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <h3 class="mb-4">Ready to Begin Your Learning Journey?</h3>
                <?php if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])): ?>
                    <a href="user/register.php" class="btn btn-primary btn-lg me-2">Get Started</a>
                    <a href="contact.php" class="btn btn-outline-primary btn-lg">Contact Us</a>
                <?php else: ?>
                    <a href="<?php echo isset($_SESSION['user_id']) ? 'user/view_courses.php' : 'admin/dashboard.php'; ?>" 
                       class="btn btn-primary btn-lg">Explore Courses</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
