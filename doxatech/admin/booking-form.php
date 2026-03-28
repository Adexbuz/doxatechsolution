<?php
require_once __DIR__ . '/../includes/admin_layout.php';
admin_layout_start('bookings');

$id  = (int)($_GET['id'] ?? 0);
$row = $id ? db()->prepare("SELECT * FROM bookings WHERE id=?") : null;
if ($row) { $row->execute([$id]); $row = $row->fetch(); }
if ($id && !$row) { header('Location: ' . SITE_URL . '/admin/bookings.php'); exit; }

$errors = [];
$data   = $row ?: ['name'=>'','email'=>'','phone'=>'','organisation'=>'','service'=>'','date'=>'','time'=>'09:00','notes'=>'','status'=>'pending'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['name','email','phone','organisation','service','date','time','notes','status'] as $f) {
        $data[$f] = trim($_POST[$f] ?? '');
    }
    if (!$data['name'])  $errors[] = 'Name is required.';
    if (!$data['email'] || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
    if (!$data['date'])  $errors[] = 'Date is required.';
    if (!$data['time'])  $errors[] = 'Time is required.';

    if (!$errors) {
        if ($id) {
            db()->prepare("UPDATE bookings SET name=?,email=?,phone=?,organisation=?,service=?,date=?,time=?,notes=?,status=? WHERE id=?")
               ->execute([$data['name'],$data['email'],$data['phone'],$data['organisation'],$data['service'],$data['date'],$data['time'],$data['notes'],$data['status'],$id]);
        } else {
            db()->prepare("INSERT INTO bookings (name,email,phone,organisation,service,date,time,notes,status) VALUES (?,?,?,?,?,?,?,?,?)")
               ->execute([$data['name'],$data['email'],$data['phone'],$data['organisation'],$data['service'],$data['date'],$data['time'],$data['notes'],$data['status']]);
        }
        header('Location: ' . SITE_URL . '/admin/bookings.php?msg=saved'); exit;
    }
}

$services_list = db()->query("SELECT title FROM services ORDER BY sort_order")->fetchAll(PDO::FETCH_COLUMN);
?>

<div class="page-header">
    <div><h1><?= $id ? 'Edit' : 'Add' ?> Booking</h1></div>
    <a href="<?= SITE_URL ?>/admin/bookings.php" class="btn btn-outline">← Back</a>
</div>

<?php foreach ($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>

<div class="card">
    <div class="card-body">
        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="name" value="<?= e($data['name']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" value="<?= e($data['email']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" value="<?= e($data['phone']) ?>">
                </div>
                <div class="form-group">
                    <label>Organisation</label>
                    <input type="text" name="organisation" value="<?= e($data['organisation']) ?>">
                </div>
                <div class="form-group">
                    <label>Service</label>
                    <select name="service">
                        <option value="">— Select service —</option>
                        <?php foreach ($services_list as $s): ?>
                        <option value="<?= e($s) ?>" <?= $data['service']===$s ? 'selected' : '' ?>><?= e($s) ?></option>
                        <?php endforeach; ?>
                        <option value="General Consultation" <?= $data['service']==='General Consultation' ? 'selected' : '' ?>>General Consultation</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <?php foreach (['pending','confirmed','cancelled'] as $s): ?>
                        <option value="<?= $s ?>" <?= $data['status']===$s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Date *</label>
                    <input type="date" name="date" value="<?= e($data['date']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Time *</label>
                    <input type="time" name="time" value="<?= e($data['time']) ?>" required>
                </div>
                <div class="form-group full">
                    <label>Notes</label>
                    <textarea name="notes" rows="3"><?= e($data['notes']) ?></textarea>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Booking</button>
                <a href="<?= SITE_URL ?>/admin/bookings.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php admin_layout_end(); ?>
