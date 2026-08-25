📍 **Bagian 10 dari 11** — Minggu 14: CRUD Lengkap: Create, Read, Update & Delete — Menghidupkan Halaman Manage
[← Bagian 9](view.html?file=materi/week-14/materi-9.md) | [Daftar Isi](view.html?file=materi/week-14/materi.md)

---

# LANGKAH 10 — TERAPKAN KE PROJECT KAMU (25 menit)

Bagian ini adalah **checklist rekap penuh** — pastikan project UMKM kalian sudah menuntaskan SEMUA langkah dari Bagian 1-9.

## Checklist CRUD Project UMKM

**Coba sekarang**, periksa satu per satu:

### Create
- [ ] `<form>` di halaman tambah punya `action` dan `method="POST"` yang benar (Bagian 3)
- [ ] `$_POST` tertangkap dan diproses jadi `INSERT` lewat prepared statement (Bagian 2-3)
- [ ] Validasi server-side ada untuk SEMUA field wajib (Bagian 4)
- [ ] Setelah sukses, redirect (PRG) ke halaman daftar dengan pesan sukses (Bagian 3, 5)

### Read
- [ ] Daftar produk (admin) dan katalog (publik) tetap menampilkan data TERBARU tanpa perubahan tambahan (sudah tuntas sejak W13)

### Update
- [ ] Link "Edit" menyertakan `?id=` produk yang benar (Bagian 6)
- [ ] Form Edit ter-pre-fill otomatis dengan data produk yang sesuai, termasuk `<select>` (Bagian 6)
- [ ] `UPDATE` memakai prepared statement dengan `WHERE id = ?` yang benar (Bagian 7)
- [ ] Validasi server-side juga berlaku di form Edit (Bagian 7)

### Delete
- [ ] Link "Hapus" menyertakan `?id=` produk yang benar (Bagian 8)
- [ ] Konfirmasi JavaScript (`confirm()`) benar-benar terhubung ke aksi hapus sungguhan (Bagian 8)
- [ ] `DELETE` memakai prepared statement dengan `WHERE id = ?` yang benar (Bagian 8)

### Keamanan & Kualitas
- [ ] TIDAK ADA query yang menggabungkan `$_POST`/`$_GET` langsung ke string SQL
- [ ] `exit;` selalu mengikuti setiap `header("Location: ...")`
- [ ] Audit end-to-end (Bagian 9) sudah dijalankan dan semua skenario berhasil

## Menjalankan Skenario Uji Penuh di Project Sendiri

**Coba sekarang**, ulangi skenario "satu produk, dari lahir sampai mati" (Bagian 9) di project UMKM kalian sendiri — pastikan setiap langkah bekerja SEBELUM melanjutkan ke minggu depan, karena W15 (Auth) akan MELINDUNGI halaman-halaman admin ini, dan kalian butuh CRUD yang sudah stabil untuk mengujinya dengan percaya diri.

## Refleksi: Halaman Admin Sekarang Punya SATU Kelemahan Besar

Sengaja disisakan untuk minggu depan: coba akses `admin/dashboard.php` atau `admin/produk.php` project kalian LEWAT MODE PENYAMARAN browser (atau browser lain yang belum pernah login) — perhatikan halaman-halaman ini TERBUKA BEBAS untuk SIAPA SAJA yang tahu URL-nya, tanpa perlu login sama sekali! `admin/login.php` sudah ada tampilannya sejak W06, tapi belum benar-benar MEMERIKSA siapa pun. Ini celah keamanan besar yang akan diselesaikan W15.

### 🧩 Cek Pemahaman

**1. Kenapa penting memastikan CRUD sudah stabil SEBELUM masuk ke W15 (Auth)?**
- a) Tidak penting, keduanya topik yang terpisah total
- b) Karena W15 akan MELINDUNGI halaman-halaman admin yang CRUD-nya dibangun minggu ini — kalau CRUD-nya sendiri belum stabil, akan sulit membedakan bug Auth dari bug CRUD saat menguji W15
- c) Karena W15 akan menghapus semua kode CRUD
- d) CRUD dan Auth tidak saling berhubungan sama sekali

**2. Kenapa halaman `admin/dashboard.php` dan `admin/produk.php` SAAT INI (sebelum W15) bisa diakses siapa saja tanpa login?**
- a) Ini fitur yang disengaja permanen
- b) Karena `admin/login.php` baru berupa TAMPILAN sejak W06 — belum ada logika PHP yang benar-benar memeriksa status login dan memblokir akses tanpa izin, itu topik W15
- c) Karena CRUD otomatis melindungi halaman admin
- d) Karena Laragon memblokir akses tanpa login secara otomatis

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — debugging jauh lebih sulit kalau dua sistem baru (CRUD dan Auth) sama-sama belum stabil dan diuji BERSAMAAN; memastikan CRUD solid dulu memberi fondasi yang jelas untuk mengisolasi masalah Auth di minggu berikutnya.
2. **b)** — sepanjang W06-W14, `admin/login.php` memang HANYA tampilan formulir; belum ada mekanisme PHP (session, pengecekan status login) yang benar-benar membatasi siapa yang boleh mengakses halaman admin lainnya — itu topik UTAMA W15.

</details>

> 🎯 **Milestone 10:** Project UMKM kalian sekarang punya CRUD LENGKAP dan FUNGSIONAL untuk mengelola produk — sekaligus menyadari celah keamanan besar (halaman admin belum terproteksi) yang akan diselesaikan minggu depan.

---

## ➡️ Lanjut ke Bagian 11

Terakhir untuk minggu ini: ringkasan, diskusi kelas, kesalahan umum, quiz, dan tugas mandiri.

**[Lanjut ke Bagian 11: Penutup — Ringkasan, Diskusi, Quiz, Tugas →](view.html?file=materi/week-14/materi-11.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 14, Bagian 10/11</i></p>
