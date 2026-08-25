# MATERI KULIAH: MINGGU 07 - JAVASCRIPT FUNDAMENTALS, DOM MANIPULATION & KOMPONEN INTERAKTIF DASAR

**Mata Kuliah:** IFK1317 - Desain dan Pemrograman Web 1
**Program Studi:** Teknologi Informasi
**Institusi:** Politeknik Negeri Ketapang (POLITAP)
**Minggu ke-7 dari 16 | Durasi: 6 jam (360 menit)**

---

📍 **Bagian 1 dari 11** — Minggu ini dipecah jadi 11 bagian berurutan. Ikuti dari Bagian 1, jangan loncat.

**Daftar Isi Minggu 7:**

| Bagian | Isi | Durasi |
|--------|-----|--------|
| 1 (halaman ini) | Kenalan JavaScript & Cara Menjalankannya | 25 menit |
| [2](view.html?file=materi/week-07/materi-2.md) | Variabel & Tipe Data | 35 menit |
| [3](view.html?file=materi/week-07/materi-3.md) | Operator | 30 menit |
| [4](view.html?file=materi/week-07/materi-4.md) | Kondisi (if/else) | 30 menit |
| [5](view.html?file=materi/week-07/materi-5.md) | Perulangan (Loop) | 30 menit |
| [6](view.html?file=materi/week-07/materi-6.md) | Function | 35 menit |
| [7](view.html?file=materi/week-07/materi-7.md) | DOM Selection | 30 menit |
| [8](view.html?file=materi/week-07/materi-8.md) | DOM Manipulation | 35 menit |
| [9](view.html?file=materi/week-07/materi-9.md) | Event Listener | 30 menit |
| [10](view.html?file=materi/week-07/materi-10.md) | Komponen Interaktif Dasar (Modal & Accordion) | 40 menit |
| [11](view.html?file=materi/week-07/materi-11.md) | Penutup: Ringkasan, Diskusi, Quiz, Tugas | 40 menit |

---

## Cara Membaca Modul Ini (Recap)

Sama seperti minggu-minggu sebelumnya: baca sedikit → coba sendiri → lanjut. Pola **Latihan Cepat (Project Personal) → Terapkan ke Project Kamu (Project UMKM)** tetap berlanjut.

## Titik Balik Semester: Website Kalian Mulai "Hidup"

Enam minggu terakhir, website kalian statis sepenuhnya — apapun yang terjadi di layar HARUS lewat reload halaman (klik link, submit form). Minggu ini itu berubah. **JavaScript** adalah bahasa pemrograman yang berjalan LANGSUNG di browser, memungkinkan halaman merespons interaksi pengguna TANPA reload — persis seperti yang kita bahas konsepnya di **W01 Bagian 3** (website interaktif) dan **W01 Bagian 6** (client-side programming).

Minggu ini adalah SATU-SATUNYA minggu JavaScript murni sebelum UTS (**W08 minggu depan**) — jadi materinya padat: dari nol (variabel) sampai bisa membuat modal/accordion sungguhan berfungsi. Setelah UTS, JavaScript akan dilanjutkan lebih dalam (W09-W10).

> 🖼️ **Progress Proyek Referensi Minggu Ini** — "Kedai Kopi Nusantara" akan punya file `assets/js/main.js` pertamanya — tombol Hapus di admin sekarang memunculkan dialog konfirmasi sungguhan, dan halaman Detail Produk punya galeri gambar sederhana yang bisa diganti tanpa reload.
>
> ![Screenshot dialog konfirmasi hapus produk muncul di halaman admin Kedai Kopi Nusantara, dipicu JavaScript](placeholder-w07-konfirmasi-hapus.png)

## Learning Outcomes

Setelah mengikuti perkuliahan minggu ini, mahasiswa mampu:
1. Menulis variabel, tipe data, operator dasar JavaScript
2. Menggunakan struktur kondisi dan perulangan untuk mengontrol alur program
3. Membuat dan memanggil function, termasuk arrow function
4. Memilih dan memanipulasi elemen DOM dengan JavaScript
5. Menangani event pengguna (klik, dst) untuk membuat halaman interaktif
6. Membangun komponen interaktif dasar (modal, accordion) dari nol

---

# LANGKAH 1 — KENALAN JAVASCRIPT & CARA MENJALANKANNYA (25 menit)

## Tiga Bahasa Web, Tiga Peran Berbeda

Ingat dari **W01 Bagian 6**:
- **HTML** = struktur (kerangka)
- **CSS** = tampilan (dekorasi)
- **JavaScript** = perilaku/interaksi (bagaimana halaman MERESPONS)

Analogi yang mudah diingat: kalau website itu manusia, HTML adalah **kerangka tubuh**, CSS adalah **pakaian dan penampilan**, JavaScript adalah **otak dan otot** — yang membuatnya bisa bergerak dan merespons.

## Menghubungkan JavaScript ke HTML

```html
<!-- Cara 1: Inline (hindari, sama seperti CSS inline) -->
<button onclick="alert('Halo!')">Klik</button>

<!-- Cara 2: Internal, di dalam <script> -->
<script>
  console.log("Halo dari JavaScript!");
</script>

<!-- Cara 3: External, file .js terpisah (STANDAR, sama seperti CSS) -->
<script src="assets/js/main.js"></script>
```

Sama seperti CSS (**W03 Bagian 1**), **external adalah standar** — satu file `.js` bisa dipakai ulang, mudah di-maintain. **Posisi tag `<script>` penting:** taruh SEBELUM `</body>` (bukan di `<head>`), supaya JavaScript dijalankan SETELAH semua HTML selesai dimuat — kalau JavaScript mencoba memilih elemen yang belum ada (karena `<script>` di `<head>` dijalankan duluan), akan terjadi error.

```html
<body>
  ...semua konten HTML...

  <script src="assets/js/main.js"></script>
</body>
</html>
```

## Console: Sahabat Karib Kalian Mulai Sekarang

Ingat dari **W01 Bagian 2** — tab **Console** DevTools adalah tempat menjalankan JavaScript langsung dan melihat pesan error. Mulai minggu ini, kalian akan membukanya SETIAP kali menulis kode JS.

**Coba sekarang:**
1. Buat file `assets/js/main.js` di project UMKM kalian.
2. Isi dengan: `console.log("Hello dari main.js!");`
3. Hubungkan ke `index.html` lewat `<script src="assets/js/main.js"></script>` sebelum `</body>`.
4. Buka `http://localhost/<nama-proyek>/`, `F12` → tab **Console** — pastikan pesan "Hello dari main.js!" muncul.

`console.log()` adalah perintah paling sering dipakai sepanjang belajar JS — untuk "mengintip" nilai variabel, mengecek apakah kode benar-benar berjalan, dan debug error. Anggap ini alat bantu utama kalian, bukan cuma buat latihan hari ini.

## `let`, `const` — Sekilas Sebelum Bagian 2

Kalian akan sering melihat kata `let` dan `const` di kode JS — ini cara mendeklarasikan variabel (dibahas detail Bagian 2). Untuk sekarang, cukup tahu keduanya ada.

## Latihan Cepat (Project Personal)

**Coba sekarang** di folder `dpw`, buat `assets/js/blog.js`, isi `console.log("Blog pribadi siap!");`, hubungkan ke `blog-pribadi.html`.

## Terapkan ke Project Kamu

**Coba sekarang**, buat `assets/js/main.js` project UMKM kalian, hubungkan ke SEMUA halaman publik (`index.html`, `katalog.html`, `detail-produk.html`, `tentang.html`, `kontak.html`) dan halaman admin (dengan path `../assets/js/main.js`, ingat aturan relative path dari **W06 Bagian 1**).

### 🧩 Cek Pemahaman

**1. Kenapa tag `<script>` sebaiknya diletakkan sebelum `</body>`, bukan di `<head>`?**
- a) Supaya file lebih kecil
- b) Supaya JavaScript dijalankan SETELAH semua HTML selesai dimuat, mencegah error elemen belum ada
- c) HTML5 mewajibkannya
- d) Supaya CSS tetap berfungsi

**2. Fungsi `console.log()` paling sering dipakai untuk...**
- a) Mengubah warna halaman
- b) Mengintip nilai variabel dan mengecek apakah kode berjalan, alat bantu debug utama
- c) Menghapus data
- d) Membuat halaman baru

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — kalau `<script>` ada di `<head>` (dijalankan sebelum HTML body dimuat), kode yang mencoba memilih elemen HTML akan gagal karena elemen itu belum ada di DOM saat itu.
2. **b)** — `console.log()` adalah alat bantu utama untuk melihat nilai variabel/status kode saat program berjalan, dipakai terus-menerus sepanjang belajar dan bekerja dengan JavaScript.

</details>

> 🎯 **Milestone 1:** Kedua project (personal & UMKM) sudah punya file JavaScript eksternal yang terhubung dan terbukti berjalan (pesan muncul di Console).

---

## ➡️ Lanjut ke Bagian 2

Sekarang kita masuk ke fondasi JavaScript: cara menyimpan dan mengenali jenis-jenis data.

**[Lanjut ke Bagian 2: Variabel & Tipe Data →](view.html?file=materi/week-07/materi-2.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 7, Bagian 1/11</i></p>
