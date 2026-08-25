📍 **Bagian 3 dari 11** — Minggu 14: CRUD Lengkap: Create, Read, Update & Delete — Menghidupkan Halaman Manage
[← Bagian 2](view.html?file=materi/week-14/materi-2.md) | [Daftar Isi](view.html?file=materi/week-14/materi.md)

---

# LANGKAH 3 — CREATE: INSERT + POST/REDIRECT/GET (40 menit)

## Memperbaiki Atribut `action`

**Coba sekarang**, ubah baris `<form>` di `admin/tambah-produk.php`:

```html
<form action="tambah-produk.php" method="POST" class="flex flex-col gap-4">
```

`action="tambah-produk.php"` artinya form mengirim datanya KEMBALI ke halaman itu sendiri — pola yang disebut **self-submitting form**, umum dipakai untuk form CRUD sederhana seperti ini.

## `INSERT` Lewat Prepared Statement

Ingat sintaks `INSERT` manual dari W12 Bagian 8 — sekarang versi PHP-nya:

```php
<?php
  require_once "../includes/koneksi.php";

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $gambar = "assets/img/placeholder-produk.svg"; // upload file sungguhan di luar cakupan semester ini

    $stmt = $pdo->prepare("INSERT INTO produk (nama, kategori, harga, stok, deskripsi, gambar) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nama, $kategori, $harga, 0, $deskripsi, $gambar]);

    header("Location: produk.php?sukses=tambah");
    exit;
  }

  $judul_halaman = "Tambah Produk";
  $halaman_aktif = "produk";
  require_once "includes/header.php";
?>
```

Bedah baris demi baris:

- `$pdo->prepare("INSERT INTO produk (...) VALUES (?, ?, ?, ?, ?, ?)")` — ENAM placeholder `?`, satu untuk tiap kolom (kecuali `id`, tetap dikosongkan/`AUTO_INCREMENT` seperti W12).
- `$stmt->execute([$nama, $kategori, $harga, 0, $deskripsi, $gambar])` — array nilai HARUS urut PERSIS sesuai urutan placeholder. `stok` diisi `0` (produk baru dianggap belum ada stok, admin bisa update nanti).
- `header("Location: produk.php?sukses=tambah");` — memerintahkan BROWSER untuk pindah ke halaman lain (`produk.php`), dengan query string `?sukses=tambah` sebagai penanda (dipakai Bagian 5).
- `exit;` — **WAJIB** setelah `header("Location: ...")`, menghentikan eksekusi PHP SEGERA supaya kode di bawahnya (termasuk `require_once "includes/header.php";`) tidak ikut jalan dan mengirim HTML tambahan yang bisa merusak redirect.

## Pola Post/Redirect/Get (PRG) — Kenapa Redirect, Bukan Langsung Tampilkan Hasil

Kenapa tidak langsung menampilkan "Produk berhasil ditambahkan" di halaman `tambah-produk.php` itu sendiri? Karena kalau pengunjung menekan tombol **Refresh (F5)** browser SETELAH form dikirim, browser akan MENGIRIM ULANG data POST yang SAMA — kalau itu terjadi di halaman yang sama, produk yang SAMA bisa ter-`INSERT` DUA KALI tanpa sengaja. Pola **Post/Redirect/Get (PRG)** menyelesaikan ini: setelah `INSERT` berhasil, langsung REDIRECT (lewat `header("Location: ...")`) ke halaman LAIN (`produk.php`, method GET) — kalau pengunjung refresh SEKARANG, yang di-refresh adalah halaman GET itu, BUKAN form POST-nya lagi.

## Menguji Coba

**Coba sekarang**, buka `admin/tambah-produk.php`, isi form dengan produk baru (misal "Teh Melati", kategori "Non-Kopi", harga 14000, deskripsi apa saja), klik Simpan Produk. Kalian akan otomatis diarahkan ke `produk.php` — **coba sekarang** buka `katalog.php` di tab baru, pastikan "Teh Melati" MUNCUL di daftar produk sungguhan!

## Terapkan ke Project Kamu

**Coba sekarang**, terapkan pola INSERT + PRG yang SAMA di `admin/tambah-produk.php` project UMKM kalian — sesuaikan nama kolom dengan skema tabel kalian sendiri.

### 🧩 Cek Pemahaman

**1. Kenapa `exit;` WAJIB ditulis SEGERA setelah `header("Location: ...")`?**
- a) Supaya kode berjalan lebih cepat
- b) Untuk menghentikan eksekusi PHP secara langsung, mencegah kode di bawahnya (termasuk HTML tambahan) ikut dikirim dan mengganggu proses redirect
- c) `exit;` bersifat opsional, tidak wajib
- d) Untuk menutup koneksi database

**2. Apa masalah yang dicegah oleh pola Post/Redirect/Get (PRG)?**
- a) Form menjadi lebih lambat
- b) Data ter-INSERT dua kali (duplikat) kalau pengunjung menekan Refresh setelah form dikirim ke halaman yang sama
- c) SQL Injection
- d) Kesalahan tipe data

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `header()` hanya MENGIRIM instruksi redirect ke browser, TIDAK secara otomatis menghentikan skrip PHP; tanpa `exit;`, baris-baris setelahnya (seperti `require_once "includes/header.php";`) tetap dieksekusi dan bisa mencemari response.
2. **b)** — tanpa PRG, me-refresh halaman hasil submit form POST akan mengirim ULANG data yang sama ke server, berisiko menyebabkan `INSERT` (atau operasi tulis lain) terjadi berulang kali tanpa disengaja.

</details>

> 🎯 **Milestone 3:** Operasi Create sudah SEPENUHNYA berfungsi — produk baru benar-benar tersimpan ke database dan langsung muncul di katalog, dengan pola PRG yang aman dari duplikasi akibat refresh.

---

## ➡️ Lanjut ke Bagian 4

Sebelum lanjut ke Update, kita perkuat dulu Create dengan validasi server-side — form HTML5 (`required`, `min`) BISA dilewati kalau JavaScript browser dimatikan atau request dikirim langsung, jadi PHP tetap harus memvalidasi ulang.

**[Lanjut ke Bagian 4: Validasi Server-Side Sebelum Insert →](view.html?file=materi/week-14/materi-4.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 14, Bagian 3/11</i></p>
