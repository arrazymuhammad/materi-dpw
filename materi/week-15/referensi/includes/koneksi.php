<?php
// Koneksi PDO Kedai Kopi Nusantara — Minggu 13

$host = "localhost";
$nama_database = "kedai_kopi_nusantara";
$user = "root";
$password = "";

try {
  $pdo = new PDO("mysql:host=$host;dbname=$nama_database;charset=utf8mb4", $user, $password);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  die("Koneksi database gagal: " . $e->getMessage());
}
