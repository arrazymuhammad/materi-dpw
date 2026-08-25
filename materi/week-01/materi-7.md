<!--
[lesson]
title: Install dan Nyalakan Laragon
description: Menyiapkan server lokal dengan Laragon, memahami Apache, PHP, MySQL, document root, dan phpMyAdmin.
-->

> [markdown]

📍 **Bagian 7 dari 11** — Minggu 1: Web Fundamentals & Dev Environment
[← Bagian 6](view.html?file=materi/week-01/materi-6.md) | [Daftar Isi](view.html?file=materi/week-01/materi.md)

---

# LANGKAH 7 — INSTALL & NYALAKAN LARAGON (50 menit)

## Kenapa Kita Butuh "Server" di Laptop Sendiri?

Semua yang kita lakukan tadi (Bagian 2-6) adalah **mengamati** server orang lain. Sekarang kita butuh server milik sendiri, supaya bisa **membuat** website sungguhan — termasuk nanti yang pakai PHP.

Di dunia nyata, website di-hosting di server jarak jauh (AWS, Google Cloud, atau hosting murah seperti Niagahoster). Tapi untuk belajar dan mengembangkan, kita cukup pakai **localhost** — komputer kita sendiri yang berperan sebagai server.

**localhost = komputer kamu sendiri yang berperan sebagai server.**

Kenapa tidak langsung belajar di server sungguhan (hosting berbayar)? Tiga alasan: (1) biaya — hosting berbayar butuh biaya bulanan, tidak masuk akal untuk latihan yang errornya wajar terjadi puluhan kali sehari; (2) kecepatan — mengetes perubahan kode di localhost instan, sementara upload ke hosting jarak jauh butuh waktu; (3) keamanan — kalau salah konfigurasi (misalnya salah hapus file penting) di localhost, cuma laptop sendiri yang kena, bukan website yang diakses publik.

## Kenalan dengan Laragon

**Laragon** adalah paket software (disebut *local development environment*) yang membawa semua yang dibutuhkan untuk menjalankan website dinamis di komputer lokal, tanpa perlu internet atau hosting. Satu instalasi Laragon sudah membawa:

| Komponen | Fungsi | Dalam Analogi Restoran |
|----------|--------|--------------------------|
| **Apache** | Web Server | Bangunan restoran + dapur |
| **MySQL** | Database Server | Kulkas, gudang bahan baku |
| **PHP** | Bahasa pemrograman server | Koki yang memasak |
| **phpMyAdmin** | Interface web untuk kelola MySQL | Petugas gudang yang atur stok |

> 📌 **Catatan:** phpMyAdmin dan MySQL baru benar-benar kita pakai mulai **minggu ke-12**. Untuk sekarang, cukup pastikan Laragon terpasang dan Apache+PHP bisa jalan.

Laragon dipilih (dibanding XAMPP, alternatif lain yang mungkin pernah kalian dengar) karena instalasinya lebih ringan, antarmukanya lebih modern, dan punya tombol **"Root"** yang langsung membuka folder proyek di File Explorer — sangat membantu mahasiswa pemula yang baru belajar struktur folder. Selain itu, Laragon juga menawarkan fitur "Auto Virtual Host" (folder otomatis jadi alamat `nama-folder.test` selain `localhost/nama-folder`), meski untuk semester ini kita akan konsisten pakai format `localhost/nama-folder/` saja supaya lebih sederhana dan seragam untuk semua mahasiswa.

**localhost = komputer kamu sendiri**, secara default Laragon terpasang di **`D:/laragon`**, dan folder tempat kita menaruh semua proyek website bernama **`www`** — jadi lokasi lengkapnya **`D:/laragon/www/`** (mirip `htdocs` di XAMPP, tapi namanya `www`).

Akses: `http://localhost/kedai-kopi-nusantara/` akan membaca folder `D:/laragon/www/kedai-kopi-nusantara/`.

**Catatan kritis (ingat baik-baik, akan kepakai mulai Bagian 8):**
- ✅ `http://localhost/...` = akses lewat Apache (PHP berjalan!)
- ❌ `file:///D:/laragon/www/...` = akses langsung ke file (PHP TIDAK berjalan!)

Karena default Apache jalan di **port 80**, kita tidak perlu tulis nomor port di URL — cukup `http://localhost/nama-folder/`. Kalau kalian pernah dengar server development lain yang butuh nomor port seperti `:3000` atau `:8000`, itu karena server itu memakai port berbeda — Apache di Laragon secara default memakai port standar web (80), jadi tidak perlu ditulis eksplisit.

## Coba Sekarang: Install Laragon

Ikuti persis, langkah demi langkah:

1. Buka browser → kunjungi `https://laragon.org/download/`
2. Download **Laragon Full** (sudah termasuk Apache, MySQL, PHP, phpMyAdmin sekaligus — hindari versi "Lite" yang tidak menyertakan semuanya)
3. Buka file installer `.exe` → klik **Next**
4. Saat diminta lokasi instalasi, pilih **`D:\laragon`** (kalau drive D tidak tersedia di laptopmu, boleh `C:\laragon` — yang penting konsisten dipakai sepanjang semester, jangan pindah-pindah)
5. Selesaikan instalasi → klik **Finish**
6. Buka aplikasi **Laragon** — muncul jendela utama dengan tombol-tombol di sisi kanan
7. Klik tombol besar **"Start All"** — Apache dan MySQL akan menyala (status berubah jadi hijau/aktif)
8. Buka browser → ketik `http://localhost` → kalau muncul halaman selamat datang Laragon, instalasi **berhasil**!

![Screenshot jendela utama Laragon setelah klik Start All — Apache dan MySQL berstatus aktif/hijau](placeholder-laragon-start-all.png)
![Screenshot halaman selamat datang Laragon di browser saat mengakses http://localhost](placeholder-laragon-welcome-page.png)

> 🎯 **Milestone 6 — Laragon Hidup:** Kalau kamu sudah melihat tampilan seperti dua gambar di atas, server lokalmu sudah menyala. Ini fondasi untuk SEMUA praktikum sisa semester — tanpa ini, tidak ada satu pun kode PHP yang bisa dites nanti.

## Mengenal Antarmuka Laragon

Jendela utama Laragon punya beberapa tombol penting yang **wajib kamu kenali sejak hari pertama**:

| Tombol/Menu | Fungsi |
|-------------|--------|
| **Start All** | Menyalakan semua service (Apache + MySQL) sekaligus |
| **Stop All** | Mematikan semua service |
| **Root** | Membuka folder `www` langsung di File Explorer — di sinilah semua proyek website kita disimpan |
| **Menu (kanan atas, ikon hamburger) → phpMyAdmin** | Membuka phpMyAdmin di browser (dipakai mulai minggu 12) |
| **www** (klik kanan di jendela Laragon) | Cara alternatif membuka folder proyek |
| **Terminal** (klik kanan) | Membuka terminal langsung dari Laragon, sudah dikonfigurasi mengenali PHP/MySQL |

![Screenshot tombol Root di jendela Laragon dan hasil File Explorer yang terbuka menampilkan isi folder www](placeholder-laragon-root-button.png)

> [interactive]

**Coba sekarang:** klik tombol **Root**, lihat File Explorer terbuka langsung di `D:\laragon\www\`. Ini akan jadi kebiasaan harianmu: buka Laragon → Start All → Root → mulai kerja.

### Sekilas Intip phpMyAdmin (Belum Dipakai, Sekadar Kenalan)

**Coba sekarang:** klik ikon menu (☰, kanan atas jendela Laragon) → **www** → **phpMyAdmin** (atau ketik langsung `http://localhost/phpmyadmin` di browser). Kamu akan melihat antarmuka web berwarna biru dengan daftar database di sisi kiri. **Jangan klik apa-apa dulu** — cukup lihat sekilas supaya tidak asing. Inilah "petugas gudang" dalam analogi restoran kita tadi: tempat kita akan membuat tabel, mengisi, dan mengubah data mulai minggu ke-12. Untuk sekarang, tutup saja tab ini.

> 💡 **Kebiasaan wajib sejak hari ini:** setiap kali mau mulai ngoding — buka Laragon → klik **Start All** → klik **Root** untuk buka folder `www` → baru buka folder proyekmu di VS Code. Boleh klik **Stop All** kalau sudah selesai (opsional, tidak wajib dimatikan).

> [quiz]

### 🧩 Cek Pemahaman

**1. Kalau proyekmu ada di `D:\laragon\www\toko-kue-manis\`, URL yang benar untuk mengaksesnya lewat Apache adalah...**
- a) `D:\laragon\www\toko-kue-manis\`
- b) `http://localhost/toko-kue-manis/`
- c) `file:///toko-kue-manis/`
- d) `http://toko-kue-manis.com/`

**2. Tombol Laragon mana yang membuka folder `www` langsung di File Explorer?**
- a) Start All
- b) Stop All
- c) Root
- d) Terminal

<details>
<summary>Lihat Jawaban</summary>

1. **b) `http://localhost/toko-kue-manis/`** — akses lewat Apache, folder `www` jadi dasar path-nya.
2. **c) Root** — (Start All menyalakan Apache+MySQL, diklik pertama sebelum Root).

</details>

## Troubleshooting Laragon

| Masalah | Penyebab | Solusi |
|---------|----------|--------|
| Apache tidak bisa start (port 80 dipakai) | Ada aplikasi lain (Skype, IIS, aplikasi VPN, XAMPP versi lama) yang pakai port 80 | Klik kanan ikon Laragon di system tray → Apache → Port → ganti ke port lain (misal 8080), atau tutup aplikasi yang bentrok |
| MySQL tidak bisa start | Port 3306 dipakai aplikasi lain (MySQL/XAMPP versi lama yang masih nyala) | Cek Task Manager → matikan proses `mysqld.exe` lain yang sedang berjalan |
| Laragon berjalan lambat | Terlalu banyak aplikasi terbuka di laptop | Tutup aplikasi tidak perlu, klik Stop All lalu Start All lagi |
| Folder `www` tidak ditemukan | Salah lokasi instalasi | Pastikan instalasi di `D:\laragon`, folder proyek selalu di `D:\laragon\www\` |
| Antivirus memblokir instalasi | Beberapa antivirus curiga pada installer server lokal | Tambahkan pengecualian (exception) untuk folder `D:\laragon` di pengaturan antivirus |
| Laptop tidak punya drive D | Beberapa laptop hanya punya drive C | Install di `C:\laragon` — konsisten pakai path itu sepanjang semester, ganti semua contoh `D:\` di modul ini jadi `C:\` |
| Sudah Start All tapi `http://localhost` tetap error | Firewall Windows memblokir Apache | Buka Windows Defender Firewall → Allow an app → cari & centang `httpd.exe` (Apache) |

**Coba sekarang:** matikan Laragon sepenuhnya (Stop All, lalu tutup aplikasinya), lalu nyalakan lagi dari awal (buka aplikasi → Start All). Latihan ini penting karena kalian akan melakukan siklus ini (nyalakan-matikan Laragon) ratusan kali sepanjang semester setiap kali membuka/menutup laptop.

---

## ➡️ Lanjut ke Bagian 8

Server lokal sudah menyala. Sekarang kita buktikan satu hal penting yang sering bikin bingung pemula: kenapa file PHP harus dibuka lewat `http://localhost/`, bukan dengan cara membuka file biasa.

**[Lanjut ke Bagian 8: Buktikan localhost vs file:// →](view.html?file=materi/week-01/materi-8.md)**

[← Kembali ke Bagian 6](view.html?file=materi/week-01/materi-6.md) | [Daftar Isi](view.html?file=materi/week-01/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 1, Bagian 7/11</i></p>
