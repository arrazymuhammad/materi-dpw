📍 **Bagian 11 dari 11** — Minggu 13: Connecting PHP to MySQL with PDO: Menampilkan Data Asli
[← Bagian 10](view.html?file=materi/week-13/materi-10.md) | [Daftar Isi](view.html?file=materi/week-13/materi.md)

---

# PENUTUP MINGGU 13 (35 menit)

## Ringkasan

Minggu penyambungan: PHP dan MySQL akhirnya benar-benar "berbicara":

1. **Kenapa PDO** — standar modern, berorientasi objek, konsisten sepanjang semester
2. **Koneksi PDO** — DSN, `try-catch`, disimpan di `includes/koneksi.php`
3. **`query()` & `fetchAll(PDO::FETCH_ASSOC)`** — mengambil data, bentuknya identik array PHP W11
4. **Migrasi `includes/data-produk.php`** — SATU file diubah, SEMUA halaman ikut bermigrasi tanpa disentuh
5. **SQL Injection & Prepared Statements** — `prepare()`+`execute()` WAJIB untuk query dengan input pengguna
6. **Detail Produk Dinamis** — `$_GET['id']`, penanganan kasus tidak ditemukan
7. **Audit Halaman Publik** — end-to-end klik produk → detail benar
8. **Halaman Admin** — `COUNT(DISTINCT kategori)` menghidupkan hardcode W11, `$total_habis` SENGAJA tetap PHP
9. **Debugging** — pesan error umum PDO dan cara sistematis mendiagnosisnya

## Diskusi Kelas

1. Rasakan bedanya: bagaimana perasaan kalian melihat `detail-produk.php` yang dulu statis, sekarang benar-benar menampilkan produk BERBEDA sesuai yang diklik?
2. Diskusikan skenario SQL Injection dari Bagian 5 — kenapa celah ini begitu berbahaya walau "cuma" satu baris kode yang lupa memakai prepared statement?
3. Bandingkan keputusan Bagian 8: kenapa `$total_kategori` pantas diganti SQL tapi `$total_habis` TIDAK? Diskusikan kriteria "kapan sebaiknya pakai SQL vs kapan tetap pakai PHP" secara umum.
4. Ceritakan kesalahan/error PALING membingungkan yang kalian temui minggu ini — bagaimana akhirnya terpecahkan?

## Kesalahan Umum Minggu Ini

1. **Mencampur `$_GET`/`$_POST` langsung ke string query** tanpa prepared statement — celah SQL Injection
2. **Lupa urutan**: mengakses `$produk['nama']` SEBELUM memastikan `fetch()` berhasil menemukan baris
3. **Salah ketik nama database/tabel/kolom** — pesan error PDO sebenarnya cukup jelas kalau dibaca teliti
4. **Lupa `require_once "includes/koneksi.php";`** sebelum memakai `$pdo`
5. **Menduplikasi logika PHP yang sudah ada jadi query SQL** yang tidak perlu (kebalikan dari pelajaran Bagian 8)
6. **Data di database (W12) tidak sinkron** dengan yang diharapkan kode — migrasi jadi "terlihat" berubah tampilan

## Best Practice

1. SELALU `try-catch` di sekitar pembuatan koneksi PDO
2. SELALU prepared statement untuk query dengan input pengguna, TANPA KECUALI
3. Pisahkan sumber data (`includes/data-produk.php`) dari logika tampilan — manfaatnya terbukti lagi minggu ini
4. Pilih SQL vs PHP berdasarkan kesesuaian tugas, bukan "SQL selalu lebih baik" atau sebaliknya
5. `print_r()` hasil query sebelum dipakai HTML saat debugging
6. Selalu tangani kasus data tidak ditemukan (`if (!$produk)`) sebelum mengakses hasil `fetch()`

## Mini Challenge (Opsional, Bonus Poin Keaktifan)

Tambahkan fitur filter kategori di `katalog.php` versi PDO: query `SELECT * FROM produk WHERE kategori = ?` yang nilainya berasal dari `$_GET['kategori']` (misal `katalog.php?kategori=Kopi+Susu`), lengkap dengan prepared statement. Kalau `$_GET['kategori']` tidak ada, tampilkan SEMUA produk seperti biasa (`SELECT * FROM produk` tanpa `WHERE`).

## Quiz

### Pilihan Ganda (10 soal)

1. Cara modern dan konsisten yang dipakai semester ini untuk koneksi PHP-MySQL adalah...
   a) `mysql_connect()` b) `mysqli_connect()` c) PDO d) cURL

2. String yang mendeskripsikan jenis, lokasi, dan nama database untuk koneksi PDO disebut...
   a) URL b) DSN c) API Key d) Token

3. Fungsi PDO untuk mengambil SEMUA baris hasil query sekaligus adalah...
   a) `fetch()` b) `fetchAll()` c) `fetchOne()` d) `getAll()`

4. Celah keamanan yang terjadi saat input pengguna dicampur langsung ke string query disebut...
   a) XSS b) SQL Injection c) CSRF d) Buffer Overflow

5. Placeholder `?` atau `:nama` dalam query dipakai bersama fungsi...
   a) `query()` b) `prepare()` dan `execute()` c) `connect()` d) `fetchAll()`

6. `fetch()` mengembalikan `false` ketika...
   a) Query mengandung error sintaks b) Tidak ada baris yang cocok dengan kondisi WHERE c) Koneksi database terputus d) Tabel kosong total

7. `$_GET['id'] ?? null` menggunakan operator...
   a) Ternary b) Null coalescing c) Spread d) Optional chaining

8. `COUNT(DISTINCT kategori)` dipakai untuk...
   a) Menghitung total baris tabel b) Menghitung jumlah nilai UNIK pada kolom kategori c) Menghapus kategori duplikat dari database d) Mengurutkan kategori

9. Kenapa `$total_habis` W13 TETAP dihitung pakai `foreach`+`if` PHP, bukan SQL?
   a) SQL tidak bisa menghitung kondisi b) Logikanya sudah ada rapi sebagai function PHP, menggantinya jadi SQL akan menduplikasi logika yang sama c) PHP lebih cepat dari SQL d) Tidak ada alasan khusus

10. Pesan error "Connection refused" pada PDO biasanya menandakan...
    a) Query salah b) MySQL belum menyala c) Password salah d) Tabel tidak ada

**Kunci:** 1-c, 2-b, 3-b, 4-b, 5-b, 6-b, 7-b, 8-b, 9-b, 10-b

### Benar/Salah (5 soal)

1. Prepared statement WAJIB dipakai untuk SETIAP query yang melibatkan input dari `$_GET`/`$_POST`. **(Benar)**
2. Setelah migrasi ke PDO, kode `foreach ($data_produk as $produk)` di halaman-halaman lain harus ditulis ulang total. **(Salah)**
3. `fetchAll(PDO::FETCH_ASSOC)` mengembalikan array dengan nama kolom sebagai key. **(Benar)**
4. SQL Injection hanya bisa terjadi kalau memakai `mysqli`, tidak mungkin terjadi di PDO. **(Salah)**
5. Migrasi struktural yang benar (seperti ke PDO) seharusnya tidak mengubah tampilan yang dilihat pengunjung. **(Benar)**

### Uraian Singkat (5 soal)

1. Jelaskan mengapa migrasi `includes/data-produk.php` dari array statis ke query PDO tidak memaksa perubahan pada halaman-halaman lain yang memakainya.
2. Jelaskan apa itu SQL Injection dan bagaimana prepared statement mencegahnya.
3. Jelaskan perbedaan `fetch()` dan `fetchAll()`, sertakan contoh kasus pemakaian masing-masing.
4. Jelaskan kenapa `$total_kategori` cocok diganti query SQL sementara `$total_habis` sebaiknya tetap logika PHP.
5. Jelaskan langkah sistematis mendiagnosis error PDO, mulai dari membaca pesan error sampai memverifikasi data dengan `print_r()`.

**Kunci Jawaban Uraian:**
1. Karena halaman-halaman lain hanya bergantung pada BENTUK variabel `$data_produk` (array of associative arrays), bukan cara ia diperoleh; selama bentuknya tetap konsisten, mengganti sumbernya (dari kode statis ke hasil query) tidak memengaruhi kode yang memakainya.
2. SQL Injection terjadi ketika input pengguna dicampur langsung ke string query sehingga bisa mengubah perintah SQL yang sebenarnya dijalankan; prepared statement mencegahnya dengan memisahkan struktur query (disiapkan lebih dulu) dari nilai input (diisikan terpisah lewat `execute()`), sehingga nilai apa pun selalu diperlakukan sebagai data murni, bukan bagian dari perintah.
3. `fetch()` mengambil SATU baris hasil, cocok saat kita tahu hasilnya paling banyak satu baris (misal cari produk berdasarkan id unik); `fetchAll()` mengambil SEMUA baris sekaligus jadi array, cocok untuk menampilkan daftar/list (misal seluruh katalog produk).
4. `COUNT(DISTINCT kategori)` adalah tugas agregasi sederhana yang memang dirancang untuk SQL; sedangkan logika status stok (`tentukanStatusStok()`) sudah tertulis rapi sebagai function PHP dengan banyak kondisi bercabang — menulis ulang logika yang sama di SQL akan menciptakan dua sumber logika yang harus dijaga tetap sinkron, melanggar prinsip DRY.
5. Baca pesan error dari atas ke bawah untuk menemukan jenis masalahnya (koneksi, nama tabel/kolom, dll), uji query yang bermasalah langsung di phpMyAdmin untuk memastikan query itu sendiri benar, lalu gunakan `print_r()` pada hasil query di kode PHP untuk memverifikasi data yang diterima sebelum menyalahkan bagian tampilan/HTML.

## Tugas Mandiri

**Tugas:** Selesaikan migrasi PDO project UMKM kalian sesuai checklist Bagian 10, lalu commit progresnya.

**Langkah:**
1. Pastikan `includes/koneksi.php` berhasil tersambung dan `includes/data-produk.php` sudah memakai query PDO.
2. Pastikan SEMUA halaman publik menampilkan data database dengan tampilan identik seperti sebelum migrasi.
3. Pastikan detail produk dinamis berdasar `?id=`, memakai prepared statement, menangani kasus tidak ditemukan.
4. Audit MENYELURUH — tidak ada error, alur end-to-end bekerja.
5. Commit progres:
```bash
git add .
git commit -m "Minggu 13: koneksi PDO - data produk dari database asli, detail dinamis"
```

**Rubrik Penilaian (skala 0-100):**

| Kriteria | Bobot | Indikator |
|----------|-------|-----------|
| Koneksi PDO & migrasi data | 25% | `includes/koneksi.php` benar, `data-produk.php` memakai query |
| Keamanan (prepared statement) | 30% | SEMUA query berinput pengguna memakai `prepare()`+`execute()` |
| Detail produk dinamis | 25% | `?id=` bekerja, kasus tidak ditemukan ditangani |
| Konsistensi & kerapian | 20% | Tampilan identik sebelum/sesudah, dashboard admin dihitung benar |

## Progress Proyek Semester

- [x] W01-W12: Frontend lengkap + PHP dasar/templating + database dibuat
- [x] W13: Koneksi PDO — data produk dari database asli, detail dinamis
- [ ] W14: CRUD Lengkap — menghidupkan form tambah/edit/hapus produk

## Persiapan Pertemuan Berikutnya (Minggu 14)

Minggu depan kita menghidupkan SEPENUHNYA halaman admin yang sejak W06 baru berupa tampilan: form Tambah Produk akan benar-benar `INSERT` ke database, form Edit akan `UPDATE`, tombol Hapus akan `DELETE` sungguhan. Sebelum datang minggu depan:
1. Pastikan koneksi PDO project kalian benar-benar stabil (tidak ada error tersisa)
2. Review kembali sintaks `INSERT`/`UPDATE`/`DELETE` manual dari W12 Bagian 8 — pola SQL-nya akan dipakai lagi, kali ini lewat kode PHP dengan prepared statement
3. Pastikan halaman `admin/tambah-produk.php` dan `admin/edit-produk.php` (W06) formnya masih lengkap dan `name` setiap input-nya jelas — akan langsung dipakai menangkap `$_POST`

---

Selesai sudah Minggu 13 — PHP dan MySQL akhirnya benar-benar terhubung. Sampai jumpa di Minggu 14, saatnya admin BENAR-BENAR bisa mengelola produk dari browser.

[← Kembali ke Bagian 10](view.html?file=materi/week-13/materi-10.md) | [Daftar Isi](view.html?file=materi/week-13/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 13, Bagian 11/11</i></p>
