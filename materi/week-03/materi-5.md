📍 **Bagian 5 dari 11** — Minggu 3: CSS Fundamentals & Visual Hierarchy
[← Bagian 4](view.html?file=materi/week-03/materi-4.md) | [Daftar Isi](view.html?file=materi/week-03/materi.md)

---

# LANGKAH 5 — WARNA DI CSS (30 menit)

## 4 Cara Menulis Warna

```css
.contoh-1 { color: brown; }                    /* Nama warna (keyword) */
.contoh-2 { color: #6f4e37; }                  /* Hex code */
.contoh-3 { color: rgb(111, 78, 55); }         /* RGB */
.contoh-4 { color: rgba(111, 78, 55, 0.5); }   /* RGBA (dengan transparansi) */
.contoh-5 { color: hsl(25, 34%, 33%); }        /* HSL */
```

| Format | Kelebihan | Kekurangan | Kapan Dipakai |
|--------|-----------|-------------|-----------------|
| **Nama warna** (`brown`, `red`, `white`) | Paling gampang dibaca manusia | Cuma ~140 nama tersedia, tidak presisi | Prototyping cepat, warna umum |
| **Hex** (`#6f4e37`) | Paling umum dipakai industri, gampang di-copy dari design tool (Figma dst) | Tidak intuitif dibaca manusia | **Standar paling sering dipakai** |
| **RGB** (`rgb(111, 78, 55)`) | Intuitif untuk yang paham campuran warna Merah-Hijau-Biru | Lebih panjang ditulis dari hex | Saat butuh RGBA (transparansi) |
| **RGBA** | Bisa transparansi lewat parameter ke-4 (0=transparan, 1=solid) | - | Overlay, bayangan semi-transparan |
| **HSL** (`hsl(25, 34%, 33%)`) | Paling intuitif untuk BIKIN VARIASI warna (ubah lightness = otomatis lebih terang/gelap) | Kurang populer dibanding hex | Membuat skema warna (shade/tint) |

## Cara Baca Hex Code

```
#6f4e37
 ↑↑ ↑↑ ↑↑
 R  G  B
```

Hex code adalah 6 digit heksadesimal (basis 16, pakai 0-9 dan A-F), dibagi jadi 3 pasang: 2 digit pertama = Merah (Red), 2 digit tengah = Hijau (Green), 2 digit terakhir = Biru (Blue). Tiap pasang bernilai `00` (tidak ada warna itu) sampai `ff` (warna itu maksimal).

```css
#000000  /* hitam — semua nol */
#ffffff  /* putih — semua maksimal */
#ff0000  /* merah murni */
#00ff00  /* hijau murni */
#6f4e37  /* coklat — campuran merah sedang, hijau rendah, biru rendah */
```

**Coba sekarang:** buka [https://htmlcolorcodes.com](https://htmlcolorcodes.com) atau color picker bawaan VS Code (ketik hex code di file `.css`, akan muncul kotak kecil warna di sampingnya — klik untuk buka color picker), coba beberapa kombinasi, catat hex code untuk 3 warna favorit kalian.

## `color` vs `background-color`

Dua property yang paling sering ketuker pemula:

```css
.contoh {
  color: white;              /* warna TEKS di dalam elemen */
  background-color: #6f4e37; /* warna LATAR BELAKANG elemen */
}
```

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<div style="color:white;background-color:#6f4e37;padding:16px;">Teks putih di atas latar coklat.</div>
</div>

## Kontras Warna: Recap dari W02

Ingat dari **W02 Bagian 9 (Accessibility Basics)** — WCAG mensyaratkan rasio kontras minimal **4.5:1** antara warna teks dan latar belakang untuk teks normal, supaya tetap terbaca pengguna dengan gangguan penglihatan warna atau di kondisi cahaya terang. Sekarang minggu ini kalian BENAR-BENAR memilih warna sungguhan — jadi prinsip itu harus benar-benar dipraktikkan, bukan cuma teori.

❌ **Kontras buruk** (sulit dibaca):
```css
.buruk { color: #cccccc; background-color: #ffffff; }  /* abu-abu muda di putih */
```

✅ **Kontras baik**:
```css
.baik { color: #2d2d2d; background-color: #ffffff; }  /* hampir hitam di putih */
```

**👁️ Hasil di Browser** (coba baca kedua teks ini, rasakan bedanya):

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<p style="color:#cccccc;background-color:#ffffff;padding:8px;">Kontras buruk — teks ini susah dibaca kan?</p>
<p style="color:#2d2d2d;background-color:#ffffff;padding:8px;">Kontras baik — teks ini jelas terbaca.</p>
</div>

**Coba sekarang:** buka [https://webaim.org/resources/contrastchecker/](https://webaim.org/resources/contrastchecker/), masukkan warna teks dan latar yang kalian rencanakan pakai untuk project UMKM kalian, pastikan hasilnya lolos minimal "AA" untuk teks normal.

## Merancang Skema Warna Sederhana (3-4 Warna)

Untuk project semester ini, cukup rancang skema warna sederhana dengan 3-4 peran:

| Peran | Fungsi | Contoh (tema Kedai Kopi) |
|-------|--------|-----------------------------|
| **Primary** | Warna brand utama, dipakai di header/tombol utama | `#6f4e37` (coklat kopi) |
| **Secondary** | Warna pendukung, aksen | `#c9a876` (krem/gold) |
| **Text** | Warna teks utama (harus kontras tinggi dengan background) | `#2d2d2d` (hampir hitam) |
| **Background** | Warna latar halaman | `#fdfaf6` (krem sangat muda) |

Prinsip memilih skema warna sesuai TEMA usaha kalian: kedai kopi → coklat/krem, laundry → biru/putih (bersih), barbershop → hitam/emas (maskulin/premium), toko kue → pink pastel/coklat muda (manis/hangat). Tidak ada aturan baku, tapi warna sebaiknya **mencerminkan karakter usaha**, bukan asal pilih warna favorit pribadi.

## Latihan Cepat (Project Personal)

**Coba sekarang** di `assets/css/blog.css`, tentukan 2 warna untuk blog kalian dan terapkan:
```css
body {
  background-color: #fefefe;
  color: #333333;
}

header {
  background-color: #2c3e50;
  color: white;
  padding: 16px;
}
```

## Terapkan ke Project Kamu

**Coba sekarang**, tentukan skema warna usaha kalian (4 peran seperti tabel di atas), lalu terapkan minimal ke `body` dan `header`:
```css
body {
  background-color: #fdfaf6;
  color: #2d2d2d;
}

header {
  background-color: #6f4e37;
  color: white;
  padding: 20px;
}
```
Cek dulu kontrasnya di WebAIM Contrast Checker sebelum lanjut.

### 🧩 Cek Pemahaman

**1. Property `color` di CSS mengatur...**
- a) Warna latar belakang elemen
- b) Warna teks di dalam elemen
- c) Warna border elemen
- d) Warna semua elemen di halaman

**2. Rasio kontras minimum yang disyaratkan WCAG untuk teks normal adalah...**
- a) 1:1
- b) 2:1
- c) 4.5:1
- d) 10:1

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `color` = warna teks, `background-color` = warna latar (dua property berbeda yang sering ketuker pemula).
2. **c) 4.5:1** — minimum untuk teks normal supaya tetap terbaca pengguna dengan gangguan penglihatan warna atau di kondisi cahaya terang.

</details>

> 🎯 **Milestone 5:** Kalian sudah menentukan skema warna 4-peran untuk project UMKM, memverifikasi kontrasnya lolos WCAG AA, dan menerapkannya minimal ke `body` dan `header`.

---

## ➡️ Lanjut ke Bagian 6

Warna sudah terpasang. Sekarang kita atur typography — font, ukuran, dan jarak baris yang membuat teks nyaman dibaca.

**[Lanjut ke Bagian 6: Typography →](view.html?file=materi/week-03/materi-6.md)**

[← Kembali ke Bagian 4](view.html?file=materi/week-03/materi-4.md) | [Daftar Isi](view.html?file=materi/week-03/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 3, Bagian 5/11</i></p>
