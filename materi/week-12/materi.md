# MATERI KULIAH: MINGGU 12 - MENGENAL DATABASE & PHPMYADMIN: MERANCANG TABEL PRODUK

**Mata Kuliah:** IFK1317 - Desain dan Pemrograman Web 1
**Program Studi:** Teknologi Informasi
**Institusi:** Politeknik Negeri Ketapang (POLITAP)
**Minggu ke-12 dari 16 | Durasi: 6 jam (360 menit)**

---

📍 **Bagian 1 dari 11** — Minggu ini dipecah jadi 11 bagian berurutan. Ikuti dari Bagian 1, jangan loncat.

**Daftar Isi Minggu 12:**

| Bagian | Isi | Durasi |
|--------|-----|--------|
| 1 (halaman ini) | Kenapa Data Harus Pindah ke Database | 25 menit |
| [2](view.html?file=materi/week-12/materi-2.md) | Kenalan phpMyAdmin via Laragon | 25 menit |
| [3](view.html?file=materi/week-12/materi-3.md) | Membuat Database Baru | 25 menit |
| [4](view.html?file=materi/week-12/materi-4.md) | Merancang Kolom: Tipe Data & Primary Key | 45 menit |
| [5](view.html?file=materi/week-12/materi-5.md) | Membuat Tabel `produk` lewat GUI | 40 menit |
| [6](view.html?file=materi/week-12/materi-6.md) | Mengisi Data Manual (Insert lewat GUI) | 35 menit |
| [7](view.html?file=materi/week-12/materi-7.md) | Query SELECT Dasar lewat Tab SQL | 40 menit |
| [8](view.html?file=materi/week-12/materi-8.md) | Query INSERT/UPDATE/DELETE lewat Tab SQL | 40 menit |
| [9](view.html?file=materi/week-12/materi-9.md) | Export Database: Bikin Cadangan `.sql` | 25 menit |
| [10](view.html?file=materi/week-12/materi-10.md) | Terapkan ke Project Kamu | 30 menit |
| [11](view.html?file=materi/week-12/materi-11.md) | Penutup: Ringkasan, Diskusi, Quiz, Tugas | 30 menit |

---

## Cara Membaca Modul Ini (Recap)

Sama seperti minggu-minggu sebelumnya: baca sedikit → coba sendiri → lanjut. Bedanya, minggu ini **BELUM ADA kode PHP baru** — kita kerja 100% lewat antarmuka grafis (GUI) phpMyAdmin dulu. Menyentuh kode PHP untuk menyambungkan ke database itu porsi **W13**. Minggu ini fondasinya: paham APA itu database relasional, BISA merancang tabel dengan benar, dan TERBIASA dengan phpMyAdmin sebagai alat kerja harian.

## Titik Balik Kedua Semester: Data Pindah dari Kode ke Database

Minggu lalu (W11) kita berhasil menghilangkan duplikasi nav/footer lewat `include`/`require` — tapi ada satu masalah yang BELUM tersentuh: `$data_produk` di `includes/data-produk.php` masih berupa **array PHP yang ditulis LANGSUNG di dalam kode**. Coba pikirkan konsekuensinya:

1. Mau tambah produk baru? Harus BUKA file `.php`, edit kode langsung, lalu upload ulang.
2. Siapa yang boleh mengedit kode? Cuma orang yang paham PHP — padahal idealnya admin toko (yang belum tentu bisa coding) juga harus bisa tambah produk sendiri lewat halaman `admin/tambah-produk.php` yang SUDAH kita bangun sejak W06.
3. Data makin banyak (100? 1000 produk?) — file PHP jadi RAKSASA dan lambat dibaca manusia.
4. Beberapa halaman butuh data yang SAMA (`index.php` produk unggulan, `katalog.php` semua produk) — sudah lumayan aman karena sama-sama `require` satu file, tapi tetap saja satu file itu bukan tempat yang tepat untuk "menyimpan data", cuma tempat menulis KODE.

> 🖼️ **Progress Proyek Referensi Minggu Ini** — Tabel `produk` resmi dibuat di MySQL lewat phpMyAdmin, diisi 5 baris data (identik dengan isi `data-produk.php` W11), plus file cadangan `database/kedai_kopi_nusantara.sql` yang bisa di-import ulang kapan saja. **Kode PHP project (`referensi/*.php`) BELUM berubah sama sekali minggu ini** — masih memakai `$data_produk` dari W11, karena koneksi PHP↔MySQL baru dibangun **W13**.
>
> ![Screenshot tabel produk di phpMyAdmin menampilkan struktur kolom dan 5 baris data](placeholder-w12-tabel-produk-phpmyadmin.png)

## Analogi: Dari Buku Catatan ke Lemari Arsip Kantor

Ingat analogi "koki vs pelanggan" dari W01 dan W11 untuk client-side vs server-side. Sekarang analogi baru untuk **kenapa butuh database**:

- **Array PHP statis** itu seperti resep ditulis di **secarik kertas** yang diselipkan di dalam buku masak — kalau mau ubah resep, harus buka buku, cari halamannya, tulis ulang dengan tangan.
- **Database** itu seperti **lemari arsip kantor** dengan laci-laci berlabel rapi — setiap laci (tabel) punya format formulir yang SAMA (kolom), setiap map di dalamnya (baris/record) adalah satu data lengkap. Siapa pun bisa buka laci, tambah map baru, cari map tertentu, ubah isi satu map — TANPA harus menulis ulang seluruh buku.

Database **relasional** (seperti MySQL yang dipakai Laragon) menyimpan data dalam bentuk **tabel**: kumpulan **baris** (row/record — satu entitas, misal satu produk) dan **kolom** (column/field — satu atribut dari entitas itu, misal `nama` atau `harga`). Kalian sudah TERBIASA dengan konsep ini — coba buka Microsoft Excel atau Google Sheets: satu sheet = satu tabel, satu baris = satu record, satu kolom = satu field. Database relasional pada dasarnya bekerja dengan logika yang SAMA, cuma jauh lebih kuat: bisa dicari, difilter, dan dihubungkan (relasi) dengan tabel lain jauh lebih cepat dan aman dibanding spreadsheet biasa.

## Tabel Perbandingan: Array PHP vs Tabel Database

| Aspek | Array PHP (`$data_produk`) | Tabel Database (`produk`) |
|---|---|---|
| Tempat penyimpanan | Di dalam file kode `.php` | Terpisah, di server MySQL |
| Siapa yang bisa edit | Cuma yang paham & akses kode | Siapa saja lewat form (nanti W14) |
| Perubahan butuh deploy ulang? | Ya, edit file lalu upload | Tidak — data berubah langsung di database |
| Skala besar (ribuan baris) | Lambat dibaca, file raksasa | Dirancang untuk jutaan baris |
| Bisa dicari/difilter otomatis? | Manual pakai kode PHP (`foreach`+`if`) | Bisa lewat query `SELECT ... WHERE ...` |
| Struktur data terjamin konsisten? | Tidak — bisa lupa isi satu field | Ya — kolom & tipe data didefinisikan sekali di awal |

### 🧩 Cek Pemahaman

**1. Apa masalah UTAMA menyimpan data produk sebagai array PHP statis di dalam kode, dibanding di database?**
- a) Array PHP tidak bisa menampung banyak data sama sekali
- b) Mengubah data berarti harus edit kode langsung — admin toko yang tidak paham coding tidak bisa menambah produk sendiri
- c) Array PHP tidak bisa dipakai di `foreach`
- d) PHP tidak mendukung array asosiatif

**2. Dalam analogi "lemari arsip kantor", apa yang disebut sebagai satu "laci"?**
- a) Satu baris data
- b) Satu kolom
- c) Satu tabel
- d) Satu database MySQL secara keseluruhan

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — masalah intinya BUKAN kapasitas atau sintaks, tapi SIAPA yang bisa mengubah data dan SEBERAPA MUDAH perubahan itu dilakukan tanpa menyentuh kode program.
2. **c)** — satu laci = satu tabel (kumpulan baris berformat sama); satu map di dalam laci = satu baris/record.

</details>

> 🎯 **Milestone 1:** Kalian sudah paham KENAPA data perlu pindah dari array PHP ke database — bukan karena array PHP "salah", tapi karena database menyelesaikan masalah skalabilitas dan siapa-boleh-mengubah-data yang akan jadi krusial begitu halaman admin (W06) benar-benar dihidupkan (W14).

---

## ➡️ Lanjut ke Bagian 2

Sekarang kita buka phpMyAdmin lewat Laragon dan berkenalan dengan antarmukanya.

**[Lanjut ke Bagian 2: Kenalan phpMyAdmin via Laragon →](view.html?file=materi/week-12/materi-2.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 12, Bagian 1/11</i></p>
