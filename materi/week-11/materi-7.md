📍 **Bagian 7 dari 11** — Minggu 11: PHP Dasar & Templating: Halaman Dinamis dengan Struktur Reusable
[← Bagian 6](view.html?file=materi/week-11/materi-6.md) | [Daftar Isi](view.html?file=materi/week-11/materi.md)

---

# LANGKAH 7 — INCLUDE/REQUIRE: HILANGKAN DUPLIKASI NAV/FOOTER (45 menit)

## Masalah yang AKHIRNYA Kita Selesaikan

Sejak **W02 Bagian 10**, kalian sudah tahu masalahnya: mengubah SATU link nav berarti mengedit file YANG SAMA di 10 tempat berbeda. Sekarang, dengan PHP, masalah ini SELESAI SELAMANYA.

## `include`: Menyisipkan Isi File Lain

```php
<?php include "includes/header.php"; ?>
```

Baris ini SAMA PERSIS efeknya dengan MENYALIN-TEMPEL seluruh isi `header.php` PERSIS di lokasi itu — bedanya, kalian cuma menulis SATU BARIS, dan isinya diambil dari SATU sumber file.

## Langkah 1: Buat Folder `includes/`

**Coba sekarang**, buat folder baru `includes/` di root project UMKM kalian.

## Langkah 2: Pindahkan Header + Nav ke `includes/header.php`

Ambil kode `<!DOCTYPE html>` sampai `</header>` dari `index.php` kalian (SEMUA bagian yang IDENTIK di semua halaman), pindahkan ke `includes/header.php`:

```php
<!-- includes/header.php -->
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $judul_halaman; ?> — Kedai Kopi Nusantara</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: { extend: { colors: { primary: '#6f4e37', secondary: '#c9a876' } } }
    }
  </script>
</head>
<body class="bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">

  <a href="#konten-utama" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 bg-primary text-white px-4 py-2 rounded-lg z-50">Lompat ke konten utama</a>

  <header class="bg-primary dark:bg-gray-800 text-white p-4 md:p-6 relative">
    <div class="max-w-4xl mx-auto flex justify-between items-center">
      <p class="text-xl font-bold m-0">Kedai Kopi Nusantara</p>
      <div class="flex items-center gap-3">
        <button id="btn-dark-mode" aria-label="Ganti tema gelap/terang" class="text-xl">🌙</button>
        <button id="btn-menu-mobile" aria-label="Buka menu navigasi" aria-expanded="false" class="md:hidden text-2xl">☰</button>
        <nav id="nav-menu" aria-label="Navigasi utama" class="hidden md:block absolute md:static top-16 left-0 right-0 bg-primary dark:bg-gray-800 md:bg-transparent p-4 md:p-0">
          <ul class="list-none m-0 p-0 flex flex-col md:flex-row gap-2 md:gap-4">
            <li><a href="index.php" class="text-white no-underline hover:underline block py-2 md:py-0 <?php echo ($halaman_aktif === 'beranda') ? 'font-bold underline' : ''; ?>">Beranda</a></li>
            <li><a href="katalog.php" class="text-white no-underline hover:underline block py-2 md:py-0 <?php echo ($halaman_aktif === 'katalog') ? 'font-bold underline' : ''; ?>">Menu</a></li>
            <li><a href="tentang.php" class="text-white no-underline hover:underline block py-2 md:py-0 <?php echo ($halaman_aktif === 'tentang') ? 'font-bold underline' : ''; ?>">Tentang</a></li>
            <li><a href="kontak.php" class="text-white no-underline hover:underline block py-2 md:py-0 <?php echo ($halaman_aktif === 'kontak') ? 'font-bold underline' : ''; ?>">Kontak</a></li>
          </ul>
        </nav>
      </div>
    </div>
  </header>

  <main id="konten-utama" class="max-w-4xl mx-auto px-4 py-8 md:py-12">
```

**Perhatikan DUA hal BARU yang PENTING:**
1. `<?php echo $judul_halaman; ?>` — variabel yang akan DIISI BERBEDA oleh tiap halaman SEBELUM meng-`include` header ini (misalnya "Beranda" untuk `index.php`, "Menu" untuk `katalog.php`).
2. `$halaman_aktif` dipakai untuk MENYOROTI menu yang sedang aktif — MENGGANTIKAN cara MANUAL yang kalian tulis beda-beda di tiap file sejak **W06 Bagian 2**.

Perhatikan JUGA: `<main id="konten-utama" ...>` SENGAJA dibuka di sini TAPI belum ditutup — karena ISI KONTEN UTAMA (yang beda tiap halaman) akan ditulis SETELAH `include` ini, dan `</main>` akan ditutup NANTI di `footer.php`.

## Langkah 3: Pindahkan Footer ke `includes/footer.php`

```php
<!-- includes/footer.php -->
  </main>

  <footer class="bg-primary dark:bg-gray-800 text-white pt-12 pb-6 px-4">
    <div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
      <div>
        <h3 class="font-semibold mb-3">Kedai Kopi Nusantara</h3>
        <p class="text-sm opacity-80 m-0">Kopi asli Nusantara dengan racikan modern, sejak 2020.</p>
      </div>
      <div>
        <h3 class="font-semibold mb-3">Navigasi</h3>
        <ul class="list-none p-0 space-y-2 text-sm opacity-80">
          <li><a href="index.php" class="hover:underline">Beranda</a></li>
          <li><a href="katalog.php" class="hover:underline">Menu</a></li>
          <li><a href="tentang.php" class="hover:underline">Tentang</a></li>
          <li><a href="kontak.php" class="hover:underline">Kontak</a></li>
        </ul>
      </div>
      <div>
        <h3 class="font-semibold mb-3">Kontak</h3>
        <address class="not-italic text-sm opacity-80">
          <p class="m-0">Jl. Merdeka No. 10, Ketapang</p>
        </address>
      </div>
    </div>
    <div class="max-w-4xl mx-auto border-t border-white/20 pt-6 text-center text-sm opacity-70">
      <p class="m-0">&copy; <?php echo date("Y"); ?> Kedai Kopi Nusantara. Semua hak dilindungi.</p>
    </div>
  </footer>

  <script src="assets/js/main.js"></script>
</body>
</html>
```

Perhatikan `<?php echo date("Y"); ?>` — tahun copyright sekarang OTOMATIS mengikuti tahun SERVER, tidak perlu diubah manual tiap tahun baru!

## Langkah 4: Halaman Jadi SANGAT Ringkas

```php
<!-- index.php SETELAH pakai include -->
<?php
  $judul_halaman = "Beranda";
  $halaman_aktif = "beranda";
  include "includes/header.php";
?>

  <section class="mb-12">
    <h1 class="text-2xl md:text-4xl font-bold text-primary dark:text-secondary mb-4">Selamat Datang di Kedai Kopi Nusantara</h1>
    <p class="text-gray-700 dark:text-gray-300">Kedai Kopi Nusantara menyajikan kopi asli Nusantara...</p>
  </section>

  <!-- ...konten khusus Beranda lainnya... -->

<?php include "includes/footer.php"; ?>
```

**BANDINGKAN INI** dengan `index.html` kalian SEBELUM migrasi — perhatikan betapa PENDEKNYA sekarang! Nav dan footer TIDAK LAGI ditulis di file ini sama sekali — cuma DUA baris `include`, dan konten UNIK halaman itu di antaranya.

## `include` vs `require`: Bedanya Apa?

| | `include` | `require` |
|---|-----------|-----------|
| Kalau file TIDAK DITEMUKAN | Muncul WARNING, tapi halaman TETAP jalan (bagian lain tetap tampil) | ERROR FATAL, halaman BERHENTI total |
| Kapan dipakai | File yang "boleh" hilang tanpa merusak keseluruhan (jarang) | File yang WAJIB ada supaya halaman bisa berfungsi (nav, footer — SELALU pakai ini) |

**Untuk semester ini, biasakan pakai `require` untuk header/footer** (karena WAJIB ada, halaman tidak masuk akal tanpa itu) — `include` lebih cocok untuk konten OPSIONAL yang jarang kita pakai di course ini.

## `include_once` / `require_once`: Mencegah Duplikasi

```php
<?php require_once "includes/header.php"; ?>
```

Kalau (karena suatu alasan) file yang SAMA di-`include`/`require` LEBIH dari sekali dalam satu request, PHP akan mencoba memuatnya BERKALI-KALI (bisa menyebabkan error "function sudah didefinisikan", dst). `_once` memastikan file itu HANYA dimuat SEKALI, walau dipanggil berkali-kali. **Untuk semester ini, biasakan SELALU pakai `require_once`** sebagai kebiasaan aman.

## Latihan Cepat (Project Personal)

**Coba sekarang** (opsional), terapkan pola `includes/header.php` + `includes/footer.php` ke `blog-pribadi.php` dan `detail-hobi.php` kalian.

## Terapkan ke Project Kamu

**Coba sekarang**, terapkan MIGRASI `require_once` ke SEMUA 5 halaman PUBLIK project UMKM kalian (`index.php`, `katalog.php`, `detail-produk.php`, `tentang.php`, `kontak.php`):
1. Buat `includes/header.php` dan `includes/footer.php` dengan pola di atas.
2. Di TIAP halaman, tentukan `$judul_halaman` dan `$halaman_aktif` SEBELUM `require_once "includes/header.php"`.
3. HAPUS kode header/nav/footer yang tadinya ada di TIAP file, ganti dengan `require_once`.
4. Test SEMUA halaman — pastikan tampilan IDENTIK seperti sebelumnya, dan menu aktif tersorot dengan benar sesuai halaman.

### 🧩 Cek Pemahaman

**1. Kenapa `require` (bukan `include`) dianjurkan untuk memuat header/footer?**
- a) `require` lebih cepat
- b) Header/footer WAJIB ada supaya halaman berfungsi; kalau filenya hilang, `require` akan langsung menghentikan halaman (memberi tahu masalah dengan jelas), bukan diam-diam melanjutkan tanpa nav/footer
- c) `include` sudah tidak didukung
- d) Tidak ada beda penting

**2. Apa manfaat variabel `$halaman_aktif` yang diset SEBELUM `require_once "includes/header.php"`?**
- a) Mempercepat loading halaman
- b) Memungkinkan header.php menyorot menu nav yang sesuai dengan halaman yang sedang dibuka, tanpa perlu menulis manual di tiap file
- c) Wajib menurut sintaks PHP
- d) Mengubah warna halaman

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — karena header/footer adalah bagian STRUKTURAL yang wajib ada, `require` yang gagal total (bukan cuma warning) lebih AMAN — memaksa developer segera menyadari dan memperbaiki masalah, dibanding halaman yang "terlihat jalan" tapi sebenarnya rusak (tanpa nav/footer).
2. **b)** — dengan `$halaman_aktif` diset di TIAP halaman sebelum include, `header.php` yang SAMA bisa secara otomatis menentukan menu mana yang harus disorot/aktif, menggantikan cara manual yang berbeda-beda di tiap file (W06).

</details>

> 🎯 **Milestone 7:** Nav dan footer project UMKM kalian SEKARANG cuma ada di DUA file (`includes/header.php`, `includes/footer.php`) — mengubah SATU link nav sekarang cukup di SATU tempat, otomatis berlaku ke SEMUA halaman.

---

## ➡️ Lanjut ke Bagian 8

Templating sudah selesai. Sekarang kita render katalog produk OTOMATIS dari array PHP — konsep yang sama seperti render list JavaScript (W10), tapi kali ini dari sisi SERVER.

**[Lanjut ke Bagian 8: Render Daftar Produk dari Array PHP →](view.html?file=materi/week-11/materi-8.md)**

[← Kembali ke Bagian 6](view.html?file=materi/week-11/materi-6.md) | [Daftar Isi](view.html?file=materi/week-11/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 11, Bagian 7/11</i></p>
