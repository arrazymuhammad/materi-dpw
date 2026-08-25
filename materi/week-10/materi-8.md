📍 **Bagian 8 dari 11** — Minggu 10: JavaScript Lanjutan: Array, Object, Render List, Search/Filter & Fetch API/JSON
[← Bagian 7](view.html?file=materi/week-10/materi-7.md) | [Daftar Isi](view.html?file=materi/week-10/materi.md)

---

# LANGKAH 8 — KENALAN FETCH API & JSON (35 menit)

## Apa itu JSON

**JSON** (JavaScript Object Notation) adalah FORMAT TEKS standar untuk bertukar data di web — terlihat SANGAT mirip object JavaScript, tapi sebenarnya format teks UNIVERSAL yang dipahami HAMPIR SEMUA bahasa pemrograman (PHP, Python, Java, dst), bukan cuma JavaScript.

```json
{
  "nama": "Kopi Susu Gula Aren",
  "harga": 18000,
  "kategori": "Kopi Susu"
}
```

**Perbedaan halus JSON vs object JavaScript:**

| JSON | Object JavaScript |
|------|----------------------|
| Nama property HARUS pakai tanda kutip ganda `"nama"` | Boleh tanpa tanda kutip: `nama` |
| Cuma format TEKS (string), tidak "hidup" sampai di-parse | Struktur data yang bisa langsung dipakai |
| Tidak bisa berisi function | Bisa berisi function |

**Kenapa JSON penting sekali di web development?** Karena ini "bahasa universal" pertukaran data — PHP mengambil data dari database, mengubahnya jadi JSON, mengirimnya ke browser; JavaScript di browser MENERIMA JSON itu dan mengubahnya (parse) jadi object JavaScript yang bisa dipakai. Ini PERSIS alur yang akan kalian bangun nanti di **W13** (PHP mengirim data produk dari MySQL sebagai JSON).

## Mengubah JSON ↔ Object JavaScript

```js
const objekJS = { nama: "Kopi Susu", harga: 18000 };

// Object JS → teks JSON (untuk DIKIRIM ke tempat lain)
const teksJSON = JSON.stringify(objekJS);
console.log(teksJSON); // '{"nama":"Kopi Susu","harga":18000}' — perhatikan ini STRING, bukan object lagi!

// Teks JSON → Object JS (untuk DIPAKAI di kode)
const objekLagi = JSON.parse(teksJSON);
console.log(objekLagi.nama); // "Kopi Susu" — sekarang bisa diakses seperti object biasa
```

`JSON.stringify()` dan `JSON.parse()` adalah PASANGAN kebalikan — `stringify` mengubah data JADI teks (untuk dikirim/disimpan), `parse` mengubah teks KEMBALI jadi data yang bisa dipakai.

## Apa itu Fetch API

`fetch()` adalah cara JavaScript MENGAMBIL data dari alamat (URL) LUAR — bisa dari server sendiri (file lokal, atau nanti PHP), atau dari internet (API publik). Ini teknologi DI BALIK "website interaktif tanpa reload" yang kita bahas konsepnya sejak **W01 Bagian 3**.

```js
fetch("https://jsonplaceholder.typicode.com/users/1")
  .then(function (response) {
    return response.json(); // ubah response jadi object JS (otomatis JSON.parse di baliknya)
  })
  .then(function (data) {
    console.log(data); // data user dari internet!
    console.log(data.name);
  })
  .catch(function (error) {
    console.error("Gagal mengambil data:", error);
  });
```

**Coba sekarang:** salin kode di atas ke Console DevTools (di halaman manapun), jalankan — perhatikan data SUNGGUHAN dari internet muncul di Console kalian, tanpa reload halaman sama sekali.

## Membedah Pola `.then().then().catch()`

`fetch()` bekerja secara **asynchronous** (tidak langsung selesai seketika — perlu waktu untuk request pergi-pulang ke server) — `.then()` adalah cara "menunggu" hasil TANPA menghentikan seluruh program (browser tetap bisa melakukan hal lain SEMENTARA menunggu). `.catch()` menangkap error kalau request GAGAL (misalnya tidak ada koneksi internet) — mirip `try...catch` dari **W09 Bagian 10**, tapi khusus untuk operasi asynchronous.

⚠️ **`fetch()` TIDAK BISA dites langsung dengan `file:///`** — ingat dari **W01 Bagian 8**, harus lewat `http://localhost/` (Laragon) supaya berfungsi dengan benar, terutama saat kita mengambil file LOKAL di Bagian 10.

## Latihan Cepat (Project Personal)

**Coba sekarang** di Console (halaman `blog-pribadi.html` kalian), coba `fetch()` API publik gratis untuk kutipan random:
```js
fetch("https://api.quotable.io/random")
  .then(function (response) { return response.json(); })
  .then(function (data) { console.log(data.content); })
  .catch(function (error) { console.error(error); });
```

## Terapkan ke Project Kamu

**Coba sekarang**, praktikkan `JSON.stringify()` dan `JSON.parse()` di `assets/js/main.js` kalian:
```js
const satuProduk = dataProduk[0];
const jsonProduk = JSON.stringify(satuProduk);
console.log(jsonProduk);

const produkKembali = JSON.parse(jsonProduk);
console.log(produkKembali.nama);
```

### 🧩 Cek Pemahaman

**1. Apa perbedaan utama JSON dengan object JavaScript biasa?**
- a) Tidak ada beda sama sekali
- b) JSON adalah format TEKS (string) universal yang dipahami banyak bahasa pemrograman, dengan aturan penulisan lebih ketat (nama property wajib pakai tanda kutip)
- c) JSON cuma bisa dipakai di JavaScript
- d) Object JavaScript tidak bisa diubah jadi JSON

**2. Kenapa `fetch()` disebut bekerja secara "asynchronous"?**
- a) Selalu gagal
- b) Request butuh waktu (pergi-pulang ke server), `.then()` menangani hasil TANPA menghentikan seluruh program menunggu
- c) Cuma bisa dipakai sekali
- d) Tidak berhubungan dengan internet

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — JSON adalah format teks yang bisa dipahami banyak bahasa pemrograman berbeda (bukan cuma JavaScript), dengan sintaks lebih ketat (misal wajib tanda kutip ganda pada nama property) dibanding object JavaScript.
2. **b)** — karena mengambil data lewat jaringan butuh waktu yang tidak instan, `fetch()` tidak "membekukan" program menunggu; `.then()` menjalankan kode LANJUTAN begitu hasilnya SUDAH datang, sementara program lain tetap bisa berjalan.

</details>

> 🎯 **Milestone 8:** Kalian paham apa itu JSON, bisa mengubahnya bolak-balik dengan object JavaScript, dan sudah membuktikan `fetch()` bekerja mengambil data dari internet.

---

## ➡️ Lanjut ke Bagian 9

Pola `.then().then()` kadang terasa ribet dibaca. Sekarang kita kenalan dengan cara PENULISAN yang lebih modern dan mudah dibaca — `async/await`.

**[Lanjut ke Bagian 9: async/await →](view.html?file=materi/week-10/materi-9.md)**

[← Kembali ke Bagian 7](view.html?file=materi/week-10/materi-7.md) | [Daftar Isi](view.html?file=materi/week-10/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 10, Bagian 8/11</i></p>
