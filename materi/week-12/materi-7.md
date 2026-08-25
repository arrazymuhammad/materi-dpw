📍 **Bagian 7 dari 11** — Minggu 12: Mengenal Database & phpMyAdmin: Merancang Tabel Produk
[← Bagian 6](view.html?file=materi/week-12/materi-6.md) | [Daftar Isi](view.html?file=materi/week-12/materi.md)

---

# LANGKAH 7 — QUERY SELECT DASAR LEWAT TAB SQL (40 menit)

## Kenapa Belajar SQL Langsung, Bukan Cuma GUI

GUI phpMyAdmin nyaman untuk kerja manual, tapi begitu W13 kita menyambungkan PHP ke database lewat PDO, **PHP akan berkomunikasi dengan MySQL memakai bahasa SQL langsung** — bukan lewat klik-klik. Jadi menguasai SQL dasar SEKARANG (sambil masih dibantu GUI untuk melihat hasilnya) akan membuat W13 jauh lebih mudah.

## Membuka Tab SQL

**Coba sekarang:** di dalam tabel `produk`, klik tab **SQL** — kalian akan melihat kotak teks kosong tempat menulis query, dan tombol **Go** di bawahnya.

## `SELECT *` — Ambil Semua Kolom, Semua Baris

```sql
SELECT * FROM produk;
```

`SELECT` artinya "ambil data". Tanda bintang `*` artinya "SEMUA kolom". `FROM produk` artinya "dari tabel `produk`". **Coba sekarang:** ketik query ini di tab SQL, klik **Go** — hasilnya akan sama persis dengan tab Browse: 5 baris, semua kolom.

## Memilih Kolom Tertentu

```sql
SELECT nama, harga FROM produk;
```

Kalian tidak SELALU butuh semua kolom — sebutkan nama kolom yang diinginkan, dipisah koma, untuk hasil yang lebih ringkas. **Coba sekarang** jalankan query ini, perhatikan hasilnya cuma 2 kolom.

## `WHERE` — Menyaring Baris

```sql
SELECT * FROM produk WHERE kategori = 'Kopi Susu';
```

`WHERE` adalah **kondisi penyaring** — mirip `if` di PHP/JS, tapi bekerja di level query. Query di atas cuma mengambil baris yang `kategori`-nya PERSIS `'Kopi Susu'`. **Coba sekarang** jalankan, harusnya cuma 2 baris yang muncul ("Kopi Susu Gula Aren" dan "Es Kopi Kenangan").

Ingat operator perbandingan `===` di JS/PHP? SQL punya `=` (BUKAN `==` atau `===`) untuk perbandingan kesetaraan — SQL tidak punya konsep "tipe longgar vs ketat" seperti JS, jadi cukup satu tanda `=` saja.

**Coba sekarang** variasi WHERE lain:
```sql
SELECT * FROM produk WHERE harga > 15000;
SELECT * FROM produk WHERE stok = 0;
```

## `ORDER BY` — Mengurutkan Hasil

```sql
SELECT * FROM produk ORDER BY harga ASC;
SELECT * FROM produk ORDER BY harga DESC;
```

`ASC` (ascending) = urut naik (termurah dulu), `DESC` (descending) = urut turun (termahal dulu). Ingat `array.sort()` di W10 — `ORDER BY` adalah versi SQL dari konsep yang SAMA, tinggal minta database yang mengurutkan, tidak perlu kode PHP/JS manual.

**Coba sekarang** gabungkan `WHERE` dan `ORDER BY` dalam satu query:
```sql
SELECT nama, harga FROM produk WHERE kategori = 'Kopi Susu' ORDER BY harga ASC;
```

## Latihan Cepat (Project Personal)

**Coba sekarang** di database project personal kalian, tulis query `SELECT` untuk menampilkan semua judul tulisan blog kalian, diurutkan dari yang paling baru (kalau kolom `tanggal` sudah ada dari latihan Bagian 4).

## Terapkan ke Project Kamu

**Coba sekarang** di database project UMKM kalian, jalankan minimal 3 variasi query `SELECT` (kolom tertentu, `WHERE`, `ORDER BY`) terhadap data yang sudah kalian isi di Bagian 6.

### 🧩 Cek Pemahaman

**1. Apa fungsi klausa `WHERE` dalam query SQL?**
- a) Mengurutkan hasil
- b) Menyaring baris yang ditampilkan berdasarkan kondisi tertentu, mirip `if` tapi di level query
- c) Menghapus data
- d) Membuat kolom baru

**2. Query `SELECT * FROM produk ORDER BY harga DESC;` akan menampilkan data...**
- a) Diurutkan dari harga termurah ke termahal
- b) Diurutkan dari harga termahal ke termurah
- c) Hanya baris dengan harga tertinggi
- d) Tidak diurutkan sama sekali

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `WHERE` bekerja sebagai filter/kondisi, hanya baris yang memenuhi syarat yang dikembalikan dalam hasil query, konsepnya paralel dengan `if` di PHP/JS tapi diterapkan oleh database ke SEMUA baris sekaligus.
2. **b)** — `DESC` (descending) berarti urut MENURUN, jadi nilai TERBESAR (harga termahal) muncul di baris paling atas.

</details>

> 🎯 **Milestone 7:** Kalian sudah bisa menulis `SELECT` dengan filter (`WHERE`) dan pengurutan (`ORDER BY`) langsung lewat SQL — fondasi query yang akan dipakai PHP+PDO di W13.

---

## ➡️ Lanjut ke Bagian 8

Sekarang giliran versi SQL dari `INSERT`, `UPDATE`, dan `DELETE` — operasi yang tadi kita lakukan lewat GUI di Bagian 6, sekarang kita tulis manual.

**[Lanjut ke Bagian 8: Query INSERT/UPDATE/DELETE lewat Tab SQL →](view.html?file=materi/week-12/materi-8.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 12, Bagian 7/11</i></p>
