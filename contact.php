<?php
require_once 'includes/config.php';
require_once 'includes/session.php';
$page_title = 'Contact Us';

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $subject = mysqli_real_escape_string($conn, trim($_POST['subject']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));
    
    if (!empty($name) && !empty($email) && !empty($subject) && !empty($message)) {
        // In a real application, you would send an email or save to database
        $success_message = "Thank you for contacting us! We'll get back to you soon.";
    } else {
        $error_message = "Please fill in all fields.";
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="section-title">
                <h1>Contact Us</h1>
                <p class="text-muted">We'd love to hear from you</p>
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

            <div class="row mb-5">
                <div class="col-md-4 mb-4">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <i class="bi bi-geo-alt text-primary" style="font-size: 2.5rem;"></i>
                            <h5 class="mt-3">Address</h5>
                            <p class="text-muted">Crystal Mall, 2nd Floor<br>Kalawad Road, Rajkot - 360005<br>Gujarat, India</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <i class="bi bi-envelope text-primary" style="font-size: 2.5rem;"></i>
                            <h5 class="mt-3">Email</h5>
                            <p class="text-muted">info@pulearning.com<br>support@pulearning.com</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <i class="bi bi-telephone text-primary" style="font-size: 2.5rem;"></i>
                            <h5 class="mt-3">Phone</h5>
                            <p class="text-muted">+91-281-2345678<br>+91-281-2987654</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-lg">
                <div class="card-body p-5">
                    <h3 class="text-center mb-4">Send Us a Message</h3>
                    <form method="POST" action="" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                            <div class="invalid-feedback">Please enter your name.</div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                            <div class="invalid-feedback">Please enter a valid email.</div>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" name="subject" required>
                            <div class="invalid-feedback">Please enter a subject.</div>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                            <div class="invalid-feedback">Please enter your message.</div>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-send"></i> Send Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mt-4 shadow-lg">
                <div class="card-body p-4">
                    <h4 class="text-center mb-4">Office Hours</h4>
                    <div class="row text-center">
                        <div class="col-md-6 mb-3">
                            <h6 class="text-primary">Monday - Friday</h6>
                            <p class="text-muted">9:00 AM - 6:00 PM</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6 class="text-primary">Saturday</h6>
                            <p class="text-muted">10:00 AM - 4:00 PM</p>
                        </div>
                    </div>
                    <p class="text-center text-muted mb-0">
                        <small>Closed on Sundays and public holidays</small>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
