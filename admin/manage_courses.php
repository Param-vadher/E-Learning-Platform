<?php
require_once '../includes/config.php';
require_once '../includes/session.php';
requireAdminLogin();

$page_title = 'Manage Courses';
$success_message = '';
$error_message = '';

// Handle Add/Edit Course
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $course_name = mysqli_real_escape_string($conn, trim($_POST['course_name']));
    $course_code = mysqli_real_escape_string($conn, trim($_POST['course_code']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $duration = mysqli_real_escape_string($conn, trim($_POST['duration']));
    $instructor = mysqli_real_escape_string($conn, trim($_POST['instructor']));
    
    // Handle image upload
    $image = ''; // No default image
    
    if (isset($_FILES['course_image']) && $_FILES['course_image']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        $file_type = $_FILES['course_image']['type'];
        $file_size = $_FILES['course_image']['size'];
        $file_tmp = $_FILES['course_image']['tmp_name'];
        $file_name = $_FILES['course_image']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        if (in_array($file_type, $allowed_types) && $file_size <= $max_size) {
            // Generate unique filename
            $new_filename = 'course_' . time() . '_' . uniqid() . '.' . $file_ext;
            $upload_path = '../assets/img/' . $new_filename;
            
            if (move_uploaded_file($file_tmp, $upload_path)) {
                $image = $new_filename;
                
                // Delete old image if updating (except default)
                if (isset($_POST['course_id']) && !empty($_POST['old_image']) && $_POST['old_image'] != 'default-course.svg' && $_POST['old_image'] != 'default-course.jpg') {
                    $old_image_path = '../assets/img/' . $_POST['old_image'];
                    if (file_exists($old_image_path)) {
                        unlink($old_image_path);
                    }
                }
            } else {
                $error_message = "Failed to upload image.";
            }
        } else {
            $error_message = "Invalid image file. Please upload JPG, PNG, or GIF under 5MB.";
        }
    } else {
        // If no new image uploaded and editing, keep old image
        if (isset($_POST['course_id']) && !empty($_POST['old_image'])) {
            $image = mysqli_real_escape_string($conn, $_POST['old_image']);
        }
    }
    
    if (!$error_message && !empty($course_name) && !empty($course_code) && (!empty($image) || (isset($_POST['course_id']) && !empty($_POST['old_image'])))) {
        if (isset($_POST['course_id']) && !empty($_POST['course_id'])) {
            // Update existing course
            $course_id = intval($_POST['course_id']);
            $update_query = "UPDATE courses SET 
                            course_name = '$course_name', 
                            course_code = '$course_code', 
                            description = '$description', 
                            duration = '$duration', 
                            instructor = '$instructor', 
                            image = '$image' 
                            WHERE id = $course_id";
            
            if (mysqli_query($conn, $update_query)) {
                $success_message = "Course updated successfully!";
            } else {
                $error_message = "Failed to update course.";
            }
        } else {
            // Add new course
            $insert_query = "INSERT INTO courses (course_name, course_code, description, duration, instructor, image) 
                            VALUES ('$course_name', '$course_code', '$description', '$duration', '$instructor', '$image')";
            
            if (mysqli_query($conn, $insert_query)) {
                $success_message = "Course added successfully!";
            } else {
                $error_message = "Failed to add course. Course code might already exist.";
            }
        }
    } else if (!$error_message) {
        if (empty($image) && (!isset($_POST['course_id']) || empty($_POST['old_image']))) {
            $error_message = "Please upload a course image.";
        } else {
            $error_message = "Please fill in all required fields.";
        }
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $course_id = intval($_GET['delete']);
    $delete_query = "DELETE FROM courses WHERE id = $course_id";
    if (mysqli_query($conn, $delete_query)) {
        $success_message = "Course deleted successfully!";
    } else {
        $error_message = "Failed to delete course.";
    }
}

// Get course for editing
$edit_course = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $edit_query = "SELECT * FROM courses WHERE id = $edit_id";
    $edit_result = mysqli_query($conn, $edit_query);
    if (mysqli_num_rows($edit_result) > 0) {
        $edit_course = mysqli_fetch_assoc($edit_result);
    }
}

// Get all courses
$query = "SELECT c.*, COUNT(e.id) as enrollment_count 
          FROM courses c 
          LEFT JOIN enrollments e ON c.id = e.course_id 
          GROUP BY c.id 
          ORDER BY c.created_at DESC";
$result = mysqli_query($conn, $query);
?>

<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="bi bi-journal-bookmark"></i> Manage Courses</h1>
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

    <!-- Add/Edit Course Form -->
    <div class="card shadow-lg mb-4">
        <div class="card-body">
            <h4 class="card-title mb-4">
                <i class="bi bi-<?php echo $edit_course ? 'pencil' : 'plus-circle'; ?>"></i>
                <?php echo $edit_course ? 'Edit Course' : 'Add New Course'; ?>
            </h4>
            
            <form method="POST" action="" enctype="multipart/form-data" class="needs-validation" novalidate>
                <?php if ($edit_course): ?>
                    <input type="hidden" name="course_id" value="<?php echo $edit_course['id']; ?>">
                    <input type="hidden" name="old_image" value="<?php echo $edit_course['image']; ?>">
                <?php endif; ?>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="course_name" class="form-label">Course Name *</label>
                        <input type="text" class="form-control" id="course_name" name="course_name" 
                               value="<?php echo $edit_course ? htmlspecialchars($edit_course['course_name']) : ''; ?>" 
                               required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="course_code" class="form-label">Course Code *</label>
                        <input type="text" class="form-control" id="course_code" name="course_code" 
                               value="<?php echo $edit_course ? htmlspecialchars($edit_course['course_code']) : ''; ?>" 
                               required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3"><?php echo $edit_course ? htmlspecialchars($edit_course['description']) : ''; ?></textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="duration" class="form-label">Duration</label>
                        <input type="text" class="form-control" id="duration" name="duration" 
                               value="<?php echo $edit_course ? htmlspecialchars($edit_course['duration']) : ''; ?>" 
                               placeholder="e.g., 8 weeks">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="instructor" class="form-label">Instructor</label>
                        <input type="text" class="form-control" id="instructor" name="instructor" 
                               value="<?php echo $edit_course ? htmlspecialchars($edit_course['instructor']) : ''; ?>">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="course_image" class="form-label">Course Image</label>
                    <?php if ($edit_course && $edit_course['image']): ?>
                        <div class="mb-2">
                            <img src="../assets/img/<?php echo htmlspecialchars($edit_course['image']); ?>" 
                                 alt="Current course image" 
                                 class="img-thumbnail"
                                 style="max-height: 150px; border-radius: 10px;"
                                 onerror="this.src='../assets/img/default-course.svg'">
                            <p class="text-muted small mt-1">Current image: <?php echo htmlspecialchars($edit_course['image']); ?></p>
                        </div>
                    <?php endif; ?>
                    <input type="file" class="form-control" id="course_image" name="course_image" 
                           accept="image/jpeg,image/jpg,image/png,image/gif"
                           <?php echo !$edit_course ? 'required' : ''; ?>>
                    <small class="form-text text-muted">
                        <i class="bi bi-info-circle"></i> Upload JPG, PNG, or GIF (Max 5MB). <?php echo $edit_course ? 'Leave empty to keep current image.' : 'Image is required.'; ?>
                    </small>
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-<?php echo $edit_course ? 'check' : 'plus'; ?>-circle"></i>
                        <?php echo $edit_course ? 'Update Course' : 'Add Course'; ?>
                    </button>
                    <?php if ($edit_course): ?>
                        <a href="manage_courses.php" class="btn btn-secondary">
                            <i class="bi bi-x"></i> Cancel
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Courses List -->
    <div class="card shadow-lg">
        <div class="card-body">
            <h4 class="card-title mb-4">All Courses</h4>
            
            <div class="mb-3">
                <input type="text" class="form-control table-search" placeholder="Search courses...">
            </div>
            
            <?php if (mysqli_num_rows($result) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Code</th>
                                <th>Course Name</th>
                                <th>Duration</th>
                                <th>Instructor</th>
                                <th>Enrollments</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            mysqli_data_seek($result, 0);
                            while ($course = mysqli_fetch_assoc($result)): 
                            ?>
                                <tr>
                                    <td><?php echo $course['id']; ?></td>
                                    <td>
                                        <span class="badge bg-primary">
                                            <?php echo htmlspecialchars($course['course_code']); ?>
                                        </span>
                                    </td>
                                    <td><strong><?php echo htmlspecialchars($course['course_name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($course['duration']); ?></td>
                                    <td><?php echo htmlspecialchars($course['instructor']); ?></td>
                                    <td>
                                        <span class="badge bg-info">
                                            <?php echo $course['enrollment_count']; ?> students
                                        </span>
                                    </td>
                                    <td>
                                        <a href="?edit=<?php echo $course['id']; ?>" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="?delete=<?php echo $course['id']; ?>" 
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
                    <i class="bi bi-info-circle"></i> No courses found. Add your first course!
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
