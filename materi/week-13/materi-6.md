📍 **Bagian 6 dari 11** — Minggu 13: Connecting PHP to MySQL with PDO: Menampilkan Data Asli
[← Bagian 5](view.html?file=materi/week-13/materi-5.md) | [Daftar Isi](view.html?file=materi/week-13/materi.md)

---

# LANGKAH 6 — DETAIL PRODUK DINAMIS LEWAT `$_GET` (40 menit)

## Recap: Kenapa `detail-produk.php` Masih Statis Sejak W11

Ingat catatan W11: `detail-produk.php` sengaja HANYA menampilkan SATU produk contoh (hardcode "Kopi Susu Gula Aren"), karena waktu itu kita belum punya cara AMAN mengambil produk TERTENTU berdasarkan `id` dari URL. Sekarang, dengan prepared statement (Bagian 5), kita akhirnya siap membuatnya benar-benar dinamis.

## Mengirim `id` Lewat URL

**Coba sekarang**, ubah link "Lihat Detail" di `index.php` (Produk Unggulan) dan tambahkan link serupa di `katalog.php`, supaya menyertakan `id` produk:

```php
<a href="detail-produk.php?id=<?php echo $produk['id']; ?>" class="text-primary dark:text-secondary font-semibold hover:underline text-sm">Lihat Detail →</a>
```

`?id=<?php echo $produk['id']; ?>` menghasilkan URL seperti `detail-produk.php?id=3` — nilai `3` ini akan tertangkap di `$_GET['id']` pada halaman `detail-produk.php`.

## Mengambil Produk Berdasarkan `id` dengan Prepared Statement

**Coba sekarang**, ubah bagian atas `detail-produk.php`:

```php
<?php
  require_once "includes/functions.php";
  require_once "includes/koneksi.php";

  $id = $_GET['id'];
  $stmt = $pdo->prepare("SELECT * FROM produk WHERE id = ?");
  $stmt->execute([$id]);
  $produk = $stmt->fetch(PDO::FETCH_ASSOC);

  $judul_halaman = $produk['nama'];
  $halaman_aktif = "";
  require_once "includes/header.php";
?>
```

Perhatikan urutannya PENTING: kita HARUS mengambil `$produk` DULU (untuk tahu `$produk['nama']`), BARU set `$judul_halaman` dan `require_once "includes/header.php"` — ingat aturan W11 Bagian 7: variabel untuk header harus di-set SEBELUM header di-include.

## Mengganti Konten Statis dengan Variabel Dinamis

**Coba sekarang**, ganti SEMUA teks hardcode di badan `detail-produk.php` dengan `$produk[...]`:

```php
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <img src="<?php echo $produk['gambar']; ?>" alt="<?php echo $produk['nama']; ?>" class="w-full rounded-lg shadow-md">

      <div>
        <h1 class="text-3xl font-bold text-primary dark:text-secondary mb-2"><?php echo $produk['nama']; ?></h1>
        <p class="text-2xl font-semibold mb-4"><?php echo formatRupiah($produk['harga']); ?></p>
        <p class="text-gray-700 dark:text-gray-300 mb-4"><?php echo $produk['deskripsi']; ?></p>

        <a href="kontak.php" class="inline-block bg-primary text-white px-6 py-3 rounded-lg transition-colors duration-200 hover:bg-secondary">Pesan Sekarang</a>
      </div>
    </div>
```

Bagian tab (Deskripsi/Spesifikasi/Ulasan) dan accordion FAQ TETAP boleh berisi teks semi-statis untuk spesifikasi/ulasan (skema tabel `produk` kita belum punya kolom untuk itu — di luar cakupan skema minimal `PROJECT_BRIEF.md`), tapi tab "Deskripsi" sebaiknya ikut memakai `<?php echo $produk['deskripsi']; ?>` supaya konsisten.

## Menangani Kasus `id` Tidak Ditemukan

Bagaimana kalau pengunjung mengakses `detail-produk.php` TANPA `?id=` sama sekali, atau dengan `id` yang tidak ada di database? `fetch()` akan mengembalikan `false` (bukan array) — kalau ini tidak ditangani, `$produk['nama']` akan memicu error "Undefined array key" atau "trying to access array offset on false".

**Coba sekarang**, tambahkan pengecekan SEBELUM baris yang mengakses `$produk`:

```php
<?php
  require_once "includes/functions.php";
  require_once "includes/koneksi.php";

  $id = $_GET['id'] ?? null;
  $stmt = $pdo->prepare("SELECT * FROM produk WHERE id = ?");
  $stmt->execute([$id]);
  $produk = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$produk) {
    die("Produk tidak ditemukan. <a href='katalog.php'>Kembali ke Menu</a>");
  }

  $judul_halaman = $produk['nama'];
  $halaman_aktif = "";
  require_once "includes/header.php";
?>
```

`$_GET['id'] ?? null` memakai **null coalescing operator** (`??`) — kalau `$_GET['id']` TIDAK ADA, gunakan `null` sebagai gantinya (mencegah error "undefined array key" langsung di baris ini). `if (!$produk)` mengecek apakah `fetch()` gagal menemukan baris manapun, lalu `die()` menghentikan eksekusi dengan pesan yang ramah.

**Coba sekarang**, uji dengan mengakses `detail-produk.php` tanpa `?id=` dan dengan `?id=999` (angka yang tidak ada) — pastikan muncul pesan "Produk tidak ditemukan", BUKAN error PHP mentah.

## Terapkan ke Project Kamu

**Coba sekarang**, terapkan pola yang SAMA ke halaman detail project UMKM kalian: link dari katalog membawa `?id=`, `detail-produk.php` (atau nama halaman detail kalian) mengambil produk lewat prepared statement, dengan penanganan kasus "tidak ditemukan".

### 🧩 Cek Pemahaman

**1. Kenapa `$id = $_GET['id']` HARUS dimasukkan lewat `execute([$id])` (prepared statement), bukan digabung langsung ke string query?**
- a) Supaya kode lebih pendek
- b) Untuk mencegah SQL Injection — `$_GET` adalah input dari pengunjung yang tidak bisa dipercaya begitu saja
- c) Karena PDO mengharuskan semua variabel lewat execute()
- d) Tidak ada alasan keamanan, murni gaya penulisan

**2. Apa yang dikembalikan `fetch()` kalau tidak ada baris yang cocok dengan kondisi `WHERE`?**
- a) Array kosong
- b) `false`
- c) `0`
- d) Error PHP otomatis

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `$_GET['id']` sepenuhnya dikendalikan oleh pengunjung lewat URL; tanpa prepared statement, nilai ini bisa disusupi potongan SQL berbahaya (Bagian 5) — prepared statement memastikan nilai itu SELALU diperlakukan sebagai data murni.
2. **b)** — `fetch()` mengembalikan `false` (bukan array atau error) saat tidak ada baris yang cocok; inilah kenapa kode harus SECARA EKSPLISIT memeriksa `if (!$produk)` sebelum mengakses elemen di dalamnya.

</details>

> 🎯 **Milestone 6:** `detail-produk.php` sekarang benar-benar DINAMIS — menampilkan produk SESUAI `id` yang diklik dari katalog, aman dari SQL Injection, dan menangani kasus produk tidak ditemukan dengan baik.

---

## ➡️ Lanjut ke Bagian 7

Sekarang kita pastikan SEMUA halaman publik lain sudah konsisten menerapkan pola PDO ini.

**[Lanjut ke Bagian 7: Menerapkan ke Semua Halaman Publik →](view.html?file=materi/week-13/materi-7.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 13, Bagian 6/11</i></p>
