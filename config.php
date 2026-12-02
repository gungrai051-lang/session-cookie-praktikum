<?php
// Konfigurasi dasar dan koneksi database SQLite.
$dbFile = __DIR__ . '/database.sqlite';
$pdo = new PDO('sqlite:' . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$pdo->exec('CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    role TEXT NOT NULL CHECK(role IN ("admin", "editor", "viewer")),
    login_count INTEGER NOT NULL DEFAULT 0
)');
$pdo->exec('CREATE TABLE IF NOT EXISTS products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    price INTEGER NOT NULL
)');
$pdo->exec('CREATE TABLE IF NOT EXISTS items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    description TEXT NOT NULL,
    created_by INTEGER,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
)');

// Akun demo dibuat otomatis jika belum tersedia. Ganti password untuk penggunaan nyata.
$seed = [
    ['admin', 'admin123', 'admin'],
    ['editor', 'editor123', 'editor'],
    ['viewer', 'viewer123', 'viewer'],
];
$insertUser = $pdo->prepare('INSERT OR IGNORE INTO users (username, password, role) VALUES (?, ?, ?)');
foreach ($seed as [$username, $password, $role]) {
    $insertUser->execute([$username, password_hash($password, PASSWORD_DEFAULT), $role]);
}
$products = [
    ['Buku Catatan', 15000], ['Pulpen', 5000], ['Tas', 85000], ['Flashdisk', 60000]
];
$countProducts = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
if ($countProducts === 0) {
    $insertProduct = $pdo->prepare('INSERT INTO products (name, price) VALUES (?, ?)');
    foreach ($products as $product) $insertProduct->execute($product);
}
