📍 **Bagian 10 dari 11** — Minggu 3: CSS Fundamentals & Visual Hierarchy
[← Bagian 9](view.html?file=materi/week-03/materi-9.md) | [Daftar Isi](view.html?file=materi/week-03/materi.md)

---

# LANGKAH 10 — MENATA ULANG PROYEK DENGAN CSS PENUH (35 menit)

## Checklist Sebelum Lanjut

Sebelum menyatukan semuanya, pastikan `assets/css/style.css` project UMKM kalian sudah punya semua ini dari bagian-bagian sebelumnya:

- [ ] `* { box-sizing: border-box; }` di paling atas (Bagian 4)
- [ ] `:root` berisi variable warna, font, dan spacing (Bagian 7)
- [ ] `body` dengan `font-family`, `color`, `line-height` dari variable (Bagian 3, 6, 7)
- [ ] Skema warna 4-peran sudah lolos cek kontras WCAG (Bagian 5)
- [ ] Skala heading `h1`-`h3` dengan `font-size` dalam `rem` (Bagian 6)
- [ ] Nav tanpa bullet, link tanpa underline, ada `:hover` (Bagian 8)
- [ ] Minimal 1 `.tombol` dengan `:hover` dan `:focus` (Bagian 8)
- [ ] `.container` dengan `margin: 0 auto` untuk membatasi lebar konten (Bagian 4)

**Coba sekarang**, buka `assets/css/style.css` kalian, cocokkan dengan checklist di atas. Kalau ada yang terlewat, kembali ke bagian yang bersangkutan dan lengkapi sekarang sebelum lanjut.

## Bandingkan dengan Proyek Referensi

Proyek referensi dosen "Kedai Kopi Nusantara" sekarang punya `assets/css/style.css` pertamanya juga. Bandingkan langsung tanpa perlu copy dulu: **[Beranda](materi/week-03/referensi/index.html)** / **[Katalog](materi/week-03/referensi/katalog.html)**.

**Coba sekarang:**
1. Buka kedua link di atas, bandingkan dengan project kalian sendiri di tab lain.
2. Buka DevTools di halaman referensi, tab **Elements**, klik `<body>`, lihat panel **Styles** — perhatikan variable CSS yang dipakai (`var(--warna-primary)`, dst) dan value aslinya yang muncul di sebelahnya.
3. Bandingkan struktur `:root` referensi dengan punya kalian — apakah kalian punya kategori variable yang setara (warna, font, spacing)?

![Screenshot perbandingan tampilan Beranda project referensi (kiri) dan project mahasiswa (kanan), keduanya sudah ada styling CSS dasar](placeholder-w03-bandingkan-referensi.png)

## Styling Elemen yang Belum Tersentuh: Table dan Form

Dua elemen dari W02 yang mungkin belum kalian sentuh CSS-nya: table dan form. Ini giliran mereka:

```css
table {
  width: 100%;
  border-collapse: collapse;   /* gabungkan garis antar sel jadi satu, bukan dobel */
  margin: var(--spasi-md) 0;
}

th, td {
  padding: var(--spasi-sm);
  text-align: left;
  border-bottom: 1px solid #e0d5c8;
}

th {
  background-color: var(--warna-primary);
  color: white;
}

input, textarea, select {
  width: 100%;
  padding: var(--spasi-sm);
  border: 1px solid #ccc;
  border-radius: 4px;
  font-family: inherit;   /* tanpa ini, form elements sering pakai font default browser, BUKAN font project kalian! */
}

input:focus, textarea:focus, select:focus {
  outline: 2px solid var(--warna-primary);
  border-color: var(--warna-primary);
}

fieldset {
  border: 1px solid #e0d5c8;
  border-radius: 4px;
  padding: var(--spasi-md);
}
```

⚠️ **Kesalahan umum:** lupa `font-family: inherit;` pada `input`/`textarea`/`select` — elemen form di banyak browser TIDAK otomatis mewarisi font dari `body` seperti elemen teks lain, jadi sering terlihat "beda font" mencolok kalau tidak diatur eksplisit.

**Coba sekarang:** terapkan CSS di atas ke project kalian, refresh halaman Beranda (yang punya form Hubungi Kami dan table Jam Operasional dari W02) — perhatikan sekarang table dan form kalian sudah terlihat jauh lebih rapi dan konsisten dengan skema warna project.

## Terapkan ke `blog-pribadi.html` Juga

**Coba sekarang** di project personal, terapkan pola CSS yang sama (box-sizing, variables, typography, nav, table, form) ke `assets/css/blog.css` — kalian sudah punya sebagian besar dari latihan-latihan sepanjang minggu ini, sekarang tinggal disatukan dan dirapikan jadi satu file yang koheren.

Bingung file `blog-pribadi.html` kalian "seharusnya seperti apa" dengan CSS lengkap? Lihat **[contoh lengkap project personal minggu ini](materi/week-03/personal-contoh/blog-pribadi.html)** — jangan disalin persis, ini cuma gambaran bentuk akhir.

### 🧩 Cek Pemahaman

**1. Kenapa property `border-collapse: collapse;` sering ditambahkan ke `table`?**
- a) Supaya tabel bisa di-scroll
- b) Menggabungkan garis antar sel jadi satu garis tipis, bukan dobel (tanpa ini, tiap sel punya border sendiri yang terlihat dobel-dobel)
- c) Supaya tabel jadi responsif otomatis
- d) Wajib untuk validasi HTML

**2. Kenapa `font-family: inherit;` sering perlu ditambahkan khusus untuk `input`/`textarea`/`select`?**
- a) Karena elemen form tidak mendukung CSS sama sekali
- b) Karena elemen form di banyak browser tidak otomatis mewarisi font dari body seperti elemen teks lain
- c) Karena itu wajib untuk validasi form
- d) Supaya form bisa disubmit

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — tanpa `border-collapse: collapse`, tiap sel table punya border sendiri-sendiri sehingga terlihat garis dobel di antara sel-sel yang bersebelahan; `collapse` menyatukannya jadi satu garis.
2. **b)** — elemen form (`input`, `textarea`, `select`) di banyak browser memakai font sistem/default, bukan otomatis mewarisi `font-family` dari `body`, sehingga sering perlu diatur eksplisit dengan `inherit` (atau nama font langsung) supaya konsisten dengan sisa halaman.

</details>

> 🎯 **Milestone 10:** Kedua project (personal & UMKM) sudah punya styling CSS penuh yang konsisten — warna, typography, spacing, nav, tombol, table, DAN form semuanya sudah didandani, tidak ada lagi elemen yang "terlupa" polos.

---

## ➡️ Lanjut ke Bagian 11

Kita sudah menempuh perjalanan panjang: dari halaman polos tanpa CSS sampai proyek dengan skema warna, typography, dan komponen yang konsisten lewat CSS Variables. Bagian terakhir merangkum semuanya, plus diskusi, quiz, dan tugas mandiri.

**[Lanjut ke Bagian 11: Penutup — Ringkasan, Diskusi, Quiz & Tugas →](view.html?file=materi/week-03/materi-11.md)**

[← Kembali ke Bagian 9](view.html?file=materi/week-03/materi-9.md) | [Daftar Isi](view.html?file=materi/week-03/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 3, Bagian 10/11</i></p>
