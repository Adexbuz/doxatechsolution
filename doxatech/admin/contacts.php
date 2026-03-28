<?php
require_once __DIR__ . '/../includes/admin_layout.php';
admin_layout_start('contacts');

if (isset($_GET['delete'])) {
    db()->prepare("DELETE FROM contact_submissions WHERE id=?")->execute([(int)$_GET['delete']]);
    header('Location: ' . SITE_URL . '/admin/contacts.php?msg=deleted'); exit;
}

// View single message — mark as read
$viewing = null;
if (isset($_GET['view'])) {
    $stmt = db()->prepare("SELECT * FROM contact_submissions WHERE id=?");
    $stmt->execute([(int)$_GET['view']]);
    $viewing = $stmt->fetch();
    if ($viewing) {
        db()->prepare("UPDATE contact_submissions SET is_read=1 WHERE id=?")->execute([$viewing['id']]);
    }
}

$flash = match($_GET['msg'] ?? '') {
    'deleted' => ['danger', 'Message deleted.'],
    default   => null,
};

$submissions = db()->query("SELECT * FROM contact_submissions ORDER BY created_at DESC")->fetchAll();
?>

<div class="page-header">
    <div><h1>Contact Submissions</h1><p>Messages received through the contact form.</p></div>
</div>

<?php if ($flash): ?><div class="alert alert-<?= $flash[0] ?>"><?= $flash[1] ?></div><?php endif; ?>

<?php if ($viewing): ?>
<div class="card" style="border-left:4px solid var(--gold);">
    <div class="card-header">
        <h3>Message from <?= e($viewing['name']) ?></h3>
        <a href="<?= SITE_URL ?>/admin/contacts.php" class="btn btn-sm btn-outline">← Back to list</a>
    </div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem;">
            <div><strong>Name:</strong> <?= e($viewing['name']) ?></div>
            <div><strong>Email:</strong> <a href="mailto:<?= e($viewing['email']) ?>"><?= e($viewing['email']) ?></a></div>
            <div><strong>Subject:</strong> <?= e($viewing['subject'] ?: '(none)') ?></div>
            <div><strong>Date:</strong> <?= date('d M Y H:i', strtotime($viewing['created_at'])) ?></div>
        </div>
        <div style="background:var(--bg);padding:1.25rem;border-radius:var(--radius);white-space:pre-wrap;font-size:.9rem;"><?= e($viewing['message']) ?></div>
        <div style="margin-top:1.25rem;display:flex;gap:.75rem;">
            <a href="mailto:<?= e($viewing['email']) ?>?subject=Re: <?= e($viewing['subject']) ?>" class="btn btn-primary">Reply via Email</a>
            <button class="btn btn-danger" onclick="confirmDelete('<?= SITE_URL ?>/admin/contacts.php?delete=<?= $viewing['id'] ?>','this message')">Delete</button>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if ($submissions): foreach ($submissions as $s): ?>
            <tr style="<?= !$s['is_read'] ? 'font-weight:600;' : '' ?>">
                <td><?= e($s['name']) ?></td>
                <td><?= e($s['email']) ?></td>
                <td><?= e(mb_strimwidth($s['subject'] ?: '(no subject)', 0, 40, '…')) ?></td>
                <td style="font-size:.8rem;color:var(--muted);"><?= date('d M Y', strtotime($s['created_at'])) ?></td>
                <td><?php if (!$s['is_read']): ?><span class="badge badge-info">Unread</span><?php else: ?><span class="badge badge-muted">Read</span><?php endif; ?></td>
                <td class="td-actions">
                    <a href="<?= SITE_URL ?>/admin/contacts.php?view=<?= $s['id'] ?>" class="btn btn-sm btn-outline">View</a>
                    <button class="btn btn-sm btn-danger" onclick="confirmDelete('<?= SITE_URL ?>/admin/contacts.php?delete=<?= $s['id'] ?>','this message')">Delete</button>
                </td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="6" style="text-align:center;padding:2rem;color:var(--muted);">No messages yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal-overlay" id="confirm-modal">
    <div class="modal-box">
        <h3>Delete Message</h3>
        <p>Delete <strong class="confirm-label"></strong>? This cannot be undone.</p>
        <div class="modal-actions">
            <button class="btn btn-outline confirm-no">Cancel</button>
            <button class="btn btn-danger confirm-yes">Delete</button>
        </div>
    </div>
</div>

<?php admin_layout_end(); ?>
