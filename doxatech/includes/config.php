<?php
// ─── Database ─────────────────────────────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_NAME', 'doxatech');
define('DB_USER', 'root');   // ← update for production
define('DB_PASS', '');        // ← update for production
define('DB_CHARSET', 'utf8mb4');

// ─── Site Defaults (overridden by DB settings when available) ─────────────────
define('SITE_NAME',    'Doxatech Solutions');
define('SITE_URL',     'http://localhost/doxatech');

// ─── Admin Auth ───────────────────────────────────────────────────────────────
define('ADMIN_EMAIL',    'admin@doxatech.com');
define('ADMIN_PASSWORD', 'ChangeMe@2025');   // plain text; switch to hash before go-live

// ─── Session ──────────────────────────────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ─── Helpers ──────────────────────────────────────────────────────────────────
function is_admin_logged_in(): bool {
    return !empty($_SESSION['admin_logged_in']);
}

function require_admin_login(): void {
    if (!is_admin_logged_in()) {
        header('Location: ' . SITE_URL . '/admin/login.php');
        exit;
    }
}

function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function slug(string $s): string {
    return strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $s), '-'));
}

function upload_image(array $file, string $subdir = 'media'): string|false {
    $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
    if (!in_array($file['type'], $allowed) || $file['error'] !== UPLOAD_ERR_OK) return false;
    $ext  = pathinfo($file['name'], PATHINFO_EXTENSION);
    $name = uniqid('img_', true) . '.' . $ext;
    $dir  = __DIR__ . '/../assets/uploads/' . $subdir . '/';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    return move_uploaded_file($file['tmp_name'], $dir . $name)
        ? 'assets/uploads/' . $subdir . '/' . $name
        : false;
}
