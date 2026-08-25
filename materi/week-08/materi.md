# UTS: INTERACTIVE RESPONSIVE FRONTEND — LIVE CODING & DEMO

**Mata Kuliah:** IFK1317 - Desain dan Pemrograman Web 1
**Program Studi:** Teknologi Informasi
**Institusi:** Politeknik Negeri Ketapang (POLITAP)
**Minggu ke-8 dari 16 | Ujian Tengah Semester (Bobot 20%)**

---

## Deskripsi

Minggu ini **tidak ada materi baru**. Ini adalah evaluasi tengah semester — mahasiswa mendemonstrasikan project UMKM yang dibangun selama 7 minggu terakhir (W01-W07): kickoff & environment, HTML semantik, CSS fundamental, responsive layout dengan Tailwind, website multi-halaman, antarmuka admin, dan JavaScript interaktif dasar.

**Kriteria wajib UTS:** website harus menunjukkan TIGA hal sekaligus — **statis (struktur solid), responsif (Tailwind, teruji di berbagai layar), dan interaktif (JavaScript dasar sungguhan berfungsi)**. Halaman admin dinilai sebagai TAMPILAN (belum ada logika backend — itu wajar, backend baru mulai W11).

## Learning Outcomes

Setelah mengikuti sesi UTS ini, mahasiswa mampu:
1. Mendemonstrasikan seluruh fitur frontend project secara sistematis
2. Mempertahankan argumen teknis atas keputusan struktur HTML, styling Tailwind, dan interaktivitas JavaScript
3. Menjelaskan alur navigasi dan arsitektur folder project (publik vs admin)
4. Menerima dan mencatat umpan balik untuk persiapan blok PHP (W09-W15)

---

## Apa yang Didemokan: Checklist 10 Halaman

Project UMKM kalian seharusnya sudah punya 10 halaman berikut, semua saling terhubung:

**Sisi Publik (5 halaman):**
- [ ] `index.html` — Beranda (produk unggulan, testimoni, CTA)
- [ ] `katalog.html` — Katalog/Menu (grid produk responsif)
- [ ] `detail-produk.html` — Detail Produk (breadcrumb, spesifikasi, FAQ accordion)
- [ ] `tentang.html` — Tentang Kami (cerita, nilai, timeline)
- [ ] `kontak.html` — Kontak (info + form tervalidasi)

**Sisi Admin (5 halaman, folder `admin/`):**
- [ ] `admin/login.html` — Login (tampilan saja)
- [ ] `admin/dashboard.html` — Dashboard (stats card)
- [ ] `admin/produk.html` — Daftar Produk (tabel, badge status, tombol Hapus BERFUNGSI dengan konfirmasi)
- [ ] `admin/tambah-produk.html` — Form Tambah Produk
- [ ] `admin/edit-produk.html` — Form Edit Produk (pre-filled)

## Struktur Presentasi (20 Menit per Mahasiswa/Kelompok)

| Waktu | Segmen | Isi |
|-------|--------|-----|
| 3 menit | Perkenalan & Konsep | Judul usaha, tema UMKM yang dipilih, masalah yang diselesaikan website |
| 8 menit | Live Demo | Walkthrough SEMUA 10 halaman, tunjukkan interaktivitas (accordion, konfirmasi hapus), uji responsif langsung di Device Toolbar (mobile → tablet → desktop) |
| 4 menit | Bedah Kode & Arsitektur | Struktur folder (`admin/` terpisah), semantik HTML, konsistensi Tailwind (`tailwind.config` warna brand), file JavaScript |
| 5 menit | Tanya Jawab | Pertanyaan teknis individual dari dosen |

**Contoh pertanyaan Q&A yang mungkin diajukan:**
- "Kenapa kamu pakai `grid-cols-1 md:grid-cols-3` di bagian ini, bukan Flexbox?"
- "Apa beda `<article>` dan `<section>` yang kamu pakai di halaman Katalog?"
- "Jelaskan cara kerja `event.preventDefault()` di form Kontak kamu."
- "Kenapa tombol Hapus di admin belum benar-benar menghapus data?"

---

## Kriteria Penilaian UTS (Bobot 20% dari Nilai Akhir)

| Komponen | Bobot | Deskripsi |
|----------|-------|-----------|
| **Kualitas UI/UX** | 25% | Tampilan modern, kombinasi warna harmonis (skema W03), tata letak seimbang, konsisten di semua 10 halaman |
| **Responsivitas** | 20% | Tampilan tanpa cacat di mobile/tablet/desktop, breakpoint Tailwind diterapkan tepat |
| **Interaktivitas JavaScript** | 20% | Accordion dan konfirmasi hapus benar-benar berfungsi, `event.preventDefault()` dipakai tepat di form |
| **Kualitas & Semantik Kode** | 15% | HTML semantik benar, struktur folder rapi (`admin/` terpisah), path relatif benar, konsisten |
| **Komunikasi & Presentasi** | 10% | Alur penyampaian jelas, percaya diri |
| **Penguasaan Teknis (Q&A)** | 10% | Mampu menjelaskan KENAPA dari keputusan teknis, bukan cuma APA |

---

## Checklist Kesiapan Sebelum Presentasi

**Teknis:**
- [ ] Website berjalan via `http://localhost/<nama-proyek>/` lewat Laragon (Start All aktif)
- [ ] Semua 10 halaman terhubung, tidak ada link 404 (lakukan link audit terakhir, ingat W05 Bagian 10)
- [ ] Responsif teruji di Device Toolbar (mobile, tablet, desktop)
- [ ] Accordion FAQ dan konfirmasi hapus admin benar-benar berfungsi
- [ ] Dark mode berfungsi (opsional ditunjukkan, tapi siap kalau ditanya)
- [ ] Git history rapi — commit granular per minggu terlihat jelas di `git log`

**Presentasi:**
- [ ] Buka template slide di `week-08/referensi/template-slide-uts.html` (atau buat slide sendiri)
- [ ] Siapkan jendela browser kedua dengan DevTools terbuka untuk demo responsif langsung
- [ ] Latihan menjelaskan MINIMAL 3 keputusan desain (kenapa warna ini, kenapa struktur begini)
- [ ] Backup project (USB/cloud) sebagai antisipasi masalah teknis mendadak

⚠️ **Aturan penting:** seluruh file project sudah harus dalam kondisi FINAL sebelum presentasi — tidak ada editing kode saat sesi UTS berlangsung.

---

## Setelah UTS: Peta Jalan Pasca-UTS

Project frontend kalian **TIDAK dihapus atau dimulai ulang** — mulai minggu depan, project yang SAMA ini akan terus dikembangkan menuju website dinamis:

```
FASE PASCA-UTS
  W09  JavaScript Lanjutan — Komponen Interaktif & Integrasi Proyek
  W10  JavaScript Lanjutan — Array, Object, Render List, Search/Filter & Fetch API/JSON
  W11  PHP Dasar & Templating — Halaman Dinamis dengan Struktur Reusable
  W12  Mengenal Database & phpMyAdmin — Merancang Tabel Produk
  W13  Connecting PHP to MySQL with PDO — Menampilkan Data Asli
  W14  CRUD Lengkap — Menghidupkan Halaman Manage
  W15  Authentication Dasar — Login & Proteksi Halaman Admin + Final Testing
  W16  UAS — Final Project Presentation & Code Defense
```

**Yang perlu dipersiapkan setelah UTS:**
1. Pastikan Laragon (Apache + MySQL + phpMyAdmin) tetap terpasang dan berjalan baik
2. Simpan feedback dosen dari sesi UTS — akan relevan lagi saat final testing (W15)
3. Mulai memikirkan: data produk apa saja yang akan diisi ke database nanti (nama, harga, kategori, deskripsi, gambar — sesuai skema `PROJECT_BRIEF.md`)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 8 (UTS)</i></p>
