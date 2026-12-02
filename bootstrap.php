<?php
// Pengaturan cookie session sebelum session_start().
$isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax'
]);
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_start();
require_once __DIR__ . '/config.php';

// Idle timeout dua menit (Latihan 4).
if (!empty($_SESSION['login'])) {
    if (isset($_SESSION['last_activity']) && time() - $_SESSION['last_activity'] > 120) {
        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['flash'] = 'Sesi Anda berakhir karena tidak aktif selama 2 menit.';
        header('Location: login.php');
        exit;
    }
    $_SESSION['last_activity'] = time();

    // Fingerprint sederhana berdasarkan User-Agent (hanya lapisan tambahan).
    $currentAgent = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? 'unknown');
    if (isset($_SESSION['agent_hash']) && !hash_equals($_SESSION['agent_hash'], $currentAgent)) {
        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['flash'] = 'Sesi dihentikan karena informasi browser berubah.';
        header('Location: login.php');
        exit;
    }
}

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function flashMessage(): string {
    if (!isset($_SESSION['flash'])) return '';
    $message = e($_SESSION['flash']);
    unset($_SESSION['flash']);
    return '<p class="notice">' . $message . '</p>';
}
