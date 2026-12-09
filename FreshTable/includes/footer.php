</main>

<footer class="site-footer">
    <div class="footer-content">
        <div class="footer-brand">
            <h3>Fresh<span class="logo-accent footer-logo">Table</span></h3>
            <p>Authentic flavors, served fresh from kitchen to your table.</p>
        </div>
        <div class="footer-links">
            <div class="footer-col">
                <h4>Quick Links</h4>
                <a href="index.php">Menu</a>
                <a href="cart.php">Cart</a>
                <a href="about.php">About</a>
                <a href="contact.php">Contact</a>
            </div>
            <div class="footer-col">
                <h4>Legal</h4>
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <span>&copy; <?= date('Y') ?> FreshTable — built with PHP, MySQL &amp; JavaScript.</span>
        <?php if (is_admin_logged_in()): ?>
            <a href="logout.php" class="admin-logout">Admin Logout</a>
        <?php endif; ?>
    </div>
</footer>

</body>
</html>