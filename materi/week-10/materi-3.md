📍 **Bagian 3 dari 11** — Minggu 10: JavaScript Lanjutan: Array, Object, Render List, Search/Filter & Fetch API/JSON
[← Bagian 2](view.html?file=materi/week-10/materi-2.md) | [Daftar Isi](view.html?file=materi/week-10/materi.md)

---

# LANGKAH 3 — DATA PRODUK SEBAGAI ARRAY OF OBJECTS (35 menit)

## Merancang Struktur Data yang Lengkap

Ingat skema tabel `produk` dari `PROJECT_BRIEF.md` (**W01**): `id`, `nama`, `kategori`, `harga`, `deskripsi`, `gambar`. Sekarang kita BENAR-BENAR memakainya sebagai struktur data JavaScript:

```js
const dataProduk = [
  {
    id: 1,
    nama: "Kopi Susu Gula Aren",
    kategori: "Kopi Susu",
    harga: 18000,
    deskripsi: "Espresso, susu segar, gula aren asli.",
    gambar: "assets/img/kopi-susu-gula-aren.svg",
  },
  {
    id: 2,
    nama: "Americano",
    kategori: "Kopi Hitam",
    harga: 15000,
    deskripsi: "Espresso murni dengan air panas.",
    gambar: "assets/img/americano.svg",
  },
  {
    id: 3,
    nama: "Es Kopi Kenangan",
    kategori: "Kopi Susu",
    harga: 20000,
    deskripsi: "Signature blend dengan es batu.",
    gambar: "assets/img/es-kopi-kenangan.svg",
  },
  {
    id: 4,
    nama: "Matcha Latte",
    kategori: "Non-Kopi",
    harga: 22000,
    deskripsi: "Bubuk matcha premium dengan susu.",
    gambar: "assets/img/matcha-latte.svg",
  },
  {
    id: 5,
    nama: "Roti Bakar Coklat",
    kategori: "Snack",
    harga: 12000,
    deskripsi: "Roti bakar isi coklat leleh.",
    gambar: "assets/img/roti-bakar-coklat.svg",
  },
];
```

## Kenapa Ada Property `id`

Perhatikan SETIAP produk sekarang punya `id` UNIK — ini praktik STANDAR untuk data terstruktur, karena `nama` produk BISA saja kebetulan sama (dua toko beda bisa jual produk bernama sama), tapi `id` SELALU unik. Nanti begitu data pindah ke database sungguhan (**W12+**), `id` inilah yang akan jadi **primary key** — konsep yang akan kalian pelajari detail nanti, untuk sekarang cukup biasakan SETIAP item data list punya identifier unik.

## Mengecek Data dengan Console

```js
console.log(dataProduk);              // lihat SELURUH array
console.log(dataProduk[0]);           // lihat produk PERTAMA saja
console.log(dataProduk[0].nama);      // lihat property tertentu dari produk pertama
console.log(dataProduk.length);       // hitung JUMLAH produk
```

**Coba sekarang:** buka DevTools Console, ketik `console.table(dataProduk)` (bukan `console.log`) — perhatikan browser menampilkan data dalam bentuk TABEL rapi, jauh lebih mudah dibaca untuk array of objects dibanding `console.log` biasa! Ini trik DevTools yang berguna, khusus untuk data terstruktur seperti ini.

## Latihan Cepat (Project Personal)

**Coba sekarang**, lengkapi `dataHobi` di `assets/js/blog.js` supaya punya struktur selengkap ini (tambahkan `id` dan `deskripsi`):
```js
const dataHobi = [
  { id: 1, nama: "Fotografi", kategori: "Seni", level: "Menengah", deskripsi: "Suka motret pemandangan sekitar Ketapang." },
  { id: 2, nama: "Coding", kategori: "Teknologi", level: "Pemula", deskripsi: "Baru mulai belajar HTML minggu ini." },
  { id: 3, nama: "Badminton", kategori: "Olahraga", level: "Menengah", deskripsi: "Main tiap Minggu pagi." },
];
console.table(dataHobi);
```

## Terapkan ke Project Kamu

**Coba sekarang**, lengkapi `dataProduk` di `assets/js/main.js` kalian dengan struktur LENGKAP (id, nama, kategori, harga, deskripsi, gambar) untuk SEMUA produk usaha kalian (minimal 6-8 produk supaya fitur search/filter/sort nanti terasa manfaatnya). Cek dengan `console.table(dataProduk)`.

### 🧩 Cek Pemahaman

**1. Kenapa setiap produk sebaiknya punya property `id` yang unik, bukan cuma mengandalkan `nama`?**
- a) Supaya kode lebih panjang
- b) `nama` bisa saja kebetulan sama di antara data berbeda; `id` unik menjamin tiap item bisa diidentifikasi dengan pasti
- c) JavaScript mewajibkan property id
- d) Supaya render lebih cepat

**2. Apa kelebihan `console.table()` dibanding `console.log()` untuk menampilkan array of objects?**
- a) Lebih cepat dieksekusi
- b) Menampilkan data dalam format tabel yang rapi, lebih mudah dibaca untuk data terstruktur
- c) console.table() mengubah data aslinya
- d) Tidak ada beda

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `id` unik memastikan setiap item data punya identitas pasti yang tidak bergantung pada kesamaan nilai lain (seperti nama), penting untuk operasi seperti mencari/mengedit/menghapus item spesifik nanti.
2. **b)** — `console.table()` merender array of objects sebagai tabel dengan kolom sesuai property, jauh lebih mudah dipindai dibanding tampilan `console.log()` biasa yang berupa teks bertumpuk.

</details>

> 🎯 **Milestone 3:** Kalian punya data produk LENGKAP dan terstruktur di `assets/js/main.js`, sesuai skema `PROJECT_BRIEF.md`, siap dipakai untuk render otomatis di bagian berikutnya.

---

## ➡️ Lanjut ke Bagian 4

Inilah momen yang ditunggu-tunggu — mengubah data ini jadi tampilan HTML produk SECARA OTOMATIS, tanpa menulis satu blok HTML pun secara manual.

**[Lanjut ke Bagian 4: Render List Otomatis dari Data →](view.html?file=materi/week-10/materi-4.md)**

[← Kembali ke Bagian 2](view.html?file=materi/week-10/materi-2.md) | [Daftar Isi](view.html?file=materi/week-10/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 10, Bagian 3/11</i></p>
