📍 **Bagian 3 dari 11** — Minggu 3: CSS Fundamentals & Visual Hierarchy
[← Bagian 2](view.html?file=materi/week-03/materi-2.md) | [Daftar Isi](view.html?file=materi/week-03/materi.md)

---

# LANGKAH 3 — CASCADE, SPECIFICITY & INHERITANCE (30 menit)

## Kenapa Namanya "Cascading" Style Sheets?

**Cascade** artinya "air terjun" — CSS mengalir dari atas ke bawah, dan kalau ada beberapa rule yang menargetkan elemen yang sama, browser punya aturan pasti untuk memutuskan mana yang menang. Memahami cascade adalah kunci untuk berhenti bertanya-tanya "kenapa warna ini tidak berubah padahal sudah saya tulis CSS-nya?!" — jawabannya hampir selalu ada di 3 konsep ini: **urutan, specificity, dan `!important`**.

## Aturan 1: Urutan Penulisan (Kalau Specificity Sama)

Kalau dua rule punya specificity yang **sama persis**, yang ditulis **paling akhir** yang menang:

```css
p {
  color: blue;
}

p {
  color: red;
}
```

**👁️ Hasil di Browser:** teks jadi **merah** (rule kedua menang karena ditulis belakangan) — <span style="color:red;">seperti teks ini</span>, bukan <span style="color:blue;">seperti ini</span>.

## Aturan 2: Specificity (Kalau Selector Berbeda)

Kalau selector-nya BEDA, browser menghitung "skor specificity" — selector yang lebih spesifik menang, **tidak peduli urutan penulisan**:

| Jenis Selector | Skor Specificity | Contoh |
|-----------------|---------------------|--------|
| Inline style | 1000 (tertinggi) | `style="color: red;"` |
| ID | 100 | `#judul` |
| Class, pseudo-class | 10 | `.highlight`, `:hover` |
| Element | 1 (terendah) | `p`, `h1` |

```css
p {
  color: blue;    /* skor: 1 */
}

.highlight {
  color: red;     /* skor: 10 — LEBIH SPESIFIK, ini yang menang */
}
```

```html
<p class="highlight">Teks ini akan merah, walau rule "p { color: blue }" ditulis lebih dulu — karena class lebih spesifik dari element.</p>
```

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<p style="color:red;">Teks ini merah karena selector class (skor 10) mengalahkan selector element (skor 1), meski rule element ditulis lebih dulu di file CSS.</p>
</div>

**Kombinasi selector menjumlahkan skornya.** Contoh: `nav a.active` = 1 (element `a`) + 1 (element `nav`) + 10 (class `.active`) = skor 12, lebih tinggi dari `.active` saja (skor 10).

## Aturan 3: `!important` — Darurat Saja, Jangan Dibiasakan

```css
p {
  color: blue !important;
}
```

`!important` memaksa satu declaration **selalu menang**, mengalahkan specificity setinggi apapun (kecuali ada `!important` lain yang skornya lebih tinggi lagi). **Ini godaan besar untuk pemula** ("aduh susah, tinggal tambah `!important` aja beres") — tapi ini **anti-pattern** yang harus dihindari:

⚠️ **Kenapa `!important` berbahaya:** begitu satu proyek punya banyak `!important`, cascade jadi tidak bisa diprediksi lagi — kalian akan butuh `!important` LAGI untuk mengalahkan `!important` sebelumnya, jadi lingkaran setan. Developer profesional nyaris tidak pernah memakainya kecuali kondisi sangat khusus (misalnya menimpa CSS dari library pihak ketiga yang tidak bisa diedit langsung). Kalau kalian merasa butuh `!important`, itu biasanya tanda selector kalian kurang spesifik atau struktur CSS-nya perlu dirapikan — bukan tanda untuk "menembak" masalahnya dengan paksa.

## Inheritance (Pewarisan)

Beberapa property CSS **otomatis diwariskan** ke elemen anak tanpa perlu ditulis ulang — terutama property yang berkaitan dengan teks:

```css
body {
  font-family: Arial, sans-serif;
  color: #333;
}
```

Dengan rule ini di `body`, **semua** elemen di dalam `<body>` (termasuk `<p>`, `<h1>`, `<li>`, dst) otomatis memakai `font-family` dan `color` yang sama — **tanpa perlu ditulis satu-satu**. Ini kenapa developer sering menulis rule dasar di `body` sebagai "default" yang mengalir ke seluruh halaman.

**Property yang DIWARISI** (biasanya terkait teks): `color`, `font-family`, `font-size`, `line-height`, `text-align`.

**Property yang TIDAK diwariskan** (biasanya terkait "kotak"): `margin`, `padding`, `border`, `background-color`, `width`, `height` — masing-masing elemen harus diatur sendiri, tidak otomatis turun dari induknya. Ini akan lebih masuk akal begitu kita bahas Box Model di Bagian 4.

**Coba sekarang:** buka DevTools tab **Elements**, klik elemen apa saja, lihat panel **Computed** (biasanya di sisi kanan, sebelah Styles) — kalian bisa melihat SEMUA property final elemen itu, termasuk mana yang datang dari inheritance (biasanya ditandai "inherited from...").

## Latihan Cepat (Project Personal)

**Coba sekarang** di `assets/css/blog.css`, tambahkan 2 rule yang sengaja "bertabrakan" untuk membuktikan specificity:
```css
h2 {
  color: gray;
}

.judul-section {
  color: #6f4e37;
}
```
Tambahkan `class="judul-section"` ke salah satu `<h2>` di `blog-pribadi.html` — buktikan warnanya jadi coklat (class menang atas element), sementara `<h2>` lain yang TIDAK punya class itu tetap abu-abu.

## Terapkan ke Project Kamu

**Coba sekarang**, di `assets/css/style.css` project UMKM kalian, tambahkan rule dasar di `body` supaya seluruh halaman mewarisi font dan warna teks default:
```css
body {
  font-family: 'Segoe UI', Arial, sans-serif;
  color: #2d2d2d;
  line-height: 1.6;
}
```
Refresh halaman, perhatikan SEMUA teks (paragraf, heading, list) otomatis ikut berubah font-nya — itu inheritance bekerja, kalian tidak perlu menulis `font-family` di setiap elemen satu-satu.

### 🧩 Cek Pemahaman

**1. Kalau ada `p { color: blue; }` dan `.highlight { color: red; }`, lalu sebuah `<p class="highlight">` — warna apa yang tampil?**
- a) Biru, karena element selector ditulis duluan
- b) Merah, karena class (skor 10) lebih spesifik dari element (skor 1)
- c) Ungu, campuran keduanya
- d) Tidak ada warna karena bentrok

**2. Kenapa `!important` sebaiknya dihindari kecuali darurat?**
- a) Browser lama tidak mendukungnya
- b) Bikin cascade tidak bisa diprediksi — butuh `!important` lagi untuk menimpanya nanti
- c) Cuma bisa dipakai sekali per file CSS
- d) Membuat halaman loading lebih lambat

<details>
<summary>Lihat Jawaban</summary>

1. **b) Merah** — class selector (skor 10) mengalahkan element selector (skor 1), meski element ditulis lebih dulu.
2. **b)** — begitu banyak `!important` menumpuk, cascade jadi susah diprediksi, developer terpaksa pakai `!important` lagi untuk menimpa yang sebelumnya, jadi lingkaran setan.

</details>

> 🎯 **Milestone 3:** Kalian paham kenapa suatu CSS "tidak jalan" saat ada rule lain yang menang duluan, dan tahu cara membaca panel Computed di DevTools untuk debug masalah ini.

---

## ➡️ Lanjut ke Bagian 4

Sekarang kita bahas konsep paling fundamental dalam CSS untuk mengatur ukuran dan jarak elemen: Box Model.

**[Lanjut ke Bagian 4: Box Model →](view.html?file=materi/week-03/materi-4.md)**

[← Kembali ke Bagian 2](view.html?file=materi/week-03/materi-2.md) | [Daftar Isi](view.html?file=materi/week-03/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 3, Bagian 3/11</i></p>
