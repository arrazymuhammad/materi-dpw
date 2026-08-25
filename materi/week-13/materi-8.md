📍 **Bagian 8 dari 11** — Minggu 13: Connecting PHP to MySQL with PDO: Menampilkan Data Asli
[← Bagian 7](view.html?file=materi/week-13/materi-7.md) | [Daftar Isi](view.html?file=materi/week-13/materi.md)

---

# LANGKAH 8 — MENERAPKAN KE HALAMAN ADMIN (35 menit)

## `admin/produk.php` — Sudah Otomatis Ikut Bermigrasi

**Coba sekarang**, buka `admin/produk.php` — perhatikan file ini SUDAH otomatis menampilkan data dari database, TANPA kalian ubah satu baris pun! Ini karena `admin/produk.php` juga memakai `require_once "../includes/data-produk.php";` yang sama — bukti LAGI kekuatan pemisahan sumber data dari tampilan (W11), sekarang terasa manfaatnya di DUA tempat sekaligus (publik DAN admin).

## `admin/dashboard.php` — Menghidupkan `$total_kategori`

Ingat catatan W11 di `admin/dashboard.php`:

```php
$total_kategori = 4; // Kopi Susu, Kopi Hitam, Non-Kopi, Snack — dihitung otomatis dari database mulai W12
```

Waktu itu, `array_slice()`/`in_array()` sengaja DIHINDARI karena belum diajarkan (prinsip disiplin-scope W11). Sekarang dengan SQL, kita punya cara yang JAUH lebih tepat — bukan fungsi PHP baru, tapi **query SQL** yang memang dirancang untuk tugas seperti ini:

```sql
SELECT COUNT(DISTINCT kategori) AS jumlah FROM produk;
```

`COUNT()` menghitung jumlah baris, `DISTINCT kategori` memastikan kategori yang SAMA cuma dihitung SEKALI. **Coba sekarang**, jalankan query ini dulu di tab SQL phpMyAdmin untuk melihat hasilnya — harus muncul `4` (Kopi Susu, Kopi Hitam, Non-Kopi, Snack).

**Coba sekarang**, ubah `admin/dashboard.php`:

```php
<?php
  $judul_halaman = "Dashboard";
  $halaman_aktif = "dashboard";
  require_once "../includes/functions.php";
  require_once "../includes/koneksi.php";
  require_once "../includes/data-produk.php";
  require_once "includes/header.php";

  $total_produk = count($data_produk);

  $total_habis = 0;
  foreach ($data_produk as $produk) {
    if (tentukanStatusStok($produk['stok']) === "Habis") {
      $total_habis++;
    }
  }

  $stmt_kategori = $pdo->query("SELECT COUNT(DISTINCT kategori) AS jumlah FROM produk");
  $total_kategori = $stmt_kategori->fetch(PDO::FETCH_ASSOC)['jumlah'];
?>
```

Perhatikan `$total_habis` TETAP dihitung pakai `foreach`+`if` seperti W11 — TIDAK ADA yang salah dengan cara itu, jadi TIDAK PERLU diganti jadi query SQL (`COUNT` dengan `WHERE` yang meniru logika `tentukanStatusStok()` justru akan MENDUPLIKASI logika status yang sudah ada di `functions.php`, melanggar prinsip DRY). **Pelajaran penting:** tidak SEMUA logika harus dipindah ke SQL — pilih cara yang paling SESUAI untuk tiap kasus. Menghitung kategori unik pas dengan `COUNT(DISTINCT ...)` karena SQL memang dirancang untuk agregasi seperti ini; menghitung status stok TIDAK pas karena logikanya (multi-kondisi if/elseif/else) sudah tertulis rapi sebagai function PHP.

**Coba sekarang**, refresh `admin/dashboard.php`, pastikan angka "Kategori Produk" tetap `4` — SAMA seperti sebelumnya, tapi sekarang dihitung SUNGGUHAN, bukan hardcode.

## `admin/login.php`, `admin/tambah-produk.php`, `admin/edit-produk.php`

Ketiga halaman ini TIDAK memakai `$data_produk` (login belum terhubung sesi/database — itu W15; tambah/edit produk masih form statis, belum benar-benar menyimpan ke database — itu W14) — **TIDAK ADA perubahan yang dibutuhkan** di halaman-halaman ini minggu ini.

## Terapkan ke Project Kamu

**Coba sekarang**, terapkan pola yang SAMA di dashboard admin project UMKM kalian: ganti perhitungan kategori yang di-hardcode (kalau ada) dengan `COUNT(DISTINCT kategori)`, PERTAHANKAN perhitungan status stok sebagai `foreach`+`if` PHP.

### 🧩 Cek Pemahaman

**1. Kenapa `admin/produk.php` otomatis menampilkan data database TANPA perlu diubah kodenya sama sekali?**
- a) Karena admin/produk.php punya koneksi database sendiri yang terpisah
- b) Karena file itu memakai `require_once "../includes/data-produk.php";` yang SAMA dengan halaman publik — perubahan sumber data di satu file itu otomatis berlaku di mana pun file itu di-require
- c) Karena PHP otomatis mendeteksi perubahan database
- d) File itu sebenarnya perlu diubah, cuma terlewat

**2. Kenapa `$total_habis` TETAP dihitung pakai `foreach`+`if` PHP, bukan diganti jadi query `COUNT` SQL, sementara `$total_kategori` DIGANTI jadi query SQL?**
- a) Karena `$total_habis` tidak penting
- b) Karena logika status stok (`tentukanStatusStok()`) sudah tertulis rapi sebagai function PHP; mengulanginya sebagai kondisi SQL akan menduplikasi logika yang sama di dua tempat, melanggar prinsip DRY — sedangkan `COUNT(DISTINCT ...)` memang pas untuk agregasi sederhana seperti menghitung kategori unik
- c) SQL tidak bisa menghitung status
- d) Tidak ada perbedaan, keduanya seharusnya sama-sama diganti SQL

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — ini konsekuensi langsung dari desain W11: `includes/data-produk.php` adalah SATU sumber kebenaran yang di-require dari banyak tempat; mengubah isi file itu otomatis "menyebar" ke semua halaman yang men-require-nya, tanpa perlu menyentuh halaman-halaman itu.
2. **b)** — prinsipnya adalah memilih alat yang TEPAT untuk tiap tugas: agregasi sederhana (hitung kategori unik) memang wilayah SQL, tapi logika kondisional bercabang yang SUDAH ADA sebagai function PHP sebaiknya dipertahankan di satu tempat saja, bukan ditulis ulang di SQL yang justru menciptakan DUA sumber logika yang harus dijaga tetap sinkron.

</details>

> 🎯 **Milestone 8:** Dashboard admin sekarang menghitung jumlah kategori LANGSUNG dari database (`COUNT(DISTINCT ...)`), menyelesaikan catatan "otomatis mulai W12" dari W11 — sambil tetap mempertahankan logika PHP yang sudah baik di tempat yang sesuai.

---

## ➡️ Lanjut ke Bagian 9

Sebelum lanjut, kenali dulu kesalahan-kesalahan umum saat bekerja dengan PDO, supaya kalian bisa men-debug sendiri kalau menemuinya.

**[Lanjut ke Bagian 9: Debugging Koneksi & Query →](view.html?file=materi/week-13/materi-9.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 13, Bagian 8/11</i></p>
