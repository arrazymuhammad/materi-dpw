📍 **Bagian 10 dari 11** — Minggu 2: HTML5 Semantic Markup, Forms & Accessibility Basics
[← Bagian 9](view.html?file=materi/week-02/materi-9.md) | [Daftar Isi](view.html?file=materi/week-02/materi.md)

---

# LANGKAH 10 — MENYATUKAN PROYEK MULTI-HALAMAN (40 menit)

## Rapikan Struktur Folder

Sebelum lanjut, pastikan struktur folder project UMKM kalian sudah rapi sesuai konvensi (ingat dari W01 Bagian 10):

```
<nama-proyek>/
├── index.html          ← Beranda
├── katalog.html         ← Katalog/Menu
└── assets/
    ├── css/              ← masih kosong, diisi mulai minggu depan
    ├── js/               ← masih kosong, diisi mulai W07
    └── img/              ← gambar produk kalian
```

**Coba sekarang:** buka File Explorer atau sidebar VS Code, pastikan strukturnya persis seperti ini. Kalau ada gambar yang masih tercecer di folder utama (bukan di `assets/img/`), pindahkan sekarang — dan jangan lupa update `src` di HTML yang mengacu ke gambar itu.

## Bandingkan dengan Proyek Referensi

Sekarang saatnya membuka proyek referensi dosen "Kedai Kopi Nusantara" dan membandingkan dengan project kalian sendiri — bukan untuk menyalin persis, tapi untuk memastikan **pola/strukturnya** sudah setara. Mau lihat cepat tanpa copy dulu? Buka langsung: **[Beranda](materi/week-02/referensi/index.html)** / **[Katalog](materi/week-02/referensi/katalog.html)**.

**Coba sekarang:**
1. Download/copy folder `materi/week-02/referensi/` dari repo mata kuliah ke `D:\laragon\www\kedai-kopi-nusantara\` (atau folder nama lain).
2. Buka `http://localhost/kedai-kopi-nusantara/` — bandingkan langsung berdampingan dengan project kalian sendiri di tab browser lain.
3. Buka kedua `index.html` (punya dosen dan punya kalian) di VS Code berdampingan (split editor: klik kanan tab → Split Right). Bandingkan:
   - Apakah struktur semantik (`header`/`nav`/`main`/`section`/`article`/`footer`) setara?
   - Apakah heading hierarchy sama-sama benar (satu `h1`)?
   - Apakah form kontak kalian punya kelengkapan atribut yang setara (label, fieldset, validasi)?

![Screenshot VS Code split editor membandingkan index.html proyek referensi dan project mahasiswa berdampingan](placeholder-w02-bandingkan-referensi.png)

Proyek referensi dosen ini akan **terus berkembang** tiap minggu mengikuti materi (minggu depan dapat CSS, dst) — kalian bisa selalu membukanya kembali sebagai acuan pola kalau bingung struktur project kalian sendiri sudah benar atau belum.

## Konsistensi Navigasi: Cek Ulang

Salah satu kesalahan paling umum di proyek multi-halaman pemula: nav di satu halaman beda dengan nav di halaman lain (link hilang, urutan beda, teks beda). Ini bikin pengguna bingung.

**Coba sekarang, audit manual:**
1. Buka `index.html`, screenshot atau catat urutan+teks link di `<nav>`.
2. Buka `katalog.html`, bandingkan — harus **identik** persis (urutan sama, teks sama, jumlah link sama).
3. Kalau beda, perbaiki sekarang supaya konsisten di kedua halaman.

> 💡 **Kenapa ini terasa merepotkan (harus edit nav di 2 tempat setiap ada perubahan)?** Karena memang begitu keterbatasan HTML murni tanpa server-side templating — bayangkan kalau nanti kalian punya 10 halaman, mengubah 1 link nav berarti mengedit 10 file. Inilah masalah nyata yang akan kita selesaikan nanti di **W11 (PHP Templating)** dengan `include`/`require` — nav ditulis **sekali** di file terpisah, dipanggil di semua halaman. Untuk sekarang (HTML murni), kita terima keterbatasan ini dan tetap disiplin menjaga konsistensi manual.

## Validasi HTML dengan W3C Validator

Ada tool resmi gratis untuk mengecek apakah kode HTML kalian valid (tidak ada tag tidak tertutup, atribut salah, dst): **[validator.w3.org](https://validator.w3.org/)**.

**Coba sekarang:**
1. Buka `https://validator.w3.org/#validate_by_upload`
2. Upload `index.html` project kalian
3. Baca hasilnya — kalau ada **Error** (bukan cuma Warning), perbaiki. Error umum yang mungkin muncul: tag tidak tertutup, atribut `alt` hilang di `<img>`, `<label for>` yang tidak cocok `id` manapun.

Validator ini bagus dijadikan kebiasaan rutin — banyak bug tampilan aneh di CSS/JS nanti sebenarnya berakar dari HTML yang tidak valid dari awal (misal tag `<div>` lupa ditutup bikin seluruh struktur di bawahnya kacau).

## Progress Proyek Personal: Recap

**Coba sekarang**, lihat kembali `blog-pribadi.html` kalian di folder `dpw` — dalam satu file itu, kalian sudah mempraktikkan HAMPIR semua yang dipelajari hari ini: semantic structure, heading hierarchy, list, gambar+alt, table, form+validasi. File ini sengaja tetap sederhana (satu halaman saja) karena fungsinya cuma pemanasan — project yang benar-benar dinilai progresnya adalah project UMKM kalian.

Bingung file `blog-pribadi.html` kalian "seharusnya seperti apa" di akhir minggu ini? Dosen sudah menyiapkan **[contoh lengkap project personal](materi/week-02/personal-contoh/blog-pribadi.html)** (buka langsung di browser, bukan lewat `view.html` karena ini file HTML sungguhan, bukan markdown) — isinya fiktif (mahasiswa contoh "Ahmad Fauzi"), tapi mencakup semua elemen minggu ini: skip link, heading hierarchy, figure+figcaption, table, form tervalidasi. **Jangan disalin persis** — ini cuma gambaran "bentuk akhir", isi kalian sendiri harus tentang diri kalian sendiri.

### 🧩 Cek Pemahaman

**1. Kenapa nav di `index.html` dan `katalog.html` harus identik (urutan, teks, jumlah link sama)?**
- a) Supaya validator W3C tidak error
- b) Supaya pengguna tidak bingung — nav yang beda-beda antar halaman merusak pengalaman navigasi
- c) Itu aturan HTML5 yang wajib
- d) Supaya SEO lebih baik

**2. Kenapa mengubah 1 link nav di HTML murni (tanpa PHP) terasa merepotkan kalau punya banyak halaman?**
- a) Karena HTML tidak mendukung nav
- b) Karena nav harus ditulis ulang manual di SETIAP file HTML — belum ada templating (baru masuk W11 dengan PHP include/require)
- c) Karena nav harus divalidasi W3C tiap kali diubah
- d) Karena Laragon membatasi jumlah file

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — nav yang tidak konsisten antar halaman bikin pengguna bingung, kehilangan link, atau tersesat.
2. **b)** — HTML murni tidak punya cara "menulis sekali, pakai di banyak file" — itu baru datang di W11 (PHP Templating dengan `include`/`require`). Untuk sekarang, disiplin manual adalah satu-satunya cara.

</details>

> 🎯 **Milestone 10:** Project UMKM kalian (2 halaman) sudah konsisten navigasinya, strukturnya sudah dibandingkan dengan proyek referensi dosen, dan sudah lolos (atau minimal tidak ada Error, cuma Warning ringan) validasi W3C.

---

## ➡️ Lanjut ke Bagian 11

Kita sudah menempuh perjalanan panjang: dari skeleton HTML5 kosong sampai 2 halaman semantik lengkap dengan form tervalidasi dan sudah diaudit aksesibilitasnya. Bagian terakhir merangkum semuanya, plus diskusi, quiz, dan tugas mandiri.

**[Lanjut ke Bagian 11: Penutup — Ringkasan, Diskusi, Quiz & Tugas →](view.html?file=materi/week-02/materi-11.md)**

[← Kembali ke Bagian 9](view.html?file=materi/week-02/materi-9.md) | [Daftar Isi](view.html?file=materi/week-02/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 2, Bagian 10/11</i></p>
