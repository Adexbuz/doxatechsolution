<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
$page_title = 'Projects & Research';
$page_desc  = 'Explore research and consulting projects by Doxatech Solutions — AR integration frameworks, immersive learning research, and EdTech consulting work.';
require_once __DIR__ . '/../includes/head.php';
require_once __DIR__ . '/../includes/nav.php';

$projects = db()->query("SELECT * FROM projects ORDER BY sort_order, id")->fetchAll();
?>

<section class="page-hero">
    <div class="container">
        <span class="section-label">Work &amp; Research</span>
        <h1>Projects &amp; Research</h1>
        <p>A portfolio of frameworks, research, and consulting engagements at the intersection of technology and education.</p>
    </div>
</section>

<section>
    <div class="container">
    <?php if ($projects): foreach ($projects as $i => $p):
        $highlights = json_decode($p['highlights'] ?: '[]', true);
        $even = ($i % 2 === 0);
    ?>
    <div style="display:grid;grid-template-columns:<?= $even ? '1fr 1.5fr' : '1.5fr 1fr' ?>;gap:3rem;align-items:center;margin-bottom:4rem;padding-bottom:4rem;border-bottom:1px solid var(--border);">
        <?php if (!$even): ?>
        <div>
            <span class="section-label"><?= e($p['tag']) ?></span>
            <h2 style="font-size:1.6rem;margin-bottom:1rem;"><?= e($p['title']) ?></h2>
            <div class="divider"></div>
            <p style="color:var(--text-muted);"><?= e($p['description']) ?></p>
            <?php if ($highlights): ?><ul style="margin-top:1rem;"><?php foreach ($highlights as $h): ?>
            <li style="padding:.3rem 0 .3rem 1.2rem;position:relative;font-size:.9rem;color:var(--text-muted);"><span style="position:absolute;left:0;color:var(--gold);">→</span><?= e($h) ?></li>
            <?php endforeach; ?></ul><?php endif; ?>
        </div>
        <?php endif; ?>
        <?php
        $fallbacks = [
            'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=900&q=80',
            'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=900&q=80',
            'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=900&q=80',
        ];
        $src = $p['image'] ? SITE_URL . '/' . $p['image'] : $fallbacks[$i % 3];
        ?>
        <div>
            <img src="<?= e($src) ?>" style="width:100%;height:280px;object-fit:cover;border-radius:8px;box-shadow:0 4px 24px rgba(13,27,62,.12);" alt="<?= e($p['title']) ?>">
        </div>
        <?php if ($even): ?>
        <div>
            <span class="section-label"><?= e($p['tag']) ?></span>
            <h2 style="font-size:1.6rem;margin-bottom:1rem;"><?= e($p['title']) ?></h2>
            <div class="divider"></div>
            <p style="color:var(--text-muted);"><?= e($p['description']) ?></p>
            <?php if ($highlights): ?><ul style="margin-top:1rem;"><?php foreach ($highlights as $h): ?>
            <li style="padding:.3rem 0 .3rem 1.2rem;position:relative;font-size:.9rem;color:var(--text-muted);"><span style="position:absolute;left:0;color:var(--gold);">→</span><?= e($h) ?></li>
            <?php endforeach; ?></ul><?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
    <?php endforeach; else: ?>
    <p style="text-align:center;color:var(--text-muted);padding:3rem 0;">No projects have been added yet.</p>
    <?php endif; ?>
    </div>
</section>

<section class="cta-banner">
    <div class="container">
        <h2>Interested in Collaborating on Research?</h2>
        <p>Open to research partnerships, institutional collaborations, and consulting engagements.</p>
        <a href="<?= SITE_URL ?>/pages/contact.php" class="btn btn-primary">Get in Touch</a>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
