<?php
  require_once "includes/proteksi.php";
  require_once "../includes/koneksi.php";

  $id = $_GET['id'] ?? null;

  if ($id !== null) {
    $stmt = $pdo->prepare("DELETE FROM produk WHERE id = ?");
    $stmt->execute([$id]);
  }

  header("Location: produk.php?sukses=hapus");
  exit;
?>
