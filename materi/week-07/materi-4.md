📍 **Bagian 4 dari 11** — Minggu 7: JavaScript Fundamentals, DOM Manipulation & Komponen Interaktif Dasar
[← Bagian 3](view.html?file=materi/week-07/materi-3.md) | [Daftar Isi](view.html?file=materi/week-07/materi.md)

---

# LANGKAH 4 — KONDISI (IF/ELSE) (30 menit)

## `if`: Menjalankan Kode HANYA Kalau Syarat Terpenuhi

```js
let stok = 5;

if (stok > 0) {
  console.log("Produk tersedia");
}
```

📤 **Output di Console:** `Produk tersedia` (karena `stok > 0` bernilai `true`)

Kalau `stok` diubah jadi `0`, TIDAK ADA output apapun — kode di dalam `{ }` cuma jalan kalau kondisinya `true`.

## `if...else`: Dua Kemungkinan

```js
let stok = 0;

if (stok > 0) {
  console.log("Produk tersedia");
} else {
  console.log("Stok habis");
}
```

📤 **Output di Console:** `Stok habis`

## `if...else if...else`: Banyak Kemungkinan

```js
let stok = 3;

if (stok === 0) {
  console.log("Habis");
} else if (stok < 5) {
  console.log("Stok sedikit");
} else {
  console.log("Tersedia");
}
```

📤 **Output di Console:** `Stok sedikit` (karena `stok === 0` false, tapi `stok < 5` true)

⚠️ **Penting:** JavaScript mengecek kondisi SATU PER SATU DARI ATAS, begitu satu kondisi `true`, kode di dalamnya dijalankan dan SISANYA DILEWATI (tidak dicek lagi). Urutan `else if` jadi penting — kondisi lebih spesifik biasanya ditulis lebih dulu.

## Menghubungkan ke Badge Status (W06): Logika di Baliknya

Ingat badge status Tersedia/Stok Sedikit/Habis dari **W06 Bagian 5** — kalian menulisnya MANUAL di HTML. Sekarang kalian tahu LOGIKA yang SEHARUSNYA menentukan badge mana yang muncul:

```js
function tentukanBadge(stok) {
  if (stok === 0) {
    return "Habis";
  } else if (stok < 5) {
    return "Stok Sedikit";
  } else {
    return "Tersedia";
  }
}

console.log(tentukanBadge(0));  // "Habis"
console.log(tentukanBadge(3));  // "Stok Sedikit"
console.log(tentukanBadge(10)); // "Tersedia"
```

(`function` dibahas detail di Bagian 6 — untuk sekarang, fokus ke logika `if/else if/else`-nya.) Ini contoh KONKRET kenapa belajar JS penting: logika yang kalian tulis MANUAL di HTML (badge W06) sebenarnya bisa DIHITUNG OTOMATIS berdasarkan data sungguhan — fondasi untuk nanti saat data datang dari database (W12+).

## Ternary Operator: `if/else` dalam Satu Baris (Bonus)

```js
let stok = 5;
let pesan = stok > 0 ? "Tersedia" : "Habis";
console.log(pesan); // "Tersedia"
```

Format: `kondisi ? nilaiJikaTrue : nilaiJikaFalse`. Berguna untuk kondisi SEDERHANA yang cuma menghasilkan satu nilai — tapi untuk logika lebih kompleks (seperti `tentukanBadge` di atas dengan 3 kemungkinan), `if/else if/else` biasa jauh lebih mudah dibaca. Jangan paksakan ternary untuk logika rumit.

## Latihan Cepat (Project Personal)

**Coba sekarang** di `assets/js/blog.js`:
```js
const jumlahPostingan = 5;

if (jumlahPostingan === 0) {
  console.log("Belum ada postingan");
} else if (jumlahPostingan < 5) {
  console.log("Baru mulai menulis");
} else {
  console.log("Sudah cukup aktif menulis!");
}
```

## Terapkan ke Project Kamu

**Coba sekarang** di `assets/js/main.js`, buat logika penentu status stok seperti contoh `tentukanBadge` di atas, uji dengan beberapa nilai stok berbeda dari produk kalian sendiri.

### 🧩 Cek Pemahaman

**1. Pada `if (a) {...} else if (b) {...} else {...}`, kalau kondisi `a` bernilai `true`, apa yang terjadi pada blok `else if (b)`?**
- a) Tetap dicek dan dijalankan juga
- b) DILEWATI — begitu satu kondisi true dan blok-nya dijalankan, sisanya tidak dicek lagi
- c) Menyebabkan error
- d) Dijalankan sebelum blok `if (a)`

**2. Kapan sebaiknya memakai ternary operator (`kondisi ? a : b`) dibanding `if/else` biasa?**
- a) Selalu, tanpa terkecuali
- b) Untuk kondisi sederhana yang menghasilkan satu nilai; logika kompleks lebih baik pakai if/else biasa
- c) Ternary tidak pernah dianjurkan
- d) Cuma untuk angka, tidak untuk teks

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — JavaScript mengecek kondisi berurutan dari atas, begitu satu terpenuhi (true), blok kodenya dijalankan dan pengecekan kondisi berikutnya (`else if`/`else`) dilewati sepenuhnya.
2. **b)** — ternary cocok untuk kondisi sederhana satu baris; untuk logika dengan banyak kemungkinan (3+ kondisi) atau blok kode panjang, `if/else if/else` jauh lebih mudah dibaca dan di-maintain.

</details>

> 🎯 **Milestone 4:** Kalian bisa menulis logika kondisi bertingkat dan memahami bagaimana ini akan menggantikan badge status manual dari W06 begitu terhubung ke data sungguhan nanti.

---

## ➡️ Lanjut ke Bagian 5

Sekarang kita pelajari cara mengulang tindakan yang sama berkali-kali tanpa menulis kode berulang-ulang — perulangan (loop).

**[Lanjut ke Bagian 5: Perulangan (Loop) →](view.html?file=materi/week-07/materi-5.md)**

[← Kembali ke Bagian 3](view.html?file=materi/week-07/materi-3.md) | [Daftar Isi](view.html?file=materi/week-07/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 7, Bagian 4/11</i></p>
