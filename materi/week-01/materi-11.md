<!--
[lesson]
title: Penutup: Ringkasan, Diskusi, Quiz, dan Tugas
description: Menguatkan konsep Week 1 melalui ringkasan, diskusi, mini challenge, quiz teori, dan tugas analisis teknologi web.
-->

> [markdown]

📍 **Bagian 11 dari 11 (Penutup)** — Minggu 1: Web Fundamentals & Dev Environment
[← Bagian 10](view.html?file=materi/week-01/materi-10.md) | [Daftar Isi](view.html?file=materi/week-01/materi.md)

---

## Ringkasan

Hari ini, mengalir dari Bagian 1 sampai 10, kita sudah:

1. **Sepakati aturan main** — kehadiran, penilaian, dan alur PBL 16 minggu
2. **Buktikan lewat DevTools** bahwa Internet ≠ Web ≠ Browser, dan satu halaman = banyak file
3. **Kenali 3 jenis website** (statis, dinamis, interaktif) dan tebak sendiri dari contoh nyata
4. **Bongkar arsitektur client-server** lewat analogi restoran, buktikan 7 langkah alurnya lewat DevTools & terminal, plus paham perjalanan DNS dan pipeline rendering browser
5. **Kupas HTTP** — method GET/POST/PUT/DELETE (CRUD), status code 2xx-5xx, dibuktikan langsung
6. **Bedakan client-side vs server-side** — kode yang boleh dilihat vs yang rahasia, dan kenapa itu penting untuk keamanan
7. **Install & nyalakan Laragon** — server lokal pribadi, siap dipakai 15 minggu ke depan
8. **Buktikan localhost vs file://** — kenapa PHP wajib diakses lewat `http://localhost/`
9. **Install & setting VS Code + Emmet** — alat tempur ngoding sepanjang semester
10. **Project Kickoff** — pilih tema UMKM, buat folder di `www`, `git init` dengan 2 commit, wireframe kasar

Semua ini adalah **fondasi**. Minggu depan kita mulai menulis HTML sungguhan untuk proyek semester — dan setiap konsep hari ini (client-server, HTTP, localhost, Git) akan terus dipakai berulang-ulang, bukan cuma sekali lalu dilupakan.

---

## Diskusi Kelas

1. **"Internet = Web = Browser?"** Setuju atau tidak? Jelaskan dengan analogimu sendiri!
2. **"Coba sebutkan satu website favoritmu. Menurutmu itu statis, dinamis, atau interaktif? Kenapa?"**
3. **"Pernah mengalami error 404 saat browsing? Ceritakan! Apa yang kamu lakukan saat itu?"**
4. **"Kalau Google adalah website interaktif, menurutmu teknologi apa yang membuatnya bisa menampilkan hasil pencarian dalam hitungan detik?"**
5. **"Kenapa password tidak boleh dikirim lewat method GET? Coba tebak apa yang terjadi kalau kita login lewat GET dan ada orang lain melihat layar/riwayat browser kita?"**
6. **"Kalau kalian jadi pemilik usaha yang jadi tema proyek kalian, fitur apa yang menurut kalian PALING penting ada di website usaha itu? Kenapa?"**

---

## Kesalahan yang Sering Dilakukan

### 1. Menganggap Internet = Web
**Salah:** "Internet lemot nih, web-nya gak bisa dibuka."
**Benar:** Internet adalah jalannya, web adalah kendaraannya. Kalau web lemot, bisa jadi jalannya (internet) atau kendaraannya (server) yang bermasalah.

### 2. Menganggap Semua Website Dibuat dengan HTML Saja
**Salah:** "Website kan cuma HTML doang, masa susah?"
**Benar:** Website modern memakai HTML (struktur) + CSS (tampilan) + JavaScript (interaksi) + PHP (logika server) + MySQL (database) — kombinasi, bukan satu bahasa saja.

### 3. Menganggap HTTP = HTTPS
**Salah:** "Sama aja kok HTTP sama HTTPS."
**Benar:** HTTPS punya lapisan enkripsi (SSL/TLS) yang membuat data terkirim tidak bisa dibaca pihak ketiga. HTTPS = HTTP + Keamanan.

### 4. Menganggap PHP Berjalan di Browser
**Salah:** "Kode PHP-nya bisa dilihat kan lewat Inspect Element?"
**Benar:** Kode PHP **tidak pernah** sampai ke browser. Yang sampai hanya **output HTML**-nya (lihat lagi Bagian 6).

### 5. Mengakses File PHP Lewat `file:///`
**Salah:** Membuka file PHP langsung dari File Explorer (double-click) — yang muncul kode mentah.
**Benar:** File PHP **harus** dibuka lewat `http://localhost/` supaya Apache menjalankan PHP-nya (lihat lagi Bagian 8).

### 6. Lupa `git commit` Setelah Progres Penting
**Salah:** Mengerjakan berjam-jam tanpa sekalipun commit, lalu tiba-tiba laptop error/file corrupt dan semua progres hilang.
**Benar:** Biasakan commit setiap menyelesaikan satu bagian kecil yang berarti — bukan cuma di akhir sesi.

---

## Best Practice

1. Gunakan browser modern (Chrome, Edge, Firefox) — hindari browser lama/tidak umum
2. Kuasai Chrome DevTools (`F12`) — ini senjata utama web developer sepanjang karier
3. Selalu akses proyek yang sudah pakai PHP lewat `http://localhost/`, jangan `file:///`
4. Bedakan dengan jelas Internet, Web, dan Browser saat menjelaskan ke orang lain
5. Pahami alur request-response — ini fondasi debugging ke depannya
6. Jangan panik dengan error — 404, 500, 403 adalah "teman" developer, pelajari artinya, jangan dihindari
7. Biasakan `git commit` setiap kali menyelesaikan progres, bukan cuma di akhir
8. Catat istilah-istilah baru yang kamu pelajari hari ini di buku catatan sendiri
9. Jangan pernah taruh password/API key di kode client-side (HTML/CSS/JS)

---

> [interactive]

## Mini Challenge (15 menit)

**Tugas:** Buktikan kamu memahami arsitektur client-server dengan caramu sendiri.

Buat **diagram manual** (di kertas/buku, foto kalau perlu) yang menjelaskan alur: kamu mengetik `https://www.politap.ac.id` di browser → apa yang terjadi langkah demi langkah hingga halaman muncul.

Gunakan elemen berikut dalam diagrammu: Client (Browser), Internet, DNS, Server POLITAP, HTTP Request, HTTP Response, File HTML, Kode PHP (kalau ada), Database MySQL (kalau ada).

---

> [quiz]

## Quiz

### A. Pilihan Ganda (10 Soal)

**1.** Manakah pernyataan yang **PALING TEPAT** tentang hubungan Internet dan Web?
- a) Internet dan Web adalah dua hal yang sama
- b) Internet adalah layanan yang berjalan di atas Web
- c) Web adalah salah satu layanan yang berjalan di atas Internet ✅
- d) Web tidak membutuhkan Internet

**2.** Protokol yang digunakan browser dan server untuk berkomunikasi adalah...
- a) FTP
- b) SMTP
- c) HTTP ✅
- d) TCP/IP

**3.** Status code HTTP yang menunjukkan "halaman tidak ditemukan" adalah...
- a) 200
- b) 301
- c) 404 ✅
- d) 500

**4.** Berikut ini yang **BUKAN** termasuk website statis adalah...
- a) Halaman profil perusahaan yang isinya tetap
- b) Landing page sederhana
- c) Portal berita yang update tiap hari ✅
- d) Portofolio pribadi dengan HTML murni

**5.** PHP termasuk dalam kategori...
- a) Client-side programming
- b) Server-side programming ✅
- c) Database management
- d) Frontend framework

**6.** Fungsi dari Laragon adalah...
- a) Text editor untuk menulis kode
- b) Paket yang berisi Apache, MySQL, PHP untuk server lokal ✅
- c) Browser khusus developer
- d) Framework CSS

**7.** Manakah URL yang **BENAR** untuk mengakses file PHP di localhost?
- a) `file:///D:/laragon/www/index.php`
- b) `http://localhost/index.php` ✅
- c) `D:\laragon\www\index.php`
- d) `localhost.exe/index.php`

**8.** Database dalam arsitektur web berfungsi sebagai...
- a) Tempat menyimpan file HTML
- b) Tempat menyimpan data terstruktur ✅
- c) Web server
- d) Aplikasi browser

**9.** HTTP method yang digunakan untuk mengirim data login username dan password adalah:
- a) GET
- b) POST ✅
- c) PUT
- d) DELETE

**10.** Jika server mengalami error pada kode PHP-nya, status code yang muncul adalah...
- a) 200 OK
- b) 301 Redirect
- c) 404 Not Found
- d) 500 Internal Server Error ✅

**Kunci Jawaban:** 1-c, 2-c, 3-c, 4-c, 5-b, 6-b, 7-b, 8-b, 9-b, 10-d

### B. Benar/Salah (5 Soal)

1. Website statis menggunakan database untuk menyimpan kontennya. → **SALAH** (kontennya ditulis manual di HTML, tanpa database)
2. HTTPS lebih aman daripada HTTP karena data yang dikirim dienkripsi. → **BENAR** (SSL/TLS)
3. Browser adalah satu-satunya aplikasi yang bisa mengakses internet. → **SALAH** (ada email client, game online, FTP client, dll)
4. Status code 301 berarti halaman dialihkan ke URL baru. → **BENAR** (301 Moved Permanently)
5. Kode PHP bisa dilihat user lewat "View Page Source" di browser. → **SALAH** (PHP dijalankan di server, yang sampai ke browser hanya output HTML-nya)

### C. Uraian Singkat (5 Soal)

1. Jelaskan perbedaan Internet, World Wide Web (WWW), dan Browser! Gunakan analogimu sendiri!
2. Sebutkan dan jelaskan 3 jenis website! Berikan masing-masing 1 contoh nyata!
3. Gambarkan alur komunikasi client-server saat seseorang membuka website, dari URL diketik hingga halaman muncul!
4. Apa perbedaan utama client-side programming dan server-side programming? Berikan contoh bahasa untuk masing-masing!
5. Jelaskan status code 200, 404, dan 500! Kapan masing-masing muncul, dan apa yang harus dilakukan developer saat menemuinya?

---

> [assignment]

## Tugas Mandiri

### Tugas 1: Analisis Teknologi & Arsitektur Website

**Tujuan:** Memahami teknologi yang dipakai website populer dan menganalisis arsitektur client-server-nya secara mandiri.

**Deskripsi:** Pilih **3 website** dari kategori berbeda (portal berita, e-commerce, media sosial, atau website kampus), lalu analisis mendalam pakai Chrome DevTools (persis seperti Bagian 2-4 di atas, tapi sekarang mandiri di rumah).

**Ketentuan:**
1. Setiap website dianalisis via **Chrome DevTools (F12 → Network tab)**
2. Screenshot tab Network untuk setiap website
3. Analisis minimal mencakup:

| Aspek | Yang Dianalisis |
|-------|------------------|
| Jenis Website | Statis / Dinamis / Interaktif? Alasan? |
| Jumlah Request | Berapa banyak file yang diminta browser? |
| Total Ukuran | Berapa KB/MB total data yang di-download? |
| Teknologi Client | HTML, CSS, JavaScript apa yang terlihat? |
| Status Code | Apakah ada 200, 301, 404, 500? |
| Alur Request-Response | Jelaskan langkah demi langkah |

**Format Pengumpulan:** File PDF (maksimal 5 halaman), dikumpulkan lewat platform LMS, deadline Jumat 23:59 WIB.

**Rubrik Penilaian:**

| Aspek | Bobot | Kriteria |
|-------|-------|----------|
| Ketepatan Analisis | 40% | Jenis website, alur komunikasi, status code benar |
| Kelengkapan Data | 30% | Screenshot Network tab, jumlah request, ukuran file |
| Penggunaan DevTools | 20% | Mampu mengidentifikasi komponen request/response |
| Kerapihan & Bahasa | 10% | Penulisan rapi, bahasa Indonesia baku |

---

## Progress Proyek Semester

Sesuai milestone W01 di `PROJECT_BRIEF.md`, yang harus sudah dimiliki setelah pertemuan ini:

1. ✅ Memahami gambaran besar proyek semester (sudah baca `PROJECT_BRIEF.md`)
2. ✅ Membentuk kelompok (atau individu, sesuai kesepakatan kelas)
3. ✅ Memilih **satu** tema UMKM dari 8 pilihan
4. ✅ Laragon terinstal, Apache & MySQL berjalan (Start All)
5. ✅ VS Code terinstal dengan 4 ekstensi wajib
6. ✅ Folder proyek sudah dibuat di `D:/laragon/www/<nama-proyek>/`
7. ✅ Repositori Git sudah di-`init`, minimal 2 commit
8. ✅ Wireframe kasar halaman Beranda sudah digambar

## Persiapan Pertemuan Berikutnya

Untuk minggu depan (W02 — HTML5 Semantic Markup, Forms & Accessibility Basics):

1. **Selesaikan Tugas Mandiri** minggu ini, kumpulkan tepat waktu
2. **Pastikan Laragon & VS Code** berfungsi normal (Start All tanpa error)
3. **Pastikan folder proyek** `D:\laragon\www\<nama-proyek>\` sudah dibuat sesuai tema UMKM pilihanmu, dan `git init` sudah dijalankan
4. **Baca referensi** HTML dasar di MDN Web Docs: https://developer.mozilla.org/en-US/docs/Web/HTML
5. **Bawa foto/logo usaha** (file .jpg/.png, boleh placeholder) — dipakai untuk latihan tag `<img>` di halaman beranda proyek minggu depan
6. **Bawa wireframe kasar** halaman beranda yang sudah dibuat di Bagian 10

---

## Selesai — Sampai Jumpa Minggu Depan!

Kalian baru saja menyelesaikan minggu pertama dari 16 minggu perjalanan. Fondasinya sudah tertanam: kalian paham cara kerja web, punya server lokal sendiri, punya editor yang siap pakai, dan sudah punya folder proyek dengan Git aktif. Minggu depan kita mulai menulis kode HTML sungguhan.

**[← Kembali ke Bagian 1 / Daftar Isi Minggu 1](view.html?file=materi/week-01/materi.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 1, Bagian 11/11 (Selesai)</i></p>
