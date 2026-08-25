📍 **Bagian 3 dari 11** — Minggu 4: Responsive Layout & Complete Styling with Tailwind CSS
[← Bagian 2](view.html?file=materi/week-04/materi-2.md) | [Daftar Isi](view.html?file=materi/week-04/materi.md)

---

# LANGKAH 3 — FLEXBOX LANJUTAN (35 menit)

## `flex-wrap`: Apa yang Terjadi Kalau Item Kebanyakan?

Secara default, Flexbox memaksa semua item muat dalam SATU baris — kalau itemnya banyak, mereka akan **mengecil paksa** supaya tetap muat (bisa terlihat "gepeng"). `flex-wrap: wrap` (Tailwind: `flex-wrap`) mengizinkan item **pindah ke baris baru** kalau tidak cukup ruang:

```css
.flex-container { display: flex; flex-wrap: wrap; gap: 16px; }
```
```html
<div class="flex flex-wrap gap-4">...</div>
```

**👁️ Hasil di Browser** (perkecil lebar browser kalian untuk lihat efek wrap — di preview ini kotaknya sengaja lebar supaya terlihat perbedaannya):

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<div style="display:flex;flex-wrap:wrap;gap:12px;">
<div style="background:#f4e4d4;padding:12px;width:150px;">Kartu 1</div>
<div style="background:#f4e4d4;padding:12px;width:150px;">Kartu 2</div>
<div style="background:#f4e4d4;padding:12px;width:150px;">Kartu 3</div>
<div style="background:#f4e4d4;padding:12px;width:150px;">Kartu 4</div>
</div>
</div>

## `gap`: Jarak Antar Item yang Rapi

Sebelum `gap` ada di Flexbox, developer terpaksa pakai `margin` di tiap item (dan harus hati-hati menghindari margin dobel di ujung) — `gap` menyelesaikan ini dengan satu baris:

```css
.flex-container { display: flex; gap: 16px; }
```
```html
<div class="flex gap-4">...</div>  <!-- gap-4 = 1rem = 16px dalam skala Tailwind, dibahas Bagian 6 -->
```

## Pola Umum: Card Grid dengan Flexbox

Ini pola yang AKAN kalian pakai untuk menampilkan produk — gabungan `flex-wrap` + `gap`:

```html
<div class="flex flex-wrap gap-4">
  <article class="w-64 border rounded-lg p-4">
    <h3>Produk 1</h3>
    <p>Rp 18.000</p>
  </article>
  <article class="w-64 border rounded-lg p-4">
    <h3>Produk 2</h3>
    <p>Rp 20.000</p>
  </article>
  <article class="w-64 border rounded-lg p-4">
    <h3>Produk 3</h3>
    <p>Rp 15.000</p>
  </article>
</div>
```

`w-64` memberi lebar tetap ke tiap card (dibahas skalanya di Bagian 6), sehingga saat `flex-wrap` aktif, card yang tidak muat otomatis pindah baris — persis perilaku grid produk di e-commerce sungguhan.

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<div style="display:flex;flex-wrap:wrap;gap:16px;">
<div style="width:180px;border:1px solid #e0d5c8;border-radius:8px;padding:16px;">
<h3 style="margin:0 0 8px 0;">Kopi Susu Gula Aren</h3>
<p style="margin:0;">Rp 18.000</p>
</div>
<div style="width:180px;border:1px solid #e0d5c8;border-radius:8px;padding:16px;">
<h3 style="margin:0 0 8px 0;">Americano</h3>
<p style="margin:0;">Rp 15.000</p>
</div>
</div>
</div>

## `flex-grow` dan `flex-shrink` (Sekilas)

Kadang kalian ingin SATU item mengisi ruang tersisa, sementara item lain tetap ukuran tetap:

```html
<div class="flex gap-4">
  <input type="text" class="flex-grow" placeholder="Cari produk...">
  <button>Cari</button>
</div>
```

`flex-grow` (Tailwind: `flex-grow` atau disingkat `grow`) memberitahu item itu: "ambil SEMUA ruang kosong yang tersisa". Berguna untuk pola search bar (input melebar, tombol tetap ukuran pas).

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<div style="display:flex;gap:8px;">
<input type="text" placeholder="Cari produk..." style="flex-grow:1;padding:8px;border:1px solid #ccc;border-radius:4px;">
<button type="button" style="padding:8px 16px;background:#6f4e37;color:white;border:none;border-radius:4px;">Cari</button>
</div>
</div>

## Latihan Cepat (Project Personal)

**Coba sekarang** di `blog-pribadi.html`, ubah section "Hobi" jadi flex-wrap card:
```html
<div class="flex flex-wrap gap-4">
  <article class="w-64 border rounded-lg p-4">
    <h3>Fotografi</h3>
    <p>Suka motret pemandangan sekitar Ketapang.</p>
  </article>
  <article class="w-64 border rounded-lg p-4">
    <h3>Coding</h3>
    <p>Baru mulai belajar HTML minggu ini!</p>
  </article>
</div>
```

## Terapkan ke Project Kamu

**Coba sekarang** ubah section "Produk Unggulan" di `index.html` dan seluruh isi `katalog.html` project UMKM kalian jadi flex-wrap card grid:
```html
<div class="flex flex-wrap gap-4">
  <article class="w-64 border rounded-lg p-4">
    <img src="assets/img/produk-1.jpg" alt="[deskripsi]" class="w-full rounded">
    <h3>[Nama Produk]</h3>
    <p>Rp [harga]</p>
  </article>
  <!-- ulangi untuk tiap produk -->
</div>
```

### 🧩 Cek Pemahaman

**1. Apa fungsi `flex-wrap` pada flex container?**
- a) Menghilangkan gap antar item
- b) Mengizinkan item pindah ke baris baru kalau tidak cukup ruang, alih-alih memaksa mengecil
- c) Membalik urutan item
- d) Menyembunyikan item yang berlebih

**2. Property/class apa yang membuat SATU item flex mengisi seluruh ruang kosong tersisa (pola search bar)?**
- a) `justify-content`
- b) `flex-wrap`
- c) `flex-grow` (`grow`)
- d) `align-items`

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — tanpa `flex-wrap`, semua item dipaksa muat 1 baris (mengecil kalau perlu); dengan `flex-wrap: wrap`, item yang tidak muat pindah ke baris baru.
2. **c) `flex-grow`** — item dengan `flex-grow` akan "mengambil" semua ruang kosong yang tersisa di flex container.

</details>

> 🎯 **Milestone 3:** Katalog produk project UMKM kalian sekarang tersusun sebagai card grid dengan Flexbox — rapi, dan otomatis pindah baris kalau layar sempit.

---

## ➡️ Lanjut ke Bagian 4

Flexbox cocok untuk layout 1 dimensi (baris ATAU kolom). Sekarang kita kenalan dengan CSS Grid — untuk layout 2 dimensi (baris DAN kolom sekaligus), sangat pas untuk grid produk yang presisi.

**[Lanjut ke Bagian 4: Grid Dasar →](view.html?file=materi/week-04/materi-4.md)**

[← Kembali ke Bagian 2](view.html?file=materi/week-04/materi-2.md) | [Daftar Isi](view.html?file=materi/week-04/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 4, Bagian 3/11</i></p>
