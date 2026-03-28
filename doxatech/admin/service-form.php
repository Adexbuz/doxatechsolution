<?php
require_once __DIR__ . '/../includes/admin_layout.php';
admin_layout_start('services');

$id  = (int)($_GET['id'] ?? 0);
$row = $id ? db()->prepare("SELECT * FROM services WHERE id=?") : null;
if ($row) { $row->execute([$id]); $row = $row->fetch(); }
if ($id && !$row) { header('Location: ' . SITE_URL . '/admin/services.php'); exit; }

$errors = [];
$data   = $row ?: ['title'=>'','description'=>'','bullet_points'=>'','sort_order'=>0];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['title']        = trim($_POST['title'] ?? '');
    $data['description']  = trim($_POST['description'] ?? '');
    $data['sort_order']   = (int)($_POST['sort_order'] ?? 0);
    $bullets              = array_filter(array_map('trim', explode("\n", $_POST['bullet_points'] ?? '')));
    $data['bullet_points']= json_encode(array_values($bullets));

    if (!$data['title']) $errors[] = 'Title is required.';

    if (!$errors) {
        if ($id) {
            db()->prepare("UPDATE services SET title=?,description=?,bullet_points=?,sort_order=? WHERE id=?")
               ->execute([$data['title'],$data['description'],$data['bullet_points'],$data['sort_order'],$id]);
        } else {
            db()->prepare("INSERT INTO services (title,description,bullet_points,sort_order) VALUES (?,?,?,?)")
               ->execute([$data['title'],$data['description'],$data['bullet_points'],$data['sort_order']]);
        }
        header('Location: ' . SITE_URL . '/admin/services.php?msg=saved'); exit;
    }
}

$bullets_text = $data['bullet_points'] ? implode("\n", json_decode($data['bullet_points'], true) ?: []) : '';
?>

<div class="page-header">
    <div><h1><?= $id ? 'Edit' : 'Add' ?> Service</h1></div>
    <a href="<?= SITE_URL ?>/admin/services.php" class="btn btn-outline">← Back</a>
</div>

<?php foreach ($errors as $e): ?><div class="alert alert-danger"><?= e($e) ?></div><?php endforeach; ?>

<div class="card">
    <div class="card-body">
        <form method="POST">
            <div class="form-grid">
                <div class="form-group full">
                    <label>Service Title *</label>
                    <input type="text" name="title" value="<?= e($data['title']) ?>" required>
                </div>
                <div class="form-group full">
                    <label>Description</label>
                    <textarea name="description" rows="3"><?= e($data['description']) ?></textarea>
                </div>
                <div class="form-group full">
                    <label>Bullet Points (one per line)</label>
                    <textarea name="bullet_points" rows="6" placeholder="Technology needs assessment & audit&#10;Digital transformation roadmaps"><?= e($bullets_text) ?></textarea>
                    <span class="form-hint">Each line becomes a bullet point on the Services page.</span>
                </div>
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="<?= (int)$data['sort_order'] ?>" min="0">
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Service</button>
                <a href="<?= SITE_URL ?>/admin/services.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php admin_layout_end(); ?>
