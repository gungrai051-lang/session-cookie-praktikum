<?php
require_once __DIR__ . '/bootstrap.php';
$theme = $_COOKIE['tema'] ?? 'terang';
if (!in_array($theme, ['terang', 'gelap'], true)) $theme = 'terang';
$visitor = $_COOKIE['nama_pengunjung'] ?? '';
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Praktikum Session dan Cookie</title>
<style>
:root{font-family:Arial,sans-serif}body{margin:0;background:#f2f5fa;color:#202938}.dark{background:#172033;color:#edf2f7}.wrap{max-width:980px;margin:30px auto;padding:22px;background:rgba(255,255,255,.94);border-radius:14px}.dark .wrap{background:#263349;color:#edf2f7}nav{display:flex;gap:12px;flex-wrap:wrap;margin:15px 0 22px}a{color:#1456a0}.dark a{color:#9bc8ff}input,select,textarea,button{padding:9px;margin:5px 0;border:1px solid #aab4c3;border-radius:6px}button{cursor:pointer;background:#2457a7;color:white;border:0}.notice{background:#fff1c7;color:#654800;padding:12px;border-radius:7px}.card{border:1px solid #ccd5e2;padding:14px;margin:12px 0;border-radius:9px}.dark .card{border-color:#52627a}.cookie-banner{background:#fff1c7;color:#3d3215;padding:14px;border-radius:8px;margin:14px 0}table{border-collapse:collapse;width:100%}td,th{border:1px solid #aab4c3;padding:9px;text-align:left}
</style></head><body class="<?= $theme === 'gelap' ? 'dark' : '' ?>"><main class="wrap"><h1>Praktikum Session dan Cookie</h1>
<nav><a href="index.php">Beranda</a><a href="counter.php">Counter Session</a><a href="cart.php">Keranjang</a><a href="theme.php">Tema</a><a href="visitor.php">Sapaan</a><a href="consent.php">Persetujuan</a><a href="crud.php">CRUD</a><a href="admin.php">Admin</a><a href="editor.php">Editor</a><a href="login.php">Login</a><a href="logout.php">Logout</a></nav>
