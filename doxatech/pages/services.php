<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
$page_title = 'Services';
$page_desc  = 'EdTech consulting, AR/VR integration, AI strategy, and academic research services for universities and educational institutions.';
require_once __DIR__ . '/../includes/head.php';
require_once __DIR__ . '/../includes/nav.php';

$services = db()->query("SELECT * FROM services ORDER BY sort_order, id")->fetchAll();

$icons = [
    '<path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/>',
    '<rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8m-4-4v4"/>',
    '<path d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>',
    '<path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>',
];
?>

<section class="page-hero">
    <div class="container">
        <span class="section-label">Services</span>
        <h1>What I Offer</h1>
        <p>Evidence-based consultancy and research services tailored for institutions ready to lead in educational technology.</p>
    </div>
</section>

<section>
    <div class="container">
        <?php if ($services): ?>
        <div class="services-full">
        <?php foreach ($services as $i => $svc):
            $bullets = json_decode($svc['bullet_points'] ?: '[]', true);
            $icon    = $icons[$i % count($icons)];
        ?>
            <div class="service-full-card">
                <div class="service-icon">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="<?= $icon ?>"/></svg>
                </div>
                <h3><?= e($svc['title']) ?></h3>
                <p><?= e($svc['description']) ?></p>
                <?php if ($bullets): ?>
                <ul>
                    <?php foreach ($bullets as $b): ?>
                    <li><?= e($b) ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        </div>
        <?php else: ?>
        <p style="text-align:center;color:var(--text-muted);padding:3rem 0;">No services have been added yet.</p>
        <?php endif; ?>
    </div>
</section>

<section class="cta-banner">
    <div class="container">
        <h2>Interested in Working Together?</h2>
        <p>Every engagement begins with a conversation. Let's discuss your institution's specific needs and goals.</p>
        <a href="<?= SITE_URL ?>/pages/contact.php" class="btn btn-primary">Get in Touch</a>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
