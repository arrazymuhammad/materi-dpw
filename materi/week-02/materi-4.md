📍 **Bagian 4 dari 11** — Minggu 2: HTML5 Semantic Markup, Forms & Accessibility Basics
[← Bagian 3](view.html?file=materi/week-02/materi-3.md) | [Daftar Isi](view.html?file=materi/week-02/materi.md)

---

# LANGKAH 4 — LIST & NAVIGASI ANTAR HALAMAN (30 menit)

## Tiga Jenis List

| Elemen | Fungsi | Contoh Pemakaian |
|--------|--------|-------------------|
| `<ul>` (unordered list) | Daftar tanpa urutan penting | Daftar keunggulan, menu navigasi, tag/kategori |
| `<ol>` (ordered list) | Daftar dengan urutan penting | Langkah-langkah resep, ranking, instruksi berurutan |
| `<dl>` (description list) | Pasangan istilah-definisi | FAQ, spesifikasi produk (nama:nilai) |

```html
<!-- ul: urutan tidak penting -->
<ul>
  <li>Kopi lokal pilihan</li>
  <li>Barista bersertifikat</li>
  <li>Suasana nyaman</li>
</ul>

<!-- ol: urutan PENTING -->
<ol>
  <li>Pilih menu di kasir</li>
  <li>Bayar</li>
  <li>Tunggu nomor dipanggil</li>
</ol>

<!-- dl: pasangan istilah-definisi -->
<dl>
  <dt>Ukuran</dt>
  <dd>Regular (250ml) / Large (350ml)</dd>
  <dt>Suhu</dt>
  <dd>Panas / Dingin</dd>
</dl>
```

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<strong>ul:</strong>
<ul>
<li>Kopi lokal pilihan</li>
<li>Barista bersertifikat</li>
<li>Suasana nyaman</li>
</ul>
<strong>ol:</strong>
<ol>
<li>Pilih menu di kasir</li>
<li>Bayar</li>
<li>Tunggu nomor dipanggil</li>
</ol>
<strong>dl:</strong>
<dl>
<dt>Ukuran</dt>
<dd>Regular (250ml) / Large (350ml)</dd>
<dt>Suhu</dt>
<dd>Panas / Dingin</dd>
</dl>
</div>

Perhatikan: browser otomatis memberi bullet (•) untuk `<ul>` dan nomor urut (1, 2, 3) untuk `<ol>` — ini terjadi **otomatis tanpa CSS sama sekali**, karena browser punya "user agent stylesheet" bawaan yang sudah tahu cara menampilkan elemen semantik standar.

**Cara memilih dengan cepat:** kalau kalian bisa mengacak urutannya tanpa mengubah makna → `<ul>`. Kalau mengacak urutan akan merusak makna (misal langkah 2 dikerjakan sebelum langkah 1) → `<ol>`. Kalau isinya pasangan "nama: keterangan" → `<dl>`.

⚠️ **Kesalahan umum:** menulis daftar sebagai deretan `<p>` terpisah, bukan `<li>` di dalam `<ul>`/`<ol>`. Ini kehilangan makna semantik (screen reader tidak tahu itu "3 dari 5 item dalam daftar") dan lebih sulit di-styling nanti dengan CSS.

## List Bersarang (Nested List)

List boleh bersarang untuk sub-kategori:

```html
<ul>
  <li>Minuman
    <ul>
      <li>Kopi</li>
      <li>Non-Kopi</li>
    </ul>
  </li>
  <li>Makanan Ringan</li>
</ul>
```

**Coba sekarang:** buka DevTools di website e-commerce manapun, cari menu kategori di sidebar — hampir selalu ini nested `<ul>`.

## Navigasi Antar Halaman dengan `<a>`

Elemen `<a>` (anchor) adalah jantung dari "web" itu sendiri — huruf "W" di WWW artinya **Web**, jaringan halaman yang saling terhubung lewat link. Atribut pentingnya:

| Atribut | Fungsi | Contoh |
|---------|--------|--------|
| `href` | Tujuan link | `href="katalog.html"` |
| `target="_blank"` | Buka di tab baru (pakai untuk link eksternal) | `<a href="https://politap.ac.id" target="_blank">POLITAP</a>` |
| `rel="noopener noreferrer"` | Wajib disertakan bersama `target="_blank"` untuk keamanan (mencegah halaman baru mengakses/memanipulasi halaman asal lewat `window.opener`) | `<a href="..." target="_blank" rel="noopener noreferrer">` |

**Jenis path (alamat tujuan) yang perlu kalian pahami:**

```html
<!-- Relative path: ke file lain DALAM folder project yang sama -->
<a href="katalog.html">Menu</a>
<a href="assets/img/logo.png">Logo</a>

<!-- Absolute URL: ke website lain -->
<a href="https://politap.ac.id" target="_blank" rel="noopener noreferrer">POLITAP</a>

<!-- Anchor link: ke bagian TERTENTU di halaman yang sama, pakai id -->
<a href="#kontak">Ke Bagian Kontak</a>
...
<section id="kontak">...</section>

<!-- mailto: buka aplikasi email -->
<a href="mailto:halo@kedaikopinusantara.id">Email Kami</a>

<!-- tel: buka aplikasi telepon (berguna di HP) -->
<a href="tel:081234567890">Telepon Kami</a>
```

⚠️ **Kesalahan umum:** memakai `<a href="#">` atau bahkan `<div onclick="...">` untuk tombol yang seharusnya `<button>` (kita bahas ini lagi di Bagian 7 — Form). Aturan sederhana: **`<a>` untuk BERPINDAH** (ke halaman/bagian lain), **`<button>` untuk MELAKUKAN AKSI** (submit form, buka modal, dst — belum ada aksinya minggu ini karena JS baru masuk W07, tapi kebiasaan pemilihan tag yang benar mulai sekarang).

## Latihan Cepat (Project Personal)

**Coba sekarang** di `blog-pribadi.html`, lengkapi `<nav>` di header supaya link-nya benar-benar mengarah ke sesuatu (bukan `href="#"` kosong):
```html
<nav>
  <a href="#tentang-saya">Tentang</a>
  <a href="#hobi">Hobi</a>
  <a href="https://github.com" target="_blank" rel="noopener noreferrer">GitHub Saya</a>
</nav>
```
Tambahkan `id="tentang-saya"` dan `id="hobi"` ke `<section>` yang sesuai, lalu coba klik link nav-nya di browser — halaman harus auto-scroll ke section yang dituju.

## Terapkan ke Project Kamu

Sekarang saatnya benar-benar membuat halaman kedua project UMKM kalian.

**Coba sekarang:**
1. Buat file baru `katalog.html` di folder project kalian (sejajar dengan `index.html`).
2. Isi dengan skeleton HTML5 (ingat Bagian 1), `<title>` misal `"[Nama Usaha] — Katalog Produk"`.
3. Susun kerangka semantik sama seperti `index.html` (header+nav, main, footer) — nav-nya harus **konsisten** dan muncul di kedua halaman:
```html
<nav>
  <a href="index.html">Beranda</a>
  <a href="katalog.html">Katalog</a>
</nav>
```
4. Kembali ke `index.html`, pastikan nav di sana juga punya link yang sama persis (link ke `katalog.html` harus sudah ada dari Bagian 2).
5. Buka `index.html` lewat `http://localhost/<nama-proyek>/` (Laragon, BUKAN Live Server — ingat kenapa dari W01 Bagian 8, meski hari ini belum ada PHP, biasakan pakai localhost supaya konsisten dengan cara akses project sesungguhnya), klik link "Katalog" — pastikan berpindah ke `katalog.html` dengan benar.

![Screenshot dua tab browser side-by-side menampilkan index.html dan katalog.html dengan nav yang konsisten](placeholder-w02-nav-dua-halaman.png)

### 🧩 Cek Pemahaman

**1. Elemen list yang tepat untuk daftar langkah-langkah resep (urutan penting) adalah...**
- a) `<ul>`
- b) `<ol>`
- c) `<dl>`
- d) `<li>` saja tanpa pembungkus

**2. Atribut apa yang WAJIB disertakan bersama `target="_blank"` untuk alasan keamanan?**
- a) `rel="noopener noreferrer"`
- b) `class="external"`
- c) `download`
- d) `hreflang="id"`

<details>
<summary>Lihat Jawaban</summary>

1. **b) `<ol>`** — urutan penting (langkah 1 harus sebelum langkah 2), beda dengan `<ul>` yang urutannya boleh diacak tanpa mengubah makna.
2. **a) `rel="noopener noreferrer"`** — mencegah halaman baru mengakses/memanipulasi halaman asal lewat `window.opener`.

</details>

> 🎯 **Milestone 4:** Project UMKM kalian sekarang punya 2 halaman (`index.html` dan `katalog.html`) yang saling terhubung lewat nav yang konsisten, dan kalian sudah bisa membedakan kapan pakai relative path, absolute URL, anchor link, `mailto:`, dan `tel:`.

---

## ➡️ Lanjut ke Bagian 5

Halaman Katalog masih kosong. Sekarang saatnya isi dengan produk sungguhan — lengkap dengan gambar. Kita bahas elemen media dan atribut `alt` yang krusial untuk aksesibilitas.

**[Lanjut ke Bagian 5: Gambar & Media Dasar →](view.html?file=materi/week-02/materi-5.md)**

[← Kembali ke Bagian 3](view.html?file=materi/week-02/materi-3.md) | [Daftar Isi](view.html?file=materi/week-02/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 2, Bagian 4/11</i></p>
