<!--
    Copyright © 1991 PU Learning. All Rights Reserved.
-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>PU Learning</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>assets/css/style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top" style="background: linear-gradient(135deg, #FFFFFF 0%, #F3F4F6 100%); border-bottom: 3px solid transparent; border-image: linear-gradient(90deg, #4F46E5, #8B5CF6, #EC4899) 1; box-shadow: 0 2px 10px rgba(79, 70, 229, 0.1);">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?php echo SITE_URL; ?>" style="background: linear-gradient(135deg, #4F46E5, #8B5CF6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                <i class="bi bi-book" style="background: linear-gradient(135deg, #4F46E5, #8B5CF6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;"></i> PU Learning
                <small style="display: block; font-size: 0.6rem; font-weight: normal; margin-top: -3px; color: #6B7280;">© 1991 PU Learning</small>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>index.php">
                            <i class="bi bi-house"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>about.php">
                            <i class="bi bi-info-circle"></i> About
                        </a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>user/search_courses.php">
                                <i class="bi bi-search"></i> Browse
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>user/my_courses.php">
                                <i class="bi bi-collection"></i> My Courses
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                <?php if (!empty($_SESSION['user_avatar'])): ?>
                                    <img src="<?php echo SITE_URL; ?>assets/img/avatars/<?php echo htmlspecialchars($_SESSION['user_avatar']); ?>" 
                                         alt="Profile"
                                         style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 2px solid #4F46E5; margin-right: 8px;"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';">
                                    <span style="width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, #4F46E5, #8B5CF6); display: none; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 0.875rem; margin-right: 8px;">
                                        <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                                    </span>
                                <?php else: ?>
                                    <span style="width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, #4F46E5, #8B5CF6); display: inline-flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 0.875rem; margin-right: 8px;">
                                        <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                                    </span>
                                <?php endif; ?>
                                <?php echo $_SESSION['user_name']; ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>user/dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>user/profile.php"><i class="bi bi-person"></i> My Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>user/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                            </ul>
                        </li>
                    <?php elseif (isset($_SESSION['admin_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>admin/dashboard.php">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-badge"></i> Admin
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>admin/manage_users.php">Manage Users</a></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>admin/manage_courses.php">Manage Courses</a></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>admin/manage_enrollments.php">Manage Enrollments</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>admin/logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>contact.php">
                                <i class="bi bi-envelope"></i> Contact
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>user/login.php">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-light text-primary ms-2 px-3" href="<?php echo SITE_URL; ?>user/register.php" style="background: linear-gradient(135deg, #4F46E5, #7C3AED); color: white !important; border-radius: 50px; font-weight: 600;">
                                Register
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
