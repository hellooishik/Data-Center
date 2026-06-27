    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-top">
                <div class="footer-newsletter">
                    <h3>Subscribe for updates</h3>
                    <form class="newsletter-form">
                        <div class="form-group">
                            <input type="text" placeholder="First name" required>
                        </div>
                        <div class="form-group">
                            <input type="text" placeholder="Last name" required>
                        </div>
                        <div class="form-group">
                            <input type="email" placeholder="Email" required>
                        </div>
                        <div class="form-checkbox">
                            <input type="checkbox" id="marketing" required>
                            <label for="marketing">I agree to receive marketing communications. Read our <a href="#">Privacy Policy</a>.</label>
                        </div>
                        <button type="submit" class="btn btn-outline">Subscribe</button>
                    </form>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="social-links">
                    <a href="#">LinkedIn</a>
                    <a href="#">X</a>
                    <a href="#">Instagram</a>
                    <a href="#">YouTube</a>
                </div>
                <div class="copyright">
                    &copy; <?php echo date('Y'); ?> <?php bloginfo( 'name' ); ?>, Inc. All rights reserved. <a href="#">Privacy Policy</a>
                </div>
                <a href="#" class="btn btn-outline btn-small">Contact us</a>
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>
