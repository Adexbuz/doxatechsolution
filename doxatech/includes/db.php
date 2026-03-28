<?php
require_once __DIR__ . '/config.php';

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

// Load site settings from DB into a global array (fails gracefully if DB not ready)
function get_settings(): array {
    static $settings = null;
    if ($settings !== null) return $settings;
    try {
        $rows = db()->query('SELECT `key`, `value` FROM settings')->fetchAll();
        $settings = array_column($rows, 'value', 'key');
    } catch (Throwable) {
        $settings = [];
    }
    return $settings;
}

function setting(string $key, string $default = ''): string {
    return get_settings()[$key] ?? $default;
}
