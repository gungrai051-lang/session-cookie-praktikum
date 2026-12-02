<?php
require_once 'bootstrap.php';
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['agree'])) {
    setcookie('consent','yes',['expires'=>time()+365*24*3600,'path'=>'/','secure'=>!empty($_SERVER['HTTPS']),'httponly'=>true,'samesite'=>'Lax']);
    header('Location: index.php'); exit;
}
require 'header.php'; ?>
<h2>Persetujuan Cookie</h2><?php if (empty($_COOKIE['consent'])): ?><div class="cookie-banner">Cookie digunakan untuk mengingat tema dan nama pengunjung. Apakah Anda setuju?</div><form method="post"><button name="agree" value="1">Setuju</button></form><?php else: ?><p>Persetujuan telah tersimpan untuk satu tahun.</p><?php endif; ?>
<?php require 'footer.php'; ?>
