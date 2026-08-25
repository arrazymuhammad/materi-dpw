📍 **Bagian 2 dari 11** — Minggu 7: JavaScript Fundamentals, DOM Manipulation & Komponen Interaktif Dasar
[← Bagian 1](view.html?file=materi/week-07/materi.md) | [Daftar Isi](view.html?file=materi/week-07/materi.md)

---

# LANGKAH 2 — VARIABEL & TIPE DATA (35 menit)

> 💡 **Catatan tentang preview minggu ini:** mulai bagian ini, kode JavaScript TIDAK bisa dijalankan hidup di dalam modul ini (viewer materi sengaja memblokir `<script>` demi keamanan — bagus, karena artinya viewer kalian AMAN dari kode berbahaya!). Sebagai gantinya, tiap contoh disertai **📤 Output di Console** (apa yang akan tercetak) — kalian WAJIB benar-benar mengetik dan menjalankan tiap contoh di project kalian sendiri untuk melihat hasil sungguhannya.

## `let` dan `const`: Dua Cara Mendeklarasikan Variabel

```js
let nama = "Ahmad Fauzi";
const nim = "2024010203";

nama = "Budi Santoso"; // BOLEH — let bisa diubah nilainya
nim = "2024010999";    // ERROR! — const TIDAK BOLEH diubah setelah didefinisikan
```

| Kata Kunci | Bisa Diubah Nilainya? | Kapan Dipakai |
|------------|--------------------------|-----------------|
| `let` | ✅ Ya | Variabel yang nilainya AKAN berubah (counter, status, dst) |
| `const` | ❌ Tidak | Variabel yang nilainya TETAP setelah didefinisikan (sebagian besar kasus — lebih aman, karena tidak sengaja berubah) |

> 💡 **Praktik terbaik:** mulai dengan `const` untuk SEMUA variabel, baru ganti ke `let` KALAU nanti kalian sadar butuh mengubah nilainya. Ini mencegah bug tersembunyi (variabel berubah tidak sengaja) sejak awal.

⚠️ Kalian mungkin pernah dengar `var` — itu cara LAMA (sebelum 2015) mendeklarasikan variabel, masih bisa dipakai tapi **tidak direkomendasikan** lagi karena perilakunya membingungkan (`var` tidak terikat blok kode dengan jelas). Semester ini kita HANYA pakai `let` dan `const`.

## Aturan Penamaan Variabel

```js
let namaProduk = "Kopi Susu";      // camelCase — STANDAR JavaScript
let harga_produk = 18000;           // snake_case — bekerja, tapi tidak konvensional di JS
let 2produk = "salah";               // ERROR — tidak boleh diawali angka
let nama-produk = "salah";          // ERROR — tanda minus dianggap operator pengurangan
```

**Konvensi JavaScript: `camelCase`** (kata pertama huruf kecil, kata berikutnya diawali huruf besar) — `namaProduk`, `hargaTotal`, `isTersedia`. Ini beda dari CSS yang biasa pakai `kebab-case` (`nama-produk`) — masing-masing bahasa punya konvensinya sendiri.

## 6 Tipe Data Dasar JavaScript

```js
let nama = "Kopi Susu Gula Aren";  // String — teks, diapit tanda kutip
let harga = 18000;                  // Number — angka (tidak ada tipe terpisah untuk desimal/bulat seperti bahasa lain)
let tersedia = true;                // Boolean — cuma true atau false
let kategori;                       // Undefined — dideklarasikan TAPI belum diberi nilai
let stok = null;                    // Null — SENGAJA dikosongkan (beda dari undefined!)
let produk = { nama: "Kopi", harga: 18000 };  // Object — dibahas Bagian 6-8
let daftarProduk = ["Kopi", "Americano", "Latte"];  // Array — daftar berurutan
```

📤 **Output di Console** kalau kalian jalankan `console.log(typeof nama);` untuk masing-masing variabel di atas:
```
string
number
boolean
undefined
object   ← perhatikan: null dianggap "object" (ini quirk historis JavaScript, cukup diketahui saja)
object
object
```

## String: Teks dan Cara Menggabungkannya

```js
let namaDepan = "Ahmad";
let namaBelakang = "Fauzi";

// Cara lama: concatenation dengan +
let namaLengkap1 = namaDepan + " " + namaBelakang;

// Cara modern: template literal dengan backtick ` dan ${}
let namaLengkap2 = `${namaDepan} ${namaBelakang}`;

console.log(namaLengkap1); // "Ahmad Fauzi"
console.log(namaLengkap2); // "Ahmad Fauzi" — hasil SAMA, cara penulisan beda
```

**Template literal** (pakai backtick `` ` ``, BUKAN kutip biasa) adalah cara MODERN dan lebih disukai — terutama saat menggabungkan banyak variabel dengan teks, jauh lebih mudah dibaca dibanding `+` berulang-ulang:

```js
let harga = 18000;
// Cara lama (susah dibaca):
console.log("Harga " + namaDepan + " untuk produk ini adalah Rp " + harga + ",-");
// Cara modern (lebih jelas):
console.log(`Harga untuk ${namaDepan} adalah Rp ${harga},-`);
```

## Array: Daftar Data Berurutan

```js
let daftarProduk = ["Kopi Susu Gula Aren", "Americano", "Es Kopi Kenangan"];

console.log(daftarProduk[0]); // "Kopi Susu Gula Aren" — INDEX MULAI DARI 0, bukan 1!
console.log(daftarProduk[1]); // "Americano"
console.log(daftarProduk.length); // 3 — jumlah item dalam array
```

⚠️ **Kesalahan paling umum pemula:** lupa array dimulai dari index `0`, bukan `1`. Item PERTAMA adalah `daftarProduk[0]`, bukan `daftarProduk[1]`.

## Object: Data dengan Pasangan Nama-Nilai

```js
let produk = {
  nama: "Kopi Susu Gula Aren",
  kategori: "Kopi Susu",
  harga: 18000,
  tersedia: true
};

console.log(produk.nama);   // "Kopi Susu Gula Aren" — akses pakai titik
console.log(produk.harga);  // 18000
```

Object mirip `<dl>` yang kita pelajari di **W05 Bagian 2** — pasangan "istilah: nilai", cuma sekarang dalam bentuk kode, bukan HTML. Ini akan JADI SANGAT PENTING mulai W10 (bekerja dengan data JSON dari API) dan W12+ (data dari database) — satu produk = satu object, banyak produk = array berisi banyak object.

## Latihan Cepat (Project Personal)

**Coba sekarang** di `assets/js/blog.js`, buat variabel tentang diri kalian:
```js
const nama = "Ahmad Fauzi";
const hobiList = ["Fotografi", "Coding", "Badminton"];
const profil = { nama: "Ahmad Fauzi", semester: 1, prodi: "Teknologi Informasi" };

console.log(`Halo, nama saya ${nama}`);
console.log(hobiList[0]);
console.log(profil.prodi);
```
Buka Console, pastikan ketiga output muncul sesuai harapan.

## Terapkan ke Project Kamu

**Coba sekarang** di `assets/js/main.js`, buat variabel untuk data usaha kalian:
```js
const namaUsaha = "Kedai Kopi Nusantara";
const daftarKategori = ["Kopi Susu", "Kopi Hitam", "Non-Kopi", "Snack"];
const produkUnggulan = { nama: "Kopi Susu Gula Aren", harga: 18000, tersedia: true };

console.log(`Selamat datang di ${namaUsaha}`);
console.log(`Kategori tersedia: ${daftarKategori.length}`);
console.log(produkUnggulan.nama);
```

### 🧩 Cek Pemahaman

**1. Kenapa `const` lebih disarankan sebagai default dibanding `let`?**
- a) `const` lebih cepat dieksekusi
- b) `const` mencegah nilai berubah tidak sengaja, lebih aman dari bug tersembunyi
- c) `let` sudah tidak didukung browser modern
- d) Tidak ada beda fungsional

**2. Item PERTAMA dalam array `let buah = ["Apel", "Jeruk", "Mangga"]` diakses dengan...**
- a) `buah[1]`
- b) `buah[0]`
- c) `buah.first()`
- d) `buah["Apel"]`

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `const` mencegah variabel diubah nilainya secara tidak sengaja di bagian kode lain, mengurangi risiko bug; ganti ke `let` HANYA kalau memang butuh mengubah nilainya.
2. **b) `buah[0]`** — array JavaScript menggunakan index berbasis 0 (zero-indexed), item pertama selalu di index `0`.

</details>

> 🎯 **Milestone 2:** Kalian bisa membedakan dan memakai `let`/`const`, 6 tipe data dasar, template literal, array, dan object di kedua project.

---

## ➡️ Lanjut ke Bagian 3

Sekarang kita pelajari cara MEMPROSES nilai-nilai ini — operator aritmatika, perbandingan, dan logika.

**[Lanjut ke Bagian 3: Operator →](view.html?file=materi/week-07/materi-3.md)**

[← Kembali ke Bagian 1](view.html?file=materi/week-07/materi.md) | [Daftar Isi](view.html?file=materi/week-07/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 7, Bagian 2/11</i></p>
