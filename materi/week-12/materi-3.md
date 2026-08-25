📍 **Bagian 3 dari 11** — Minggu 12: Mengenal Database & phpMyAdmin: Merancang Tabel Produk
[← Bagian 2](view.html?file=materi/week-12/materi-2.md) | [Daftar Isi](view.html?file=materi/week-12/materi.md)

---

# LANGKAH 3 — MEMBUAT DATABASE BARU (25 menit)

## Satu Server MySQL, Banyak Database

Satu instalasi MySQL bisa menampung **banyak database sekaligus** — masing-masing project (Kedai Kopi Nusantara, project UMKM kalian, project teman sekelas) punya database SENDIRI-SENDIRI, terpisah total, walau jalan di server MySQL yang sama. Ini mirip satu lemari arsip kantor yang punya BANYAK ruangan berbeda, tiap ruangan untuk divisi yang berbeda.

## Konvensi Penamaan Database

Gunakan **huruf kecil semua** dan **underscore (`_`)** sebagai pemisah kata (bukan spasi, bukan tanda hubung `-`) — konvensi ini berlaku di HAMPIR semua sistem database, karena nama database sering dipakai langsung di dalam kode/query tanpa tanda kutip khusus.

Untuk project referensi kita, nama database-nya: **`kedai_kopi_nusantara`**.

**Coba sekarang** (Project Personal): tentukan nama database untuk project personal kalian juga, misal `blog_pribadi` (pola sama, huruf kecil + underscore).

## Membuat Database Lewat GUI

**Coba sekarang** di phpMyAdmin:

1. Klik tab **Databases** di menu atas.
2. Di kolom "Create database", ketik `kedai_kopi_nusantara`.
3. Pada dropdown collation di sampingnya, pilih **`utf8mb4_unicode_ci`** (mendukung SEMUA karakter termasuk emoji dan huruf non-Latin — pilihan aman default untuk project baru).
4. Klik tombol **Create**.

Database baru akan langsung muncul di panel kiri. Klik nama database itu untuk masuk ke dalamnya — kalian akan melihat pesan "No tables found in database" karena memang belum ada tabel apa pun.

## Terapkan ke Project Kamu

**Coba sekarang**, buat database untuk project UMKM kalian sendiri dengan nama sesuai tema bisnis kalian (contoh: `toko_kue_manis`, `barbershop_gagah`, `laundry_kilat`) — ikuti konvensi huruf kecil + underscore yang sama.

### 🧩 Cek Pemahaman

**1. Kenapa nama database sebaiknya pakai underscore (`_`), bukan spasi?**
- a) Spasi tidak diperbolehkan sama sekali oleh MySQL
- b) Underscore adalah konvensi standar supaya nama database aman dipakai langsung di dalam kode/query tanpa tanda kutip khusus
- c) Underscore membuat database lebih cepat
- d) Tidak ada alasan khusus, cuma gaya penulisan

**2. Berapa database yang bisa ditampung satu server MySQL?**
- a) Hanya 1 database per server
- b) Maksimal 5 database
- c) Banyak database sekaligus, masing-masing terpisah total
- d) Tergantung jumlah tabel

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — walau secara teknis MySQL bisa menerima nama dengan spasi (dengan syarat dibungkus tanda kutip khusus di setiap query), konvensi underscore membuat nama database jauh lebih aman dan konsisten dipakai tanpa perlu escaping tambahan.
2. **c)** — satu server MySQL bisa menampung banyak database independen sekaligus, masing-masing untuk project/aplikasi berbeda.

</details>

> 🎯 **Milestone 3:** Database `kedai_kopi_nusantara` (dan database project UMKM kalian sendiri) sudah dibuat, masih kosong tanpa tabel.

---

## ➡️ Lanjut ke Bagian 4

Sekarang bagian paling penting minggu ini: merancang kolom tabel `produk` — tipe data apa untuk tiap kolom, dan kenapa perlu primary key.

**[Lanjut ke Bagian 4: Merancang Kolom: Tipe Data & Primary Key →](view.html?file=materi/week-12/materi-4.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 12, Bagian 3/11</i></p>
