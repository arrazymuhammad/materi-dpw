# MATERI KULIAH: MINGGU 02 - HTML5 SEMANTIC MARKUP, FORMS & ACCESSIBILITY BASICS

**Mata Kuliah:** IFK1317 - Desain dan Pemrograman Web 1
**Program Studi:** Teknologi Informasi
**Institusi:** Politeknik Negeri Ketapang (POLITAP)
**Minggu ke-2 dari 16 | Durasi: 6 jam (360 menit)**

---

📍 **Bagian 1 dari 11** — Sama seperti minggu lalu, minggu ini dipecah jadi 11 bagian berurutan. Ikuti dari Bagian 1, jangan loncat — tiap bagian membangun di atas bagian sebelumnya.

**Daftar Isi Minggu 2:**

| Bagian | Isi | Durasi |
|--------|-----|--------|
| 1 (halaman ini) | Orientasi & Anatomi Dokumen HTML5 | 20 menit |
| [2](view.html?file=materi/week-02/materi-2.md) | Elemen Semantik Struktural | 40 menit |
| [3](view.html?file=materi/week-02/materi-3.md) | Heading Hierarchy & Elemen Teks | 25 menit |
| [4](view.html?file=materi/week-02/materi-4.md) | List & Navigasi Antar Halaman | 30 menit |
| [5](view.html?file=materi/week-02/materi-5.md) | Gambar & Media Dasar | 30 menit |
| [6](view.html?file=materi/week-02/materi-6.md) | Table Semantik | 25 menit |
| [7](view.html?file=materi/week-02/materi-7.md) | Form Dasar | 45 menit |
| [8](view.html?file=materi/week-02/materi-8.md) | Validasi Form Bawaan Browser | 30 menit |
| [9](view.html?file=materi/week-02/materi-9.md) | Accessibility Basics | 35 menit |
| [10](view.html?file=materi/week-02/materi-10.md) | Menyatukan Proyek Multi-Halaman | 40 menit |
| [11](view.html?file=materi/week-02/materi-11.md) | Penutup: Ringkasan, Diskusi, Quiz, Tugas | 40 menit |

---

## Cara Membaca Modul Ini (Recap)

Sama seperti minggu 1: baca sedikit → coba sendiri → lanjut. Setiap ada instruksi **"Coba sekarang:"**, berhenti baca, benar-benar praktikkan di komputer, baru lanjut. Siapkan dua project yang sudah kalian punya sejak minggu lalu:

1. **Project UMKM kalian** (`D:\laragon\www\<nama-proyek>\`) — ini yang progresnya dinilai, dan yang akan kita bangun hari ini jadi punya isi sungguhan untuk pertama kalinya (minggu lalu baru folder kosong + `index.html` kosong).
2. **Folder latihan `dpw`** (`D:\laragon\www\dpw\`) — minggu ini kita pakai folder ini untuk **project personal** (blog/profil pribadi sederhana): setiap kali ada komponen HTML baru, kalian coba dulu versi kecilnya di sini (5-10 menit, konten personal, low-stakes), baru menerapkan pola yang sama ke project UMKM. Ini murni latihan pemanasan — **tidak dinilai, tidak dikumpulkan** — tujuannya supaya kalian sudah "pemanasan tangan" sebelum menyentuh project yang dinilai.

Pola tiap komponen baru mulai bagian ini: **Konsep singkat → Latihan Cepat (Project Personal) → Terapkan ke Project Kamu (Project UMKM)**.

---

## Kenapa Minggu Ini Penting

Minggu lalu kalian paham **kenapa** web bekerja (client-server, HTTP) dan **sudah punya** lingkungan kerja (Laragon, VS Code, folder proyek). Minggu ini kalian mulai benar-benar **menulis kode** yang akan dilihat browser — dan HTML adalah lapisan paling dasar dari semuanya: tanpa struktur HTML yang benar, CSS (minggu depan) tidak punya apa-apa untuk didandani, dan JavaScript (beberapa minggu lagi) tidak punya apa-apa untuk dimanipulasi.

Banyak pemula menganggap HTML "gampang, tinggal hafal tag" — lalu menulis semuanya pakai `<div>` untuk segala sesuatu. Ini yang disebut **"divitis"**: struktur HTML jadi tidak bermakna, sulit dibaca ulang, buruk untuk aksesibilitas (pengguna screen reader tidak tahu mana yang navigasi, mana yang konten utama), dan buruk untuk SEO. Minggu ini kalian belajar menulis HTML **semantik** — tiap elemen dipilih karena maknanya, bukan cuma karena "yang penting tampil".

> 🖼️ **Progress Proyek Referensi Minggu Ini** — Di akhir minggu ini, proyek referensi "Kedai Kopi Nusantara" akan punya 2 halaman HTML murni (belum ada CSS sama sekali — itu baru minggu depan): Beranda dan Menu, lengkap dengan navigasi, gambar, tabel jam buka, dan form kontak. Tampilannya masih "polos" (font default browser, tanpa warna/tata letak rapi) — itu **disengaja**, supaya kalian fokus dulu ke struktur sebelum ke visual.
>
> ![Screenshot halaman Beranda Kedai Kopi Nusantara tanpa CSS, murni HTML semantik dengan font default browser](placeholder-w02-beranda-polos.png)

---

## Learning Outcomes

Setelah mengikuti perkuliahan minggu ini, mahasiswa mampu:
1. Menulis dokumen HTML5 dengan struktur semantik yang benar (bukan `<div>` untuk segalanya)
2. Menggunakan elemen semantik struktural (`header`, `nav`, `main`, `section`, `article`, `aside`, `footer`) secara tepat
3. Membangun form dasar dengan label yang terhubung benar dan atribut validasi bawaan browser
4. Menerapkan tabel semantik untuk data tabular (bukan untuk layout)
5. Menjelaskan dan menerapkan prinsip aksesibilitas dasar (alt text, label, landmark, heading hierarchy)
6. Menyusun struktur navigasi antar halaman yang konsisten

---

# LANGKAH 1 — ANATOMI DOKUMEN HTML5 (20 menit)

## Review Kilat: Apa yang Sudah Kalian Punya

**Coba sekarang:** buka project UMKM kalian di VS Code (`D:\laragon\www\<nama-proyek>\`). Buka `index.html` — harusnya masih kosong atau cuma skeleton dasar dari latihan Emmet minggu lalu. Hari ini kita isi sungguhan.

## Struktur Wajib Setiap Dokumen HTML5

Setiap file `.html` yang kalian buat, tanpa kecuali, wajib punya kerangka ini:

```html
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Judul Halaman</title>
</head>
<body>
  <!-- konten halaman di sini -->
</body>
</html>
```

Mari bedah tiap barisnya — ini bukan sekadar "boilerplate yang harus dihafal", tiap baris punya alasan konkret:

| Baris | Fungsi | Kalau Dihapus/Salah |
|-------|--------|----------------------|
| `<!DOCTYPE html>` | Memberitahu browser: "render ini sebagai HTML5 standar modern" | Browser bisa masuk **quirks mode** — CSS dan layout dirender dengan aturan lawas/tidak konsisten antar browser |
| `<html lang="id">` | Menandai bahasa dokumen = Indonesia | Screen reader salah pilih aksen/pelafalan; Google Translate tidak auto-detect bahasa dengan akurat |
| `<meta charset="UTF-8">` | Encoding karakter, mendukung huruf `é`, emoji, simbol Rupiah `Rp`, dst | Karakter aneh muncul (mojibake) — huruf jadi simbol tidak jelas |
| `<meta name="viewport" ...>` | Memberitahu browser mobile: "render sesuai lebar layar asli, jangan zoom-out otomatis" | Di HP, halaman tampil super kecil dan mahasiswa harus zoom manual — kita bahas detail lagi di minggu Responsive (W04) |
| `<title>` | Judul di tab browser + hasil pencarian Google | Tab browser tampil kosong/nama file; buruk untuk SEO & bookmark |

> 💡 **Ingat dari minggu lalu:** ketik `!` lalu `Tab` di VS Code (Emmet) untuk generate skeleton ini otomatis. Kalian sudah latihan ini di W01 Bagian 9 — sekarang saatnya benar-benar dipakai di project sungguhan.

**Latihan Cepat (Project Personal):** di folder `D:\laragon\www\dpw\`, buat file baru `blog-pribadi.html`. Ketik `!` + `Tab`, ubah `<title>` jadi nama kamu, misal `Blog Pribadi — Ahmad Fauzi`. Buka lewat Live Server, pastikan tab browser menampilkan judul itu.

**Terapkan ke Project Kamu:** buka `index.html` di project UMKM kalian, pastikan skeleton di atas sudah lengkap dan benar, ganti `<title>` jadi nama usaha kalian, misal `Roti Manis Kartika — Toko Kue Rumahan`.

## Komentar HTML

Kadang kalian perlu menulis catatan di kode yang **tidak akan tampil** di browser — misalnya menandai bagian mana yang sedang dikerjakan, atau menonaktifkan sementara sepotong kode tanpa menghapusnya.

```html
<!-- Ini komentar, tidak akan muncul di halaman -->
<!-- TODO: ganti foto ini setelah dapat foto asli produk -->
<p>Ini akan tampil di halaman</p>
```

**Coba sekarang:** tambahkan satu komentar `<!-- Dibuat oleh: [nama kamu], NIM: [nim kamu] -->` tepat di bawah `<!DOCTYPE html>` di `index.html` project UMKM kalian. Kebiasaan kecil ini berguna kalau dosen perlu membuka banyak file project mahasiswa untuk grading — komentar identitas mempercepat pengecekan.

### 🧩 Cek Pemahaman

**1. Kalau kalian lupa menulis `<!DOCTYPE html>` di awal file, apa yang bisa terjadi?**
- a) Halaman tidak bisa dibuka sama sekali
- b) Browser bisa masuk "quirks mode" — CSS dan layout dirender dengan aturan lawas/tidak konsisten
- c) Warna teks otomatis jadi merah
- d) Tidak ada efek apapun, DOCTYPE cuma formalitas

**2. Kenapa `<meta charset="UTF-8">` penting untuk website berbahasa Indonesia?**
- a) Supaya halaman loading lebih cepat
- b) Tanpa encoding yang benar, karakter seperti simbol Rupiah atau huruf beraksen bisa muncul sebagai simbol aneh (mojibake)
- c) UTF-8 wajib untuk SEO
- d) Supaya video bisa diputar

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — browser bisa masuk **quirks mode**, CSS dan layout dirender dengan aturan lawas/tidak konsisten antar browser.
2. **b)** — tanpa encoding UTF-8 yang benar, karakter seperti simbol Rupiah atau huruf beraksen bisa muncul sebagai simbol aneh (mojibake) alih-alih karakter yang dimaksud.

</details>

> 🎯 **Milestone 1:** Kedua project (personal & UMKM) sudah punya skeleton HTML5 valid dengan `<title>` yang sesuai, dan kalian paham fungsi tiap baris di `<head>` — bukan sekadar copy-paste tanpa mengerti.

---

## ➡️ Lanjut ke Bagian 2

Skeleton sudah siap. Sekarang kita isi `<body>`-nya dengan elemen semantik struktural — fondasi dari seluruh tata letak halaman yang akan kalian bangun sepanjang semester.

**[Lanjut ke Bagian 2: Elemen Semantik Struktural →](view.html?file=materi/week-02/materi-2.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 2, Bagian 1/11</i></p>
