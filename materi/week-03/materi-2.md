📍 **Bagian 2 dari 11** — Minggu 3: CSS Fundamentals & Visual Hierarchy
[← Bagian 1](view.html?file=materi/week-03/materi.md) | [Daftar Isi](view.html?file=materi/week-03/materi.md)

---

# LANGKAH 2 — SELECTOR DASAR (35 menit)

## Element Selector

Menargetkan **semua** elemen dari satu jenis tag:

```css
p {
  line-height: 1.6;
}
```

Ini men-style **semua** `<p>` di halaman, tanpa terkecuali. Berguna untuk aturan dasar yang berlaku luas, tapi terlalu "kasar" kalau kalian cuma mau men-style SATU paragraf tertentu, bukan semuanya.

## Class Selector — Yang Paling Sering Dipakai

Class dipakai untuk menargetkan sekelompok elemen tertentu (boleh dipakai ulang di banyak elemen):

```html
<p class="highlight">Paragraf ini penting.</p>
<p>Paragraf biasa.</p>
<p class="highlight">Paragraf ini juga penting.</p>
```

```css
.highlight {
  background-color: yellow;
  font-weight: bold;
}
```

Perhatikan tanda **titik** (`.`) di depan nama class saat menulis CSS — itu menandakan "ini class selector". Nama class di HTML (atribut `class="highlight"`) **tidak** pakai titik.

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<p style="background-color:yellow;font-weight:bold;">Paragraf ini penting.</p>
<p>Paragraf biasa.</p>
<p style="background-color:yellow;font-weight:bold;">Paragraf ini juga penting.</p>
</div>

**Satu elemen boleh punya beberapa class sekaligus**, dipisah spasi:

```html
<p class="highlight center">Teks penting DAN rata tengah.</p>
```
```css
.highlight { background-color: yellow; }
.center { text-align: center; }
```

## ID Selector — Sekali Pakai per Halaman

```html
<header id="header-utama">...</header>
```
```css
#header-utama {
  background-color: #6f4e37;
}
```

Tanda pagar (`#`) menandakan ID selector. **Aturan penting: satu `id` cuma boleh dipakai SEKALI per halaman** (beda dengan class yang boleh berulang) — ingat, `id` juga dipakai `<label for>` dan anchor link (`#kontak`), jadi menjaga keunikan `id` sudah jadi kebiasaan sejak W02.

**Kapan pakai `class`, kapan pakai `id`?** Aturan praktis: **selalu pakai `class` untuk styling**, kecuali kalian butuh menargetkan SATU elemen unik yang cuma ada sekali di halaman (misalnya `#header-utama`, `#footer-utama`). Kebanyakan developer modern bahkan menghindari `id` untuk styling sama sekali (memakainya cuma untuk `<label for>` dan anchor link), karena `id` punya specificity sangat tinggi yang bisa bikin masalah nanti (dibahas Bagian 3).

## Descendant Selector — Menargetkan di Dalam Elemen Lain

```css
nav a {
  text-decoration: none;
}
```

Ini men-style **semua `<a>` yang ada DI DALAM `<nav>`** — tapi tidak menyentuh `<a>` di luar `<nav>` (misal di dalam `<footer>`). Sangat berguna untuk membedakan style link nav dari link biasa di konten.

```css
article h3 {
  color: #6f4e37;
}
```

Ini men-style `<h3>` yang ada di dalam `<article>` saja — `<h3>` di luar `<article>` tidak terpengaruh.

## Group Selector — Satu Rule untuk Beberapa Selector

Kalau beberapa selector butuh declaration yang SAMA, gabungkan dengan koma supaya tidak menulis ulang:

```css
h1, h2, h3 {
  font-family: Georgia, serif;
  color: #6f4e37;
}
```

Sama efeknya dengan menulis 3 rule terpisah, tapi jauh lebih ringkas dan mudah di-maintain (ubah 1 tempat, semua ikut berubah).

## Pseudo-Class Dasar: `:hover`

Pseudo-class menargetkan **keadaan** elemen, bukan elemen itu sendiri. Yang paling sering dipakai: `:hover` (saat kursor mouse berada DI ATAS elemen):

```css
a {
  color: blue;
}

a:hover {
  color: darkred;
  text-decoration: underline;
}
```

**Coba sekarang:** buka website apapun, arahkan mouse ke sebuah link tanpa mengklik — perhatikan biasanya warnanya berubah atau muncul garis bawah. Itu `:hover` bekerja. Kita akan pakai ini lebih banyak di Bagian 8.

## Tabel Ringkasan Selector

| Selector | Sintaks | Menargetkan |
|----------|---------|--------------|
| Element | `p` | Semua elemen `<p>` |
| Class | `.nama-class` | Semua elemen dengan `class="nama-class"` |
| ID | `#nama-id` | Elemen dengan `id="nama-id"` (harus unik) |
| Descendant | `nav a` | Semua `<a>` di dalam `<nav>` |
| Group | `h1, h2, h3` | Gabungan beberapa selector sekaligus |
| Pseudo-class | `a:hover` | Elemen `<a>` saat kondisi tertentu (di-hover) |

## Latihan Cepat (Project Personal)

**Coba sekarang** di `assets/css/blog.css` (folder `dpw`):
```css
.highlight {
  background-color: #fff3cd;
  padding: 4px;
}

nav a {
  text-decoration: none;
  color: #333;
}

nav a:hover {
  color: #6f4e37;
}
```
Tambahkan `class="highlight"` ke salah satu paragraf di `blog-pribadi.html`, lalu buka lewat Live Server dan hover di link nav — perhatikan warnanya berubah.

## Terapkan ke Project Kamu

**Coba sekarang** tambahkan ke `assets/css/style.css` project UMKM kalian:
```css
nav a {
  text-decoration: none;
  color: white;
}

nav a:hover {
  text-decoration: underline;
}

.badge {
  background-color: #f1c40f;
  padding: 2px 8px;
  border-radius: 4px;
}
```
Tambahkan `class="badge"` ke salah satu elemen di halaman kalian (misalnya label "Promo" atau "Baru") untuk mengujinya.

### 🧩 Cek Pemahaman

**1. Selector mana yang menargetkan SEMUA elemen `<a>` yang ada di dalam `<nav>` saja?**
- a) `a`
- b) `.nav`
- c) `nav a`
- d) `#nav`

**2. Apa aturan penting soal `id` sebagai selector CSS?**
- a) Boleh dipakai berkali-kali di halaman yang sama
- b) Harus unik, cuma boleh dipakai SEKALI per halaman
- c) Cuma bisa dipakai untuk elemen `<div>`
- d) Tidak bisa dipakai bersama class

<details>
<summary>Lihat Jawaban</summary>

1. **c) `nav a`** — descendant selector, menargetkan `<a>` yang berada di dalam `<nav>` saja, tidak menyentuh `<a>` di tempat lain.
2. **b)** — `id` harus unik per halaman (beda dengan `class` yang boleh dipakai berulang di banyak elemen).

</details>

> 🎯 **Milestone 2:** Kalian sudah bisa membedakan dan memakai element, class, ID, descendant, group, dan pseudo-class selector dengan tepat di kedua project.

---

## ➡️ Lanjut ke Bagian 3

Kadang beberapa rule CSS "bertabrakan" — menargetkan elemen yang sama dengan aturan berbeda. Bagian ini menjelaskan bagaimana browser memutuskan aturan mana yang menang.

**[Lanjut ke Bagian 3: Cascade, Specificity & Inheritance →](view.html?file=materi/week-03/materi-3.md)**

[← Kembali ke Bagian 1](view.html?file=materi/week-03/materi.md) | [Daftar Isi](view.html?file=materi/week-03/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 3, Bagian 2/11</i></p>
