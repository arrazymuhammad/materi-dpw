📍 **Bagian 5 dari 11** — Minggu 7: JavaScript Fundamentals, DOM Manipulation & Komponen Interaktif Dasar
[← Bagian 4](view.html?file=materi/week-07/materi-4.md) | [Daftar Isi](view.html?file=materi/week-07/materi.md)

---

# LANGKAH 5 — PERULANGAN (LOOP) (30 menit)

## Masalah yang Dipecahkan Loop

Ingat keluhan dari **W05 Bagian 2**: kalau punya 10 produk, kalian harus menulis 10 file/blok HTML hampir identik secara MANUAL. Loop adalah cara PERTAMA kita mulai memecahkan masalah "mengulang sesuatu tanpa menulis ulang" — walau solusi PENUHNYA (render otomatis dari data) baru datang di **W10**, hari ini kita pelajari mekanisme dasarnya.

## `for` Loop: Perulangan dengan Hitungan Pasti

```js
for (let i = 0; i < 5; i++) {
  console.log(`Perulangan ke-${i}`);
}
```

📤 **Output di Console:**
```
Perulangan ke-0
Perulangan ke-1
Perulangan ke-2
Perulangan ke-3
Perulangan ke-4
```

| Bagian `for (...)` | Fungsi |
|-----------------------|--------|
| `let i = 0` | **Inisialisasi** — variabel counter, mulai dari 0 |
| `i < 5` | **Kondisi** — loop TERUS berjalan SELAMA ini `true`, berhenti begitu `false` |
| `i++` | **Increment** — apa yang terjadi ke `i` setiap akhir putaran (`i++` = `i = i + 1`) |

⚠️ **Kesalahan umum: infinite loop.** Kalau kondisi TIDAK PERNAH jadi `false` (misalnya lupa menulis `i++`), loop akan berjalan SELAMANYA dan membuat browser "hang". Kalau ini terjadi, tutup paksa tab browser kalian.

## Perulangan Array dengan `for`

```js
const daftarProduk = ["Kopi Susu Gula Aren", "Americano", "Es Kopi Kenangan"];

for (let i = 0; i < daftarProduk.length; i++) {
  console.log(`Produk ${i + 1}: ${daftarProduk[i]}`);
}
```

📤 **Output di Console:**
```
Produk 1: Kopi Susu Gula Aren
Produk 2: Americano
Produk 3: Es Kopi Kenangan
```

Perhatikan pola `i < daftarProduk.length` — loop berjalan PERSIS sebanyak jumlah item dalam array, tidak peduli array-nya berisi 3 item atau 300 item, kode-nya TETAP SAMA. Inilah kekuatan loop: menulis SEKALI, berlaku untuk berapapun jumlah data.

## `array.forEach()`: Cara Modern yang Lebih Ringkas

```js
const daftarProduk = ["Kopi Susu Gula Aren", "Americano", "Es Kopi Kenangan"];

daftarProduk.forEach(function(produk, index) {
  console.log(`Produk ${index + 1}: ${produk}`);
});
```

📤 **Output di Console:** (sama persis dengan contoh `for` di atas)

`forEach` adalah METHOD khusus array yang otomatis mengulang SETIAP item — kalian tidak perlu menulis `i < array.length` manual lagi, JavaScript mengurusnya sendiri. Untuk semester ini, kalian boleh pakai `for` ATAU `forEach`, keduanya valid — `forEach` sedikit lebih modern dan ringkas untuk kasus "cuma mau proses tiap item array", `for` lebih fleksibel untuk kasus lain (loop mundur, skip item tertentu, dst).

## `while` Loop: Perulangan dengan Kondisi (Bukan Hitungan Pasti)

```js
let stok = 5;

while (stok > 0) {
  console.log(`Sisa stok: ${stok}`);
  stok--; // stok = stok - 1
}
```

📤 **Output di Console:**
```
Sisa stok: 5
Sisa stok: 4
Sisa stok: 3
Sisa stok: 2
Sisa stok: 1
```

`while` cocok kalau kalian TIDAK TAHU pasti berapa kali loop harus berjalan di awal — cuma tahu KAPAN harus berhenti (kondisinya jadi `false`). Untuk semester ini, `for`/`forEach` akan jauh lebih sering kalian pakai dibanding `while` (kebanyakan kasus di web development adalah "proses semua item dalam daftar", cocok `for`/`forEach`).

## Latihan Cepat (Project Personal)

**Coba sekarang** di `assets/js/blog.js`:
```js
const hobiList = ["Fotografi", "Coding", "Badminton"];

hobiList.forEach(function(hobi, index) {
  console.log(`Hobi ${index + 1}: ${hobi}`);
});
```

## Terapkan ke Project Kamu

**Coba sekarang** di `assets/js/main.js`, buat array nama-nama produk kalian, lalu tampilkan semuanya lewat loop:
```js
const daftarProduk = ["Kopi Susu Gula Aren", "Americano", "Es Kopi Kenangan", "Matcha Latte", "Roti Bakar Coklat"];

daftarProduk.forEach(function(produk, index) {
  console.log(`${index + 1}. ${produk}`);
});

console.log(`Total ada ${daftarProduk.length} produk.`);
```

### 🧩 Cek Pemahaman

**1. Apa yang menyebabkan "infinite loop" pada `for` loop?**
- a) Terlalu banyak console.log
- b) Kondisi loop tidak pernah menjadi false (misalnya lupa menulis increment `i++`)
- c) Memakai forEach alih-alih for
- d) Array terlalu panjang

**2. Kelebihan `array.forEach()` dibanding `for` biasa untuk mengulang array adalah...**
- a) forEach lebih cepat dieksekusi
- b) forEach otomatis mengurus pengulangan tiap item, tidak perlu menulis kondisi `i < length` manual
- c) forEach bisa dipakai untuk semua tipe data, for tidak
- d) Tidak ada beda sama sekali

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — kalau kondisi loop tidak pernah jadi `false` (misalnya variabel counter tidak pernah bertambah), loop akan berjalan tanpa henti dan membuat browser hang.
2. **b)** — `forEach` secara otomatis mengulang setiap item array tanpa perlu menulis kondisi dan increment manual, membuat kode lebih ringkas untuk kasus "proses tiap item".

</details>

> 🎯 **Milestone 5:** Kalian bisa menulis loop `for` dan `forEach` untuk mengulang array, dan memahami ini sebagai langkah pertama menuju render otomatis data (W10).

---

## ➡️ Lanjut ke Bagian 6

Sekarang kita pelajari cara membungkus kode supaya bisa dipakai ULANG kapanpun dibutuhkan — function.

**[Lanjut ke Bagian 6: Function →](view.html?file=materi/week-07/materi-6.md)**

[← Kembali ke Bagian 4](view.html?file=materi/week-07/materi-4.md) | [Daftar Isi](view.html?file=materi/week-07/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 7, Bagian 5/11</i></p>
