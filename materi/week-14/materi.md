# MATERI KULIAH: MINGGU 14 - CRUD LENGKAP: CREATE, READ, UPDATE & DELETE — MENGHIDUPKAN HALAMAN MANAGE

**Mata Kuliah:** IFK1317 - Desain dan Pemrograman Web 1
**Program Studi:** Teknologi Informasi
**Institusi:** Politeknik Negeri Ketapang (POLITAP)
**Minggu ke-14 dari 16 | Durasi: 6 jam (360 menit)**

---

📍 **Bagian 1 dari 11** — Minggu ini dipecah jadi 11 bagian berurutan. Ikuti dari Bagian 1, jangan loncat.

**Daftar Isi Minggu 14:**

| Bagian | Isi | Durasi |
|--------|-----|--------|
| 1 (halaman ini) | Recap & Rencana CRUD Penuh Minggu Ini | 20 menit |
| [2](view.html?file=materi/week-14/materi-2.md) | Create: Menangkap Form dengan `$_POST` | 35 menit |
| [3](view.html?file=materi/week-14/materi-3.md) | Create: INSERT + Post/Redirect/Get | 40 menit |
| [4](view.html?file=materi/week-14/materi-4.md) | Validasi Server-Side Sebelum Insert | 35 menit |
| [5](view.html?file=materi/week-14/materi-5.md) | Read: Pesan Sukses & Daftar yang Sudah Live | 20 menit |
| [6](view.html?file=materi/week-14/materi-6.md) | Update: Pre-fill Form Edit dari Database | 35 menit |
| [7](view.html?file=materi/week-14/materi-7.md) | Update: Memproses UPDATE | 35 menit |
| [8](view.html?file=materi/week-14/materi-8.md) | Delete: Menghapus Produk Sungguhan | 35 menit |
| [9](view.html?file=materi/week-14/materi-9.md) | Audit End-to-End Seluruh Siklus CRUD | 25 menit |
| [10](view.html?file=materi/week-14/materi-10.md) | Terapkan ke Project Kamu | 25 menit |
| [11](view.html?file=materi/week-14/materi-11.md) | Penutup: Ringkasan, Diskusi, Quiz, Tugas | 35 menit |

---

## Cara Membaca Modul Ini (Recap)

Sama seperti minggu-minggu sebelumnya: baca sedikit → coba sendiri → lanjut. Minggu ini SATU MINGGU PENUH untuk CRUD — padat, tapi pola yang berulang (Create dan Update memakai teknik yang MIRIP) membuatnya lebih cepat dipahami begitu operasi PERTAMA (Create) benar-benar dikuasai.

## Titik Balik Keempat Semester: Halaman Admin AKHIRNYA Hidup Sungguhan

Ingat W06 — halaman admin (`admin/tambah-produk.php`, `admin/edit-produk.php`, tombol Hapus di `admin/produk.php`) dibangun SEBAGAI TAMPILAN SAJA, dengan catatan eksplisit "belum ada logika, dijadwalkan hidup bertahap". W07/W09 menghidupkan tombol Hapus SECARA VISUAL (`confirm()` JavaScript, tapi belum benar-benar menghapus dari data). W13 membuat SEMUA halaman membaca data ASLI dari database. **Minggu ini, TERAKHIR dari empat tahap itu**: form Tambah benar-benar `INSERT`, form Edit benar-benar `UPDATE`, tombol Hapus benar-benar `DELETE` — database yang kalian bangun sejak W12 sekarang bisa diubah LANGSUNG dari browser, oleh admin toko, tanpa menyentuh kode sama sekali.

> 🖼️ **Progress Proyek Referensi Minggu Ini** — `admin/tambah-produk.php`, `admin/edit-produk.php`, dan tombol Hapus di `admin/produk.php` sepenuhnya FUNGSIONAL: tambah produk baru benar-benar muncul di katalog, edit benar-benar mengubah data, hapus benar-benar menghilangkan produk — SEMUA lewat form HTML yang SUDAH ADA sejak W06, tidak ada markup baru yang dibuat dari nol.
>
> ![Screenshot form Tambah Produk terisi, diikuti tampilan katalog yang langsung menunjukkan produk baru tersebut](placeholder-w14-tambah-produk-berhasil.png)

## Empat Operasi, Satu Pola Dasar

Ingat tabel CRUD dari W12 Bagian 8 (versi SQL manual):

| Operasi | Perintah SQL | Method HTTP Form | Halaman yang Dihidupkan |
|---|---|---|---|
| **C**reate | `INSERT INTO` | `POST` | `admin/tambah-produk.php` |
| **R**ead | `SELECT` | (link/navigasi biasa) | **Sudah selesai sejak W13** |
| **U**pdate | `UPDATE` | `POST` | `admin/edit-produk.php` |
| **D**elete | `DELETE` | (link + `confirm()`) | Tombol Hapus di `admin/produk.php` |

**Read** sengaja TIDAK dapat bagian materi baru minggu ini — itu sudah TUNTAS di W13 (data katalog & admin/produk.php sudah menampilkan data ASLI dari database). Minggu ini fokus PENUH ke tiga operasi TULIS: Create, Update, Delete — ketiganya WAJIB memakai prepared statement (ingat W13 Bagian 5), karena SEMUANYA menerima input dari pengguna lewat form.

### 🧩 Cek Pemahaman

**1. Kenapa minggu ini TIDAK ada bagian baru untuk operasi Read (SELECT)?**
- a) Read tidak penting dibanding operasi lain
- b) Read sudah tuntas dikerjakan di W13 — katalog dan admin/produk.php sudah menampilkan data database sungguhan
- c) Read akan dibahas di W15
- d) Read tidak butuh query SQL

**2. Kenapa SEMUA operasi CRUD minggu ini (Create, Update, Delete) WAJIB memakai prepared statement?**
- a) Karena lebih cepat dieksekusi
- b) Karena semuanya menerima input dari pengguna lewat form — celah SQL Injection (W13 Bagian 5) berlaku untuk SETIAP query yang melibatkan input luar, bukan cuma SELECT
- c) Hanya Create yang butuh, Update dan Delete tidak
- d) phpMyAdmin mengharuskan demikian

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — W13 sudah menuntaskan sisi BACA data (query SELECT lewat PDO, ditampilkan di semua halaman publik dan admin); minggu ini murni melanjutkan ke sisi TULIS yang belum tersentuh.
2. **b)** — prinsip dari W13 Bagian 5 berlaku UNIVERSAL: kapan pun nilai dari `$_GET`/`$_POST` masuk ke sebuah query SQL (apa pun jenis perintahnya — SELECT, INSERT, UPDATE, DELETE), prepared statement WAJIB dipakai untuk mencegah SQL Injection.

</details>

> 🎯 **Milestone 1:** Kalian paham PETA BESAR minggu ini — tiga operasi tulis (Create, Update, Delete) yang akan menghidupkan halaman admin yang sudah dibangun sejak W06.

---

## ➡️ Lanjut ke Bagian 2

Sekarang kita mulai dari Create — menangkap data yang dikirim form Tambah Produk lewat `$_POST`.

**[Lanjut ke Bagian 2: Create: Menangkap Form dengan $_POST →](view.html?file=materi/week-14/materi-2.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 14, Bagian 1/11</i></p>
