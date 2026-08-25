📍 **Bagian 6 dari 11** — Minggu 3: CSS Fundamentals & Visual Hierarchy
[← Bagian 5](view.html?file=materi/week-03/materi-5.md) | [Daftar Isi](view.html?file=materi/week-03/materi.md)

---

# LANGKAH 6 — TYPOGRAPHY (40 menit)

## Kenapa Typography Penting

Typography (tata letak dan gaya teks) sering diremehkan pemula, padahal **teks adalah 90% dari konten kebanyakan website**. Typography yang buruk (font sulit dibaca, ukuran terlalu kecil, baris terlalu rapat) bisa merusak pengalaman pengguna sebaik apapun warna dan layout-nya. Riset UX konsisten menunjukkan: pengguna meninggalkan halaman dalam hitungan detik kalau teksnya terasa melelahkan dibaca.

## `font-family`: Web-Safe Fonts vs Google Fonts

```css
body {
  font-family: Arial, Helvetica, sans-serif;
}
```

Perhatikan **beberapa nama dipisah koma** — ini disebut **font stack**. Browser mencoba font pertama (`Arial`), kalau tidak ada di komputer pengguna coba yang kedua (`Helvetica`), dst, sampai fallback terakhir berupa kategori umum (`sans-serif`, `serif`, atau `monospace`) yang PASTI tersedia di semua sistem operasi.

| Kategori | Ciri | Contoh Font | Kesan |
|----------|------|--------------|-------|
| **Sans-serif** | Tanpa "kaki" di ujung huruf | Arial, Helvetica, Segoe UI | Modern, bersih, mudah dibaca di layar |
| **Serif** | Ada "kaki" kecil di ujung huruf | Times New Roman, Georgia | Klasik, formal, cocok untuk teks panjang cetak |
| **Monospace** | Semua karakter lebar sama | Courier New, Consolas | Kode program, tabel data presisi |

**Web-safe fonts** (Arial, Georgia, Times New Roman, dst) adalah font yang HAMPIR PASTI sudah terpasang di semua komputer/HP — aman dipakai tanpa perlu di-load dari internet. Tapi pilihannya terbatas dan terkesan "generik".

**Google Fonts** ([fonts.google.com](https://fonts.google.com)) menyediakan ribuan font gratis yang bisa dimuat lewat internet:

```html
<!-- Di <head>, sebelum <link> ke style.css sendiri -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
```

```css
body {
  font-family: 'Poppins', Arial, sans-serif;  /* Poppins dulu, Arial kalau gagal load, sans-serif kalau keduanya gagal */
}
```

**Coba sekarang:** buka [fonts.google.com](https://fonts.google.com), cari font yang cocok dengan tema usaha kalian (misal font tegas untuk barbershop, font playful untuk toko kue), klik **Get font** → **Get embed code**, salin tag `<link>` dan rule `font-family`-nya.

## `font-size`: Unit yang Perlu Dipahami

```css
h1 { font-size: 32px; }    /* px: ukuran tetap dalam pixel */
p  { font-size: 1rem; }    /* rem: relatif terhadap font-size root (html), default 16px */
small { font-size: 0.875em; } /* em: relatif terhadap font-size elemen INDUK-nya */
```

| Unit | Relatif Terhadap | Rekomendasi |
|------|---------------------|----------------|
| `px` | Tetap, tidak relatif apapun | OK untuk border, kadang padding — kurang ideal untuk font (tidak scale dengan preferensi ukuran teks browser pengguna) |
| `rem` | Font-size elemen `<html>` (root), default `16px` | **Direkomendasikan untuk font-size** — konsisten, mudah dihitung, hormat pada preferensi aksesibilitas pengguna |
| `em` | Font-size elemen INDUK langsung | Bisa "menumpuk" tidak terduga kalau nested dalam-dalam (elemen dalam elemen dalam elemen) |
| `%` | Sama seperti `em` untuk font-size | Jarang dipakai langsung, `rem` lebih umum |

> 💡 Untuk semester ini, cukup ingat aturan sederhana: **pakai `rem` untuk `font-size`**, `px` boleh untuk hal lain (border, kadang padding kecil). `1rem` = `16px` (default), `1.5rem` = `24px`, `2rem` = `32px`, dst.

## Skala Ukuran Heading yang Enak Dilihat

```css
h1 { font-size: 2.5rem; }   /* 40px */
h2 { font-size: 2rem; }     /* 32px */
h3 { font-size: 1.5rem; }   /* 24px */
p  { font-size: 1rem; }     /* 16px */
small { font-size: 0.875rem; } /* 14px */
```

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<div style="font-size:2.5rem;">Ini h1 (2.5rem)</div>
<div style="font-size:2rem;">Ini h2 (2rem)</div>
<div style="font-size:1.5rem;">Ini h3 (1.5rem)</div>
<div style="font-size:1rem;">Ini p (1rem, ukuran normal)</div>
<div style="font-size:0.875rem;">Ini small (0.875rem)</div>
</div>

Perhatikan skala ini tidak asal — tiap level heading punya lompatan ukuran yang cukup terasa (bukan cuma beda 1-2px) supaya HIERARKI VISUAL jelas terlihat sekilas, bahkan sebelum membaca isinya. Ini yang disebut **visual hierarchy** — judul kelas W03 minggu ini persis tentang ini: memakai ukuran, warna, dan jarak untuk membimbing mata pembaca ke mana harus melihat duluan.

## `font-weight`, `line-height`, `letter-spacing`

```css
h1 {
  font-weight: 700;    /* tebal — skala 100 (tertipis) sampai 900 (tertebal), 400 = normal, 700 = bold */
  letter-spacing: -0.02em;  /* sedikit lebih rapat, umum untuk heading besar */
}

p {
  font-weight: 400;
  line-height: 1.6;    /* jarak antar baris — TANPA satuan, artinya 1.6x dari font-size */
}
```

`line-height` adalah salah satu property yang paling berpengaruh ke keterbacaan tapi paling sering diabaikan pemula. **Coba bandingkan:**

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<p style="line-height:1;">Line-height 1 (terlalu rapat): Kedai Kopi Nusantara menyajikan kopi asli Nusantara dengan racikan modern sejak tahun 2020, berlokasi di jantung kota Ketapang. Kami percaya secangkir kopi yang baik dimulai dari biji kopi pilihan.</p>
<p style="line-height:1.6;">Line-height 1.6 (nyaman dibaca): Kedai Kopi Nusantara menyajikan kopi asli Nusantara dengan racikan modern sejak tahun 2020, berlokasi di jantung kota Ketapang. Kami percaya secangkir kopi yang baik dimulai dari biji kopi pilihan.</p>
</div>

**Rekomendasi umum:** `line-height: 1.5` sampai `1.7` untuk paragraf teks panjang, `line-height: 1.1` sampai `1.3` untuk heading besar (heading tidak butuh jarak baris selonggar paragraf).

## `text-align`, `text-transform`, `text-decoration`

```css
.judul-tengah { text-align: center; }
.label-kecil { text-transform: uppercase; letter-spacing: 0.05em; }  /* SEMUA HURUF BESAR */
.link-bersih { text-decoration: none; }  /* hilangkan garis bawah default <a> */
```

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<p style="text-align:center;">Teks rata tengah</p>
<p style="text-transform:uppercase;letter-spacing:0.05em;">label kecil jadi huruf besar</p>
<a href="#" style="text-decoration:none;">Link tanpa garis bawah</a>
</div>

## Latihan Cepat (Project Personal)

**Coba sekarang** di `assets/css/blog.css`:
```css
body {
  font-family: 'Poppins', Arial, sans-serif;
}

h1 { font-size: 2.5rem; font-weight: 700; }
h2 { font-size: 1.75rem; font-weight: 600; }
p { font-size: 1rem; line-height: 1.6; }
```

## Terapkan ke Project Kamu

**Coba sekarang** rancang skala typography lengkap untuk project UMKM kalian di `assets/css/style.css` (pilih font dari Google Fonts sesuai tema usaha kalian dulu):
```css
body {
  font-family: 'Nama-Font-Pilihan', Arial, sans-serif;
  line-height: 1.6;
}

h1 { font-size: 2.5rem; font-weight: 700; line-height: 1.2; }
h2 { font-size: 2rem; font-weight: 600; line-height: 1.2; }
h3 { font-size: 1.5rem; font-weight: 600; }
p { font-size: 1rem; }
```

### 🧩 Cek Pemahaman

**1. Kenapa `font-family` biasanya ditulis sebagai daftar beberapa nama dipisah koma (font stack)?**
- a) Supaya loading lebih cepat
- b) Browser mencoba font pertama, kalau tidak tersedia di komputer pengguna, coba yang berikutnya sampai fallback terakhir
- c) Supaya CSS terlihat lebih rapi
- d) Wajib minimal 3 font per rule

**2. Unit yang direkomendasikan untuk `font-size` supaya konsisten dan menghormati preferensi aksesibilitas pengguna adalah...**
- a) `px`
- b) `rem`
- c) `vh`
- d) `pt`

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — font stack memberi fallback berjenjang: kalau font pilihan utama tidak terpasang di komputer pengguna, browser otomatis coba font berikutnya dalam daftar.
2. **b) `rem`** — relatif terhadap font-size root (`html`), konsisten dihitung, dan ikut menyesuaikan kalau pengguna mengubah ukuran font default browser mereka (penting untuk aksesibilitas).

</details>

> 🎯 **Milestone 6:** Project UMKM kalian punya skala typography yang jelas (heading berjenjang, `line-height` nyaman dibaca) dengan font yang mencerminkan karakter usaha kalian.

---

## ➡️ Lanjut ke Bagian 7

Sekarang kita pelajari satu fitur CSS modern yang akan menghemat BANYAK waktu kalian sepanjang semester: CSS Variables.

**[Lanjut ke Bagian 7: CSS Variables (Custom Properties) →](view.html?file=materi/week-03/materi-7.md)**

[← Kembali ke Bagian 5](view.html?file=materi/week-03/materi-5.md) | [Daftar Isi](view.html?file=materi/week-03/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 3, Bagian 6/11</i></p>
