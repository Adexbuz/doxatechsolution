<?php
require_once __DIR__ . '/../includes/admin_layout.php';
admin_layout_start('blog');

if (isset($_GET['delete'])) {
    $row = db()->prepare("SELECT image FROM blog_posts WHERE id=?");
    $row->execute([(int)$_GET['delete']]);
    $img = $row->fetchColumn();
    if ($img && file_exists(__DIR__ . '/../' . $img)) unlink(__DIR__ . '/../' . $img);
    db()->prepare("DELETE FROM blog_posts WHERE id=?")->execute([(int)$_GET['delete']]);
    header('Location: ' . SITE_URL . '/admin/blog.php?msg=deleted'); exit;
}

if (isset($_GET['toggle'])) {
    $row = db()->prepare("SELECT status FROM blog_posts WHERE id=?");
    $row->execute([(int)$_GET['toggle']]);
    $cur = $row->fetchColumn();
    $new = $cur === 'published' ? 'draft' : 'published';
    $pub = $new === 'published' ? date('Y-m-d H:i:s') : null;
    db()->prepare("UPDATE blog_posts SET status=?, published_at=? WHERE id=?")->execute([$new, $pub, (int)$_GET['toggle']]);
    header('Location: ' . SITE_URL . '/admin/blog.php?msg=toggled'); exit;
}

$flash = match($_GET['msg'] ?? '') {
    'saved'   => ['success', 'Post saved.'],
    'deleted' => ['danger',  'Post deleted.'],
    'toggled' => ['success', 'Post status updated.'],
    default   => null,
};
$posts = db()->query("SELECT * FROM blog_posts ORDER BY created_at DESC")->fetchAll();
?>

<div class="page-header">
    <div><h1>Blog</h1><p>Create and manage blog posts and articles.</p></div>
    <a href="<?= SITE_URL ?>/admin/blog-form.php" class="btn btn-primary">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
        New Post
    </a>
</div>

<?php if ($flash): ?><div class="alert alert-<?= $flash[0] ?>"><?= $flash[1] ?></div><?php endif; ?>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Image</th><th>Title</th><th>Status</th><th>Published</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if ($posts): foreach ($posts as $p): ?>
            <tr>
                <td>
                    <?php if ($p['image']): ?>
                    <img src="<?= SITE_URL ?>/<?= e($p['image']) ?>" class="img-thumb" alt="">
                    <?php else: ?>
                    <div style="width:48px;height:48px;background:var(--bg);border-radius:6px;display:flex;align-items:center;justify-content:center;color:var(--muted);font-size:.65rem;">No img</div>
                    <?php endif; ?>
                </td>
                <td>
                    <strong><?= e($p['title']) ?></strong><br>
                    <span style="color:var(--muted);font-size:.78rem;">/blog/<?= e($p['slug']) ?></span>
                </td>
                <td>
                    <span class="badge badge-<?= $p['status'] === 'published' ? 'success' : 'muted' ?>">
                        <?= $p['status'] ?>
                    </span>
                </td>
                <td style="font-size:.8rem;color:var(--muted);">
                    <?= $p['published_at'] ? date('d M Y', strtotime($p['published_at'])) : '—' ?>
                </td>
                <td class="td-actions">
                    <a href="<?= SITE_URL ?>/admin/blog-form.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline">Edit</a>
                    <a href="<?= SITE_URL ?>/admin/blog.php?toggle=<?= $p['id'] ?>" class="btn btn-sm <?= $p['status']==='published' ? 'btn-warning' : 'btn-success' ?>" style="<?= $p['status']==='published' ? 'background:var(--warning);color:#fff;border-color:var(--warning)' : '' ?>">
                        <?= $p['status'] === 'published' ? 'Unpublish' : 'Publish' ?>
                    </a>
                    <button class="btn btn-sm btn-danger" onclick="confirmDelete('<?= SITE_URL ?>/admin/blog.php?delete=<?= $p['id'] ?>','<?= e(addslashes($p['title'])) ?>')">Delete</button>
                </td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="5" style="text-align:center;padding:2rem;color:var(--muted);">No posts yet. <a href="<?= SITE_URL ?>/admin/blog-form.php">Write one →</a></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal-overlay" id="confirm-modal">
    <div class="modal-box">
        <h3>Delete Post</h3>
        <p>Are you sure you want to delete <strong class="confirm-label"></strong>? This cannot be undone.</p>
        <div class="modal-actions">
            <button class="btn btn-outline confirm-no">Cancel</button>
            <button class="btn btn-danger confirm-yes">Delete</button>
        </div>
    </div>
</div>

<?php admin_layout_end(); ?>
