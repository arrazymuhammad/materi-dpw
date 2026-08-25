📍 **Bagian 10 dari 11** — Minggu 15: Authentication Dasar: Login & Proteksi Halaman Admin + Final Testing
[← Bagian 9](view.html?file=materi/week-15/materi-9.md) | [Daftar Isi](view.html?file=materi/week-15/materi.md)

---

# LANGKAH 10 — TERAPKAN KE PROJECT KAMU (25 menit)

Bagian ini adalah **checklist rekap penuh** — pastikan project UMKM kalian sudah menuntaskan SEMUA langkah dari Bagian 1-9. Ini juga checklist TERAKHIR sebelum project kalian dianggap "lengkap" secara teknis untuk UAS.

## Checklist Authentication Project UMKM

**Coba sekarang**, periksa satu per satu:

- [ ] Tabel `admin` dibuat, minimal SATU akun dengan password TER-HASH (Bagian 2)
- [ ] File pembuat akun admin (`buat-admin.php`) sudah DIHAPUS setelah dipakai (Bagian 2, 9)
- [ ] `admin/login.php` benar-benar memverifikasi username+password lewat `password_verify()`, menyimpan status ke `$_SESSION` (Bagian 4)
- [ ] `admin/includes/proteksi.php` dibuat dan dipasang di SEMUA halaman admin KECUALI `login.php` (Bagian 5)
- [ ] Diuji lewat Mode Penyamaran: akses langsung ke halaman admin tanpa login SELALU redirect ke login (Bagian 5)
- [ ] `admin/logout.php` berfungsi, menghancurkan session dengan benar (Bagian 6)
- [ ] Nama admin yang login ditampilkan di sidebar (Bagian 7)
- [ ] Testing responsif (mobile/tablet/desktop) sudah dijalankan di SEMUA halaman (Bagian 8)
- [ ] Testing cross-browser dan dark mode sudah dijalankan (Bagian 8)
- [ ] Audit keamanan MENYELURUH sudah dijalankan dan SEMUA temuan diperbaiki (Bagian 9)
- [ ] Skenario CRUD lengkap (W14) diuji ULANG setelah proteksi dipasang, tetap berfungsi normal (Bagian 9)

## Verifikasi Alur Lengkap Sekali Lagi

**Coba sekarang**, jalankan alur PENGUNJUNG SUNGGUHAN dari awal sampai akhir TANPA jeda:
1. Buka website (belum login), jelajahi halaman publik (beranda, katalog, detail, tentang, kontak) — pastikan SEMUA berfungsi normal TANPA perlu login.
2. Coba akses `admin/dashboard.php` langsung — pastikan diarahkan ke login.
3. Login dengan kredensial yang benar.
4. Kelola produk (tambah, edit, hapus) — pastikan CRUD W14 tetap bekerja sempurna.
5. Logout.
6. Coba akses halaman admin lagi — pastikan kembali diarahkan ke login.

## Refleksi Akhir Semester

**Coba sekarang**, luangkan waktu sejenak melihat KEMBALI project kalian dari W01 (kickoff, folder kosong) sampai SEKARANG (website dinamis lengkap dengan database, CRUD, dan login) — 15 minggu perjalanan yang membangun SATU project yang sama, lapis demi lapis. Ini fondasi yang akan langsung terpakai di DPW2 (Laravel) semester depan.

### 🧩 Cek Pemahaman

**1. Kenapa langkah "coba akses admin/dashboard.php langsung" tetap perlu diuji ULANG di sini, padahal sudah diuji di Bagian 5 dan 9?**
- a) Pengulangan yang tidak perlu
- b) Karena ini adalah verifikasi MENYELURUH terakhir sebagai bagian dari alur PENGUNJUNG UTUH (bukan pengujian terisolasi seperti sebelumnya) — memastikan SEMUA bagian bekerja bersama dalam satu skenario realistis dari awal sampai akhir
- c) Karena hasil sebelumnya tidak bisa dipercaya
- d) Karena Bagian 5 dan 9 menguji hal yang berbeda sama sekali

**2. Apa signifikansi project UMKM yang dibangun sejak W01 sekarang menjadi website dinamis lengkap dengan database dan login?**
- a) Tidak ada signifikansi khusus
- b) Ini bukti bahwa SATU project yang sama berkembang bertahap secara konsisten sepanjang 15 minggu, membangun fondasi yang siap diperluas dengan framework (Laravel) di semester berikutnya
- c) Project ini akan dihapus setelah UAS
- d) Signifikansinya murni nilai/rubrik

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — pengujian di Bagian 5/9 memverifikasi bagian-bagian SECARA TERPISAH; verifikasi di sini menyatukannya jadi SATU alur end-to-end yang meniru pengalaman pengunjung sungguhan, sekaligus jadi "gladi bersih" terakhir sebelum UAS.
2. **b)** — sepanjang materi, project ini secara SENGAJA dirancang berkembang lapis demi lapis (statis → interaktif → server-side → database → CRUD → auth) dari SATU fondasi yang sama, mempersiapkan mahasiswa memahami arsitektur aplikasi web nyata sebelum melangkah ke framework yang lebih terstruktur.

</details>

> 🎯 **Milestone 10:** Project UMKM kalian sekarang LENGKAP secara teknis — frontend responsif, backend dinamis, database sungguhan, CRUD penuh, dan Authentication yang melindungi halaman admin. Siap untuk UAS.

---

## ➡️ Lanjut ke Bagian 11

Terakhir untuk minggu ini (dan minggu materi TERAKHIR semester ini): ringkasan, diskusi kelas, kesalahan umum, quiz, tugas mandiri, dan persiapan UAS.

**[Lanjut ke Bagian 11: Penutup — Ringkasan, Diskusi, Quiz, Tugas, Persiapan UAS →](view.html?file=materi/week-15/materi-11.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 15, Bagian 10/11</i></p>
