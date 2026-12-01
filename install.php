<?php
require_once __DIR__ . '/config/koneksi.php';
$message='';$error='';
$check=$conn->query("SELECT COUNT(*) AS n FROM admin")->fetch_assoc();
if((int)$check['n']===0){
    $username='admin';$hash=password_hash('admin123',PASSWORD_DEFAULT);
    $stmt=$conn->prepare('INSERT INTO admin(username,password) VALUES(?,?)');
    $stmt->bind_param('ss',$username,$hash);$stmt->execute();
    $message='Instalasi akun admin berhasil. Username: admin, Password: admin123';
}else{$message='Akun admin sudah tersedia. Instalasi tidak mengubah akun yang ada.';}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Instalasi POS Kantin</title><link rel="stylesheet" href="assets/css/style.css"></head><body class="login-page"><main class="login-card"><div class="brand-mark">✓</div><h1>Instalasi POS Kantin</h1><div class="alert"><?= htmlspecialchars($message) ?></div><p>Setelah selesai, hapus file <b>install.php</b> demi keamanan.</p><a class="btn primary full" href="index.php">Buka POS Kantin</a></main></body></html>
