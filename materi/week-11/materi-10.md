📍 **Bagian 10 dari 11** — Minggu 11: PHP Dasar & Templating: Halaman Dinamis dengan Struktur Reusable
[← Bagian 9](view.html?file=materi/week-11/materi-9.md) | [Daftar Isi](view.html?file=materi/week-11/materi.md)

---

# LANGKAH 10 — MENERAPKAN KE SEMUA HALAMAN (35 menit)

## Sisi Admin Butuh Templating SENDIRI

Ingat dari **W06 Bagian 1-2** — sidebar admin punya struktur BERBEDA dari nav publik. Ini berarti admin butuh `includes/` SENDIRI (letakkan di `admin/includes/`, TERPISAH dari `includes/` publik):

```php
<!-- admin/includes/header.php -->
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $judul_halaman; ?> — Admin Kedai Kopi Nusantara</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { darkMode: 'class', theme: { extend: { colors: { primary: '#6f4e37', secondary: '#c9a876' } } } }
  </script>
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100">
  <div class="flex flex-col md:flex-row min-h-screen">

    <aside class="w-full md:w-64 md:flex-shrink-0 bg-primary dark:bg-gray-800 text-white p-4">
      <h2 class="text-xl font-bold mb-6">Admin Kedai Kopi</h2>
      <nav aria-label="Navigasi admin">
        <ul class="list-none p-0 space-y-1">
          <li><a href="dashboard.php" class="block px-3 py-2 rounded-lg <?php echo ($halaman_aktif === 'dashboard') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10'; ?>">📊 Dashboard</a></li>
          <li><a href="produk.php" class="block px-3 py-2 rounded-lg <?php echo ($halaman_aktif === 'produk') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10'; ?>">☕ Produk</a></li>
        </ul>
      </nav>
      <a href="../index.php" class="block mt-8 text-sm opacity-70 hover:opacity-100">← Kembali ke Website</a>
    </aside>

    <main class="flex-grow p-6">
```

```php
<!-- admin/includes/footer.php -->
    </main>
  </div>

  <script src="../assets/js/main.js"></script>
</body>
</html>
```

Perhatikan `$halaman_aktif` dipakai LAGI (konsep SAMA dari Bagian 7), sekarang untuk menyorot menu SIDEBAR alih-alih nav horizontal.

## Checklist Migrasi Lengkap 10 Halaman

**Coba sekarang**, pastikan SEMUA halaman sudah:

| Halaman | `$judul_halaman` | `$halaman_aktif` | Catatan Khusus |
|---------|----------------------|----------------------|--------------------|
| `index.php` | "Beranda" | "beranda" | — |
| `katalog.php` | "Menu" | "katalog" | Render `foreach` dari Bagian 8 |
| `detail-produk.php` | Nama produk | (tidak di nav utama) | Breadcrumb tetap manual untuk sekarang |
| `tentang.php` | "Tentang" | "tentang" | — |
| `kontak.php` | "Kontak" | "kontak" | Form BELUM diproses PHP (masih W14) |
| `admin/login.php` | "Login" | — | TIDAK pakai `admin/includes/header.php` (ingat W06 Bagian 3, tidak ada sidebar) |
| `admin/dashboard.php` | "Dashboard" | "dashboard" | — |
| `admin/produk.php` | "Produk" | "produk" | Render `foreach` juga (mirip katalog) |
| `admin/tambah-produk.php` | "Tambah Produk" | "produk" | — |
| `admin/edit-produk.php` | "Edit Produk" | "produk" | — |

## Path `include` yang Benar dari Folder `admin/`

⚠️ Ingat aturan relative path dari **W06 Bagian 1** — dari dalam `admin/produk.php`, path ke includes ADMIN sendiri cukup `"includes/header.php"` (karena `admin/includes/` ada SATU level di bawah `admin/`), TAPI kalau perlu mengakses `includes/` PUBLIK dari admin, harus `"../includes/..."`.

## Audit Akhir: Console + Link + Tampilan

**Coba sekarang**, untuk SEMUA 10 halaman:
1. Buka Console DevTools — pastikan TIDAK ADA error JavaScript (audit ini sudah kalian biasakan sejak W09 Bagian 9).
2. Lakukan link audit — klik SEMUA link, pastikan tidak ada 404.
3. Bandingkan tampilan SEBELUM (W10) dan SESUDAH (sekarang) migrasi — HARUS terlihat IDENTIK secara visual (migrasi PHP TIDAK mengubah tampilan, cuma STRUKTUR di baliknya).

## Latihan Cepat (Project Personal)

Migrasi lengkap project personal tetap OPSIONAL — kalau sudah melakukan sebagian di bagian-bagian sebelumnya, selesaikan konsistensinya sekarang.

## Terapkan ke Project Kamu

**Coba sekarang**, selesaikan migrasi `includes/` untuk SEMUA 10 halaman sesuai checklist di atas — publik pakai `includes/header.php`+`footer.php`, admin (kecuali login) pakai `admin/includes/header.php`+`footer.php` dengan sidebar.

### 🧩 Cek Pemahaman

**1. Kenapa admin butuh folder `includes/` SENDIRI, terpisah dari `includes/` publik?**
- a) Supaya lebih rumit
- b) Struktur layout admin (sidebar) berbeda total dari nav publik (horizontal), jadi template header/footer-nya juga harus berbeda
- c) PHP mewajibkan folder terpisah
- d) Tidak ada alasan, bisa digabung saja

**2. Kenapa `admin/login.php` TIDAK memakai `admin/includes/header.php` yang sama dengan halaman admin lain?**
- a) Login tidak butuh HTML
- b) Halaman Login tidak punya sidebar (pengguna belum "masuk" ke area admin), jadi strukturnya berbeda dari halaman admin lain (ingat W06 Bagian 3)
- c) Itu kesalahan yang perlu diperbaiki
- d) require_once tidak berfungsi di halaman login

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — layout admin (sidebar + area konten) secara struktural sangat berbeda dari nav horizontal publik; memaksakan satu template untuk keduanya akan membuat kode lebih rumit, bukan lebih sederhana.
2. **b)** — sesuai keputusan desain sejak W06, halaman Login sengaja TIDAK punya sidebar karena pengguna belum terautentikasi masuk ke area admin, jadi templatingnya berdiri sendiri, bukan dari `admin/includes/header.php`.

</details>

> 🎯 **Milestone 10:** SELURUH 10 halaman project UMKM kalian sekarang memakai templating PHP yang konsisten — tampilan identik seperti sebelumnya, tapi struktur kode di baliknya jauh lebih rapi dan mudah dipelihara.

---

## ➡️ Lanjut ke Bagian 11

Minggu paling transformatif sejauh ini sudah selesai — dari HTML statis ke PHP dengan templating sungguhan. Bagian terakhir merangkum semuanya, plus diskusi, quiz, dan tugas mandiri.

**[Lanjut ke Bagian 11: Penutup — Ringkasan, Diskusi, Quiz & Tugas →](view.html?file=materi/week-11/materi-11.md)**

[← Kembali ke Bagian 9](view.html?file=materi/week-11/materi-9.md) | [Daftar Isi](view.html?file=materi/week-11/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 11, Bagian 10/11</i></p>
