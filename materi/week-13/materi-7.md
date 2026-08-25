📍 **Bagian 7 dari 11** — Minggu 13: Connecting PHP to MySQL with PDO: Menampilkan Data Asli
[← Bagian 6](view.html?file=materi/week-13/materi-6.md) | [Daftar Isi](view.html?file=materi/week-13/materi.md)

---

# LANGKAH 7 — MENERAPKAN KE SEMUA HALAMAN PUBLIK (35 menit)

## Checklist Halaman Publik

Bagian ini adalah AUDIT terarah, bukan konsep baru — pastikan pola dari Bagian 4-6 sudah konsisten di SEMUA halaman publik:

**Coba sekarang**, periksa satu per satu:

### `index.php`
- [ ] `require_once "includes/data-produk.php";` tetap ada (sekarang isinya query PDO, bukan array)
- [ ] Section "Produk Unggulan" menampilkan 3 produk PERTAMA dari hasil query (logika `foreach`+`break` W11 tetap berlaku, karena `$data_produk` tetap array biasa hasil `fetchAll()`)
- [ ] Link "Lihat Detail →" sudah menyertakan `?id=<?php echo $produk['id']; ?>` (Bagian 6)

### `katalog.php`
- [ ] Grid katalog menampilkan SEMUA produk dari database
- [ ] Badge status stok (`tentukanStatusStok()`) tetap bekerja benar
- [ ] Tabel "Ringkasan Harga" tetap sinkron dengan grid di atasnya
- [ ] **Baru ditambahkan:** setiap card produk sekarang punya link "Lihat Detail →" menuju `detail-produk.php?id=...` (kalau belum ada, tambahkan sekarang — sebelumnya card katalog memang belum ada link ini karena `detail-produk.php` belum dinamis)

### `detail-produk.php`
- [ ] Sudah dinamis berdasar `$_GET['id']` dengan prepared statement (Bagian 6)
- [ ] Menangani kasus `id` tidak ditemukan

### `tentang.php`, `kontak.php`
- [ ] Halaman-halaman ini TIDAK menampilkan data produk sama sekali — TIDAK ADA perubahan yang dibutuhkan di sini. Ini poin penting: migrasi database HANYA menyentuh halaman yang benar-benar memakai `$data_produk`.

## Menambahkan Link Detail di `katalog.php`

**Coba sekarang**, kalau belum ada, tambahkan baris berikut di dalam `<article>` card katalog, setelah harga:

```php
<a href="detail-produk.php?id=<?php echo $produk['id']; ?>" class="text-primary dark:text-secondary font-semibold hover:underline text-sm">Lihat Detail →</a>
```

## Audit Alur Pengguna End-to-End

**Coba sekarang**, jalankan skenario LENGKAP seperti pengunjung sungguhan:
1. Buka `index.php`, klik "Lihat Detail →" pada salah satu produk unggulan.
2. Pastikan `detail-produk.php` menampilkan produk yang BENAR (sesuai yang diklik, bukan selalu "Kopi Susu Gula Aren").
3. Kembali ke `katalog.php` lewat breadcrumb, klik "Lihat Detail →" pada produk yang BERBEDA.
4. Pastikan halaman detail berubah sesuai produk yang baru diklik.
5. Coba juga akses `detail-produk.php` langsung tanpa parameter — pastikan pesan "tidak ditemukan" muncul dengan baik, bukan error PHP.

## Terapkan ke Project Kamu

**Coba sekarang**, jalankan audit checklist yang SAMA untuk SEMUA halaman publik project UMKM kalian — pastikan alur "klik produk di katalog → lihat detail yang BENAR" bekerja mulus dari ujung ke ujung.

### 🧩 Cek Pemahaman

**1. Kenapa `tentang.php` dan `kontak.php` TIDAK perlu diubah sama sekali saat migrasi ke PDO ini?**
- a) Karena keduanya sudah otomatis terhubung ke database
- b) Karena keduanya tidak pernah menampilkan data dari `$data_produk`, jadi tidak terpengaruh perubahan sumber data produk
- c) Karena keduanya adalah halaman admin
- d) Karena lupa dikerjakan

**2. Apa tujuan UTAMA melakukan audit "alur pengguna end-to-end" (klik dari katalog ke detail) di bagian ini?**
- a) Mempercantik tampilan
- b) Memastikan fitur BARU (detail dinamis berdasar id) benar-benar bekerja dari sudut pandang pengunjung sungguhan, bukan cuma dari kode yang "terlihat benar"
- c) Menghitung kecepatan loading halaman
- d) Mengetes keamanan server

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — migrasi ini HANYA mengubah SUMBER `$data_produk`; halaman yang tidak pernah memakai variabel itu sama sekali (seperti `tentang.php`/`kontak.php`) sepenuhnya tidak terdampak.
2. **b)** — audit end-to-end memastikan seluruh RANTAI fitur (link dengan `?id=` → `$_GET` tertangkap → query mengembalikan produk yang benar → tampil sesuai) bekerja bersama, bukan cuma memeriksa potongan kode satu per satu secara terpisah.

</details>

> 🎯 **Milestone 7:** Semua halaman PUBLIK sudah konsisten memakai data dari database, dan alur "klik produk → lihat detail" benar-benar berfungsi end-to-end.

---

## ➡️ Lanjut ke Bagian 8

Sekarang giliran halaman ADMIN — termasuk menghidupkan `$total_kategori` yang sejak W11 sengaja di-hardcode.

**[Lanjut ke Bagian 8: Menerapkan ke Halaman Admin →](view.html?file=materi/week-13/materi-8.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 13, Bagian 7/11</i></p>
