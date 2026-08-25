📍 **Bagian 10 dari 11** — Minggu 9: JavaScript Lanjutan: Komponen Interaktif & Integrasi Proyek
[← Bagian 9](view.html?file=materi/week-09/materi-9.md) | [Daftar Isi](view.html?file=materi/week-09/materi.md)

---

# LANGKAH 10 — DEBUGGING & ERROR HANDLING DASAR (30 menit)

## Membaca Pesan Error di Console

Sejauh ini kalian mungkin sudah beberapa kali melihat teks merah di Console — jangan takut, pesan error JavaScript sebenarnya CUKUP informatif kalau tahu cara membacanya:

```
Uncaught TypeError: Cannot read properties of null (reading 'classList')
    at main.js:15
```

| Bagian Pesan | Artinya |
|-----------------|---------|
| `TypeError` | JENIS error — di sini, mencoba memakai sesuatu dengan cara yang salah untuk tipe datanya |
| `Cannot read properties of null` | Kalian mencoba mengakses property (`.classList`) dari sesuatu yang bernilai `null` |
| `(reading 'classList')` | Property SPESIFIK yang gagal diakses |
| `at main.js:15` | Baris kode PERSIS di mana error terjadi — klik ini di Console untuk lompat langsung ke baris itu! |

Ini adalah error PALING UMUM yang akan kalian temui sepanjang belajar JavaScript — hampir selalu artinya: `querySelector` kalian mengembalikan `null` (elemen tidak ditemukan), tapi kalian tetap mencoba memanipulasinya. Solusinya PERSIS seperti Bagian 9: tambahkan `if (elemen) { ... }`.

## Jenis Error Umum Lainnya

| Pesan Error | Penyebab Umum |
|----------------|-------------------|
| `Uncaught ReferenceError: x is not defined` | Memakai variabel yang belum dideklarasikan (salah ketik nama variabel, atau lupa `let`/`const`) |
| `Uncaught TypeError: x is not a function` | Mencoba memanggil sesuatu sebagai function padahal bukan function (salah ketik nama function, atau typo) |
| `Uncaught SyntaxError: Unexpected token` | Kesalahan penulisan kode (lupa kurung kurawal `}`, lupa titik koma, dst) |

## Strategi Debugging Sistematis

1. **Baca pesan error PELAN-PELAN** — jangan panik, info yang dibutuhkan biasanya sudah ada di sana
2. **Klik lokasi error** (`main.js:15`) untuk lompat ke baris bermasalah
3. **`console.log` di sekitar kode bermasalah** untuk mengecek nilai variabel di titik itu:
```js
console.log("Nilai modal:", modal); // cek apakah null atau elemen sungguhan
```
4. **Cek satu per satu**: apakah `querySelector`-nya benar? Apakah elemen dengan ID/class itu SUNGGUHAN ada di HTML? Apakah ada salah ketik?
5. **Google pesan error PERSIS** kalau masih buntu — hampir semua pesan error JavaScript sudah pernah dialami ribuan developer lain sebelumnya, jawabannya biasanya sudah ada di Stack Overflow atau dokumentasi MDN

## `try...catch`: Menangkap Error Supaya Tidak "Mematikan" Seluruh Script

```js
try {
  const modal = document.querySelector("#modal-galeri");
  modal.classList.add("hidden"); // kalau modal null, ini akan error
} catch (error) {
  console.error("Terjadi masalah dengan modal:", error.message);
}

console.log("Baris ini TETAP dijalankan walau ada error di atas!");
```

Tanpa `try...catch`, SATU error di suatu tempat bisa menghentikan SISA kode JavaScript di file itu tidak dijalankan sama sekali (semua kode SETELAH baris error diabaikan browser). `try...catch` "menangkap" error itu, mencatatnya, TAPI mengizinkan kode SETELAHNYA tetap berjalan.

⚠️ **Jangan berlebihan memakai `try...catch`.** Untuk semester ini, solusi UTAMA tetap `if (elemen) { ... }` (mencegah error terjadi SAMA SEKALI) — `try...catch` lebih cocok untuk situasi yang benar-benar TIDAK BISA diprediksi sebelumnya (misalnya nanti saat W10 mengambil data dari internet lewat Fetch API, koneksi bisa gagal kapan saja).

## `console.error()` vs `console.log()`

```js
console.log("Info biasa");    // teks putih/hitam biasa
console.error("Ada masalah!"); // teks MERAH, menonjol di Console — pakai untuk hal yang benar-benar salah
console.warn("Perhatian!");    // teks KUNING — pakai untuk peringatan, bukan error fatal
```

Membedakan `log`/`warn`/`error` membantu kalian (dan developer lain yang membuka Console project kalian) langsung tahu SEBERAPA SERIUS suatu pesan, tanpa harus membaca teksnya dulu.

## Latihan Cepat (Project Personal)

**Coba sekarang**, di `assets/js/blog.js`, sengaja buat error (misalnya `document.querySelector("#tidak-ada").textContent = "test";`), lihat pesan errornya di Console, lalu PERBAIKI dengan `if (elemen) { ... }`.

## Terapkan ke Project Kamu

**Coba sekarang**, buka Console di SEMUA 10 halaman project UMKM kalian SEKALI LAGI, kali ini dengan pemahaman baru — kalau masih ada error, praktikkan strategi debugging di atas untuk menyelesaikannya SATU PER SATU.

### 🧩 Cek Pemahaman

**1. Pesan error "Cannot read properties of null (reading 'classList')" biasanya disebabkan oleh...**
- a) Koneksi internet lambat
- b) `querySelector` mengembalikan `null` (elemen tidak ditemukan), tapi kode tetap mencoba memanipulasinya
- c) File CSS tidak dimuat
- d) Browser terlalu lama

**2. Apa fungsi `try...catch` dalam JavaScript?**
- a) Mempercepat eksekusi kode
- b) Menangkap error supaya tidak menghentikan SISA kode di file itu, memungkinkan program tetap berjalan
- c) Menghapus semua error otomatis
- d) Mengganti fungsi if/else

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — ini pesan error paling umum bagi pemula, hampir selalu berarti elemen yang dicari `querySelector` tidak ditemukan di halaman itu (mengembalikan `null`), lalu kode mencoba mengakses property seperti `.classList` dari nilai `null` tersebut.
2. **b)** — `try...catch` "menangkap" error yang terjadi di dalam blok `try`, mencegahnya menghentikan eksekusi seluruh script, dan kode setelah blok `try...catch` tetap bisa berjalan normal.

</details>

> 🎯 **Milestone 10:** Kalian punya strategi sistematis untuk membaca pesan error dan melakukan debugging — kemampuan yang akan terus dipakai sepanjang sisa semester (dan karier sebagai developer).

---

## ➡️ Lanjut ke Bagian 11

Minggu penuh komponen interaktif dan integrasi sudah selesai. Bagian terakhir merangkum semuanya, plus diskusi, quiz, dan tugas mandiri.

**[Lanjut ke Bagian 11: Penutup — Ringkasan, Diskusi, Quiz & Tugas →](view.html?file=materi/week-09/materi-11.md)**

[← Kembali ke Bagian 9](view.html?file=materi/week-09/materi-9.md) | [Daftar Isi](view.html?file=materi/week-09/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 9, Bagian 10/11</i></p>
