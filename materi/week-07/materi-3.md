📍 **Bagian 3 dari 11** — Minggu 7: JavaScript Fundamentals, DOM Manipulation & Komponen Interaktif Dasar
[← Bagian 2](view.html?file=materi/week-07/materi-2.md) | [Daftar Isi](view.html?file=materi/week-07/materi.md)

---

# LANGKAH 3 — OPERATOR (30 menit)

## Operator Aritmatika

```js
let a = 10;
let b = 3;

console.log(a + b);  // 13 — penjumlahan
console.log(a - b);  // 7  — pengurangan
console.log(a * b);  // 30 — perkalian
console.log(a / b);  // 3.3333... — pembagian
console.log(a % b);  // 1  — modulus (SISA bagi, sering dianggap "aneh" pemula)
```

**Modulus (`%`)** sering membingungkan pemula karena jarang dipakai di matematika sehari-hari, tapi SANGAT berguna dalam pemrograman — contoh: mengecek apakah angka genap (`angka % 2 === 0`), atau membuat pola berulang (baris tabel selang-seling warna).

```js
let hargaSatuan = 18000;
let jumlah = 3;
let total = hargaSatuan * jumlah;
console.log(`Total: Rp ${total}`); // "Total: Rp 54000"
```

## Operator Penugasan Singkat

```js
let stok = 10;
stok = stok - 1;  // cara panjang
stok -= 1;         // cara singkat, hasil SAMA

stok += 5;  // sama dengan stok = stok + 5
stok *= 2;  // sama dengan stok = stok * 2
```

## Operator Perbandingan: `==` vs `===`

Ini salah satu konsep paling penting (dan paling sering jadi sumber bug) di JavaScript:

```js
console.log(5 == "5");   // true  — cuma bandingkan NILAI, tipe data diabaikan
console.log(5 === "5");  // false — bandingkan NILAI **DAN** tipe data, keduanya harus sama persis

console.log(5 === 5);    // true — nilai sama, tipe sama (number)
```

| Operator | Nama | Perilaku |
|----------|------|----------|
| `==` | Loose equality (longgar) | Membandingkan nilai saja, JavaScript "memaksa" konversi tipe kalau beda |
| `===` | Strict equality (ketat) | Membandingkan nilai DAN tipe data, tidak ada konversi otomatis |

> ⚠️ **Aturan wajib semester ini: SELALU pakai `===` (dan `!==` untuk "tidak sama"), JANGAN PERNAH pakai `==`.** `==` bisa menghasilkan perilaku aneh yang tidak terduga (`0 == false` bernilai `true`!, `"" == false` juga `true`!) — developer profesional hampir selalu menghindarinya. Membiasakan `===` sejak awal mencegah bug yang sangat sulit dilacak nanti.

```js
let stok = 0;
console.log(stok === 0);  // true — jelas dan aman
```

## Operator Perbandingan Lainnya

```js
console.log(10 > 5);   // true
console.log(10 < 5);   // false
console.log(10 >= 10); // true
console.log(10 <= 9);  // false
console.log(10 !== 5); // true — "tidak sama dengan" versi ketat
```

## Operator Logika: `&&`, `||`, `!`

```js
let stok = 5;
let hargaValid = true;

console.log(stok > 0 && hargaValid);   // true — AND: KEDUA kondisi harus true
console.log(stok > 0 || stok < 0);      // true — OR: SALAH SATU kondisi cukup true
console.log(!hargaValid);                // false — NOT: membalik nilai boolean
```

| Operator | Nama | Contoh Penggunaan Nyata |
|----------|------|----------------------------|
| `&&` (AND) | Kedua syarat harus terpenuhi | "Tombol Beli aktif kalau stok > 0 DAN pengguna sudah login" |
| `\|\|` (OR) | Salah satu syarat cukup | "Tampilkan badge Promo kalau kategori Kopi Susu ATAU sedang Weekend" |
| `!` (NOT) | Membalik boolean | "Tampilkan pesan 'Stok Habis' kalau BUKAN tersedia" |

## Latihan Cepat (Project Personal)

**Coba sekarang** di `assets/js/blog.js`:
```js
let jumlahHobi = 3;
let sudahLogin = true;

console.log(jumlahHobi > 2 && sudahLogin);  // true
console.log(jumlahHobi === 3);               // true
console.log(!sudahLogin);                     // false
```

## Terapkan ke Project Kamu

**Coba sekarang** di `assets/js/main.js`, hitung total harga beberapa produk dan cek kondisinya:
```js
const hargaKopi = 18000;
const jumlahPesanan = 2;
const totalHarga = hargaKopi * jumlahPesanan;
const stokTersedia = 5;

console.log(`Total: Rp ${totalHarga}`);
console.log(`Stok cukup: ${stokTersedia >= jumlahPesanan}`);
console.log(`Bisa checkout: ${stokTersedia > 0 && totalHarga > 0}`);
```

### 🧩 Cek Pemahaman

**1. Kenapa `===` lebih disarankan dibanding `==` di JavaScript?**
- a) `===` lebih pendek diketik
- b) `===` membandingkan nilai DAN tipe data, mencegah hasil tidak terduga dari konversi tipe otomatis `==`
- c) `==` sudah tidak didukung browser modern
- d) Tidak ada beda

**2. Operator `%` (modulus) menghasilkan...**
- a) Persentase dari angka
- b) Sisa hasil bagi
- c) Hasil bagi bulat
- d) Akar kuadrat

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `==` melakukan konversi tipe otomatis yang bisa menghasilkan hasil aneh (`0 == false` → true), `===` menghindari ini dengan membandingkan nilai DAN tipe sekaligus, jadi lebih aman dan dapat diprediksi.
2. **b) Sisa hasil bagi** — misalnya `10 % 3` menghasilkan `1` (10 dibagi 3 = 3 sisa 1).

</details>

> 🎯 **Milestone 3:** Kalian bisa memakai operator aritmatika, perbandingan (khususnya `===`), dan logika dengan tepat di kedua project.

---

## ➡️ Lanjut ke Bagian 4

Sekarang kita pakai operator perbandingan dan logika ini untuk MENGONTROL alur program — kondisi if/else.

**[Lanjut ke Bagian 4: Kondisi (if/else) →](view.html?file=materi/week-07/materi-4.md)**

[← Kembali ke Bagian 2](view.html?file=materi/week-07/materi-2.md) | [Daftar Isi](view.html?file=materi/week-07/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 7, Bagian 3/11</i></p>
