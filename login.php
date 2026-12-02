<?php
require_once 'bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['login'] = true;
        $_SESSION['user'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['last_activity'] = time();
        $_SESSION['agent_hash'] = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? 'unknown');
        $pdo->prepare('UPDATE users SET login_count = login_count + 1 WHERE id = ?')->execute([$user['id']]);
        // Counter cookie hanya untuk demonstrasi; dapat dimanipulasi pengguna.
        $count = (int)($_COOKIE['login_count'] ?? 0) + 1;
        setcookie('login_count', (string)$count, ['expires'=>time()+30*24*3600,'path'=>'/','secure'=>!empty($_SERVER['HTTPS']),'httponly'=>true,'samesite'=>'Lax']);
        $_SESSION['flash'] = 'Login berhasil. Selamat datang, ' . $user['username'] . '!';
        header('Location: index.php'); exit;
    }
    $_SESSION['flash'] = 'Username atau password salah.';
    header('Location: login.php'); exit;
}
require 'header.php'; echo flashMessage();
?>
<h2>Login</h2><form method="post"><label>Username<br><input name="username" required autocomplete="username"></label><br><label>Password<br><input type="password" name="password" required autocomplete="current-password"></label><br><button type="submit">Login</button></form>
<div class="card"><b>Akun demo</b><br>admin / admin123<br>editor / editor123<br>viewer / viewer123</div>
<?php require 'footer.php'; ?>
