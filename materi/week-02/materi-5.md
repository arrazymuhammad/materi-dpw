📍 **Bagian 5 dari 11** — Minggu 2: HTML5 Semantic Markup, Forms & Accessibility Basics
[← Bagian 4](view.html?file=materi/week-02/materi-4.md) | [Daftar Isi](view.html?file=materi/week-02/materi.md)

---

# LANGKAH 5 — GAMBAR & MEDIA DASAR (30 menit)

## Elemen `<img>` dan Atribut Wajibnya

```html
<img src="assets/img/kopi-susu.jpg" alt="Segelas kopi susu gula aren dengan es batu" width="300" height="300">
```

**👁️ Hasil di Browser** (contoh pakai placeholder SVG dari proyek referensi — di project kalian nanti diganti foto produk asli/pilihan kalian sendiri):

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<img src="materi/week-02/referensi/assets/img/kopi-susu-gula-aren.svg" alt="Segelas kopi susu gula aren dengan es batu" width="300">
</div>

| Atribut | Wajib? | Fungsi |
|---------|--------|--------|
| `src` | **Wajib** | Path ke file gambar |
| `alt` | **Wajib** | Teks alternatif — dibacakan screen reader, ditampilkan kalau gambar gagal load, dan dipakai Google untuk memahami isi gambar (SEO) |
| `width` / `height` | Sangat dianjurkan | Browser bisa mengalokasikan ruang SEBELUM gambar selesai dimuat — mencegah "layout shift" (konten lain melompat-lompat saat gambar muncul) |

## `alt` Text yang Baik vs Buruk

Ini bukan sekadar formalitas — `alt` yang buruk membuat pengalaman pengguna screen reader jadi buruk, dan membuang kesempatan SEO.

❌ **Buruk:**
```html
<img src="kopi1.jpg" alt="gambar">
<img src="kopi1.jpg" alt="kopi1.jpg">
<img src="kopi1.jpg" alt="">  <!-- kosong padahal ini gambar konten penting -->
```

✅ **Baik** (deskriptif, spesifik, bukan cuma "gambar kopi"):
```html
<img src="kopi1.jpg" alt="Segelas kopi susu gula aren dengan es batu di gelas plastik bening">
```

**Kapan `alt=""` (kosong) justru BENAR?** Kalau gambar itu murni **dekoratif** (tidak menambah informasi apapun, misal garis pemisah dekoratif, ikon bintang berulang) — `alt=""` memberitahu screen reader untuk **skip** gambar itu, tidak membacakan nama filenya yang tidak berguna.

```html
<!-- Dekoratif murni, boleh alt kosong -->
<img src="assets/img/garis-dekoratif.svg" alt="">

<!-- Konten penting, WAJIB alt deskriptif -->
<img src="assets/img/menu-kopi.jpg" alt="Americano hitam pekat disajikan dalam cangkir putih">
```

**Coba sekarang:** buka website berita manapun, klik kanan salah satu gambar → Inspect → cari atribut `alt`-nya di DevTools. Bandingkan gambar konten (foto berita) vs gambar dekoratif (ikon sosial media) — perhatikan bedanya.

## `<figure>` dan `<figcaption>`: Gambar dengan Keterangan

Kalau gambar butuh keterangan/caption yang terlihat di halaman (bukan cuma `alt` yang tersembunyi), pakai `<figure>`:

```html
<figure>
  <img src="assets/img/kedai-tampak-depan.jpg" alt="Tampak depan Kedai Kopi Nusantara dengan papan nama kayu">
  <figcaption>Kedai Kopi Nusantara, cabang pusat Jl. Merdeka No. 10</figcaption>
</figure>
```

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<figure style="margin:0;text-align:center;">
<img src="materi/week-02/referensi/assets/img/es-kopi-kenangan.svg" alt="Es kopi kenangan dengan lapisan susu dan kopi" width="250">
<figcaption>Kedai Kopi Nusantara, cabang pusat Jl. Merdeka No. 10</figcaption>
</figure>
</div>

Perhatikan `<figcaption>` tampil sebagai teks biasa di bawah gambar — beda dengan `alt` yang tersembunyi (hanya dibaca screen reader/muncul saat gambar gagal load). Keduanya boleh dipakai bersamaan, fungsinya beda.

`<figure>` juga bisa dipakai untuk kode, diagram, atau kutipan panjang yang perlu diberi label — tidak melulu untuk gambar.

## Format Gambar: Kapan Pakai Apa

| Format | Cocok Untuk | Catatan |
|--------|-------------|---------|
| `.jpg`/`.jpeg` | Foto (produk, orang, pemandangan) | Ukuran file kecil, tapi kualitas turun kalau di-kompres berlebihan |
| `.png` | Gambar dengan background transparan (logo) | Ukuran file lebih besar dari JPG |
| `.svg` | Ikon, logo, ilustrasi vektor sederhana | Ukuran file sangat kecil, tidak pecah di zoom berapapun — kita pakai ini untuk placeholder produk di reference project |
| `.webp` | Alternatif modern, ukuran lebih kecil dari JPG/PNG dengan kualitas setara | Didukung semua browser modern, jadi pilihan bagus untuk produksi (opsional untuk tugas minggu ini) |

> 💡 **Kenapa reference project pakai `.svg` placeholder, bukan foto asli?** Supaya kalian bisa langsung menjalankan proyek referensi tanpa perlu download aset foto besar — di project UMKM kalian sendiri, nanti pakai foto produk asli (`.jpg`) begitu sudah punya foto sungguhan, atau tetap boleh pakai placeholder dulu.

## Latihan Cepat (Project Personal)

**Coba sekarang** di `blog-pribadi.html`, tambahkan foto profil (boleh pakai foto asli kalian, atau cari gambar bebas royalti dari [unsplash.com](https://unsplash.com) atau [pexels.com](https://pexels.com) — download lalu taruh di folder yang sama):
```html
<figure>
  <img src="foto-profil.jpg" alt="Foto profil Ahmad Fauzi tersenyum di depan kampus POLITAP" width="200">
  <figcaption>Ahmad Fauzi — Mahasiswa TI POLITAP</figcaption>
</figure>
```

## Terapkan ke Project Kamu

Sekarang kita isi section "Produk Unggulan" di `index.html` dan bangun isi `katalog.html` sepenuhnya dengan gambar produk.

**Coba sekarang:**
1. Buat folder `assets/img/` di project kalian kalau belum ada (ingat struktur folder dari W01 Bagian 10).
2. Siapkan minimal 3-5 gambar produk (boleh foto asli, boleh gambar bebas royalti dari Unsplash/Pexels, boleh juga bikin placeholder SVG sederhana seperti contoh reference project — tanya dosen kalau butuh contoh cara bikin SVG placeholder).
3. Isi section "Produk Unggulan" di `index.html`, tiap produk dibungkus `<article>`:
```html
<section>
  <h2>Produk Unggulan</h2>
  <article>
    <img src="assets/img/produk-1.jpg" alt="[deskripsi spesifik produk kamu]" width="250">
    <h3>[Nama Produk]</h3>
    <p>Rp [harga]</p>
  </article>
  <!-- ulangi article untuk tiap produk unggulan -->
</section>
```
4. Isi `katalog.html` dengan **semua** produk kalian (bukan cuma unggulan), pola `<article>` yang sama, dikelompokkan per kategori kalau perlu pakai `<section>` terpisah per kategori.

![Screenshot halaman Katalog dengan beberapa produk ditampilkan sebagai article dengan gambar, nama, dan harga](placeholder-w02-katalog-produk.png)

### 🧩 Cek Pemahaman

**1. Kapan `alt=""` (kosong) dianggap pilihan yang BENAR?**
- a) Selalu, supaya halaman lebih cepat
- b) Saat gambar murni dekoratif dan tidak menambah informasi apapun
- c) Saat gambar terlalu besar ukurannya
- d) Tidak pernah boleh kosong

**2. Format gambar mana yang paling cocok untuk ikon/logo sederhana karena ukuran filenya sangat kecil dan tidak pecah di zoom berapapun?**
- a) `.jpg`
- b) `.png`
- c) `.svg`
- d) `.webp`

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — kalau gambar murni dekoratif (tidak menambah informasi), `alt=""` memberitahu screen reader untuk skip, tidak membacakan nama file yang tidak berguna.
2. **c) `.svg`** — vektor, ukuran file sangat kecil, tidak pecah di zoom berapapun, cocok untuk ikon/logo/ilustrasi sederhana.

</details>

> 🎯 **Milestone 5:** Halaman Beranda (section Produk Unggulan) dan Katalog kalian sudah menampilkan gambar produk sungguhan (atau placeholder), semua dengan `alt` text deskriptif — coba nonaktifkan gambar di browser (Chrome: klik ikon gembok di address bar → Site settings → Images → Block) untuk membuktikan `alt` text kalian benar-benar informatif saat gambar gagal tampil.

---

## ➡️ Lanjut ke Bagian 6

Produk sudah tampil dengan gambar. Sekarang kita bahas cara menampilkan data tabular yang benar — misalnya jam operasional atau perbandingan harga — pakai elemen `<table>` semantik.

**[Lanjut ke Bagian 6: Table Semantik →](view.html?file=materi/week-02/materi-6.md)**

[← Kembali ke Bagian 4](view.html?file=materi/week-02/materi-4.md) | [Daftar Isi](view.html?file=materi/week-02/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 2, Bagian 5/11</i></p>
