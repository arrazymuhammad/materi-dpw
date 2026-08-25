📍 **Bagian 2 dari 11** — Minggu 10: JavaScript Lanjutan: Array, Object, Render List, Search/Filter & Fetch API/JSON
[← Bagian 1](view.html?file=materi/week-10/materi.md) | [Daftar Isi](view.html?file=materi/week-10/materi.md)

---

# LANGKAH 2 — ARRAY METHOD LANJUTAN (35 menit)

## `map()`: Mengubah Setiap Item Jadi Sesuatu yang Baru

```js
const dataProduk = [
  { nama: "Kopi Susu Gula Aren", harga: 18000 },
  { nama: "Americano", harga: 15000 },
];

const namaSaja = dataProduk.map(function (produk) {
  return produk.nama;
});

console.log(namaSaja); // ["Kopi Susu Gula Aren", "Americano"]
```

`map()` mengambil array, MENGUBAH setiap item lewat function yang kalian tulis, dan mengembalikan array BARU (array asli TIDAK berubah). Beda dari `forEach` (**W07 Bagian 5**) yang cuma "melakukan sesuatu" untuk tiap item TANPA menghasilkan array baru — `map()` SELALU menghasilkan array baru dengan JUMLAH ITEM YANG SAMA.

## `filter()`: Menyaring Item yang Memenuhi Syarat

```js
const produkMurah = dataProduk.filter(function (produk) {
  return produk.harga < 17000;
});

console.log(produkMurah); // [{ nama: "Americano", harga: 15000 }]
```

`filter()` mengembalikan array baru berisi HANYA item yang function-nya mengembalikan `true` — item lain "disaring keluar". Ini akan JADI FONDASI untuk fitur Filter Kategori dan Search di Bagian 5-6.

## `find()`: Mencari SATU Item Spesifik

```js
const produkDicari = dataProduk.find(function (produk) {
  return produk.nama === "Americano";
});

console.log(produkDicari); // { nama: "Americano", harga: 15000 }
```

Beda dari `filter()` (mengembalikan ARRAY, bisa 0/1/banyak item), `find()` mengembalikan SATU OBJECT saja — item PERTAMA yang cocok (atau `undefined` kalau tidak ada yang cocok). Cocok dipakai saat kalian tahu HARUSNYA cuma ada satu hasil (misalnya mencari produk berdasarkan ID unik).

## Perbandingan Ketiga Method

| Method | Mengembalikan | Kapan Dipakai |
|--------|-------------------|-----------------|
| `map()` | Array baru, JUMLAH SAMA, isi diubah | Mengubah bentuk data (misal ambil nama saja, format ulang harga) |
| `filter()` | Array baru, JUMLAH BISA BEDA, isi TIDAK diubah | Menyaring item yang memenuhi syarat (search, filter kategori) |
| `find()` | SATU object (atau `undefined`) | Mencari item spesifik yang PASTI cuma satu |

## Menggabungkan Method (Method Chaining)

```js
const namaProdukMurah = dataProduk
  .filter(function (produk) { return produk.harga < 17000; })
  .map(function (produk) { return produk.nama; });

console.log(namaProdukMurah); // ["Americano"]
```

**Method chaining**: memanggil method LAIN langsung setelah hasil method sebelumnya (karena `filter()` mengembalikan array, kita bisa langsung panggil `.map()` di belakangnya). Pola ini SANGAT umum di JavaScript modern — "ambil data → saring → ubah bentuk" dalam SATU rangkaian, dibaca dari atas ke bawah.

📤 **Output di Console:**
```
["Americano"]
```

## Latihan Cepat (Project Personal)

**Coba sekarang** di `assets/js/blog.js`, pakai `filter()` dan `map()` pada `dataHobi` dari Bagian 1:
```js
const hobiMenengah = dataHobi.filter(function (hobi) {
  return hobi.level === "Menengah";
});
console.log(hobiMenengah);

const namaHobiSaja = dataHobi.map(function (hobi) {
  return hobi.nama;
});
console.log(namaHobiSaja);
```

## Terapkan ke Project Kamu

**Coba sekarang** di `assets/js/main.js`, praktikkan ketiga method pada `dataProduk` kalian:
```js
const namaSemuaProduk = dataProduk.map(function (p) { return p.nama; });
console.log(namaSemuaProduk);

const produkMurah = dataProduk.filter(function (p) { return p.harga < 20000; });
console.log(`Ada ${produkMurah.length} produk di bawah Rp 20.000`);

const produkPertama = dataProduk.find(function (p) { return p.harga > 15000; });
console.log(produkPertama);
```

### 🧩 Cek Pemahaman

**1. Apa perbedaan utama `map()` dan `filter()`?**
- a) Tidak ada beda
- b) `map()` mengubah SETIAP item (jumlah tetap sama), `filter()` menyaring item (jumlah bisa berkurang)
- c) `filter()` cuma untuk angka, `map()` untuk teks
- d) `map()` lebih cepat dieksekusi

**2. Kapan `find()` lebih tepat dipakai dibanding `filter()`?**
- a) Selalu, `find()` lebih baik dari `filter()`
- b) Saat kalian tahu hasilnya PASTI cuma satu item spesifik, bukan daftar
- c) `find()` cuma bisa dipakai untuk string
- d) Tidak ada beda penggunaan

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `map()` menghasilkan array baru dengan JUMLAH ITEM SAMA (tiap item "diubah bentuknya"); `filter()` menghasilkan array baru yang JUMLAHNYA BISA LEBIH SEDIKIT (item yang tidak memenuhi syarat dibuang).
2. **b)** — `find()` cocok untuk mencari SATU item spesifik (misal berdasarkan ID unik), mengembalikan object tunggal; `filter()` lebih cocok kalau hasilnya bisa berupa banyak item (daftar).

</details>

> 🎯 **Milestone 2:** Kalian bisa memakai `map()`, `filter()`, dan `find()` untuk mengolah array of objects — fondasi teknis untuk render list dan fitur search/filter yang akan dibangun berikutnya.

---

## ➡️ Lanjut ke Bagian 3

Sekarang kita susun data produk usaha kalian secara LEBIH LENGKAP dan terstruktur, siap dipakai untuk render otomatis.

**[Lanjut ke Bagian 3: Data Produk sebagai Array of Objects →](view.html?file=materi/week-10/materi-3.md)**

[← Kembali ke Bagian 1](view.html?file=materi/week-10/materi.md) | [Daftar Isi](view.html?file=materi/week-10/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 10, Bagian 2/11</i></p>
