📍 **Bagian 11 dari 11** — Minggu 14: CRUD Lengkap: Create, Read, Update & Delete — Menghidupkan Halaman Manage
[← Bagian 10](view.html?file=materi/week-14/materi-10.md) | [Daftar Isi](view.html?file=materi/week-14/materi.md)

---

# PENUTUP MINGGU 14 (35 menit)

## Ringkasan

Minggu paling PADAT semester ini — halaman admin AKHIRNYA hidup sepenuhnya:

1. **Peta CRUD** — Read sudah tuntas W13, minggu ini fokus tiga operasi tulis
2. **Create** — `$_POST`, `INSERT` + prepared statement, pola Post/Redirect/Get (PRG) + `exit;`
3. **Validasi Server-Side** — `trim()`, `strlen()`, `is_numeric()`, array `$error[]`, TIDAK PERNAH cukup hanya `required` HTML
4. **Pesan Sukses** — `isset($_GET['sukses'])`, dipakai ulang untuk tambah/ubah/hapus
5. **Update: Pre-fill** — `SELECT` berdasar `id`, `value="..."` dan `selected` dinamis, ternary operator
6. **Update: Proses** — `UPDATE ... WHERE id = ?`, urutan placeholder krusial, `SELECT` pre-fill dipindah setelah blok POST
7. **Delete** — `admin/hapus-produk.php` (action handler murni tanpa tampilan), `window.location.href` menyambungkan `confirm()` ke aksi sungguhan
8. **Audit End-to-End** — satu produk, dari Create sampai Delete, badge status "bereaksi otomatis" sebagai bukti arsitektur yang baik

## Diskusi Kelas

1. Bandingkan perasaan kalian melihat halaman admin W06 yang dulu "cuma tampilan" — sekarang benar-benar mengubah data sungguhan. Bagian mana yang terasa paling memuaskan?
2. Diskusikan pola Post/Redirect/Get — ceritakan (atau bayangkan) skenario nyata di mana "submit form dua kali karena refresh" bisa jadi masalah serius (contoh: transaksi pembayaran, pendaftaran akun).
3. Refleksikan Bagian 9: kenapa fakta bahwa `tentukanStatusStok()` "otomatis bereaksi" tanpa disentuh adalah bukti KUALITAS desain kode, bukan kebetulan?
4. Diskusikan celah keamanan yang disadari di Bagian 10 (admin belum terproteksi) — apa risiko NYATA kalau ini dibiarkan sampai project benar-benar dipakai publik?

## Kesalahan Umum Minggu Ini

1. **Lupa `exit;` setelah `header("Location: ...")`** — kode di bawahnya tetap jalan, response jadi rusak
2. **Urutan nilai `execute([...])` tertukar** dari urutan placeholder `?` di query — data masuk ke kolom yang salah
3. **Lupa `WHERE id = ?` pada `UPDATE`/`DELETE`** — mengubah/menghapus SEMUA baris (ingat peringatan W12)
4. **Hanya mengandalkan validasi HTML** (`required`), tanpa validasi server-side PHP
5. **Lupa menyertakan `?id=` pada `action` form Edit** — server tidak tahu produk mana yang sedang diproses
6. **`window.location.href` diletakkan di LUAR `if (yakin)`** — pembatalan konfirmasi tidak lagi berfungsi

## Best Practice

1. SELALU pola Post/Redirect/Get untuk operasi tulis lewat form
2. SELALU validasi ulang di server, TIDAK PERNAH percaya validasi client-side saja
3. Kumpulkan SEMUA error validasi sebelum menampilkan ke pengunjung, jangan berhenti di error pertama
4. Pastikan urutan `execute([...])` PERSIS sesuai urutan placeholder query
5. File "action handler" murni (seperti `hapus-produk.php`) tidak perlu memuat template tampilan

## Mini Challenge (Opsional, Bonus Poin Keaktifan)

Tambahkan validasi TAMBAHAN di form Tambah/Edit: cek apakah `nama` produk yang diinput SUDAH ADA di database (query `SELECT COUNT(*) FROM produk WHERE nama = ?`, kalau hasilnya lebih dari 0 berarti duplikat) — kalau ya, tambahkan pesan error "Nama produk sudah dipakai, gunakan nama lain."

## Quiz

### Pilihan Ganda (10 soal)

1. Superglobal PHP untuk menangkap data form `method="POST"` adalah...
   a) `$_GET` b) `$_POST` c) `$_FORM` d) `$_REQUEST_DATA`

2. Kondisi yang memastikan kode pemrosesan form HANYA berjalan saat form dikirim adalah...
   a) `if ($_GET)` b) `if ($_SERVER['REQUEST_METHOD'] === 'POST')` c) `if (isset($_POST))` selalu cukup tanpa syarat lain d) Tidak perlu kondisi apa pun

3. Fungsi PHP untuk memeriksa apakah suatu nilai berupa angka adalah...
   a) `is_string()` b) `is_numeric()` c) `intval()` d) `number_format()`

4. Pola yang mencegah data ter-INSERT dua kali akibat Refresh browser disebut...
   a) MVC b) Post/Redirect/Get (PRG) c) REST d) AJAX

5. Setelah `header("Location: ...")`, baris berikutnya yang WAJIB ditulis adalah...
   a) `return;` b) `exit;` c) `break;` d) Tidak perlu apa pun

6. Placeholder posisi (`?`) pada prepared statement dicocokkan dengan nilai `execute()` berdasarkan...
   a) Nama variabel b) Urutan kemunculan c) Tipe data d) Panjang string

7. Kenapa validasi HTML (`required`) saja tidak cukup untuk keamanan?
   a) HTML tidak mendukung validasi b) Bisa dilewati (JS dimatikan, request langsung ke server) c) `required` hanya bekerja di satu browser d) Validasi HTML memperlambat halaman

8. File seperti `admin/hapus-produk.php` yang tidak menampilkan HTML apa pun disebut sebagai...
   a) Template b) Action handler murni c) API endpoint RESTful d) Middleware

9. `window.location.href = tombol.href;` di dalam `if (yakin)` berfungsi untuk...
   a) Menghapus data langsung dari JS b) Memindahkan browser secara manual ke tujuan link, HANYA setelah konfirmasi disetujui c) Membatalkan aksi d) Validasi form

10. Kenapa `tentukanStatusStok()` otomatis "bereaksi" terhadap perubahan stok tanpa diubah kodenya?
    a) Kebetulan b) Karena ia hanya bergantung pada NILAI yang diterima, tidak peduli dari mana asalnya c) Karena ada AJAX otomatis d) Karena PHP me-refresh function secara berkala

**Kunci:** 1-b, 2-b, 3-b, 4-b, 5-b, 6-b, 7-b, 8-b, 9-b, 10-b

### Benar/Salah (5 soal)

1. Validasi server-side tetap diperlukan walau form sudah punya `required` di HTML. **(Benar)**
2. `UPDATE`/`DELETE` tanpa `WHERE id = ?` hanya memengaruhi satu baris yang "terdekat". **(Salah)**
3. Pola Post/Redirect/Get mencegah data ter-submit dua kali akibat refresh browser. **(Benar)**
4. `admin/hapus-produk.php` WAJIB memuat `includes/header.php` karena semua halaman admin harus konsisten. **(Salah)**
5. Field `stok` perlu ditambahkan ke form Tambah/Edit Produk karena kolom itu memang ada di skema tabel `produk`. **(Benar)**

### Uraian Singkat (5 soal)

1. Jelaskan alur lengkap Post/Redirect/Get (PRG) dan masalah apa yang dicegahnya.
2. Jelaskan kenapa validasi server-side tetap wajib ada walau form HTML sudah punya `required`/`minlength`.
3. Jelaskan bagaimana `admin/edit-produk.php` bisa berfungsi ganda: menampilkan form ter-pre-fill (GET) DAN memproses perubahan (POST) dalam SATU file yang sama.
4. Jelaskan bagaimana konfirmasi JavaScript `confirm()` disambungkan ke aksi hapus PHP yang sungguhan, termasuk peran `preventDefault()` dan `window.location.href`.
5. Jelaskan kenapa fakta bahwa `tentukanStatusStok()` otomatis "ikut bereaksi" terhadap data yang diubah CRUD minggu ini adalah bukti desain kode yang baik.

**Kunci Jawaban Uraian:**
1. Setelah form POST diproses dan operasi tulis berhasil, server mengirim instruksi redirect (`header("Location: ...")` + `exit;`) ke halaman lain via GET; kalau pengunjung refresh SETELAH ini, yang di-refresh adalah halaman GET (aman), bukan form POST-nya lagi — mencegah data terkirim/ter-INSERT berulang kali secara tidak sengaja.
2. Validasi client-side (HTML) hanya berlaku bagi pengguna yang memakai form secara normal di browser; siapa pun bisa melewatinya (matikan JS, kirim request langsung) — validasi server-side adalah satu-satunya lapisan yang benar-benar tidak bisa dihindari sebelum data masuk ke database.
3. File itu mengecek `$_SERVER['REQUEST_METHOD']` — kalau `POST` (form dikirim), ia memproses `UPDATE` lalu redirect; kalau bukan (halaman dibuka biasa via GET, atau validasi gagal sehingga "jatuh" ke bawah), ia menjalankan `SELECT` untuk mengambil data terbaru dan menampilkan form yang sudah terisi (pre-fill).
4. `preventDefault()` mencegah link langsung membuka halaman tujuannya secara otomatis saat diklik; `confirm()` menampilkan dialog konfirmasi yang mengembalikan `true`/`false`; hanya jika hasilnya `true`, `window.location.href` dijalankan untuk memindahkan browser secara MANUAL ke URL `hapus-produk.php?id=...`, yang baru kemudian menjalankan `DELETE` sungguhan di sisi server.
5. Karena function itu ditulis untuk bergantung HANYA pada nilai yang diterima sebagai parameter (`$stok`), bukan pada bagaimana atau dari mana nilai itu berasal — prinsip ini (memisahkan logika dari sumber data) membuat perubahan pada SATU lapisan (data, lewat CRUD) otomatis "mengalir" dengan benar ke lapisan lain (logika tampilan) tanpa perlu penyesuaian manual di keduanya.

## Tugas Mandiri

**Tugas:** Selesaikan implementasi CRUD lengkap project UMKM kalian sesuai checklist Bagian 10, uji end-to-end, lalu commit progresnya.

**Langkah:**
1. Pastikan Create, Update, Delete semuanya berfungsi dengan prepared statement dan validasi server-side.
2. Jalankan skenario uji "satu produk, dari lahir sampai mati" (Bagian 9).
3. Pastikan pola PRG dan pesan sukses konsisten di ketiga operasi.
4. Commit progres:
```bash
git add .
git commit -m "Minggu 14: CRUD lengkap - form tambah/edit/hapus produk sungguhan"
```

**Rubrik Penilaian (skala 0-100):**

| Kriteria | Bobot | Indikator |
|----------|-------|-----------|
| Create berfungsi & aman | 25% | INSERT prepared statement, validasi, PRG |
| Update berfungsi & aman | 25% | Pre-fill benar, UPDATE prepared statement dengan WHERE benar |
| Delete berfungsi & aman | 25% | Konfirmasi tersambung ke DELETE sungguhan dengan WHERE benar |
| Konsistensi & audit | 25% | Pesan sukses konsisten, skenario end-to-end lolos tanpa error |

## Progress Proyek Semester

- [x] W01-W13: Frontend lengkap + PHP/templating + database + koneksi PDO
- [x] W14: CRUD lengkap — tambah, ubah, hapus produk sungguhan dari halaman admin
- [ ] W15: Authentication Dasar — melindungi halaman admin dengan login

## Persiapan Pertemuan Berikutnya (Minggu 15)

Minggu depan kita menutup celah keamanan yang disadari di Bagian 10: halaman admin akan DILINDUNGI, hanya bisa diakses setelah login. Sebelum datang minggu depan:
1. Pastikan CRUD project kalian sudah stabil dan lolos audit end-to-end (Bagian 9)
2. Ingat kembali struktur tabel — minggu depan kita akan membuat SATU tabel baru (`admin`) untuk menyimpan username & password (di-hash, bukan teks polos)
3. Review kembali `admin/login.php` (W06) — form-nya akan dipakai LANGSUNG, sama seperti form Tambah/Edit Produk yang sudah dihidupkan minggu ini

---

Selesai sudah Minggu 14 — halaman admin sekarang benar-benar hidup dan bisa mengelola produk sungguhan. Sampai jumpa di Minggu 15, saatnya melindungi semua ini dengan login.

[← Kembali ke Bagian 10](view.html?file=materi/week-14/materi-10.md) | [Daftar Isi](view.html?file=materi/week-14/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 14, Bagian 11/11</i></p>
