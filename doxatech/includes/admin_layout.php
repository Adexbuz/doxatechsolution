<?php
// Usage: call admin_layout_start($page) at top, admin_layout_end() at bottom
function admin_layout_start(string $active = ''): void {
    require_once __DIR__ . '/config.php';
    require_once __DIR__ . '/db.php';
    require_admin_login();
    $unread   = 0;
    $pending  = 0;
    try {
        $unread  = db()->query("SELECT COUNT(*) FROM contact_submissions WHERE is_read=0")->fetchColumn();
        $pending = db()->query("SELECT COUNT(*) FROM bookings WHERE status='pending'")->fetchColumn();
    } catch (Throwable) {}
    $nav = [
        'dashboard' => ['Dashboard',    'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',        0],
        'projects'  => ['Projects',     'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10', 0],
        'services'  => ['Services',     'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',             0],
        'blog'      => ['Blog',         'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z',                0],
        'bookings'  => ['Bookings',     'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',                                          $pending],
        'contacts'  => ['Contacts',     'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',                           $unread],
        'media'     => ['Media',        'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z', 0],
        'settings'  => ['Settings',     'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z', 0],
    ];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title><?= ucfirst($active) ?> | Doxatech Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">
</head>
<body class="admin-body">
<div class="admin-wrap">
<!-- Sidebar overlay (mobile) -->
<div class="sidebar-overlay" id="sidebar-overlay"></div>
<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <span class="brand-main">Doxatech</span>
        <span class="brand-sub">Admin</span>
    </div>
    <nav class="sidebar-nav">
        <?php foreach ($nav as $key => [$label, $path, $badge]) { ?>
        <a href="<?= SITE_URL ?>/admin/<?= $key ?>.php" class="nav-item <?= $active === $key ? 'active' : '' ?>">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="<?= $path ?>"/></svg>
            <span><?= $label ?></span>
            <?php if ($badge > 0): ?><span class="nav-badge"><?= $badge ?></span><?php endif; ?>
        </a>
        <?php } ?>
    </nav>
    <div class="sidebar-footer">
        <a href="<?= SITE_URL ?>/" target="_blank" class="nav-item">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            <span>View Site</span>
        </a>
        <a href="<?= SITE_URL ?>/admin/logout.php" class="nav-item logout">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            <span>Logout</span>
        </a>
    </div>
</aside>
<!-- Main -->
<div class="admin-main">
<header class="admin-topbar">
    <button class="sidebar-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>
    <span class="topbar-title"><?= ucfirst($active) ?></span>
    <span class="topbar-user"><?= e($_SESSION['admin_email'] ?? '') ?></span>
</header>
<div class="admin-content">
<?php
}

function admin_layout_end(): void { ?>
</div></div></div>
<script src="<?= SITE_URL ?>/assets/js/admin.js"></script>
</body></html>
<?php }
