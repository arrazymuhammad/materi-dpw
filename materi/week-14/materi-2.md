📍 **Bagian 2 dari 11** — Minggu 14: CRUD Lengkap: Create, Read, Update & Delete — Menghidupkan Halaman Manage
[← Bagian 1](view.html?file=materi/week-14/materi.md) | [Daftar Isi](view.html?file=materi/week-14/materi.md)

---

# LANGKAH 2 — CREATE: MENANGKAP FORM DENGAN `$_POST` (35 menit)

## Recap: `<form>` yang Sudah Ada Sejak W06

Buka `admin/tambah-produk.php` — form ini SUDAH punya semua field yang dibutuhkan sejak W06: `nama`, `kategori`, `harga`, `deskripsi`, `gambar`. Yang BELUM ada: atribut `action` (masih `"#"`, artinya kirim ke halaman itu sendiri tanpa tujuan jelas) dan kode PHP di baliknya untuk MENANGKAP data yang dikirim.

## `$_POST` — Superglobal untuk Data Form

Ingat W02: atribut `method="POST"` pada `<form>` artinya data dikirim TERSEMBUNYI di badan request (beda dari `method="GET"` yang menaruh data di URL, seperti `?id=` di W13). Di sisi PHP, data yang dikirim lewat `POST` bisa diakses lewat **`$_POST`** — array asosiatif SUPERGLOBAL (tersedia otomatis di SEMUA scope PHP, mirip `$_GET` yang sudah kalian pakai W13) dengan `name` setiap input sebagai key.

**Coba sekarang**, ubah baris paling atas `admin/tambah-produk.php`:

```php
<?php
  require_once "../includes/koneksi.php";

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
  }

  $judul_halaman = "Tambah Produk";
  $halaman_aktif = "produk";
  require_once "includes/header.php";
?>
```

`$_SERVER['REQUEST_METHOD']` adalah superglobal LAIN yang menyimpan info tentang request saat ini — nilainya `'GET'` untuk kunjungan halaman biasa, `'POST'` KHUSUS saat form dikirim. Mengecek ini penting supaya kode di dalam `if` HANYA jalan saat form BENAR-BENAR dikirim, bukan setiap kali halaman dibuka.

**Coba sekarang**, isi form Tambah Produk sembarang, klik Simpan — perhatikan `print_r($_POST)` menampilkan SEMUA data yang kalian ketik, dengan `name` field sebagai key: `nama`, `kategori`, `harga`, `deskripsi`. (Field `gambar` bertipe `file` TIDAK muncul di `$_POST` — file punya superglobal SENDIRI, `$_FILES`, yang di LUAR cakupan minggu ini; untuk sekarang field gambar akan diisi manual dengan nama file placeholder, dijelaskan di Bagian 3.)

## Mengambil Nilai Satu per Satu

```php
$nama = $_POST['nama'];
$kategori = $_POST['kategori'];
$harga = $_POST['harga'];
$deskripsi = $_POST['deskripsi'];
```

Persis seperti mengakses array asosiatif biasa (ingat W11) — `$_POST` HANYALAH array asosiatif, cuma isinya diisi OTOMATIS oleh PHP dari data form yang masuk.

## Latihan Cepat (Project Personal)

**Coba sekarang** di project personal, buat form sederhana (judul + isi tulisan blog) dengan `method="POST"`, tangkap datanya dengan `$_POST`, `print_r()` untuk memverifikasi.

## Terapkan ke Project Kamu

**Coba sekarang**, terapkan pola pengecekan `$_SERVER['REQUEST_METHOD'] === 'POST'` + `print_r($_POST)` di `admin/tambah-produk.php` project UMKM kalian, pastikan semua field form tertangkap dengan benar sebelum lanjut ke Bagian 3.

### 🧩 Cek Pemahaman

**1. Apa fungsi `$_POST` di PHP?**
- a) Menyimpan data permanen ke database
- b) Superglobal array asosiatif berisi data yang dikirim form dengan `method="POST"`, dengan `name` input sebagai key
- c) Fungsi untuk mengirim email
- d) Alternatif dari `echo`

**2. Kenapa kode penangkap `$_POST` dibungkus `if ($_SERVER['REQUEST_METHOD'] === 'POST')`?**
- a) Supaya kode itu HANYA jalan saat form benar-benar dikirim, bukan setiap kali halaman dibuka biasa (GET)
- b) Karena PHP mengharuskan pengecekan ini
- c) Untuk mempercepat loading halaman
- d) Tidak ada alasan khusus, sekadar gaya penulisan

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `$_POST` diisi otomatis oleh PHP berdasarkan data yang dikirim lewat form `method="POST"`; setiap `name` atribut pada input menjadi key untuk mengakses nilainya.
2. **a)** — tanpa pengecekan ini, kode yang mengakses `$_POST['nama']` dkk. akan mencoba berjalan bahkan saat halaman DIBUKA BIASA (belum ada form yang dikirim), menyebabkan error "undefined array key" karena `$_POST` masih kosong.

</details>

> 🎯 **Milestone 2:** Kalian berhasil menangkap data form Tambah Produk lewat `$_POST`, siap memasukkannya ke database di Bagian 3.

---

## ➡️ Lanjut ke Bagian 3

Sekarang data yang tertangkap ini benar-benar kita `INSERT` ke tabel `produk`.

**[Lanjut ke Bagian 3: Create: INSERT + Post/Redirect/Get →](view.html?file=materi/week-14/materi-3.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 14, Bagian 2/11</i></p>
