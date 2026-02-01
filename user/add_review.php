<?php
require_once '../includes/config.php';
require_once '../includes/session.php';
requireUserLogin();

$page_title = 'Write a Review';
$success_message = '';
$error_message = '';

$course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;
$user_id = $_SESSION['user_id'];

// Check if course exists
$course_query = "SELECT * FROM courses WHERE id = $course_id";
$course_result = mysqli_query($conn, $course_query);

if (mysqli_num_rows($course_result) == 0) {
    header("Location: view_courses.php");
    exit();
}

$course = mysqli_fetch_assoc($course_result);

// Check if user is enrolled
$enrollment_check = "SELECT * FROM enrollments WHERE user_id = $user_id AND course_id = $course_id";
$enrollment_result = mysqli_query($conn, $enrollment_check);

if (mysqli_num_rows($enrollment_result) == 0) {
    header("Location: course_details.php?id=$course_id");
    exit();
}

// Check if user already reviewed
$review_check = "SELECT * FROM course_reviews WHERE user_id = $user_id AND course_id = $course_id";
$review_result = mysqli_query($conn, $review_check);
$existing_review = mysqli_num_rows($review_result) > 0 ? mysqli_fetch_assoc($review_result) : null;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $rating = (int)$_POST['rating'];
    $review = mysqli_real_escape_string($conn, trim($_POST['review']));
    
    if ($rating < 1 || $rating > 5) {
        $error_message = "Please select a valid rating.";
    } else {
        if ($existing_review) {
            // Update existing review
            $update_query = "UPDATE course_reviews SET rating = $rating, review = '$review' 
                            WHERE user_id = $user_id AND course_id = $course_id";
            if (mysqli_query($conn, $update_query)) {
                $success_message = "Review updated successfully!";
                header("refresh:2;url=course_details.php?id=$course_id");
            } else {
                $error_message = "Error updating review.";
            }
        } else {
            // Insert new review
            $insert_query = "INSERT INTO course_reviews (user_id, course_id, rating, review) 
                            VALUES ($user_id, $course_id, $rating, '$review')";
            if (mysqli_query($conn, $insert_query)) {
                $success_message = "Review submitted successfully!";
                header("refresh:2;url=course_details.php?id=$course_id");
            } else {
                $error_message = "Error submitting review.";
            }
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card" style="border-radius: 20px; box-shadow: 0 4px 6px rgba(79, 70, 229, 0.1);">
                <div class="card-body p-4">
                    <h4 class="mb-4">
                        <i class="bi bi-star"></i> 
                        <?php echo $existing_review ? 'Edit Your Review' : 'Write a Review'; ?>
                    </h4>
                    
                    <div class="alert alert-info mb-4">
                        <strong><?php echo htmlspecialchars($course['course_name']); ?></strong><br>
                        <small class="text-muted">by <?php echo htmlspecialchars($course['instructor']); ?></small>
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
                    
                    <form method="POST" action="">
                        <div class="mb-4">
                            <label class="form-label fw-bold">Rating *</label>
                            <div class="star-rating">
                                <?php 
                                $current_rating = $existing_review ? $existing_review['rating'] : 0;
                                for ($i = 5; $i >= 1; $i--): 
                                ?>
                                    <input type="radio" id="star<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>" 
                                           <?php echo $current_rating == $i ? 'checked' : ''; ?> required>
                                    <label for="star<?php echo $i; ?>">
                                        <i class="bi bi-star-fill"></i>
                                    </label>
                                <?php endfor; ?>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Your Review</label>
                            <textarea class="form-control" name="review" rows="6" 
                                      placeholder="Share your experience with this course..."><?php echo $existing_review ? htmlspecialchars($existing_review['review']) : ''; ?></textarea>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send"></i> Submit Review
                            </button>
                            <a href="course_details.php?id=<?php echo $course_id; ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.star-rating {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
    font-size: 2rem;
}

.star-rating input {
    display: none;
}

.star-rating label {
    color: #ddd;
    cursor: pointer;
    transition: color 0.2s;
}

.star-rating label:hover,
.star-rating label:hover ~ label,
.star-rating input:checked ~ label {
    color: #F59E0B;
}
</style>

<?php include '../includes/footer.php'; ?>
