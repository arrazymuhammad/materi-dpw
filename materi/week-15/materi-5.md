📍 **Bagian 5 dari 11** — Minggu 15: Authentication Dasar: Login & Proteksi Halaman Admin + Final Testing
[← Bagian 4](view.html?file=materi/week-15/materi-4.md) | [Daftar Isi](view.html?file=materi/week-15/materi.md)

---

# LANGKAH 5 — MELINDUNGI SEMUA HALAMAN ADMIN (40 menit)

## Rencana: Satu File Proteksi, Dipakai di SEMUA Halaman Admin

Ingat prinsip yang SUDAH berulang kali terbukti sepanjang semester (`includes/header.php` W11, `includes/koneksi.php` W13): logika yang dipakai BANYAK halaman ditulis SEKALI di file terpisah. Proteksi login BUKAN pengecualian — kita TIDAK akan menyalin-tempel kode pengecekan session ke SETIAP file `admin/*.php` satu per satu.

## Membuat `admin/includes/proteksi.php`

**Coba sekarang**, buat file BARU:

```php
<?php
  session_start();

  if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
  }
?>
```

Bedah baris demi baris:

- `session_start();` — WAJIB di sini juga (ingat aturan Bagian 3: harus di baris PALING ATAS setiap file yang memakai session, SEBELUM output apa pun).
- `if (!isset($_SESSION['admin_id']))` — kalau session TIDAK punya `admin_id` (artinya belum login SAMA SEKALI, atau session sudah kedaluwarsa), maka...
- `header("Location: login.php"); exit;` — PAKSA redirect ke halaman login, HENTIKAN eksekusi SEGERA (ingat pola PRG dan `exit;` wajib dari W14) — TIDAK ADA satu baris HTML admin pun yang sempat ditampilkan ke pengunjung yang belum login.

## Memasang Proteksi di SETIAP Halaman Admin

**Coba sekarang**, tambahkan SATU baris ini di BARIS PALING ATAS setiap file admin (KECUALI `login.php` sendiri — kalau `login.php` ikut diproteksi, tidak ada yang bisa login sama sekali!):

```php
<?php require_once "includes/proteksi.php"; ?>
```

Terapkan ke:
- `admin/dashboard.php`
- `admin/produk.php`
- `admin/tambah-produk.php`
- `admin/edit-produk.php`
- `admin/hapus-produk.php`

**Detail urutan PENTING:** baris `require_once "includes/proteksi.php";` harus jadi baris PALING ATAS di SETIAP file, SEBELUM `require_once "../includes/koneksi.php";` atau baris lain apa pun — karena `session_start()` di dalamnya harus dipanggil sebelum OUTPUT apa pun, dan kita ingin pengecekan login terjadi SESEGERA MUNGKIN (tidak ada gunanya menyambung ke database dulu kalau ternyata pengunjung akan di-redirect).

Contoh `admin/dashboard.php` yang sudah diperbarui:

```php
<?php
  require_once "includes/proteksi.php";
  $judul_halaman = "Dashboard";
  $halaman_aktif = "dashboard";
  require_once "../includes/koneksi.php";
  require_once "../includes/functions.php";
  require_once "../includes/data-produk.php";
  require_once "includes/header.php";

  // ... sisa kode tetap sama seperti W13-W14
?>
```

## Menguji Coba

**Coba sekarang**:
1. Pastikan kalian SUDAH login (dari Bagian 4).
2. Buka tab **Mode Penyamaran/Incognito** baru (session TIDAK dibagi antar mode biasa dan penyamaran), coba akses `admin/dashboard.php` LANGSUNG.
3. Pastikan kalian OTOMATIS diarahkan ke `admin/login.php` — TIDAK ADA konten dashboard yang sempat terlihat sama sekali.
4. Login lewat tab penyamaran itu, pastikan SEKARANG bisa mengakses dashboard dengan normal.

## Terapkan ke Project Kamu

**Coba sekarang**, buat `admin/includes/proteksi.php` dan pasang di SEMUA halaman admin project UMKM kalian (kecuali `login.php`), uji dengan skenario Mode Penyamaran yang sama.

### 🧩 Cek Pemahaman

**1. Kenapa `admin/includes/proteksi.php` TIDAK boleh dipasang di `admin/login.php` sendiri?**
- a) Karena `login.php` tidak penting untuk dilindungi
- b) Karena kalau dipasang, `login.php` akan MEMERIKSA session yang belum ada (karena pengunjung belum login) dan langsung redirect ke... `login.php` lagi — menciptakan LOOP tak berujung yang membuat tidak ada seorang pun bisa login
- c) `proteksi.php` hanya bisa dipasang sekali per project
- d) Login.php sudah otomatis terlindungi oleh PHP

**2. Kenapa `require_once "includes/proteksi.php";` harus jadi baris PALING ATAS, sebelum require lain?**
- a) Supaya kode terlihat rapi
- b) Karena `session_start()` di dalamnya harus dipanggil sebelum OUTPUT apa pun, dan idealnya pengecekan login terjadi SESEGERA MUNGKIN sebelum kode lain (seperti koneksi database) sempat dijalankan
- c) PHP mengharuskan urutan alfabetis pada require
- d) Tidak ada alasan teknis, cuma konvensi

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — logika di `proteksi.php` akan SELALU mengarahkan pengunjung yang belum login ke `login.php`; kalau `login.php` sendiri memakai proteksi ini, siapa pun yang BELUM login (termasuk yang baru mau login) akan diarahkan ke halaman itu berulang-ulang tanpa akhir.
2. **b)** — `session_start()` WAJIB berada sebelum output apa pun (aturan Bagian 3), dan secara logis tidak ada gunanya menjalankan operasi lain (seperti membuka koneksi database) sebelum memastikan pengunjung memang berhak mengakses halaman itu sama sekali.

</details>

> 🎯 **Milestone 5:** SEMUA halaman admin sekarang benar-benar TERLINDUNGI — celah keamanan yang disadari di penutup W14 sudah SEPENUHNYA tertutup.

---

## ➡️ Lanjut ke Bagian 6

Sekarang kita lengkapi dengan Logout — cara admin keluar dari sesinya dengan aman.

**[Lanjut ke Bagian 6: Logout: Menghancurkan Session →](view.html?file=materi/week-15/materi-6.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 15, Bagian 5/11</i></p>
