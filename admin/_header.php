<?php
require_once __DIR__ . '/../config/auth.php';
wajib_login();
$page_title = $page_title ?? 'POS Kantin';
$active = $active ?? '';
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= htmlspecialchars($page_title) ?> - POS Kantin</title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<div class="layout"><aside class="sidebar"><a class="side-brand" href="dashboard.php"><span>🍱</span><b>POS Kantin</b></a><div class="side-label">MENU UTAMA</div>
<a class="<?= $active==='dashboard'?'active':'' ?>" href="dashboard.php">▦ &nbsp; Dashboard</a>
<a class="<?= $active==='produk'?'active':'' ?>" href="produk.php">▣ &nbsp; Data Produk</a>
<a class="<?= $active==='pemesanan'?'active':'' ?>" href="../pemesanan/index.php">🛒 &nbsp; Pemesanan</a>
<a class="<?= $active==='riwayat'?'active':'' ?>" href="../transaksi/riwayat.php">▤ &nbsp; Riwayat Transaksi</a>
<div class="side-bottom"><span class="muted small">Login sebagai</span><b><?= htmlspecialchars($_SESSION['admin']['username']) ?></b><a href="../auth/logout.php" class="logout-link">↪ Keluar</a></div></aside>
<main class="main"><header class="topbar"><div><span class="muted small">Sistem Kasir</span><h2><?= htmlspecialchars($page_title) ?></h2></div><span class="user-pill">● <?= htmlspecialchars($_SESSION['admin']['username']) ?></span></header><section class="content">
