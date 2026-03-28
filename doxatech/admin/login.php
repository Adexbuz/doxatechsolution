<?php
require_once __DIR__ . '/../includes/config.php';

if (is_admin_logged_in()) {
    header('Location: ' . SITE_URL . '/admin/dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');
    if ($email === ADMIN_EMAIL && $password === ADMIN_PASSWORD) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_email']     = $email;
        header('Location: ' . SITE_URL . '/admin/dashboard.php');
        exit;
    }
    $error = 'Invalid email or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Admin Login | <?= SITE_NAME ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">
<style>
body { background: linear-gradient(135deg,#0d1b3e 0%,#162550 100%); display:flex; align-items:center; justify-content:center; min-height:100vh; }
.login-card { background:#fff; border-radius:12px; padding:2.5rem; width:100%; max-width:400px; box-shadow:0 8px 40px rgba(0,0,0,.3); }
.login-brand { text-align:center; margin-bottom:2rem; }
.login-brand .main { font-family:'Playfair Display',serif; font-size:1.6rem; color:#0d1b3e; }
.login-brand .sub  { font-family:'Playfair Display',serif; font-size:1.6rem; color:#c9a84c; }
.login-card h2 { text-align:center; font-size:1.2rem; margin-bottom:.35rem; }
.login-card .sub-text { text-align:center; color:#6b7a99; font-size:.85rem; margin-bottom:1.75rem; }
.back-link { text-align:center; margin-top:1.25rem; font-size:.82rem; }
.back-link a { color:#6b7a99; }
</style>
</head>
<body>
<div class="login-card">
    <div class="login-brand"><span class="main">Doxatech</span><span class="sub"> Admin</span></div>
    <h2>Sign In</h2>
    <p class="sub-text">Restricted area. Authorised personnel only.</p>

    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <form method="POST">
        <div class="form-group" style="margin-bottom:1rem;">
            <label>Email Address</label>
            <input type="email" name="email" required autofocus value="<?= e($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group" style="margin-bottom:1.25rem;">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;padding:.7rem;font-size:.95rem;">Sign In</button>
    </form>
    <div class="back-link"><a href="<?= SITE_URL ?>/">← Back to Website</a></div>
</div>
</body>
</html>
