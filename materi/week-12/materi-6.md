📍 **Bagian 6 dari 11** — Minggu 12: Mengenal Database & phpMyAdmin: Merancang Tabel Produk
[← Bagian 5](view.html?file=materi/week-12/materi-5.md) | [Daftar Isi](view.html?file=materi/week-12/materi.md)

---

# LANGKAH 6 — MENGISI DATA MANUAL (INSERT LEWAT GUI) (35 menit)

## Tab Insert

**Coba sekarang:** di dalam tabel `produk`, klik tab **Insert**. Kalian akan melihat formulir dengan satu baris input per kolom — persis seperti mengisi formulir HTML biasa (ingat W02: form itu sendiri sebenarnya cuma antarmuka untuk MEMASUKKAN data, konsep yang SAMA berlaku di sini).

Perhatikan baris `id`: kosongkan saja (biarkan field-nya kosong/placeholder "AUTO_INCREMENT") — karena `AUTO_INCREMENT` yang kita set di Bagian 5 akan MENGISINYA OTOMATIS begitu baris disimpan.

## Mengisi Produk Pertama

**Coba sekarang**, isi formulir Insert dengan data PERSIS berikut (data ini SAMA dengan yang sudah ada di `includes/data-produk.php` sejak W11, supaya nanti W13 saat pindah dari array PHP ke database, tampilan katalog TIDAK berubah sama sekali):

| Kolom | Nilai |
|---|---|
| `id` | (kosongkan) |
| `nama` | `Kopi Susu Gula Aren` |
| `kategori` | `Kopi Susu` |
| `harga` | `18000` |
| `stok` | `12` |
| `deskripsi` | `Espresso, susu segar, gula aren asli.` |
| `gambar` | `assets/img/kopi-susu-gula-aren.svg` |

Scroll ke bawah, klik **Go**. phpMyAdmin akan menampilkan pesan sukses dan otomatis membawa kalian kembali ke form Insert kosong (siap untuk baris berikutnya) — atau bisa juga langsung ke tab Browse tergantung pengaturan, tidak masalah yang mana.

## Mengulangi untuk 4 Produk Lainnya

**Coba sekarang**, ulangi proses Insert untuk 4 produk berikut (kembali ke tab Insert tiap kali):

| `nama` | `kategori` | `harga` | `stok` | `deskripsi` | `gambar` |
|---|---|---|---|---|---|
| Es Kopi Kenangan | Kopi Susu | 20000 | 3 | Signature blend dengan es batu. | assets/img/es-kopi-kenangan.svg |
| Americano | Kopi Hitam | 15000 | 0 | Espresso murni dengan air panas. | assets/img/americano.svg |
| Matcha Latte | Non-Kopi | 22000 | 8 | Bubuk matcha premium dengan susu. | assets/img/matcha-latte.svg |
| Roti Bakar Coklat | Snack | 12000 | 15 | Roti bakar isi coklat leleh. | assets/img/roti-bakar-coklat.svg |

## Memeriksa Hasil di Tab Browse

**Coba sekarang:** klik tab **Browse** — kalian akan melihat SEMUA 5 baris data dalam bentuk tabel, mirip spreadsheet. Perhatikan kolom `id` sudah terisi OTOMATIS: 1, 2, 3, 4, 5 — urut naik sendiri tanpa kalian tentukan manual, PERSIS seperti yang dijelaskan soal `AUTO_INCREMENT` di Bagian 4.

Tab Browse ini juga punya tombol **Edit** dan **Delete** kecil di setiap baris — cara CEPAT mengubah/menghapus SATU baris data tanpa menulis query. Coba klik Edit pada salah satu baris (JANGAN disimpan, cukup lihat formulirnya lalu klik Cancel/kembali) untuk melihat bahwa formulirnya identik dengan form Insert, cuma sudah terisi data yang ada.

## Terapkan ke Project Kamu

**Coba sekarang**, isi tabel `produk`/`layanan` project UMKM kalian dengan MINIMAL 5 data produk/layanan sungguhan sesuai tema bisnis kalian (boleh data fiktif tapi realistis) — pakai pola Insert yang sama.

### 🧩 Cek Pemahaman

**1. Kenapa field `id` dikosongkan saat mengisi form Insert, bukannya diisi angka manual?**
- a) Kolom `id` tidak boleh diisi sama sekali selamanya
- b) `AUTO_INCREMENT` akan mengisi nilainya otomatis dan terjamin unik begitu baris disimpan
- c) phpMyAdmin akan menolak form kalau `id` kosong
- d) `id` harus diisi lewat query SQL terpisah

**2. Fungsi tombol Edit/Delete kecil di setiap baris pada tab Browse adalah...**
- a) Mengubah struktur tabel (nama kolom, tipe data)
- b) Mengubah atau menghapus SATU baris data tertentu, tanpa menulis query SQL manual
- c) Membuat tabel baru
- d) Mengekspor seluruh database

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — ini pengulangan langsung dari konsep `AUTO_INCREMENT` di Bagian 4: kolom `id` sengaja dikosongkan supaya MySQL yang mengisi nilai unik otomatis, mencegah kesalahan manusia (duplikat/lupa urutan).
2. **b)** — tombol Edit/Delete di tab Browse adalah versi GUI dari perintah `UPDATE`/`DELETE` yang menyasar SATU baris spesifik, dibahas versi SQL-nya di Bagian 8.

</details>

> 🎯 **Milestone 6:** Tabel `produk` sudah berisi 5 baris data lengkap, identik dengan yang ada di `data-produk.php` W11.

---

## ➡️ Lanjut ke Bagian 7

Sekarang kita tinggalkan sementara form GUI, dan belajar menulis query SQL `SELECT` langsung lewat tab SQL — fondasi penting sebelum PDO di W13.

**[Lanjut ke Bagian 7: Query SELECT Dasar lewat Tab SQL →](view.html?file=materi/week-12/materi-7.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 12, Bagian 6/11</i></p>
