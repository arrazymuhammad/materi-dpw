📍 **Bagian 7 dari 11** — Minggu 14: CRUD Lengkap: Create, Read, Update & Delete — Menghidupkan Halaman Manage
[← Bagian 6](view.html?file=materi/week-14/materi-6.md) | [Daftar Isi](view.html?file=materi/week-14/materi.md)

---

# LANGKAH 7 — UPDATE: MEMPROSES UPDATE (35 menit)

## `UPDATE` Lewat Prepared Statement

Ingat sintaks `UPDATE` manual dari W12 Bagian 8 — sekarang versi PHP-nya, ditambahkan validasi (Bagian 4) dan pola PRG (Bagian 3) yang SAMA:

```php
<?php
  require_once "../includes/koneksi.php";

  $id = $_GET['id'] ?? null;
  $error = [];

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = trim($_POST['deskripsi']);

    if (strlen($nama) < 3) {
      $error[] = "Nama produk minimal 3 karakter.";
    }
    if (!is_numeric($harga) || $harga < 0) {
      $error[] = "Harga harus berupa angka dan tidak boleh negatif.";
    }
    if (!is_numeric($stok) || $stok < 0) {
      $error[] = "Stok harus berupa angka dan tidak boleh negatif.";
    }
    if (strlen($deskripsi) < 10) {
      $error[] = "Deskripsi minimal 10 karakter.";
    }

    if (empty($error)) {
      $stmt = $pdo->prepare("UPDATE produk SET nama = ?, kategori = ?, harga = ?, stok = ?, deskripsi = ? WHERE id = ?");
      $stmt->execute([$nama, $kategori, $harga, $stok, $deskripsi, $id]);

      header("Location: produk.php?sukses=ubah");
      exit;
    }
  }

  $stmt = $pdo->prepare("SELECT * FROM produk WHERE id = ?");
  $stmt->execute([$id]);
  $produk = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$produk) {
    die("Produk tidak ditemukan. <a href='produk.php'>Kembali ke Daftar Produk</a>");
  }

  $judul_halaman = "Edit Produk";
  $halaman_aktif = "produk";
  require_once "includes/header.php";
?>
```

## Mengingat Lagi: `WHERE` WAJIB pada `UPDATE`

Ingat peringatan FATAL dari W12 Bagian 8 — `UPDATE produk SET ... WHERE id = ?` HARUS punya `WHERE id = ?`, kalau lupa, SEMUA baris di tabel akan ikut berubah. Perhatikan placeholder `?` TERAKHIR di query ini KHUSUS untuk `WHERE id = ?` — pastikan urutan `execute([$nama, $kategori, $harga, $stok, $deskripsi, $id])` menaruh `$id` di URUTAN TERAKHIR, PERSIS sesuai urutan placeholder-nya.

## Kenapa Query `SELECT` untuk Pre-fill Dipindah ke BAWAH Blok `if POST`

Perhatikan struktur kode: query `SELECT` (untuk pre-fill form, Bagian 6) sekarang ditulis SETELAH blok `if ($_SERVER['REQUEST_METHOD'] === 'POST')`, BUKAN sebelumnya. Alasannya: kalau form BERHASIL diproses (`empty($error)`), kita langsung `header("Location: ...")` dan `exit;` — TIDAK PERNAH sampai ke baris `SELECT` itu. Tapi kalau ADA error validasi (atau halaman baru pertama kali dibuka via GET), eksekusi akan "jatuh" ke baris `SELECT` — mengambil data produk TERBARU untuk ditampilkan lagi di form (bersama pesan error, kalau ada).

## Menguji Coba

**Coba sekarang**, buka `admin/produk.php`, klik "Edit" pada salah satu produk, ubah harga atau stoknya, klik "Simpan Perubahan". Pastikan:
1. Diarahkan kembali ke `produk.php` dengan pesan "Produk berhasil diperbarui!"
2. Data di tabel produk BERUBAH sesuai yang baru saja diedit
3. Buka `katalog.php`, pastikan perubahan (misal harga baru) ikut terlihat di sana juga

## Terapkan ke Project Kamu

**Coba sekarang**, terapkan pola UPDATE + validasi + PRG yang SAMA di `admin/edit-produk.php` project UMKM kalian.

### 🧩 Cek Pemahaman

**1. Kenapa urutan nilai di `execute([$nama, $kategori, $harga, $stok, $deskripsi, $id])` harus PERSIS sesuai urutan placeholder `?` di query?**
- a) Urutan tidak penting, PDO akan mencocokkan otomatis
- b) Karena placeholder posisi (`?`) dicocokkan berdasarkan URUTAN, bukan nama — kalau tertukar, nilai bisa masuk ke kolom yang SALAH
- c) Karena PHP mengurutkan array secara otomatis
- d) Hanya untuk kerapian kode

**2. Kenapa query `SELECT` untuk pre-fill form ditulis SETELAH blok pemrosesan `POST`, bukan sebelumnya?**
- a) Supaya kode lebih pendek
- b) Karena kalau UPDATE berhasil, eksekusi sudah berhenti lewat `exit;` sebelum mencapai baris itu; SELECT baru dijalankan kalau form BELUM valid/berhasil, untuk menampilkan ulang data (dan error) di form
- c) Tidak ada alasan khusus, urutan bebas
- d) Karena SELECT harus selalu di akhir file

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — placeholder posisi seperti `?` HANYA dicocokkan berdasarkan URUTAN kemunculannya di query dan di array `execute()`; PDO tidak "menebak" mana nilai untuk kolom mana, jadi urutan yang salah akan membuat data tersimpan di kolom yang keliru.
2. **b)** — struktur ini SENGAJA memanfaatkan `exit;` di jalur sukses: kalau proses UPDATE berhasil, program sudah selesai (redirect) sebelum baris SELECT dieksekusi; SELECT hanya relevan dijalankan pada jalur GAGAL/pertama kali dibuka, untuk menyajikan ulang data ke form.

</details>

> 🎯 **Milestone 7:** Operasi Update sudah SEPENUHNYA berfungsi — perubahan pada form Edit benar-benar tersimpan ke database dan terlihat di semua halaman yang menampilkan produk itu.

---

## ➡️ Lanjut ke Bagian 8

Terakhir dari tiga operasi tulis: Delete — menghidupkan tombol Hapus yang sejak W07/W09 baru sebatas konfirmasi visual.

**[Lanjut ke Bagian 8: Delete: Menghapus Produk Sungguhan →](view.html?file=materi/week-14/materi-8.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 14, Bagian 7/11</i></p>
