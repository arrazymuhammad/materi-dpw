# MATERI KULIAH: MINGGU 04 - RESPONSIVE LAYOUT & COMPLETE STYLING WITH TAILWIND CSS

**Mata Kuliah:** IFK1317 - Desain dan Pemrograman Web 1
**Program Studi:** Teknologi Informasi
**Institusi:** Politeknik Negeri Ketapang (POLITAP)
**Minggu ke-4 dari 16 | Durasi: 6 jam (360 menit)**

---

📍 **Bagian 1 dari 11** — Minggu ini dipecah jadi 11 bagian berurutan. Ikuti dari Bagian 1, jangan loncat.

**Daftar Isi Minggu 4:**

| Bagian | Isi | Durasi |
|--------|-----|--------|
| 1 (halaman ini) | Kenalan Tailwind CSS | 25 menit |
| [2](view.html?file=materi/week-04/materi-2.md) | Flexbox Dasar | 40 menit |
| [3](view.html?file=materi/week-04/materi-3.md) | Flexbox Lanjutan | 35 menit |
| [4](view.html?file=materi/week-04/materi-4.md) | Grid Dasar | 40 menit |
| [5](view.html?file=materi/week-04/materi-5.md) | Responsive Breakpoints | 40 menit |
| [6](view.html?file=materi/week-04/materi-6.md) | Spacing & Sizing Scale | 25 menit |
| [7](view.html?file=materi/week-04/materi-7.md) | Shadow & Rounded Corners | 25 menit |
| [8](view.html?file=materi/week-04/materi-8.md) | Transition & Hover Effects | 30 menit |
| [9](view.html?file=materi/week-04/materi-9.md) | Dark Mode | 30 menit |
| [10](view.html?file=materi/week-04/materi-10.md) | Migrasi Penuh Project ke Tailwind | 35 menit |
| [11](view.html?file=materi/week-04/materi-11.md) | Penutup: Ringkasan, Diskusi, Quiz, Tugas | 35 menit |

---

## Cara Membaca Modul Ini (Recap)

Sama seperti minggu-minggu sebelumnya: baca sedikit → coba sendiri → lanjut. Pola **Latihan Cepat (Project Personal) → Terapkan ke Project Kamu (Project UMKM)** tetap berlanjut.

## Kenapa Sekarang Pindah ke Tailwind?

Tiga minggu terakhir, kalian menulis CSS dengan cara **tradisional**: bikin selector, tulis property, hubungkan lewat class. Cara ini penting dipahami dulu (itu kenapa kita mulai dari situ) — tapi di industri sungguhan, developer modern jarang menulis CSS custom dari nol untuk SETIAP project. Mereka pakai **framework CSS**, dan yang paling populer saat ini adalah **Tailwind CSS**.

**Tailwind bukan menggantikan pemahaman CSS kalian** — justru sebaliknya, Tailwind cuma bisa dipakai EFEKTIF kalau kalian sudah paham konsep di baliknya (box model, flexbox, warna, dst — semua yang kalian pelajari W03). Tailwind cuma memberi **cara lebih cepat** menuliskan hal yang sama, lewat **utility class** siap pakai:

```html
<!-- Cara tradisional (W02-W03): tulis CSS terpisah -->
<div class="kotak-promo">Promo Spesial!</div>
```
```css
.kotak-promo {
  background-color: #6f4e37;
  color: white;
  padding: 16px;
  border-radius: 8px;
}
```

```html
<!-- Cara Tailwind: class langsung di HTML, TIDAK perlu file CSS terpisah untuk ini -->
<div class="bg-[#6f4e37] text-white p-4 rounded-lg">Promo Spesial!</div>
```

Perhatikan: **hasil akhirnya SAMA PERSIS** — bedanya cuma cara menulisnya. Tailwind menyediakan ribuan "kata kunci" siap pakai (`bg-...`, `text-...`, `p-...`, `rounded-...`) yang masing-masing setara dengan 1 baris CSS. Ini disebut **utility-first CSS** — membangun tampilan dari kombinasi utility kecil, bukan menulis rule CSS custom untuk tiap komponen.

> 🖼️ **Progress Proyek Referensi Minggu Ini** — Di akhir minggu ini, "Kedai Kopi Nusantara" akan migrasi total dari `style.css` custom (W03) ke Tailwind — layout jadi benar-benar responsif (beda tampilan di HP vs desktop), lengkap dengan shadow, rounded corner, transisi halus, dan dark mode.
>
> ![Screenshot halaman Beranda Kedai Kopi Nusantara dengan Tailwind - layout grid produk rapi, shadow, rounded card, tampil di 2 ukuran layar berdampingan](placeholder-w04-beranda-tailwind.png)

## Setup: Tailwind Lewat CDN (Tanpa Install Apapun)

Untuk semester ini, kita pakai **Tailwind Play CDN** — cukup 1 baris `<script>`, tanpa Node.js, tanpa `npm install`, tanpa build tools. Ini pilihan yang tepat untuk belajar fundamental dulu; setup build tools (Vite, PostCSS) adalah topik lanjutan yang **tidak** kita bahas semester ini.

```html
<head>
  ...
  <script src="https://cdn.tailwindcss.com"></script>
</head>
```

**Coba sekarang** di project UMKM kalian:
1. Buka `index.html`, tambahkan tag `<script>` di atas tepat sebelum `</head>`.
2. Buka `http://localhost/<nama-proyek>/` — belum ada perubahan visual (karena belum ada class Tailwind dipakai), tapi coba tambahkan `class="text-red-500"` ke sembarang `<p>`, refresh, lihat teksnya jadi merah. Kalau berhasil, Tailwind sudah aktif.

## Custom Warna: Menyambungkan ke Skema Warna W03

Ingat skema warna 4-peran yang kalian rancang di W03 (`--warna-primary`, dst)? Kita bisa memberitahu Tailwind untuk mengenali warna ITU JUGA, supaya tetap konsisten:

```html
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          primary: '#6f4e37',
          secondary: '#c9a876',
        }
      }
    }
  }
</script>
```

Sekarang kalian bisa pakai `bg-primary`, `text-primary`, `border-secondary`, dst — warna brand kalian sendiri, bukan cuma warna bawaan Tailwind. **Ganti nilai hex di atas dengan warna project kalian sendiri dari W03.**

**Coba sekarang:** tambahkan konfigurasi di atas (dengan warna kalian sendiri) ke `index.html`, lalu ubah `<header>` kalian jadi `class="bg-primary text-white"` — bandingkan hasilnya dengan warna header yang sama persis dari `style.css` W03.

## Latihan Cepat (Project Personal)

**Coba sekarang** di `blog-pribadi.html`, tambahkan Tailwind CDN + config warna:
```html
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: { extend: { colors: { aksen: '#2c3e50' } } }
  }
</script>
```
Coba ubah `<header>` jadi `class="bg-aksen text-white p-4"`.

## Terapkan ke Project Kamu

**Coba sekarang**, tambahkan Tailwind CDN + config warna (pakai warna project kalian sendiri dari W03) ke **SEMUA** file HTML project UMKM kalian (`index.html` dan `katalog.html`).

### 🧩 Cek Pemahaman

**1. Apa itu "utility-first CSS" seperti yang dipakai Tailwind?**
- a) Menulis satu file CSS raksasa untuk seluruh project
- b) Membangun tampilan dari kombinasi class-class kecil siap pakai, tiap class setara 1 baris CSS
- c) CSS yang cuma bisa dipakai sekali
- d) Framework yang menggantikan HTML sepenuhnya

**2. Kenapa memahami CSS tradisional (W02-W03) tetap penting walau sekarang pakai Tailwind?**
- a) Tidak penting, Tailwind bisa dipakai tanpa tahu CSS sama sekali
- b) Tailwind cuma efektif dipakai kalau sudah paham konsep di baliknya (box model, flexbox, dst) — utility class-nya representasi cepat dari konsep yang sama
- c) CSS tradisional wajib dipakai bersamaan dengan Tailwind di semua elemen
- d) Tailwind akan dihapus dari kurikulum minggu depan

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — utility-first berarti menyusun tampilan dari banyak class kecil (`p-4`, `rounded-lg`, `bg-primary`) langsung di HTML, bukan menulis rule CSS custom per komponen.
2. **b)** — utility class Tailwind (`p-4`, `flex`, dst) adalah representasi cepat dari konsep CSS yang sama persis dipelajari W02-W03; tanpa paham konsepnya, memilih utility yang tepat jadi tebak-tebakan.

</details>

> 🎯 **Milestone 1:** Tailwind CDN aktif di semua halaman project UMKM kalian, dengan warna brand custom (`primary`/`secondary`) sudah terhubung ke skema warna W03.

---

## ➡️ Lanjut ke Bagian 2

Tailwind sudah terpasang. Sekarang kita mulai dengan konsep layout paling penting: Flexbox — cara mengatur elemen berjajar horizontal/vertikal dengan fleksibel.

**[Lanjut ke Bagian 2: Flexbox Dasar →](view.html?file=materi/week-04/materi-2.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 4, Bagian 1/11</i></p>
