📍 **Bagian 8 dari 11** — Minggu 15: Authentication Dasar: Login & Proteksi Halaman Admin + Final Testing
[← Bagian 7](view.html?file=materi/week-15/materi-7.md) | [Daftar Isi](view.html?file=materi/week-15/materi.md)

---

# LANGKAH 8 — QA MANUAL: TESTING RESPONSIF & CROSS-BROWSER (30 menit)

## Kenapa Testing Manual Tetap Penting

Sepanjang 14 minggu terakhir, kalian sudah menguji fitur SATU PER SATU begitu dibangun. Minggu ini kita mundur sejenak dan menguji project SECARA KESELURUHAN, dari sudut pandang pengguna SUNGGUHAN — QA (Quality Assurance) manual seperti ini adalah tahap WAJIB sebelum sebuah project dianggap "selesai", bukan cuma "kelihatannya jalan".

## Checklist Testing Responsif

Ingat breakpoint Tailwind dari W04 (`sm:`, `md:`, `lg:`) — **coba sekarang**, buka DevTools (F12), aktifkan mode responsif (ikon perangkat di pojok), uji SETIAP halaman publik dan admin pada TIGA ukuran:

- [ ] **Mobile** (~375px lebar) — menu hamburger W07/W09 muncul dan berfungsi, teks tidak terpotong, tombol cukup besar untuk disentuh
- [ ] **Tablet** (~768px lebar) — layout grid menyesuaikan (2 kolom, bukan 1 atau 3)
- [ ] **Desktop** (~1280px+ lebar) — layout penuh, sidebar admin horizontal (bukan menumpuk)

## Checklist Testing Cross-Browser

**Coba sekarang**, kalau memungkinkan, buka project di LEBIH dari satu browser (Chrome, Firefox, Edge — minimal DUA) — perhatikan:
- [ ] Tailwind CDN dan styling tampil KONSISTEN
- [ ] JavaScript (modal, tab, accordion, dark mode) berfungsi SAMA di semua browser
- [ ] Form (termasuk validasi HTML5) berperilaku konsisten

## Checklist Testing Dark Mode

**Coba sekarang**, aktifkan dark mode (tombol toggle W09) di SETIAP halaman:
- [ ] Teks tetap terbaca (kontras cukup) di SEMUA halaman
- [ ] Tidak ada elemen dengan background putih "menyala" yang terlewat saat styling dark mode

## Checklist Aksesibilitas Cepat

Ingat pola aksesibilitas yang dibangun sejak W02 — **coba sekarang**, verifikasi ulang:
- [ ] Navigasi keyboard: tekan Tab berulang kali dari atas halaman, pastikan SEMUA elemen interaktif (link, tombol, input) bisa dijangkau dan terlihat jelas fokusnya
- [ ] Skip link (W02) masih berfungsi
- [ ] `alt` text pada gambar masih terisi bermakna (bukan kosong atau nama file mentah)

## Mendokumentasikan Temuan

**Coba sekarang**, kalau menemukan masalah selama testing, CATAT dulu (di catatan sendiri/issue tracker kalau pakai) SEBELUM langsung memperbaiki — ini membantu kalian memprioritaskan mana yang PALING mendesak diperbaiki dulu di Bagian 9, alih-alih loncat-loncat memperbaiki secara acak.

## Terapkan ke Project Kamu

**Coba sekarang**, jalankan SELURUH checklist di atas terhadap project UMKM kalian, catat semua temuan.

### 🧩 Cek Pemahaman

**1. Kenapa testing manual "dari sudut pandang pengguna" tetap perlu dilakukan, padahal setiap fitur sudah diuji satu per satu saat dibangun?**
- a) Tidak perlu, pengujian per-fitur sudah cukup
- b) Karena pengujian per-fitur SAAT dibangun cenderung fokus sempit pada fitur itu sendiri; pengujian menyeluruh membantu menemukan masalah yang muncul dari INTERAKSI antar fitur atau yang terlewat karena fokus sempit tadi
- c) Karena kode PHP sering berubah sendiri
- d) Murni formalitas administratif

**2. Kenapa disarankan MENCATAT temuan masalah dulu sebelum langsung memperbaikinya satu per satu saat ditemukan?**
- a) Supaya terlihat lebih profesional
- b) Supaya bisa memprioritaskan masalah mana yang paling mendesak, alih-alih memperbaiki secara acak tanpa arah yang jelas
- c) Karena PHP mengharuskan pencatatan
- d) Tidak ada manfaatnya, sebaiknya langsung diperbaiki begitu ditemukan

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — pengujian per-fitur cenderung menguji fitur secara TERISOLASI; pengujian menyeluruh (end-to-end, lintas ukuran layar dan browser) menangkap masalah yang hanya muncul saat semua bagian bekerja BERSAMA sebagai satu sistem utuh.
2. **b)** — mencatat dulu memberi GAMBARAN LENGKAP semua masalah sebelum memutuskan urutan perbaikan; tanpa ini, mudah terjebak memperbaiki masalah kecil dulu sementara masalah besar/kritis tertunda.

</details>

> 🎯 **Milestone 8:** Kalian sudah menjalankan testing menyeluruh terhadap project, dengan daftar temuan (kalau ada) yang siap diperbaiki di Bagian 9.

---

## ➡️ Lanjut ke Bagian 9

Sekarang kita perbaiki temuan dari testing, ditambah SATU audit terakhir: memastikan tidak ada celah keamanan yang tertinggal sepanjang semester.

**[Lanjut ke Bagian 9: Bug Fixing & Audit Keamanan Menyeluruh →](view.html?file=materi/week-15/materi-9.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 15, Bagian 8/11</i></p>
