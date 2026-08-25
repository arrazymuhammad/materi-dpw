📍 **Bagian 2 dari 11** — Minggu 2: HTML5 Semantic Markup, Forms & Accessibility Basics
[← Bagian 1](view.html?file=materi/week-02/materi.md) | [Daftar Isi](view.html?file=materi/week-02/materi.md)

---

# LANGKAH 2 — ELEMEN SEMANTIK STRUKTURAL (40 menit)

## Kenapa Bukan `<div>` Semua Saja?

Secara teknis, kalian **bisa** membangun seluruh halaman cuma pakai `<div>` dan `<span>` — browser tetap akan menampilkannya. Tapi coba bayangkan kalian membuka kode HTML orang lain yang isinya begini:

```html
<div class="header">
  <div class="nav">...</div>
</div>
<div class="main">
  <div class="section">...</div>
</div>
<div class="footer">...</div>
```

Dibanding ini:

```html
<header>
  <nav>...</nav>
</header>
<main>
  <section>...</section>
</main>
<footer>...</footer>
```

Versi kedua langsung terbaca maknanya tanpa perlu membuka `class`-nya satu-satu. Ini bukan cuma soal "lebih rapi buat mata manusia" — ada 3 alasan konkret:

1. **Aksesibilitas** — pengguna screen reader (tools yang membacakan halaman untuk pengguna tunanetra) bisa langsung lompat ke `<main>` atau `<nav>` tanpa harus mendengar seluruh halaman dibacakan dari atas. Elemen semantik ini disebut **landmark**.
2. **SEO** — mesin pencari Google memberi bobot lebih pada konten di dalam `<main>`/`<article>` dibanding konten di `<aside>` (dianggap konten sekunder seperti iklan/widget).
3. **Kolaborasi tim** — developer lain (atau kalian sendiri 3 bulan kemudian) langsung paham struktur halaman tanpa harus membaca ulang semua CSS class.

## 7 Elemen Semantik Struktural Utama

| Elemen | Makna | Boleh Berapa Kali per Halaman? |
|--------|-------|-------------------------------|
| `<header>` | Bagian kepala halaman/section — biasanya logo, judul, nav | Boleh lebih dari 1 (tiap `<article>` bisa punya `<header>` sendiri) |
| `<nav>` | Kumpulan link navigasi utama | Boleh lebih dari 1 (nav utama, nav breadcrumb, dst) |
| `<main>` | Konten UTAMA halaman — inti yang membedakan halaman ini dari halaman lain di situs yang sama | **Wajib hanya 1** per halaman |
| `<section>` | Kelompok konten tematik, biasanya diawali heading (`h2`/`h3`) | Boleh berkali-kali |
| `<article>` | Konten yang berdiri sendiri dan tetap masuk akal walau dipisah dari halaman (contoh: 1 produk, 1 postingan blog, 1 kartu berita) | Boleh berkali-kali, bahkan bersarang |
| `<aside>` | Konten sekunder/tidak wajib — terkait tapi bisa dipisah tanpa merusak makna utama (contoh: promo, sidebar terkait) | Boleh berkali-kali |
| `<footer>` | Bagian kaki halaman/section — copyright, kontak, link sekunder | Boleh lebih dari 1 (tiap `<article>` bisa punya `<footer>` sendiri) |

**Cara mudah membedakan `<section>` vs `<article>`:** tanya "kalau elemen ini saya potong dan tempel ke halaman lain, masih masuk akal berdiri sendiri?" Kalau ya → `<article>` (contoh: 1 kartu produk kopi lengkap dengan nama+harga+deskripsi). Kalau tidak (butuh konteks section di sekitarnya) → `<section>` (contoh: bagian "Kenapa Memilih Kami" yang cuma masuk akal sebagai bagian dari halaman Beranda).

## Peta Struktur Umum Satu Halaman

```
<body>
  <header>
    <nav>...menu navigasi...</nav>
  </header>

  <main>
    <section>
      <h2>Judul Section 1</h2>
      <article>...konten berdiri sendiri...</article>
      <article>...konten berdiri sendiri lain...</article>
    </section>
    <section>
      <h2>Judul Section 2</h2>
      ...
    </section>
    <aside>...konten sekunder/promo...</aside>
  </main>

  <footer>...copyright, link sekunder...</footer>
</body>
```

**Coba sekarang:** buka DevTools (`F12`, ingat dari W01 Bagian 2) di sembarang website berita atau e-commerce (misal detik.com atau tokopedia.com), buka tab **Elements**, cari apakah mereka pakai `<header>`, `<nav>`, `<main>`, `<article>` — hampir semua situs besar modern memakainya. Kalau kalian pakai ekstensi browser aksesibilitas (opsional, boleh dilewati kalau belum ada), coba lihat bagaimana landmark ini membantu navigasi cepat.

## Latihan Cepat (Project Personal)

**Coba sekarang** di `blog-pribadi.html` (folder `dpw`), susun kerangka semantik berikut (isi teksnya bebas, tentang diri kalian sendiri):

```html
<body>
  <header>
    <h1>Blog Ahmad Fauzi</h1>
    <nav>
      <a href="#">Beranda</a>
      <a href="#">Tentang</a>
    </nav>
  </header>

  <main>
    <section>
      <h2>Tentang Saya</h2>
      <p>Saya mahasiswa Teknologi Informasi POLITAP semester 1, sedang belajar web development.</p>
    </section>

    <section>
      <h2>Hobi</h2>
      <article>
        <h3>Fotografi</h3>
        <p>Suka motret pemandangan sekitar Ketapang.</p>
      </article>
      <article>
        <h3>Coding</h3>
        <p>Baru mulai belajar HTML minggu ini!</p>
      </article>
    </section>

    <aside>
      <p>Sedang belajar: HTML5 Semantic Markup (Minggu 2, DPW1)</p>
    </aside>
  </main>

  <footer>
    <p>&copy; 2026 Ahmad Fauzi</p>
  </footer>
</body>
```

Buka lewat Live Server, buka DevTools tab Elements, perhatikan bagaimana struktur ini terlihat rapi dan bermakna dibanding kalau semuanya `<div>`.

**👁️ Hasil di Browser** (belum ada CSS — makanya masih tersusun polos dari atas ke bawah, tapi strukturnya sudah benar):

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<header>
<h1>Blog Ahmad Fauzi</h1>
<nav>
<a href="#">Beranda</a> | <a href="#">Tentang</a>
</nav>
</header>
<section>
<h2>Tentang Saya</h2>
<p>Saya mahasiswa Teknologi Informasi POLITAP semester 1, sedang belajar web development.</p>
</section>
<section>
<h2>Hobi</h2>
<article>
<h3>Fotografi</h3>
<p>Suka motret pemandangan sekitar Ketapang.</p>
</article>
<article>
<h3>Coding</h3>
<p>Baru mulai belajar HTML minggu ini!</p>
</article>
</section>
<aside>
<p>Sedang belajar: HTML5 Semantic Markup (Minggu 2, DPW1)</p>
</aside>
<footer>
<p>&copy; 2026 Ahmad Fauzi</p>
</footer>
</div>

## Terapkan ke Project Kamu

**Coba sekarang** di `index.html` project UMKM kalian, susun kerangka semantik untuk halaman **Beranda**:

```html
<body>
  <header>
    <p>[Nama Usaha Kamu]</p>
    <nav>
      <a href="index.html">Beranda</a>
      <a href="katalog.html">Menu/Katalog</a>
    </nav>
  </header>

  <main>
    <section>
      <h1>Selamat Datang di [Nama Usaha Kamu]</h1>
      <p>[Deskripsi singkat usaha kalian, 2-3 kalimat]</p>
    </section>

    <section>
      <h2>Kenapa Memilih Kami</h2>
      <ul>
        <li>[Keunggulan 1]</li>
        <li>[Keunggulan 2]</li>
        <li>[Keunggulan 3]</li>
      </ul>
    </section>

    <section>
      <h2>Produk Unggulan</h2>
      <!-- akan diisi article per produk di Bagian 5 (Gambar & Media) -->
    </section>

    <aside>
      <h2>Promo</h2>
      <p>[Promo singkat kalau ada, atau hapus section ini kalau tidak relevan]</p>
    </aside>
  </main>

  <footer>
    <p>&copy; 2026 [Nama Usaha Kamu]</p>
  </footer>
</body>
```

**👁️ Hasil di Browser** (contoh pakai tema "Kedai Kopi Nusantara" — tampilan usaha kalian isinya beda, tapi strukturnya sama):

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<header>
<p>Kedai Kopi Nusantara</p>
<nav>
<a href="#">Beranda</a> | <a href="#">Menu/Katalog</a>
</nav>
</header>
<section>
<h1>Selamat Datang di Kedai Kopi Nusantara</h1>
<p>Kedai kopi kecil di jantung kota Ketapang dengan racikan kopi Nusantara modern.</p>
</section>
<section>
<h2>Kenapa Memilih Kami</h2>
<ul>
<li>Biji kopi lokal pilihan</li>
<li>Barista bersertifikat</li>
<li>Suasana nyaman</li>
</ul>
</section>
<aside>
<h2>Promo</h2>
<p>Beli 2 gratis 1 setiap Senin.</p>
</aside>
<footer>
<p>&copy; 2026 Kedai Kopi Nusantara</p>
</footer>
</div>

Perhatikan: di `<header>`, nama usaha ditulis pakai `<p>`, **bukan** `<h1>` — kenapa? Karena `<h1>` yang sesungguhnya (judul utama halaman) sudah dipakai di dalam `<main>` ("Selamat Datang di..."). Aturan ini akan kita bedah lebih detail di Bagian 3 (Heading Hierarchy) — untuk sekarang, ikuti pola ini dulu.

### 🧩 Cek Pemahaman

**1. Kalau kalian punya 3 kartu produk di halaman Katalog, elemen apa yang paling tepat membungkus tiap kartu?**
- a) `<section>`, karena berisi konten tematik
- b) `<article>`, karena tiap kartu berdiri sendiri dan tetap masuk akal walau dipisah dari halaman
- c) `<aside>`, karena bukan konten utama
- d) `<div>`, karena lebih simpel

**2. Elemen semantik mana yang cuma boleh muncul SATU KALI per halaman?**
- a) `<section>`
- b) `<article>`
- c) `<main>`
- d) `<footer>`

<details>
<summary>Lihat Jawaban</summary>

1. **b) `<article>`** — karena tiap kartu produk berdiri sendiri dan tetap masuk akal walau "dipotong-tempel" ke halaman lain tanpa kehilangan makna. `<section>` cocok untuk konten yang BUTUH konteks section di sekitarnya.
2. **c) `<main>`** — (`<header>`/`<footer>`/`<section>`/`<article>` semuanya boleh muncul berkali-kali).

</details>

> 🎯 **Milestone 2:** Kedua project (personal & UMKM) sudah punya kerangka semantik lengkap: `header` + `nav`, `main` dengan `section`/`article`, `aside` (opsional), dan `footer`. Buka DevTools tab Elements di kedua file, pastikan strukturnya cocok dengan peta di atas.

---

## ➡️ Lanjut ke Bagian 3

Kerangka besar sudah berdiri. Sekarang kita masuk ke detail di dalamnya: heading (`h1`-`h6`) dan elemen teks — termasuk aturan penting yang tadi disinggung soal `<h1>`.

**[Lanjut ke Bagian 3: Heading Hierarchy & Elemen Teks →](view.html?file=materi/week-02/materi-3.md)**

[← Kembali ke Bagian 1](view.html?file=materi/week-02/materi.md) | [Daftar Isi](view.html?file=materi/week-02/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 2, Bagian 2/11</i></p>
