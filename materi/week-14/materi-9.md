📍 **Bagian 9 dari 11** — Minggu 14: CRUD Lengkap: Create, Read, Update & Delete — Menghidupkan Halaman Manage
[← Bagian 8](view.html?file=materi/week-14/materi-8.md) | [Daftar Isi](view.html?file=materi/week-14/materi.md)

---

# LANGKAH 9 — AUDIT END-TO-END SELURUH SIKLUS CRUD (25 menit)

## Skenario Uji Lengkap: Satu Produk, Dari Lahir Sampai "Mati"

**Coba sekarang**, jalankan SATU alur utuh berikut tanpa jeda, seperti admin sungguhan yang mengelola menu:

1. **Create:** Buka `admin/tambah-produk.php`, tambahkan produk baru "Es Teh Manis", kategori "Non-Kopi", harga 8000, stok 20, deskripsi "Es teh manis segar, cocok untuk cuaca panas.".
2. **Verifikasi Create:** Pastikan muncul di `admin/produk.php` (dengan pesan sukses) DAN di `katalog.php` DAN bisa diklik "Lihat Detail" ke `detail-produk.php` yang benar.
3. **Update:** Kembali ke `admin/produk.php`, klik "Edit" pada "Es Teh Manis", ubah harga jadi 9000 dan stok jadi 2.
4. **Verifikasi Update:** Pastikan harga baru terlihat di `admin/produk.php`, `katalog.php`, DAN `detail-produk.php`-nya. Perhatikan juga BADGE status stok berubah otomatis jadi "Menipis" (ingat `tentukanStatusStok()` W11 — fungsi ini TIDAK disentuh sama sekali minggu ini, tapi otomatis "bereaksi" terhadap perubahan `stok` yang baru saja di-`UPDATE`).
5. **Delete:** Kembali ke `admin/produk.php`, klik "Hapus" pada "Es Teh Manis", konfirmasi.
6. **Verifikasi Delete:** Pastikan produk itu TIDAK LAGI muncul di `admin/produk.php` MAUPUN `katalog.php`. Coba juga akses `detail-produk.php?id=<id_yang_baru_dihapus>` LANGSUNG — pastikan muncul pesan "Produk tidak ditemukan" (bukti bahwa penanganan W13 Bagian 6 tetap relevan bahkan untuk produk yang BARU SAJA dihapus).

## Kenapa Verifikasi #4 (Badge Otomatis Bereaksi) Begitu Penting

Ini adalah bukti PALING KUAT bahwa arsitektur yang dibangun sejak W11 (pemisahan data, logika, dan tampilan) benar-benar berhasil: `tentukanStatusStok()` ditulis SEKALI di W11, TIDAK PERNAH diubah sejak itu — tapi karena ia SELALU membaca nilai `stok` TERBARU dari `$produk` (yang sekarang berasal dari database, W13), fungsi itu OTOMATIS "ikut" bereaksi terhadap perubahan data TANPA perlu disentuh sama sekali. Ini yang dimaksud "kode yang baik tidak perlu tahu DARI MANA datanya berasal, cukup tahu BENTUK datanya."

## Checklist Keamanan Sekali Lagi

**Coba sekarang**, pastikan SEMUA hal berikut benar sebelum lanjut:
- [ ] SETIAP query `INSERT`/`UPDATE`/`DELETE` memakai prepared statement (`prepare()`+`execute()`), TIDAK ADA yang menggabung `$_POST`/`$_GET` langsung ke string query
- [ ] SETIAP form (`tambah-produk.php`, `edit-produk.php`) punya validasi server-side, TIDAK hanya mengandalkan `required` HTML
- [ ] `header("Location: ...")` SELALU diikuti `exit;`
- [ ] Tombol Hapus SELALU meminta konfirmasi sebelum benar-benar menghapus

## Terapkan ke Project Kamu

**Coba sekarang**, jalankan skenario uji END-TO-END yang SAMA (Create → Verifikasi → Update → Verifikasi → Delete → Verifikasi) di project UMKM kalian sendiri.

### 🧩 Cek Pemahaman

**1. Kenapa badge status stok bisa "otomatis" berubah setelah operasi Update, padahal `tentukanStatusStok()` di `functions.php` TIDAK diubah sama sekali minggu ini?**
- a) Ini kebetulan/bug
- b) Karena function itu SELALU membaca nilai `stok` TERBARU dari data yang diterimanya — begitu data di database berubah (lewat UPDATE), nilai yang dibaca function itu otomatis ikut berubah, tanpa perlu function-nya disentuh
- c) Karena ada JavaScript tambahan yang mendeteksi perubahan
- d) Karena PHP me-restart otomatis

**2. Kenapa mengakses `detail-produk.php?id=X` untuk produk yang BARU SAJA dihapus penting diuji?**
- a) Sekadar formalitas
- b) Untuk memverifikasi penanganan "produk tidak ditemukan" (W13 Bagian 6) tetap bekerja benar bahkan untuk skenario BARU (produk yang tadinya ADA, lalu dihapus), bukan cuma untuk id yang memang dari awal tidak pernah ada
- c) Untuk mengetes kecepatan server
- d) Tidak penting, cukup uji Create/Update/Delete saja

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — ini BUKTI NYATA manfaat pemisahan tanggung jawab: `tentukanStatusStok()` hanya peduli pada NILAI `stok` yang diterimanya sebagai parameter, sepenuhnya lepas dari DARI MANA nilai itu berasal — sehingga perubahan data di database otomatis "mengalir" ke semua logika yang bergantung padanya.
2. **b)** — pengujian yang baik tidak cuma memeriksa "jalur bahagia" (happy path); memastikan penanganan error tetap konsisten untuk SKENARIO BARU (data yang baru dihapus) membuktikan robustness kode, bukan cuma kebetulan bekerja untuk kasus yang sudah lama diuji.

</details>

> 🎯 **Milestone 9:** Seluruh siklus CRUD (Create-Read-Update-Delete) sudah diuji END-TO-END dan terbukti bekerja konsisten di SEMUA halaman yang menampilkan data produk.

---

## ➡️ Lanjut ke Bagian 10

Sekarang rekap penuh: pastikan SEMUA operasi CRUD sudah diterapkan ke project UMKM kalian.

**[Lanjut ke Bagian 10: Terapkan ke Project Kamu →](view.html?file=materi/week-14/materi-10.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 14, Bagian 9/11</i></p>
