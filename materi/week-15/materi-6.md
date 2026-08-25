📍 **Bagian 6 dari 11** — Minggu 15: Authentication Dasar: Login & Proteksi Halaman Admin + Final Testing
[← Bagian 5](view.html?file=materi/week-15/materi-5.md) | [Daftar Isi](view.html?file=materi/week-15/materi.md)

---

# LANGKAH 6 — LOGOUT: MENGHANCURKAN SESSION (25 menit)

## Membuat `admin/logout.php`

**Coba sekarang**, buat file BARU:

```php
<?php
  session_start();
  session_destroy();

  header("Location: login.php");
  exit;
?>
```

Bedah baris demi baris:

- `session_start();` — HARUS tetap dipanggil dulu untuk "membuka" session yang ingin dihancurkan (ingat: setiap file yang berurusan dengan session, termasuk MENGHAPUSNYA, tetap butuh `session_start()` di awal).
- `session_destroy();` — menghapus SEMUA data session di server (termasuk `$_SESSION['admin_id']` yang jadi "kartu akses" sejak Bagian 4-5).
- Redirect ke `login.php` — setelah logout, WAJAR admin diarahkan kembali ke halaman login.

Sama seperti `admin/hapus-produk.php` (W14), file ini adalah **action handler murni** — tidak ada tampilan HTML, cuma memproses SATU aksi lalu redirect.

## Menambahkan Link Logout

Ingat sidebar admin (`admin/includes/header.php`) sejak W06 — belum ada link Logout sama sekali. **Coba sekarang**, tambahkan di dalam `<aside>`, setelah link "Kembali ke Website":

```php
      <a href="logout.php" class="block mt-2 text-sm opacity-70 hover:opacity-100">🚪 Logout</a>
```

## Menguji Coba

**Coba sekarang**:
1. Pastikan sedang login, buka `admin/dashboard.php`.
2. Klik link "Logout".
3. Pastikan diarahkan ke `admin/login.php`.
4. Coba akses `admin/dashboard.php` LANGSUNG lewat address bar — pastikan SEKARANG kembali diarahkan ke login (proteksi Bagian 5 bekerja lagi, karena session sudah dihancurkan).

## Terapkan ke Project Kamu

**Coba sekarang**, buat `admin/logout.php` dan tambahkan link Logout di sidebar project UMKM kalian, uji alurnya.

### 🧩 Cek Pemahaman

**1. Kenapa `admin/logout.php` tetap perlu memanggil `session_start();` sebelum `session_destroy();`?**
- a) Tidak perlu, `session_destroy()` bisa berdiri sendiri
- b) PHP butuh "membuka" akses ke session yang sedang aktif terlebih dulu sebelum bisa menghancurkannya — pola ini konsisten dengan aturan bahwa setiap file yang berurusan dengan session harus memanggil `session_start()` di awal
- c) Untuk membuat session baru
- d) Untuk memvalidasi password lagi

**2. Kenapa `admin/logout.php` TIDAK butuh `require_once "includes/header.php";`?**
- a) Karena logout tidak penting
- b) Karena file ini adalah "action handler murni" (pola yang sama dengan `admin/hapus-produk.php` W14) — hanya memproses satu aksi (menghancurkan session) lalu langsung redirect, tanpa perlu menampilkan tampilan apa pun
- c) Karena akan menyebabkan error
- d) Semua file admin wajib punya header kecuali logout

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `session_start()` bertugas menyambungkan skrip yang sedang berjalan dengan data session yang tersimpan (berdasarkan session ID dari cookie); tanpa ini, PHP tidak tahu session MANA yang harus dihancurkan oleh `session_destroy()`.
2. **b)** — sama seperti `hapus-produk.php`, ini adalah halaman yang murni MEMPROSES sebuah aksi tanpa perlu menampilkan apa pun ke pengunjung — pola "action handler" yang konsisten dipakai sepanjang W14-W15 untuk operasi yang tidak butuh tampilan.

</details>

> 🎯 **Milestone 6:** Alur Authentication sudah LENGKAP: login, proteksi, dan logout semuanya bekerja bersama secara konsisten.

---

## ➡️ Lanjut ke Bagian 7

Sekarang sentuhan terakhir: menampilkan nama admin yang sedang login di sidebar, sebagai konfirmasi visual bahwa sesi benar-benar aktif.

**[Lanjut ke Bagian 7: Menampilkan Info Admin yang Login →](view.html?file=materi/week-15/materi-7.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 15, Bagian 6/11</i></p>
