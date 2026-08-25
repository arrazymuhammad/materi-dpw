📍 **Bagian 3 dari 11** — Minggu 2: HTML5 Semantic Markup, Forms & Accessibility Basics
[← Bagian 2](view.html?file=materi/week-02/materi-2.md) | [Daftar Isi](view.html?file=materi/week-02/materi.md)

---

# LANGKAH 3 — HEADING HIERARCHY & ELEMEN TEKS (25 menit)

## Aturan Emas: Satu `<h1>` per Halaman

`<h1>` sampai `<h6>` bukan sekadar "cara bikin teks besar" — mereka membentuk **outline/kerangka** halaman, persis seperti daftar isi buku. Screen reader punya fitur "lompat ke heading berikutnya" — kalau heading kalian berantakan (langsung loncat dari `h1` ke `h4`, atau ada 3 `h1` dalam satu halaman), pengguna itu akan kebingungan navigasi.

**Aturan yang wajib dipegang:**
1. **Tepat satu `<h1>` per halaman** — merepresentasikan topik utama halaman itu
2. **Jangan loncat level** — dari `h2` boleh ke `h3`, tapi jangan langsung dari `h2` ke `h4`
3. **Pilih heading berdasarkan hierarki makna, BUKAN berdasarkan ukuran font yang diinginkan** — kalau butuh teks besar tapi bukan heading sungguhan, itu urusan CSS (minggu depan), bukan pilih `<h2>` karena "kebetulan ukurannya pas"

## Contoh Salah vs Benar

❌ **Salah** (loncat level, heading dipilih karena ukuran font):
```html
<h1>Kedai Kopi Nusantara</h1>
<h4>Menu Kami</h4>  <!-- loncat dari h1 ke h4 -->
<h2>Kopi Susu Gula Aren</h2>  <!-- h2 padahal ini sub dari "Menu Kami" -->
```

✅ **Benar** (hierarki konsisten):
```html
<h1>Kedai Kopi Nusantara</h1>
<h2>Menu Kami</h2>
<h3>Kopi Susu Gula Aren</h3>
```

**👁️ Hasil di Browser** (bandingkan bedanya — heading yang loncat level bikin lompatan ukuran teks yang aneh dan membingungkan urutan konten):

<div style="border:2px dashed #ef4444;border-radius:8px;padding:1rem;margin:1rem 0;background:#fef2f2;">
<strong>❌ Salah:</strong>
<h1>Kedai Kopi Nusantara</h1>
<h4>Menu Kami</h4>
<h2>Kopi Susu Gula Aren</h2>
</div>

<div style="border:2px dashed #22c55e;border-radius:8px;padding:1rem;margin:1rem 0;background:#f0fdf4;">
<strong>✅ Benar:</strong>
<h1>Kedai Kopi Nusantara</h1>
<h2>Menu Kami</h2>
<h3>Kopi Susu Gula Aren</h3>
</div>

**Coba sekarang:** buka kembali `index.html` project UMKM kalian dari Bagian 2. Cek: apakah cuma ada **satu** `<h1>`? Apakah levelnya berurutan tanpa loncat? Kalau ada masalah, perbaiki sekarang.

## Elemen Teks Selain Heading

| Elemen | Fungsi | Contoh Kode | Hasil di Browser |
|--------|--------|-------------|-------------------|
| `<p>` | Paragraf | `<p>Kopi kami diseduh dari biji pilihan.</p>` | Kopi kami diseduh dari biji pilihan. |
| `<strong>` | Penekanan **penting secara makna** (dibaca lebih tegas oleh screen reader) | `<p><strong>Promo terbatas:</strong> hanya hari ini.</p>` | <strong>Promo terbatas:</strong> hanya hari ini. |
| `<em>` | Penekanan **intonasi** (dibaca dengan penekanan nada) | `<p>Ini <em>benar-benar</em> kopi terbaik.</p>` | Ini <em>benar-benar</em> kopi terbaik. |
| `<blockquote>` | Kutipan panjang dari sumber lain | `<blockquote>Kopi terenak yang pernah saya coba.</blockquote>` | <blockquote style="margin:0;padding-left:0.8rem;border-left:3px solid #94a3b8;">Kopi terenak yang pernah saya coba.</blockquote> |
| `<q>` | Kutipan pendek inline | `<p>Kata pelanggan, <q>ini juara</q>.</p>` | Kata pelanggan, <q>ini juara</q>. |
| `<hr>` | Pemisah topik/tematik (bukan sekadar garis dekorasi) | `<hr>` antara dua section yang topiknya benar-benar beda | (garis horizontal pemisah) |
| `<br>` | Ganti baris paksa (hindari, cuma untuk kasus khusus seperti alamat/puisi) | `<p>Jl. Merdeka No. 10<br>Ketapang</p>` | Jl. Merdeka No. 10<br>Ketapang |

⚠️ **Kesalahan umum pemula:** pakai `<br>` berkali-kali untuk bikin jarak antar paragraf (harusnya pakai `<p>` terpisah), atau pakai `<strong>`/`<em>` cuma untuk bikin teks tebal/miring secara visual tanpa makna penekanan sungguhan (itu juga urusan CSS nanti, bukan disalahgunakan sekarang).

## Latihan Cepat (Project Personal)

**Coba sekarang** di `blog-pribadi.html`, tambahkan di dalam `<section>` "Hobi":
```html
<blockquote>Coding itu seperti menyusun puzzle — <em>menyenangkan</em> begitu potongannya ketemu.</blockquote>
```
Perhatikan: contoh blog personal di Bagian 2 memakai `<h1>Blog Ahmad Fauzi</h1>` di dalam `<header>` — ini **benar**, karena untuk halaman personal, nama pemilik blog **memang** topik utama halaman itu sendiri, jadi wajar jadi satu-satunya `h1`. Bandingkan dengan project UMKM di bawah, di mana brand-nya cuma `<p>` karena `<main>` punya `h1` konten yang lebih spesifik ("Selamat Datang di..."). Dua pola ini sama-sama sah — yang penting tetap **satu `h1` per halaman**, dipilih berdasarkan mana yang benar-benar jadi topik utama.

## Terapkan ke Project Kamu

**Coba sekarang** tambahkan blockquote testimoni (boleh dikarang untuk latihan, nanti diganti data asli) di section "Kenapa Memilih Kami" project UMKM kalian:
```html
<blockquote>"Pelayanannya ramah dan produknya selalu segar!" — Pelanggan Setia</blockquote>
```

Lalu **audit heading hierarchy** halaman kalian: buka DevTools → Elements, telusuri dari atas, tulis urutan heading yang kalian temukan (h1, lalu h2, dst) — pastikan tidak ada loncatan level.

### 🧩 Cek Pemahaman

**1. Struktur heading manakah yang BENAR (tidak loncat level)?**
- a) `h1` → `h4` → `h2`
- b) `h1` → `h2` → `h3`
- c) `h2` → `h1` → `h3`
- d) `h1` → `h1` → `h2`

**2. Elemen mana yang tepat untuk menandai penekanan PENTING secara makna (bukan sekadar efek visual tebal)?**
- a) `<b>`
- b) `<strong>`
- c) `<i>`
- d) `<mark>`

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `h1` → `h2` → `h3` berurutan tanpa loncat level, dan cuma satu `h1`.
2. **b) `<strong>`** — penekanan penting secara makna, dibaca lebih tegas oleh screen reader (beda dengan `<b>` yang cuma efek visual tanpa makna semantik).

</details>

> 🎯 **Milestone 3:** Kedua project punya heading hierarchy yang benar (1 `h1`, tidak loncat level) dan sudah memakai minimal satu `<strong>`, satu `<em>`, dan satu `<blockquote>` dengan makna yang tepat (bukan asal untuk efek visual).

---

## ➡️ Lanjut ke Bagian 4

Sekarang kita lanjut ke elemen yang hampir selalu dipakai di navigasi dan daftar produk: list. Sekaligus kita hubungkan halaman Beranda dengan halaman Menu/Katalog yang akan kita buat.

**[Lanjut ke Bagian 4: List & Navigasi Antar Halaman →](view.html?file=materi/week-02/materi-4.md)**

[← Kembali ke Bagian 2](view.html?file=materi/week-02/materi-2.md) | [Daftar Isi](view.html?file=materi/week-02/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 2, Bagian 3/11</i></p>
