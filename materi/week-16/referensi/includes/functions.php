<?php
// Function reusable — Kedai Kopi Nusantara — Minggu 11

function formatRupiah($angka) {
  return "Rp " . number_format($angka, 0, ",", ".");
}

function tentukanStatusStok($stok) {
  if ($stok === 0) {
    return "Habis";
  } elseif ($stok < 5) {
    return "Stok Sedikit";
  } else {
    return "Tersedia";
  }
}

function warnaBadgeStok($status) {
  if ($status === "Habis") {
    return "bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400";
  } elseif ($status === "Stok Sedikit") {
    return "bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400";
  } else {
    return "bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400";
  }
}
