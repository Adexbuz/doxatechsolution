<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

$s        = fn(string $k, string $d='') => setting($k, $d);
$projects = db()->query("SELECT * FROM projects ORDER BY sort_order, id LIMIT 3")->fetchAll();
$services = db()->query("SELECT * FROM services ORDER BY sort_order, id LIMIT 3")->fetchAll();

$page_title = 'Home';
$page_desc  = $s('site_tagline', 'Educational Technology Consultancy & Research — AI, AR/VR integration for universities and institutions.');
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/nav.php';
?>

<!-- Hero -->
<section class="hero">
    <div class="container hero-inner">
        <div class="hero-content">
            <p class="hero-label"><?= e($s('site_tagline','Educational Technology Consultancy & Research')) ?></p>
            <h1><?= e($s('hero_title','Bridging Digital Innovation & Pedagogical Excellence')) ?></h1>
            <p class="hero-desc"><?= e($s('hero_subtitle','Partnering with institutions and universities to integrate AI and immersive technologies that drive measurable, long-term learning outcomes.')) ?></p>
            <div class="hero-actions">
                <a href="<?= SITE_URL ?>/pages/services.php" class="btn btn-primary">Explore Services</a>
                <a href="<?= SITE_URL ?>/pages/contact.php" class="btn btn-outline" style="border-color:rgba(255,255,255,.5);color:#fff;">Get in Touch</a>
            </div>
        </div>
        <div class="hero-image-wrap">
            <img src="<?= SITE_URL ?>/assets/images/logo1.jpeg" alt="Professional Headshot" class="hero-photo">
        </div>
    </div>
</section>

<!-- Stats Bar -->
<div class="stats-bar">
    <div class="container stats-inner">
        <div class="stat-item"><h3><?= e($s('stat_1_number','5+')) ?></h3><p><?= e($s('stat_1_label','Years Experience')) ?></p></div>
        <div class="stat-item"><h3><?= e($s('stat_2_number','3+')) ?></h3><p><?= e($s('stat_2_label','Research Projects')) ?></p></div>
        <div class="stat-item"><h3><?= e($s('stat_3_number','10+')) ?></h3><p><?= e($s('stat_3_label','Institutions Served')) ?></p></div>
    </div>
</div>

<!-- About Preview -->
<section class="about-preview">
    <div class="container about-grid">
        <div class="about-photo-placeholder">
            <img src="<?= SITE_URL ?>/assets/images/logo2.jpeg" alt="Educational Technology Consultant & Researcher" class="about-photo">
        </div>
        <div>
            <span class="section-label">About</span>
            <h2 class="section-title">Educational Technology Consultant &amp; Researcher</h2>
            <div class="divider"></div>
            <p><?= e($s('about_bio','Specialising in the strategic and sustainable integration of Artificial Intelligence and immersive technologies (AR/VR) within modern learning ecosystems.')) ?></p>
            <div class="credentials">
                <div class="credential-item">English Language Education — Foundational Degree</div>
                <div class="credential-item">Educational Technology — Advanced Study</div>
                <div class="credential-item">AI &amp; AR/VR Integration Specialist</div>
                <div class="credential-item">Evidence-Based Research Practitioner</div>
            </div>
            <a href="<?= SITE_URL ?>/pages/about.php" class="btn btn-primary">Read Full Bio</a>
        </div>
    </div>
</section>

<!-- Services Preview -->
<section>
    <div class="container">
        <div class="text-center">
            <span class="section-label">What I Offer</span>
            <h2 class="section-title">Core Services</h2>
            <div class="divider divider-center"></div>
            <p class="section-intro" style="margin:0 auto 3rem;">Evidence-based consultancy designed to help institutions move beyond superficial technology adoption.</p>
        </div>
        <div class="services-grid">
        <?php if ($services): foreach ($services as $svc): ?>
            <div class="service-card">
                <div class="service-icon">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                </div>
                <h3><?= e($svc['title']) ?></h3>
                <p><?= e(mb_strimwidth($svc['description'],0,120,'…')) ?></p>
            </div>
        <?php endforeach; else: ?>
            <p style="color:var(--text-muted);">No services added yet.</p>
        <?php endif; ?>
        </div>
        <div class="text-center mt-2">
            <a href="<?= SITE_URL ?>/pages/services.php" class="btn btn-outline">View All Services</a>
        </div>
    </div>
</section>

<!-- Projects Preview -->
<section class="projects-section">
    <div class="container">
        <div class="text-center">
            <span class="section-label">Work &amp; Research</span>
            <h2 class="section-title">Featured Projects</h2>
            <div class="divider divider-center"></div>
        </div>
        <div class="projects-grid">
        <?php if ($projects): foreach ($projects as $i => $p): ?>
            <div class="project-card">
                <?php
                $fallbacks = [
                    'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=800&q=80',
                    'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=800&q=80',
                    'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=800&q=80',
                ];
                $src = $p['image'] ? SITE_URL . '/' . $p['image'] : $fallbacks[$i % 3];
                ?>
                <img src="<?= e($src) ?>" class="project-image" alt="<?= e($p['title']) ?>">
                <div class="project-body">
                    <span class="project-tag"><?= e($p['tag']) ?></span>
                    <h3><?= e($p['title']) ?></h3>
                    <p><?= e(mb_strimwidth($p['description'],0,130,'…')) ?></p>
                </div>
            </div>
        <?php endforeach; else: ?>
            <p style="color:var(--text-muted);">No projects added yet.</p>
        <?php endif; ?>
        </div>
        <div class="text-center mt-2">
            <a href="<?= SITE_URL ?>/pages/projects.php" class="btn btn-primary">View All Projects</a>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-banner">
    <div class="container">
        <span class="section-label" style="color:var(--gold-light)">Let's Collaborate</span>
        <h2>Ready to Transform Learning at Your Institution?</h2>
        <p>Whether you're a university, research body, or educational organisation, let's build a technology strategy that delivers real results.</p>
        <a href="<?= SITE_URL ?>/pages/contact.php" class="btn btn-primary">Start a Conversation</a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
