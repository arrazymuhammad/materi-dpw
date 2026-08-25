📍 **Bagian 9 dari 11** — Minggu 2: HTML5 Semantic Markup, Forms & Accessibility Basics
[← Bagian 8](view.html?file=materi/week-02/materi-8.md) | [Daftar Isi](view.html?file=materi/week-02/materi.md)

---

# LANGKAH 9 — ACCESSIBILITY BASICS (35 menit)

## Kenapa Aksesibilitas Bukan "Nice to Have"

Aksesibilitas (sering disingkat **a11y** — "a", 11 huruf, "y") berarti memastikan website bisa dipakai oleh **semua orang**, termasuk pengguna dengan keterbatasan penglihatan (pakai screen reader), keterbatasan motorik (tidak bisa pakai mouse, navigasi pakai keyboard saja), atau bahkan situasi sementara (tangan cedera, koneksi lambat sehingga gambar tidak muncul). Di Indonesia, data World Health Organization memperkirakan jutaan orang hidup dengan disabilitas penglihatan — mengabaikan aksesibilitas berarti secara langsung mengecualikan mereka dari layanan digital kalian.

Selain alasan etis, ada alasan praktis: banyak instansi pemerintah dan perusahaan besar (termasuk tender proyek) **mewajibkan** standar aksesibilitas minimum (mengacu ke standar internasional **WCAG** — Web Content Accessibility Guidelines). Developer yang terbiasa menulis HTML accessible sejak awal akan jauh lebih siap dibanding yang harus "menambal" aksesibilitas belakangan di proyek yang sudah besar — jauh lebih mahal memperbaiki nanti dibanding membangun benar sejak awal.

Sepanjang minggu ini kalian sebenarnya **sudah** menerapkan sebagian besar prinsip aksesibilitas tanpa sadar — bagian ini merangkum dan memperdalamnya jadi checklist yang utuh.

## Checklist Aksesibilitas yang Sudah Kalian Pelajari

| # | Prinsip | Sudah Dibahas di Bagian |
|---|---------|--------------------------|
| 1 | Elemen semantik (bukan `<div>` semua) untuk landmark navigasi screen reader | Bagian 2 |
| 2 | Satu `<h1>` per halaman, hierarki heading tidak loncat level | Bagian 3 |
| 3 | `alt` text deskriptif pada semua gambar konten | Bagian 5 |
| 4 | `<caption>` dan `scope` pada table | Bagian 6 |
| 5 | `<label for>` terhubung ke `id` input, `<fieldset>`+`<legend>` untuk grup input | Bagian 7 |
| 6 | Validasi form dengan pesan error yang jelas | Bagian 8 |

## Prinsip Tambahan yang Belum Dibahas

### 1. Navigasi Keyboard-Only

Coba bayangkan pengguna yang tidak bisa memakai mouse sama sekali — mereka mengandalkan tombol `Tab` untuk berpindah antar elemen interaktif (link, input, button), `Enter`/`Space` untuk mengaktifkan, dan `Shift+Tab` untuk mundur.

**Coba sekarang:** buka `index.html` project UMKM kalian di browser, **jangan sentuh mouse sama sekali**, tekan `Tab` berulang kali — perhatikan urutan elemen yang ter-highlight (biasanya ada garis biru/kotak di sekelilingnya). Apakah urutannya masuk akal (dari atas ke bawah, kiri ke kanan)? Apakah kalian bisa mencapai SEMUA link dan input form hanya dengan `Tab`? Coba tekan `Enter` saat fokus di salah satu link nav — pastikan berfungsi berpindah halaman.

Ini bisa berjalan dengan baik **secara otomatis** kalau kalian memakai elemen native yang benar (`<a>`, `<button>`, `<input>`) — inilah kenapa dari awal kita ditekankan **jangan** pakai `<div onclick="...">` untuk sesuatu yang seharusnya `<button>`: elemen `<div>` **tidak otomatis** bisa difokus dengan `Tab` atau diaktifkan dengan `Enter`, kalian harus menambahkan itu manual dengan JavaScript+atribut tambahan — kerja ekstra yang tidak perlu kalau dari awal memilih tag yang tepat.

### 2. Kontras Warna (Preview — Detail Penuh di W03)

WCAG mensyaratkan rasio kontras minimum antara warna teks dan latar belakang (minimal 4.5:1 untuk teks normal) supaya tetap terbaca oleh pengguna dengan gangguan penglihatan warna (color blindness) atau di kondisi cahaya terang. Minggu ini halaman kalian masih hitam-putih polos (belum ada CSS) jadi belum relevan diuji — tapi **ingat konsep ini**, karena begitu masuk W03 (CSS Fundamentals) kalian akan memilih skema warna, dan kontras jadi pertimbangan wajib, bukan sekadar estetika.

### 3. `lang` Attribute yang Konsisten

Sudah dibahas di Bagian 1 (`<html lang="id">`) — pastikan **konsisten** di semua halaman project kalian. Kalau ada bagian teks dalam bahasa lain (misal testimoni berbahasa Inggris), bisa ditandai khusus: `<p lang="en">"Best coffee ever!"</p>` — supaya screen reader beralih aksen pelafalan untuk bagian itu saja.

### 4. Skip Link (Lompat ke Konten Utama)

Bayangkan pengguna keyboard-only membuka halaman kalian yang punya nav dengan 10 link — mereka harus menekan `Tab` 10 kali dulu sebelum sampai ke konten utama, di SETIAP halaman. **Skip link** adalah link tersembunyi (baru terlihat saat difokus lewat `Tab` pertama) yang melompat langsung ke `<main>`:

```html
<body>
  <a href="#konten-utama" class="skip-link">Lompat ke konten utama</a>

  <header>
    <nav>...banyak link nav...</nav>
  </header>

  <main id="konten-utama">
    ...
  </main>
</body>
```

Skip link ini butuh sedikit CSS untuk disembunyikan secara visual tapi tetap terbaca screen reader (`position: absolute` + disembunyikan di luar layar, muncul saat `:focus`) — kita implementasikan CSS-nya minggu depan (W03). **Untuk sekarang, cukup tambahkan HTML-nya saja.**

**Coba sekarang:** tambahkan skip link di atas ke `index.html` project UMKM kalian, dan tambahkan `id="konten-utama"` ke elemen `<main>` kalian.

### 5. ARIA — Secukupnya, Bukan Berlebihan

ARIA (Accessible Rich Internet Applications) adalah atribut tambahan (`aria-label`, `aria-hidden`, dst) untuk kasus di mana HTML semantik native **tidak cukup**. Prinsip pentingnya: **"No ARIA is better than Bad ARIA"** — kalau elemen native (`<button>`, `<nav>`, `<label>`) sudah menyelesaikan masalah, JANGAN tambahkan ARIA lagi (bisa jadi redundan atau malah bikin bingung screen reader). ARIA baru dipakai untuk kasus khusus yang tidak bisa direpresentasikan HTML native, misalnya:

```html
<!-- nav dengan aria-label karena ada LEBIH dari satu <nav> di halaman -->
<nav aria-label="Navigasi utama">...</nav>
<nav aria-label="Navigasi breadcrumb">...</nav>

<!-- ikon dekoratif murni di dalam button yang sudah ada teksnya -->
<button type="submit">
  <span aria-hidden="true">📩</span> Kirim Pesan
</button>
```

**👁️ Hasil di Browser** (ikon emoji di dalam tombol di bawah ini `aria-hidden="true"` — screen reader akan skip ikonnya dan cuma membacakan "Kirim Pesan", tidak dobel dibacakan sebagai "amplop, kirim pesan"):

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<button type="button"><span aria-hidden="true">📩</span> Kirim Pesan</button>
</div>

Minggu ini kalian **tidak wajib** memakai ARIA — cukup pastikan HTML semantik native sudah benar dulu (itu menyelesaikan 90% kasus). ARIA akan relevan lagi nanti saat membangun komponen interaktif custom di W07/W09 (modal, dropdown) yang memang butuh atribut tambahan.

## Audit Aksesibilitas Menyeluruh

**Coba sekarang**, jalankan audit ini di `index.html` DAN `katalog.html` project UMKM kalian:

| # | Yang Dicek | Cara Cek |
|---|------------|----------|
| 1 | Satu `<h1>` per halaman, tidak loncat level | Buka DevTools Elements, telusuri manual |
| 2 | Semua `<img>` konten punya `alt` deskriptif | Cek satu-satu di kode |
| 3 | Semua `<label>` terhubung `for`/`id` yang benar | Klik teks label di browser, cek fokus pindah |
| 4 | Bisa navigasi penuh pakai `Tab` saja | Tes manual tanpa mouse |
| 5 | Table punya `<caption>` dan `scope` | Cek kode |
| 6 | Ada skip link ke `<main>` | Tekan `Tab` sekali di awal halaman, cek link muncul |

**Bonus (opsional tapi sangat dianjurkan):** install ekstensi browser gratis **WAVE** (WebAIM) atau **axe DevTools** di Chrome, jalankan di halaman kalian — tool ini otomatis mendeteksi banyak masalah aksesibilitas umum (kontras, `alt` hilang, label tidak terhubung, dst) dan menjelaskan cara memperbaikinya.

### 🧩 Cek Pemahaman

**1. Skip link berguna untuk...**
- a) Mempercantik tampilan halaman
- b) Pengguna keyboard-only melompat langsung ke konten utama tanpa menekan Tab berkali-kali lewat semua link nav
- c) Meningkatkan kecepatan loading gambar
- d) Validasi form otomatis

**2. Prinsip ARIA yang benar adalah...**
- a) Tambahkan ARIA ke semua elemen supaya lebih accessible
- b) "No ARIA is better than Bad ARIA" — kalau elemen native sudah cukup, jangan tambahkan ARIA lagi
- c) ARIA menggantikan kebutuhan elemen semantik HTML
- d) ARIA cuma untuk website berbahasa Inggris

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — skip link memungkinkan pengguna keyboard-only langsung lompat ke `<main>`, tanpa harus menekan Tab berkali-kali melewati semua link nav di setiap halaman.
2. **b)** — kalau elemen native (`<button>`, `<nav>`, `<label>`) sudah menyelesaikan masalah, ARIA tambahan bisa jadi redundan atau malah membingungkan screen reader.

</details>

> 🎯 **Milestone 9:** Kedua halaman project UMKM kalian lolos audit 6 poin di atas. Ini bukan checklist sekali kerja — kebiasaan ini harus terus dibawa ke SEMUA halaman yang kalian bangun sisa semester ini.

---

## ➡️ Lanjut ke Bagian 10

Struktur, form, dan aksesibilitas sudah solid di kedua halaman. Sekarang kita rapikan semuanya jadi satu proyek multi-halaman yang koheren, dan bandingkan progres kalian dengan proyek referensi dosen.

**[Lanjut ke Bagian 10: Menyatukan Proyek Multi-Halaman →](view.html?file=materi/week-02/materi-10.md)**

[← Kembali ke Bagian 8](view.html?file=materi/week-02/materi-8.md) | [Daftar Isi](view.html?file=materi/week-02/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 2, Bagian 9/11</i></p>
