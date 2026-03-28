<?php
require_once __DIR__ . '/../includes/admin_layout.php';
admin_layout_start('media');

if (isset($_GET['delete'])) {
    $stmt = db()->prepare("SELECT path FROM media WHERE id=?");
    $stmt->execute([(int)$_GET['delete']]);
    $path = $stmt->fetchColumn();
    if ($path && file_exists(__DIR__ . '/../' . $path)) unlink(__DIR__ . '/../' . $path);
    db()->prepare("DELETE FROM media WHERE id=?")->execute([(int)$_GET['delete']]);
    header('Location: ' . SITE_URL . '/admin/media.php?msg=deleted'); exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_FILES['files']['name'][0])) {
    $uploaded = 0;
    $count = count($_FILES['files']['name']);
    for ($i = 0; $i < $count; $i++) {
        $file = [
            'name'     => $_FILES['files']['name'][$i],
            'type'     => $_FILES['files']['type'][$i],
            'tmp_name' => $_FILES['files']['tmp_name'][$i],
            'error'    => $_FILES['files']['error'][$i],
            'size'     => $_FILES['files']['size'][$i],
        ];
        $path = upload_image($file, 'media');
        if ($path) {
            db()->prepare("INSERT INTO media (filename,path,mime_type,size,alt_text) VALUES (?,?,?,?,?)")
               ->execute([$file['name'], $path, $file['type'], $file['size'], '']);
            $uploaded++;
        } else {
            $errors[] = 'Failed to upload: ' . e($file['name']);
        }
    }
    if ($uploaded) header('Location: ' . SITE_URL . '/admin/media.php?msg=uploaded&count=' . $uploaded);
    exit;
}

$flash = match($_GET['msg'] ?? '') {
    'uploaded'=> ['success', ($_GET['count'] ?? 1) . ' file(s) uploaded successfully.'],
    'deleted' => ['danger',  'File deleted.'],
    default   => null,
};

$media = db()->query("SELECT * FROM media ORDER BY created_at DESC")->fetchAll();
?>

<div class="page-header">
    <div><h1>Media Library</h1><p>Upload and manage images for your website.</p></div>
</div>

<?php if ($flash): ?><div class="alert alert-<?= $flash[0] ?>"><?= $flash[1] ?></div><?php endif; ?>
<?php foreach ($errors as $err): ?><div class="alert alert-danger"><?= $err ?></div><?php endforeach; ?>

<div class="card">
    <div class="card-header"><h3>Upload Images</h3></div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Select Files (JPG, PNG, GIF, WebP)</label>
                <input type="file" name="files[]" accept="image/*" multiple>
                <span class="form-hint">You can select multiple files at once.</span>
            </div>
            <div class="form-actions" style="margin-top:1rem;padding-top:0;border-top:none;">
                <button type="submit" class="btn btn-primary">Upload</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3>All Media (<?= count($media) ?> files)</h3></div>
    <div class="card-body">
        <?php if ($media): ?>
        <div class="media-grid">
            <?php foreach ($media as $m): ?>
            <div class="media-item">
                <img src="<?= SITE_URL ?>/<?= e($m['path']) ?>" alt="<?= e($m['alt_text']) ?>" loading="lazy">
                <div class="media-item-info">
                    <p title="<?= e($m['filename']) ?>"><?= e(mb_strimwidth($m['filename'],0,20,'…')) ?></p>
                    <p><?= $m['size'] ? round($m['size']/1024,1) . ' KB' : '' ?></p>
                </div>
                <button class="del-btn" onclick="confirmDelete('<?= SITE_URL ?>/admin/media.php?delete=<?= $m['id'] ?>','<?= e(addslashes($m['filename'])) ?>')">✕</button>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <p style="color:var(--muted);text-align:center;padding:2rem;">No media uploaded yet.</p>
        <?php endif; ?>
    </div>
</div>

<div class="modal-overlay" id="confirm-modal">
    <div class="modal-box">
        <h3>Delete File</h3>
        <p>Delete <strong class="confirm-label"></strong>? This cannot be undone.</p>
        <div class="modal-actions">
            <button class="btn btn-outline confirm-no">Cancel</button>
            <button class="btn btn-danger confirm-yes">Delete</button>
        </div>
    </div>
</div>

<?php admin_layout_end(); ?>
