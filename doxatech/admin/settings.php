<?php
require_once __DIR__ . '/../includes/admin_layout.php';
admin_layout_start('settings');

$flash = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = db()->prepare("UPDATE settings SET value=? WHERE `key`=?");
    foreach ($_POST['settings'] as $key => $value) {
        $stmt->execute([trim($value), $key]);
    }
    $flash = ['success', 'Settings saved successfully.'];
}

$settings = db()->query("SELECT * FROM settings ORDER BY id")->fetchAll();
// Group by section
$groups = [
    'Site Identity'  => ['site_name','site_tagline','site_url'],
    'Contact Details'=> ['contact_phone','contact_email','contact_linkedin'],
    'Homepage'       => ['hero_title','hero_subtitle','about_bio','stat_1_number','stat_1_label','stat_2_number','stat_2_label','stat_3_number','stat_3_label'],
    'Footer & SEO'   => ['footer_text','meta_keywords','google_analytics'],
];
$settings_map = array_column($settings, null, 'key');
?>

<div class="page-header">
    <div><h1>Site Settings</h1><p>Update your website content and configuration without editing code.</p></div>
</div>

<?php if ($flash): ?><div class="alert alert-<?= $flash[0] ?>"><?= $flash[1] ?></div><?php endif; ?>

<form method="POST">
<?php foreach ($groups as $group => $keys): ?>
<div class="card">
    <div class="card-header"><h3><?= $group ?></h3></div>
    <div class="card-body">
        <div class="form-grid">
        <?php foreach ($keys as $key):
            $s = $settings_map[$key] ?? null;
            if (!$s) continue;
            $isTextarea = $s['type'] === 'textarea';
            $isWide = in_array($key, ['hero_subtitle','about_bio','meta_keywords']);
        ?>
        <div class="form-group <?= ($isTextarea || $isWide) ? 'full' : '' ?>">
            <label><?= e($s['label']) ?></label>
            <?php if ($isTextarea): ?>
            <textarea name="settings[<?= e($key) ?>]" rows="4"><?= e($s['value']) ?></textarea>
            <?php else: ?>
            <input type="<?= $s['type'] === 'email' ? 'email' : 'text' ?>" name="settings[<?= e($key) ?>]" value="<?= e($s['value']) ?>">
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endforeach; ?>

<div class="card">
    <div class="card-header"><h3>Admin Password</h3></div>
    <div class="card-body">
        <p style="color:var(--muted);font-size:.875rem;">To change the admin password, edit <code>includes/config.php</code> and update <code>ADMIN_PASSWORD</code>. Before going live, switch to <code>password_hash()</code> — see README for instructions.</p>
    </div>
</div>

<div style="margin-bottom:2rem;">
    <button type="submit" class="btn btn-primary" style="padding:.7rem 2rem;">Save All Settings</button>
</div>
</form>

<?php admin_layout_end(); ?>
