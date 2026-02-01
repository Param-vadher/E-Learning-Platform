<?php
require_once '../includes/config.php';
require_once '../includes/session.php';
requireUserLogin();

$page_title = 'My Profile';
$success_message = '';
$error_message = '';

// Get user data
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $bio = mysqli_real_escape_string($conn, trim($_POST['bio']));
    $location = mysqli_real_escape_string($conn, trim($_POST['location']));
    $date_of_birth = mysqli_real_escape_string($conn, trim($_POST['date_of_birth']));
    
    // Handle profile picture upload
    $avatar = $user['avatar']; // Keep current avatar by default
    
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $max_size = 2 * 1024 * 1024; // 2MB
        
        $file_type = $_FILES['profile_picture']['type'];
        $file_size = $_FILES['profile_picture']['size'];
        $file_tmp = $_FILES['profile_picture']['tmp_name'];
        $file_name = $_FILES['profile_picture']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        if (in_array($file_type, $allowed_types) && $file_size <= $max_size) {
            // Generate unique filename
            $new_filename = 'avatar_' . $user_id . '_' . time() . '.' . $file_ext;
            $upload_path = '../assets/img/avatars/' . $new_filename;
            
            // Create avatars directory if it doesn't exist
            if (!is_dir('../assets/img/avatars')) {
                mkdir('../assets/img/avatars', 0777, true);
            }
            
            if (move_uploaded_file($file_tmp, $upload_path)) {
                // Delete old avatar if not default
                if (!empty($user['avatar']) && $user['avatar'] != 'default-avatar.png' && file_exists('../assets/img/avatars/' . $user['avatar'])) {
                    unlink('../assets/img/avatars/' . $user['avatar']);
                }
                $avatar = $new_filename;
            } else {
                $error_message = "Failed to upload profile picture.";
            }
        } else {
            $error_message = "Invalid image file. Please upload JPG, PNG, or GIF under 2MB.";
        }
    }
    
    // Check if email is already taken by another user
    if (!$error_message) {
        $email_check = "SELECT id FROM users WHERE email = '$email' AND id != $user_id";
        $email_result = mysqli_query($conn, $email_check);
        
        if (mysqli_num_rows($email_result) > 0) {
            $error_message = "Email is already taken by another user.";
        } else {
            $update_query = "UPDATE users SET 
                            full_name = '$full_name',
                            email = '$email',
                            phone = '$phone',
                            bio = '$bio',
                            location = '$location',
                            avatar = '$avatar',
                            date_of_birth = " . ($date_of_birth ? "'$date_of_birth'" : "NULL") . "
                            WHERE id = $user_id";
            
            if (mysqli_query($conn, $update_query)) {
                $_SESSION['user_name'] = $full_name;
                $_SESSION['user_avatar'] = $avatar;
                $success_message = "Profile updated successfully!";
                // Refresh user data
                $result = mysqli_query($conn, $query);
                $user = mysqli_fetch_assoc($result);
            } else {
                $error_message = "Error updating profile: " . mysqli_error($conn);
            }
        }
    }
}

// Get enrollment statistics
$stats_query = "SELECT 
                COUNT(CASE WHEN status = 'active' THEN 1 END) as active_courses,
                COUNT(CASE WHEN status = 'completed' THEN 1 END) as completed_courses,
                COUNT(*) as total_enrollments
                FROM enrollments WHERE user_id = $user_id";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);
?>

<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 mb-4">
            <div class="card" style="border-radius: 20px; box-shadow: 0 4px 6px rgba(79, 70, 229, 0.1);">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <?php if (!empty($user['avatar'])): ?>
                            <img src="<?php echo SITE_URL; ?>assets/img/avatars/<?php echo htmlspecialchars($user['avatar']); ?>" 
                                 alt="Profile Picture"
                                 style="width: 120px; height: 120px; margin: 0 auto; border-radius: 50%; object-fit: cover; border: 4px solid #4F46E5;"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div style="width: 120px; height: 120px; margin: 0 auto; border-radius: 50%; background: linear-gradient(135deg, #4F46E5, #8B5CF6); display: none; align-items: center; justify-content: center; font-size: 3rem; color: white; font-weight: bold;">
                                <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                            </div>
                        <?php else: ?>
                            <div style="width: 120px; height: 120px; margin: 0 auto; border-radius: 50%; background: linear-gradient(135deg, #4F46E5, #8B5CF6); display: flex; align-items: center; justify-content: center; font-size: 3rem; color: white; font-weight: bold;">
                                <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <h5><?php echo htmlspecialchars($user['full_name']); ?></h5>
                    <p class="text-muted small"><?php echo htmlspecialchars($user['email']); ?></p>
                    <hr>
                    <div class="text-start">
                        <small class="text-muted d-block mb-2">
                            <i class="bi bi-calendar"></i> Joined: <?php echo date('M Y', strtotime($user['created_at'])); ?>
                        </small>
                        <small class="text-muted d-block">
                            <i class="bi bi-book"></i> Courses: <?php echo $stats['total_enrollments']; ?>
                        </small>
                    </div>
                </div>
            </div>
            
            <!-- Quick Stats -->
            <div class="card mt-3" style="border-radius: 20px; box-shadow: 0 4px 6px rgba(79, 70, 229, 0.1);">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Learning Stats</h6>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small>Active Courses</small>
                            <small class="fw-bold text-primary"><?php echo $stats['active_courses']; ?></small>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar" style="width: 100%; background: linear-gradient(135deg, #4F46E5, #7C3AED);"></div>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between mb-1">
                            <small>Completed</small>
                            <small class="fw-bold text-success"><?php echo $stats['completed_courses']; ?></small>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: 100%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9">
            <div class="card" style="border-radius: 20px; box-shadow: 0 4px 6px rgba(79, 70, 229, 0.1);">
                <div class="card-body p-4">
                    <h4 class="mb-4">
                        <i class="bi bi-person-circle"></i> Edit Profile
                    </h4>
                    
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
                    
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="mb-4">
                            <label class="form-label fw-bold">Profile Picture</label>
                            <div class="d-flex align-items-center gap-3">
                                <?php if (!empty($user['avatar'])): ?>
                                    <img src="<?php echo SITE_URL; ?>assets/img/avatars/<?php echo htmlspecialchars($user['avatar']); ?>" 
                                         alt="Current Profile"
                                         id="preview-avatar"
                                         style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid #4F46E5;"
                                         onerror="this.style.display='none'; document.getElementById('preview-initial').style.display='flex';">
                                    <div id="preview-initial" style="width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, #4F46E5, #8B5CF6); display: none; align-items: center; justify-content: center; font-size: 2rem; color: white; font-weight: bold;">
                                        <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                                    </div>
                                <?php else: ?>
                                    <div id="preview-initial" style="width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, #4F46E5, #8B5CF6); display: flex; align-items: center; justify-content: center; font-size: 2rem; color: white; font-weight: bold;">
                                        <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                                    </div>
                                    <img src="" alt="Preview" id="preview-avatar" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid #4F46E5; display: none;">
                                <?php endif; ?>
                                <div class="flex-grow-1">
                                    <input type="file" class="form-control" name="profile_picture" 
                                           accept="image/jpeg,image/jpg,image/png,image/gif"
                                           onchange="previewImage(this)">
                                    <small class="form-text text-muted">
                                        <i class="bi bi-info-circle"></i> Upload JPG, PNG, or GIF (Max 2MB)
                                    </small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Full Name *</label>
                                <input type="text" class="form-control" name="full_name" 
                                       value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Email *</label>
                                <input type="email" class="form-control" name="email" 
                                       value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Phone</label>
                                <input type="text" class="form-control" name="phone" 
                                       value="<?php echo htmlspecialchars($user['phone']); ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Date of Birth</label>
                                <input type="date" class="form-control" name="date_of_birth" 
                                       value="<?php echo htmlspecialchars($user['date_of_birth']); ?>">
                            </div>
                            
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Location</label>
                                <input type="text" class="form-control" name="location" 
                                       placeholder="City, Country"
                                       value="<?php echo htmlspecialchars($user['location']); ?>">
                            </div>
                            
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Bio</label>
                                <textarea class="form-control" name="bio" rows="4" 
                                          placeholder="Tell us about yourself..."><?php echo htmlspecialchars($user['bio']); ?></textarea>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Save Changes
                            </button>
                            <a href="dashboard.php" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Change Password Section -->
            <div class="card mt-4" style="border-radius: 20px; box-shadow: 0 4px 6px rgba(79, 70, 229, 0.1);">
                <div class="card-body p-4">
                    <h5 class="mb-3">
                        <i class="bi bi-shield-lock"></i> Security
                    </h5>
                    <p class="text-muted">For security reasons, password changes require additional verification.</p>
                    <a href="change_password.php" class="btn btn-outline-primary">
                        <i class="bi bi-key"></i> Change Password
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const previewAvatar = document.getElementById('preview-avatar');
            const previewInitial = document.getElementById('preview-initial');
            
            previewAvatar.src = e.target.result;
            previewAvatar.style.display = 'block';
            previewInitial.style.display = 'none';
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php include '../includes/footer.php'; ?>
