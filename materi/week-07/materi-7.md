📍 **Bagian 7 dari 11** — Minggu 7: JavaScript Fundamentals, DOM Manipulation & Komponen Interaktif Dasar
[← Bagian 6](view.html?file=materi/week-07/materi-6.md) | [Daftar Isi](view.html?file=materi/week-07/materi.md)

---

# LANGKAH 7 — DOM SELECTION (30 menit)

## Apa itu DOM (Recap dari W01)

Ingat dari **W01 Bagian 4** — begitu HTML dikirim ke browser, browser membangun **DOM Tree** (Document Object Model): representasi HTML kalian sebagai struktur yang bisa "disentuh" dan diubah lewat kode. JavaScript berinteraksi dengan halaman LEWAT DOM ini, bukan langsung mengedit file HTML.

## `document.querySelector()`: Cara Modern Memilih Elemen

```html
<h1 id="judul">Selamat Datang</h1>
<p class="deskripsi">Ini deskripsi produk.</p>
<button class="tombol-beli">Beli Sekarang</button>
```

```js
const judul = document.querySelector("#judul");         // pilih pakai ID, tanda # (sama seperti CSS!)
const deskripsi = document.querySelector(".deskripsi");  // pilih pakai class, tanda . (sama seperti CSS!)
const tombol = document.querySelector(".tombol-beli");   // ambil elemen PERTAMA yang cocok
```

**Kabar baik:** sintaks di dalam `querySelector()` PERSIS sama dengan selector CSS yang sudah kalian kuasai sejak **W03 Bagian 2** — `#id`, `.class`, bahkan `nav a` (descendant selector) semuanya berfungsi sama persis. Kalian sudah tahu 80% dari yang dibutuhkan!

```js
const linkNav = document.querySelector("nav a");     // elemen <a> PERTAMA di dalam <nav>
const inputEmail = document.querySelector("input[type='email']"); // pilih berdasarkan atribut
```

## `document.querySelectorAll()`: Memilih SEMUA Elemen yang Cocok

```js
const semuaTombol = document.querySelectorAll(".tombol-beli");
console.log(semuaTombol.length); // jumlah tombol dengan class itu di halaman

semuaTombol.forEach(function(tombol) {
  console.log(tombol);
});
```

`querySelectorAll()` mengembalikan DAFTAR (mirip array) berisi SEMUA elemen yang cocok — bisa diulang dengan `forEach` (ingat Bagian 5!) untuk memproses satu-satu.

## `document.getElementById()`: Cara Lama (Masih Sering Ditemui)

```js
const judul = document.getElementById("judul"); // TANPA tanda # di dalam kurung, beda dari querySelector!
```

Kalian mungkin menemukan cara ini di kode/tutorial lama — masih valid dan bekerja, tapi `querySelector` lebih FLEKSIBEL (bisa pakai selector CSS apapun, tidak cuma ID). Semester ini kita FOKUS pakai `querySelector`/`querySelectorAll` sebagai standar.

## Menyimpan Hasil Seleksi ke Variabel: Kebiasaan Wajib

```js
// ❌ Kurang efisien — memilih ulang setiap kali dibutuhkan
document.querySelector("#judul").style.color = "red";
document.querySelector("#judul").textContent = "Judul Baru";

// ✅ Lebih baik — pilih SEKALI, simpan, pakai berkali-kali
const judul = document.querySelector("#judul");
judul.style.color = "red";
judul.textContent = "Judul Baru";
```

Memilih ulang elemen yang SAMA berkali-kali membuang kerja komputer (browser harus mencari lagi ke seluruh DOM tiap kali) — biasakan simpan hasil `querySelector` ke variabel di ATAS kode, baru manipulasi variabelnya.

## Apa yang Terjadi Kalau Elemen Tidak Ditemukan?

```js
const tidakAda = document.querySelector("#elemen-yang-tidak-ada");
console.log(tidakAda); // null
```

`querySelector` mengembalikan `null` (ingat tipe data ini dari Bagian 2!) kalau tidak menemukan elemen yang cocok. Ini kenapa `<script>` HARUS diletakkan sebelum `</body>` (Bagian 1) — kalau JavaScript dijalankan SEBELUM elemen HTML dimuat, hasilnya `null`, dan mencoba memanipulasi `null` akan menyebabkan ERROR.

## Latihan Cepat (Project Personal)

**Coba sekarang** di `assets/js/blog.js`:
```js
const judulBlog = document.querySelector("h1");
console.log(judulBlog);

const semuaSection = document.querySelectorAll("section");
console.log(`Ada ${semuaSection.length} section di halaman ini.`);
```

## Terapkan ke Project Kamu

**Coba sekarang** di `assets/js/main.js`, pilih beberapa elemen penting dari `index.html` kalian:
```js
const heading = document.querySelector("h1");
const semuaArticle = document.querySelectorAll("article");
const tombolCTA = document.querySelector(".tombol");

console.log(heading);
console.log(`Ada ${semuaArticle.length} produk ditampilkan di halaman ini.`);
console.log(tombolCTA);
```

### 🧩 Cek Pemahaman

**1. Kenapa sintaks `document.querySelector(".deskripsi")` terasa familiar buat kalian?**
- a) Kebetulan saja
- b) Sintaksnya persis sama dengan CSS selector yang sudah dipelajari sejak W03
- c) Semua bahasa pemrograman punya sintaks sama
- d) Itu sintaks HTML, bukan JavaScript

**2. Apa yang dikembalikan `querySelector()` kalau elemen yang dicari tidak ditemukan di halaman?**
- a) Error langsung
- b) `null`
- c) String kosong `""`
- d) Angka `0`

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `querySelector` menerima selector dengan format PERSIS sama seperti CSS (`#id`, `.class`, `nav a`, dst) — pengetahuan CSS selector dari W03 langsung terpakai lagi di sini.
2. **b) `null`** — sesuai tipe data yang dibahas Bagian 2, `null` menandakan "sengaja kosong/tidak ditemukan", berbeda dari error.

</details>

> 🎯 **Milestone 7:** Kalian bisa memilih elemen tunggal dan banyak elemen dari DOM memakai `querySelector`/`querySelectorAll`, dan paham kenapa hasilnya perlu disimpan ke variabel.

---

## ➡️ Lanjut ke Bagian 8

Elemen sudah bisa dipilih. Sekarang saatnya benar-benar MENGUBAHNYA — teks, style, dan class lewat JavaScript.

**[Lanjut ke Bagian 8: DOM Manipulation →](view.html?file=materi/week-07/materi-8.md)**

[← Kembali ke Bagian 6](view.html?file=materi/week-07/materi-6.md) | [Daftar Isi](view.html?file=materi/week-07/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 7, Bagian 7/11</i></p>
