<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
$page_title = 'About';
$page_desc  = 'Learn about the Educational Technology Consultant & Researcher behind Doxatech Solutions — specialising in AI and AR/VR integration for higher education.';
require_once __DIR__ . '/../includes/head.php';
require_once __DIR__ . '/../includes/nav.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="section-label">About</span>
        <h1>The Consultant &amp; Researcher</h1>
        <p>Bridging digital innovation and pedagogical efficacy for institutions worldwide.</p>
    </div>
</section>

<section>
    <div class="container about-full-grid">
        <div>
            <img src="<?= SITE_URL ?>/assets/images/logo1.jpeg" alt="Professional Headshot" class="about-sidebar-photo">
            <div style="margin-top:1.5rem;">
                <h4 style="margin-bottom:.75rem;">Contact</h4>
                <?php
                $a_phone    = setting('contact_phone',    '+234 816 387 9436');
                $a_email    = setting('contact_email',    'Gloryokediji28@gmail.com');
                $a_linkedin = setting('contact_linkedin', 'https://www.linkedin.com/in/glory-okediji-3a46281b8');
                ?>
                <p style="font-size:.9rem;margin-bottom:.4rem;"><a href="tel:<?= e($a_phone) ?>"><?= e($a_phone) ?></a></p>
                <p style="font-size:.9rem;margin-bottom:.4rem;"><a href="mailto:<?= e($a_email) ?>"><?= e($a_email) ?></a></p>
                <p style="font-size:.9rem;"><a href="<?= e($a_linkedin) ?>" target="_blank" rel="noopener">LinkedIn Profile →</a></p>
            </div>
        </div>
        <div>
            <span class="section-label">Biography</span>
            <h2 class="section-title">Educational Technology Consultant &amp; Researcher</h2>
            <div class="divider"></div>

            <p>Specialising in the strategic and sustainable integration of Artificial Intelligence and immersive technologies (AR/VR) within modern learning ecosystems. With a foundational degree in English Language Education and advanced study in Educational Technology, I bridge the critical gap between digital innovation and pedagogical efficacy.</p>

            <p>I partner with institutions to move beyond the superficial adoption of emerging tech, ensuring that digital investments drive measurable, long-term learning outcomes. My approach is strictly evidence-based.</p>

            <p>My current research investigates the systemic factors that influence the success of immersive learning, specifically analysing the impact of institutional infrastructure and ICT staff expertise on the sustainable deployment of augmented reality in higher education.</p>

            <p>By combining rigorous academic insight with practical, frontline experience as a virtual educator, I design technology frameworks that are not only advanced but also fundamentally human-centred and scalable.</p>

            <h4 style="margin-top:2rem;margin-bottom:.75rem;">Areas of Expertise</h4>
            <div class="expertise-tags">
                <span class="tag">Educational Technology</span>
                <span class="tag">Artificial Intelligence in Education</span>
                <span class="tag">Augmented Reality (AR)</span>
                <span class="tag">Virtual Reality (VR)</span>
                <span class="tag">Immersive Learning</span>
                <span class="tag">ICT Integration</span>
                <span class="tag">Higher Education</span>
                <span class="tag">Curriculum Design</span>
                <span class="tag">Evidence-Based Research</span>
                <span class="tag">Virtual Education</span>
            </div>

            <h4 style="margin-top:2rem;margin-bottom:.75rem;">Education</h4>
            <div class="credentials">
                <div class="credential-item">Advanced Study — Educational Technology</div>
                <div class="credential-item">Foundational Degree — English Language Education</div>
            </div>

            <div style="margin-top:2rem;">
                <a href="<?= SITE_URL ?>/pages/contact.php" class="btn btn-primary">Work With Me</a>
                <a href="<?= SITE_URL ?>/pages/projects.php" class="btn btn-outline" style="margin-left:1rem;">View Research</a>
            </div>
        </div>
    </div>
</section>

<!-- Research Focus -->
<section class="bg-off-white">
    <div class="container">
        <div class="text-center">
            <span class="section-label">Current Research</span>
            <h2 class="section-title">Research Focus</h2>
            <div class="divider divider-center"></div>
        </div>
        <div style="max-width:760px;margin:0 auto;background:var(--white);border-radius:8px;padding:2.5rem;box-shadow:var(--shadow);border-left:4px solid var(--gold);">
            <h3 style="margin-bottom:1rem;">Immersive Learning &amp; Institutional Readiness in Higher Education</h3>
            <p>Current research investigates the systemic factors that influence the success of immersive learning environments, specifically analysing how institutional infrastructure and ICT staff expertise impact the sustainable deployment of augmented reality tools in higher education settings.</p>
            <p style="margin:0;">This work aims to provide institutions with actionable frameworks that go beyond technology acquisition — ensuring that AR and VR investments translate into genuine, lasting improvements in student learning outcomes.</p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
