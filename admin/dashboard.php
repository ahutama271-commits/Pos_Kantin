<?php
require_once __DIR__ . '/../config/auth.php'; wajib_login();
$produk = (int)$conn->query('SELECT COUNT(*) n FROM produk')->fetch_assoc()['n'];
$orders = (int)$conn->query("SELECT COUNT(*) n FROM transaksi")->fetch_assoc()['n'];
$omzet = (int)$conn->query("SELECT COALESCE(SUM(total),0) n FROM transaksi")->fetch_assoc()['n'];
$stok = (int)$conn->query("SELECT COALESCE(SUM(stok),0) n FROM produk")->fetch_assoc()['n'];
$recent = $conn->query("SELECT t.id_transaksi,t.tanggal,t.total,p.nama_pelanggan FROM transaksi t JOIN pemesanan p ON p.id_pemesanan=t.id_pemesanan ORDER BY t.id_transaksi DESC LIMIT 5");
$page_title='Dashboard'; $active='dashboard'; require __DIR__.'/_header.php';
?>
<div class="welcome"><div><h1>Selamat datang di POS Kantin 👋</h1><p>Kelola produk, pesanan, dan transaksi kantin dari satu tempat.</p></div><a class="btn light" href="../pemesanan/index.php">+ Buat Pesanan</a></div>
<div class="stats"><div class="stat-card"><span>Total Produk</span><strong><?= $produk ?></strong><small>Menu terdaftar</small></div><div class="stat-card"><span>Total Transaksi</span><strong><?= $orders ?></strong><small>Transaksi berhasil</small></div><div class="stat-card"><span>Total Omzet</span><strong>Rp<?= number_format($omzet,0,',','.') ?></strong><small>Akumulasi penjualan</small></div><div class="stat-card"><span>Total Stok</span><strong><?= $stok ?></strong><small>Jumlah seluruh stok</small></div></div>
<div class="panel"><div class="panel-head"><h3>Transaksi Terbaru</h3><a href="../transaksi/riwayat.php">Lihat semua →</a></div><div class="table-wrap"><table><thead><tr><th>No.</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th></tr></thead><tbody>
<?php if($recent && $recent->num_rows): $i=1; while($r=$recent->fetch_assoc()): ?><tr><td><?= $i++ ?></td><td><?= htmlspecialchars($r['nama_pelanggan']) ?></td><td><?= htmlspecialchars($r['tanggal']) ?></td><td>Rp<?= number_format($r['total'],0,',','.') ?></td></tr><?php endwhile; else: ?><tr><td colspan="4" class="empty">Belum ada transaksi.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require __DIR__.'/_footer.php'; ?>
