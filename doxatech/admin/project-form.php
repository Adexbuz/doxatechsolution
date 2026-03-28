<?php
require_once __DIR__ . '/../includes/admin_layout.php';
admin_layout_start('projects');

$id  = (int)($_GET['id'] ?? 0);
$row = $id ? db()->prepare("SELECT * FROM projects WHERE id=?") : null;
if ($row) { $row->execute([$id]); $row = $row->fetch(); }
if ($id && !$row) { header('Location: ' . SITE_URL . '/admin/projects.php'); exit; }

$errors = [];
$data   = $row ?: ['title'=>'','tag'=>'','description'=>'','highlights'=>'','image'=>'','sort_order'=>0];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['title']       = trim($_POST['title'] ?? '');
    $data['tag']         = trim($_POST['tag'] ?? '');
    $data['description'] = trim($_POST['description'] ?? '');
    $data['sort_order']  = (int)($_POST['sort_order'] ?? 0);
    $highlights          = array_filter(array_map('trim', explode("\n", $_POST['highlights'] ?? '')));
    $data['highlights']  = json_encode(array_values($highlights));

    if (!$data['title']) $errors[] = 'Title is required.';

    // Handle image upload
    if (!empty($_FILES['image']['name'])) {
        $path = upload_image($_FILES['image'], 'projects');
        if ($path) {
            if ($data['image'] && file_exists(__DIR__ . '/../' . $data['image'])) unlink(__DIR__ . '/../' . $data['image']);
            $data['image'] = $path;
        } else {
            $errors[] = 'Image upload failed. Use JPG, PNG, GIF, or WebP.';
        }
    }

    if (!$errors) {
        if ($id) {
            db()->prepare("UPDATE projects SET title=?,tag=?,description=?,highlights=?,image=?,sort_order=? WHERE id=?")
               ->execute([$data['title'],$data['tag'],$data['description'],$data['highlights'],$data['image'],$data['sort_order'],$id]);
        } else {
            db()->prepare("INSERT INTO projects (title,tag,description,highlights,image,sort_order) VALUES (?,?,?,?,?,?)")
               ->execute([$data['title'],$data['tag'],$data['description'],$data['highlights'],$data['image'],$data['sort_order']]);
        }
        header('Location: ' . SITE_URL . '/admin/projects.php?msg=saved'); exit;
    }
}

$highlights_text = $data['highlights'] ? implode("\n", json_decode($data['highlights'], true) ?: []) : '';
?>

<div class="page-header">
    <div><h1><?= $id ? 'Edit' : 'Add' ?> Project</h1></div>
    <a href="<?= SITE_URL ?>/admin/projects.php" class="btn btn-outline">← Back</a>
</div>

<?php foreach ($errors as $e): ?><div class="alert alert-danger"><?= e($e) ?></div><?php endforeach; ?>

<div class="card">
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="form-group full">
                    <label>Title *</label>
                    <input type="text" name="title" value="<?= e($data['title']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Tag / Category</label>
                    <input type="text" name="tag" value="<?= e($data['tag']) ?>" placeholder="e.g. Research, Framework, Consulting">
                </div>
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="<?= (int)$data['sort_order'] ?>" min="0">
                </div>
                <div class="form-group full">
                    <label>Description</label>
                    <textarea name="description" rows="4"><?= e($data['description']) ?></textarea>
                </div>
                <div class="form-group full">
                    <label>Highlights (one per line)</label>
                    <textarea name="highlights" rows="5" placeholder="Institutional infrastructure assessment&#10;Staff readiness evaluation model"><?= e($highlights_text) ?></textarea>
                    <span class="form-hint">Each line becomes a bullet point on the public page.</span>
                </div>
                <div class="form-group full">
                    <label>Project Image</label>
                    <?php if ($data['image']): ?>
                    <img src="<?= SITE_URL ?>/<?= e($data['image']) ?>" class="img-preview" id="img-preview" style="margin-bottom:.5rem;">
                    <?php else: ?>
                    <img id="img-preview" style="display:none;margin-bottom:.5rem;" class="img-preview">
                    <?php endif; ?>
                    <input type="file" name="image" accept="image/*" data-preview="img-preview">
                    <span class="form-hint">JPG, PNG, WebP. Recommended: 800×500px.</span>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Project</button>
                <a href="<?= SITE_URL ?>/admin/projects.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php admin_layout_end(); ?>
