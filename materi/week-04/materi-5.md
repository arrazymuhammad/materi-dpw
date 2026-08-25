📍 **Bagian 5 dari 11** — Minggu 4: Responsive Layout & Complete Styling with Tailwind CSS
[← Bagian 4](view.html?file=materi/week-04/materi-4.md) | [Daftar Isi](view.html?file=materi/week-04/materi.md)

---

# LANGKAH 5 — RESPONSIVE BREAKPOINTS (40 menit)

## Recap: Breakpoint dari W01

Ingat dari **W01 Bagian 2** — breakpoint adalah titik lebar layar di mana layout "melompat" berubah bentuk. Sekarang saatnya kalian benar-benar MEMBUAT breakpoint itu, bukan cuma mengamatinya di website orang lain.

## Media Query: Cara Vanilla CSS

Sebelum masuk Tailwind, pahami dulu mekanisme di baliknya — **media query**:

```css
/* Default: berlaku untuk SEMUA ukuran layar */
.produk-grid {
  display: grid;
  grid-template-columns: 1fr;  /* 1 kolom */
}

/* Berlaku HANYA kalau lebar layar minimal 768px (tablet ke atas) */
@media (min-width: 768px) {
  .produk-grid {
    grid-template-columns: repeat(2, 1fr);  /* 2 kolom */
  }
}

/* Berlaku HANYA kalau lebar layar minimal 1024px (desktop) */
@media (min-width: 1024px) {
  .produk-grid {
    grid-template-columns: repeat(3, 1fr);  /* 3 kolom */
  }
}
```

Perhatikan pola ini: mulai dari layout **paling sederhana** (1 kolom, cocok untuk HP), lalu TAMBAHKAN kompleksitas seiring layar makin lebar. Ini disebut **mobile-first design** — filosofi yang dipakai HAMPIR SEMUA framework modern (termasuk Tailwind).

**Kenapa mobile-first, bukan desktop-first?** Dua alasan: (1) lebih dari separuh trafik web dunia sekarang dari HP, jadi pengalaman HP adalah prioritas, bukan afterthought; (2) secara teknis lebih mudah MENAMBAH kompleksitas (dari 1 kolom jadi 3 kolom) dibanding MENGURANGI kompleksitas (dari layout desktop rumit dipaksa muat di layar kecil).

## Breakpoint Standar Tailwind

Tailwind sudah menyediakan breakpoint standar siap pakai, tidak perlu menulis `@media` manual:

| Prefix | Lebar Minimal | Perangkat Kira-Kira |
|--------|-------------------|------------------------|
| (tanpa prefix) | 0px (semua ukuran) | Mobile — **base/default, ini yang berlaku duluan** |
| `sm:` | 640px | HP besar / tablet kecil |
| `md:` | 768px | Tablet |
| `lg:` | 1024px | Laptop/Desktop kecil |
| `xl:` | 1280px | Desktop besar |

**Cara pakai:** tulis class TANPA prefix untuk mobile (default), tambahkan class DENGAN prefix untuk override di layar lebih besar:

```html
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
  <!-- 1 kolom di HP, 2 kolom mulai tablet (md), 3 kolom mulai desktop (lg) -->
</div>
```

Baca dari kiri ke kanan: `grid-cols-1` (default/mobile) → `md:grid-cols-2` (begitu layar ≥768px, JADI 2 kolom) → `lg:grid-cols-3` (begitu layar ≥1024px, JADI 3 kolom). Tiap breakpoint MENIMPA aturan sebelumnya begitu lebar layar terpenuhi.

## Coba Sekarang: Buktikan dengan DevTools

**Coba sekarang:**
1. Terapkan `grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6` ke grid produk `katalog.html` kalian.
2. Buka `F12` → **Toggle Device Toolbar** (`Ctrl+Shift+M`, ingat dari W01 Bagian 2).
3. Pilih preset **iPhone 12 Pro** (390px, di bawah 640px) — perhatikan grid jadi **1 kolom**.
4. Pilih preset **iPad Air** (820px, antara 768-1024px) — perhatikan grid jadi **2 kolom**.
5. Pilih **Responsive**, tarik lebar sampai di atas 1024px — perhatikan grid jadi **3 kolom**.

![Screenshot 3 tampilan browser berdampingan menunjukkan grid produk 1 kolom (mobile), 2 kolom (tablet), 3 kolom (desktop)](placeholder-w04-grid-responsive-3-layar.png)

## Responsive untuk Nav: Sembunyikan/Tampilkan

Pola umum lain: nav yang berbeda struktur di mobile vs desktop (walau menu hamburger sungguhan baru kita buat pakai JavaScript di W07 — untuk sekarang cukup contoh sederhana mengubah arah flex):

```html
<nav class="flex flex-col md:flex-row gap-2 md:gap-4">
  <a href="index.html">Beranda</a>
  <a href="katalog.html">Katalog</a>
</nav>
```

`flex-col` (default, mobile) = link bertumpuk vertikal. `md:flex-row` = begitu layar ≥768px, link berjajar horizontal. Ini teknik sederhana yang sudah lumayan berguna sebelum kalian punya menu hamburger sungguhan.

**👁️ Hasil di Browser** (preview ini di layar desktop kalian pasti tampil horizontal — coba bayangkan di HP, `flex-col` akan membuatnya bertumpuk vertikal):

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<nav style="display:flex;flex-direction:row;gap:16px;">
<a href="#" style="color:#6f4e37;">Beranda</a>
<a href="#" style="color:#6f4e37;">Katalog</a>
</nav>
</div>

## Responsive untuk Typography dan Spacing

Ukuran teks dan jarak juga sering perlu menyesuaikan layar (heading besar di desktop bisa terlalu besar/berantakan di HP):

```html
<h1 class="text-2xl md:text-4xl lg:text-5xl">Selamat Datang di Kedai Kopi Nusantara</h1>
<section class="p-4 md:p-8 lg:p-12">...</section>
```

`text-2xl` (mobile) → `md:text-4xl` (tablet) → `lg:text-5xl` (desktop) — heading makin besar seiring layar makin lebar. Pola yang sama berlaku untuk padding (`p-4` → `p-8` → `p-12`), supaya spacing terasa proporsional di semua ukuran, tidak terlalu sempit di desktop atau terlalu lebar di HP.

## Latihan Cepat (Project Personal)

**Coba sekarang** di `blog-pribadi.html`, terapkan grid responsif ke card Hobi:
```html
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
  <!-- article Fotografi, article Coding -->
</div>
```
Uji dengan Device Toolbar di 2 ukuran layar berbeda.

## Terapkan ke Project Kamu

**Coba sekarang**, pastikan SEMUA layout project UMKM kalian sudah responsif:
1. Grid produk: `grid-cols-1 md:grid-cols-2 lg:grid-cols-3`
2. Header/nav: `flex-col md:flex-row`
3. Heading utama: `text-2xl md:text-4xl lg:text-5xl`
4. Uji SEMUANYA di 3 preset Device Toolbar (mobile, tablet, desktop) — screenshot ketiganya untuk dibandingkan.

### 🧩 Cek Pemahaman

**1. Apa itu "mobile-first design"?**
- a) Website yang cuma bisa dibuka di HP
- b) Merancang layout paling sederhana dulu untuk mobile, lalu MENAMBAH kompleksitas seiring layar makin lebar
- c) Mendesain untuk desktop dulu, baru disesuaikan ke mobile
- d) Mengabaikan tampilan desktop sepenuhnya

**2. Di Tailwind, class `md:grid-cols-2` berarti...**
- a) Selalu 2 kolom di semua ukuran layar
- b) 2 kolom HANYA kalau lebar layar minimal 768px (breakpoint md ke atas)
- c) Maksimal 2 kolom, minimal 1
- d) 2 kolom cuma di mobile

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — mulai dari layout paling sederhana untuk layar kecil (default/mobile), lalu tambahkan aturan breakpoint (`md:`, `lg:`) untuk menambah kompleksitas di layar lebih besar.
2. **b)** — prefix `md:` di Tailwind berarti "berlaku begitu lebar layar mencapai breakpoint md (768px) ke atas", menimpa aturan default/mobile di bawahnya.

</details>

> 🎯 **Milestone 5:** Project UMKM kalian sekarang BENAR-BENAR responsif — grid, nav, dan typography menyesuaikan diri di 3 ukuran layar berbeda, teruji lewat Device Toolbar.

---

## ➡️ Lanjut ke Bagian 6

Sebelum lanjut ke styling visual (shadow, rounded, transition), kita perlu paham dulu skala angka konsisten yang dipakai Tailwind untuk spacing dan ukuran — supaya tidak menebak-nebak angka sembarangan.

**[Lanjut ke Bagian 6: Spacing & Sizing Scale →](view.html?file=materi/week-04/materi-6.md)**

[← Kembali ke Bagian 4](view.html?file=materi/week-04/materi-4.md) | [Daftar Isi](view.html?file=materi/week-04/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 4, Bagian 5/11</i></p>
