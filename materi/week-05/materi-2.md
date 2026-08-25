📍 **Bagian 2 dari 11** — Minggu 5: Advanced HTML & CSS: Membangun Website Multi-Halaman
[← Bagian 1](view.html?file=materi/week-05/materi.md) | [Daftar Isi](view.html?file=materi/week-05/materi.md)

---

# LANGKAH 2 — HALAMAN DETAIL PRODUK (45 menit)

## Kenapa Perlu Halaman Detail Terpisah

Di Katalog, tiap produk cuma ditampilkan sekilas (nama, harga, gambar kecil). Pelanggan yang tertarik butuh informasi LEBIH: deskripsi lengkap, bahan/spesifikasi, ukuran/varian, dan tombol aksi yang jelas (pesan/hubungi). Halaman Detail Produk memenuhi kebutuhan ini.

## Struktur Halaman Detail Produk

```html
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kopi Susu Gula Aren — Kedai Kopi Nusantara</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { colors: { primary: '#6f4e37', secondary: '#c9a876' } } } }
  </script>
</head>
<body class="bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">

  <header>...(sama seperti halaman lain)...</header>

  <main class="max-w-4xl mx-auto px-4 py-8">
    <nav aria-label="Breadcrumb" class="text-sm text-gray-500 mb-6">
      <!-- breadcrumb dari Bagian 1 -->
    </nav>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <img src="assets/img/kopi-susu-gula-aren.svg" alt="Segelas kopi susu gula aren dengan es batu" class="w-full rounded-lg shadow-md">

      <div>
        <h1 class="text-3xl font-bold text-primary dark:text-secondary mb-2">Kopi Susu Gula Aren</h1>
        <p class="text-2xl font-semibold mb-4">Rp 18.000</p>
        <p class="text-gray-700 dark:text-gray-300 mb-4">Espresso premium dipadukan dengan susu segar dan gula aren asli dari petani lokal Ketapang. Rasa manis alami, tidak terlalu manis, cocok diminum panas maupun dingin.</p>

        <dl class="mb-6">
          <dt class="font-semibold">Kategori</dt>
          <dd class="mb-2 text-gray-600 dark:text-gray-400">Kopi Susu</dd>
          <dt class="font-semibold">Ukuran Tersedia</dt>
          <dd class="text-gray-600 dark:text-gray-400">Regular (250ml) / Large (350ml)</dd>
        </dl>

        <a href="kontak.html" class="inline-block bg-primary text-white px-6 py-3 rounded-lg transition-colors duration-200 hover:bg-secondary">Pesan Sekarang</a>
      </div>
    </div>
  </main>

  <footer>...(sama seperti halaman lain)...</footer>

</body>
</html>
```

Perhatikan pola layout: **Grid 2 kolom** (gambar di kiri, informasi di kanan pada desktop — `md:grid-cols-2`) yang otomatis bertumpuk jadi 1 kolom di mobile (default `grid-cols-1`, ingat dari W04 Bagian 5). Ini pola SANGAT umum untuk halaman detail produk di e-commerce manapun.

## `<dl>` untuk Spesifikasi Produk

Ingat dari **W02 Bagian 4** — `<dl>` (description list) cocok untuk pasangan "istilah: keterangan". Spesifikasi produk (Kategori, Ukuran, Bahan, dst) adalah kasus penggunaan yang sempurna untuk `<dl>`.

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
<img src="materi/week-05/referensi/assets/img/kopi-susu-gula-aren.svg" alt="Kopi susu gula aren" style="width:100%;border-radius:8px;">
<div>
<h1 style="font-size:1.5rem;font-weight:700;color:#6f4e37;margin:0 0 4px 0;">Kopi Susu Gula Aren</h1>
<p style="font-size:1.25rem;font-weight:600;margin:0 0 12px 0;">Rp 18.000</p>
<p style="color:#555;margin:0 0 12px 0;">Espresso premium dipadukan dengan susu segar dan gula aren asli.</p>
<dl style="margin:0;">
<dt style="font-weight:600;">Kategori</dt><dd style="margin:0 0 8px 0;color:#666;">Kopi Susu</dd>
<dt style="font-weight:600;">Ukuran</dt><dd style="margin:0;color:#666;">Regular / Large</dd>
</dl>
</div>
</div>
</div>

## Masalah yang Belum Terpecahkan: Satu File per Produk

**Coba pikirkan:** kalau kalian punya 10 produk, apakah kalian harus bikin 10 file HTML terpisah (`detail-kopi-susu.html`, `detail-americano.html`, dst), masing-masing hampir IDENTIK strukturnya, cuma beda konten?

**Jawabannya: iya, untuk sekarang.** Ini keterbatasan nyata HTML murni — duplikasi struktur untuk tiap produk. Rasakan sendiri betapa repetitifnya nanti saat kalian bikin beberapa file detail produk di latihan ini. **Ingat rasa "capek copy-paste" ini** — karena inilah masalah PERSIS yang akan dipecahkan mulai **W11 (PHP Dasar & Templating)**: satu halaman `.php`, datanya diambil dari database, dipakai ulang untuk SEMUA produk tanpa duplikasi file. Untuk sekarang, kita terima keterbatasan ini sebagai bagian dari proses belajar bertahap.

## Latihan Cepat (Project Personal)

**Coba sekarang** di folder `dpw`, buat file baru `detail-hobi.html` untuk hobi "Fotografi" dari blog kalian:
```html
<main class="max-w-2xl mx-auto px-4 py-8">
  <h1 class="text-2xl font-bold mb-4">Fotografi</h1>
  <p class="text-gray-700 mb-4">Cerita lebih panjang tentang hobi fotografi kalian di sini...</p>
  <a href="blog-pribadi.html" class="text-aksen hover:underline">← Kembali ke Beranda</a>
</main>
```

## Terapkan ke Project Kamu

**Coba sekarang**:
1. Buat file `detail-produk.html` di project UMKM kalian, isi dengan struktur di atas (sesuaikan gambar/nama/harga/deskripsi dengan produk unggulan kalian).
2. Dari `katalog.html`, ubah SALAH SATU `<article>` produk supaya nama produknya jadi link ke `detail-produk.html`:
```html
<h3><a href="detail-produk.html" class="hover:underline text-primary dark:text-secondary">Kopi Susu Gula Aren</a></h3>
```
3. Tambahkan breadcrumb (dari Bagian 1) di `detail-produk.html`.

![Screenshot halaman Detail Produk dengan gambar di kiri, info produk+dl spesifikasi+tombol Pesan Sekarang di kanan, breadcrumb di atas](placeholder-w05-detail-produk.png)

### 🧩 Cek Pemahaman

**1. Elemen HTML yang paling tepat untuk menampilkan spesifikasi produk (pasangan "istilah: keterangan") adalah...**
- a) `<table>`
- b) `<dl>`
- c) `<ul>`
- d) `<blockquote>`

**2. Kenapa website HTML murni (belum pakai PHP) mengharuskan satu file terpisah untuk tiap detail produk?**
- a) Itu memang aturan HTML5
- b) Tidak ada cara "memakai ulang" satu halaman dengan data berbeda tanpa server-side logic — akan diselesaikan mulai W11 dengan PHP+database
- c) Supaya SEO lebih baik
- d) Supaya lebih cepat loading

<details>
<summary>Lihat Jawaban</summary>

1. **b) `<dl>`** — description list, dirancang khusus untuk pasangan istilah-definisi seperti spesifikasi produk.
2. **b)** — HTML statis tidak punya cara mengisi template dengan data berbeda-beda secara otomatis; itu butuh server-side logic (PHP+database), yang baru dipelajari mulai W11.

</details>

> 🎯 **Milestone 2:** Project UMKM kalian punya halaman Detail Produk pertama, terhubung dari Katalog lewat link nama produk, lengkap dengan breadcrumb.

---

## ➡️ Lanjut ke Bagian 3

Sekarang kita bangun halaman yang menceritakan usaha kalian — Tentang Kami.

**[Lanjut ke Bagian 3: Halaman Tentang Kami →](view.html?file=materi/week-05/materi-3.md)**

[← Kembali ke Bagian 1](view.html?file=materi/week-05/materi.md) | [Daftar Isi](view.html?file=materi/week-05/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 5, Bagian 2/11</i></p>
