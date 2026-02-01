    <!-- Footer -->
    <footer class="text-white py-5 mt-5" style="background: linear-gradient(135deg, #1F2937 0%, #111827 100%);">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5 style="background: linear-gradient(135deg, #4F46E5, #8B5CF6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-weight: 700;">
                        <i class="bi bi-book"></i> PU Learning
                    </h5>
                    <p style="color: #D1D5DB;">Empowering students with quality education and innovative learning experiences.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5 style="color: #F3F4F6; font-weight: 600;">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo SITE_URL; ?>index.php" class="text-decoration-none" style="color: #D1D5DB; transition: all 0.3s ease;">Home</a></li>
                        <li><a href="<?php echo SITE_URL; ?>about.php" class="text-decoration-none" style="color: #D1D5DB; transition: all 0.3s ease;">About Us</a></li>
                        <li><a href="<?php echo SITE_URL; ?>contact.php" class="text-decoration-none" style="color: #D1D5DB; transition: all 0.3s ease;">Contact</a></li>
                        <?php if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])): ?>
                        <li><a href="<?php echo SITE_URL; ?>user/register.php" class="text-decoration-none" style="color: #D1D5DB; transition: all 0.3s ease;">Register</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="col-md-4 mb-3">
                    <h5 style="color: #F3F4F6; font-weight: 600;">Contact Info</h5>
                    <p style="color: #D1D5DB;" class="mb-1"><i class="bi bi-geo-alt" style="color: #10B981;"></i> Crystal Mall, 2nd Floor, Kalawad Road, Rajkot - 360005, Gujarat, India</p>
                    <p style="color: #D1D5DB;" class="mb-1"><i class="bi bi-envelope" style="color: #3B82F6;"></i> info@pulearning.com</p>
                    <p style="color: #D1D5DB;" class="mb-1"><i class="bi bi-telephone" style="color: #8B5CF6;"></i> 0281-2345678</p>
                    <div class="mt-3">
                        <a href="#" class="me-3" style="color: #3B82F6; font-size: 1.5rem; transition: all 0.3s ease;"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="me-3" style="color: #3B82F6; font-size: 1.5rem; transition: all 0.3s ease;"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="me-3" style="color: #EC4899; font-size: 1.5rem; transition: all 0.3s ease;"><i class="bi bi-instagram"></i></a>
                        <a href="#" style="color: #3B82F6; font-size: 1.5rem; transition: all 0.3s ease;"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
            </div>
            <hr style="background: linear-gradient(90deg, #4F46E5, #8B5CF6, #EC4899); height: 2px; border: none; opacity: 0.5;">
            <div class="text-center" style="color: #9CA3AF;">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> PU Learning. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="<?php echo SITE_URL; ?>assets/js/script.js"></script>
</body>
</html>
