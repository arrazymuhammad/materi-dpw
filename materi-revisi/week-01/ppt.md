# PPT SLIDES: WEEK 01 - INTRODUCTION TO WEB TECHNOLOGY
**Mata Kuliah:** IFK1317 - Desain dan Pemrograman Web 1  
**Program Studi:** Teknologi Informasi | Politeknik Negeri Ketapang (POLITAP)  
**Durasi:** 300 Menit (1 Pertemuan)

---

## SLIDE 1: COVER
# DESAIN DAN PEMROGRAMAN WEB 1
## Pertemuan 1: Introduction to Web Technology
**Dosen Pengampu:** Tim Dosen Teknologi Informasi  
**Politeknik Negeri Ketapang (POLITAP)**  
*Semester 1 | 3 SKS | Project Based Learning (PBL)*

---

## SLIDE 2: AGENDA HARI INI
1. **Orientasi Perkuliahan:** Kontrak, Sistem Penilaian, & PBL
2. **Evolusi Web:** Internet vs Web & Era Web 1.0 - 3.0
3. **Jenis Website:** Statis, Dinamis, vs Interaktif
4. **Arsitektur Web:** Client-Server & Analogi Restoran
5. **Protokol HTTP:** Request, Response, & Status Code
6. **Ekosistem Pemrograman:** Client-Side vs Server-Side
7. **Arsitektur Web Server:** Pengenalan XAMPP (Apache, MySQL, PHP)
8. **Pengenalan Proyek Semester & Tugas Mandiri**

---

## SLIDE 3: KONTRAK PERKULIAHAN & ATURAN MAIN
* **Kehadiran:** Minimal 80% (Syarat mengikuti UAS)
* **Keterlambatan:** Maksimal 15 menit (Toleransi logis)
* **Budaya Kelas:**
  * Aktif bertanya & berdiskusi (Tidak ada pertanyaan bodoh!)
  * Membawa laptop sendiri & siap ngoding
  * Perhatian penuh saat demonstrasi (Layar ditutup sementara)
* **Etika:** Larangan keras plagiasi & copy-paste tanpa pemahaman!

---

## SLIDE 4: KOMPONEN PENILAIAN
* **Proyek Semester (PBL): 40%** *(Evaluasi berlanjut minggu 1-16)*
* **Ujian Tengah Semester (UTS): 20%** *(Minggu ke-8 - Presentasi Frontend)*
* **Ujian Akhir Semester (UAS): 20%** *(Minggu ke-16 - Presentasi Fullstack)*
* **Tugas Mandiri & Quiz: 10%** *(Latihan mingguan & pre-test/post-test)*
* **Keaktifan & Partisipasi: 10%** *(Diskusi kelas & problem solving)*

---

## SLIDE 5: ALUR PROJECT BASED LEARNING (PBL)
* Kita tidak belajar teori kosong! Setiap minggu kita membangun **Satu Proyek Utuh**.
* **Fase 1 (W01 - W07): Frontend Development**
  * Membangun UI/UX responsif dengan HTML5, CSS3, & Tailwind CSS.
* **Fase 2 (W08): UTS - Presentasi & Evaluasi UI**
* **Fase 3 (W09 - W15): Backend & Database Development**
  * Menghidupkan web dengan PHP Native, MySQL, CRUD, & Autentikasi.
* **Fase 4 (W16): UAS - Launching & Presentasi Fullstack App**

---

## SLIDE 6: INTERNET VS WEB
### Apakah Internet = Web? **TIDAK!**

| Karakteristik | Internet | World Wide Web (WWW) |
| :--- | :--- | :--- |
| **Definisi** | Infrastruktur jaringan fisik global | Layanan informasi digital di atas internet |
| **Analogi** | Jalan raya & rel kereta api global | Mobil, bus, & truk yang melintasi jalan tersebut |
| **Layanan Lain** | Email (SMTP), Game Online, FTP, WhatsApp | Halaman web berbasis dokumen HTML (HTTP/HTTPS) |

---

## SLIDE 7: EVOLUSI WEB (1.0 → 2.0 → 3.0)
* **Web 1.0 (1990 - 2004): Read-Only Era**
  * Web statis, seperti majalah digital atau brosur online.
  * Komunikasi satu arah (Pengguna hanya membaca).
* **Web 2.0 (2004 - Sekarang): Read-Write Era**
  * Web dinamis & sosial (Facebook, YouTube, Tokopedia).
  * Pengguna menjadi pembuat konten *(User Generated Content)*.
* **Web 3.0 (Masa Depan): Read-Write-Own Era**
  * Web terdesentralisasi, AI-driven, & Blockchain/Semantic Web.

---

## SLIDE 8: KLASIFIKASI WEBSITE
### 1. Website Statis
* **Apa itu?** Web yang kontennya tetap, file HTML ditulis manual oleh developer.
* **Kapan dipakai?** Company profile sederhana, portofolio pribadi, landing page.
* **Analogi:** Brosur cetak yang dipajang di papan pengumuman.

### 2. Website Dinamis
* **Apa itu?** Konten berubah otomatis sesuai data di database atau siapa yang login.
* **Kapan dipakai?** Portal berita, e-commerce, sistem informasi kampus (SIAKAD).
* **Analogi:** Papan informasi elektronik yang datanya diupdate via ruang kontrol.

### 3. Website Interaktif
* **Apa itu?** Web dengan respons instan tanpa reload halaman penuh (SPA).
* **Kapan dipakai?** Google Docs, Trello, Web Games, Dashboard Analitik Realtime.
* **Analogi:** Aplikasi desktop/smartphone yang berjalan di dalam browser.

---

## SLIDE 9: ARSITEKTUR CLIENT-SERVER
 Bagaimana website bisa muncul di layar laptopmu?

```
[ BROWSER (Client) ] --- 1. Request (Minta Data) ---> [ WEB SERVER ]
[ Laptop / HP      ] <--- 2. Response (Kirim HTML) -- [ Apache/PHP ]
```

* **Client (Pelanggan):** Aplikasi browser (Chrome, Edge, Firefox) yang meminta halaman web.
* **Server (Pelayan/Dapur):** Komputer super spesifik yang menyimpan kode & melayani permintaan 24/7.

---

## SLIDE 10: ANALOGI RESTORAN (CLIENT-SERVER)
* **Pelanggan (Client / Browser):**
  * Kamu duduk di meja dan melihat menu (mengetik URL di browser).
* **Pelayan (HTTP Protocol):**
  * Mencatat pesananmu dan membawanya ke dapur (HTTP Request).
  * Mengantarkan makanan matang dari dapur ke mejamu (HTTP Response).
* **Dapur (Web Server & PHP):**
  * Koki memasak bahan mentah sesuai pesanan (Memproses logika kode PHP).
* **Gudang Bahan (Database MySQL):**
  * Tempat menyimpan daging, sayur, & bumbu (Tempat menyimpan data user, produk, dll).

---

## SLIDE 11: PROTOKOL HTTP (HYPERTEXT TRANSFER PROTOCOL)
* Bahasa komunikasi resmi antara **Browser** dan **Web Server**.
* **HTTP Request (Dari Browser ke Server):**
  * `GET`: Minta data (Contoh: Buka halaman beranda).
  * `POST`: Kirim data rahasia/banyak (Contoh: Login, isi form pendaftaran).
* **HTTP Response (Dari Server ke Browser):**
  * Berisi Status Code + Headers + Body (Kode HTML/CSS/JS).

---

## SLIDE 12: STATUS CODE HTTP (KODE KONDISI)
 KODE RAHASIA SERVER KEPADA BROWSER:

* **200 OK:** Sukses! Permintaan berhasil diproses.
* **301 / 302 Redirect:** Dialihkan! Halaman pindah ke alamat baru.
* **400 Bad Request:** Data yang dikirim client rusak / salah format.
* **401 Unauthorized / 403 Forbidden:** Dilarang masuk / Butuh hak akses (Login).
* **404 Not Found:** Halaman tidak ditemukan! (Salah ketik URL).
* **500 Internal Server Error:** Server crash / Ada kode PHP yang error (Salah developer!).

---

## SLIDE 13: CLIENT-SIDE VS SERVER-SIDE
 Siapa mengerjakan apa?

| Karakteristik | Client-Side (Frontend) | Server-Side (Backend) |
| :--- | :--- | :--- |
| **Lokasi Eksekusi** | Di browser komputer pengguna | Di mesin server web jarak jauh |
| **Bahasa Utama** | HTML, CSS, JavaScript | PHP, Node.js, Python, Java |
| **Akses Database** | TIDAK BISA (Bahaya Keamanan!) | BISA (Terhubung langsung ke MySQL) |
| **Fungsi Utama** | Struktur, Tampilan/UI, & Interaksi | Logika Bisnis, Keamanan, & Olah Data |
| **Analogi** | Interior restoran, meja, & plating | Rahasia resep koki & manajemen gudang |

---

## SLIDE 14: ARSITEKTUR WEB SERVER (LOKAL)
* Sebelum web di-upload ke internet, developer bekerja di **Localhost** (Komputer sendiri).
* Kita membutuhkan paket **XAMPP**:
  * **Apache:** Mesin Web Server (Menerima request HTTP & mengirim response).
  * **PHP Runtime:** Mesin penerjemah kode logika server-side.
  * **MySQL:** Mesin pengelola database relasional.
  * **phpMyAdmin:** Antarmuka visual web untuk mengelola database MySQL.

---

## SLIDE 15: STRUKTUR PROYEK WEB PERTAMA KITA
* Di dalam XAMPP, semua web harus disimpan di folder: `C:\xampp\htdocs\`
* **Aturan Emas Penamaan Folder & File:**
  *Gunakan huruf kecil semua (lowercase).*
  *Gunakan tanda hubung (`-`) untuk spasi (kebab-case).*
  *Jangan gunakan simbol aneh atau spasi!*
* **Contoh:** `htdocs/dpw/minggu-01/index.html`
* **Cara Akses yang Benar:** `http://localhost/dpw/minggu-01/`
* **Cara Akses yang SALAH:** `file:///C:/xampp/htdocs/...` (Apache & PHP tidak aktif!)

---

## SLIDE 16: DEMONSTRASI DOSEN (LIVE CODING)
**Apa yang akan disaksikan sekarang:**
1. Mengaktifkan Apache & MySQL di XAMPP Control Panel.
2. Membedakan akses `file:///` vs `http://localhost/`.
3. Membedah rahasia HTTP menggunakan **Chrome DevTools (F12) -> Network Tab**.
4. Melihat perbedaan nyata kode HTML statis vs PHP dinamis.
5. Mensimulasikan error **404 Not Found** secara sengaja di Network Tab.

*(Tutup layar laptop kalian, perhatikan layar proyektor!)*

---

## SLIDE 17: PENGENALAN PROYEK SEMESTER
* Dalam 16 minggu ke depan, kelas ini akan dibangun berkelompok (3-4 orang).
* **Pilihan Tema Proyek PBL:**
  1. **Sistem Informasi Akademik / Kemahasiswaan**
  2. **Portal Berita / Blog Kampus Ketapang**
  3. **Katalog Produk E-Commerce / UMKM Lokal**
  4. **Sistem Manajemen Inventaris Lab TI**
* **Target Minggu Ini:** Bentuk kelompok, tentukan tema, dan instalasi tools wajib!

---

## SLIDE 18: TUGAS MANDIRI MINGGU 01
**Judul Tugas:** Analisis Teknologi & Arsitektur Website
* **Deskripsi:** Pilih 3 website populer (misal: Portal Berita, E-Commerce, web statis).
* **Tugasmu:**
  1. Klasifikasikan jenis website (Statis/Dinamis/Interaktif) & berikan alasan.
  2. Identifikasi teknologi yang terlihat via Wappalyzer / Chrome DevTools.
  3. Gambarkan alur HTTP Request & Response web tersebut dengan bahasa sendiri.
* **Format Submission:** Laporan PDF (Maksimal 3-5 halaman), dikumpulkan sebelum pertemuan W02.

---

## SLIDE 19: PERSIAPAN MINGGU DEPAN (W02)
* **Topik W02:** HTML Fundamentals (Struktur Dokumen, Teks, Link, Tabel, & Gambar).
* **Wajib Dipersiapkan Mahasiswa:**
  1. XAMPP & VS Code sudah terinstal dan berjalan lancar di laptop.
  2. Sudah membuat folder kerja: `htdocs/dpw/minggu-02/`.
  3. Membaca referensi W3Schools HTML Tutorial bab dasar.
* **Siapkan jemari kalian, minggu depan kita mulai mengetik ribuan baris kode!**

---

## SLIDE 20: Q&A & TERIMA KASIH
# ADA PERTANYAAN?
* *"Satu-satunya cara untuk belajar pemrograman web adalah dengan menulis kode, membuat kesalahan, memecahkan error, dan mengulanginya lagi."*

**Tim Dosen Teknologi Informasi**  
Politeknik Negeri Ketapang (POLITAP) | IFK1317 - Desain dan Pemrograman Web 1
