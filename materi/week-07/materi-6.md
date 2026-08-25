📍 **Bagian 6 dari 11** — Minggu 7: JavaScript Fundamentals, DOM Manipulation & Komponen Interaktif Dasar
[← Bagian 5](view.html?file=materi/week-07/materi-5.md) | [Daftar Isi](view.html?file=materi/week-07/materi.md)

---

# LANGKAH 6 — FUNCTION (35 menit)

## Apa itu Function dan Kenapa Penting

Function adalah blok kode yang diberi NAMA, bisa dipanggil ULANG kapanpun dibutuhkan — tanpa menulis ulang kodenya. Kita SUDAH memakai function tanpa sadar di Bagian 4 (`tentukanBadge`). Sekarang saatnya memahami mekanismenya secara utuh.

## Deklarasi Function Dasar

```js
function sapa() {
  console.log("Halo, selamat datang!");
}

sapa(); // MEMANGGIL function — inilah yang membuat kodenya benar-benar jalan
sapa(); // bisa dipanggil BERKALI-KALI
```

📤 **Output di Console:**
```
Halo, selamat datang!
Halo, selamat datang!
```

Perhatikan: menulis `function sapa() {...}` saja TIDAK menjalankan apapun — kode di dalamnya baru jalan saat function itu DIPANGGIL (`sapa()`, dengan tanda kurung).

## Function dengan Parameter: Menerima Input

```js
function sapaNama(nama) {
  console.log(`Halo, ${nama}!`);
}

sapaNama("Ahmad"); // "Halo, Ahmad!"
sapaNama("Budi");  // "Halo, Budi!"
```

`nama` adalah **parameter** — "kotak kosong" yang diisi nilai berbeda tiap kali function dipanggil. `"Ahmad"` dan `"Budi"` adalah **argument** — nilai SESUNGGUHNYA yang dikirim saat memanggil.

## Function dengan Banyak Parameter

```js
function hitungTotal(harga, jumlah) {
  console.log(`Total: Rp ${harga * jumlah}`);
}

hitungTotal(18000, 2); // "Total: Rp 36000"
hitungTotal(15000, 3); // "Total: Rp 45000"
```

## `return`: Mengeluarkan Nilai dari Function

Sejauh ini function kita cuma `console.log` langsung. Seringkali kita butuh function yang menghasilkan NILAI untuk dipakai lagi nanti — itulah `return`:

```js
function hitungTotal(harga, jumlah) {
  return harga * jumlah;  // MENGEMBALIKAN nilai, TIDAK langsung mencetak
}

const totalBelanja = hitungTotal(18000, 2);
console.log(`Total belanja: Rp ${totalBelanja}`); // "Total belanja: Rp 36000"

const totalLain = hitungTotal(15000, 3);
console.log(totalLain); // 45000
```

**Beda `console.log` di dalam function vs `return`:** `console.log` cuma MENAMPILKAN di Console (tidak bisa dipakai lagi di kode lain). `return` MENGEMBALIKAN nilai yang bisa DISIMPAN ke variabel dan dipakai berulang kali di bagian kode manapun. Untuk function yang hasilnya akan dipakai lagi (seperti `tentukanBadge` di Bagian 4), SELALU pakai `return`.

⚠️ **Setelah `return`, kode di bawahnya di dalam function TIDAK dijalankan lagi** — `return` langsung "keluar" dari function.

## Arrow Function: Cara Penulisan Modern

```js
// Function biasa
function tambah(a, b) {
  return a + b;
}

// Arrow function — cara MODERN, lebih ringkas
const tambahArrow = (a, b) => {
  return a + b;
};

// Arrow function super singkat (kalau isinya cuma satu baris return)
const tambahSingkat = (a, b) => a + b;

console.log(tambah(2, 3));        // 5
console.log(tambahArrow(2, 3));   // 5
console.log(tambahSingkat(2, 3)); // 5 — hasil SAMA, cara penulisan beda
```

Arrow function (`=>`) adalah sintaks yang SANGAT sering kalian temui di kode JavaScript modern — terutama mulai Bagian 9 (Event Listener) dan seterusnya. Untuk semester ini, kalian BOLEH pakai `function` biasa ATAU arrow function, keduanya valid — tapi biasakan MENGENALI keduanya karena kalian akan sering melihat arrow function di contoh kode/tutorial manapun.

## Latihan Cepat (Project Personal)

**Coba sekarang** di `assets/js/blog.js`:
```js
function perkenalan(nama, hobi) {
  return `Halo, saya ${nama}, hobi saya ${hobi}.`;
}

console.log(perkenalan("Ahmad Fauzi", "fotografi"));
```

## Terapkan ke Project Kamu

**Coba sekarang** di `assets/js/main.js`, ubah logika `tentukanBadge` dari Bagian 4 supaya pakai `return`, lalu panggil untuk beberapa produk:
```js
function tentukanStatusStok(stok) {
  if (stok === 0) {
    return "Habis";
  } else if (stok < 5) {
    return "Stok Sedikit";
  } else {
    return "Tersedia";
  }
}

function hitungTotalHarga(harga, jumlah) {
  return harga * jumlah;
}

console.log(tentukanStatusStok(3));
console.log(`Total: Rp ${hitungTotalHarga(18000, 2)}`);
```

### 🧩 Cek Pemahaman

**1. Apa perbedaan `console.log()` dengan `return` di dalam function?**
- a) Tidak ada beda
- b) `console.log` cuma menampilkan di Console, `return` mengembalikan nilai yang bisa disimpan dan dipakai lagi
- c) `return` cuma untuk angka
- d) `console.log` lebih cepat

**2. Menulis `function sapa() {...}` saja (tanpa memanggilnya) akan...**
- a) Langsung menjalankan kodenya
- b) TIDAK menjalankan apapun — function baru jalan saat dipanggil dengan `sapa()`
- c) Menyebabkan error
- d) Menjalankan kodenya sekali otomatis

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `console.log` sekadar menampilkan output untuk dilihat manusia; `return` mengeluarkan nilai dari function agar bisa disimpan ke variabel dan dipakai di bagian kode lain.
2. **b)** — mendeklarasikan function cuma "menyiapkan" bloknya; kode di dalamnya baru benar-benar dijalankan saat function itu dipanggil dengan tanda kurung `()`.

</details>

> 🎯 **Milestone 6:** Kalian bisa menulis function dengan parameter dan `return`, serta mengenali arrow function — fondasi untuk event listener di Bagian 9.

---

## ➡️ Lanjut ke Bagian 7

Sejauh ini semua kode kita berjalan "sendiri" tanpa berhubungan dengan HTML. Sekarang saatnya JavaScript benar-benar MENYENTUH halaman — memilih elemen HTML lewat DOM.

**[Lanjut ke Bagian 7: DOM Selection →](view.html?file=materi/week-07/materi-7.md)**

[← Kembali ke Bagian 5](view.html?file=materi/week-07/materi-5.md) | [Daftar Isi](view.html?file=materi/week-07/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 7, Bagian 6/11</i></p>
