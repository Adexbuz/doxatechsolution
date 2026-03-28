<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
$page_title = 'Contact';
$page_desc  = 'Get in touch with Doxatech Solutions for EdTech consulting, research collaboration, or institutional partnerships.';

$form_message = '';
$form_status  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$name || !$email || !$message) {
        $form_status  = 'error';
        $form_message = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $form_status  = 'error';
        $form_message = 'Please enter a valid email address.';
    } else {
        // Save to DB
        db()->prepare("INSERT INTO contact_submissions (name,email,subject,message) VALUES (?,?,?,?)")
           ->execute([$name, $email, $subject, $message]);
        // Also send email
        $to      = setting('contact_email', 'Gloryokediji28@gmail.com');
        $headers = "From: {$name} <{$email}>\r\nReply-To: {$email}\r\nContent-Type: text/plain; charset=UTF-8";
        $body    = "Name: {$name}\nEmail: {$email}\nSubject: {$subject}\n\nMessage:\n{$message}";
        @mail($to, "Doxatech Contact: " . $subject, $body, $headers);
        $form_status  = 'success';
        $form_message = "Thank you! Your message has been sent. I'll be in touch shortly.";
    }
}

$phone    = setting('contact_phone',    '+234 816 387 9436');
$cemail   = setting('contact_email',    'Gloryokediji28@gmail.com');
$linkedin = setting('contact_linkedin', 'https://www.linkedin.com/in/glory-okediji-3a46281b8');

require_once __DIR__ . '/../includes/head.php';
require_once __DIR__ . '/../includes/nav.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="section-label">Contact</span>
        <h1>Get in Touch</h1>
        <p>Whether you're an institution, researcher, or educator — let's start a conversation.</p>
    </div>
</section>

<section>
    <div class="container contact-grid">
        <div class="contact-info">
            <h3>Contact Information</h3>
            <div class="divider"></div>
            <p style="color:var(--text-muted);margin-bottom:2rem;">Available for consulting engagements, research collaborations, speaking opportunities, and institutional partnerships.</p>

            <div class="contact-detail">
                <div class="contact-detail-icon">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81a19.79 19.79 0 01-3.07-8.67A2 2 0 012 .18h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                </div>
                <div class="contact-detail-text">
                    <strong>Phone</strong>
                    <a href="tel:<?= e($phone) ?>"><?= e($phone) ?></a>
                </div>
            </div>

            <div class="contact-detail">
                <div class="contact-detail-icon">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                </div>
                <div class="contact-detail-text">
                    <strong>Email</strong>
                    <a href="mailto:<?= e($cemail) ?>"><?= e($cemail) ?></a>
                </div>
            </div>

            <div class="contact-detail">
                <div class="contact-detail-icon">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
                </div>
                <div class="contact-detail-text">
                    <strong>LinkedIn</strong>
                    <a href="<?= e($linkedin) ?>" target="_blank" rel="noopener">View Profile →</a>
                </div>
            </div>
        </div>

        <div class="contact-form">
            <h3 style="margin-bottom:1.5rem;">Send a Message</h3>

            <?php if ($form_message): ?>
            <div class="form-message <?= $form_status ?>"><?= e($form_message) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" required placeholder="Your full name" value="<?= e($_POST['name'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required placeholder="your@email.com" value="<?= e($_POST['email'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" name="subject" placeholder="How can I help?" value="<?= e($_POST['subject'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" required placeholder="Tell me about your institution, project, or inquiry..."><?= e($_POST['message'] ?? '') ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;">Send Message</button>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
