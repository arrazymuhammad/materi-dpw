📍 **Bagian 2 dari 11** — Minggu 13: Connecting PHP to MySQL with PDO: Menampilkan Data Asli
[← Bagian 1](view.html?file=materi/week-13/materi.md) | [Daftar Isi](view.html?file=materi/week-13/materi.md)

---

# LANGKAH 2 — MEMBUAT KONEKSI PDO (35 menit)

## Anatomi Koneksi PDO

```php
<?php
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
?>
```

Mari bedah baris demi baris:

- `new PDO(...)` — membuat OBJEK koneksi baru (ingat konsep object di W10/W11: PDO adalah class bawaan PHP, `$pdo` adalah instance-nya).
- String `"mysql:host=$host;dbname=$nama_database;charset=utf8mb4"` disebut **DSN (Data Source Name)** — "alamat" lengkap database yang ingin disambungkan: jenis database (`mysql`), lokasi server (`host`), dan nama database.
- `$user`/`$password` — kredensial login MySQL. Ingat dari W12: default Laragon adalah `root` tanpa password.
- `PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION` — mengatur PDO supaya kalau terjadi error database, PHP melempar **exception** (bisa ditangkap `try-catch`, ingat W09) alih-alih diam-diam gagal tanpa pesan jelas.

## Kenapa `try-catch` Wajib di Sini

Koneksi database bisa gagal karena banyak alasan: MySQL belum menyala, nama database salah ketik, password salah. TANPA `try-catch`, kegagalan ini akan menampilkan **error PHP mentah** ke pengunjung (termasuk detail teknis server yang seharusnya tidak terlihat publik) — dengan `try-catch`, kalian kendalikan PESAN apa yang ditampilkan saat gagal.

**Coba sekarang:** sengaja salah ketik nama database (`kedai_kopi_nusantaraa`, tambah 1 huruf), jalankan filenya, lihat pesan error yang muncul dari blok `catch`. Lalu kembalikan ke nama yang benar.

## Menyimpan Koneksi di File Terpisah

Ingat prinsip `includes/functions.php` (W11) — logika yang dipakai BANYAK halaman sebaiknya ditulis SEKALI. Koneksi database SAMA PERSIS butuh prinsip ini — SETIAP halaman yang butuh data produk akan butuh koneksi yang SAMA.

**Coba sekarang**, buat file `includes/koneksi.php`:

```php
<?php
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
?>
```

Sekarang `$pdo` bisa dipakai di halaman mana pun tinggal `require_once "includes/koneksi.php";` — persis pola yang sudah kalian kuasai sejak W11.

## Latihan Cepat (Project Personal)

**Coba sekarang** di project personal, buat `includes/koneksi.php` yang menyambung ke database blog pribadi kalian (nama database dari W12), pakai pola yang sama persis.

## Terapkan ke Project Kamu

**Coba sekarang**, buat `includes/koneksi.php` di project UMKM kalian, sesuaikan `$nama_database` dengan nama database kalian sendiri dari W12. Uji dengan membuat file sementara `test-koneksi.php`:

```php
<?php
  require_once "includes/koneksi.php";
  echo "Koneksi database berhasil!";
?>
```

Akses lewat `http://localhost/<nama-proyek>/test-koneksi.php` — pastikan muncul pesan sukses, BUKAN pesan error. Setelah berhasil, hapus file `test-koneksi.php` (cuma untuk tes).

### 🧩 Cek Pemahaman

**1. Apa itu DSN dalam konteks koneksi PDO?**
- a) Password database
- b) String "alamat" lengkap yang mendeskripsikan jenis, lokasi, dan nama database yang ingin disambungkan
- c) Nama file koneksi
- d) Query SQL pertama yang dijalankan

**2. Kenapa koneksi database sebaiknya ditulis di file `includes/koneksi.php` terpisah, bukan diulang di setiap halaman?**
- a) PHP mengharuskan demikian
- b) Supaya perubahan (misal ganti password database) cukup dilakukan di SATU tempat, dipakai lewat `require_once` di semua halaman yang butuh
- c) File terpisah membuat halaman loading lebih cepat
- d) Tidak ada alasan khusus

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — DSN (Data Source Name) adalah string terstruktur yang memberi tahu PDO jenis database, lokasi server, dan nama database yang dituju, sebelum kredensial login diperiksa.
2. **b)** — ini prinsip DRY (Don't Repeat Yourself) yang sama seperti `includes/header.php` W11: satu sumber kebenaran untuk konfigurasi yang dipakai berulang di banyak halaman.

</details>

> 🎯 **Milestone 2:** Koneksi PDO ke database sudah berhasil dan disimpan di `includes/koneksi.php`, siap dipakai halaman mana pun.

---

## ➡️ Lanjut ke Bagian 3

Sekarang saatnya menjalankan query `SELECT` PERTAMA lewat PDO, dan mengambil hasilnya ke dalam kode PHP.

**[Lanjut ke Bagian 3: Query SELECT Pertama Lewat PDO →](view.html?file=materi/week-13/materi-3.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 13, Bagian 2/11</i></p>
