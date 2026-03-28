<?php
require_once __DIR__ . '/../includes/admin_layout.php';
admin_layout_start('dashboard');

$db = db();
$stats = [
    'projects'  => $db->query("SELECT COUNT(*) FROM projects")->fetchColumn(),
    'services'  => $db->query("SELECT COUNT(*) FROM services")->fetchColumn(),
    'blog_pub'  => $db->query("SELECT COUNT(*) FROM blog_posts WHERE status='published'")->fetchColumn(),
    'blog_draft'=> $db->query("SELECT COUNT(*) FROM blog_posts WHERE status='draft'")->fetchColumn(),
    'bookings'  => $db->query("SELECT COUNT(*) FROM bookings")->fetchColumn(),
    'pending'   => $db->query("SELECT COUNT(*) FROM bookings WHERE status='pending'")->fetchColumn(),
    'contacts'  => $db->query("SELECT COUNT(*) FROM contact_submissions")->fetchColumn(),
    'unread'    => $db->query("SELECT COUNT(*) FROM contact_submissions WHERE is_read=0")->fetchColumn(),
    'media'     => $db->query("SELECT COUNT(*) FROM media")->fetchColumn(),
];
$recent_contacts  = $db->query("SELECT * FROM contact_submissions ORDER BY created_at DESC LIMIT 5")->fetchAll();
$recent_bookings  = $db->query("SELECT * FROM bookings ORDER BY created_at DESC LIMIT 5")->fetchAll();
$upcoming_bookings= $db->query("SELECT * FROM bookings WHERE date >= CURDATE() AND status != 'cancelled' ORDER BY date,time LIMIT 5")->fetchAll();
?>

<div class="page-header">
    <div><h1>Dashboard</h1><p>Welcome back — here's what's happening on your site.</p></div>
    <a href="<?= SITE_URL ?>/" target="_blank" class="btn btn-outline">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
        View Site
    </a>
</div>

<div class="stats-row">
    <div class="stat-card">
        <span class="stat-num"><?= $stats['projects'] ?></span>
        <span class="stat-label">Projects</span>
    </div>
    <div class="stat-card blue">
        <span class="stat-num"><?= $stats['services'] ?></span>
        <span class="stat-label">Services</span>
    </div>
    <div class="stat-card green">
        <span class="stat-num"><?= $stats['blog_pub'] ?></span>
        <span class="stat-label">Published Posts</span>
    </div>
    <div class="stat-card purple">
        <span class="stat-num"><?= $stats['pending'] ?></span>
        <span class="stat-label">Pending Bookings</span>
    </div>
    <div class="stat-card red">
        <span class="stat-num"><?= $stats['unread'] ?></span>
        <span class="stat-label">Unread Messages</span>
    </div>
    <div class="stat-card">
        <span class="stat-num"><?= $stats['media'] ?></span>
        <span class="stat-label">Media Files</span>
    </div>
</div>

<div class="dash-grid">

<div class="card">
    <div class="card-header">
        <h3>Recent Messages</h3>
        <a href="<?= SITE_URL ?>/admin/contacts.php" class="btn btn-sm btn-outline">View All</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Subject</th><th>Date</th><th></th></tr></thead>
            <tbody>
            <?php if ($recent_contacts): foreach ($recent_contacts as $c): ?>
            <tr>
                <td><?= e($c['name']) ?> <?php if (!$c['is_read']): ?><span class="badge badge-info">New</span><?php endif; ?></td>
                <td><?= e(mb_strimwidth($c['subject'] ?: '(no subject)', 0, 30, '…')) ?></td>
                <td style="color:var(--muted);font-size:.8rem;"><?= date('d M', strtotime($c['created_at'])) ?></td>
                <td><a href="<?= SITE_URL ?>/admin/contacts.php?view=<?= $c['id'] ?>" class="btn btn-sm btn-outline">View</a></td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="4" style="color:var(--muted);text-align:center;padding:2rem;">No messages yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Upcoming Bookings</h3>
        <a href="<?= SITE_URL ?>/admin/bookings.php" class="btn btn-sm btn-outline">View All</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Date</th><th>Status</th></tr></thead>
            <tbody>
            <?php if ($upcoming_bookings): foreach ($upcoming_bookings as $b): ?>
            <tr>
                <td><?= e($b['name']) ?></td>
                <td style="font-size:.8rem;"><?= date('d M Y', strtotime($b['date'])) ?> <?= substr($b['time'],0,5) ?></td>
                <td>
                    <?php $sc = ['pending'=>'warning','confirmed'=>'success','cancelled'=>'muted']; ?>
                    <span class="badge badge-<?= $sc[$b['status']] ?>"><?= $b['status'] ?></span>
                </td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="3" style="color:var(--muted);text-align:center;padding:2rem;">No upcoming bookings.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</div>

<div class="card">
    <div class="card-header"><h3>Quick Actions</h3></div>
    <div class="card-body" style="display:flex;flex-wrap:wrap;gap:.75rem;">
        <a href="<?= SITE_URL ?>/admin/project-form.php" class="btn btn-primary">+ New Project</a>
        <a href="<?= SITE_URL ?>/admin/service-form.php" class="btn btn-primary">+ New Service</a>
        <a href="<?= SITE_URL ?>/admin/blog-form.php"    class="btn btn-primary">+ New Blog Post</a>
        <a href="<?= SITE_URL ?>/admin/booking-form.php" class="btn btn-gold">+ New Booking</a>
        <a href="<?= SITE_URL ?>/admin/media.php"        class="btn btn-outline">Upload Media</a>
        <a href="<?= SITE_URL ?>/admin/settings.php"     class="btn btn-outline">Site Settings</a>
    </div>
</div>

<?php admin_layout_end(); ?>
