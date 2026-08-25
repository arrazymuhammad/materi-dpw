# MATERI KULIAH: MINGGU 15 - AUTHENTICATION DASAR: LOGIN & PROTEKSI HALAMAN ADMIN + FINAL TESTING

**Mata Kuliah:** IFK1317 - Desain dan Pemrograman Web 1
**Program Studi:** Teknologi Informasi
**Institusi:** Politeknik Negeri Ketapang (POLITAP)
**Minggu ke-15 dari 16 | Durasi: 6 jam (360 menit)**

---

📍 **Bagian 1 dari 11** — Minggu ini dipecah jadi 11 bagian berurutan. Ikuti dari Bagian 1, jangan loncat.

**Daftar Isi Minggu 15:**

| Bagian | Isi | Durasi |
|--------|-----|--------|
| 1 (halaman ini) | Recap & Rencana: Melindungi Halaman Admin | 20 menit |
| [2](view.html?file=materi/week-15/materi-2.md) | Tabel `admin` & Password Hashing | 35 menit |
| [3](view.html?file=materi/week-15/materi-3.md) | Session PHP: `session_start()` & `$_SESSION` | 35 menit |
| [4](view.html?file=materi/week-15/materi-4.md) | Memproses Form Login | 40 menit |
| [5](view.html?file=materi/week-15/materi-5.md) | Melindungi SEMUA Halaman Admin | 40 menit |
| [6](view.html?file=materi/week-15/materi-6.md) | Logout: Menghancurkan Session | 25 menit |
| [7](view.html?file=materi/week-15/materi-7.md) | Menampilkan Info Admin yang Login | 20 menit |
| [8](view.html?file=materi/week-15/materi-8.md) | QA Manual: Testing Responsif & Cross-Browser | 30 menit |
| [9](view.html?file=materi/week-15/materi-9.md) | Bug Fixing & Audit Keamanan Menyeluruh | 30 menit |
| [10](view.html?file=materi/week-15/materi-10.md) | Terapkan ke Project Kamu | 25 menit |
| [11](view.html?file=materi/week-15/materi-11.md) | Penutup: Ringkasan, Diskusi, Quiz, Tugas, Persiapan UAS | 35 menit |

---

## Cara Membaca Modul Ini (Recap)

Sama seperti minggu-minggu sebelumnya: baca sedikit → coba sendiri → lanjut. Minggu ini minggu TERAKHIR sebelum UAS — paruh pertama materi baru (Authentication), paruh kedua murni testing dan bug fixing supaya project benar-benar siap didemokan.

## Titik Balik Terakhir Semester: Menutup Celah Keamanan dari W14

Ingat refleksi penutup W14 — halaman admin (`admin/dashboard.php`, `admin/produk.php`, dst) BISA DIAKSES SIAPA SAJA yang tahu URL-nya, tanpa perlu login sama sekali, walau `admin/login.php` sudah punya TAMPILAN sejak W06. Minggu ini kita tutup celah itu: **Session** akan "mengingat" siapa yang sudah login, dan SETIAP halaman admin akan memeriksa sesi itu SEBELUM menampilkan apa pun.

> 🖼️ **Progress Proyek Referensi Minggu Ini** — `admin/login.php` benar-benar memproses login (cek `username`/`password` ke tabel `admin` baru, `password_verify()`), SEMUA halaman admin memeriksa session lewat `includes/proteksi.php` (redirect ke login kalau belum login), sidebar admin menampilkan nama admin yang sedang login + tombol Logout sungguhan.
>
> ![Screenshot mencoba akses admin/dashboard.php tanpa login, otomatis dialihkan ke halaman login](placeholder-w15-proteksi-admin.png)

## Scope Sengaja Dijaga Ringan

Ingat catatan course sejak awal: DPW1 adalah jembatan PHP yang scope-nya SEMPIT (bukan backend course penuh) — Authentication minggu ini SENGAJA:
- **HANYA satu role admin** — TIDAK ADA role-based access control (RBAC) multi-level seperti admin/editor/viewer (itu topik Laravel/DPW2).
- **HANYA melindungi folder `admin/`** — tidak ada sistem middleware formal.
- **Password di-hash** (bukan disimpan teks polos) sebagai BEST PRACTICE minimum yang WAJIB dipahami setiap web developer, tanpa masuk ke topik keamanan lanjutan (rate limiting, 2FA, dll — di luar cakupan).

## Analogi: Kartu Akses Karyawan

Ingat analogi "lemari arsip kantor" dari W12 — sekarang bayangkan kantor itu punya RUANGAN KHUSUS (folder `admin/`) yang HANYA boleh dimasuki karyawan berkartu akses (sudah login). **Session** adalah "kartu akses sementara" itu — begitu diberikan (login berhasil), kartu itu berlaku SELAMA sesi kunjungan (sampai logout atau browser ditutup), tidak perlu menunjukkan identitas ULANG di setiap pintu.

### 🧩 Cek Pemahaman

**1. Kenapa Authentication minggu ini SENGAJA hanya satu role admin, tanpa RBAC multi-level?**
- a) Karena PHP tidak mendukung banyak role
- b) Karena DPW1 adalah jembatan PHP yang scope-nya sengaja sempit — RBAC multi-role adalah topik yang lebih mendalam, porsi Laravel/DPW2
- c) Karena waktu tidak cukup untuk mengajarkannya sama sekali
- d) Karena tidak ada gunanya multi-role dalam web development

**2. Dalam analogi "kartu akses karyawan", apa yang direpresentasikan oleh session?**
- a) Password admin
- b) "Kartu akses sementara" yang diberikan setelah login berhasil, berlaku selama sesi kunjungan tanpa perlu menunjukkan identitas ulang di setiap halaman
- c) Nama database
- d) Struktur tabel admin

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — ini konsisten dengan filosofi course sejak awal: DPW1 memberi fondasi PHP yang cukup untuk memahami konsep, bukan implementasi backend production penuh; RBAC multi-role adalah kompleksitas tambahan yang sengaja ditunda ke jenjang berikutnya.
2. **b)** — session bekerja sebagai penanda "identitas sudah diverifikasi" yang disimpan SEMENTARA di server, sehingga pengunjung tidak perlu login ulang di SETIAP halaman admin yang dibuka selama sesi itu masih aktif.

</details>

> 🎯 **Milestone 1:** Kalian paham PETA BESAR dan SCOPE minggu ini — Authentication sederhana satu-role, menutup celah keamanan yang disadari di W14.

---

## ➡️ Lanjut ke Bagian 2

Sekarang kita mulai dari fondasi: membuat tabel `admin` di database, dan memahami KENAPA password tidak boleh disimpan sebagai teks polos.

**[Lanjut ke Bagian 2: Tabel admin & Password Hashing →](view.html?file=materi/week-15/materi-2.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 15, Bagian 1/11</i></p>
