<?php
require_once 'bootstrap.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name = trim($_POST['nama'] ?? '');
    if ($name !== '') setcookie('nama_pengunjung',$name,['expires'=>time()+30*24*3600,'path'=>'/','secure'=>!empty($_SERVER['HTTPS']),'httponly'=>true,'samesite'=>'Lax']);
    if (isset($_POST['reset'])) setcookie('nama_pengunjung','',['expires'=>time()-3600,'path'=>'/','secure'=>!empty($_SERVER['HTTPS']),'httponly'=>true,'samesite'=>'Lax']);
    header('Location: visitor.php'); exit;
}
require 'header.php'; ?>
<h2>Sapaan Pengunjung</h2><?php if (!empty($_COOKIE['nama_pengunjung'])): ?><p>Selamat datang kembali, <b><?= e($_COOKIE['nama_pengunjung']) ?></b>.</p><?php else: ?><p>Masukkan nama agar website dapat menyapa saat Anda kembali.</p><?php endif; ?><form method="post"><input name="nama" placeholder="Nama pengunjung" required><button>Simpan Nama</button><button name="reset" value="1">Hapus Nama</button></form>
<?php require 'footer.php'; ?>
