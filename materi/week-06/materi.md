# MATERI KULIAH: MINGGU 06 - HTML & CSS LANJUTAN: ANTARMUKA HALAMAN ADMIN/MANAGE

**Mata Kuliah:** IFK1317 - Desain dan Pemrograman Web 1
**Program Studi:** Teknologi Informasi
**Institusi:** Politeknik Negeri Ketapang (POLITAP)
**Minggu ke-6 dari 16 | Durasi: 6 jam (360 menit)**

---

📍 **Bagian 1 dari 11** — Minggu ini dipecah jadi 11 bagian berurutan. Ikuti dari Bagian 1, jangan loncat.

**Daftar Isi Minggu 6:**

| Bagian | Isi | Durasi |
|--------|-----|--------|
| 1 (halaman ini) | Kenalan Dashboard Admin | 25 menit |
| [2](view.html?file=materi/week-06/materi-2.md) | Layout Dashboard dengan Sidebar | 40 menit |
| [3](view.html?file=materi/week-06/materi-3.md) | Halaman Login | 30 menit |
| [4](view.html?file=materi/week-06/materi-4.md) | Tabel Daftar Produk | 40 menit |
| [5](view.html?file=materi/week-06/materi-5.md) | Badge Status di Tabel | 25 menit |
| [6](view.html?file=materi/week-06/materi-6.md) | Tombol Aksi (Edit/Hapus) | 30 menit |
| [7](view.html?file=materi/week-06/materi-7.md) | Form Tambah Produk | 40 menit |
| [8](view.html?file=materi/week-06/materi-8.md) | Form Edit Produk | 25 menit |
| [9](view.html?file=materi/week-06/materi-9.md) | Dashboard Stats Cards | 30 menit |
| [10](view.html?file=materi/week-06/materi-10.md) | Menyatukan Halaman Admin | 35 menit |
| [11](view.html?file=materi/week-06/materi-11.md) | Penutup: Ringkasan, Diskusi, Quiz, Tugas | 40 menit |

---

## Cara Membaca Modul Ini (Recap)

Sama seperti minggu-minggu sebelumnya: baca sedikit → coba sendiri → lanjut. Pola **Latihan Cepat (Project Personal) → Terapkan ke Project Kamu (Project UMKM)** tetap berlanjut — tapi minggu ini agak berbeda: karena halaman admin bukan sesuatu yang natural dimiliki blog personal, latihan project personal minggu ini akan lebih ringan/opsional dibanding biasanya.

## Kenapa Minggu Ini Penting: Dua Sisi Website

Sejauh ini kalian sudah membangun **sisi publik** website (Beranda, Katalog, Detail Produk, Tentang, Kontak) — yang dilihat PENGUNJUNG. Website bisnis sungguhan juga butuh **sisi admin** — yang dilihat PEMILIK USAHA untuk mengelola produk mereka: menambah menu baru, mengubah harga, menandai stok habis, dst.

Minggu ini kita bangun TAMPILAN sisi admin ini — tabel produk, form tambah/edit, tombol aksi. **Penting dicatat:** minggu ini SEMUA yang kita bangun murni tampilan (markup + Tailwind), **belum ada logika sungguhan** — tombol "Hapus" belum benar-benar menghapus apapun, form "Tambah Produk" belum benar-benar menyimpan data. Logika ini baru datang bertahap: `include`/`require` templating di **W11**, koneksi database di **W12-13**, dan CRUD sungguhan (Create/Read/Update/Delete) di **W14**. Minggu ini adalah fondasi VISUAL yang nanti "dihidupkan".

> 🖼️ **Progress Proyek Referensi Minggu Ini** — "Kedai Kopi Nusantara" akan punya folder `admin/` baru: halaman Login, Dashboard dengan ringkasan angka, Daftar Produk (tabel dengan badge status + tombol aksi), dan form Tambah/Edit Produk.
>
> ![Screenshot dashboard admin Kedai Kopi Nusantara dengan sidebar nav, stats card, dan tabel produk dengan badge status](placeholder-w06-dashboard-admin.png)

## Learning Outcomes

Setelah mengikuti perkuliahan minggu ini, mahasiswa mampu:
1. Membangun layout dashboard dengan sidebar navigasi
2. Membuat halaman login yang accessible
3. Menyusun tabel data responsif dengan badge status dan tombol aksi
4. Membangun form tambah/edit yang konsisten dan reusable
5. Menerapkan pola dashboard stats card

---

# LANGKAH 1 — KENALAN DASHBOARD ADMIN (25 menit)

## Apa yang Membedakan Halaman Admin dari Halaman Publik

| Aspek | Halaman Publik (W02-W05) | Halaman Admin (Minggu Ini) |
|-------|----------------------------|-------------------------------|
| Audiens | Pengunjung/pelanggan umum | Pemilik usaha/staf terpercaya |
| Tujuan | Menampilkan info, mengajak transaksi | Mengelola data (lihat, tambah, ubah, hapus) |
| Struktur nav | Nav horizontal atas | **Sidebar vertikal** (pola dashboard standar) |
| Akses | Terbuka untuk siapa saja | Nanti dilindungi login (W15) |
| Kepadatan info | Lega, banyak whitespace, persuasif | Padat, efisien, fungsional |

Perhatikan perbedaan filosofi desain: halaman publik dirancang untuk **meyakinkan**, halaman admin dirancang untuk **efisiensi kerja** — pemilik usaha yang mengelola puluhan produk butuh tabel yang mudah dipindai, bukan card besar dengan banyak whitespace.

## Struktur Folder: Pisahkan Admin dari Publik

**Coba sekarang**, buat folder baru `admin/` di project UMKM kalian:
```
<nama-proyek>/
├── index.html          ← publik
├── katalog.html         ← publik
├── detail-produk.html   ← publik
├── tentang.html         ← publik
├── kontak.html           ← publik
├── admin/                ← BARU minggu ini
│   ├── login.html
│   ├── dashboard.html
│   ├── produk.html
│   ├── tambah-produk.html
│   └── edit-produk.html
└── assets/
    ├── css/
    ├── js/
    └── img/
```

Memisahkan admin ke folder sendiri adalah praktik standar — memudahkan nanti saat W15 kita menambahkan proteksi login (cukup lindungi SATU folder `admin/`, bukan mengecek satu-satu tiap file).

⚠️ **Path gambar berubah!** Karena file admin ada di dalam folder `admin/`, path ke `assets/img/...` dari dalam folder itu harus jadi `../assets/img/...` (naik satu level dulu). Ingat konsep relative path dari **W02 Bagian 4**.

```html
<!-- Dari admin/produk.html, path gambar HARUS naik satu folder dulu -->
<img src="../assets/img/kopi-1.jpg" alt="...">

<!-- Link ke halaman publik dari admin juga sama -->
<a href="../index.html">Kembali ke Website</a>
```

## Latihan Cepat (Project Personal)

Bagian ini **opsional** untuk project personal (dashboard admin cuma relevan untuk konteks bisnis dengan data yang dikelola) — boleh dilewati sepenuhnya minggu ini. Kalau ingin tetap latihan, kalian boleh coba bikin halaman "Kelola Postingan Blog" sederhana sebagai simulasi, tapi ini murni opsional.

## Terapkan ke Project Kamu

**Coba sekarang**, buat struktur folder `admin/` seperti di atas (file-nya boleh kosong dulu, akan kita isi di bagian-bagian berikutnya).

### 🧩 Cek Pemahaman

**1. Kenapa halaman admin biasanya dipisahkan ke folder tersendiri (`admin/`)?**
- a) Supaya lebih cepat loading
- b) Memudahkan proteksi akses nanti (cukup lindungi satu folder), dan menjaga struktur project tetap rapi
- c) Wajib menurut standar HTML5
- d) Supaya SEO lebih baik

**2. Kalau file `admin/produk.html` ingin menampilkan gambar dari `assets/img/kopi.jpg`, path yang benar adalah...**
- a) `assets/img/kopi.jpg`
- b) `../assets/img/kopi.jpg`
- c) `/assets/img/kopi.jpg`
- d) `./assets/img/kopi.jpg`

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — folder terpisah memudahkan proteksi login nanti (W15) dan menjaga project tetap terorganisir antara sisi publik dan sisi manajemen.
2. **b) `../assets/img/kopi.jpg`** — karena file berada di dalam folder `admin/`, path harus naik satu level dulu (`../`) sebelum masuk ke `assets/`.

</details>

> 🎯 **Milestone 1:** Project UMKM kalian punya folder `admin/` dengan struktur file yang jelas, siap diisi di bagian-bagian berikutnya.

---

## ➡️ Lanjut ke Bagian 2

Sekarang kita bangun kerangka layout dashboard — sidebar navigasi yang akan dipakai di SEMUA halaman admin.

**[Lanjut ke Bagian 2: Layout Dashboard dengan Sidebar →](view.html?file=materi/week-06/materi-2.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 6, Bagian 1/11</i></p>
