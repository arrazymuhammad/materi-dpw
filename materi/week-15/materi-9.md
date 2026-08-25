📍 **Bagian 9 dari 11** — Minggu 15: Authentication Dasar: Login & Proteksi Halaman Admin + Final Testing
[← Bagian 8](view.html?file=materi/week-15/materi-8.md) | [Daftar Isi](view.html?file=materi/week-15/materi.md)

---

# LANGKAH 9 — BUG FIXING & AUDIT KEAMANAN MENYELURUH (30 menit)

## Memperbaiki Temuan Bagian 8

**Coba sekarang**, ambil catatan temuan dari Bagian 8, urutkan berdasarkan PRIORITAS (masalah yang mengganggu FUNGSI utama lebih dulu dibanding masalah kosmetik kecil), perbaiki satu per satu — gunakan teknik debug dari W13 Bagian 9 kalau menemui error PHP (baca pesan error, `print_r()`, uji query di phpMyAdmin dulu).

## Audit Keamanan: Checklist Akhir Semester

Ini adalah rekap SEMUA prinsip keamanan yang dipelajari sepanjang semester — **coba sekarang**, periksa SATU PER SATU di SELURUH project:

- [ ] **SQL Injection (W13):** SEMUA query yang melibatkan `$_GET`/`$_POST`/`$_SESSION` memakai prepared statement (`prepare()`+`execute()`), TIDAK ADA yang menggabung variabel langsung ke string SQL
- [ ] **Validasi Server-Side (W14):** SEMUA form (tambah, edit produk, DAN login) memvalidasi ulang di PHP, tidak hanya mengandalkan atribut HTML
- [ ] **Password Hashing (W15):** Kolom `password` di tabel `admin` berisi HASH, BUKAN teks polos — **coba sekarang**, buka phpMyAdmin, cek LANGSUNG untuk memastikan
- [ ] **Proteksi Halaman Admin (W15):** SEMUA halaman `admin/*.php` (kecuali `login.php`) memeriksa session lewat `includes/proteksi.php` — **coba sekarang**, uji SEKALI LAGI lewat Mode Penyamaran untuk SETIAP halaman admin, bukan cuma dashboard
- [ ] **`exit;` Setelah Redirect (W14-15):** SEMUA `header("Location: ...")` diikuti `exit;`
- [ ] **File Sementara Sudah Dihapus (W15):** `buat-admin.php` (Bagian 2) dan file test SEMENTARA lainnya (`test-koneksi.php`, `test-select.php`, dst dari minggu-minggu sebelumnya) TIDAK LAGI ada di folder project

## Audit Konsistensi Data Terakhir

**Coba sekarang**, jalankan SEKALI LAGI skenario "satu produk, dari lahir sampai mati" (W14 Bagian 9), TAPI kali ini dalam kondisi SUDAH login lewat Authentication yang baru dibangun — pastikan CRUD tetap bekerja sempurna SETELAH proteksi dipasang (proteksi TIDAK BOLEH merusak fungsi CRUD yang sudah ada, cuma menambah lapisan pemeriksaan login di depannya).

## Membersihkan Kode

**Coba sekarang**, telusuri project sekali lagi, hapus:
- Baris `console.log()` yang murni untuk debug (BUKAN yang memang disengaja sebagai bagian fitur, kalau ada)
- Komentar TODO yang sudah tidak relevan
- File/folder yang tidak lagi dipakai

## Terapkan ke Project Kamu

**Coba sekarang**, jalankan checklist audit keamanan LENGKAP ini terhadap project UMKM kalian, perbaiki SEMUA temuan sebelum lanjut ke Bagian 10.

### 🧩 Cek Pemahaman

**1. Kenapa file seperti `buat-admin.php` HARUS dihapus setelah dipakai, bukan dibiarkan ada "buat jaga-jaga"?**
- a) Supaya folder project lebih rapi
- b) Karena siapa pun yang menemukan URL-nya bisa membuat akun admin BARU berulang-ulang tanpa otentikasi apa pun — file itu sendiri adalah celah keamanan besar kalau dibiarkan aktif
- c) File itu memperlambat server
- d) Tidak ada alasan keamanan, murni kerapian

**2. Kenapa penting menguji ULANG skenario CRUD lengkap SETELAH memasang proteksi login?**
- a) Tidak penting, proteksi dan CRUD adalah dua hal yang sepenuhnya terpisah
- b) Untuk memastikan lapisan proteksi BARU tidak merusak fungsi CRUD yang sudah bekerja sebelumnya — perubahan pada satu bagian sistem bisa berdampak tak terduga ke bagian lain yang berhubungan
- c) Karena CRUD otomatis berhenti bekerja setelah ada login
- d) Karena database perlu di-reset setelah menambah tabel admin

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — file "sekali pakai" seperti ini seharusnya TIDAK PERNAH bisa diakses publik setelah tujuannya tercapai; membiarkannya aktif berarti SIAPA SAJA yang menebak/menemukan URL-nya bisa membuat akun admin sendiri tanpa melalui proses otentikasi apa pun.
2. **b)** — menambahkan lapisan baru (proteksi session) ke sistem yang sudah berjalan (CRUD W14) selalu berisiko menimbulkan regresi tak terduga; pengujian ulang MENYELURUH adalah cara memastikan integrasi kedua bagian benar-benar mulus.

</details>

> 🎯 **Milestone 9:** Project sudah diaudit MENYELURUH dari sisi keamanan dan fungsi, siap untuk sentuhan akhir sebelum UAS.

---

## ➡️ Lanjut ke Bagian 10

Sekarang rekap penuh: pastikan SEMUA langkah Authentication dan QA minggu ini sudah diterapkan ke project UMKM kalian.

**[Lanjut ke Bagian 10: Terapkan ke Project Kamu →](view.html?file=materi/week-15/materi-10.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 15, Bagian 9/11</i></p>
