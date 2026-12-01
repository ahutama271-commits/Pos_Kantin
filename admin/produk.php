<?php
require_once __DIR__ . '/../config/auth.php'; wajib_login();
if(isset($_GET['hapus'])) {
    $id=(int)$_GET['hapus'];
    $stmt=$conn->prepare('DELETE FROM produk WHERE id_produk=?');
    $stmt->bind_param('i',$id);
    if(!$stmt->execute()) $_SESSION['flash']='Produk tidak bisa dihapus karena sudah tercatat dalam pesanan.';
    else $_SESSION['flash']='Produk berhasil dihapus.';
    header('Location: produk.php'); exit;
}
$flash=$_SESSION['flash']??''; unset($_SESSION['flash']);
$list=$conn->query('SELECT * FROM produk ORDER BY id_produk DESC');
$page_title='Data Produk'; $active='produk'; require __DIR__.'/_header.php';
?>
<div class="page-actions"><p class="muted">Kelola daftar makanan dan minuman kantin.</p><a class="btn primary" href="produk_form.php">+ Tambah Produk</a></div>
<?php if($flash): ?><div class="alert"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
<div class="panel"><div class="table-wrap"><table><thead><tr><th>Nama Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead><tbody>
<?php if($list->num_rows): while($p=$list->fetch_assoc()): ?><tr><td><b><?= htmlspecialchars($p['nama_produk']) ?></b></td><td><span class="tag"><?= htmlspecialchars($p['kategori']) ?></span></td><td>Rp<?= number_format($p['harga'],0,',','.') ?></td><td><?= (int)$p['stok'] ?></td><td><a class="text-link" href="produk_form.php?id=<?= $p['id_produk'] ?>">Edit</a> · <a class="text-link danger-text" data-confirm="Hapus produk ini?" href="produk.php?hapus=<?= $p['id_produk'] ?>">Hapus</a></td></tr><?php endwhile; else: ?><tr><td colspan="5" class="empty">Belum ada produk. Tambahkan produk pertama.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require __DIR__.'/_footer.php'; ?>
