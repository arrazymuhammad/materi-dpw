📍 **Bagian 5 dari 11** — Minggu 12: Mengenal Database & phpMyAdmin: Merancang Tabel Produk
[← Bagian 4](view.html?file=materi/week-12/materi-4.md) | [Daftar Isi](view.html?file=materi/week-12/materi.md)

---

# LANGKAH 5 — MEMBUAT TABEL `produk` LEWAT GUI (40 menit)

## Masuk ke Database `kedai_kopi_nusantara`

**Coba sekarang:** di phpMyAdmin, klik nama database `kedai_kopi_nusantara` di panel kiri. Kalian akan berada di halaman database (masih kosong), dengan formulir "Create table" di bagian bawah.

## Membuat Tabel

**Coba sekarang:**

1. Di kolom **Name**, ketik `produk`.
2. Di kolom **Number of columns**, ketik `7` (id, nama, kategori, harga, stok, deskripsi, gambar).
3. Klik **Go**.

phpMyAdmin akan menampilkan formulir dengan 7 baris — satu baris per kolom. Isi PERSIS seperti tabel berikut:

| Name | Type | Length/Values | Default | Index | A_I |
|---|---|---|---|---|---|
| `id` | INT | (kosongkan) | (kosongkan) | **PRIMARY** | ✅ (centang) |
| `nama` | VARCHAR | `100` | (kosongkan) | — | — |
| `kategori` | VARCHAR | `50` | (kosongkan) | — | — |
| `harga` | INT | (kosongkan) | (kosongkan) | — | — |
| `stok` | INT | (kosongkan) | `0` | — | — |
| `deskripsi` | TEXT | (kosongkan) | (kosongkan) | — | — |
| `gambar` | VARCHAR | `255` | (kosongkan) | — | — |

**Detail penting saat mengisi:**
- Kolom **Type**: klik dropdown, ketik nama tipe (`INT`, `VARCHAR`, `TEXT`) — phpMyAdmin akan auto-filter pilihan sesuai ketikan.
- Kolom **Index** pada baris `id`: pilih **PRIMARY** dari dropdown — sebuah dialog kecil "Add index" akan muncul, klik **Go** untuk konfirmasi (phpMyAdmin cuma menegaskan kolom mana yang jadi bagian primary key, biarkan default apa adanya).
- Kolom **A_I** (AUTO_INCREMENT) pada baris `id`: centang kotaknya.
- Kolom **Default** pada baris `stok`: ketik `0` — supaya kalau nanti ada baris baru yang lupa mengisi stok, defaultnya 0 (bukan kosong/`NULL`), konsisten dengan logika `tentukanStatusStok()` W11 yang mengharapkan angka.

Setelah semua terisi, scroll ke bawah, klik tombol **Save**.

## Memeriksa Hasil di Tab Structure

**Coba sekarang:** setelah tabel dibuat, kalian otomatis diarahkan ke tab **Structure** tabel `produk` — pastikan 7 kolom di atas semua tampil dengan tipe data yang benar, dan `id` bertanda kunci (🔑) menandakan Primary Key.

## Membaca Query SQL yang Baru Saja Dijalankan

Menariknya, SETIAP aksi lewat GUI phpMyAdmin sebenarnya diterjemahkan jadi **query SQL** di balik layar. Kalian bisa melihatnya: scroll ke bawah tab Structure, cari link kecil bertuliskan **"Show create table"** — klik itu untuk melihat perintah SQL `CREATE TABLE` lengkap yang setara dengan formulir yang baru saja kalian isi:

```sql
CREATE TABLE `produk` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `kategori` VARCHAR(50) NOT NULL,
  `harga` INT NOT NULL,
  `stok` INT NOT NULL DEFAULT 0,
  `deskripsi` TEXT NOT NULL,
  `gambar` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

Ini PENTING untuk dipahami: **GUI dan SQL adalah DUA CARA untuk hasil yang SAMA PERSIS** — phpMyAdmin cuma "menerjemahkan" klik-klik kalian jadi perintah SQL di baliknya. Bagian 7-8 nanti kita akan menulis perintah SQL seperti ini LANGSUNG (bukan lewat formulir), supaya kalian terbiasa dengan kedua cara.

## Terapkan ke Project Kamu

**Coba sekarang**, buat tabel `produk` (atau nama entitas sesuai tema kalian, misal `layanan` untuk barbershop) di database project UMKM kalian sendiri, dengan pola kolom yang SAMA (sesuaikan nama kolom kalau memang perlu istilah berbeda, tapi PERTAHANKAN struktur: `id` PK auto_increment, teks pendek `VARCHAR`, teks panjang `TEXT`, angka `INT`).

### 🧩 Cek Pemahaman

**1. Setelah tabel dibuat lewat GUI phpMyAdmin, apa yang sebenarnya terjadi di balik layar?**
- a) Tidak ada query apa pun, phpMyAdmin bekerja tanpa SQL
- b) phpMyAdmin menerjemahkan aksi klik-klik itu menjadi perintah SQL `CREATE TABLE` yang dijalankan ke MySQL
- c) Tabel disimpan sebagai file Excel
- d) MySQL menolak semua perintah dari GUI

**2. Kenapa kolom `stok` diberi Default `0`?**
- a) Supaya kolom itu tidak bisa diisi
- b) Supaya kalau ada baris baru yang lupa mengisi stok, nilainya otomatis 0 (bukan kosong/NULL) — konsisten dengan logika status stok yang mengharapkan angka
- c) 0 adalah nilai wajib untuk semua kolom INT
- d) Tidak ada alasan, bebas pilih angka apa saja

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — GUI phpMyAdmin adalah "penerjemah" visual; setiap aksi (buat tabel, insert data, dst) pada akhirnya dijalankan sebagai query SQL ke server MySQL, hanya saja kalian tidak perlu mengetiknya manual.
2. **b)** — nilai default mencegah kolom itu kosong (`NULL`) saat lupa diisi, dan `0` adalah nilai yang aman/masuk akal untuk konteks stok (lebih baik dianggap habis daripada `NULL` yang bisa membingungkan logika perbandingan).

</details>

> 🎯 **Milestone 5:** Tabel `produk` sudah berdiri di database `kedai_kopi_nusantara` dengan 7 kolom sesuai rancangan, `id` sebagai Primary Key + Auto Increment.

---

## ➡️ Lanjut ke Bagian 6

Tabel sudah siap tapi masih kosong — sekarang kita isi 5 data produk secara manual lewat GUI.

**[Lanjut ke Bagian 6: Mengisi Data Manual (Insert lewat GUI) →](view.html?file=materi/week-12/materi-6.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 12, Bagian 5/11</i></p>
