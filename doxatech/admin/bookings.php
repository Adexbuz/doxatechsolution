<?php
require_once __DIR__ . '/../includes/admin_layout.php';
admin_layout_start('bookings');

// Handle status change
if (isset($_GET['status'], $_GET['id'])) {
    $allowed = ['pending','confirmed','cancelled'];
    if (in_array($_GET['status'], $allowed)) {
        db()->prepare("UPDATE bookings SET status=? WHERE id=?")->execute([$_GET['status'], (int)$_GET['id']]);
    }
    header('Location: ' . SITE_URL . '/admin/bookings.php?msg=updated'); exit;
}

if (isset($_GET['delete'])) {
    db()->prepare("DELETE FROM bookings WHERE id=?")->execute([(int)$_GET['delete']]);
    header('Location: ' . SITE_URL . '/admin/bookings.php?msg=deleted'); exit;
}

$flash = match($_GET['msg'] ?? '') {
    'saved'   => ['success', 'Booking saved.'],
    'updated' => ['success', 'Booking status updated.'],
    'deleted' => ['danger',  'Booking deleted.'],
    default   => null,
};

// Calendar month
$month = (int)($_GET['month'] ?? date('n'));
$year  = (int)($_GET['year']  ?? date('Y'));
if ($month < 1) { $month = 12; $year--; }
if ($month > 12){ $month = 1;  $year++; }
$firstDay   = mktime(0,0,0,$month,1,$year);
$daysInMonth= (int)date('t', $firstDay);
$startDow   = (int)date('N', $firstDay); // 1=Mon

// Fetch bookings for this month
$stmt = db()->prepare("SELECT * FROM bookings WHERE MONTH(date)=? AND YEAR(date)=? ORDER BY date,time");
$stmt->execute([$month, $year]);
$month_bookings = [];
foreach ($stmt->fetchAll() as $b) {
    $month_bookings[(int)date('j', strtotime($b['date']))][] = $b;
}

// All bookings list
$all_bookings = db()->query("SELECT * FROM bookings ORDER BY date DESC, time DESC")->fetchAll();
$status_colors = ['pending'=>'warning','confirmed'=>'success','cancelled'=>'muted'];
?>

<div class="page-header">
    <div><h1>Bookings</h1><p>Manage consultation appointments and scheduling.</p></div>
    <a href="<?= SITE_URL ?>/admin/booking-form.php" class="btn btn-primary">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
        Add Booking
    </a>
</div>

<?php if ($flash): ?><div class="alert alert-<?= $flash[0] ?>"><?= $flash[1] ?></div><?php endif; ?>

<!-- Calendar -->
<div class="card">
    <div class="card-header">
        <h3><?= date('F Y', $firstDay) ?></h3>
        <div style="display:flex;gap:.5rem;">
            <a href="?month=<?= $month-1 ?>&year=<?= $year ?>" class="btn btn-sm btn-outline">‹ Prev</a>
            <a href="?month=<?= date('n') ?>&year=<?= date('Y') ?>" class="btn btn-sm btn-outline">Today</a>
            <a href="?month=<?= $month+1 ?>&year=<?= $year ?>" class="btn btn-sm btn-outline">Next ›</a>
        </div>
    </div>
    <div class="card-body" style="padding:1rem;">
        <div class="cal-grid">
            <?php foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $d): ?>
            <div class="cal-day-header"><?= $d ?></div>
            <?php endforeach; ?>
            <?php
            // Empty cells before first day
            for ($i = 1; $i < $startDow; $i++) echo '<div class="cal-day other-month"></div>';
            $today = (int)date('j'); $todayM = (int)date('n'); $todayY = (int)date('Y');
            for ($d = 1; $d <= $daysInMonth; $d++):
                $isToday = ($d === $today && $month === $todayM && $year === $todayY);
            ?>
            <div class="cal-day <?= $isToday ? 'today' : '' ?>">
                <div class="cal-day-num"><?= $d ?></div>
                <?php foreach ($month_bookings[$d] ?? [] as $b): ?>
                <div class="cal-event <?= $b['status'] ?>" title="<?= e($b['name']) ?> — <?= substr($b['time'],0,5) ?>">
                    <?= substr($b['time'],0,5) ?> <?= e(explode(' ',$b['name'])[0]) ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endfor;
            // Trailing empty cells
            $endDow = (int)date('N', mktime(0,0,0,$month,$daysInMonth,$year));
            for ($i = $endDow; $i < 7; $i++) echo '<div class="cal-day other-month"></div>';
            ?>
        </div>
    </div>
</div>

<!-- Bookings Table -->
<div class="card">
    <div class="card-header"><h3>All Bookings</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Service</th><th>Date & Time</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if ($all_bookings): foreach ($all_bookings as $b): ?>
            <tr>
                <td><strong><?= e($b['name']) ?></strong><?php if ($b['organisation']): ?><br><span style="font-size:.78rem;color:var(--muted)"><?= e($b['organisation']) ?></span><?php endif; ?></td>
                <td><a href="mailto:<?= e($b['email']) ?>"><?= e($b['email']) ?></a></td>
                <td style="font-size:.85rem;"><?= e($b['service'] ?: '—') ?></td>
                <td style="font-size:.85rem;"><?= date('d M Y', strtotime($b['date'])) ?><br><?= substr($b['time'],0,5) ?></td>
                <td><span class="badge badge-<?= $status_colors[$b['status']] ?>"><?= $b['status'] ?></span></td>
                <td class="td-actions">
                    <a href="<?= SITE_URL ?>/admin/booking-form.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline">Edit</a>
                    <?php if ($b['status'] === 'pending'): ?>
                    <a href="?status=confirmed&id=<?= $b['id'] ?>" class="btn btn-sm btn-success">Confirm</a>
                    <a href="?status=cancelled&id=<?= $b['id'] ?>" class="btn btn-sm btn-outline" style="color:var(--danger);border-color:var(--danger)">Cancel</a>
                    <?php endif; ?>
                    <button class="btn btn-sm btn-danger" onclick="confirmDelete('<?= SITE_URL ?>/admin/bookings.php?delete=<?= $b['id'] ?>','<?= e(addslashes($b['name'])) ?>')">Delete</button>
                </td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="6" style="text-align:center;padding:2rem;color:var(--muted);">No bookings yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal-overlay" id="confirm-modal">
    <div class="modal-box">
        <h3>Delete Booking</h3>
        <p>Delete booking for <strong class="confirm-label"></strong>?</p>
        <div class="modal-actions">
            <button class="btn btn-outline confirm-no">Cancel</button>
            <button class="btn btn-danger confirm-yes">Delete</button>
        </div>
    </div>
</div>

<?php admin_layout_end(); ?>
