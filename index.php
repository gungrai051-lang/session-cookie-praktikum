<?php require_once 'bootstrap.php'; require_once 'header.php'; ?>
<h2>Beranda</h2><?= flashMessage() ?>
<p>Proyek ini menggabungkan latihan Session, Cookie, keamanan session, RBAC, dan CRUD sederhana.</p>
<?php if (!empty($_SESSION['login'])): ?><p>Anda login sebagai <b><?= e($_SESSION['user']) ?></b> dengan role <b><?= e($_SESSION['role']) ?></b>.</p><?php else: ?><p>Anda belum login. Beberapa menu membutuhkan autentikasi.</p><?php endif; ?>
<?php if (!empty($_COOKIE['consent'])): ?><p>Terima kasih, persetujuan cookie sudah tersimpan.</p><?php else: ?><div class="cookie-banner">Website ini menggunakan cookie untuk preferensi tema dan pengalaman penggunaan. <a href="consent.php">Atur persetujuan</a></div><?php endif; ?>
<?php require 'footer.php'; ?>
