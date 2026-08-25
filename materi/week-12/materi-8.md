📍 **Bagian 8 dari 11** — Minggu 12: Mengenal Database & phpMyAdmin: Merancang Tabel Produk
[← Bagian 7](view.html?file=materi/week-12/materi-7.md) | [Daftar Isi](view.html?file=materi/week-12/materi.md)

---

# LANGKAH 8 — QUERY INSERT/UPDATE/DELETE LEWAT TAB SQL (40 menit)

## `INSERT INTO` — Versi SQL dari Tab Insert

Di Bagian 6 kita menambah data lewat FORMULIR GUI. Sekarang versi SQL murninya:

```sql
INSERT INTO produk (nama, kategori, harga, stok, deskripsi, gambar)
VALUES ('Teh Tarik', 'Non-Kopi', 16000, 10, 'Teh susu ala Malaysia, dibuat dengan teknik tarik.', 'assets/img/teh-tarik.svg');
```

Perhatikan struktur: `INSERT INTO nama_tabel (daftar_kolom) VALUES (daftar_nilai)` — urutan nilai di `VALUES` HARUS sesuai urutan kolom yang disebutkan. Kolom `id` SENGAJA tidak disebutkan sama sekali (persis seperti dikosongkan di form GUI) — `AUTO_INCREMENT` yang mengisi.

**Coba sekarang** jalankan query di atas lewat tab SQL, lalu cek tab Browse — pastikan baris ke-6 ("Teh Tarik") muncul dengan `id` otomatis terisi `6`.

> ⚠️ Perhatikan: karena kita menambah produk BARU yang gambarnya belum ada file-nya secara fisik, gambar akan tampil rusak (broken image) kalau dibuka di browser sungguhan — ini WAJAR untuk latihan, di project sungguhan pastikan file gambar memang ada di `assets/img/`.

## `UPDATE` — Mengubah Data yang Sudah Ada

```sql
UPDATE produk SET stok = 20 WHERE nama = 'Teh Tarik';
```

Struktur: `UPDATE nama_tabel SET kolom = nilai_baru WHERE kondisi`. **`WHERE` DI SINI WAJIB ADA** — tanpa `WHERE`, `UPDATE` akan mengubah SEMUA baris di tabel sekaligus! Ini kesalahan fatal yang harus benar-benar diwaspadai.

```sql
-- BAHAYA — ini akan mengubah stok SEMUA produk jadi 20, bukan cuma Teh Tarik!
UPDATE produk SET stok = 20;
```

**Coba sekarang** jalankan query `UPDATE` yang benar (dengan `WHERE`) di atas, cek tab Browse untuk memastikan CUMA baris "Teh Tarik" yang berubah `stok`-nya.

## `DELETE` — Menghapus Data

```sql
DELETE FROM produk WHERE nama = 'Teh Tarik';
```

Struktur: `DELETE FROM nama_tabel WHERE kondisi`. Sama seperti `UPDATE`, **`WHERE` WAJIB ADA** — `DELETE FROM produk;` tanpa `WHERE` akan MENGHAPUS SEMUA BARIS di tabel, tanpa peringatan, tanpa bisa di-undo lewat GUI biasa.

**Coba sekarang** jalankan query `DELETE` di atas untuk menghapus kembali produk "Teh Tarik" yang tadi kita buat khusus untuk latihan ini (supaya tabel `produk` kembali ke 5 baris asli, konsisten dengan `data-produk.php` untuk persiapan W13).

## Kesalahan Fatal Klasik: Lupa `WHERE`

> ⚠️ **Peringatan paling penting minggu ini:** SELALU periksa ulang klausa `WHERE` SEBELUM klik "Go" pada query `UPDATE`/`DELETE`. Di dunia nyata, lupa `WHERE` pada `DELETE` bisa menghapus SELURUH data pelanggan/transaksi sebuah perusahaan dalam sekejap — ini bukan kesalahan main-main, dan phpMyAdmin TIDAK akan menghentikan kalian secara otomatis.

**Kebiasaan aman:** sebelum menjalankan `UPDATE`/`DELETE`, jalankan DULU `SELECT` dengan `WHERE` yang SAMA untuk melihat baris mana saja yang akan terdampak:

```sql
-- Langkah 1: cek dulu baris mana yang akan kena
SELECT * FROM produk WHERE stok = 0;

-- Langkah 2: baru jalankan UPDATE/DELETE dengan WHERE yang SAMA
UPDATE produk SET stok = 5 WHERE stok = 0;
```

## Latihan Cepat (Project Personal)

**Coba sekarang** di database project personal, tulis (tapi TIDAK PERLU dijalankan kalau ragu) satu query `UPDATE` untuk mengubah `judul` salah satu tulisan blog kalian — perhatikan baik-baik klausa `WHERE`-nya sebelum menjalankan.

## Terapkan ke Project Kamu

**Coba sekarang** di database project UMKM kalian: jalankan satu `INSERT` (tambah 1 produk baru), satu `UPDATE` (ubah salah satu data), lalu `DELETE` produk yang barusan ditambahkan tadi (supaya data kembali bersih) — SELALU cek `WHERE` sebelum klik Go.

### 🧩 Cek Pemahaman

**1. Apa akibatnya kalau menjalankan `DELETE FROM produk;` TANPA klausa `WHERE`?**
- a) Tidak terjadi apa-apa, phpMyAdmin akan menolak
- b) SEMUA baris di tabel `produk` akan terhapus sekaligus, tanpa peringatan
- c) Hanya baris pertama yang terhapus
- d) Tabel itu sendiri akan terhapus dari database

**2. Kebiasaan aman apa yang disarankan SEBELUM menjalankan `UPDATE`/`DELETE` dengan kondisi tertentu?**
- a) Langsung jalankan saja, tidak perlu langkah tambahan
- b) Jalankan dulu `SELECT` dengan `WHERE` yang SAMA untuk memastikan baris yang terdampak sudah benar
- c) Matikan MySQL terlebih dahulu
- d) Backup seluruh server komputer

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — tanpa `WHERE`, kondisi penyaring tidak ada sama sekali, sehingga `UPDATE`/`DELETE` dianggap berlaku untuk SETIAP baris di tabel itu — inilah kenapa `WHERE` pada dua perintah ini begitu krusial untuk selalu diperiksa ulang.
2. **b)** — menjalankan `SELECT` dengan kondisi yang SAMA lebih dulu memberi kesempatan memverifikasi baris mana saja yang akan terdampak SEBELUM perubahan/penghapusan permanen benar-benar terjadi.

</details>

> 🎯 **Milestone 8:** Kalian sudah menjalankan ketiga operasi tulis SQL dasar (`INSERT`, `UPDATE`, `DELETE`) secara manual lewat tab SQL, dan paham betapa krusialnya klausa `WHERE`.

---

## ➡️ Lanjut ke Bagian 9

Sebelum lanjut, biasakan kebiasaan penting: membuat file cadangan (`.sql`) dari database kalian.

**[Lanjut ke Bagian 9: Export Database: Bikin Cadangan .sql →](view.html?file=materi/week-12/materi-9.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 12, Bagian 8/11</i></p>
