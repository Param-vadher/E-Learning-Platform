<?php
require_once '../includes/config.php';
require_once '../includes/session.php';
redirectIfLoggedIn();

$page_title = 'User Registration';
$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    
    if (!empty($full_name) && !empty($email) && !empty($password) && !empty($confirm_password)) {
        if ($password === $confirm_password) {
            if (strlen($password) >= 6) {
                // Check if email already exists
                $check_query = "SELECT id FROM users WHERE email = '$email'";
                $check_result = mysqli_query($conn, $check_query);
                
                if (mysqli_num_rows($check_result) == 0) {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    
                    $insert_query = "INSERT INTO users (full_name, email, phone, password) 
                                    VALUES ('$full_name', '$email', '$phone', '$hashed_password')";
                    
                    if (mysqli_query($conn, $insert_query)) {
                        $success_message = "Registration successful! You can now login.";
                        // Clear form
                        $_POST = array();
                    } else {
                        $error_message = "Registration failed. Please try again.";
                    }
                } else {
                    $error_message = "Email already exists. Please use a different email.";
                }
            } else {
                $error_message = "Password must be at least 6 characters long.";
            }
        } else {
            $error_message = "Passwords do not match.";
        }
    } else {
        $error_message = "Please fill in all required fields.";
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="container">
    <div class="form-container">
        <h2><i class="bi bi-person-plus"></i> User Registration</h2>
        
        <?php if ($error_message): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle"></i> <?php echo $error_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($success_message): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle"></i> <?php echo $success_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" class="needs-validation" novalidate>
            <div class="mb-3">
                <label for="full_name" class="form-label">Full Name *</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" class="form-control" id="full_name" name="full_name" 
                           placeholder="Enter your full name" required
                           value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>">
                </div>
                <div class="invalid-feedback">Please enter your full name.</div>
            </div>
            
            <div class="mb-3">
                <label for="email" class="form-label">Email Address *</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control" id="email" name="email" 
                           placeholder="Enter your email" required
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                <div class="invalid-feedback">Please enter a valid email.</div>
            </div>
            
            <div class="mb-3">
                <label for="phone" class="form-label">Phone Number (Optional)</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-phone"></i></span>
                    <input type="tel" class="form-control" id="phone" name="phone" 
                           placeholder="Enter your phone number"
                           value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                </div>
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label">Password *</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password" 
                           placeholder="Create a password" required minlength="6">
                </div>
                <div class="form-text">Password must be at least 6 characters long.</div>
            </div>
            
            <div class="mb-3">
                <label for="confirm_password" class="form-label">Confirm Password *</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                           placeholder="Confirm your password" required minlength="6">
                </div>
                <div class="invalid-feedback">Please confirm your password.</div>
            </div>
            
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-person-plus"></i> Register
                </button>
            </div>
        </form>
        
        <hr class="my-4">
        
        <div class="text-center">
            <p class="mb-2">Already have an account?</p>
            <a href="login.php" class="btn btn-outline-primary">
                <i class="bi bi-box-arrow-in-right"></i> Login Here
            </a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
