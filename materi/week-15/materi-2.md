📍 **Bagian 2 dari 11** — Minggu 15: Authentication Dasar: Login & Proteksi Halaman Admin + Final Testing
[← Bagian 1](view.html?file=materi/week-15/materi.md) | [Daftar Isi](view.html?file=materi/week-15/materi.md)

---

# LANGKAH 2 — TABEL `admin` & PASSWORD HASHING (35 menit)

## Recap: Ingat Skema Tabel `admin` dari PROJECT_BRIEF.md

Ingat catatan singkat di [PROJECT_BRIEF.md](view.html?file=materi/PROJECT_BRIEF.md) sejak awal semester: "Tabel `admin` (untuk login, dibuat di W15) cukup sederhana: `id`, `username`, `password` (hashed)." Minggu itu akhirnya TIBA.

## Membuat Tabel `admin` Lewat phpMyAdmin

**Coba sekarang**, ulangi langkah W12 Bagian 5 (Create Table) untuk membuat tabel BARU di database `kedai_kopi_nusantara`:

| Name | Type | Length | Index | A_I |
|---|---|---|---|---|
| `id` | INT | (kosongkan) | PRIMARY | ✅ |
| `username` | VARCHAR | `50` | — | — |
| `password` | VARCHAR | `255` | — | — |

**Perhatikan panjang `password` yang JAUH lebih besar (255) dibanding kolom teks pendek lain** — hasil hash password (dijelaskan di bawah) menghasilkan STRING PANJANG (biasanya 60 karakter untuk algoritma default PHP, tapi 255 memberi ruang aman untuk algoritma lain di masa depan).

## Kenapa Password TIDAK BOLEH Disimpan Sebagai Teks Polos

Bayangkan skenario BURUK: database bocor (diretas, atau file backup `.sql` tersebar tanpa sengaja). Kalau kolom `password` berisi teks polos ("admin123"), SIAPA PUN yang melihat data itu langsung tahu password ASLI setiap akun — dan karena banyak orang memakai ULANG password yang sama di berbagai layanan, kebocoran SATU database bisa membahayakan akun mereka di tempat LAIN juga. Ini SALAH SATU pelanggaran keamanan paling umum dan paling merugikan di dunia nyata.

## `password_hash()` — Mengubah Password Jadi "Sidik Jari" Satu Arah

PHP punya fungsi bawaan untuk ini:

```php
$password_asli = "admin123";
$password_hash = password_hash($password_asli, PASSWORD_DEFAULT);
echo $password_hash;
// Contoh hasil: $2y$10$T5xJ8vK3mN...  (string panjang, acak terlihat)
```

`password_hash()` mengubah password jadi **hash** — string acak yang SECARA PRAKTIS tidak bisa "dibalik" kembali jadi password asli (ini disebut fungsi SATU ARAH). `PASSWORD_DEFAULT` memberi tahu PHP memakai algoritma hashing TERBAIK yang tersedia saat ini (PHP bisa meng-upgrade algoritma ini di versi masa depan tanpa kalian perlu mengubah kode).

**Sifat penting:** memanggil `password_hash()` dengan password YANG SAMA berkali-kali akan menghasilkan HASH YANG BERBEDA setiap kali (karena ada "garam"/*salt* acak yang otomatis disisipkan) — ini NORMAL dan justru bagian dari keamanannya, BUKAN bug.

## Membuat Akun Admin Pertama

Karena `password_hash()` perlu dijalankan lewat PHP (bukan lewat form Insert phpMyAdmin biasa), **coba sekarang** buat file SEMENTARA `buat-admin.php` di root project:

```php
<?php
  require_once "includes/koneksi.php";

  $username = "admin";
  $password_asli = "kopinusantara123";
  $password_hash = password_hash($password_asli, PASSWORD_DEFAULT);

  $stmt = $pdo->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
  $stmt->execute([$username, $password_hash]);

  echo "Akun admin berhasil dibuat! Username: $username, Password: $password_asli";
?>
```

Akses SEKALI lewat browser (`http://localhost/<nama-proyek>/buat-admin.php`), pastikan muncul pesan sukses, **coba sekarang** cek tab Browse tabel `admin` di phpMyAdmin — kolom `password` akan berisi STRING HASH PANJANG, BUKAN "kopinusantara123". **Setelah berhasil, HAPUS `buat-admin.php`** — file ini cuma untuk membuat akun PERTAMA kali, tidak boleh dibiarkan aktif (siapa pun yang mengaksesnya bisa membuat akun admin baru berulang-ulang).

## Latihan Cepat (Project Personal)

**Coba sekarang**, jalankan (di file test sementara) `password_hash("passwordku", PASSWORD_DEFAULT)`, `echo` hasilnya, jalankan LAGI dengan password yang SAMA — perhatikan hasilnya BERBEDA setiap kali dijalankan.

## Terapkan ke Project Kamu

**Coba sekarang**, buat tabel `admin` dan akun admin pertama untuk project UMKM kalian dengan pola yang SAMA, lalu hapus file pembuat akun setelah berhasil.

### 🧩 Cek Pemahaman

**1. Kenapa password TIDAK BOLEH disimpan sebagai teks polos di database?**
- a) Teks polos memakan lebih banyak ruang penyimpanan
- b) Kalau database bocor, siapa pun bisa langsung melihat password asli setiap akun — berbahaya terutama karena banyak orang memakai ulang password yang sama di berbagai layanan
- c) MySQL tidak mendukung penyimpanan teks panjang
- d) Password teks polos membuat query lebih lambat

**2. Kenapa hasil `password_hash()` untuk password YANG SAMA berbeda setiap kali dipanggil?**
- a) Ini adalah bug PHP yang harus dihindari
- b) Ada "garam" (salt) acak yang otomatis disisipkan setiap pemanggilan — ini bagian dari desain keamanannya, bukan kesalahan
- c) PHP mengacak hasil secara sengaja tanpa alasan teknis
- d) Karena algoritma hashing berubah setiap detik

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — password teks polos adalah risiko keamanan SERIUS: begitu data bocor, dampaknya bisa meluas jauh melampaui satu aplikasi, karena kebiasaan pengguna memakai ulang password yang sama di banyak tempat.
2. **b)** — salt acak membuat hash dari password yang identik tetap terlihat BERBEDA, mencegah teknik serangan seperti "rainbow table" yang mengandalkan hash yang bisa diprediksi/dicocokkan langsung.

</details>

> 🎯 **Milestone 2:** Tabel `admin` sudah dibuat dengan SATU akun admin yang password-nya tersimpan dalam bentuk hash aman, bukan teks polos.

---

## ➡️ Lanjut ke Bagian 3

Sekarang kita pelajari Session PHP — mekanisme yang akan "mengingat" siapa yang sudah login.

**[Lanjut ke Bagian 3: Session PHP: session_start() & $_SESSION →](view.html?file=materi/week-15/materi-3.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 15, Bagian 2/11</i></p>
