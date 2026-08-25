📍 **Bagian 9 dari 11** — Minggu 10: JavaScript Lanjutan: Array, Object, Render List, Search/Filter & Fetch API/JSON
[← Bagian 8](view.html?file=materi/week-10/materi-8.md) | [Daftar Isi](view.html?file=materi/week-10/materi.md)

---

# LANGKAH 9 — ASYNC/AWAIT (30 menit)

## Menulis Ulang Fetch dengan `async/await`

Bandingkan kode `fetch()` dari Bagian 8 (pakai `.then()`) dengan versi `async/await` — HASILNYA SAMA PERSIS, cuma CARA PENULISANNYA berbeda:

```js
// Cara .then() dari Bagian 8:
fetch("https://jsonplaceholder.typicode.com/users/1")
  .then(function (response) { return response.json(); })
  .then(function (data) { console.log(data); })
  .catch(function (error) { console.error(error); });

// Cara async/await — LEBIH MUDAH DIBACA:
async function ambilData() {
  try {
    const response = await fetch("https://jsonplaceholder.typicode.com/users/1");
    const data = await response.json();
    console.log(data);
  } catch (error) {
    console.error(error);
  }
}

ambilData();
```

Perhatikan `async/await` terlihat SEPERTI kode BIASA yang berjalan berurutan dari atas ke bawah (baris demi baris) — padahal DI BALIK LAYAR, tetap sama-sama asynchronous seperti `.then()`. Ini kenapa `async/await` disukai developer modern: MENULISKAN kode asynchronous TANPA harus "berpikir" dalam rantai `.then().then()` yang panjang.

## Aturan Wajib: `async` dan `await` Selalu Berpasangan

| Kata Kunci | Wajib Ditulis Di Mana |
|------------|---------------------------|
| `async` | Di DEPAN kata `function` — menandai function ini BOLEH memakai `await` di dalamnya |
| `await` | HANYA bisa dipakai DI DALAM function yang sudah ditandai `async` — "tunggu" hasil operasi asynchronous sebelum lanjut ke baris berikutnya |

```js
// ❌ SALAH — await dipakai TANPA async
function contohSalah() {
  const data = await fetch("...");  // ERROR: Syntax Error
}

// ✅ BENAR — await di dalam function async
async function contohBenar() {
  const data = await fetch("...");
}
```

## `try...catch` dengan `async/await`

Perhatikan lagi kode `ambilData()` di atas — `try...catch` (dari **W09 Bagian 10**) dipakai UNTUK MENANGKAP error dari `await`, menggantikan peran `.catch()` di cara `.then()`. Kombinasi `async function` + `try...catch` adalah pola STANDAR untuk mengambil data dengan aman.

## `await` "Menunggu" — Kode Setelahnya BENAR-BENAR Menunggu

```js
async function contoh() {
  console.log("1. Mulai mengambil data...");
  const response = await fetch("https://jsonplaceholder.typicode.com/users/1");
  console.log("2. Data sudah didapat, lanjut proses...");
  const data = await response.json();
  console.log("3. Selesai:", data.name);
}

contoh();
console.log("Baris ini dijalankan SEGERA, TIDAK menunggu function contoh() selesai!");
```

📤 **Output di Console** (perhatikan urutannya — baris terakhir bisa muncul SEBELUM "2." dan "3."!):
```
1. Mulai mengambil data...
Baris ini dijalankan SEGERA, TIDAK menunggu function contoh() selesai!
2. Data sudah didapat, lanjut proses...
3. Selesai: Leanne Graham
```

Ini konsep yang agak membingungkan pertama kali: `await` HANYA "menunggu" DI DALAM function `async` itu sendiri — kode LAIN DI LUAR function (seperti `console.log` terakhir) TETAP berjalan SEGERA, tidak ikut menunggu. Inilah esensi "asynchronous" — program TIDAK "membeku" menunggu satu operasi selesai, ia terus mengerjakan hal lain SEMENTARA menunggu.

## Latihan Cepat (Project Personal)

**Coba sekarang** di Console halaman `blog-pribadi.html`, tulis ulang fetch API kutipan random (Bagian 8) memakai `async/await`:
```js
async function ambilKutipan() {
  try {
    const response = await fetch("https://api.quotable.io/random");
    const data = await response.json();
    console.log(data.content);
  } catch (error) {
    console.error("Gagal mengambil kutipan:", error);
  }
}
ambilKutipan();
```

## Terapkan ke Project Kamu

**Coba sekarang** di `assets/js/main.js`, buat function `async` sederhana yang mengambil data dari API publik apapun (boleh yang sama seperti latihan personal), pastikan `try...catch` menangani kemungkinan error.

### 🧩 Cek Pemahaman

**1. Di mana kata kunci `await` boleh dipakai?**
- a) Di mana saja dalam kode
- b) HANYA di dalam function yang ditandai `async`
- c) Cuma di dalam `if`
- d) Cuma di baris pertama file

**2. Kenapa kode SETELAH pemanggilan function `async` (di LUAR function itu) tetap berjalan SEGERA, tidak ikut menunggu `await` di dalamnya?**
- a) Itu bug JavaScript
- b) `await` cuma "menunda" eksekusi DI DALAM function async itu sendiri; kode di luar function tidak terikat oleh await tersebut, inilah sifat asynchronous
- c) Harus dipaksa dengan kode tambahan
- d) Tidak benar, kode di luar juga ikut menunggu

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `await` HANYA valid di dalam function yang dideklarasikan dengan `async`; memakainya di luar konteks itu akan menyebabkan syntax error.
2. **b)** — sifat dasar JavaScript asynchronous: kode di luar function `async` TIDAK menunggu operasi `await` di dalamnya selesai, program terus berjalan ke baris berikutnya SEGERA, sementara operasi asynchronous berjalan di "latar belakang".

</details>

> 🎯 **Milestone 9:** Kalian bisa menulis kode `fetch()` dengan `async/await` + `try...catch`, dan memahami kenapa urutan eksekusinya bisa terasa "tidak berurutan" pada pandangan pertama.

---

## ➡️ Lanjut ke Bagian 10

Sekarang saatnya menggabungkan SEMUA yang dipelajari minggu ini — mengambil data produk BUKAN dari variabel JavaScript statis, tapi dari FILE JSON terpisah, memakai `fetch()`.

**[Lanjut ke Bagian 10: Mengambil Data Produk dari File JSON →](view.html?file=materi/week-10/materi-10.md)**

[← Kembali ke Bagian 8](view.html?file=materi/week-10/materi-8.md) | [Daftar Isi](view.html?file=materi/week-10/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 10, Bagian 9/11</i></p>
