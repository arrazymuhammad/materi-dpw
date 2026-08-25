# MATERI KULIAH: MINGGU 10 - JAVASCRIPT LANJUTAN: ARRAY, OBJECT, RENDER LIST, SEARCH/FILTER & FETCH API/JSON

**Mata Kuliah:** IFK1317 - Desain dan Pemrograman Web 1
**Program Studi:** Teknologi Informasi
**Institusi:** Politeknik Negeri Ketapang (POLITAP)
**Minggu ke-10 dari 16 | Durasi: 6 jam (360 menit)**

---

📍 **Bagian 1 dari 11** — Minggu ini dipecah jadi 11 bagian berurutan. Ikuti dari Bagian 1, jangan loncat.

**Daftar Isi Minggu 10:**

| Bagian | Isi | Durasi |
|--------|-----|--------|
| 1 (halaman ini) | Recap Array & Object + Rencana | 20 menit |
| [2](view.html?file=materi/week-10/materi-2.md) | Array Method Lanjutan | 35 menit |
| [3](view.html?file=materi/week-10/materi-3.md) | Data Produk sebagai Array of Objects | 35 menit |
| [4](view.html?file=materi/week-10/materi-4.md) | Render List Otomatis dari Data | 40 menit |
| [5](view.html?file=materi/week-10/materi-5.md) | Fitur Search | 35 menit |
| [6](view.html?file=materi/week-10/materi-6.md) | Fitur Filter Kategori | 35 menit |
| [7](view.html?file=materi/week-10/materi-7.md) | Fitur Sort Harga | 30 menit |
| [8](view.html?file=materi/week-10/materi-8.md) | Kenalan Fetch API & JSON | 35 menit |
| [9](view.html?file=materi/week-10/materi-9.md) | async/await | 30 menit |
| [10](view.html?file=materi/week-10/materi-10.md) | Mengambil Data Produk dari File JSON | 30 menit |
| [11](view.html?file=materi/week-10/materi-11.md) | Penutup: Ringkasan, Diskusi, Quiz, Tugas | 35 menit |

---

## Cara Membaca Modul Ini (Recap)

Sama seperti minggu-minggu sebelumnya: baca sedikit → coba sendiri → lanjut. Pola **Latihan Cepat (Project Personal) → Terapkan ke Project Kamu (Project UMKM)** tetap berlanjut.

## Minggu yang Ditunggu-Tunggu: Akhir dari "Copy-Paste Manual"

Ingat KELUHAN yang terus muncul sejak **W05 Bagian 2**: "kalau punya 10 produk, harus bikin 10 blok HTML hampir identik secara manual"? Minggu ini masalah itu AKHIRNYA terpecahkan — bukan dengan PHP+database (itu masih menunggu W11-W13), tapi dengan JavaScript: **render list otomatis** dari data array, ditambah fitur search/filter/sort yang membuat katalog kalian terasa seperti aplikasi e-commerce sungguhan.

Minggu ini juga JADI JEMBATAN menuju blok PHP: `fetch()` dan JSON adalah cara STANDAR aplikasi web modern bertukar data — konsep yang SAMA akan kalian temui lagi (dengan bentuk berbeda) saat PHP mengirim data dari database ke browser mulai W13.

> 🖼️ **Progress Proyek Referensi Minggu Ini** — Katalog "Kedai Kopi Nusantara" sekarang di-render OTOMATIS dari data JSON, lengkap dengan search box, filter kategori, dan sort harga yang BENAR-BENAR berfungsi.
>
> ![Screenshot halaman Katalog Kedai Kopi Nusantara dengan search box, dropdown filter kategori, dan tombol sort harga, produk ter-render otomatis dari data](placeholder-w10-katalog-dinamis.png)

## Learning Outcomes

Setelah mengikuti perkuliahan minggu ini, mahasiswa mampu:
1. Memakai array method lanjutan (`map`, `filter`, `find`)
2. Merepresentasikan data produk sebagai array of objects
3. Me-render list HTML secara otomatis dari data JavaScript
4. Membangun fitur search, filter, dan sort yang berfungsi
5. Memakai `fetch()` dan `async/await` untuk mengambil data JSON

---

# LANGKAH 1 — RECAP ARRAY & OBJECT + RENCANA (20 menit)

## Recap Cepat dari W07

```js
// Array — daftar berurutan
const daftarProduk = ["Kopi Susu Gula Aren", "Americano", "Es Kopi Kenangan"];

// Object — pasangan nama-nilai
const produk = { nama: "Kopi Susu Gula Aren", harga: 18000, kategori: "Kopi Susu" };
```

**Coba sekarang:** buka `assets/js/main.js` project UMKM kalian, cari kembali contoh array dan object yang kalian tulis di **W07 Bagian 2** — pastikan masih ingat cara membacanya.

## Rencana Besar Minggu Ini

Kita akan MENGGABUNGKAN array dan object jadi struktur yang JAUH lebih berguna: **array BERISI object** — persis seperti bagaimana data SUNGGUHAN nanti datang dari database (W12+):

```js
const dataProduk = [
  { nama: "Kopi Susu Gula Aren", harga: 18000, kategori: "Kopi Susu" },
  { nama: "Americano", harga: 15000, kategori: "Kopi Hitam" },
  { nama: "Es Kopi Kenangan", harga: 20000, kategori: "Kopi Susu" },
];
```

Ini SATU variabel yang menyimpan SEMUA produk kalian — bandingkan dengan cara lama (menulis tiap produk sebagai blok HTML terpisah manual). Dari SATU array ini, kita akan: (1) me-render tampilannya otomatis, (2) mencari produk lewat search, (3) menyaring lewat kategori, (4) mengurutkan lewat harga — SEMUA dari SATU sumber data yang sama.

## Latihan Cepat (Project Personal)

**Coba sekarang** di `assets/js/blog.js`, buat array of objects untuk daftar hobi kalian:
```js
const dataHobi = [
  { nama: "Fotografi", kategori: "Seni", level: "Menengah" },
  { nama: "Coding", kategori: "Teknologi", level: "Pemula" },
  { nama: "Badminton", kategori: "Olahraga", level: "Menengah" },
];
console.log(dataHobi);
```

## Terapkan ke Project Kamu

**Coba sekarang** di `assets/js/main.js`, buat array of objects berisi SEMUA produk usaha kalian (minimal 5), dengan property `nama`, `harga`, `kategori`:
```js
const dataProduk = [
  { nama: "...", harga: 0, kategori: "..." },
  // ...
];
console.log(dataProduk);
console.log(`Total produk: ${dataProduk.length}`);
```

### 🧩 Cek Pemahaman

**1. Apa struktur data yang akan dipakai untuk menyimpan SEMUA produk minggu ini?**
- a) String panjang dipisah koma
- b) Array yang berisi banyak object, tiap object mewakili satu produk
- c) Banyak variabel terpisah untuk tiap produk
- d) HTML yang ditulis manual

**2. Kenapa struktur "array of objects" dianggap mendekati bagaimana data akan datang dari database nanti (W12+)?**
- a) Kebetulan saja
- b) Database menyimpan data dalam baris-baris (mirip object) yang jumlahnya banyak (mirip array) — strukturnya konseptual serupa
- c) Tidak ada hubungannya sama sekali
- d) Database tidak memakai struktur seperti itu

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — array of objects: satu array menampung banyak object, tiap object punya property (nama, harga, kategori) mewakili satu produk.
2. **b)** — satu baris tabel database mirip satu object (kolom = property), banyak baris mirip array — mempelajari pola ini sekarang mempersiapkan kalian memahami data dari database nanti.

</details>

> 🎯 **Milestone 1:** Kalian punya array of objects berisi SEMUA data produk usaha kalian di `assets/js/main.js`, siap dipakai di bagian-bagian selanjutnya.

---

## ➡️ Lanjut ke Bagian 2

Sebelum me-render data ini, mari kuasai dulu array method yang akan sering dipakai untuk mengolahnya.

**[Lanjut ke Bagian 2: Array Method Lanjutan →](view.html?file=materi/week-10/materi-2.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 10, Bagian 1/11</i></p>
