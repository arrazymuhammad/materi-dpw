# UAS: FINAL PROJECT PRESENTATION & CODE DEFENSE

**Mata Kuliah:** IFK1317 - Desain dan Pemrograman Web 1
**Program Studi:** Teknologi Informasi
**Institusi:** Politeknik Negeri Ketapang (POLITAP)
**Minggu ke-16 dari 16 | Ujian Akhir Semester**

---

## Deskripsi

Ini adalah pertemuan TERAKHIR semester. Kalian akan mempresentasikan dan mempertahankan (code defense) **project UMKM** yang dibangun sejak W01 — dimulai dari kickoff & Laragon (W01), struktur HTML semantik (W02), styling dan Tailwind (W03-W06), interaktivitas JavaScript (W07, W09-W10), lalu dihidupkan penuh dengan PHP, MySQL, CRUD, dan Authentication (W11-W15). Tidak ada materi baru minggu ini — murni demo, tanya-jawab teknis (code defense), dan penutup semester dengan jembatan eksplisit ke DPW2 (Laravel).

## Learning Outcomes

1. Mendemonstrasikan seluruh fitur aplikasi web yang sudah dibangun secara live.
2. Menjelaskan arsitektur sistem (frontend, PHP server-side, database) dan alur request.
3. Mempertahankan (defense) keputusan teknis yang diambil sepanjang semester saat ditanya.
4. Merefleksikan proses pengembangan 16 minggu dan menyusun rencana lanjutan.

---

## Checklist Fitur yang Harus Bisa Didemokan

Ini adalah checklist KUMULATIF dari SELURUH semester — pastikan SEMUA poin berikut benar-benar berfungsi di project kalian sebelum hari-H (rujuk kembali ke checklist "Terapkan ke Project Kamu" di setiap minggu kalau ada yang belum tuntas):

### Halaman Publik (W02-W05, W07, W09-W11, W13)
- [ ] Beranda, Menu/Katalog, Detail Produk (dinamis via `?id=`), Tentang, Kontak — kelimanya `.php`, memakai `include`/`require` untuk nav & footer
- [ ] Data produk berasal dari DATABASE MySQL asli lewat PDO (bukan array PHP statis, bukan JSON)
- [ ] Interaktivitas JS bekerja: menu mobile, dark mode toggle, modal galeri, tab, accordion
- [ ] Responsif penuh di mobile, tablet, desktop (Tailwind)

### Halaman Admin (W06, W11, W13-W15)
- [ ] `admin/login.php` memverifikasi username+password sungguhan (`password_verify()`)
- [ ] SEMUA halaman admin (dashboard, produk, tambah, edit) TIDAK BISA diakses tanpa login (teruji lewat Mode Penyamaran)
- [ ] Dashboard menampilkan statistik yang benar-benar dihitung dari database
- [ ] CRUD penuh: Tambah produk (`INSERT`), Edit produk (`UPDATE`, ter-pre-fill), Hapus produk (`DELETE`, dengan konfirmasi) — SEMUA benar-benar mengubah database
- [ ] Logout menghancurkan session dengan benar

### Keamanan (W13-W15)
- [ ] SEMUA query berinput pengguna memakai prepared statement
- [ ] Password admin tersimpan sebagai hash, BUKAN teks polos
- [ ] Validasi server-side ada di SEMUA form (bukan cuma `required` HTML)

### Database (W12-W13)
- [ ] File cadangan `.sql` (export phpMyAdmin) tersimpan di folder `database/` project
- [ ] Minimal 5 baris data produk realistis (bukan "test123")

---

## Timeline Presentasi (UAS)

| Waktu | Aktivitas |
|-------|-----------|
| 07:30 - 08:00 | Setup alat & pastikan Laragon (Apache + MySQL) menyala di laptop presentasi |
| 08:00 - 08:10 | Pembukaan UAS & penjelasan kriteria penilaian |
| 08:10 - 10:00 | Sesi 1: Kelompok 1-4 (masing-masing 25 menit: 15 demo + 10 tanya jawab/code defense) |
| 10:00 - 10:15 | *Break* |
| 10:15 - 11:45 | Sesi 2: Kelompok 5-8 |
| 11:45 - 12:00 | Penutupan, refleksi kelas, pengumuman, jembatan ke DPW2 |

## Alur Presentasi (15 Menit + 10 Menit Code Defense)

### Tahap 1: Judul & Studi Kasus (2 menit)
Judul project, nama tim, tema UMKM yang dipilih, masalah apa yang diselesaikan, siapa target penggunanya (pemilik toko/admin vs pengunjung/calon pembeli).

### Tahap 2: Arsitektur (2 menit)
Tunjukkan struktur folder di VS Code. Jelaskan alur request singkat: **Browser → Laragon (Apache) → PHP → MySQL (lewat PDO) → HTML dikirim balik ke Browser**. Sebutkan SATU tabel `produk` (+ `admin`) yang jadi jantung seluruh sistem.

### Tahap 3: Live Demo (8 menit) — Skrip yang Disarankan

```
1. Buka http://localhost/<nama-proyek>/ — tunjukkan Beranda
2. Buka Menu/Katalog — tunjukkan data ASLI dari database, bukan hardcode
3. Klik "Lihat Detail" salah satu produk — tunjukkan URL berubah (?id=...)
   dan konten menyesuaikan produk yang diklik
4. Coba akses admin/dashboard.php LANGSUNG (tanpa login) — tunjukkan
   otomatis dialihkan ke halaman login (proteksi bekerja)
5. Login sebagai admin
6. Dashboard: tunjukkan statistik (total produk, stok habis, kategori)
   dihitung otomatis dari database
7. Kelola Produk: Tambah produk baru → tunjukkan muncul di katalog publik
8. Edit produk yang sama → ubah harga/stok → tunjukkan perubahan
   ter-refleksi di katalog DAN badge status stok
9. Hapus produk itu → konfirmasi → tunjukkan hilang dari katalog
10. Logout → coba akses admin/produk.php lagi → tunjukkan dialihkan ke login
11. Responsive test: F12 → Device Toolbar → tunjukkan mobile/tablet/desktop
12. Toggle dark mode
```

### Tahap 4: Penjelasan Kode (3 menit)
Tunjukkan 1-2 potongan kode kunci di VS Code:
- `includes/koneksi.php` + `includes/data-produk.php` — bagaimana PDO menyambungkan ke database
- SATU contoh prepared statement (misal di `admin/tambah-produk.php`) — jelaskan KENAPA (bukan cuma APA)
- `admin/includes/proteksi.php` — bagaimana satu file melindungi semua halaman admin

### Tahap 5: Kendala & Solusi (lisan, tanpa slide tambahan)
Siapkan 2-3 kendala nyata yang dihadapi sepanjang semester dan cara menyelesaikannya — penguji menghargai kejujuran dan proses berpikir, bukan cuma hasil akhir yang mulus.

## Sesi Code Defense (10 Menit) — Contoh Pertanyaan

Siapkan diri untuk pertanyaan seputar KEPUTUSAN TEKNIS, bukan cuma "cara pakai fitur":
- *Kenapa data produk dipindah dari array PHP (W11) ke database (W13)? Apa untungnya?*
- *Apa itu prepared statement dan kenapa wajib dipakai untuk query yang menerima input pengguna?*
- *Bagaimana cara kerja `password_hash()`/`password_verify()`? Kenapa tidak cukup pakai `md5()` atau menyimpan password apa adanya?*
- *Jelaskan alur session dari login sampai halaman admin bisa diakses.*
- *Kenapa `admin/includes/proteksi.php` tidak dipasang di `login.php` sendiri?*
- *Bagaimana cara menambahkan kolom baru ke tabel `produk`, dan file apa saja yang perlu disesuaikan?*
- *Apa perbedaan pola render W10 (JavaScript/`fetch()`) dengan W13 (PHP/PDO)? Kapan masing-masing lebih cocok dipakai?*

---

## Kriteria Penilaian UAS (20% Bobot Akhir)

| Aspek | Bobot | Kriteria |
|-------|-------|----------|
| **Fungsionalitas** | 30% | Seluruh fitur di Checklist berjalan tanpa error: data dari database, CRUD penuh, login/logout, proteksi admin |
| **Keamanan** | 20% | Prepared statement konsisten, password ter-hash, validasi server-side ada |
| **Kualitas Kode** | 20% | HTML semantik, PHP terstruktur (templating, pemisahan data/logika), database rapi |
| **UI/UX** | 10% | Tampilan konsisten, responsif di 3 ukuran layar, dark mode berfungsi |
| **Presentasi & Code Defense** | 15% | Penjelasan jelas, demo lancar, jawaban tanya-jawab menunjukkan PEMAHAMAN (bukan hafalan) |
| **Dokumentasi** | 5% | README.md project, SQL dump tersimpan di `database/` |

---

## Checklist Final Sebelum Presentasi

### Backend & Database
- [ ] Laragon (Apache + MySQL) menyala dan project bisa diakses via `http://localhost/<nama-proyek>/`
- [ ] Database di-export (`.sql` dump siap sebagai cadangan)
- [ ] Semua query berjalan tanpa error di Console/tampilan
- [ ] Login/logout berfungsi, halaman admin benar-benar terproteksi

### Frontend
- [ ] Navigasi berfungsi konsisten di semua halaman
- [ ] Responsif di HP dan laptop, tabel dengan `overflow-x-auto`
- [ ] Form dengan validasi client-side DAN server-side

### Presentasi
- [ ] Laptop + charger siap, Laragon sudah dites menyala sebelum sesi dimulai
- [ ] Slide presentasi singkat siap (opening, arsitektur, kesimpulan — demo dilakukan LANGSUNG di browser, bukan screenshot di slide)
- [ ] Skrip demo sudah dilatih sampai lancar tanpa membaca catatan
- [ ] Backup project di GitHub/USB kalau laptop bermasalah

---

## Template README.md Project

```markdown
# [Nama Bisnis UMKM Kalian]

> Proyek UAS IFK1317 Desain dan Pemrograman Web 1
> Politeknik Negeri Ketapang (POLITAP)

## Deskripsi
[1-2 kalimat: bisnis apa, masalah apa yang diselesaikan website ini]

## Fitur
- Katalog produk dinamis dari database MySQL
- Detail produk dengan URL dinamis (`?id=`)
- Panel admin: login, dashboard, CRUD produk penuh
- Proteksi halaman admin dengan session
- Responsive design (Tailwind CSS)

## Tech Stack
HTML5 - Tailwind CSS - PHP 8.x (native, PDO) - MySQL - Laragon

## Cara Menjalankan
1. Copy folder ke `D:\laragon\www\<nama-proyek>\`
2. Buka phpMyAdmin, buat database, Import `database/<nama_database>.sql`
3. Akses `http://localhost/<nama-proyek>/`
4. Login admin: lihat kredensial di catatan internal tim (JANGAN commit password asli ke README publik)

## Struktur Folder
[Sesuaikan dengan struktur project kalian — includes/, admin/, assets/, database/]

## Tim Pengembang
| Nama | NIM | Peran |
|------|-----|-------|
| ... | ... | ... |
```

---

## Troubleshooting Hari-H

| Masalah | Solusi Cepat |
|---------|-------------|
| Laragon tidak jalan | Restart Laragon, pastikan port 80/3306 tidak dipakai aplikasi lain (Skype, XAMPP lama, dll) |
| Database tidak ada | Import `.sql` dump dari phpMyAdmin → tab Import |
| Halaman blank putih | Buka DevTools Console, atau tambahkan sementara `ini_set('display_errors', 1); error_reporting(E_ALL);` (ingat W13 Bagian 9) |
| Login tidak jalan | Cek tabel `admin` ada datanya? Hash password benar? `session_start()` di baris paling atas? |
| Demo macet di tengah | Jangan panik — refresh browser, atau lanjut ke bagian lain dulu sambil menstabilkan |

---

## Evaluasi Diri Setelah UAS

Isi refleksi ini untuk diri sendiri (tidak perlu dikumpulkan formal):
1. 3 hal yang paling saya banggakan dari project ini.
2. 2 hal yang ingin saya perbaiki kalau punya waktu lebih.
3. 1 fitur yang ingin saya tambahkan di masa depan (dan kira-kira teknologi apa yang dibutuhkan).
4. Bagian mana dari 16 minggu ini yang paling berkesan/menantang?

---

## Penutup: Selamat, dan Selanjutnya?

Selamat! Kalian sudah menyelesaikan perjalanan **16 minggu** Desain dan Pemrograman Web 1 — dari folder kosong di `D:\laragon\www\` sampai aplikasi web dinamis lengkap dengan database, CRUD, dan Authentication.

**Yang sudah kalian bangun, SATU project yang sama, bertahap:**
- HTML5 semantik & aksesibel (W02)
- CSS & Tailwind, layout responsif, dark mode (W03-W06)
- JavaScript: DOM, komponen interaktif, array/object, `fetch()`/JSON (W07, W09-W10)
- PHP: sintaks dasar, templating `include`/`require` (W11)
- Database MySQL via phpMyAdmin (W12)
- PDO: query asli, prepared statement (W13)
- CRUD lengkap (W14)
- Authentication: session, password hashing, proteksi halaman (W15)

### Jembatan ke DPW2: Laravel

Semester depan, **Desain dan Pemrograman Web 2** akan memperkenalkan **Laravel** — framework PHP yang mengotomatiskan dan merapikan BANYAK hal yang kalian tulis MANUAL sepanjang semester ini:

| Yang Kalian Tulis Manual di DPW1 | Yang Laravel Otomatiskan di DPW2 |
|---|---|
| `include`/`require` untuk templating | Blade templating engine |
| Query PDO manual (`prepare`/`execute`) | Eloquent ORM (query jadi kode PHP berorientasi objek) |
| Routing lewat nama file (`katalog.php`) | Routing terpusat (`routes/web.php`) |
| Validasi manual (`trim`, `strlen`, `is_numeric`) | Request Validation bawaan |
| Session & auth manual (`proteksi.php`) | Middleware & sistem Auth bawaan |
| CRUD ditulis dari nol tiap tabel | Resource Controller yang mempercepat pola berulang |

**Kabar baiknya:** kalian TIDAK belajar dari nol. Setiap konsep di tabel kanan itu MENGOTOMATISKAN pola yang sudah kalian pahami betul-betul dari mengerjakannya secara MANUAL sepanjang 16 minggu ini — RBAC multi-role, migration/seeder database, dan arsitektur backend yang lebih dalam menanti di sana.

**Selamat melanjutkan ke DPW2!**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 16 (UAS)</i></p>
