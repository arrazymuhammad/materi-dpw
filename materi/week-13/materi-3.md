📍 **Bagian 3 dari 11** — Minggu 13: Connecting PHP to MySQL with PDO: Menampilkan Data Asli
[← Bagian 2](view.html?file=materi/week-13/materi-2.md) | [Daftar Isi](view.html?file=materi/week-13/materi.md)

---

# LANGKAH 3 — QUERY SELECT PERTAMA LEWAT PDO (40 menit)

## `query()` untuk SQL Tanpa Input Pengguna

```php
<?php
  require_once "includes/koneksi.php";

  $hasil = $pdo->query("SELECT * FROM produk");
  $data_produk = $hasil->fetchAll(PDO::FETCH_ASSOC);
?>
```

Bedah baris demi baris:

- `$pdo->query("SELECT * FROM produk")` — mengirim query SQL (persis yang kalian tulis manual di tab SQL phpMyAdmin, W12 Bagian 7) lewat PDO, hasilnya OBJEK statement (bukan array biasa dulu).
- `->fetchAll(PDO::FETCH_ASSOC)` — mengubah hasil query jadi **array asosiatif** (ingat W11: array asosiatif = padanan PHP untuk object JS) — `PDO::FETCH_ASSOC` artinya "pakai NAMA KOLOM sebagai key", bukan angka index.

**Coba sekarang**, buat `test-select.php` sementara:

```php
<?php
  require_once "includes/koneksi.php";
  $hasil = $pdo->query("SELECT * FROM produk");
  $data_produk = $hasil->fetchAll(PDO::FETCH_ASSOC);
  echo "<pre>";
  print_r($data_produk);
  echo "</pre>";
?>
```

Akses lewat browser — kalian akan melihat STRUKTUR yang PERSIS SAMA seperti `$data_produk` di `includes/data-produk.php` W11 (array of associative arrays)! Bedanya, kali ini datanya BENAR-BENAR datang dari MySQL, bukan ditulis tangan.

## `print_r()` — Alat Debug Baru

`print_r()` adalah fungsi PHP bawaan untuk "mencetak" isi array/object secara MANUSIAWI (bukan cuma angka/teks polos) — mirip `console.log()` di JavaScript untuk melihat isi array/object. Bungkus dengan tag `<pre>` supaya format indentasinya rapi di browser (tanpa `<pre>`, HTML akan meratakan semua whitespace jadi satu baris panjang).

## Struktur Hasil `fetchAll()`

```php
Array
(
    [0] => Array
        (
            [id] => 1
            [nama] => Kopi Susu Gula Aren
            [kategori] => Kopi Susu
            [harga] => 18000
            [stok] => 12
            [deskripsi] => Espresso, susu segar, gula aren asli.
            [gambar] => assets/img/kopi-susu-gula-aren.svg
        )

    [1] => Array
        (
            [id] => 2
            ...
        )
)
```

Bandingkan dengan `$data_produk` W11 — STRUKTURNYA SAMA PERSIS. Inilah alasan kenapa W12 kita sengaja mengisi data yang identik: begitu diganti ke PDO, `foreach ($data_produk as $produk)` yang SUDAH ADA di semua halaman TIDAK PERLU diubah sama sekali — cuma SUMBER `$data_produk`-nya yang berubah, dari array tulisan tangan jadi hasil query.

## `fetch()` vs `fetchAll()`

- `fetchAll()` — ambil SEMUA baris sekaligus jadi array (dipakai untuk daftar/list, seperti katalog).
- `fetch()` — ambil SATU baris saja (dipakai saat kita tahu hasilnya cuma 1 baris, misal cari produk berdasarkan `id` — dibahas Bagian 6).

## Latihan Cepat (Project Personal)

**Coba sekarang** di project personal, buat query `SELECT * FROM tulisan` lewat PDO, `print_r()` hasilnya untuk memastikan strukturnya sesuai harapan.

## Terapkan ke Project Kamu

**Coba sekarang**, buat `test-select.php` di project UMKM kalian, jalankan `SELECT * FROM <tabel_kalian>` lewat PDO, `print_r()` hasilnya, pastikan SEMUA baris dan kolom muncul dengan benar. Setelah berhasil, hapus file test ini.

### 🧩 Cek Pemahaman

**1. Apa fungsi `PDO::FETCH_ASSOC` pada `fetchAll()`?**
- a) Mengurutkan hasil query
- b) Membuat hasil query berbentuk array asosiatif dengan NAMA KOLOM sebagai key, bukan angka index
- c) Membatasi jumlah baris yang diambil
- d) Menghapus data setelah diambil

**2. Kenapa struktur hasil `fetchAll()` dari database bisa langsung dipakai `foreach` yang SUDAH ADA sejak W11 tanpa perlu diubah?**
- a) Karena kebetulan saja
- b) Karena W12 sengaja mengisi data yang identik strukturnya dengan array PHP W11, jadi hasil query punya bentuk array-of-associative-arrays yang SAMA
- c) Karena PDO otomatis menyesuaikan kode lama
- d) Karena `foreach` bisa membaca format apa pun

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `FETCH_ASSOC` adalah salah satu mode fetch PDO yang membuat setiap baris hasil jadi array asosiatif memakai nama kolom sebagai key, konsisten dengan cara `$data_produk` W11 diakses (`$produk['nama']`, dst).
2. **b)** — ini BUKAN kebetulan, melainkan HASIL LANGSUNG dari keputusan W12 untuk mengisi data yang identik; karena bentuk datanya sama persis, kode `foreach` yang sudah ditulis W11 tetap valid tanpa modifikasi apa pun.

</details>

> 🎯 **Milestone 3:** Kalian berhasil mengambil data produk LANGSUNG dari MySQL lewat PDO, dan membuktikan strukturnya identik dengan array PHP W11.

---

## ➡️ Lanjut ke Bagian 4

Sekarang kita GANTI SUNGGUHAN — `includes/data-produk.php` (array statis) diganti hasil query PDO di seluruh project.

**[Lanjut ke Bagian 4: Mengganti Array Statis dengan Data Asli →](view.html?file=materi/week-13/materi-4.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 13, Bagian 3/11</i></p>
