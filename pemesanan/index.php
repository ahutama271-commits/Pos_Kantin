<?php
require_once __DIR__ . '/../config/auth.php'; wajib_login();
if(!isset($_SESSION['cart']))$_SESSION['cart']=[];
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add'])){
    $id=(int)$_POST['id_produk'];$qty=max(1,(int)$_POST['jumlah']);
    $s=$conn->prepare('SELECT stok FROM produk WHERE id_produk=?');$s->bind_param('i',$id);$s->execute();$p=$s->get_result()->fetch_assoc();
    if($p && $p['stok']>0){$_SESSION['cart'][$id]=min((int)$p['stok'],($_SESSION['cart'][$id]??0)+$qty);$_SESSION['flash']='Produk ditambahkan ke keranjang.';}
    header('Location: index.php');exit;
}
if(isset($_GET['remove'])){unset($_SESSION['cart'][(int)$_GET['remove']]);header('Location: index.php');exit;}
if(isset($_POST['clear'])){$_SESSION['cart']=[];header('Location: index.php');exit;}
$products=$conn->query('SELECT * FROM produk WHERE stok>0 ORDER BY kategori,nama_produk');
$cartRows=[];$total=0;
foreach($_SESSION['cart'] as $id=>$qty){$s=$conn->prepare('SELECT * FROM produk WHERE id_produk=?');$s->bind_param('i',$id);$s->execute();$p=$s->get_result()->fetch_assoc();if(!$p){unset($_SESSION['cart'][$id]);continue;}$sub=$p['harga']*$qty;$total+=$sub;$cartRows[]=['p'=>$p,'qty'=>$qty,'sub'=>$sub];}
$page_title='Pemesanan';$active='pemesanan';require __DIR__ . '/../admin/_header.php';
$flash=$_SESSION['flash']??'';unset($_SESSION['flash']);
?>
<?php if($flash): ?><div class="alert"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
<div class="order-layout"><div><div class="section-title"><div><h3>Pilih Menu</h3><p class="muted">Pilih produk untuk dimasukkan ke keranjang.</p></div></div><div class="product-grid">
<?php if($products->num_rows):while($p=$products->fetch_assoc()): ?><div class="product-card"><div class="product-emoji"><?= $p['kategori']==='Minuman'?'🥤':'🍛' ?></div><span class="tag"><?= htmlspecialchars($p['kategori']) ?></span><h3><?= htmlspecialchars($p['nama_produk']) ?></h3><b class="price">Rp<?= number_format($p['harga'],0,',','.') ?></b><small class="muted">Stok: <?= $p['stok'] ?></small><form method="post" class="add-form"><input type="hidden" name="id_produk" value="<?= $p['id_produk'] ?>"><input type="number" name="jumlah" min="1" max="<?= $p['stok'] ?>" value="1"><button class="btn primary" name="add">Tambah</button></form></div><?php endwhile;else: ?><div class="empty">Belum ada produk tersedia atau stok habis.</div><?php endif; ?>
</div></div><aside class="panel cart-panel"><h3>🛒 Keranjang</h3><?php if($cartRows): foreach($cartRows as $row): ?><div class="cart-row"><div><b><?= htmlspecialchars($row['p']['nama_produk']) ?></b><small><?= $row['qty'] ?> × Rp<?= number_format($row['p']['harga'],0,',','.') ?></small></div><div class="cart-price">Rp<?= number_format($row['sub'],0,',','.') ?><a href="index.php?remove=<?= $row['p']['id_produk'] ?>">Hapus</a></div></div><?php endforeach; ?><div class="cart-total"><span>Total</span><b>Rp<?= number_format($total,0,',','.') ?></b></div><form method="post" action="../transaksi/pembayaran.php"><label>Nama pelanggan</label><input name="nama_pelanggan" required placeholder="Nama pelanggan"><button class="btn primary full" type="submit">Lanjut Pembayaran</button></form><form method="post"><button class="btn light full" name="clear">Kosongkan Keranjang</button></form><?php else: ?><p class="muted">Keranjang masih kosong.</p><?php endif; ?></aside></div>
<?php require __DIR__ . '/../admin/_footer.php'; ?>
