<?php
require_once __DIR__ . '/../config/koneksi.php';
if (!empty($_SESSION['admin'])) { header('Location: ../admin/dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $conn->prepare('SELECT id_admin, username, password FROM admin WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();
    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = ['id' => $admin['id_admin'], 'username' => $admin['username']];
        header('Location: ../admin/dashboard.php'); exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login - POS Kantin</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body class="login-page"><main class="login-card"><div class="brand-mark">🍱</div><h1>POS Kantin</h1><p class="muted">Masuk ke panel kasir</p>
<?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post"><label>Username</label><input name="username" required autofocus autocomplete="username" placeholder="Masukkan username"><label>Password</label><input type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password"><button class="btn primary full" type="submit">Masuk</button></form>
<p class="hint">Akun awal: <b>admin</b> / <b>admin123</b></p></main></body></html>
