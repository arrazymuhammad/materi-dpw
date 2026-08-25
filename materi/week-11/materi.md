# MATERI KULIAH: MINGGU 11 - PHP DASAR & TEMPLATING: HALAMAN DINAMIS DENGAN STRUKTUR REUSABLE

**Mata Kuliah:** IFK1317 - Desain dan Pemrograman Web 1
**Program Studi:** Teknologi Informasi
**Institusi:** Politeknik Negeri Ketapang (POLITAP)
**Minggu ke-11 dari 16 | Durasi: 6 jam (360 menit)**

---

📍 **Bagian 1 dari 11** — Minggu ini dipecah jadi 11 bagian berurutan. Ikuti dari Bagian 1, jangan loncat.

**Daftar Isi Minggu 11:**

| Bagian | Isi | Durasi |
|--------|-----|--------|
| 1 (halaman ini) | Kenalan PHP & Cara Kerjanya di Server | 20 menit |
| [2](view.html?file=materi/week-11/materi-2.md) | Sintaks Dasar PHP | 35 menit |
| [3](view.html?file=materi/week-11/materi-3.md) | Tipe Data & Operator PHP | 25 menit |
| [4](view.html?file=materi/week-11/materi-4.md) | Array PHP & Array Asosiatif | 35 menit |
| [5](view.html?file=materi/week-11/materi-5.md) | Kontrol Alur PHP | 35 menit |
| [6](view.html?file=materi/week-11/materi-6.md) | Mengubah .html jadi .php | 25 menit |
| [7](view.html?file=materi/week-11/materi-7.md) | include/require: Hilangkan Duplikasi Nav/Footer | 45 menit |
| [8](view.html?file=materi/week-11/materi-8.md) | Render Daftar Produk dari Array PHP | 40 menit |
| [9](view.html?file=materi/week-11/materi-9.md) | Function PHP | 30 menit |
| [10](view.html?file=materi/week-11/materi-10.md) | Menerapkan ke Semua Halaman | 35 menit |
| [11](view.html?file=materi/week-11/materi-11.md) | Penutup: Ringkasan, Diskusi, Quiz, Tugas | 35 menit |

---

## Cara Membaca Modul Ini (Recap)

Sama seperti minggu-minggu sebelumnya: baca sedikit → coba sendiri → lanjut. Pola **Latihan Cepat (Project Personal) → Terapkan ke Project Kamu (Project UMKM)** tetap berlanjut.

## Titik Balik Terbesar Semester: Server-Side Programming Dimulai

Sepuluh minggu terakhir, SEMUA yang kalian bangun berjalan di BROWSER (client-side) — HTML, CSS, JavaScript. Minggu ini kita masuk ke sisi LAIN dari web development: **PHP**, bahasa yang berjalan di SERVER, SEBELUM halaman dikirim ke browser. Ingat konsep client-side vs server-side dari **W01 Bagian 6** — sekarang kalian akhirnya jadi "koki" dalam analogi restoran (**W01 Bagian 4**), bukan cuma "pelanggan yang melihat menu".

Minggu ini kita SEKALIGUS memecahkan masalah yang sudah lama mengganggu: **nav dan footer yang harus di-copy-paste ke SETIAP halaman** (dikeluhkan sejak **W02 Bagian 10**, disinggung lagi di **W05, W09**) — dengan `include`/`require`, nav dan footer ditulis **SEKALI**, dipakai di SEMUA halaman.

> 🖼️ **Progress Proyek Referensi Minggu Ini** — "Kedai Kopi Nusantara" migrasi TOTAL dari `.html` ke `.php` — nav dan footer sekarang cuma ada di SATU file, dipakai lewat `include` di 10 halaman. Katalog di-render dari array PHP (bukan lagi JSON+JavaScript, walau konsepnya mirip W10).
>
> ![Screenshot struktur folder VS Code menunjukkan folder includes/ berisi header.php dan footer.php, dipakai oleh semua halaman .php lain](placeholder-w11-struktur-includes.png)

## Learning Outcomes

Setelah mengikuti perkuliahan minggu ini, mahasiswa mampu:
1. Menulis sintaks dasar PHP (variabel, tipe data, operator)
2. Memakai array dan array asosiatif PHP
3. Memakai struktur kontrol PHP (if/else, foreach)
4. Menerapkan `include`/`require` untuk menghilangkan duplikasi kode
5. Me-render daftar produk dari array PHP memakai `foreach`

---

# LANGKAH 1 — KENALAN PHP & CARA KERJANYA DI SERVER (20 menit)

## Recap: Kenapa PHP, Bukan Sekadar HTML Statis

Ingat dari **W01 Bagian 6** — kode client-side (HTML/CSS/JS) BISA DILIHAT siapa saja lewat `Ctrl+U`. Kode server-side (PHP) TIDAK PERNAH terlihat — yang sampai ke browser cuma HASIL AKHIRNYA (HTML biasa). PHP berjalan di server SEBELUM halaman dikirim, memungkinkan logika yang TIDAK BISA (atau tidak aman) dilakukan di browser: mengambil data dari database, memvalidasi data sensitif, melindungi halaman dengan login.

## Membuktikan Lagi: `http://localhost/` vs `file:///`

Ingat pembuktian dari **W01 Bagian 8** — file `.php` HARUS diakses lewat `http://localhost/` (Laragon menjalankan Apache+PHP), TIDAK BISA lewat `file:///`. Minggu ini kalian akan BENAR-BENAR bergantung pada ini setiap hari.

**Coba sekarang:** pastikan Laragon menyala (Start All), buka `http://localhost/<nama-proyek>/` — pastikan project UMKM kalian (masih `.html` untuk sekarang) tetap berjalan normal.

## Anatomi Tag PHP

```php
<?php
  // Kode PHP ditulis DI SINI, di antara tag pembuka dan penutup
  echo "Halo dari PHP!";
?>
```

`<?php` membuka blok kode PHP, `?>` menutupnya — APAPUN di LUAR tag ini (termasuk HTML biasa) diperlakukan sebagai teks/HTML apa adanya, dikirim LANGSUNG ke browser tanpa diproses. Inilah kekuatan PHP: bisa **DICAMPUR** bebas dengan HTML dalam SATU file.

```php
<!DOCTYPE html>
<html lang="id">
<body>
  <h1>Selamat Datang</h1>
  <?php
    echo "<p>Sekarang jam server: " . date("H:i:s") . "</p>";
  ?>
  <p>Ini teks HTML biasa lagi.</p>
</body>
</html>
```

**Coba sekarang:** buat file `test.php` di folder `dpw` (folder latihan dari W01), isi dengan kode di atas, akses lewat `http://localhost/dpw/test.php` — perhatikan jam SERVER muncul (bukan jam komputer kalian, walau biasanya sama).

## Latihan Cepat (Project Personal)

**Coba sekarang** di folder `dpw`, buat `salam-server.php`:
```php
<?php
  echo "Halo, ini disapa langsung dari server PHP!";
?>
```
Akses lewat `http://localhost/dpw/salam-server.php` — lalu coba `Ctrl+U` (View Page Source), perhatikan yang muncul HANYA hasil `echo`-nya, BUKAN kode `<?php ... ?>` — buktikan lagi prinsip dari W01 Bagian 6.

## Terapkan ke Project Kamu

**Coba sekarang**, di root folder project UMKM kalian, buat file uji `test.php` sederhana untuk memastikan PHP benar-benar berjalan:
```php
<?php
  echo "PHP aktif di project " . "Nama Usaha Kamu";
?>
```
Akses lewat `http://localhost/<nama-proyek>/test.php`, pastikan berhasil, lalu HAPUS file ini (cuma untuk tes).

### 🧩 Cek Pemahaman

**1. Kenapa kode PHP tidak pernah bisa dilihat lewat `Ctrl+U` di browser?**
- a) Karena PHP dienkripsi
- b) PHP dijalankan di SERVER sebelum halaman dikirim; yang sampai ke browser cuma HASIL AKHIRNYA (HTML biasa)
- c) Browser memblokir kode PHP
- d) PHP tidak menghasilkan HTML

**2. Apa yang terjadi pada teks/HTML yang ditulis DI LUAR tag `<?php ?>`?**
- a) Diabaikan sepenuhnya
- b) Diperlakukan sebagai HTML/teks biasa, dikirim langsung ke browser tanpa diproses PHP
- c) Menyebabkan error
- d) Dianggap komentar

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — PHP adalah bahasa SERVER-SIDE; ia diproses dan dieksekusi di server, dan browser hanya menerima OUTPUT/HASIL dari eksekusi itu, bukan kode sumbernya.
2. **b)** — apapun di luar tag `<?php ... ?>` diperlakukan PERSIS seperti HTML biasa, dikirim apa adanya ke browser — inilah yang memungkinkan PHP dan HTML "dicampur" bebas dalam satu file.

</details>

> 🎯 **Milestone 1:** Kalian sudah membuktikan sendiri PHP berjalan di server dan kodenya tidak pernah terlihat browser — fondasi yang sudah dibuktikan konsepnya sejak W01, sekarang benar-benar dipraktikkan.

---

## ➡️ Lanjut ke Bagian 2

Sekarang kita pelajari sintaks dasar PHP — variabel, echo, dan cara menulis kode di dalamnya.

**[Lanjut ke Bagian 2: Sintaks Dasar PHP →](view.html?file=materi/week-11/materi-2.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 11, Bagian 1/11</i></p>
