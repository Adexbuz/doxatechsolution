<?php
require_once __DIR__ . '/../includes/admin_layout.php';
admin_layout_start('blog');

$id  = (int)($_GET['id'] ?? 0);
$row = $id ? db()->prepare("SELECT * FROM blog_posts WHERE id=?") : null;
if ($row) { $row->execute([$id]); $row = $row->fetch(); }
if ($id && !$row) { header('Location: ' . SITE_URL . '/admin/blog.php'); exit; }

$errors = [];
$data   = $row ?: ['title'=>'','slug'=>'','excerpt'=>'','content'=>'','image'=>'','status'=>'draft'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['title']   = trim($_POST['title']   ?? '');
    $data['slug']    = trim($_POST['slug']    ?? '') ?: slug($data['title']);
    $data['excerpt'] = trim($_POST['excerpt'] ?? '');
    $data['content'] = $_POST['content'] ?? '';
    $data['status']  = $_POST['status'] === 'published' ? 'published' : 'draft';

    if (!$data['title']) $errors[] = 'Title is required.';
    if (!$data['slug'])  $errors[] = 'Slug is required.';

    // Check slug uniqueness
    $slugCheck = db()->prepare("SELECT id FROM blog_posts WHERE slug=? AND id!=?");
    $slugCheck->execute([$data['slug'], $id]);
    if ($slugCheck->fetch()) $errors[] = 'This slug is already in use. Choose another.';

    if (!empty($_FILES['image']['name'])) {
        $path = upload_image($_FILES['image'], 'blog');
        if ($path) {
            if ($data['image'] && file_exists(__DIR__ . '/../' . $data['image'])) unlink(__DIR__ . '/../' . $data['image']);
            $data['image'] = $path;
        } else {
            $errors[] = 'Image upload failed.';
        }
    }

    if (!$errors) {
        $pub = $data['status'] === 'published' ? ($row['published_at'] ?? date('Y-m-d H:i:s')) : null;
        if ($id) {
            db()->prepare("UPDATE blog_posts SET title=?,slug=?,excerpt=?,content=?,image=?,status=?,published_at=? WHERE id=?")
               ->execute([$data['title'],$data['slug'],$data['excerpt'],$data['content'],$data['image'],$data['status'],$pub,$id]);
        } else {
            db()->prepare("INSERT INTO blog_posts (title,slug,excerpt,content,image,status,published_at) VALUES (?,?,?,?,?,?,?)")
               ->execute([$data['title'],$data['slug'],$data['excerpt'],$data['content'],$data['image'],$data['status'],$pub]);
        }
        header('Location: ' . SITE_URL . '/admin/blog.php?msg=saved'); exit;
    }
}
?>

<div class="page-header">
    <div><h1><?= $id ? 'Edit' : 'New' ?> Blog Post</h1></div>
    <a href="<?= SITE_URL ?>/admin/blog.php" class="btn btn-outline">← Back</a>
</div>

<?php foreach ($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>

<form method="POST" enctype="multipart/form-data">
<div class="blog-form-grid">

<div class="blog-form-main">
    <div class="card">
        <div class="card-header"><h3>Post Content</h3></div>
        <div class="card-body">
            <div class="form-group" style="margin-bottom:1.25rem;">
                <label>Title *</label>
                <input type="text" id="title" name="title" value="<?= e($data['title']) ?>" required>
            </div>
            <div class="form-group" style="margin-bottom:1.25rem;">
                <label>Slug *</label>
                <input type="text" id="slug" name="slug" value="<?= e($data['slug']) ?>">
                <span class="form-hint">URL: <?= SITE_URL ?>/blog/<em id="slug-preview"><?= e($data['slug']) ?></em></span>
            </div>
            <div class="form-group" style="margin-bottom:1.25rem;">
                <label>Excerpt</label>
                <textarea name="excerpt" rows="2" placeholder="Short summary shown in blog listings..."><?= e($data['excerpt']) ?></textarea>
            </div>
            <div class="form-group">
                <label>Content</label>
                <textarea name="content" id="post-content" rows="18" style="font-family:monospace;font-size:.85rem;"><?= e($data['content']) ?></textarea>
                <span class="form-hint">HTML is supported.</span>
            </div>
        </div>
    </div>
</div>

<div class="blog-form-side">
    <div class="card">
        <div class="card-header"><h3>Publish</h3></div>
        <div class="card-body">
            <div class="form-group" style="margin-bottom:1rem;">
                <label>Status</label>
                <select name="status">
                    <option value="draft"     <?= $data['status']==='draft'     ? 'selected' : '' ?>>Draft</option>
                    <option value="published" <?= $data['status']==='published' ? 'selected' : '' ?>>Published</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">Save Post</button>
            <a href="<?= SITE_URL ?>/admin/blog.php" class="btn btn-outline" style="width:100%;margin-top:.5rem;text-align:center;">Cancel</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3>Featured Image</h3></div>
        <div class="card-body">
            <?php if ($data['image']): ?>
            <img src="<?= SITE_URL ?>/<?= e($data['image']) ?>" id="img-preview" style="width:100%;border-radius:6px;margin-bottom:.75rem;">
            <?php else: ?>
            <img id="img-preview" style="display:none;width:100%;border-radius:6px;margin-bottom:.75rem;">
            <?php endif; ?>
            <input type="file" name="image" accept="image/*" data-preview="img-preview">
            <span class="form-hint" style="margin-top:.35rem;display:block;">JPG, PNG, WebP. Recommended: 1200×630px.</span>
        </div>
    </div>
</div>

</div>
</form>

<script>
document.getElementById('slug')?.addEventListener('input', function() {
    document.getElementById('slug-preview').textContent = this.value;
});
</script>

<?php admin_layout_end(); ?>
