📍 **Bagian 7 dari 11** — Minggu 15: Authentication Dasar: Login & Proteksi Halaman Admin + Final Testing
[← Bagian 6](view.html?file=materi/week-15/materi-6.md) | [Daftar Isi](view.html?file=materi/week-15/materi.md)

---

# LANGKAH 7 — MENAMPILKAN INFO ADMIN YANG LOGIN (20 menit)

## Memakai `$_SESSION` yang Sudah Tersimpan

Ingat Bagian 4: saat login berhasil, `$_SESSION['admin_username']` diisi dengan username admin yang login. Karena `admin/includes/proteksi.php` (Bagian 5) SUDAH memanggil `session_start()` di SETIAP halaman admin, nilai ini bisa langsung dipakai di `admin/includes/header.php` TANPA perlu memanggil `session_start()` lagi (memanggilnya DUA kali dalam satu request akan memicu peringatan PHP — `session_start()` cukup SATU kali per request, di file yang PALING AWAL dijalankan).

## Menampilkan Nama Admin di Sidebar

**Coba sekarang**, ubah `admin/includes/header.php`, tambahkan SETELAH `<h2>Admin Kedai Kopi</h2>`:

```php
      <p class="text-sm opacity-80 mb-4">👤 <?php echo $_SESSION['admin_username']; ?></p>
```

**Coba sekarang**, refresh halaman admin manapun (setelah login) — pastikan muncul "👤 admin" (atau username yang kalian pakai) di bagian atas sidebar.

## Kenapa Ini Penting Secara UX, Bukan Cuma Kosmetik

Menampilkan SIAPA yang sedang login itu bukan sekadar hiasan — ini KONFIRMASI VISUAL bagi admin bahwa sesi mereka benar-benar aktif, dan (kalau nanti sistem dikembangkan lebih jauh dengan banyak akun admin) membantu memastikan mereka sedang bekerja dengan akun yang BENAR.

## Terapkan ke Project Kamu

**Coba sekarang**, tambahkan tampilan nama admin yang login di sidebar project UMKM kalian.

### 🧩 Cek Pemahaman

**1. Kenapa `admin/includes/header.php` TIDAK perlu memanggil `session_start()` lagi untuk menampilkan `$_SESSION['admin_username']`?**
- a) Karena `$_SESSION` bekerja tanpa `session_start()` sama sekali
- b) Karena `admin/includes/proteksi.php` (Bagian 5) SUDAH memanggil `session_start()` lebih dulu di request yang sama — memanggilnya lagi tidak perlu dan memicu peringatan PHP
- c) Karena header.php bukan bagian dari halaman admin
- d) Karena PHP otomatis memanggilnya di setiap file

**2. Apa manfaat UX dari menampilkan username admin yang sedang login di sidebar?**
- a) Tidak ada manfaat, murni kosmetik
- b) Memberi konfirmasi visual bahwa sesi benar-benar aktif dan membantu admin memastikan mereka bekerja dengan akun yang benar
- c) Untuk mempercepat query database
- d) Untuk mencegah SQL Injection

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `session_start()` hanya perlu dipanggil SATU KALI per request (biasanya di file paling awal yang dieksekusi); karena `proteksi.php` sudah menjalankannya sebelum `header.php` di-require, `$_SESSION` sudah "aktif" dan siap dipakai di file manapun setelahnya dalam request yang sama.
2. **b)** — walau terlihat sederhana, indikator ini memberi kepastian kepada pengguna bahwa tindakan mereka (login) berhasil dan sesi mereka memang aktif — prinsip UX dasar tentang memberi umpan balik yang jelas kepada pengguna.

</details>

> 🎯 **Milestone 7:** Sidebar admin sekarang menampilkan identitas admin yang sedang login — Authentication SEPENUHNYA lengkap dari sisi materi baru.

---

## ➡️ Lanjut ke Bagian 8

Materi baru sudah tuntas — sekarang beralih ke paruh kedua minggu ini: testing menyeluruh sebelum UAS.

**[Lanjut ke Bagian 8: QA Manual: Testing Responsif & Cross-Browser →](view.html?file=materi/week-15/materi-8.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 15, Bagian 7/11</i></p>
