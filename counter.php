<?php
require_once 'bootstrap.php';
$_SESSION['visit_count'] = (int)($_SESSION['visit_count'] ?? 0) + 1;
if (isset($_POST['reset'])) $_SESSION['visit_count'] = 0;
require 'header.php';
?>
<h2>Counter Kunjungan Session</h2><p>Anda mengunjungi halaman ini <?= (int)$_SESSION['visit_count'] ?> kali selama session ini.</p><form method="post"><button name="reset" value="1">Reset Counter</button></form>
<?php require 'footer.php'; ?>
