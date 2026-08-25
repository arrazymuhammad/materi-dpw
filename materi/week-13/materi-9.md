📍 **Bagian 9 dari 11** — Minggu 13: Connecting PHP to MySQL with PDO: Menampilkan Data Asli
[← Bagian 8](view.html?file=materi/week-13/materi-8.md) | [Daftar Isi](view.html?file=materi/week-13/materi.md)

---

# LANGKAH 9 — DEBUGGING KONEKSI & QUERY (25 menit)

## Kesalahan #1: "SQLSTATE[HY000] [1049] Unknown database"

Artinya nama database di `$nama_database` SALAH KETIK atau memang belum dibuat. **Solusi:** buka phpMyAdmin, cek nama database PERSIS (termasuk huruf besar/kecil — MySQL di beberapa sistem case-sensitive untuk nama database).

## Kesalahan #2: "SQLSTATE[HY000] [2002] No such file or directory" / "Connection refused"

Artinya MySQL BELUM MENYALA. **Solusi:** buka Laragon, pastikan "Start All" sudah diklik dan indikator MySQL hijau/aktif.

## Kesalahan #3: "SQLSTATE[42S02]: Base table or view not found"

Artinya nama TABEL salah ketik di query, atau tabelnya memang belum dibuat di database yang sedang disambungkan. **Solusi:** cek tab Structure di phpMyAdmin, pastikan nama tabel PERSIS sama dengan yang ditulis di query (`produk`, bukan `Produk` atau `products`).

## Kesalahan #4: "SQLSTATE[42S22]: Column not found"

Artinya nama KOLOM di query tidak cocok dengan yang ada di tabel. **Solusi:** cek lagi tab Structure, pastikan `$produk['nama']` dkk. memakai nama kolom yang PERSIS sama (perhatikan juga: PHP array key CASE-SENSITIVE — `$produk['Nama']` BEDA dengan `$produk['nama']`).

## Kesalahan #5: Halaman Kosong / Blank Putih Total

Biasanya artinya ada **fatal error** yang tidak ditampilkan (pengaturan server menyembunyikan error demi keamanan produksi). **Solusi sementara untuk development:** tambahkan baris berikut di BAGIAN PALING ATAS file yang bermasalah (HAPUS lagi setelah selesai debug, JANGAN pernah dibiarkan aktif di server sungguhan):

```php
<?php
  ini_set('display_errors', 1);
  error_reporting(E_ALL);
?>
```

## Kesalahan #6: Data Tampil Tapi Salah/Kosong Padahal Query "Terlihat Benar"

**Coba sekarang** teknik debug andalan: `print_r()` hasil query SEBELUM dipakai di HTML, untuk memastikan bentuknya sesuai harapan:

```php
$hasil = $pdo->query("SELECT * FROM produk");
$data_produk = $hasil->fetchAll(PDO::FETCH_ASSOC);
echo "<pre>"; print_r($data_produk); echo "</pre>"; // HAPUS setelah selesai debug
```

Kalau `print_r()` menunjukkan array KOSONG (`Array ( )`), berarti query berhasil DIJALANKAN tapi TIDAK ADA baris yang cocok — cek lagi kondisi `WHERE` atau isi tabel di phpMyAdmin langsung.

## Kebiasaan Debug yang Baik

1. **Baca pesan error dari ATAS ke BAWAH** — biasanya baris PERTAMA sudah menunjukkan akar masalahnya.
2. **Uji query di phpMyAdmin dulu** sebelum menaruhnya di kode PHP — kalau query itu sendiri sudah salah/kosong hasilnya di phpMyAdmin, masalahnya BUKAN di PHP.
3. **`print_r()` sebelum HTML** — pastikan data yang diterima kode PHP sudah benar SEBELUM menyalahkan bagian tampilan.
4. **Satu perubahan pada satu waktu** — kalau mengubah banyak hal sekaligus lalu error, sulit tahu perubahan MANA yang menyebabkannya.

## Latihan Cepat (Project Personal)

**Coba sekarang**, sengaja buat SATU kesalahan (misal salah ketik nama tabel) di project personal, amati pesan errornya, cocokkan dengan daftar di atas, lalu perbaiki.

## Terapkan ke Project Kamu

**Coba sekarang**, kalau selama Bagian 2-8 tadi kalian sempat menemui error yang belum terpecahkan, gunakan checklist di atas untuk mendiagnosis dan memperbaikinya sekarang.

### 🧩 Cek Pemahaman

**1. Pesan error "SQLSTATE[HY000] [2002] Connection refused" biasanya menandakan...**
- a) Nama tabel salah
- b) MySQL belum menyala di Laragon
- c) Password database salah
- d) Query SQL mengandung typo

**2. Apa manfaat menjalankan `print_r()` pada hasil query SEBELUM dipakai di HTML?**
- a) Membuat halaman lebih cepat
- b) Memastikan bentuk/isinya data sudah benar SEBELUM menyalahkan bagian tampilan — memisahkan "masalah data" dari "masalah HTML/tampilan"
- c) Menyembunyikan error dari pengunjung
- d) Wajib dilakukan di setiap halaman produksi

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — pesan "Connection refused"/"No such file or directory" pada konteks koneksi database HAMPIR SELALU berarti server database (MySQL) belum berjalan sama sekali, bukan masalah query atau kredensial.
2. **b)** — ini teknik "membelah masalah jadi dua bagian": kalau `print_r()` sudah menunjukkan data yang benar, berarti masalahnya ada di bagian HTML/tampilan; kalau `print_r()` sudah salah/kosong, masalahnya di query/koneksi — mempersempit area pencarian bug secara sistematis.

</details>

> 🎯 **Milestone 9:** Kalian punya daftar kesalahan umum PDO beserta solusinya, dan kebiasaan debug sistematis untuk menemukan akar masalah dengan cepat.

---

## ➡️ Lanjut ke Bagian 10

Sekarang rekap penuh: pastikan SEMUA langkah minggu ini sudah diterapkan ke project UMKM kalian.

**[Lanjut ke Bagian 10: Terapkan ke Project Kamu →](view.html?file=materi/week-13/materi-10.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 13, Bagian 9/11</i></p>
