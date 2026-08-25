<?php
// Data produk Kedai Kopi Nusantara — Minggu 13 (dari database MySQL via PDO, bukan lagi array PHP)
// Membutuhkan $pdo — WAJIB require "includes/koneksi.php" SEBELUM file ini

$hasil = $pdo->query("SELECT * FROM produk");
$data_produk = $hasil->fetchAll(PDO::FETCH_ASSOC);
