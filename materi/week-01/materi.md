<!--
[week]
title: Introduction to Web Technology
description: Fondasi teknologi web, arsitektur client-server, HTTP, environment lokal, dan kickoff proyek semester.
-->

# MATERI KULIAH: MINGGU 01 - INTRODUCTION TO WEB TECHNOLOGY

**Mata Kuliah:** IFK1317 - Desain dan Pemrograman Web 1
**Program Studi:** Teknologi Informasi
**Institusi:** Politeknik Negeri Ketapang (POLITAP)
**Minggu ke-1 dari 16 | Durasi: 6 jam (360 menit)**

---

📍 **Bagian 1 dari 11** — Minggu ini dibagi jadi 11 bagian yang saling terhubung ("lanjut" di ujung tiap bagian), supaya enak dibaca sedikit-sedikit tanpa harus scroll satu halaman raksasa. Ikuti urut dari Bagian 1, jangan loncat.

**Daftar Isi Minggu 1:**

| Bagian | Isi | Durasi |
|--------|-----|--------|
| 1 (halaman ini) | Orientasi Kelas & Cara Belajar | 20 menit |
| [2](view.html?file=materi/week-01/materi-2.md) | Buktikan Web Itu Nyata Lewat DevTools | 30 menit |
| [3](view.html?file=materi/week-01/materi-3.md) | Kenali Jenis-Jenis Website | 30 menit |
| [4](view.html?file=materi/week-01/materi-4.md) | Bongkar Client-Server Lewat Analogi Restoran | 35 menit |
| [5](view.html?file=materi/week-01/materi-5.md) | Ngobrol dengan Server Pakai HTTP | 35 menit |
| [6](view.html?file=materi/week-01/materi-6.md) | Kode yang "Boleh Dilihat" vs "Rahasia" | 30 menit |
| [7](view.html?file=materi/week-01/materi-7.md) | Install & Nyalakan Laragon | 50 menit |
| [8](view.html?file=materi/week-01/materi-8.md) | Buktikan localhost vs file:// | 30 menit |
| [9](view.html?file=materi/week-01/materi-9.md) | Install & Setting VS Code + Emmet | 45 menit |
| [10](view.html?file=materi/week-01/materi-10.md) | Project Kickoff: Bangun Rumah Proyek Semester | 50 menit |
| [11](view.html?file=materi/week-01/materi-11.md) | Penutup: Ringkasan, Diskusi, Quiz, Tugas | 45 menit |

---

> [markdown]

## Cara Membaca Modul Ini

Modul ini **bukan** "baca teori dulu 2 jam, baru praktik 4 jam". Modul ini mengalir seperti kalian sedang duduk di kelas dan dosen sedang live-coding di depan: dosen jelaskan sedikit → dosen contohkan → kalian coba sendiri di laptop masing-masing → lanjut ke bagian berikutnya. Buka file ini di satu layar (atau HP), laptop/PC dengan browser + VS Code di layar lain, dan ikuti dari atas ke bawah **tanpa meloncat**. Setiap kali ada instruksi "**Coba sekarang:**", berhenti membaca, benar-benar lakukan itu di komputer kalian, baru lanjut baca.

Karena mata kuliah ini 80%-nya praktikum, materi teori di sini sengaja ditulis **secukupnya untuk mengerti KENAPA**, bukan uraian akademik panjang lebar. Begitu kalian paham "kenapa", kita langsung buktikan dengan tangan sendiri.

Kenapa dipecah jadi 11 bagian, bukan satu file raksasa? Supaya kalian bisa: (1) fokus satu topik dulu sampai tuntas sebelum lanjut, (2) gampang menandai sudah sampai mana kalau harus jeda (istirahat, ganti sesi praktikum), dan (3) gampang dibuka ulang minggu depan kalau ada bagian yang perlu direview lagi — cukup klik langsung ke bagian yang dimaksud dari tabel di atas, tidak perlu scroll panjang.

Pertemuan hari ini mengikuti alur berikut (10 langkah besar, mengalir dari menit ke-1 sampai menit ke-360):

1. Orientasi kelas (kontrak, penilaian, PBL) — 20 menit
2. Buktikan web itu nyata lewat DevTools — 30 menit
3. Kenali jenis-jenis website — 30 menit
4. Bongkar client-server lewat analogi restoran — 35 menit
5. Ngobrol dengan server pakai HTTP — 35 menit
6. Kode yang "boleh dilihat" vs "rahasia" — 30 menit
7. Install & nyalakan Laragon — 50 menit
8. Buktikan localhost vs file:// — 30 menit
9. Install & setting VS Code + Emmet — 45 menit
10. Project Kickoff: bangun rumah proyek semester — 50 menit

Bagian 11 (±45 menit) dipakai untuk ringkasan, diskusi, quiz, dan penjelasan tugas di bagian penutup. Total 360 menit (6 jam).

---

## Kenapa Kamu Perlu Serius di Minggu Pertama Ini?

"Cuma buka website doang kok perlu ribet belajar arsitektur?"

**Banyak mahasiswa tahun pertama gagal di pertengahan semester** karena mereka langsung loncat ke HTML/PHP tanpa paham konsep dasarnya. Mereka bisa menulis kode, tapi begitu muncul error "_404 Not Found_" atau "_500 Internal Server Error_", mereka bingung harus mulai debug dari mana — karena tidak pernah paham apa yang sebenarnya terjadi di baliknya.

Bayangkan kamu ingin jadi **mekanik mobil**. Kamu bisa langsung belajar ganti ban atau isi oli. Tapi begitu mobil mogok total, kamu tidak akan tahu mana yang harus diperbaiki karena tidak paham bagaimana mesin bekerja secara keseluruhan. Web development sama persis: kamu bisa saja meniru-niru kode dari tutorial YouTube tanpa paham apapun, dan itu akan berjalan baik-baik saja... sampai suatu hari errornya beda dari yang ada di tutorial, dan kamu buntu total karena tidak pernah membangun fondasi cara berpikirnya.

**Web developer yang baik bukan yang cuma bisa menulis kode, tapi yang paham alur kerja dari ujung ke ujung.** Developer di industri (Google, Tokopedia, Gojek) dibayar mahal bukan karena hafal tag HTML, tapi karena paham arsitektur: bagaimana request dikirim, data diproses, respons dikembalikan, dan bagaimana mengoptimalkan seluruh rantai itu. Semakin senior seorang developer, semakin sedikit waktu mereka habiskan mengetik kode baru, dan semakin banyak waktu dihabiskan untuk *membaca* dan *memahami* sistem yang sudah ada — kemampuan itu dimulai dari fondasi konsep, bukan hafalan sintaks.

Minggu ini adalah fondasi dari **semua** yang akan kamu pelajari 16 minggu ke depan. Kuat di sini, ringan di minggu-minggu berikutnya. Lemah di sini, kamu akan terus merasa "kok makin lama makin bingung" setiap minggu berikutnya menambah lapisan baru di atas fondasi yang rapuh.

> 🖼️ **Gambaran Akhir Semester** — Ini yang akan kalian bangun selama 16 minggu ke depan: website UMKM dua bagian (sisi publik + sisi admin dengan login). Contoh referensi yang akan dosen live-coding sepanjang semester bertema "Kedai Kopi Nusantara":
>
> ![Screenshot beranda proyek referensi Kedai Kopi Nusantara — tampilan akhir yang akan dicapai di UAS](placeholder-preview-beranda-kedai-kopi.png)
> ![Screenshot halaman admin/manage proyek referensi — dashboard kelola produk dengan login](placeholder-preview-admin-kedai-kopi.png)
>
> *(Placeholder — diisi screenshot proyek referensi final begitu selesai dibangun. Tujuannya: sejak minggu pertama kalian sudah tahu persis "bentuk akhir" yang sedang dituju, bukan bayangan abstrak.)*

---

## Learning Outcomes

Setelah mengikuti perkuliahan minggu ini, mahasiswa mampu:
1. Menjelaskan konsep dasar teknologi web
2. Menjelaskan arsitektur client-server
3. Menjelaskan proses komunikasi HTTP
4. Membedakan website statis, dinamis, dan interaktif
5. Mengenali teknologi client-side dan server-side
6. Menyiapkan environment pengembangan lokal (Laragon, VS Code, Git) dan memulai proyek semester

---

# LANGKAH 1 — ORIENTASI KELAS (20 menit)

Sebelum masuk materi teknis, kita sepakati dulu aturan main satu semester ke depan.

## Kontrak Perkuliahan

**A. Kehadiran**
- Minimal **80% kehadiran** (12 dari 16 pertemuan) sebagai syarat mengikuti UAS
- Keterlambatan maksimal **15 menit** — lewat itu dianggap tidak hadir
- Sakit → wajib surat keterangan dokter

**B. Tugas & Penilaian**
- Semua tugas dikumpulkan tepat waktu (deadline: Jumat 23:59 WIB)
- Terlambat: potong nilai 10% per hari
- Plagiasi = nilai 0 langsung, tanpa toleransi

**C. Budaya Kelas**
- Tidak ada pertanyaan bodoh — bertanyalah kalau tidak paham
- Saat dosen demo/live coding, laptop ditutup dulu, fokus dengar
- Aktif berdiskusi dan bantu teman yang kesulitan

## Sistem Penilaian

| Komponen | Bobot | Keterangan |
|----------|-------|------------|
| Proyek Semester (PBL) | 40% | Evaluasi bertahap minggu 1-16 |
| Ujian Tengah Semester (UTS) | 20% | Presentasi frontend minggu ke-8 |
| Ujian Akhir Semester (UAS) | 20% | Presentasi fullstack minggu ke-16 |
| Tugas Mandiri & Quiz | 10% | Latihan mingguan & pre-test/post-test |
| Keaktifan & Partisipasi | 10% | Diskusi kelas & problem solving |

Perhatikan: **40% nilai kalian datang dari satu proyek yang sama**, dievaluasi bertahap tiap minggu — bukan dari ujian tulis dadakan. Ini artinya kalau kalian konsisten mengerjakan progres tiap minggu (bukan mengejar di minggu-minggu terakhir), nilai proyek kalian otomatis terjaga. Sebaliknya, melewatkan progres 2-3 minggu berturut-turut akan sangat sulit dikejar karena setiap minggu **membangun di atas** minggu sebelumnya (lihat bagian PBL di bawah).

## Kenapa Metode Belajarnya Beda: Project Based Learning (PBL)

Di DPW1 kalian tidak belajar teori lalu ujian tulis di akhir. Kalian akan **membangun satu proyek nyata** secara bertahap dari minggu 1 sampai minggu 16 — setiap minggu ada progres baru yang harus terlihat, dan progres itu **menumpuk** (tidak pernah mulai dari nol lagi).

Bandingkan dengan cara belajar tradisional: minggu 1 belajar konsep A lalu lupa, minggu 2 belajar konsep B lalu lupa, dst, baru di akhir semester semuanya "digabungkan" secara mendadak untuk ujian akhir — pendekatan ini sering gagal karena mahasiswa tidak pernah benar-benar **memakai** konsep A saat belajar konsep B, sehingga koneksi antar-konsep tidak pernah terbentuk.

Dengan PBL, konsep A (misalnya HTML minggu 2) langsung dipakai lagi saat belajar konsep B (CSS minggu 3), lagi saat belajar konsep C (Tailwind minggu 4), dst — sampai minggu 16 kalian sudah memakai HTML **berkali-kali** dalam konteks nyata, bukan cuma sekali lalu lupa.

```
FASE 1 (W01-W07): FRONTEND DEVELOPMENT
  W01 Web Fundamentals, Dev Environment (Laragon) & Project Kickoff  ← KITA DI SINI
  W02 HTML5 Semantic Markup, Forms & Accessibility Basics
  W03 CSS Fundamentals & Visual Hierarchy
  W04 Responsive Layout & Styling Lengkap dengan Tailwind CSS
  W05 HTML & CSS Lanjutan — Website Multi-Halaman
  W06 HTML & CSS Lanjutan — Antarmuka Halaman Admin/Manage
  W07 JavaScript Fundamentals, DOM & Komponen Interaktif Dasar

FASE 2 (W08): UTS — Interactive Responsive Frontend

FASE 3 (W09-W15): JAVASCRIPT LANJUTAN & PHP BRIDGE
  W09 JavaScript Lanjutan — Komponen Interaktif & Integrasi Proyek
  W10 JavaScript Lanjutan — Array, Object, Render List, Search/Filter & Fetch API
  W11 PHP Dasar & Templating (include/require)
  W12 Mengenal Database & phpMyAdmin
  W13 Menghubungkan PHP ke MySQL dengan PDO
  W14 CRUD Lengkap — Menghidupkan Halaman Manage
  W15 Autentikasi Dasar & Final Testing

FASE 4 (W16): UAS — Final Project Presentation & Code Defense
```

**Proyek yang akan dibangun:** website katalog/profil UMKM dua bagian — sisi publik (beranda, katalog produk/menu, detail produk, tentang, kontak) dan sisi admin (login + kelola produk). Sepanjang semester, dosen live-coding proyek referensi bertema **"Kedai Kopi Nusantara"** yang bisa kalian ikuti langkah demi langkah. Kalian membangun proyek dengan pola **persis sama**, tapi dengan **tema UMKM sendiri** (kedai kopi, toko kue, laundry, barbershop, toko pakaian, warung makan, toko oleh-oleh, atau toko elektronik/aksesoris HP). Detail lengkap di dokumen `PROJECT_BRIEF.md` — akan kita buka bersama di Bagian 10.

Kenapa dosen memilih tema "Kedai Kopi Nusantara" sebagai contoh, bukan langsung tema kalian masing-masing? Supaya kalian bisa **fokus meniru pola/struktur/logika** dari contoh dosen tanpa bingung "ini punya saya atau punya dosen" — begitu polanya dipahami, tinggal diterapkan ke data usaha kalian sendiri. Ini seperti belajar resep masakan dari satu contoh (nasi goreng), lalu menerapkan tekniknya ke masakan lain (mi goreng) — teknik memasaknya sama, bahannya beda.

> [quiz]

### 🧩 Cek Pemahaman

**1. Berapa persen bobot nilai yang datang dari Proyek Semester?**
- a) 20%
- b) 30%
- c) 40%
- d) 50%

**2. Apa yang PALING membedakan PBL (Project Based Learning) dari cara belajar tradisional?**
- a) PBL tidak ada ujian sama sekali
- b) Konsep yang dipelajari langsung dipakai lagi berulang-ulang di minggu-minggu berikutnya, bukan dipelajari lalu dilupakan
- c) PBL tidak butuh kehadiran di kelas
- d) PBL cuma cocok untuk mahasiswa yang sudah jago koding

<details>
<summary>Lihat Jawaban</summary>

1. **c) 40%** — karena proyek dievaluasi bertahap tiap minggu dan progres **menumpuk** di atas minggu sebelumnya, melewatkan progres 2-3 minggu berturut-turut akan sangat sulit dikejar.
2. **b)** — konsep A (misal HTML) langsung dipakai lagi saat belajar konsep B (CSS), lagi saat konsep C (JS), dst, sehingga koneksi antar-konsep benar-benar terbentuk lewat pemakaian berulang, bukan hafalan sesaat lalu lupa.

</details>

> 🎯 **Milestone 0:** Kamu tahu persis apa yang dinilai (5 komponen di atas), tahu proyek semester itu apa bentuknya, dan tahu bahwa progres menumpuk tiap minggu — tidak pernah mulai ulang.

---

## ➡️ Lanjut ke Bagian 2

Sekarang kita mulai bagian teknis pertama: membuktikan dengan mata kepala sendiri bahwa "internet", "web", dan "browser" itu tiga hal berbeda — pakai tool yang akan jadi sahabat kalian sepanjang semester, Chrome DevTools.

**[Lanjut ke Bagian 2: Buktikan Web Itu Nyata Lewat DevTools →](view.html?file=materi/week-01/materi-2.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 1, Bagian 1/11</i></p>
