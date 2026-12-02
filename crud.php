<?php
require_once 'auth.php'; wajibRole(['admin','editor']);
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $action=$_POST['action']??'';
    if ($action==='create') { $title=trim($_POST['title']??'');$desc=trim($_POST['description']??'');if($title!==''&&$desc!==''){$s=$pdo->prepare('INSERT INTO items(title,description,created_by) VALUES(?,?,?)');$s->execute([$title,$desc,$_SESSION['user']]);} }
    if ($action==='delete' && $_SESSION['role']==='admin') $pdo->prepare('DELETE FROM items WHERE id=?')->execute([(int)($_POST['id']??0)]);
    header('Location: crud.php');exit;
}
$items=$pdo->query('SELECT * FROM items ORDER BY id DESC')->fetchAll();
require 'header.php'; ?>
<h2>CRUD Sederhana</h2><p>Admin dan Editor dapat menambah data. Hanya Admin dapat menghapus data.</p>
<form method="post"><input type="hidden" name="action" value="create"><input name="title" placeholder="Judul" required><br><textarea name="description" placeholder="Deskripsi" required></textarea><br><button>Simpan</button></form>
<table><tr><th>ID</th><th>Judul</th><th>Deskripsi</th><th>Dibuat oleh</th><th>Aksi</th></tr><?php foreach($items as $item): ?><tr><td><?= (int)$item['id'] ?></td><td><?= e($item['title']) ?></td><td><?= e($item['description']) ?></td><td><?= e($item['created_by']) ?></td><td><?php if($_SESSION['role']==='admin'): ?><form method="post"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$item['id'] ?>"><button>Hapus</button></form><?php else: ?>- Lihat saja<?php endif; ?></td></tr><?php endforeach; ?></table>
<?php require 'footer.php'; ?>
