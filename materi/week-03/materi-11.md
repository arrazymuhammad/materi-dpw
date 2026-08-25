📍 **Bagian 11 dari 11** — Minggu 3: CSS Fundamentals & Visual Hierarchy
[← Bagian 10](view.html?file=materi/week-03/materi-10.md) | [Daftar Isi](view.html?file=materi/week-03/materi.md)

---

# PENUTUP MINGGU 3 (35 menit)

## Ringkasan

Hari ini kalian membuat halaman polos dari W01-W02 akhirnya benar-benar "hidup" secara visual:

1. **Menghubungkan CSS** — external stylesheet sebagai standar, anatomi selector-property-value
2. **Selector** — element, class, ID, descendant, group, pseudo-class (`:hover`)
3. **Cascade, Specificity & Inheritance** — kenapa suatu CSS "kalah" dari CSS lain, dan property apa yang otomatis diwariskan
4. **Box Model** — content, padding, border, margin, dan `box-sizing: border-box`
5. **Warna** — hex/rgb/hsl, `color` vs `background-color`, kontras WCAG
6. **Typography** — font stack, `rem` vs `px`, skala heading, `line-height`
7. **CSS Variables** — `:root`, `var()`, fondasi konsistensi desain
8. **Elemen Interaktif** — pseudo-class link (LVHA), `:focus` untuk aksesibilitas, styling tombol
9. **Display Dasar** — block/inline/inline-block, akar masalah bug form W02

Kedua project kalian (personal & UMKM) sekarang punya `assets/css/style.css` yang lengkap dan konsisten.

## Diskusi Kelas

1. Kenapa memahami cascade/specificity penting, bukan cuma "tambahin `!important` kalau CSS gak jalan"?
2. Ceritakan satu website yang menurut kalian typography-nya BURUK (susah dibaca) — apa yang salah? Font terlalu kecil? Line-height terlalu rapat? Kontras kurang?
3. Kenapa CSS Variables dianggap fondasi "Design System" di perusahaan besar? Bagaimana ini membantu tim yang punya banyak developer?
4. Sekarang kalian paham AKAR masalah bug form W02 (label/input inline). Elemen apa lagi yang menurut kalian berpotensi punya masalah serupa kalau tidak di-styling?
5. Bandingkan skema warna project kalian dengan 2 teman sekelas — apakah warna mereka mencerminkan tema usaha masing-masing dengan jelas?

## Kesalahan Umum Minggu Ini

1. **Lupa titik koma atau kurung kurawal** — CSS diam-diam mengabaikan rule yang salah tulis, tanpa error message jelas
2. **Terlalu sering pakai `!important`** untuk "memaksa menang" alih-alih memahami cascade/specificity
3. **Lupa `box-sizing: border-box`** — width elemen jadi "melar" tidak terduga karena padding/border menambah ukuran total
4. **Kontras warna buruk** — teks susah dibaca karena warna teks dan background terlalu mirip
5. **Placeholder dianggap label** (ingat lagi dari W02) — sekarang ditambah: font-size terlalu kecil untuk teks body (di bawah `0.875rem`/`14px`)
6. **`line-height` default terlalu rapat** untuk paragraf panjang
7. **`outline: none` tanpa pengganti** — menghilangkan indikator fokus keyboard sepenuhnya
8. **Warna hardcoded berulang-ulang** alih-alih memakai CSS Variables — bikin perubahan desain jadi menyakitkan

## Best Practice

1. Selalu pakai **external CSS**, jangan inline/internal untuk kode produksi
2. Tambahkan `* { box-sizing: border-box; }` di baris PALING ATAS setiap file CSS baru
3. Deklarasikan warna, font, dan spacing di `:root` SEBELUM menulis rule lain
4. Cek kontras warna di WebAIM Contrast Checker SEBELUM menerapkan skema warna final
5. Pakai `rem` untuk `font-size`, konsisten di seluruh project
6. `line-height: 1.5`-`1.7` untuk paragraf, `1.1`-`1.3` untuk heading besar
7. Ikuti urutan LVHA untuk pseudo-class link
8. Jangan pernah `outline: none` tanpa alternatif fokus yang jelas
9. Hindari `!important` kecuali benar-benar darurat

## Mini Challenge (Opsional, Bonus Poin Keaktifan)

Pilih SATU website terkenal (misal Airbnb, Spotify, Gojek), buka DevTools, coba tebak skema warna `:root` mereka (kalau mereka pakai CSS Variables, kadang terlihat langsung di tab Elements/Styles — kalau tidak, tebak dari warna yang terlihat berulang). Screenshot dan share ke grup kelas skema warna 4-peran yang kalian temukan/tebak.

## Quiz

### Pilihan Ganda (10 soal)

1. Cara menghubungkan CSS yang jadi standar profesional adalah...
   a) Inline b) Internal c) External d) Semua sama saja

2. Selector yang menargetkan SEMUA `<a>` di dalam `<nav>` saja adalah...
   a) `a` b) `.nav` c) `nav a` d) `#nav`

3. Skor specificity ID selector adalah...
   a) 1 b) 10 c) 100 d) 1000

4. Property yang DIWARISI (inherited) secara otomatis ke elemen anak adalah...
   a) `margin` b) `border` c) `color` d) `background-color`

5. `box-sizing: border-box` membuat `width` yang ditulis mencakup...
   a) Cuma content b) Content + padding + border c) Cuma margin d) Semua termasuk margin

6. Rasio kontras minimum WCAG untuk teks normal adalah...
   a) 1:1 b) 2:1 c) 4.5:1 d) 10:1

7. Unit yang direkomendasikan untuk `font-size` adalah...
   a) `px` b) `rem` c) `vh` d) `pt`

8. CSS Variables dideklarasikan di dalam...
   a) `<head>` b) `:root` c) `<body>` d) File JavaScript

9. Urutan pseudo-class link yang benar (LVHA) adalah...
   a) hover, active, link, visited b) link, visited, hover, active c) active, link, hover, visited d) visited, link, active, hover

10. `<label>` dan `<input>` numpuk sebaris tanpa pembungkus karena keduanya...
    a) Elemen block b) Elemen inline c) Elemen grid d) Elemen flex

**Kunci:** 1-c, 2-c, 3-c, 4-c, 5-b, 6-c, 7-b, 8-b, 9-b, 10-b

### Benar/Salah (5 soal)

1. `!important` boleh dipakai bebas kapan saja untuk memastikan CSS berfungsi. **(Salah)**
2. `id` selector boleh dipakai berkali-kali di halaman yang sama. **(Salah)**
3. `display: none` menghilangkan elemen TOTAL termasuk ruang yang ditempatinya. **(Benar)**
4. Font stack (`font-family: Arial, Helvetica, sans-serif`) memberi fallback kalau font pertama tidak tersedia. **(Benar)**
5. `outline: none` boleh dipakai tanpa pengganti apapun karena cuma masalah estetika. **(Salah)**

### Uraian Singkat (5 soal)

1. Jelaskan urutan prioritas cascade CSS: kalau dua rule bertabrakan, faktor apa saja (dan urutannya) yang menentukan mana yang menang?
2. Jelaskan 4 lapisan box model dan fungsi masing-masing.
3. Jelaskan kenapa CSS Variables dianggap praktik standar industri, bukan cuma "fitur keren".
4. Jelaskan perbedaan `display: block`, `inline`, dan `inline-block`.
5. Jelaskan kenapa `font-family: inherit;` sering perlu ditambahkan khusus untuk elemen form.

**Kunci Jawaban Uraian:**
1. Urutan: (1) `!important` menang di atas segalanya (hindari kecuali darurat), (2) specificity lebih tinggi menang (inline > ID > class > element), (3) kalau specificity sama, rule yang ditulis PALING AKHIR menang.
2. Content (isi sesungguhnya) → Padding (jarak di dalam kotak, antara content dan border) → Border (garis pembatas) → Margin (jarak di luar kotak, ke elemen lain).
3. Karena memusatkan "keputusan desain" (warna, font, spacing) di satu tempat (`:root`) — mengubah 1 nilai otomatis menyebar ke semua tempat yang memakainya, menjaga konsistensi di proyek besar dengan banyak developer/halaman.
4. `block` selalu mulai baris baru dan mengambil lebar penuh; `inline` mengalir seperti teks, tidak mulai baris baru, width/height tidak berpengaruh; `inline-block` mengalir seperti inline tapi width/height/padding berfungsi seperti block.
5. Karena elemen form (`input`, `textarea`, `select`) di banyak browser memakai font sistem/default, tidak otomatis mewarisi `font-family` dari `body` seperti elemen teks biasa lainnya.

## Tugas Mandiri

**Tugas:** Lengkapi styling CSS project UMKM kalian sesuai checklist Bagian 10, lalu commit progresnya.

**Langkah:**
1. Pastikan `assets/css/style.css` lengkap: box-sizing, CSS Variables (warna+font+spacing), typography berjenjang, nav+tombol dengan hover/focus, table dan form yang sudah di-style.
2. Cek kontras warna di WebAIM Contrast Checker, screenshot hasilnya (harus lolos AA).
3. Commit progres:
```bash
git add .
git commit -m "Minggu 3: CSS Fundamentals - styling penuh dengan CSS Variables"
```

**Rubrik Penilaian (skala 0-100):**

| Kriteria | Bobot | Indikator |
|----------|-------|-----------|
| Box model & box-sizing | 15% | `border-box` diterapkan konsisten, tidak ada layout "melar" |
| CSS Variables | 25% | `:root` lengkap (warna, font, spacing), dipakai konsisten via `var()` |
| Warna & kontras | 20% | Skema 4-peran jelas, lolos WCAG AA |
| Typography | 20% | Skala heading jelas, `rem`, `line-height` nyaman dibaca |
| Elemen interaktif & kerapian | 20% | Nav/tombol punya hover+focus state, table/form ter-styling, commit git rapi |

## Progress Proyek Semester

- [x] W01: Folder proyek, git init, tema UMKM
- [x] W02: Beranda + Katalog (semantik, form, aksesibilitas)
- [x] W03: Styling CSS penuh (warna, typography, CSS Variables)
- [ ] W04: Responsive layout + styling lengkap dengan Tailwind
- [ ] ... (akan bertambah tiap minggu)

## Persiapan Pertemuan Berikutnya (Minggu 4)

Minggu depan kita masuk ke layout sungguhan: Flexbox dan Grid, langsung praktik pakai Tailwind CSS (framework CSS paling populer saat ini), plus styling lanjutan (shadow, rounded corner, transition, dark mode). Sebelum datang minggu depan:
1. Pastikan project UMKM kalian sudah commit progres minggu ini
2. Buka 2-3 website di HP kalian, perhatikan bagaimana layout-nya berubah dari desktop ke mobile (ingat breakpoint dari W01 Bagian 2) — kita akan benar-benar MEMBANGUN itu minggu depan
3. Tidak perlu install apapun tambahan — Tailwind akan dihubungkan lewat CDN dulu (tanpa perlu Node.js/build tools)

---

Selesai sudah Minggu 3. Sampai jumpa di Minggu 4 — saatnya website kalian benar-benar responsif di semua ukuran layar.

[← Kembali ke Bagian 10](view.html?file=materi/week-03/materi-10.md) | [Daftar Isi](view.html?file=materi/week-03/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 3, Bagian 11/11</i></p>
