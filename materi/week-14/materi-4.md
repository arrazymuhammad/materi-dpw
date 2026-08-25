📍 **Bagian 4 dari 11** — Minggu 14: CRUD Lengkap: Create, Read, Update & Delete — Menghidupkan Halaman Manage
[← Bagian 3](view.html?file=materi/week-14/materi-3.md) | [Daftar Isi](view.html?file=materi/week-14/materi.md)

---

# LANGKAH 4 — VALIDASI SERVER-SIDE SEBELUM INSERT (35 menit)

## Kenapa `required` di HTML Saja Tidak Cukup

Ingat atribut `required`, `minlength`, `min` yang sudah ada di form sejak W06 — ini validasi **CLIENT-SIDE** (dijalankan browser SEBELUM form terkirim). Masalahnya: validasi client-side BISA DILEWATI — pengunjung bisa mematikan JavaScript, memakai tools seperti Postman untuk mengirim request langsung ke `tambah-produk.php`, atau memanipulasi HTML lewat DevTools. **Prinsip keamanan penting**: JANGAN PERNAH mempercayai input sepenuhnya hanya karena sudah "divalidasi" di sisi client — validasi SUNGGUHAN yang tidak bisa dilewati harus ada di SERVER (PHP), karena server adalah tempat TERAKHIR yang bisa mengontrol apa yang benar-benar masuk ke database.

## Menambahkan Validasi PHP

**Coba sekarang**, ubah `admin/tambah-produk.php`:

```php
<?php
  require_once "../includes/koneksi.php";
  $error = [];

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $deskripsi = trim($_POST['deskripsi']);

    if (strlen($nama) < 3) {
      $error[] = "Nama produk minimal 3 karakter.";
    }
    if ($kategori === "") {
      $error[] = "Kategori wajib dipilih.";
    }
    if (!is_numeric($harga) || $harga < 0) {
      $error[] = "Harga harus berupa angka dan tidak boleh negatif.";
    }
    if (strlen($deskripsi) < 10) {
      $error[] = "Deskripsi minimal 10 karakter.";
    }

    if (empty($error)) {
      $gambar = "assets/img/placeholder-produk.svg";
      $stmt = $pdo->prepare("INSERT INTO produk (nama, kategori, harga, stok, deskripsi, gambar) VALUES (?, ?, ?, ?, ?, ?)");
      $stmt->execute([$nama, $kategori, $harga, 0, $deskripsi, $gambar]);

      header("Location: produk.php?sukses=tambah");
      exit;
    }
  }

  $judul_halaman = "Tambah Produk";
  $halaman_aktif = "produk";
  require_once "includes/header.php";
?>
```

Bedah fungsi-fungsi baru:

- `trim()` — menghapus spasi kosong di awal/akhir teks (mencegah "   " dianggap nama valid).
- `strlen()` — menghitung panjang string, dipakai untuk cek minimal karakter (sama seperti `minlength` HTML, tapi kali ini di server).
- `is_numeric()` — mengecek apakah nilai berupa angka (mencegah teks sembarangan masuk ke kolom `harga` yang bertipe `INT`).
- `$error = []` — array kosong untuk MENGUMPULKAN semua pesan error (bukan `die()` langsung di error PERTAMA, supaya pengunjung bisa lihat SEMUA masalah sekaligus, bukan satu-satu).
- `if (empty($error))` — `INSERT` HANYA dijalankan kalau TIDAK ADA error sama sekali.

## Menampilkan Pesan Error ke Pengunjung

**Coba sekarang**, tambahkan blok ini TEPAT SETELAH `<h1>` di bagian HTML `admin/tambah-produk.php`:

```php
      <?php if (!empty($error)): ?>
        <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 rounded-lg p-4 mb-4">
          <ul class="list-disc pl-5 m-0">
            <?php foreach ($error as $pesan): ?>
              <li><?php echo $pesan; ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
```

**Coba sekarang**, uji dengan sengaja mengirim data TIDAK valid (nama "ab" saja, atau harga diisi teks) — pastikan pesan error yang SESUAI muncul, dan produk TIDAK masuk ke database.

## Latihan Cepat (Project Personal)

**Coba sekarang** di form project personal (Bagian 2), tambahkan validasi server-side serupa: judul minimal 3 karakter, isi tulisan minimal 10 karakter.

## Terapkan ke Project Kamu

**Coba sekarang**, tambahkan validasi server-side yang SESUAI ke `admin/tambah-produk.php` project UMKM kalian, tampilkan pesan error dengan pola yang sama.

### 🧩 Cek Pemahaman

**1. Kenapa validasi HANYA di HTML (`required`, `minlength`) TIDAK CUKUP untuk keamanan?**
- a) HTML tidak mendukung validasi sama sekali
- b) Validasi client-side bisa dilewati (JavaScript dimatikan, request dikirim langsung tanpa lewat form) — server adalah tempat TERAKHIR yang bisa memastikan data benar-benar valid
- c) `required` hanya bekerja di Chrome
- d) Validasi HTML lebih lambat dari PHP

**2. Kenapa error dikumpulkan ke dalam array `$error[]` alih-alih langsung `die()` di kesalahan PERTAMA?**
- a) `die()` tidak bisa dipakai di PHP
- b) Supaya pengunjung bisa melihat SEMUA masalah pada form sekaligus dalam satu kali submit, bukan harus memperbaiki satu-satu secara berulang
- c) Array lebih cepat dari `die()`
- d) Tidak ada alasan khusus

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — validasi client-side (HTML/JS) hanya kenyamanan bagi pengguna JUJUR yang memakai browser normal; siapa pun bisa mem-bypass-nya, sehingga validasi SERVER-SIDE adalah satu-satunya lapisan yang benar-benar bisa diandalkan untuk menjaga integritas data.
2. **b)** — mengumpulkan SEMUA error sebelum menghentikan proses memberi pengalaman yang jauh lebih baik: pengunjung memperbaiki semua kesalahan dalam SATU percobaan, bukan menemukan error baru setiap kali submit ulang.

</details>

> 🎯 **Milestone 4:** Form Tambah Produk sekarang punya validasi server-side yang tidak bisa dilewati, dengan pesan error yang jelas untuk pengunjung.

---

## ➡️ Lanjut ke Bagian 5

Sekarang kita tambahkan pesan sukses yang muncul setelah redirect, dan konfirmasi sekali lagi bahwa daftar produk memang sudah live dari database.

**[Lanjut ke Bagian 5: Read: Pesan Sukses & Daftar yang Sudah Live →](view.html?file=materi/week-14/materi-5.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 14, Bagian 4/11</i></p>
