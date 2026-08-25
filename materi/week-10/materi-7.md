📍 **Bagian 7 dari 11** — Minggu 10: JavaScript Lanjutan: Array, Object, Render List, Search/Filter & Fetch API/JSON
[← Bagian 6](view.html?file=materi/week-10/materi-6.md) | [Daftar Isi](view.html?file=materi/week-10/materi.md)

---

# LANGKAH 7 — FITUR SORT HARGA (30 menit)

## HTML: Dropdown Sort

```html
<select id="sort-harga" class="border border-gray-300 dark:border-gray-600 dark:bg-gray-800 rounded-lg p-2">
  <option value="default">Urutkan</option>
  <option value="termurah">Harga: Termurah</option>
  <option value="termahal">Harga: Termahal</option>
</select>
```

## `array.sort()`: Method Bawaan untuk Mengurutkan

```js
const inputSort = document.querySelector("#sort-harga");

inputSort.addEventListener("change", function () {
  const opsiSort = inputSort.value;
  let dataTerurut = [...dataProduk]; // SALIN array, JANGAN ubah data ASLI (lihat penjelasan di bawah)

  if (opsiSort === "termurah") {
    dataTerurut.sort(function (a, b) {
      return a.harga - b.harga; // angka NEGATIF = a duluan, POSITIF = b duluan
    });
  } else if (opsiSort === "termahal") {
    dataTerurut.sort(function (a, b) {
      return b.harga - a.harga; // dibalik dari termurah
    });
  }

  renderProduk(dataTerurut); // pakai LAGI function render yang sama!
});
```

## Memahami Logika `sort()` yang Sering Membingungkan

`sort()` membandingkan DUA item sekaligus (`a` dan `b`) lewat function yang kalian tulis, dan mengharapkan HASIL ANGKA:

| Hasil Function | Artinya |
|-------------------|---------|
| Angka NEGATIF (misal `-1`) | `a` ditempatkan SEBELUM `b` |
| Angka POSITIF (misal `1`) | `b` ditempatkan SEBELUM `a` |
| `0` | Urutan `a` dan `b` TIDAK berubah relatif satu sama lain |

`a.harga - b.harga` otomatis menghasilkan negatif kalau `a` lebih murah (urut naik/termurah dulu), positif kalau `a` lebih mahal. Membalik jadi `b.harga - a.harga` otomatis membalik urutannya (termahal dulu). Ini "trik" matematika sederhana yang SANGAT umum dipakai — jangan coba dihafal logikanya secara rumit, cukup INGAT pola `a - b` = urut naik, `b - a` = urut turun.

## `[...dataProduk]`: Kenapa Kita "Menyalin" Array

Perhatikan `[...dataProduk]` (disebut **spread operator**, ditandai tiga titik `...`) — ini membuat SALINAN BARU dari array, BUKAN memakai `dataProduk` ASLI langsung. Alasannya: `sort()` MENGUBAH array yang dipakainya SECARA LANGSUNG (disebut **mutasi**) — kalau kita `sort()` `dataProduk` ASLI, urutan data SUMBER akan berubah PERMANEN, dan search/filter berikutnya akan memakai urutan yang SUDAH BERUBAH itu (bukan urutan asli lagi). Dengan menyalin dulu, `dataProduk` ASLI tetap AMAN tidak berubah, cuma SALINANNYA yang diurutkan.

⚠️ Ini konsep yang agak halus tapi PENTING — kesalahan umum pemula adalah lupa menyalin dulu, lalu bingung kenapa urutan data "berubah selamanya" padahal cuma ingin menampilkan versi terurut SEKALI saja.

👁️ **Sebelum/Sesudah pilih "Harga: Termurah":**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<p><strong>Sebelum (urutan asli):</strong> Kopi Susu Gula Aren (18rb), Americano (15rb), Es Kopi Kenangan (20rb), Matcha Latte (22rb), Roti Bakar (12rb)</p>
<p><strong>Sesudah "Termurah":</strong> Roti Bakar (12rb), Americano (15rb), Kopi Susu Gula Aren (18rb), Es Kopi Kenangan (20rb), Matcha Latte (22rb)</p>
</div>

## Latihan Cepat (Project Personal)

**Coba sekarang**, tambahkan sort ke `dataHobi` di `blog-pribadi.html` — urutkan berdasarkan `nama` (alfabetis) memakai `localeCompare()`:
```js
dataTerurut.sort(function (a, b) {
  return a.nama.localeCompare(b.nama);
});
```

## Terapkan ke Project Kamu

**Coba sekarang**, tambahkan dropdown sort harga (Termurah/Termahal) ke `katalog.html` project UMKM kalian, memakai pola lengkap di atas — pastikan `dataProduk` ASLI tidak ikut berubah urutannya setelah sort dipakai (cek dengan `console.log(dataProduk)` sebelum dan sesudah).

### 🧩 Cek Pemahaman

**1. Function `(a, b) => a.harga - b.harga` di dalam `sort()` menghasilkan urutan...**
- a) Harga termahal dulu
- b) Harga termurah dulu (urut naik)
- c) Urutan acak
- d) Urutan alfabetis

**2. Kenapa `[...dataProduk]` (spread operator) dipakai SEBELUM memanggil `sort()`?**
- a) Supaya kode lebih pendek
- b) `sort()` mengubah array aslinya secara langsung (mutasi); menyalin dulu mencegah `dataProduk` asli ikut berubah urutannya secara permanen
- c) Spread operator wajib dipakai sebelum method apapun
- d) Supaya sort lebih cepat

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `a.harga - b.harga` menghasilkan nilai negatif kalau `a` lebih murah dari `b`, yang berarti `a` ditempatkan lebih dulu — hasilnya urutan naik dari termurah ke termahal.
2. **b)** — `sort()` memutasi (mengubah langsung) array yang dipanggilnya; menyalin array dulu dengan `[...dataProduk]` memastikan data sumber asli tetap utuh, hanya salinannya yang diurutkan untuk ditampilkan.

</details>

> 🎯 **Milestone 7:** Katalog project UMKM kalian sekarang lengkap dengan search, filter kategori, DAN sort harga — semuanya memakai SATU function render yang sama secara efisien.

---

## ➡️ Lanjut ke Bagian 8

Sejauh ini data produk kalian masih "hidup" di dalam file JavaScript itu sendiri. Sekarang kita kenalan dengan cara mengambil data dari LUAR — Fetch API dan format JSON.

**[Lanjut ke Bagian 8: Kenalan Fetch API & JSON →](view.html?file=materi/week-10/materi-8.md)**

[← Kembali ke Bagian 6](view.html?file=materi/week-10/materi-6.md) | [Daftar Isi](view.html?file=materi/week-10/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 10, Bagian 7/11</i></p>
