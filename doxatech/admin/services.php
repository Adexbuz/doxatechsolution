<?php
require_once __DIR__ . '/../includes/admin_layout.php';
admin_layout_start('services');

if (isset($_GET['delete'])) {
    db()->prepare("DELETE FROM services WHERE id=?")->execute([(int)$_GET['delete']]);
    header('Location: ' . SITE_URL . '/admin/services.php?msg=deleted'); exit;
}

$flash = match($_GET['msg'] ?? '') {
    'saved'   => ['success', 'Service saved successfully.'],
    'deleted' => ['danger',  'Service deleted.'],
    default   => null,
};
$services = db()->query("SELECT * FROM services ORDER BY sort_order, id")->fetchAll();
?>

<div class="page-header">
    <div><h1>Services</h1><p>Manage the services displayed on your website.</p></div>
    <a href="<?= SITE_URL ?>/admin/service-form.php" class="btn btn-primary">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
        Add Service
    </a>
</div>

<?php if ($flash): ?><div class="alert alert-<?= $flash[0] ?>"><?= $flash[1] ?></div><?php endif; ?>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Title</th><th>Bullet Points</th><th>Order</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if ($services): foreach ($services as $s): ?>
            <tr>
                <td><strong><?= e($s['title']) ?></strong><br><span style="color:var(--muted);font-size:.8rem;"><?= e(mb_strimwidth($s['description'],0,60,'…')) ?></span></td>
                <td style="color:var(--muted);font-size:.8rem;"><?= count(json_decode($s['bullet_points'] ?: '[]', true)) ?> items</td>
                <td><?= (int)$s['sort_order'] ?></td>
                <td class="td-actions">
                    <a href="<?= SITE_URL ?>/admin/service-form.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-outline">Edit</a>
                    <button class="btn btn-sm btn-danger" onclick="confirmDelete('<?= SITE_URL ?>/admin/services.php?delete=<?= $s['id'] ?>','<?= e(addslashes($s['title'])) ?>')">Delete</button>
                </td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="4" style="text-align:center;padding:2rem;color:var(--muted);">No services yet. <a href="<?= SITE_URL ?>/admin/service-form.php">Add one →</a></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal-overlay" id="confirm-modal">
    <div class="modal-box">
        <h3>Delete Service</h3>
        <p>Are you sure you want to delete <strong class="confirm-label"></strong>?</p>
        <div class="modal-actions">
            <button class="btn btn-outline confirm-no">Cancel</button>
            <button class="btn btn-danger confirm-yes">Delete</button>
        </div>
    </div>
</div>

<?php admin_layout_end(); ?>
