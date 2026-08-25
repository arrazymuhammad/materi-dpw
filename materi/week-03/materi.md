# MATERI KULIAH: MINGGU 03 - CSS FUNDAMENTALS & VISUAL HIERARCHY

**Mata Kuliah:** IFK1317 - Desain dan Pemrograman Web 1
**Program Studi:** Teknologi Informasi
**Institusi:** Politeknik Negeri Ketapang (POLITAP)
**Minggu ke-3 dari 16 | Durasi: 6 jam (360 menit)**

---

📍 **Bagian 1 dari 11** — Minggu ini dipecah jadi 11 bagian berurutan. Ikuti dari Bagian 1, jangan loncat.

**Daftar Isi Minggu 3:**

| Bagian | Isi | Durasi |
|--------|-----|--------|
| 1 (halaman ini) | Cara Menghubungkan CSS ke HTML | 25 menit |
| [2](view.html?file=materi/week-03/materi-2.md) | Selector Dasar | 35 menit |
| [3](view.html?file=materi/week-03/materi-3.md) | Cascade, Specificity & Inheritance | 30 menit |
| [4](view.html?file=materi/week-03/materi-4.md) | Box Model | 40 menit |
| [5](view.html?file=materi/week-03/materi-5.md) | Warna di CSS | 30 menit |
| [6](view.html?file=materi/week-03/materi-6.md) | Typography | 40 menit |
| [7](view.html?file=materi/week-03/materi-7.md) | CSS Variables (Custom Properties) | 30 menit |
| [8](view.html?file=materi/week-03/materi-8.md) | Styling Elemen Interaktif Dasar | 35 menit |
| [9](view.html?file=materi/week-03/materi-9.md) | Display Dasar | 25 menit |
| [10](view.html?file=materi/week-03/materi-10.md) | Menata Ulang Proyek dengan CSS Penuh | 35 menit |
| [11](view.html?file=materi/week-03/materi-11.md) | Penutup: Ringkasan, Diskusi, Quiz, Tugas | 35 menit |

---

## Cara Membaca Modul Ini (Recap)

Sama seperti minggu-minggu sebelumnya: baca sedikit → coba sendiri → lanjut. Setiap ada instruksi **"Coba sekarang:"**, berhenti baca, benar-benar praktikkan, baru lanjut. Pola tiap komponen baru: **Konsep singkat → Latihan Cepat (Project Personal) → Terapkan ke Project Kamu (Project UMKM)** — sama seperti minggu lalu.

## Kenapa Minggu Ini Terasa Beda: Akhirnya Kelihatan "Cantik"

Dua minggu terakhir, halaman kalian 100% polos — cuma teks hitam, font default browser, tanpa warna. Minggu ini semuanya berubah. CSS (Cascading Style Sheets) adalah bahasa yang mengatur **tampilan** — warna, ukuran, jarak, font — dari struktur HTML yang sudah kalian bangun.

Analogi yang mudah diingat: **HTML adalah kerangka rumah** (dinding, ruangan, pintu — struktur), **CSS adalah cat, furnitur, dan dekorasi interior** (bagaimana rumah itu TERLIHAT dan TERASA). Rumah dengan kerangka buruk tidak akan pernah terlihat bagus walau dicat semahal apapun — itu kenapa dua minggu terakhir kita habiskan khusus untuk kerangka (HTML semantik) sebelum sekarang masuk ke cat dan dekorasi (CSS).

> 🖼️ **Progress Proyek Referensi Minggu Ini** — Di akhir minggu ini, "Kedai Kopi Nusantara" akan punya file `assets/css/style.css` pertamanya — warna coklat-krem khas kedai kopi, typography yang jelas, spacing yang rapi. Belum ada layout kompleks (flexbox/grid, itu minggu depan) — fokus minggu ini murni ke fundamental: box model, warna, font, dan variabel CSS.
>
> ![Screenshot halaman Beranda Kedai Kopi Nusantara setelah diberi CSS dasar - warna, font, spacing rapi, tapi masih layout satu kolom sederhana](placeholder-w03-beranda-styled.png)

## Learning Outcomes

Setelah mengikuti perkuliahan minggu ini, mahasiswa mampu:
1. Menghubungkan CSS ke HTML lewat tiga cara (inline, internal, external) dan menjelaskan kapan masing-masing dipakai
2. Menulis selector CSS (element, class, id, descendant, pseudo-class) dengan tepat
3. Menjelaskan konsep cascade, specificity, dan inheritance saat terjadi konflik aturan CSS
4. Menerapkan box model (content, padding, border, margin) dan `box-sizing: border-box`
5. Menerapkan warna (hex/rgb/hsl) dan typography (font-family, ukuran, line-height) secara konsisten
6. Menggunakan CSS Variables (custom properties) untuk konsistensi desain

---

# LANGKAH 1 — CARA MENGHUBUNGKAN CSS KE HTML (25 menit)

## Tiga Cara Menulis CSS

CSS bisa ditulis dengan 3 cara. Ketiganya valid secara teknis, tapi cuma satu yang jadi standar profesional:

```html
<!-- CARA 1: Inline — langsung di atribut style elemen -->
<p style="color: brown; font-size: 18px;">Teks ini coklat.</p>

<!-- CARA 2: Internal — di dalam tag <style> di <head> -->
<head>
  <style>
    p { color: brown; font-size: 18px; }
  </style>
</head>

<!-- CARA 3: External — file .css terpisah, dihubungkan lewat <link> -->
<head>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
```

| Cara | Kapan Dipakai | Kelemahan |
|------|-----------------|-----------|
| **Inline** | Nyaris tidak pernah untuk produksi — cuma untuk tes cepat 1 elemen | Tidak bisa dipakai ulang, campur aduk dengan HTML, susah di-maintain, specificity tertinggi (bikin masalah nanti — lihat Bagian 3) |
| **Internal** | Halaman tunggal super sederhana, atau demo/prototyping cepat | Tidak bisa dipakai ulang di halaman lain (setiap halaman punya `<style>` sendiri-sendiri, gampang tidak konsisten) |
| **External** ✅ | **Standar profesional, dipakai sepanjang semester ini** | Butuh satu request HTTP tambahan (tapi browser meng-cache-nya, jadi cuma terasa di kunjungan pertama) |

**Kenapa External adalah standar?** Karena satu file `.css` bisa dipakai di **semua halaman** proyek kalian — ubah warna brand sekali di `style.css`, otomatis semua halaman (Beranda, Katalog, dst) ikut berubah. Bandingkan dengan cara Internal, di mana kalian harus mengubah `<style>` di setiap file HTML satu-satu (masalah yang sama persis dengan nav yang kita bahas minggu lalu di W02 Bagian 10).

**Coba sekarang:** buka DevTools (`F12`) di website favorit kalian, tab **Elements**, cari tag `<link rel="stylesheet">` di `<head>` — hampir semua website profesional pakai external CSS.

## Anatomi Satu Rule CSS

```css
selector {
  property: value;
  property: value;
}
```

```css
p {
  color: brown;
  font-size: 18px;
}
```

| Bagian | Fungsi | Contoh |
|--------|--------|--------|
| **Selector** | Elemen HTML mana yang mau di-style | `p` (semua elemen `<p>`) |
| **Property** | Aspek visual apa yang diatur | `color`, `font-size`, `margin` |
| **Value** | Nilai property itu | `brown`, `18px` |
| **Declaration** | Satu pasang `property: value;` | `color: brown;` |
| **Declaration Block** | Kumpulan declaration dalam `{ }` | `{ color: brown; font-size: 18px; }` |
| **Rule** (atau **Ruleset**) | Selector + declaration block lengkap | Semua kode di atas |

⚠️ **Kesalahan umum:** lupa titik koma (`;`) di akhir declaration, atau lupa kurung kurawal penutup `}` — CSS tidak akan menampilkan error seperti PHP, ia cuma **diam-diam mengabaikan** rule yang salah tulis. Ini bikin CSS kadang terasa membingungkan untuk pemula ("kenapa gak jalan tapi gak ada errornya?") — jawabannya: cek lagi titik koma dan kurung kurawal.

## Coba Sekarang: Buat File CSS Pertama

**Coba sekarang** di project UMKM kalian:

1. Pastikan folder `assets/css/` sudah ada (dari struktur W01 Bagian 10).
2. Buat file baru `assets/css/style.css`.
3. Isi dengan:
```css
body {
  font-family: Arial, sans-serif;
  color: #333333;
}

h1 {
  color: #6f4e37;
}
```
4. Di `index.html`, tambahkan di dalam `<head>`, **setelah** `<title>`:
```html
<link rel="stylesheet" href="assets/css/style.css">
```
5. Buka `http://localhost/<nama-proyek>/` — perhatikan font berubah dan judul `<h1>` sekarang berwarna coklat.

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<div style="font-family:Arial, sans-serif;color:#333333;">
<h1 style="color:#6f4e37;">Selamat Datang di Kedai Kopi Nusantara</h1>
<p>Ini paragraf dengan font Arial dan warna abu-abu gelap (#333333).</p>
</div>
</div>

Kalau `<h1>` kalian belum berubah warna, cek 3 hal ini urut: (1) apakah path `href` di `<link>` sudah benar (relative ke lokasi file HTML)? (2) apakah nama file persis `style.css` (huruf besar/kecil sensitif di beberapa server)? (3) coba hard refresh (`Ctrl+Shift+R`) — browser kadang meng-cache CSS lama.

**Coba sekarang, latihan tambahan (Project Personal):** di folder `dpw`, buat `assets/css/blog.css`, isi dengan rule sederhana (`body { font-family: Georgia, serif; }`), hubungkan ke `blog-pribadi.html` lewat `<link>`. Ini folder CSS terpisah dari project UMKM — project personal kalian sekarang juga mulai punya struktur folder yang rapi.

> 🎯 **Milestone 1:** Kedua project (personal & UMKM) sudah punya file `.css` eksternal yang terhubung dan bekerja — kalian bisa membuktikannya lewat perubahan visual nyata di browser.

---

## ➡️ Lanjut ke Bagian 2

CSS sudah terhubung. Sekarang kita perdalam cara **menargetkan** elemen mana yang mau di-style — dari yang paling umum (semua `<p>`) sampai yang paling spesifik (satu elemen tertentu saja).

**[Lanjut ke Bagian 2: Selector Dasar →](view.html?file=materi/week-03/materi-2.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 3, Bagian 1/11</i></p>
