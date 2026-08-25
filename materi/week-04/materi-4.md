📍 **Bagian 4 dari 11** — Minggu 4: Responsive Layout & Complete Styling with Tailwind CSS
[← Bagian 3](view.html?file=materi/week-04/materi-3.md) | [Daftar Isi](view.html?file=materi/week-04/materi.md)

---

# LANGKAH 4 — GRID DASAR (40 menit)

## Flexbox vs Grid: Kapan Pakai Yang Mana?

Ini pertanyaan yang sering membingungkan pemula. Aturan sederhana:

| | Flexbox | Grid |
|---|---------|------|
| **Dimensi** | 1 dimensi (baris ATAU kolom) | 2 dimensi (baris DAN kolom sekaligus) |
| **Cocok untuk** | Nav, toolbar, form inline, konten yang jumlahnya tidak pasti | Grid produk presisi, layout halaman keseluruhan, galeri foto |
| **Kontrol ukuran kolom** | Tidak langsung (item menyesuaikan konten) | Bisa didefinisikan eksplisit (misal "selalu 3 kolom sama lebar") |

**Analogi:** Flexbox seperti mengatur orang antre di satu baris (bisa memanjang atau melebar, tapi tetap satu arah) — Grid seperti mengatur kursi bioskop (baris DAN kolom terdefinisi jelas, setiap kursi punya "alamat" pasti: baris 3, kolom 5).

Untuk grid produk katalog (yang jumlah kolomnya ingin PASTI, misal selalu 3 kolom di desktop), **Grid** biasanya lebih pas dibanding Flexbox+wrap yang kita pakai di Bagian 3 — walau keduanya bisa menghasilkan efek visual mirip.

## `grid-template-columns`: Mendefinisikan Kolom

```css
.grid-container {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
}
```
```html
<div class="grid grid-cols-3 gap-4">...</div>
```

`repeat(3, 1fr)` artinya "buat 3 kolom, masing-masing `1fr`". **`fr`** (fraction unit) adalah unit KHUSUS Grid — artinya "1 bagian dari ruang yang tersedia". `repeat(3, 1fr)` = 3 kolom sama lebar, otomatis membagi ruang tersedia jadi 3 bagian sama besar.

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;">
<div style="background:#f4e4d4;padding:16px;text-align:center;">1</div>
<div style="background:#f4e4d4;padding:16px;text-align:center;">2</div>
<div style="background:#f4e4d4;padding:16px;text-align:center;">3</div>
<div style="background:#f4e4d4;padding:16px;text-align:center;">4</div>
<div style="background:#f4e4d4;padding:16px;text-align:center;">5</div>
<div style="background:#f4e4d4;padding:16px;text-align:center;">6</div>
</div>
</div>

Perhatikan: item OTOMATIS lanjut ke baris berikutnya begitu kolom pertama penuh (3 kolom per baris) — TANPA perlu `flex-wrap` seperti Flexbox, karena Grid memang didesain 2 dimensi sejak awal.

## Kolom dengan Lebar Berbeda

```css
.grid-container {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr;  /* kolom 1 dua kali lebih lebar dari kolom 2 dan 3 */
}
```

Berguna untuk layout seperti "artikel utama besar + 2 sidebar kecil di sampingnya".

## Grid Produk Katalog dengan Tailwind

```html
<div class="grid grid-cols-3 gap-6">
  <article class="border rounded-lg p-4">
    <img src="assets/img/kopi-1.jpg" alt="..." class="w-full rounded mb-2">
    <h3>Kopi Susu Gula Aren</h3>
    <p>Rp 18.000</p>
  </article>
  <article class="border rounded-lg p-4">
    <img src="assets/img/kopi-2.jpg" alt="..." class="w-full rounded mb-2">
    <h3>Americano</h3>
    <p>Rp 15.000</p>
  </article>
  <article class="border rounded-lg p-4">
    <img src="assets/img/kopi-3.jpg" alt="..." class="w-full rounded mb-2">
    <h3>Es Kopi Kenangan</h3>
    <p>Rp 20.000</p>
  </article>
</div>
```

Class Tailwind untuk kolom Grid: `grid-cols-1` sampai `grid-cols-12` (Tailwind menyediakan skala 1-12 kolom siap pakai — angka 12 dipilih karena mudah dibagi rata: 12÷2=6, 12÷3=4, 12÷4=3, dst, jadi fleksibel untuk berbagai kombinasi layout).

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;">
<div style="border:1px solid #e0d5c8;border-radius:8px;padding:12px;">
<img src="materi/week-04/referensi/assets/img/kopi-susu-gula-aren.svg" alt="Kopi susu gula aren" style="width:100%;border-radius:4px;">
<h3 style="font-size:1rem;margin:8px 0 4px 0;">Kopi Susu Gula Aren</h3>
<p style="margin:0;">Rp 18.000</p>
</div>
<div style="border:1px solid #e0d5c8;border-radius:8px;padding:12px;">
<img src="materi/week-04/referensi/assets/img/americano.svg" alt="Americano" style="width:100%;border-radius:4px;">
<h3 style="font-size:1rem;margin:8px 0 4px 0;">Americano</h3>
<p style="margin:0;">Rp 15.000</p>
</div>
<div style="border:1px solid #e0d5c8;border-radius:8px;padding:12px;">
<img src="materi/week-04/referensi/assets/img/es-kopi-kenangan.svg" alt="Es kopi kenangan" style="width:100%;border-radius:4px;">
<h3 style="font-size:1rem;margin:8px 0 4px 0;">Es Kopi Kenangan</h3>
<p style="margin:0;">Rp 20.000</p>
</div>
</div>
</div>

## `grid-template-columns: auto-fit` (Bonus, untuk yang Penasaran)

Ada teknik lanjutan supaya jumlah kolom otomatis menyesuaikan lebar layar TANPA perlu media query manual sama sekali:

```css
.grid-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 16px;
}
```

Artinya: "buat sebanyak mungkin kolom yang muat, tapi tiap kolom minimal `200px`, maksimal `1fr` (bagi rata sisa ruang)". Ini teknik keren tapi **opsional** untuk semester ini — kita akan tetap fokus pakai breakpoint eksplisit Tailwind (Bagian 5) supaya lebih mudah diprediksi dan dikontrol sebagai pemula.

## Latihan Cepat (Project Personal)

**Coba sekarang** di `blog-pribadi.html`, ubah tabel Skill jadi grid 2 kolom kartu (opsional variasi dari table):
```html
<div class="grid grid-cols-2 gap-4">
  <div class="border rounded p-3">
    <strong>HTML5</strong><br>Sedang belajar
  </div>
  <div class="border rounded p-3">
    <strong>CSS</strong><br>Sedang belajar
  </div>
</div>
```

## Terapkan ke Project Kamu

**Coba sekarang** ubah grid produk di `katalog.html` project UMKM kalian dari Flexbox (Bagian 3) jadi Grid 3 kolom:
```html
<div class="grid grid-cols-3 gap-6">
  <!-- tiap produk jadi article di sini -->
</div>
```
Bandingkan hasilnya dengan versi Flexbox sebelumnya — perhatikan Grid membuat lebar tiap kolom SELALU sama persis, sementara Flexbox+wrap sebelumnya lebar kolom mengikuti `w-64` yang kalian set manual.

### 🧩 Cek Pemahaman

**1. Kapan CSS Grid lebih cocok dipakai dibanding Flexbox?**
- a) Untuk nav horizontal sederhana
- b) Untuk layout 2 dimensi dengan kolom PASTI (misal grid produk selalu 3 kolom sama lebar)
- c) Grid tidak pernah dipakai lagi setelah Flexbox ada
- d) Untuk teks inline seperti link dan tombol

**2. Unit `fr` dalam CSS Grid artinya...**
- a) Pixel tetap
- b) Persentase dari layar
- c) 1 bagian/pecahan dari ruang yang tersedia, dibagi rata sesuai jumlah `fr` lain
- d) Font-relative unit, sama seperti `rem`

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — Grid unggul untuk layout 2 dimensi (baris DAN kolom) dengan ukuran yang perlu terdefinisi pasti, seperti grid produk katalog.
2. **c)** — `fr` (fraction unit) membagi ruang tersedia jadi bagian-bagian proporsional; `repeat(3, 1fr)` = 3 kolom sama lebar membagi ruang jadi 3 bagian sama besar.

</details>

> 🎯 **Milestone 4:** Grid produk katalog project UMKM kalian sekarang pakai CSS Grid dengan kolom yang presisi dan konsisten.

---

## ➡️ Lanjut ke Bagian 5

Layout dengan Flexbox dan Grid sudah dikuasai — tapi baru untuk SATU ukuran layar. Sekarang saatnya membuat layout ini benar-benar RESPONSIF: berbeda tampilan di HP, tablet, dan desktop.

**[Lanjut ke Bagian 5: Responsive Breakpoints →](view.html?file=materi/week-04/materi-5.md)**

[← Kembali ke Bagian 3](view.html?file=materi/week-04/materi-3.md) | [Daftar Isi](view.html?file=materi/week-04/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 4, Bagian 4/11</i></p>
