<?php
$phone    = function_exists('setting') ? setting('contact_phone',    '+234 816 387 9436')    : '+234 816 387 9436';
$cemail   = function_exists('setting') ? setting('contact_email',    'Gloryokediji28@gmail.com')    : 'Gloryokediji28@gmail.com';
$linkedin = function_exists('setting') ? setting('contact_linkedin', 'https://www.linkedin.com/in/glory-okediji-3a46281b8') : 'https://www.linkedin.com/in/glory-okediji-3a46281b8';
$tagline  = function_exists('setting') ? setting('footer_text',      'Educational Technology Consultancy & Research') : 'Educational Technology Consultancy & Research';
?>
<footer class="site-footer">
    <div class="container footer-inner">
        <div class="footer-brand">
            <span class="logo-primary">Doxatech</span><span class="logo-secondary"> Solutions</span>
            <p><?= e($tagline) ?></p>
        </div>
        <div class="footer-links">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="<?= SITE_URL ?>/">Home</a></li>
                <li><a href="<?= SITE_URL ?>/pages/about.php">About</a></li>
                <li><a href="<?= SITE_URL ?>/pages/services.php">Services</a></li>
                <li><a href="<?= SITE_URL ?>/pages/projects.php">Projects</a></li>
                <li><a href="<?= SITE_URL ?>/pages/contact.php">Contact</a></li>
            </ul>
        </div>
        <div class="footer-contact">
            <h4>Contact</h4>
            <p><a href="tel:<?= e($phone) ?>"><?= e($phone) ?></a></p>
            <p><a href="mailto:<?= e($cemail) ?>"><?= e($cemail) ?></a></p>
            <p><a href="<?= e($linkedin) ?>" target="_blank" rel="noopener">LinkedIn Profile</a></p>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <p>&copy; <?= date('Y') ?> <?= SITE_NAME ?>. All rights reserved.</p>
            <p style="font-size:.78rem;">Developed by <a href="mailto:adeizadigital@gmail.com" style="color:var(--gold);">Adeiza Digital</a> &nbsp;|&nbsp; <a href="<?= SITE_URL ?>/admin/login.php">Admin</a></p>
        </div>
    </div>
</footer>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
