<?php
require_once 'bootstrap.php';
$products = $pdo->query('SELECT * FROM products')->fetchAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['product_id'] ?? 0); $qty = max(1, min(99, (int)($_POST['qty'] ?? 1)));
    if (isset($_POST['remove'])) unset($_SESSION['cart'][$id]);
    elseif (isset($_POST['clear'])) unset($_SESSION['cart']);
    elseif (isset($_POST['add']) && $id > 0) $_SESSION['cart'][$id] = min(99, (int)($_SESSION['cart'][$id] ?? 0) + $qty);
    header('Location: cart.php'); exit;
}
$cart = $_SESSION['cart'] ?? []; $total = 0;
require 'header.php';
?>
<h2>Keranjang Belanja (Session)</h2><h3>Daftar Produk</h3>
<?php foreach ($products as $p): ?><div class="card"><b><?= e($p['name']) ?></b> — Rp<?= number_format($p['price'],0,',','.') ?><form method="post"><input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>"><input type="number" name="qty" value="1" min="1" max="99"><button name="add">Tambah</button></form></div><?php endforeach; ?>
<h3>Isi Keranjang</h3><table><tr><th>Produk</th><th>Jumlah</th><th>Subtotal</th><th>Aksi</th></tr>
<?php foreach ($cart as $id=>$qty): $q=$pdo->prepare('SELECT * FROM products WHERE id=?');$q->execute([(int)$id]);$p=$q->fetch();if(!$p)continue;$subtotal=$p['price']*(int)$qty;$total+=$subtotal; ?><tr><td><?= e($p['name']) ?></td><td><?= (int)$qty ?></td><td>Rp<?= number_format($subtotal,0,',','.') ?></td><td><form method="post"><input type="hidden" name="product_id" value="<?= (int)$id ?>"><button name="remove">Hapus</button></form></td></tr><?php endforeach; ?>
</table><p><b>Total: Rp<?= number_format($total,0,',','.') ?></b></p><form method="post"><button name="clear">Kosongkan Keranjang</button></form>
<?php require 'footer.php'; ?>
