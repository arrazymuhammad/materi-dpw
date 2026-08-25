📍 **Bagian 5 dari 11** — Minggu 14: CRUD Lengkap: Create, Read, Update & Delete — Menghidupkan Halaman Manage
[← Bagian 4](view.html?file=materi/week-14/materi-4.md) | [Daftar Isi](view.html?file=materi/week-14/materi.md)

---

# LANGKAH 5 — READ: PESAN SUKSES & DAFTAR YANG SUDAH LIVE (20 menit)

## Menampilkan Pesan Sukses dari `?sukses=tambah`

Ingat Bagian 3: setelah `INSERT` berhasil, kita redirect ke `produk.php?sukses=tambah`. Sekarang mari tampilkan pesan yang SESUAI di `admin/produk.php`.

**Coba sekarang**, tambahkan blok ini TEPAT SETELAH `<h1>` di `admin/produk.php`:

```php
      <?php if (isset($_GET['sukses'])): ?>
        <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 rounded-lg p-4 mb-4">
          <?php if ($_GET['sukses'] === 'tambah'): ?>
            Produk baru berhasil ditambahkan!
          <?php elseif ($_GET['sukses'] === 'ubah'): ?>
            Produk berhasil diperbarui!
          <?php elseif ($_GET['sukses'] === 'hapus'): ?>
            Produk berhasil dihapus!
          <?php endif; ?>
        </div>
      <?php endif; ?>
```

`isset($_GET['sukses'])` mengecek apakah query string `sukses` ADA di URL — kalau pengunjung membuka `produk.php` biasa (tanpa `?sukses=...`), blok pesan ini TIDAK akan muncul sama sekali. Perhatikan kita SUDAH menyiapkan tiga kemungkinan pesan (`tambah`, `ubah`, `hapus`) — dua yang terakhir akan dipakai Bagian 7 dan 8.

**Coba sekarang**, ulangi uji coba Bagian 3 (tambah produk baru), pastikan SEKARANG muncul pesan hijau "Produk baru berhasil ditambahkan!" di `produk.php`.

## Recap: Daftar Produk Sudah 100% Live

Buka `admin/produk.php` — perhatikan TIDAK ADA yang perlu diubah untuk menampilkan daftar (selain pesan sukses barusan): tabel produk SUDAH menampilkan SEMUA data ASLI dari database sejak W13, termasuk produk BARU yang baru saja ditambahkan. Ini bukti lagi manfaat pemisahan `includes/data-produk.php` — halaman ini otomatis "up to date" tanpa perlu logika tambahan apa pun.

## Terapkan ke Project Kamu

**Coba sekarang**, tambahkan blok pesan sukses yang SAMA di halaman manage produk project UMKM kalian.

### 🧩 Cek Pemahaman

**1. Apa fungsi `isset($_GET['sukses'])` pada blok pesan sukses?**
- a) Menghapus data dari database
- b) Mengecek apakah query string `sukses` ada di URL, supaya pesan HANYA muncul setelah redirect dari operasi tulis, bukan setiap kali halaman dibuka biasa
- c) Memvalidasi form
- d) Mengurutkan daftar produk

**2. Kenapa `admin/produk.php` tidak butuh perubahan tambahan untuk menampilkan produk yang BARU saja ditambahkan?**
- a) Karena PHP otomatis me-refresh cache
- b) Karena halaman itu sudah query `SELECT * FROM produk` (lewat `data-produk.php`) setiap kali dibuka — produk baru otomatis ikut ter-query begitu tersimpan di database
- c) Karena butuh restart server
- d) Karena ada JavaScript yang menyinkronkan data

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `isset()` memastikan blok pesan hanya dieksekusi kalau parameter `sukses` benar-benar dikirim lewat redirect (Bagian 3), mencegah pesan sukses muncul secara keliru saat pengunjung sekadar membuka halaman biasa.
2. **b)** — karena `admin/produk.php` selalu menjalankan query SELECT terbaru setiap kali dibuka (bukan menyimpan hasil lama), data yang baru saja di-INSERT otomatis ikut muncul pada kunjungan BERIKUTNYA ke halaman ini — tidak ada "cache" yang perlu di-refresh secara manual.

</details>

> 🎯 **Milestone 5:** Pola pesan sukses sudah terpasang dan siap dipakai ulang untuk operasi Update dan Delete di bagian-bagian berikutnya.

---

## ➡️ Lanjut ke Bagian 6

Sekarang giliran Update — dimulai dari mengambil data produk yang ada untuk mengisi form Edit secara otomatis (pre-fill).

**[Lanjut ke Bagian 6: Update: Pre-fill Form Edit dari Database →](view.html?file=materi/week-14/materi-6.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 14, Bagian 5/11</i></p>
