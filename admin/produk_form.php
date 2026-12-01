<?php
require_once __DIR__ . '/../config/auth.php'; wajib_login();
$id=(int)($_GET['id']??0); $edit=null;
if($id){$s=$conn->prepare('SELECT * FROM produk WHERE id_produk=?');$s->bind_param('i',$id);$s->execute();$edit=$s->get_result()->fetch_assoc();if(!$edit)die('Produk tidak ditemukan.');}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $nama=trim($_POST['nama_produk']??'');$kategori=$_POST['kategori']??'Makanan';$harga=(int)($_POST['harga']??0);$stok=(int)($_POST['stok']??0);
    if($nama===''||!in_array($kategori,['Makanan','Minuman'])||$harga<1||$stok<0){$error='Periksa kembali data produk.';}
    elseif($id){$s=$conn->prepare('UPDATE produk SET nama_produk=?,kategori=?,harga=?,stok=? WHERE id_produk=?');$s->bind_param('ssiii',$nama,$kategori,$harga,$stok,$id);$s->execute();header('Location: produk.php');exit;}
    else{$s=$conn->prepare('INSERT INTO produk(nama_produk,kategori,harga,stok) VALUES(?,?,?,?)');$s->bind_param('ssii',$nama,$kategori,$harga,$stok);$s->execute();header('Location: produk.php');exit;}
}
$page_title=$id?'Edit Produk':'Tambah Produk';$active='produk';require __DIR__.'/_header.php';
?>
<div class="panel form-panel"><h3><?= $id?'Edit':'Tambah' ?> Produk</h3><?php if($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post"><label>Nama produk</label><input name="nama_produk" required value="<?= htmlspecialchars($edit['nama_produk']??$_POST['nama_produk']??'') ?>"><label>Kategori</label><select name="kategori"><option <?= (($edit['kategori']??'')==='Makanan')?'selected':'' ?>>Makanan</option><option <?= (($edit['kategori']??'')==='Minuman')?'selected':'' ?>>Minuman</option></select><label>Harga (Rp)</label><input type="number" min="1" name="harga" required value="<?= htmlspecialchars((string)($edit['harga']??'')) ?>"><label>Stok</label><input type="number" min="0" name="stok" required value="<?= htmlspecialchars((string)($edit['stok']??'')) ?>"><div class="form-actions"><a class="btn light" href="produk.php">Batal</a><button class="btn primary" type="submit">Simpan Produk</button></div></form></div>
<?php require __DIR__.'/_footer.php'; ?>
