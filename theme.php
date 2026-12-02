<?php
require_once 'bootstrap.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $theme = $_POST['tema'] ?? 'terang';
    if (in_array($theme,['terang','gelap'],true)) setcookie('tema',$theme,['expires'=>time()+30*24*3600,'path'=>'/','secure'=>!empty($_SERVER['HTTPS']),'httponly'=>true,'samesite'=>'Lax']);
    if (isset($_POST['reset'])) setcookie('tema','',['expires'=>time()-3600,'path'=>'/','secure'=>!empty($_SERVER['HTTPS']),'httponly'=>true,'samesite'=>'Lax']);
    header('Location: theme.php'); exit;
}
require 'header.php'; ?>
<h2>Pilihan Tema Cookie</h2><p>Tema saat ini: <b><?= e($_COOKIE['tema'] ?? 'terang (default)') ?></b></p><form method="post"><select name="tema"><option value="terang">Terang</option><option value="gelap">Gelap</option></select><button>Simpan Tema 30 Hari</button><button name="reset" value="1">Reset Cookie</button></form>
<?php require 'footer.php'; ?>
