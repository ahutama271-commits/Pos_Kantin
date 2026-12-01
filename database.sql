CREATE DATABASE IF NOT EXISTS db_pos_kantin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_pos_kantin;

CREATE TABLE IF NOT EXISTS admin (
  id_admin INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS produk (
  id_produk INT AUTO_INCREMENT PRIMARY KEY,
  nama_produk VARCHAR(100) NOT NULL,
  kategori ENUM('Makanan','Minuman') NOT NULL,
  harga INT UNSIGNED NOT NULL,
  stok INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pemesanan (
  id_pemesanan INT AUTO_INCREMENT PRIMARY KEY,
  nama_pelanggan VARCHAR(100) NOT NULL,
  tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status ENUM('Menunggu','Diproses','Selesai','Dibatalkan') NOT NULL DEFAULT 'Menunggu',
  total INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS detail_pemesanan (
  id_detail_pemesanan INT AUTO_INCREMENT PRIMARY KEY,
  id_pemesanan INT NOT NULL,
  id_produk INT NOT NULL,
  jumlah INT UNSIGNED NOT NULL,
  subtotal INT UNSIGNED NOT NULL,
  CONSTRAINT fk_detail_order FOREIGN KEY (id_pemesanan) REFERENCES pemesanan(id_pemesanan),
  CONSTRAINT fk_detail_produk FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS transaksi (
  id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
  id_pemesanan INT NOT NULL UNIQUE,
  tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  total INT UNSIGNED NOT NULL,
  bayar INT UNSIGNED NOT NULL,
  kembalian INT UNSIGNED NOT NULL,
  CONSTRAINT fk_transaksi_order FOREIGN KEY (id_pemesanan) REFERENCES pemesanan(id_pemesanan)
) ENGINE=InnoDB;

INSERT INTO produk (nama_produk,kategori,harga,stok)
SELECT 'Nasi Goreng','Makanan',15000,20
WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk='Nasi Goreng');
INSERT INTO produk (nama_produk,kategori,harga,stok)
SELECT 'Mie Goreng','Makanan',12000,15
WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk='Mie Goreng');
INSERT INTO produk (nama_produk,kategori,harga,stok)
SELECT 'Es Teh Manis','Minuman',5000,30
WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk='Es Teh Manis');
INSERT INTO produk (nama_produk,kategori,harga,stok)
SELECT 'Air Mineral','Minuman',4000,25
WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk='Air Mineral');
