<?php
require_once __DIR__ . '/bootstrap.php';
function wajibLogin(): void {
    if (empty($_SESSION['login'])) {
        $_SESSION['flash'] = 'Silakan login terlebih dahulu.';
        header('Location: login.php');
        exit;
    }
}
function wajibRole(array $boleh): void {
    wajibLogin();
    if (!in_array($_SESSION['role'] ?? '', $boleh, true)) {
        http_response_code(403);
        exit('403 - Akses ditolak. Role Anda tidak memiliki izin membuka halaman ini.');
    }
}
