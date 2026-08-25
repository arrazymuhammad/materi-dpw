📍 **Bagian 4 dari 11** — Minggu 13: Connecting PHP to MySQL with PDO: Menampilkan Data Asli
[← Bagian 3](view.html?file=materi/week-13/materi-3.md) | [Daftar Isi](view.html?file=materi/week-13/materi.md)

---

# LANGKAH 4 — MENGGANTI ARRAY STATIS DENGAN DATA ASLI (40 menit)

## Rencana Migrasi

Ingat `includes/data-produk.php` W11 — file itu HANYA berisi definisi `$data_produk`. Sekarang kita ganti ISI file itu (bukan HAPUS filenya, supaya `require_once "includes/data-produk.php";` yang sudah ada di SEMUA halaman TETAP bekerja tanpa perlu diubah satu per satu) dari array statis menjadi hasil query PDO.

## Sebelum: `includes/data-produk.php` (W11)

```php
<?php
  $data_produk = [
    ["id" => 1, "nama" => "Kopi Susu Gula Aren", ...],
    ["id" => 2, "nama" => "Es Kopi Kenangan", ...],
    // ...
  ];
?>
```

## Sesudah: `includes/data-produk.php` (W13)

```php
<?php
  // Membutuhkan $pdo — WAJIB require "includes/koneksi.php" SEBELUM file ini
  $hasil = $pdo->query("SELECT * FROM produk");
  $data_produk = $hasil->fetchAll(PDO::FETCH_ASSOC);
?>
```

**Coba sekarang**, ganti isi `includes/data-produk.php` kalian PERSIS seperti di atas.

## Satu Detail Penting: Urutan `require_once`

`data-produk.php` di atas SENGAJA tidak meng-`require` `koneksi.php` sendiri — kenapa? Ingat file ini dipakai dari DUA kedalaman folder berbeda: halaman publik (`index.php` di root) dan halaman admin (`admin/produk.php`, satu folder lebih dalam). Path relatif `"includes/koneksi.php"` yang benar untuk salah satu konteks akan SALAH untuk konteks lainnya (persis seperti kenapa `admin/produk.php` menulis `"../includes/functions.php"`, BUKAN `"includes/functions.php"`).

Solusinya: setiap halaman yang me-require `data-produk.php` HARUS me-require `koneksi.php` LEBIH DULU, dengan path relatif yang SESUAI posisi halaman itu sendiri:

```php
<?php
  // Dari halaman PUBLIK (index.php, katalog.php, dst — di root project)
  require_once "includes/koneksi.php";
  require_once "includes/functions.php";
  require_once "includes/data-produk.php";
?>
```

```php
<?php
  // Dari halaman ADMIN (admin/produk.php, admin/dashboard.php, dst)
  require_once "../includes/koneksi.php";
  require_once "../includes/functions.php";
  require_once "../includes/data-produk.php";
?>
```

Urutan `koneksi.php` SEBELUM `data-produk.php` itu WAJIB — `$pdo` harus sudah ada NILAINYA sebelum `data-produk.php` mencoba memakainya. **Coba sekarang**, tambahkan baris `require_once ".../includes/koneksi.php";` (sesuaikan path) di BARIS PALING ATAS setiap halaman yang sebelumnya sudah me-require `data-produk.php`.

## Kenapa Migrasi Ini "Tidak Terlihat" oleh Pengunjung

Perhatikan baik-baik: **isi `data-produk.php` cukup diubah SEKALI**, dan `foreach ($data_produk as $produk)` di `index.php`, `katalog.php`, `admin/produk.php`, `admin/dashboard.php` TETAP SAMA PERSIS seperti sebelumnya — satu-satunya tambahan di tiap halaman cuma SATU baris `require_once ".../includes/koneksi.php";` di atas. Ini BUKTI NYATA kenapa prinsip "pisahkan sumber data dari logika tampilan" (dipraktikkan sejak W11) begitu berharga — mengganti CARA data didapat tidak memaksa kalian menulis ulang SELURUH aplikasi, cukup satu file inti plus satu baris require baru di tiap pemanggilnya.

**Coba sekarang**, buka `katalog.php` di browser — pastikan tampilannya **IDENTIK** seperti sebelum migrasi ini (5 produk yang sama, harga yang sama, badge stok yang sama). Kalau tampilan berubah/rusak, berarti ada data yang TIDAK SINKRON antara database dan yang diharapkan kode — cek kembali checklist W12 Bagian 10.

## Audit Menyeluruh

**Coba sekarang**, buka SATU PER SATU semua 10 halaman project referensi kalian (`index.php`, `katalog.php`, `detail-produk.php`, `tentang.php`, `kontak.php`, dan 5 halaman `admin/`), pastikan:
1. Tidak ada pesan error PHP (Console/tampilan halaman bersih)
2. Data produk yang muncul konsisten di semua halaman
3. Badge status stok (`tentukanStatusStok()`) masih bekerja benar (fungsi ini TIDAK berubah — dia menerima angka `stok` dari array, tidak peduli array itu dari mana asalnya)

## Terapkan ke Project Kamu

**Coba sekarang**, lakukan migrasi yang SAMA di project UMKM kalian: ganti isi `includes/data-produk.php` (atau nama file setara) jadi query PDO, audit SEMUA halaman untuk memastikan tampilan tetap identik.

### 🧩 Cek Pemahaman

**1. Kenapa isi `katalog.php` (bagian `foreach`-nya) TIDAK perlu diubah sama sekali saat migrasi ke PDO ini, walau ada satu baris `require` baru ditambahkan?**
- a) Karena `katalog.php` memang tidak menampilkan produk
- b) Karena `katalog.php` hanya bergantung pada VARIABEL `$data_produk`, bukan CARA variabel itu diisi — mengganti isi SATU file `includes/data-produk.php` sudah cukup untuk mengubah sumber datanya
- c) Karena PDO otomatis memperbarui semua file
- d) Karena `katalog.php` tidak pernah di-require dari data-produk.php

**2. Bagaimana cara memverifikasi migrasi ini BERHASIL dengan benar?**
- a) Melihat kode sumbernya saja
- b) Membandingkan tampilan SEBELUM dan SESUDAH migrasi — harus identik, karena ini migrasi struktural bukan perubahan visual
- c) Migrasi ini tidak perlu diverifikasi
- d) Cukup memastikan tidak ada typo di kode

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — ini prinsip pemisahan tanggung jawab (separation of concerns): halaman-halaman lain HANYA peduli pada bentuk `$data_produk` (array of associative arrays), bukan bagaimana ia diperoleh; selama bentuknya konsisten, sumbernya bisa diganti bebas.
2. **b)** — sama seperti migrasi `.html`→`.php` W11, migrasi struktural yang benar seharusnya TIDAK mengubah apa yang dilihat pengunjung; kalau tampilan berubah, itu tanda ada yang salah (biasanya data tidak sinkron).

</details>

> 🎯 **Milestone 4:** SEMUA halaman project sekarang menampilkan data ASLI dari MySQL lewat PDO — tampilan tetap identik seperti sebelum migrasi, tapi sumber datanya sudah sepenuhnya berubah.

---

## ➡️ Lanjut ke Bagian 5

Sebelum lanjut ke fitur baru, kita HARUS memahami **prepared statements** — cara aman menyertakan input dalam query SQL, krusial begitu ada input dari pengguna (seperti Bagian 6 nanti).

**[Lanjut ke Bagian 5: Prepared Statements: Kenapa Penting →](view.html?file=materi/week-13/materi-5.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 13, Bagian 4/11</i></p>
