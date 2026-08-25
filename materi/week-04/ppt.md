# PPT SLIDES: WEEK 04 - CSS FUNDAMENTALS
**Mata Kuliah:** IFK1317 - Desain dan Pemrograman Web 1  
**Program Studi:** Teknologi Informasi | Politeknik Negeri Ketapang (POLITAP)  
**Durasi:** 300 Menit (1 Pertemuan)

---

## SLIDE 1: COVER
# CSS FUNDAMENTALS
## Pertemuan 4: Memberi Warna & Gaya pada Website

**Politeknik Negeri Ketapang (POLITAP)**  
*Teknologi Informasi | Semester 1 | IFK1317 - Desain dan Pemrograman Web 1*

---

## SLIDE 2: RECAP MINGGU 03
- ✅ Semantic HTML: header, nav, main, section, article, aside, footer
- ✅ Formatting: strong, em, mark, del, ins, sub, sup
- ✅ Sitemap & page hierarchy proyek semester

**Masalah:** Website masih mentah — hitam putih, tanpa gaya visual

**Hari ini kita kasih "cat" ke website! 🎨**

---

## SLIDE 3: AGENDA HARI INI
1. **Mengapa CSS harus dipisah dari HTML?**
2. **3 Cara CSS:** Inline, Internal, External
3. **CSS Syntax:** Selector, Property, Value
4. **5 Jenis Selector:** Element, Class, ID, Group, Universal
5. **Typography:** font-family, size, weight, line-height
6. **Colors:** Named, HEX, RGB, RGBA
7. **Box Model:** Content, Padding, Border, Margin
8. **Praktik Terbaik CSS**

---

## SLIDE 4: HTML vs CSS — PEMISAHAN TUGAS
| HTML | CSS |
|------|-----|
| Struktur | Tampilan |
| Kerangka rumah | Cat, furnitur, dekorasi |
| "Ini heading" | "Warna biru, ukuran 24px" |
| `<h1>Judul</h1>` | `h1 { color: blue; }` |

**Pisahkan!** HTML di `.html`, CSS di `.css`

---

## SLIDE 5: 3 CARA CSS
**Inline** (HINDARI):
```html
<h1 style="color: blue;">Judul</h1>
```

**Internal** (untuk halaman tunggal):
```html
<head>
  <style>h1 { color: blue; }</style>
</head>
```

**External** ✅ (STANDAR INDUSTRI):
```html
<link rel="stylesheet" href="style.css">
```
```css
/* style.css */
h1 { color: blue; }
```

---

## SLIDE 6: CSS SYNTAX
```
selector {
  property: value;
  property: value;
}

h1 {
  color: #1e3a5f;
  font-size: 28px;
  text-align: center;
}

.judul-utama {
  color: #1e3a5f;
}

#header {
  background-color: blue;
}
```

---

## SLIDE 7: 5 JENIS SELECTOR
| Selector | Contoh | Target |
|----------|--------|--------|
| **Element** | `h1 { }` | Semua tag `<h1>` |
| **Class** | `.teks { }` | Elemen dengan `class="teks"` |
| **ID** | `#header { }` | Elemen dengan `id="header"` |
| **Group** | `h1, h2 { }` | Semua h1 dan h2 |
| **Universal** | `* { }` | Semua elemen |

**Aturan emas:** Class untuk styling, ID untuk JavaScript

---

## SLIDE 8: TIPOGRAFI
```css
body {
  font-family: 'Segoe UI', Arial, sans-serif;
  font-size: 16px;
  font-weight: 400;
  line-height: 1.6;
  color: #333;
  text-align: left;
}

h1 { font-size: 28px; font-weight: 700; }
h2 { font-size: 22px; font-weight: 600; }
p  { font-size: 16px; line-height: 1.6; }
```

**Font Stack:** Fallback jika font pertama tidak tersedia

---

## SLIDE 9: WARNA
| Format | Contoh | Kapan Pakai |
|--------|--------|-------------|
| Named | `red`, `blue`, `white` | Warna dasar sederhana |
| HEX | `#1e3a5f`, `#f0c040` | ✅ Paling umum |
| RGB | `rgb(30, 58, 95)` | Alternatif HEX |
| RGBA | `rgba(0,0,0,0.5)` | ✅ Butuh transparansi |

**Alpha:** 0 = transparan, 1 = solid

---

## SLIDE 10: BOX MODEL
```
┌────────────────────────────────────┐
│        MARGIN (jarak luar)         │
│  ┌──────────────────────────────┐  │
│  │      BORDER (garis tepi)     │  │
│  │  ┌────────────────────────┐  │  │
│  │  │    PADDING (jarak dlm) │  │  │
│  │  │  ┌──────────────────┐  │  │  │
│  │  │  │    CONTENT        │  │  │  │
│  │  │  └──────────────────┘  │  │  │
│  │  └────────────────────────┘  │  │
│  └──────────────────────────────┘  │
└────────────────────────────────────┘
```

```css
.card {
  width: 300px;
  padding: 20px;
  border: 2px solid #333;
  margin: 15px auto;
}
```

---

## SLIDE 11: BOX-SIZING: BORDER-BOX
**Tanpa `border-box`:**
```
width: 300px + padding: 20px + border: 2px = 344px ❌
```

**Dengan `border-box`:**
```css
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}
```

```
width: 300px → padding & border **di dalam** 300px ✅
```

**WAJIB di setiap proyek!**

---

## SLIDE 12: DEMO — HIDUPKAN WEBSITE DENGAN CSS
**Langkah demi langkah:**
1. Buat `style.css` dengan reset + custom properties
2. Hubungkan ke HTML → `<link rel="stylesheet" href="style.css">`
3. Styling `header` → background biru, teks putih
4. Styling `nav` → hapus underline, tambah padding, hover effect
5. Styling tabel → zebra striping, border-collapse
6. Styling gambar → border-radius: 50%
7. Styling footer → background gelap, center

**Hasil: Website jadi profesional!**

---

## SLIDE 13: BEST PRACTICE CSS
| # | Praktik | Penjelasan |
|---|---------|------------|
| 1 | External CSS | File terpisah → mudah maintenance |
| 2 | CSS Reset | `box-sizing: border-box` di awal |
| 3 | Class selector | Untuk styling |
| 4 | `:root` variables | Warna konsisten, mudah diubah |
| 5 | Komentar per section | `/* HEADER */`, `/* TABLE */` |
| 6 | Jangan `!important` | Bikin selector lebih spesifik saja |
| 7 | Font stack | Minimal 2 fallback |

---

## SLIDE 14: MINI CHALLENGE
**Buat Kartu Proyek (Card Component) dalam 20 menit!**

Desain sebuah `<section class="kartu-proyek">`:
- Background putih, padding 25px, border-radius 12px
- Border 2px solid kuning emas
- Foto/gambar + heading + deskripsi
- Tombol `.btn-primary` dengan efek hover

---

## SLIDE 15: TUGAS MANDIRI
### Styling Personal Website
Terapkan CSS pada semua halaman HTML minggu lalu:

**Ketentuan:**
- ✅ External CSS (`style.css`)
- ✅ Minimal 15 selector berbeda
- ✅ Warna konsisten (3+ format: HEX/RGB/RGBA)
- ✅ Header, nav, footer sudah terstyle
- ✅ Tabel striped, gambar responsive
- ✅ Konsisten di seluruh halaman

**Kumpulkan:** ZIP + Screenshot

---

## SLIDE 16: PERSIAPAN MINGGU DEPAN (W05)
### Responsive Web Design with Tailwind CSS 📱

**Mulai minggu depan kita pakai TAILWIND CSS!**
- Utility-first framework
- Bangun layout responsif lebih cepat
- Mobile-first design
- Flexbox + Grid via utility classes

**Yang harus disiapkan:**
- ✅ Selesaikan tugas W04
- Baca: tailwindcss.com/docs
- Siapkan koneksi internet (Tailwind via CDN)

---

## SLIDE 17: Q&A
# ADA PERTANYAAN?

*"CSS adalah alat untuk mengubah website yang hanya berfungsi menjadi website yang indah. Tanpa CSS, web hanya seperti koran hitam putih."*

**Sampai jumpa minggu depan dengan Tailwind CSS!**

---

## SLIDE 18: TERIMA KASIH
**Tim Dosen Teknologi Informasi**  
Politeknik Negeri Ketapang (POLITAP)  
*IFK1317 - Desain dan Pemrograman Web 1*
