📍 **Bagian 4 dari 11** — Minggu 3: CSS Fundamentals & Visual Hierarchy
[← Bagian 3](view.html?file=materi/week-03/materi-3.md) | [Daftar Isi](view.html?file=materi/week-03/materi.md)

---

# LANGKAH 4 — BOX MODEL (40 menit)

## Setiap Elemen HTML Adalah Kotak

Ini prinsip paling fundamental dalam CSS: **setiap elemen HTML, tanpa kecuali, adalah sebuah kotak persegi panjang** — bahkan yang terlihat bulat atau tidak beraturan sekalipun, di baliknya tetap kotak. Kotak ini punya 4 lapisan, dari dalam ke luar:

```
┌─────────────────────────────────────┐
│              MARGIN (luar kotak)             │
│   ┌─────────────────────────────┐   │
│   │         BORDER               │   │
│   │   ┌───────────────────┐   │   │
│   │   │      PADDING           │   │   │
│   │   │   ┌───────────┐   │   │   │
│   │   │   │  CONTENT   │   │   │   │
│   │   │   └───────────┘   │   │   │
│   │   └───────────────────┘   │   │
│   └─────────────────────────────┘   │
└─────────────────────────────────────┘
```

| Lapisan | Fungsi | Analogi |
|---------|--------|---------|
| **Content** | Isi sesungguhnya (teks, gambar) | Foto di dalam bingkai |
| **Padding** | Jarak ANTARA content dan border (di DALAM kotak) | Bingkai foto (mengelilingi foto dari dalam) |
| **Border** | Garis pembatas kotak | Tepi bingkai foto |
| **Margin** | Jarak ANTARA kotak ini dan elemen LAIN di luarnya | Jarak antara satu bingkai foto dengan bingkai foto lain di dinding |

## Coba Langsung: Lihat Box Model di DevTools

**Coba sekarang:** buka halaman apa saja, `F12` → tab **Elements** → klik elemen apapun → cari panel **Computed** di sisi kanan → scroll ke bawah, cari diagram kotak bersarang (persis seperti diagram di atas, tapi dengan angka sungguhan). Ini alat paling berguna untuk debug masalah spacing — "kenapa ada jarak aneh di sini?" nyaris selalu terjawab dari diagram ini.

## Praktik: Padding, Border, Margin

```css
.kotak {
  width: 200px;
  padding: 20px;
  border: 2px solid #6f4e37;
  margin: 16px;
  background-color: #f4e4d4;
}
```

**👁️ Hasil di Browser** (perhatikan jarak DI DALAM kotak sebelum teks mulai — itu padding; garis coklat di tepi — itu border; jarak DI LUAR kotak sebelum elemen ini — itu margin):

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<div style="width:200px;padding:20px;border:2px solid #6f4e37;margin:16px;background-color:#f4e4d4;">Ini kotak dengan padding 20px, border 2px, margin 16px.</div>
<p>Paragraf lain di bawahnya — perhatikan jaraknya dari kotak di atas (itu margin bekerja).</p>
</div>

## Shorthand vs Longhand

CSS punya cara singkat (shorthand) untuk menulis 4 sisi sekaligus:

```css
/* Longhand — 4 baris terpisah */
.kotak {
  padding-top: 10px;
  padding-right: 20px;
  padding-bottom: 10px;
  padding-left: 20px;
}

/* Shorthand — 1 baris, urutan SEARAH JARUM JAM mulai dari atas */
.kotak {
  padding: 10px 20px 10px 20px;  /* atas kanan bawah kiri */
}

/* Shorthand 2 nilai — atas/bawah, kiri/kanan */
.kotak {
  padding: 10px 20px;  /* atas-bawah: 10px, kiri-kanan: 20px */
}

/* Shorthand 1 nilai — semua sisi sama */
.kotak {
  padding: 10px;  /* semua sisi: 10px */
}
```

Aturan urutan shorthand 4 nilai gampang diingat: **searah jarum jam, mulai dari atas** (Top-Right-Bottom-Left, disingkat "TRouBLe" oleh banyak developer supaya gampang dihafal). Pola yang sama berlaku untuk `margin` dan `border-width`.

## `box-sizing`: Perbedaan yang Sering Bikin Bingung Pemula

Ini salah satu konsep CSS yang paling sering membingungkan pemula: **secara default**, `width` yang kalian tulis **TIDAK termasuk** padding dan border — jadi kotak yang sebenarnya tampil di layar lebih LEBAR dari `width` yang kalian tulis!

```css
.kotak-default {
  width: 200px;
  padding: 20px;
  border: 2px solid black;
  /* Lebar SEBENARNYA yang tampil = 200 + 20+20 (padding) + 2+2 (border) = 244px! */
}
```

Ini sering bikin layout "meleset" tanpa developer pemula sadari kenapa. Solusinya: **`box-sizing: border-box`**, yang membuat `width` mencakup padding DAN border:

```css
.kotak-border-box {
  box-sizing: border-box;
  width: 200px;
  padding: 20px;
  border: 2px solid black;
  /* Lebar SEBENARNYA yang tampil = TETAP 200px — padding & border "dipotong" dari dalam */
}
```

**👁️ Hasil di Browser** (dua kotak dengan `width: 200px` yang sama, tapi hasil akhirnya beda karena `box-sizing`):

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<p><strong>content-box (default):</strong></p>
<div style="width:200px;padding:20px;border:2px solid black;background:#fce4e4;">width: 200px (tapi total tampil 244px)</div>
<p><strong>border-box:</strong></p>
<div style="box-sizing:border-box;width:200px;padding:20px;border:2px solid black;background:#e4fce9;">width: 200px (total tampil TETAP 200px)</div>
</div>

> 💡 **Praktik standar industri:** hampir semua developer modern langsung menambahkan rule ini di paling atas file CSS mereka, supaya SEMUA elemen otomatis pakai `border-box` (jauh lebih intuitif, "yang kalian tulis itu yang kalian dapat"):
> ```css
> * {
>   box-sizing: border-box;
> }
> ```
> Selector `*` (disebut **universal selector**) menargetkan **SEMUA** elemen di halaman tanpa kecuali. Kita akan pakai rule ini mulai sekarang di kedua project kalian.

## `margin: 0 auto` — Trik Menengahkan Kotak

Satu pola yang akan sering kalian pakai: menengahkan sebuah kotak secara horizontal di dalam induknya:

```css
.container {
  width: 800px;
  margin: 0 auto;  /* atas-bawah: 0, kiri-kanan: auto (browser hitung otomatis biar center) */
}
```

`auto` memberitahu browser: "hitung sendiri margin kiri-kanan supaya kotak ini pas di tengah induknya." Ini pola yang sangat umum untuk membungkus seluruh konten halaman dalam satu "container" yang tidak melebar penuh ke tepi layar di layar besar.

## Latihan Cepat (Project Personal)

**Coba sekarang** di `assets/css/blog.css`:
```css
* {
  box-sizing: border-box;
}

.kartu-hobi {
  width: 300px;
  padding: 16px;
  border: 1px solid #ddd;
  margin: 12px 0;
  background-color: #fafafa;
}
```
Tambahkan `class="kartu-hobi"` ke tiap `<article>` di section "Hobi" `blog-pribadi.html`.

## Terapkan ke Project Kamu

**Coba sekarang** di `assets/css/style.css` project UMKM kalian, tambahkan universal box-sizing DI PALING ATAS file, lalu style container utama:
```css
* {
  box-sizing: border-box;
}

.container {
  width: 900px;
  margin: 0 auto;
  padding: 0 16px;
}

article {
  padding: 16px;
  border: 1px solid #e0d5c8;
  margin-bottom: 16px;
  background-color: #fdfaf6;
}
```
Bungkus konten `<main>` kalian dengan `<div class="container">` (atau tambahkan class `container` langsung ke `<main>` kalau lebih simpel), lalu refresh dan lihat konten sekarang terpusat dengan rapi, tidak melebar penuh ke tepi layar.

### 🧩 Cek Pemahaman

**1. Urutan shorthand `padding: 10px 20px 30px 40px;` artinya...**
- a) Kiri, atas, kanan, bawah
- b) Atas, kanan, bawah, kiri (searah jarum jam)
- c) Semua sisi sama, diulang 4 kali
- d) Acak, tidak ada urutan pasti

**2. Kenapa `box-sizing: border-box` dianggap standar praktik yang baik?**
- a) Membuat halaman loading lebih cepat
- b) Membuat `width` yang ditulis mencakup padding dan border, jadi ukuran akhir sesuai yang ditulis (tidak "melar")
- c) Wajib dipakai supaya CSS valid
- d) Menghilangkan kebutuhan margin

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — Top-Right-Bottom-Left, searah jarum jam mulai dari atas.
2. **b)** — tanpa `border-box`, `width` cuma menghitung content saja, padding dan border MENAMBAH ukuran total di luar `width` yang ditulis, sering bikin layout meleset dari perkiraan.

</details>

> 🎯 **Milestone 4:** Kalian paham 4 lapisan box model, bisa membaca diagramnya di DevTools, dan sudah menerapkan `box-sizing: border-box` + `margin: 0 auto` di kedua project.

---

## ➡️ Lanjut ke Bagian 5

Struktur kotak sudah dipahami. Sekarang saatnya bicara warna — bagaimana CSS merepresentasikan warna, dan bagaimana memilih kombinasi warna yang enak dilihat dan tetap accessible.

**[Lanjut ke Bagian 5: Warna di CSS →](view.html?file=materi/week-03/materi-5.md)**

[← Kembali ke Bagian 3](view.html?file=materi/week-03/materi-3.md) | [Daftar Isi](view.html?file=materi/week-03/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 3, Bagian 4/11</i></p>
