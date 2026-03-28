<?php $current = basename($_SERVER['PHP_SELF']); ?>
<header class="site-header">
    <div class="container header-inner">
        <a href="<?= SITE_URL ?>" class="logo">
            <img src="<?= SITE_URL ?>/assets/images/logo-placeholder.png" alt="<?= SITE_NAME ?> Logo" class="logo-img" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
            <span class="logo-text" style="display:none">
                <span class="logo-primary">Doxatech</span><span class="logo-secondary"> Solutions</span>
            </span>
        </a>
        <button class="nav-toggle" aria-label="Toggle navigation" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
        <nav class="main-nav" id="main-nav">
            <ul>
                <li><a href="<?= SITE_URL ?>/" class="<?= ($current === 'index.php') ? 'active' : '' ?>">Home</a></li>
                <li><a href="<?= SITE_URL ?>/pages/about.php" class="<?= ($current === 'about.php') ? 'active' : '' ?>">About</a></li>
                <li><a href="<?= SITE_URL ?>/pages/services.php" class="<?= ($current === 'services.php') ? 'active' : '' ?>">Services</a></li>
                <li><a href="<?= SITE_URL ?>/pages/projects.php" class="<?= ($current === 'projects.php') ? 'active' : '' ?>">Projects</a></li>
                <li><a href="<?= SITE_URL ?>/pages/contact.php" class="<?= ($current === 'contact.php') ? 'active' : '' ?>">Contact</a></li>
            </ul>
        </nav>
    </div>
</header>
