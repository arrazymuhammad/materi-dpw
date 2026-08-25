# MATERI KULIAH: MINGGU 13 - CONNECTING PHP TO MYSQL WITH PDO: MENAMPILKAN DATA ASLI

**Mata Kuliah:** IFK1317 - Desain dan Pemrograman Web 1
**Program Studi:** Teknologi Informasi
**Institusi:** Politeknik Negeri Ketapang (POLITAP)
**Minggu ke-13 dari 16 | Durasi: 6 jam (360 menit)**

---

📍 **Bagian 1 dari 11** — Minggu ini dipecah jadi 11 bagian berurutan. Ikuti dari Bagian 1, jangan loncat.

**Daftar Isi Minggu 13:**

| Bagian | Isi | Durasi |
|--------|-----|--------|
| 1 (halaman ini) | Kenapa PDO, Bukan Cara Lama | 25 menit |
| 2 | Membuat Koneksi PDO | 35 menit |
| 3 | Query SELECT Pertama Lewat PDO | 40 menit |
| 4 | Mengganti Array Statis dengan Data Asli | 40 menit |
| 5 | Prepared Statements: Kenapa Penting | 35 menit |
| 6 | Detail Produk Dinamis lewat `$_GET` | 40 menit |
| 7 | Menerapkan ke Semua Halaman Publik | 35 menit |
| 8 | Menerapkan ke Halaman Admin | 35 menit |
| 9 | Debugging Koneksi & Query | 25 menit |
| 10 | Terapkan ke Project Kamu | 25 menit |
| 11 | Penutup: Ringkasan, Diskusi, Quiz, Tugas | 35 menit |

---

## Cara Membaca Modul Ini (Recap)

Sama seperti minggu-minggu sebelumnya: baca sedikit → coba sendiri → lanjut. Minggu ini kita KEMBALI menulis kode PHP (setelah W12 murni GUI) — bedanya sekarang PHP akan benar-benar **berbicara** dengan database yang sudah kalian bangun minggu lalu.

## Titik Balik Ketiga Semester: PHP dan MySQL Akhirnya Terhubung

Ingat urutan tiga minggu terakhir: **W11** memindahkan kode dari `.html` ke `.php` (tapi datanya masih array statis), **W12** membangun database sungguhan lewat GUI (tapi PHP belum tahu database itu ada). Minggu ini kedua dunia itu **disambungkan**: kode PHP kalian akan mengirim query SQL ke MySQL dan menampilkan HASIL SUNGGUHANNYA — bukan lagi `$data_produk` yang ditulis tangan.

> 🖼️ **Progress Proyek Referensi Minggu Ini** — Semua halaman yang sebelumnya membaca `$data_produk` dari `includes/data-produk.php` (array statis) sekarang membaca LANGSUNG dari tabel `produk` di database `kedai_kopi_nusantara` lewat PDO. `detail-produk.php` yang sejak W11 sengaja statis (satu produk contoh saja, tanpa `$_GET`) sekarang benar-benar dinamis — link "Lihat Detail" dari katalog membawa `?id=X` dan menampilkan produk yang SESUAI. Dashboard admin: `$total_kategori` yang di W11 sengaja di-hardcode `4` (dengan catatan "otomatis mulai W12") sekarang benar-benar dihitung lewat query `COUNT(DISTINCT kategori)`.
>
> *(Gambar: Screenshot halaman katalog identik tampilannya dengan minggu lalu, tapi Console/View Source menunjukkan data berasal dari query database - akan diisi nanti)*

## Kenapa PDO, Bukan `mysqli` atau `mysql_*` Lama

PHP punya BEBERAPA cara menyambung ke MySQL sepanjang sejarahnya:

| Cara | Status | Kenapa Kita PAKAI/TIDAK |
|---|---|---|
| `mysql_*` (fungsi lama seperti `mysql_query()`) | **DIHAPUS TOTAL** dari PHP sejak versi 7 | Tidak bisa dipakai lagi sama sekali di PHP modern |
| `mysqli_*` | Masih ada, tapi HANYA untuk MySQL | Bekerja, tapi kurang fleksibel |
| **PDO (PHP Data Objects)** | Standar modern | **DIPAKAI semester ini** — sintaksnya konsisten, mendukung banyak jenis database (walau kita cuma pakai MySQL), dan API-nya berorientasi objek yang rapi |

**Kita pakai PDO untuk SEMUA koneksi database mulai minggu ini sampai akhir semester** — konsisten, satu cara, tidak dicampur dengan `mysqli`.

## Recap: Client-Side vs Server-Side, Sekarang dengan Database

Perluas lagi analogi restoran dari W01/W11: kalau W11 membuat kalian jadi "koki" yang meracik dari resep di kepala (array PHP), minggu ini koki itu akhirnya punya **akses ke gudang bahan baku sungguhan** (database) — bukan lagi mengandalkan hafalan resep yang ditulis di kertas.

### 🧩 Cek Pemahaman

**1. Kenapa PDO dipilih dibanding `mysqli` untuk semester ini?**
- a) `mysqli` sudah dihapus dari PHP
- b) PDO menyediakan API konsisten & berorientasi objek yang rapi, jadi standar yang dipakai di seluruh materi
- c) PDO lebih cepat secara signifikan
- d) `mysqli` tidak mendukung MySQL

**2. Sebelum minggu ini, dari mana `$data_produk` yang ditampilkan katalog berasal?**
- a) Query database langsung
- b) Array PHP statis yang ditulis manual di `includes/data-produk.php` (W11)
- c) File JSON yang di-fetch JavaScript
- d) Input pengguna lewat form


**Jawaban:**
1. **b)** — alasan utama BUKAN soal "lebih cepat", tapi konsistensi & kerapian API; `mysqli_*` sendiri masih berfungsi, tapi PDO dipilih sebagai standar tunggal semester ini supaya tidak membingungkan dengan dua gaya sintaks berbeda.
2. **b)** — sejak W11, katalog dirender dari `$data_produk`, array asosiatif yang ditulis LANGSUNG di kode PHP — bukan dari database, walau database-nya sudah ada sejak W12.


> 🎯 **Milestone 1:** Kalian paham KENAPA PDO dipilih dan APA yang akan berubah minggu ini — data akan datang dari MySQL sungguhan, bukan lagi kode PHP statis.

---

**Lanjut ke Bagian 2: Membuat Koneksi PDO →**
