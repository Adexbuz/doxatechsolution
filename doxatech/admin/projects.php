<?php
require_once __DIR__ . '/../includes/admin_layout.php';
admin_layout_start('projects');

if (isset($_GET['delete'])) {
    $row = db()->prepare("SELECT image FROM projects WHERE id=?");
    $row->execute([(int)$_GET['delete']]);
    $img = $row->fetchColumn();
    if ($img && file_exists(__DIR__ . '/../' . $img)) unlink(__DIR__ . '/../' . $img);
    db()->prepare("DELETE FROM projects WHERE id=?")->execute([(int)$_GET['delete']]);
    header('Location: ' . SITE_URL . '/admin/projects.php?msg=deleted'); exit;
}

$flash = match($_GET['msg'] ?? '') {
    'saved'   => ['success', 'Project saved successfully.'],
    'deleted' => ['danger',  'Project deleted.'],
    default   => null,
};
$projects = db()->query("SELECT * FROM projects ORDER BY sort_order, id")->fetchAll();
?>

<div class="page-header">
    <div><h1>Projects</h1><p>Manage your portfolio and research projects.</p></div>
    <a href="<?= SITE_URL ?>/admin/project-form.php" class="btn btn-primary">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
        Add Project
    </a>
</div>

<?php if ($flash): ?><div class="alert alert-<?= $flash[0] ?>"><?= $flash[1] ?></div><?php endif; ?>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Image</th><th>Title</th><th>Tag</th><th>Order</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if ($projects): foreach ($projects as $p): ?>
            <tr>
                <td>
                    <?php if ($p['image']): ?>
                    <img src="<?= SITE_URL ?>/<?= e($p['image']) ?>" class="img-thumb" alt="">
                    <?php else: ?>
                    <div style="width:48px;height:48px;background:var(--bg);border-radius:6px;display:flex;align-items:center;justify-content:center;color:var(--muted);font-size:.7rem;">No img</div>
                    <?php endif; ?>
                </td>
                <td><strong><?= e($p['title']) ?></strong></td>
                <td><span class="badge badge-gold"><?= e($p['tag']) ?></span></td>
                <td><?= (int)$p['sort_order'] ?></td>
                <td class="td-actions">
                    <a href="<?= SITE_URL ?>/admin/project-form.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline">Edit</a>
                    <button class="btn btn-sm btn-danger" onclick="confirmDelete('<?= SITE_URL ?>/admin/projects.php?delete=<?= $p['id'] ?>','<?= e(addslashes($p['title'])) ?>')">Delete</button>
                </td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="5" style="text-align:center;padding:2rem;color:var(--muted);">No projects yet. <a href="<?= SITE_URL ?>/admin/project-form.php">Add one →</a></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Confirm Modal -->
<div class="modal-overlay" id="confirm-modal">
    <div class="modal-box">
        <h3>Delete Project</h3>
        <p>Are you sure you want to delete <strong class="confirm-label"></strong>? This cannot be undone.</p>
        <div class="modal-actions">
            <button class="btn btn-outline confirm-no">Cancel</button>
            <button class="btn btn-danger confirm-yes">Delete</button>
        </div>
    </div>
</div>

<?php admin_layout_end(); ?>
