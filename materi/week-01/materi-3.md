<!--
[lesson]
title: Kenali Jenis-Jenis Website
description: Mengidentifikasi website statis, dinamis, dan interaktif melalui ciri, contoh, dan latihan klasifikasi.
-->

> [markdown]

📍 **Bagian 3 dari 11** — Minggu 1: Web Fundamentals & Dev Environment
[← Bagian 2](view.html?file=materi/week-01/materi-2.md) | [Daftar Isi](view.html?file=materi/week-01/materi.md)

---

# LANGKAH 3 — KENALI JENIS-JENIS WEBSITE (30 menit)

## Tiga Kategori Website

Website bisa dibagi 3 jenis berdasarkan bagaimana kontennya dihasilkan dan seberapa interaktif ia merespons penggunanya.

### A. Website Statis

**Apa itu?** Kontennya **tetap** — setiap pengunjung melihat halaman yang sama persis. Untuk mengubah konten, developer harus mengedit langsung file HTML-nya.

**Ciri-ciri:**
- File HTML sudah jadi di server (tidak dibuat ulang tiap ada yang minta)
- Tidak ada database — konten ditulis manual di HTML
- Setiap pengunjung melihat halaman yang sama
- Cocok untuk: landing page, company profile sederhana, portofolio

> [code]

```html
<!-- WEBSITE STATIS: konten tetap, tidak berubah siapapun yang buka -->
<!DOCTYPE html>
<html>
<head>
  <title>Profil POLITAP</title>
</head>
<body>
  <h1>Selamat Datang di POLITAP</h1>
  <p>Politeknik Negeri Ketapang (POLITAP) didirikan pada tahun 2005.</p>
  <!-- Konten di atas TIDAK berubah sampai file HTML ini diedit langsung -->
</body>
</html>
```

**Kelebihan website statis:** sangat cepat dimuat (server tidak perlu "berpikir", cukup kirim file apa adanya), sangat murah dihosting (bahkan bisa gratis di layanan seperti GitHub Pages), dan sangat aman (tidak ada database yang bisa "dibobol" karena memang tidak ada database sama sekali).

**Kekurangan:** untuk mengubah 1 kata saja, developer harus edit file, lalu upload ulang ke server. Bayangkan kalau ada 100 halaman produk dan harga semuanya naik 10% — harus edit 100 file satu-satu secara manual. Inilah masalah yang dipecahkan website dinamis.

### B. Website Dinamis

**Apa itu?** Kontennya **berubah** berdasarkan data dari database. Pengunjung berbeda bisa melihat halaman berbeda.

**Ciri-ciri:**
- Konten diambil dari database (MySQL, PostgreSQL, dst)
- Pakai bahasa server-side (PHP, Node.js, Python)
- Halaman dibuat ulang tiap kali diminta (request time)
- Mudah diupdate lewat panel admin, tanpa edit kode

**Contoh:** portal berita (isi berita dari database), e-commerce (stok & harga dari database), sistem informasi akademik (data tiap mahasiswa beda-beda).

**Analoginya:** seperti **papan informasi digital di bandara** — kontennya berubah otomatis mengikuti data jadwal penerbangan yang masuk ke sistem, bukan ditulis manual satu-satu. Bandingkan dengan papan informasi statis di gerbang (misalnya "SELAMAT DATANG DI BANDARA X") yang dicetak sekali dan tidak pernah berubah.

**Bayangkan solusinya untuk masalah "100 halaman produk naik harga 10%" tadi:** dengan website dinamis, harga tersimpan di **satu tempat** (database, misalnya tabel `produk`), dan **satu halaman PHP** (`produk.php`) membaca data itu lalu menampilkannya untuk produk manapun yang diminta. Kalau harga di database diubah sekali, otomatis SEMUA halaman produk (yang sebenarnya cuma 1 file PHP, dipakai berulang untuk semua produk) langsung menampilkan harga baru. Inilah kenapa mulai minggu 11 kita belajar PHP, dan mulai minggu 12 kita belajar database — supaya proyek kalian bisa jadi seperti ini.

### C. Website Interaktif

**Apa itu?** Merespons tindakan pengguna **real-time tanpa reload halaman**. Evolusi lanjutan dari website dinamis, memakai JavaScript di sisi browser.

**Contoh:** Google Docs (mengetik langsung tersimpan otomatis), Trello (drag-and-drop kartu), Google Maps (geser-zoom peta tanpa reload).

Rahasianya ada di teknologi bernama **AJAX/Fetch API** — browser bisa mengirim request ke server **di latar belakang**, tanpa memuat ulang seluruh halaman. Bandingkan dua potongan kode ini untuk merasakan bedanya (belum perlu dipahami detailnya sekarang, cukup lihat pola besarnya — akan kita bahas mendalam mulai minggu 7 dan 10):

> [code][interactive]

```html
<!-- WEBSITE DINAMIS BIASA: klik tombol -> HALAMAN RELOAD TOTAL -->
<form action="tambah-favorit.php" method="POST">
  <button type="submit">Tambah ke Favorit</button>
</form>
<!-- Setiap klik = request baru = seluruh halaman dimuat ulang dari nol -->
```

```html
<!-- WEBSITE INTERAKTIF: klik tombol -> HANYA bagian kecil yang berubah -->
<button onclick="tambahFavorit()">Tambah ke Favorit</button>
<script>
  function tambahFavorit() {
    // Kirim request ke server DI LATAR BELAKANG, halaman TIDAK reload
    fetch('tambah-favorit.php', { method: 'POST' })
      .then(() => alert('Berhasil ditambahkan!'));
  }
</script>
```

Rasakan perbedaan pengalaman penggunanya: cara pertama, layar "berkedip putih" sesaat setiap klik (karena reload total) — cara kedua, layar tetap mulus, cuma pesan konfirmasi yang muncul. Inilah kenapa aplikasi modern terasa "cepat" dan "halus" dibanding website biasa.

### Bonus Istilah: SPA vs MPA

Dua istilah yang akan sering kalian dengar di dunia kerja nanti (belum perlu dikuasai sekarang, sekadar dikenalkan):

- **MPA (Multi Page Application)** — setiap halaman punya file HTML terpisah, pindah halaman = reload total. Proyek kita sepanjang semester ini adalah MPA (beranda.html, katalog.html, kontak.html, dst — file terpisah-terpisah).
- **SPA (Single Page Application)** — hanya ada SATU file HTML, JavaScript yang "mengganti-ganti" isinya secara dinamis tanpa reload sama sekali, meski terlihat seperti berpindah "halaman". Aplikasi seperti Gmail, Instagram versi web, dan Trello adalah SPA. Teknologi untuk membangun SPA (React, Vue) adalah materi lanjutan yang **tidak** dibahas di semester ini — fokus kita di DPW1 adalah menguasai fondasi MPA dengan baik dulu.

### Tabel Perbandingan

| Aspek | Statis | Dinamis | Interaktif |
|-------|--------|---------|------------|
| Konten | Tetap | Berubah sesuai data | Berubah real-time |
| Database | ❌ Tidak | ✅ Ya | ✅ Ya |
| Server-side | ❌ HTML saja | ✅ PHP/Node/Python | ✅ PHP/Node/Python |
| Client-side | HTML saja | HTML + sedikit JS | HTML + banyak JS |
| Contoh | Profil perusahaan | Portal berita | Google Docs |
| Kecepatan | ⚡ Cepat | 🐢 Sedang | 🐢🐢 Bisa lambat kalau berat |
| Biaya hosting | 💰 Sangat murah | 💰💰 Sedang (butuh server PHP+DB) | 💰💰 Sedang |

> [interactive]

**Coba sekarang:** Buka 3 website favoritmu (bebas apa saja), lalu untuk masing-masing tebak: statis, dinamis, atau interaktif? Cek petunjuknya: apakah kontennya sama tiap kamu buka (statis)? Apakah ada data personal/berubah-ubah (dinamis)? Apakah kamu bisa berinteraksi tanpa halaman ter-reload (interaktif)? Tuliskan alasan tebakanmu untuk masing-masing, jangan cuma tebak tanpa alasan.

## Latihan Klasifikasi Cepat

**Coba sekarang**, untuk 5 contoh berikut, tentukan jenisnya (statis/dinamis/interaktif) sebelum melihat jawabannya:

1. Halaman "Tentang Kami" perusahaan yang isinya tidak pernah berubah sejak 2020
2. Marketplace yang menampilkan stok barang berbeda setiap hari
3. Aplikasi chat yang pesannya muncul langsung tanpa refresh
4. Blog pribadi yang di-update penulisnya seminggu sekali lewat panel admin
5. Kalkulator BMI online yang menghitung langsung begitu kamu ketik angka, tanpa reload

<details>
<summary>Klik untuk lihat jawaban (kalau viewer mendukung, kalau tidak baca saja urutannya)</summary>

1. Statis (isi tidak pernah berubah, ditulis manual)
2. Dinamis (stok berubah dari database, tapi tetap perlu reload/klik untuk lihat update)
3. Interaktif (real-time tanpa reload)
4. Dinamis (berubah, tapi lewat proses reload halaman setelah admin update)
5. Interaktif (JavaScript menghitung langsung di browser tanpa reload — bahkan tanpa perlu ke server sama sekali untuk kasus sesederhana ini!)

</details>

## Ke Mana Proyek Semester Kita Menuju?

Proyek semester kita **dimulai sebagai website statis** (minggu 2-6: HTML+CSS+Tailwind murni), lalu di minggu 7-10 dapat sentuhan **interaktif** (JavaScript, tanpa reload untuk hal-hal kecil seperti modal dan pencarian), dan akhirnya di minggu 11-15 menjadi **website dinamis sungguhan** (PHP + MySQL — data produk katalog benar-benar tersimpan di database, bukan ditulis manual di HTML).

Perhatikan urutannya: kita tidak langsung loncat ke "dinamis" karena itu paling powerful — kita sengaja mulai dari yang paling sederhana (statis) supaya fondasi HTML/CSS benar-benar kuat dulu, baru menambah lapisan kompleksitas satu per satu. Ini prinsip yang akan terus kalian temui: **jangan pernah mencoba menguasai semuanya sekaligus** — kuasai satu lapisan dengan baik, baru tambah lapisan berikutnya.

> [quiz]

### 🧩 Cek Pemahaman

**1. Proyek katalog UMKM kita sepanjang semester ini termasuk...**
- a) SPA (Single Page Application), karena modern
- b) MPA (Multi Page Application), karena tiap halaman adalah file HTML terpisah
- c) Bukan keduanya, karena tidak pakai JavaScript sama sekali
- d) SPA, karena pakai React

**2. Urutan tahapan proyek semester kita yang BENAR adalah...**
- a) Dinamis dulu (PHP+MySQL), baru statis (HTML+CSS)
- b) Interaktif dulu (JS), baru statis, baru dinamis
- c) Statis (HTML+CSS+Tailwind) → sentuhan interaktif (JS) → dinamis sungguhan (PHP+MySQL)
- d) Semuanya dikerjakan bersamaan sejak minggu 1

<details>
<summary>Lihat Jawaban</summary>

1. **b) MPA** — tiap halaman (Beranda, Katalog, Kontak, dst) file HTML terpisah, berpindah halaman = reload total. SPA (React/Vue) sengaja tidak dibahas semester ini.
2. **c)** — statis murni (W02-W06) → sentuhan interaktif JS tanpa reload untuk komponen kecil (W07-W10) → dinamis sungguhan dengan PHP+MySQL (W11-W15). Fondasi dibangun bertahap, bukan sekaligus.

</details>

> 🎯 **Milestone 2:** Kamu bisa melihat website apa saja dan langsung menebak jenisnya beserta alasannya — ini kemampuan dasar yang akan dipakai terus sepanjang semester saat menganalisis referensi desain.

---

## ➡️ Lanjut ke Bagian 4

Sekarang kita bongkar lebih dalam bagaimana browser dan server sebenarnya "berbicara" satu sama lain — pakai analogi yang akan terus kita pakai sepanjang semester: restoran.

**[Lanjut ke Bagian 4: Bongkar Client-Server Lewat Analogi Restoran →](view.html?file=materi/week-01/materi-4.md)**

[← Kembali ke Bagian 2](view.html?file=materi/week-01/materi-2.md) | [Daftar Isi](view.html?file=materi/week-01/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 1, Bagian 3/11</i></p>
