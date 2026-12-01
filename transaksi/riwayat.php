<?php
require_once __DIR__ . '/../config/auth.php'; wajib_login();
$list=$conn->query('SELECT t.id_transaksi,t.id_pemesanan,t.tanggal,t.total,t.bayar,t.kembalian,p.nama_pelanggan FROM transaksi t JOIN pemesanan p ON p.id_pemesanan=t.id_pemesanan ORDER BY t.id_transaksi DESC');
$page_title='Riwayat Transaksi';$active='riwayat';require __DIR__ . '/../admin/_header.php';
?>
<div class="panel"><div class="table-wrap"><table><thead><tr><th>ID</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Bayar</th><th>Kembalian</th><th>Struk</th></tr></thead><tbody><?php if($list->num_rows):while($r=$list->fetch_assoc()): ?><tr><td>#<?= $r['id_transaksi'] ?></td><td><?= htmlspecialchars($r['nama_pelanggan']) ?></td><td><?= htmlspecialchars($r['tanggal']) ?></td><td>Rp<?= number_format($r['total'],0,',','.') ?></td><td>Rp<?= number_format($r['bayar'],0,',','.') ?></td><td>Rp<?= number_format($r['kembalian'],0,',','.') ?></td><td><a class="text-link" href="struk.php?id=<?= $r['id_pemesanan'] ?>">Lihat struk</a></td></tr><?php endwhile;else: ?><tr><td colspan="7" class="empty">Belum ada transaksi.</td></tr><?php endif; ?></tbody></table></div></div>
<?php require __DIR__ . '/../admin/_footer.php'; ?>
