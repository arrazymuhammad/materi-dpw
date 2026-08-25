# PPT SLIDES: WEEK 05 - RESPONSIVE WEB DESIGN WITH TAILWIND CSS
**Mata Kuliah:** IFK1317 - Desain dan Pemrograman Web 1  
**Program Studi:** Teknologi Informasi | Politeknik Negeri Ketapang (POLITAP)  
**Durasi:** 300 Menit (1 Pertemuan)

---

## SLIDE 1: COVER
# RESPONSIVE WEB DESIGN WITH TAILWIND CSS
## Pertemuan 5: Utility-First & Mobile-First Design

**Politeknik Negeri Ketapang (POLITAP)**  
*Teknologi Informasi | Semester 1 | IFK1317 - Desain dan Pemrograman Web 1*

---

## SLIDE 2: RECAP W04
- ✅ CSS: Selectors, Typography, Colors, Box Model
- ✅ External CSS (`style.css`) untuk semua halaman
- ✅ Tabel styled, gambar profil bulat

**Masalah:** CSS tradisional lambat, file membengkak, tidak responsif

---

## SLIDE 3: AGENDA
1. **Utility-First CSS:** Filosofi Tailwind
2. **Instalasi Tailwind via CDN**
3. **Utility Classes:** Colors, Spacing, Typography, Border
4. **Mobile-First Design & Responsive Breakpoints**
5. **Flexbox via Tailwind:** flex, justify, items
6. **Grid via Tailwind:** grid-cols, gap
7. **Responsive Navbar** — studi kasus komponen
8. **Live Coding & Praktikum**

---

## SLIDE 4: TAILWIND VS TRADISIONAL CSS
**CSS Tradisional:**
```html
<div class="card">...</div>
```
```css
.card { background: white; padding: 20px;
        border-radius: 8px; box-shadow: ...; }
```

**Tailwind CSS:**
```html
<div class="bg-white p-5 rounded-lg shadow-md">
  ...
</div>
```

✅ Langsung di HTML — tidak ganti file!
✅ Tidak perlu memikirkan nama kelas!

---

## SLIDE 5: CARA PASANG TAILWIND CDN
Cukup tambahkan 1 baris di `<head>`:
```html
<script src="https://cdn.tailwindcss.com">
</script>
```

**Pro:**
- ✅ 0 instalasi, langsung jalan
- ✅ Semua fitur Tailwind tersedia
- ✅ Cocok untuk belajar & prototyping

**Catatan:** Untuk production → pakai NPM (PostCSS)

---

## SLIDE 6: UTILITY CLASS — SPACING
| Kelas | CSS (px) |
|-------|----------|
| `p-4` | padding: 16px |
| `px-6` | padding-left/right: 24px |
| `py-2` | padding-top/bottom: 8px |
| `m-4` | margin: 16px |
| `mb-6` | margin-bottom: 24px |
| `mx-auto` | margin-left/right: auto (center!) |

**Skala:** 1 = 4px, 2 = 8px, 4 = 16px, 6 = 24px, 8 = 32px

---

## SLIDE 7: UTILITY CLASS — COLORS
| Jenis | Contoh |
|-------|--------|
| Teks | `text-blue-600`, `text-gray-800` |
| Background | `bg-white`, `bg-slate-100` |
| Border | `border-gray-300`, `border-blue-500` |
| Hover | `hover:bg-blue-700` |
| Transparan | `bg-black/50` (alpha 50%) |

**Skala:** 50 (paling terang) → 900 (paling gelap)

---

## SLIDE 8: TYPOGRAPHY — TAILWIND
| Kelas | Ukuran |
|-------|--------|
| `text-xs` | 12px |
| `text-sm` | 14px |
| `text-base` | 16px |
| `text-lg` | 18px |
| `text-xl` | 20px |
| `text-2xl` | 24px |
| `text-4xl` | 36px |

**Bobot:** `font-light`, `font-normal`, `font-medium`, `font-semibold`, `font-bold`, `font-extrabold`

**Perataan:** `text-left`, `text-center`, `text-right`, `text-justify`

---

## SLIDE 9: BORDER & SHADOW
**Border Radius:**
- `rounded` (4px), `rounded-md` (6px), `rounded-lg` (8px), `rounded-xl` (12px), `rounded-full` (lingkaran!)

**Box Shadow:**
- `shadow-sm`, `shadow`, `shadow-md`, `shadow-lg`, `shadow-xl`

**Border Width:**
- `border` (1px), `border-2`, `border-4`

---

## SLIDE 10: MOBILE-FIRST BREAKPOINTS
| Prefix | Min Width | Target |
|--------|-----------|--------|
| *(none)* | 0px | **HP (default)** |
| `sm:` | 640px | Tablet kecil |
| `md:` | 768px | Tablet/iPad |
| `lg:` | 1024px | Laptop |
| `xl:` | 1280px | Desktop |

```html
<!-- Default HP: 1 kolom. Laptop: 3 kolom -->
<div class="grid grid-cols-1 lg:grid-cols-3">
```

---

## SLIDE 11: FLEXBOX VIA TAILWIND
```html
<div class="flex flex-col md:flex-row
            justify-between items-center gap-4">
  <div>Item 1</div>
  <div>Item 2</div>
  <div>Item 3</div>
</div>
```

| Kelas | Fungsi |
|-------|--------|
| `flex` | Aktifkan flexbox |
| `flex-col` | Vertikal (default: row) |
| `justify-between` | Spasi merata horizontal |
| `items-center` | Tengah vertikal |
| `gap-4` | Jarak antar item |

---

## SLIDE 12: GRID VIA TAILWIND
```html
<div class="grid grid-cols-1
            md:grid-cols-2
            lg:grid-cols-3 gap-6">
  <div class="bg-white p-6 rounded-xl shadow">
    Kartu 1
  </div>
  <div class="bg-white p-6 rounded-xl shadow">
    Kartu 2
  </div>
  <div class="bg-white p-6 rounded-xl shadow">
    Kartu 3
  </div>
</div>
```

**Polanya:** `grid grid-cols-{n}` + responsive prefix

---

## SLIDE 13: DEMO — NAVBAR RESPONSIF
```html
<header class="bg-slate-900 text-white">
  <div class="max-w-6xl mx-auto px-4 py-4
              flex flex-col md:flex-row
              justify-between items-center gap-4">
    <div class="flex items-center gap-3">
      <span>🎓</span>
      <span class="text-xl font-bold text-amber-400">POLITAP</span>
    </div>
    <nav class="flex flex-wrap gap-2">
      <a href="#" class="px-3 py-2 rounded hover:bg-slate-700">Beranda</a>
      <a href="#" class="px-3 py-2 rounded hover:bg-slate-700">Profil</a>
      <a href="#" class="px-3 py-2 rounded hover:bg-slate-700">Kontak</a>
    </nav>
  </div>
</header>
```

---

## SLIDE 14: KARTU HERO SECTION
```html
<section class="bg-gradient-to-r from-slate-900
                to-blue-900 text-white py-20 text-center">
  <div class="max-w-4xl mx-auto">
    <h1 class="text-3xl sm:text-5xl font-extrabold">
      Sistem Informasi <span class="text-amber-400">POLITAP</span>
    </h1>
    <p class="text-slate-300 mt-4 mb-8">
      Platform digital untuk mahasiswa dan dosen.
    </p>
    <div class="flex flex-col sm:flex-row
                justify-center gap-4">
      <a href="#" class="bg-amber-500 text-black
             font-bold py-3 px-8 rounded-lg
             hover:bg-amber-600 transition">
        Mulai
      </a>
      <a href="#" class="border-2 border-white
             py-3 px-8 rounded-lg
             hover:bg-white hover:text-black transition">
        Pelajari
      </a>
    </div>
  </div>
</section>
```

---

## SLIDE 15: MINI CHALLENGE
**Buat Kartu Testimoni dalam 15 menit!**
- `max-w-md mx-auto bg-white rounded-2xl shadow-xl p-6`
- Flexbox foto + nama + jurusan
- Teks testimoni miring
- 5 bintang kuning di kanan bawah

---

## SLIDE 16: TUGAS MANDIRI
### Transformasi Proyek ke Tailwind CSS
1. Hapus `style.css` dari semua halaman
2. Pasang Tailwind CDN di semua halaman
3. Refaktor header + nav → Tailwind
4. Gunakan Grid untuk kartu konten
5. Semua halaman responsif di HP & laptop

**Kumpulkan:** ZIP + Screenshot Mobile & Desktop

---

## SLIDE 17: PERSIAPAN W06
**Topik:** User Interface (UI) Development

- Komponen reusabel: card, button, modal, badge
- Dashboard layout
- UI consistency & design system
- Persiapan UTS (W08)

---

## SLIDE 18: Q&A
*"Tailwind bukan menggantikan CSS — Tailwind adalah cara baru menulis CSS yang lebih cepat, lebih konsisten, dan lebih efisien."*
