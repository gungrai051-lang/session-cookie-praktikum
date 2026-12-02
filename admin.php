<?php require_once 'auth.php'; wajibRole(['admin']); require 'header.php'; ?>
<h2>Halaman Admin</h2><p>Hanya role admin yang dapat membuka halaman ini.</p><p>Anda login sebagai <?= e($_SESSION['user']) ?>.</p>
<?php require 'footer.php'; ?>
