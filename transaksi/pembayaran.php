<?php
require_once __DIR__ . '/../config/auth.php'; wajib_login();
if(!isset($_SESSION['cart'])||!$_SESSION['cart']){header('Location: ../pemesanan/index.php');exit;}
$nama=trim($_POST['nama_pelanggan']??$_SESSION['customer_name']??'');
if($nama!=='')$_SESSION['customer_name']=$nama;
if(!$nama)$nama=$_SESSION['customer_name']??'';
$rows=[];$total=0;
foreach($_SESSION['cart'] as $id=>$qty){$s=$conn->prepare('SELECT * FROM produk WHERE id_produk=?');$s->bind_param('i',$id);$s->execute();$p=$s->get_result()->fetch_assoc();if(!$p||$qty>$p['stok']){die('Stok berubah atau produk tidak tersedia. Kembali ke halaman pemesanan.');}$sub=$p['harga']*$qty;$total+=$sub;$rows[]=['p'=>$p,'qty'=>$qty,'sub'=>$sub];}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['pay'])){
    $bayar=(int)($_POST['jumlah_bayar']??0);
    if($nama==='')$error='Nama pelanggan wajib diisi.';
    elseif($bayar<$total)$error='Pembayaran kurang dari total belanja.';
    else{
        $conn->begin_transaction();
        try{
            $s=$conn->prepare("INSERT INTO pemesanan(nama_pelanggan,total,status) VALUES(?,?,'Selesai')");$s->bind_param('si',$nama,$total);$s->execute();$orderId=$conn->insert_id;
            foreach($rows as $r){
                $pid=(int)$r['p']['id_produk'];$qty=(int)$r['qty'];$sub=(int)$r['sub'];
                $u=$conn->prepare('UPDATE produk SET stok=stok-? WHERE id_produk=? AND stok>=?');$u->bind_param('iii',$qty,$pid,$qty);$u->execute();if($u->affected_rows!==1)throw new Exception('Stok tidak mencukupi untuk '.$r['p']['nama_produk']);
                $d=$conn->prepare('INSERT INTO detail_pemesanan(id_pemesanan,id_produk,jumlah,subtotal) VALUES(?,?,?,?)');$d->bind_param('iiii',$orderId,$pid,$qty,$sub);$d->execute();
            }
            $kembalian=$bayar-$total;$t=$conn->prepare('INSERT INTO transaksi(id_pemesanan,total,bayar,kembalian) VALUES(?,?,?,?)');$t->bind_param('iiii',$orderId,$total,$bayar,$kembalian);$t->execute();
            $conn->commit();$_SESSION['cart']=[];unset($_SESSION['customer_name']);header('Location: struk.php?id='.$orderId);exit;
        }catch(Throwable $e){$conn->rollback();$error=$e->getMessage();}
    }
}
$page_title='Pembayaran';$active='pemesanan';require __DIR__ . '/../admin/_header.php';
?>
<div class="checkout-grid"><div class="panel"><h3>Ringkasan Pesanan</h3><?php foreach($rows as $r): ?><div class="cart-row"><div><?= htmlspecialchars($r['p']['nama_produk']) ?><small><?= $r['qty'] ?> × Rp<?= number_format($r['p']['harga'],0,',','.') ?></small></div><b>Rp<?= number_format($r['sub'],0,',','.') ?></b></div><?php endforeach; ?><div class="cart-total"><span>Total tagihan</span><b>Rp<?= number_format($total,0,',','.') ?></b></div></div><div class="panel"><h3>Pembayaran</h3><?php if($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="nama_pelanggan" value="<?= htmlspecialchars($nama) ?>"><label>Nama pelanggan</label><input value="<?= htmlspecialchars($nama) ?>" disabled><label>Uang diterima (Rp)</label><input type="number" name="jumlah_bayar" min="<?= $total ?>" required placeholder="Masukkan jumlah uang"><button class="btn primary full" name="pay" type="submit">Proses Pembayaran</button><a class="btn light full" href="../pemesanan/index.php">Kembali ke keranjang</a></form></div></div>
<?php require __DIR__ . '/../admin/_footer.php'; ?>
