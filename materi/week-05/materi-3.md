📍 **Bagian 3 dari 11** — Minggu 5: Advanced HTML & CSS: Membangun Website Multi-Halaman
[← Bagian 2](view.html?file=materi/week-05/materi-2.md) | [Daftar Isi](view.html?file=materi/week-05/materi.md)

---

# LANGKAH 3 — HALAMAN TENTANG KAMI (35 menit)

## Kenapa Halaman "Tentang" Penting untuk Bisnis

Riset kepercayaan konsumen konsisten menunjukkan: pengunjung yang tahu **cerita di balik usaha** (siapa pemiliknya, kenapa usaha ini dimulai, nilai apa yang dipegang) jauh lebih besar kemungkinan jadi pelanggan dibanding yang cuma melihat daftar produk tanpa konteks. Halaman Tentang bukan formalitas — ini alat membangun kepercayaan (**trust**).

## Struktur Konten Halaman Tentang yang Efektif

```html
<main class="max-w-4xl mx-auto px-4 py-8">
  <nav aria-label="Breadcrumb" class="text-sm text-gray-500 mb-6">
    <a href="index.html" class="hover:underline">Beranda</a> / <span aria-current="page">Tentang Kami</span>
  </nav>

  <h1 class="text-3xl font-bold text-primary dark:text-secondary mb-6">Tentang Kedai Kopi Nusantara</h1>

  <section class="mb-10">
    <h2 class="text-2xl font-semibold mb-3">Cerita Kami</h2>
    <p class="text-gray-700 dark:text-gray-300 mb-3">Kedai Kopi Nusantara dimulai tahun 2020 dari kecintaan pendirinya pada kopi lokal Kalimantan Barat. Berawal dari kedai kecil di pinggir jalan, kini kami melayani ratusan pelanggan setia setiap harinya di jantung kota Ketapang.</p>
    <p class="text-gray-700 dark:text-gray-300">Kami percaya kopi terbaik datang dari kolaborasi erat dengan petani lokal — setiap cangkir yang kami sajikan adalah hasil kerja sama yang saling menguntungkan.</p>
  </section>

  <section class="mb-10">
    <h2 class="text-2xl font-semibold mb-3">Nilai yang Kami Pegang</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="text-center p-4">
        <div class="text-4xl mb-2">🌱</div>
        <h3 class="font-semibold mb-1">Berkelanjutan</h3>
        <p class="text-sm text-gray-600 dark:text-gray-400">Biji kopi bersumber langsung dari petani lokal dengan harga adil.</p>
      </div>
      <div class="text-center p-4">
        <div class="text-4xl mb-2">☕</div>
        <h3 class="font-semibold mb-1">Kualitas</h3>
        <p class="text-sm text-gray-600 dark:text-gray-400">Setiap biji kopi dipilih dan diproses dengan standar ketat.</p>
      </div>
      <div class="text-center p-4">
        <div class="text-4xl mb-2">🤝</div>
        <h3 class="font-semibold mb-1">Komunitas</h3>
        <p class="text-sm text-gray-600 dark:text-gray-400">Ruang nyaman untuk berkumpul dan bekerja bersama.</p>
      </div>
    </div>
  </section>
</main>
```

Perhatikan pola **3 kolom nilai/keunggulan dengan ikon** — ini pola SANGAT umum di halaman Tentang/Fitur website manapun (ikon bisa berupa emoji sederhana seperti contoh, atau SVG/gambar yang lebih formal). Grid otomatis bertumpuk 1 kolom di mobile.

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;text-align:center;">
<div><div style="font-size:2rem;">🌱</div><strong>Berkelanjutan</strong><p style="font-size:0.85rem;color:#666;margin:4px 0 0 0;">Biji kopi dari petani lokal.</p></div>
<div><div style="font-size:2rem;">☕</div><strong>Kualitas</strong><p style="font-size:0.85rem;color:#666;margin:4px 0 0 0;">Standar proses ketat.</p></div>
<div><div style="font-size:2rem;">🤝</div><strong>Komunitas</strong><p style="font-size:0.85rem;color:#666;margin:4px 0 0 0;">Ruang nyaman berkumpul.</p></div>
</div>
</div>

## Timeline Sederhana (Opsional, Kalau Usaha Kalian Punya Sejarah Menarik)

```html
<section class="mb-10">
  <h2 class="text-2xl font-semibold mb-4">Perjalanan Kami</h2>
  <ol class="border-l-2 border-secondary pl-6 space-y-6">
    <li>
      <p class="font-semibold">2020</p>
      <p class="text-gray-600 dark:text-gray-400">Kedai pertama dibuka di pinggir jalan Ketapang.</p>
    </li>
    <li>
      <p class="font-semibold">2022</p>
      <p class="text-gray-600 dark:text-gray-400">Pindah ke lokasi permanen di Jl. Merdeka.</p>
    </li>
    <li>
      <p class="font-semibold">2026</p>
      <p class="text-gray-600 dark:text-gray-400">Melayani ratusan pelanggan setiap hari.</p>
    </li>
  </ol>
</section>
```

Perhatikan `<ol>` dipakai (bukan `<ul>`) karena **urutan waktu penting** — ingat aturan memilih list dari W02 Bagian 4.

## Latihan Cepat (Project Personal)

**Coba sekarang**, perluas section "Tentang Saya" di `blog-pribadi.html` dengan pola nilai/minat 3 kolom:
```html
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
  <div class="text-center"><div class="text-3xl">📷</div><p class="text-sm">Fotografi</p></div>
  <div class="text-center"><div class="text-3xl">💻</div><p class="text-sm">Coding</p></div>
  <div class="text-center"><div class="text-3xl">🏸</div><p class="text-sm">Badminton</p></div>
</div>
```

## Terapkan ke Project Kamu

**Coba sekarang**, buat file `tentang.html` project UMKM kalian dengan struktur lengkap: cerita usaha, 3 nilai/keunggulan dengan ikon, dan (opsional) timeline. Sesuaikan sepenuhnya dengan tema usaha kalian sendiri — JANGAN salin cerita Kedai Kopi Nusantara, tulis cerita usaha kalian sendiri (boleh dikarang realistis untuk latihan).

### 🧩 Cek Pemahaman

**1. Kenapa halaman "Tentang" dianggap penting secara bisnis, bukan cuma formalitas?**
- a) Wajib secara hukum
- b) Membangun kepercayaan (trust) — pengunjung yang tahu cerita di balik usaha lebih besar kemungkinan jadi pelanggan
- c) Supaya website terlihat lebih panjang
- d) Untuk SEO semata

**2. Kenapa timeline sejarah usaha sebaiknya pakai `<ol>`, bukan `<ul>`?**
- a) `<ol>` lebih mudah di-styling
- b) Urutan waktu (kronologis) penting secara makna, sesuai aturan memilih `<ol>` untuk urutan yang berarti
- c) `<ul>` tidak bisa dipakai untuk teks panjang
- d) Tidak ada beda, bebas pilih mana saja

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — halaman Tentang adalah alat membangun trust; pengunjung yang paham cerita/nilai usaha lebih mungkin percaya dan jadi pelanggan.
2. **b)** — timeline punya urutan kronologis yang bermakna (2020 sebelum 2022 sebelum 2026), sesuai aturan `<ol>` untuk urutan yang penting (ingat W02 Bagian 4).

</details>

> 🎯 **Milestone 3:** Project UMKM kalian punya halaman Tentang Kami yang lengkap dan personal, mencerminkan cerita dan nilai usaha kalian sendiri.

---

## ➡️ Lanjut ke Bagian 4

Sekarang kita perluas halaman Kontak dari W02 — bukan cuma form sederhana, tapi halaman kontak yang lengkap dengan info card dan lokasi.

**[Lanjut ke Bagian 4: Halaman Kontak Lanjutan →](view.html?file=materi/week-05/materi-4.md)**

[← Kembali ke Bagian 2](view.html?file=materi/week-05/materi-2.md) | [Daftar Isi](view.html?file=materi/week-05/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 5, Bagian 3/11</i></p>
