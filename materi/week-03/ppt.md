# PPT SLIDES: WEEK 03 - HTML FORMATTING & SEMANTIC CONTENT
**Mata Kuliah:** IFK1317 - Desain dan Pemrograman Web 1  
**Program Studi:** Teknologi Informasi | Politeknik Negeri Ketapang (POLITAP)  
**Durasi:** 300 Menit (1 Pertemuan)

---

## SLIDE 1: COVER
# HTML FORMATTING & SEMANTIC CONTENT
## Pertemuan 3: Struktur Bermakna & Perencanaan Proyek

**Politeknik Negeri Ketapang (POLITAP)**  
*Teknologi Informasi | Semester 1 | IFK1317 - Desain dan Pemrograman Web 1*

---

## SLIDE 2: RECAP MINGGU 02
**Apa yang sudah kita capai?**
- ✅ HTML5 document structure
- ✅ Heading, Paragraph, List, Image, Table, Hyperlink
- ✅ Website 5 halaman dengan navigasi
- ✅ Folder project rapi di htdocs

**Minggu ini kita tingkatkan kualitas kode!**

---

## SLIDE 3: AGENDA HARI INI
1. **Elemen Formatting:** Bold vs Strong, Italic vs Emphasis
2. **Elemen Kutipan:** Blockquote, Quote, Cite, Abbreviation
3. **Semantic HTML:** Header, Nav, Main, Section, Article, Aside, Footer
4. **HTML Best Practices:** Indentasi, Validasi, Komentar
5. **Perencanaan Proyek:** Sitemap & Page Hierarchy

---

## SLIDE 4: VISUAL VS SEMANTIK
| Tag | Makna | Screen Reader | SEO |
|-----|-------|---------------|-----|
| `<b>` | Bold (tebal visual) | Sama saja | Tidak berdampak |
| `<strong>` | Penting (semantik) | Nada lebih tegas | Positif |
| `<i>` | Italic (miring visual) | Sama saja | Tidak berdampak |
| `<em>` | Ditekankan (semantik) | Nada penekanan | Positif |

**Aturan:** Gunakan `<strong>` dan `<em>` untuk makna.  
Gunakan `<b>` dan `<i>` hanya saat tidak ada makna (sparingly).

---

## SLIDE 5: FORMATTING LAINNYA
| Elemen | Fungsi | Contoh Visual |
|--------|--------|---------------|
| `<mark>` | Highlight / sorotan | <mark>Kuning</mark> |
| `<del>` | Coret (dihapus) | <del>Harga lama</del> |
| `<ins>` | Garis bawah (disisipkan) | <ins>Harga baru</ins> |
| `<sub>` | Subscript | H<sub>2</sub>O |
| `<sup>` | Superscript | x<sup>2</sup> |
| `<small>` | Teks kecil (disclaimer) | <small>© 2026</small> |

---

## SLIDE 6: ELEMEN KUTIPAN
```html
<blockquote cite="sumber-url">
  Kutipan panjang dari tokoh terkenal.
  <br>— Nama Tokoh
</blockquote>

<p>Dia berkata, <q>Kutipan singkat</q> dalam paragraf.</p>

<p>Sumber: <cite>Judul Buku / Karya</cite></p>

<p>Mata kuliah <abbr title="Desain dan Pemrograman Web 1">DPW 1</abbr></p>
```

---

## SLIDE 7: SEMANTIC HTML — PETA STRUKTUR
```
┌─────────────────────────────────────┐
│         <header>                    │
│   Logo | Judul Website              │
│  ┌───────────────────────────────┐  │
│  │        <nav>                  │  │
│  │  Beranda | Profil | Kontak   │  │
│  └───────────────────────────────┘  │
├──────────────────┬──────────────────┤
│    <main>        │    <aside>       │
│                  │                  │
│  <section>       │  Sidebar:       │
│    Tentang Kami  │  - Link          │
│  </section>      │  - Iklan         │
│                  │  - Pengumuman    │
│  <section>       │                  │
│    Program Studi │                  │
│  </section>      │                  │
│                  │                  │
│  <article>       │                  │
│    Berita Hari Ini│                 │
│  </article>      │                  │
│                  │                  │
├──────────────────┴──────────────────┤
│          <footer>                   │
│  Alamat | © 2026 | Kontak          │
└─────────────────────────────────────┘
```

---

## SLIDE 8: ELEMEN SEMANTIK UTAMA
| Elemen | Peran | Aturan |
|--------|-------|--------|
| `<header>` | Bagian atas halaman | Boleh lebih dari 1 |
| `<nav>` | Navigasi utama | 1-2 per halaman |
| `<main>` | Konten utama | **WAJIB 1 saja!** |
| `<section>` | Bagian tematik | Harus punya heading |
| `<article>` | Konten mandiri | Bisa di-RSS |
| `<aside>` | Pelengkap/samping | Opsional |
| `<footer>` | Bagian akhir | Boleh lebih dari 1 |

---

## SLIDE 9: SECTION VS ARTICLE
**`<section>`** — Bagian tematik, tidak bisa berdiri sendiri
```html
<section>
  <h2>Program Studi</h2>
  <p>Daftar program studi...</p>
</section>
```

**`<article>`** — Konten mandiri, bisa dipisah
```html
<article>
  <h3>Berita: Poltekta Juara 2 Robotika</h3>
  <p>Isi berita lengkap...</p>
</article>
```

Aturan praktis: Apakah bisa dikirim via email dan masih bermakna?  
**Ya** → `<article>` | **Tidak** → `<section>`

---

## SLIDE 10: YANG SALAH & YANG BENAR
**HINDARI** — Semua `<div>`:
```html
<div id="header">...</div>
<div id="content">...</div>
<div id="sidebar">...</div>
<div id="footer">...</div>
```

**GUNAKAN** — Semantic HTML:
```html
<header>...</header>
<main>
  <section>...</section>
</main>
<aside>...</aside>
<footer>...</footer>
```

---

## SLIDE 11: BEST PRACTICE
| Praktik Baik | Penjelasan |
|-------------|------------|
| Indentasi konsisten | 2 spasi atau 4 spasi, pilih dan patuhi |
| Satu `<main>` per halaman | Standar aksesibilitas WCAG |
| Setiap `<section>` ada heading | Jika tidak ada heading → mungkin itu `<div>` |
| Validasi HTML | validator.w3.org — zero error target! |
| Nama file lowercase | `profil-saya.html` bukan `Profil Saya.html` |
| Komentar bermakna | Jelaskan BAGIAN, bukan baris kode |

---

## SLIDE 12: PERENCANAAN PROYEK
**Sebelum coding -> Buat Sitemap dulu!**

```
                    BERANDA
                       │
        ┌──────────────┼──────────────┐
        │              │              │
     PROFIL         PRODUK         KONTAK
        │              │
  ┌─────┴─────┐  ┌─────┴─────┐
  │PENDIDIKAN │  │ DETAIL    │
  │           │  │ PRODUK    │
  └───────────┘  └───────────┘
```

**Page Hierarchy:** Struktur konten dalam setiap halaman
**Content Planning:** Konten apa yang dibutuhkan per halaman

---

## SLIDE 13: DEMO — REFAKTOR NON-SEMANTIC → SEMANTIC
1. Tampilkan kode lama: semua pakai `<div>`
2. Ganti `<div id="header">` → `<header>`
3. Ganti `<div id="nav">` → `<nav>`
4. Ganti `<div id="content">` → `<main>`
5. Ganti `<div class="section">` → `<section>`
6. Ganti `<div id="footer">` → `<footer>`
7. Validasi di W3C Validator → target Zero Error!

---

## SLIDE 14: MINI CHALLENGE
**Buat halaman artikel berita semantik (20 menit)!**

Harus berisi:
- `<header>` + `<nav>`
- `<main>` → 1 `<article>` utama
- Di dalam `<article>`: heading, paragraf, `<strong>`, `<mark>`, `<abbr>`, `<blockquote>`
- `<aside>` dengan daftar berita terkait
- `<footer>`

**Wajib:** Lolos W3C Validator tanpa error!

---

## SLIDE 15: TUGAS MANDIRI
### Website Planning & Semantic HTML
1. Buat sitemap proyek semester
2. Buat page hierarchy minimal 3 halaman
3. Refaktor halaman index.html ke semantic HTML
4. Validasi di W3C → Zero Error

**Kumpulkan:** Sitemap + HTML + Screenshot validasi + ZIP

---

## SLIDE 16: PERSIAPAN MINGGU DEPAN (W04)
**Topik:** CSS Fundamentals 🎨

**Mulai minggu depan website kalian akan:**
- Memiliki warna (named, HEX, RGB, RGBA)
- Memiliki font yang beragam (typography)
- Memiliki margin, padding, border (box model)
- Menggunakan CSS selectors (element, class, ID)

**Yang harus disiapkan:**
- ✅ Selesaikan tugas W03
- Baca CSS Tutorial di W3Schools
- Pilih tema warna untuk proyek semester!

---

## SLIDE 17: Q&A
# ADA PERTANYAAN?

*"Struktur yang baik adalah fondasi website yang hebat. Semantic HTML bukan hanya untuk mesin — tapi untuk manusia yang akan membaca kode kita."*

**Ingat:** Minggu depan kita mulai **CSS** — website kalian akan mulai cantik!

---

## SLIDE 18: TERIMA KASIH
**Tim Dosen Teknologi Informasi**  
Politeknik Negeri Ketapang (POLITAP)  
*IFK1317 - Desain dan Pemrograman Web 1*
