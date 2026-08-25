# PPT SLIDES: WEEK 02 - HTML FUNDAMENTALS
**Mata Kuliah:** IFK1317 - Desain dan Pemrograman Web 1  
**Program Studi:** Teknologi Informasi | Politeknik Negeri Ketapang (POLITAP)  
**Durasi:** 300 Menit (1 Pertemuan)

---

## SLIDE 1: COVER
# HTML FUNDAMENTALS
## Pertemuan 2: Membangun Fondasi Web dengan HTML5

**Politeknik Negeri Ketapang (POLITAP)**  
*Teknologi Informasi | Semester 1 | IFK1317 - Desain dan Pemrograman Web 1*

---

## SLIDE 2: RECAP PERTEMUAN 1
**Apa yang sudah kita pelajari minggu lalu?**
- ✅ Internet vs Web & Evolusi Web 1.0 → 3.0
- ✅ Website statis vs dinamis vs interaktif
- ✅ Arsitektur Client-Server & HTTP Protocol
- ✅ XAMPP terinstal, Apache berjalan, VS Code siap
- ✅ Proyek semester sudah diperkenalkan

**Hari ini: Kita mulai menulis kode!**

---

## SLIDE 3: AGENDA HARI INI
1. **HTML5 & Struktur Dokumen**
2. **Head Section:** title, meta, favicon
3. **Elemen Konten Dasar:** Heading, Paragraph, Line Break
4. **List:** Ordered, Unordered, Description
5. **Gambar:** src, alt, relative path
6. **Tabel:** table, tr, th, td, rowspan, colspan
7. **Hyperlink:** Internal, Eksternal, Email, Anchor
8. **Navigasi & Struktur Folder Multi-Halaman**

---

## SLIDE 4: HTML BUKAN BAHASA PEMROGRAMAN
| Bahasa Markup (HTML) | Bahasa Pemrograman (PHP/JS) |
|:---|:---|
| Mendefinisikan STRUKTUR | Mengeksekusi LOGIKA |
| Tidak punya if-else, loop, fungsi | Punya if-else, loop, fungsi |
| Memberi label konten | Memproses data & input |
| Contoh: `<h1>Judul</h1>` | Contoh: `if (umur > 17) { ... }` |

**HTML = Kerangka Rumah. PHP/JS = Listrik & Pipa Air.**

---

## SLIDE 5: STRUKTUR DASAR DOKUMEN HTML5
```html
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Judul Halaman</title>
</head>
<body>
  <!-- Semua konten yang terlihat di sini -->
</body>
</html>
```

**WAJIB ADA di setiap file HTML!**

---

## SLIDE 6: BAGIAN `<head>`
| Elemen | Fungsi |
|--------|--------|
| `<title>` | Judul di tab browser & hasil Google |
| `<meta charset="UTF-8">` | Dukungan karakter Indonesia/Emoji |
| `<meta name="viewport">` | Tampilan responsif di HP |
| `<meta name="description">` | Deskripsi untuk SEO Google |
| `<link rel="icon">` | Ikon tab browser (favicon) |

---

## SLIDE 7: HEADING — HIERARKI STRUKTUR
```html
<h1>Judul Utama (Satu per halaman!)</h1>
  <h2>Sub-Bab</h2>
    <h3>Sub dari Sub-Bab</h3>
      <h4>Dan seterusnya...</h4>
```

**Aturan Emas:**
- 1 halaman = 1 `<h1>` saja
- Jangan lompat: h1 → h2 → h3 (bukan h1 → h4)
- Heading untuk STRUKTUR, bukan STYLING!

---

## SLIDE 8: LIST — TIGA JENIS DAFTAR
### `<ul>` - Unordered (Bullet)
```html
<ul>
  <li>Item 1</li>
  <li>Item 2</li>
</ul>
```

### `<ol>` - Ordered (Angka)
```html
<ol>
  <li>Langkah 1</li>
  <li>Langkah 2</li>
</ol>
```

### `<dl>` - Definition (Istilah + Definisi)
```html
<dl>
  <dt>HTML</dt>
  <dd>Bahasa markup...</dd>
</dl>
```

---

## SLIDE 9: GAMBAR (`<img>`)
```html
<img src="images/foto.jpg" alt="Deskripsi" width="300">
```

| Atribut | Wajib? | Fungsi |
|---------|--------|--------|
| `src` | ✅ WAJIB | Path file gambar |
| `alt` | ✅ WAJIB | Teks alternatif (aksesibilitas) |
| `width` | ❌ Opsional | Lebar gambar (px) |
| `height` | ❌ Opsional | Tinggi gambar (px) |

**Gunakan RELATIVE PATH, bukan absolute path!**
✅ `src="images/foto.jpg"` 
❌ `src="C:\Users\...\foto.jpg"`

---

## SLIDE 10: TABEL — UNTUK DATA, BUKAN LAYOUT!
```html
<table>
  <thead>
    <tr>
      <th>No</th>
      <th>Nama</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>1</td>
      <td>Budi</td>
    </tr>
  </tbody>
</table>
```

**Ingat:** Tabel untuk data spreadsheet, bukan untuk mengatur tata letak halaman!

---

## SLIDE 11: ROWSPAN & COLSPAN
```html
<!-- Gabung 2 kolom -->
<th colspan="2">Judul Tabel</th>

<!-- Gabung 2 baris -->
<td rowspan="2">Teknologi Informasi</td>
```

**Analogi:** Mirip merge cell di Microsoft Excel.

---

## SLIDE 12: HYPERLINK (`<a>`)
```html
<!-- Internal -->
<a href="profil.html">Profil Saya</a>

<!-- Eksternal (buka tab baru) -->
<a href="https://google.com" target="_blank">Google</a>

<!-- Email -->
<a href="mailto:budi@poltekta.ac.id">Kirim Email</a>

<!-- Anchor dalam halaman -->
<a href="#section-bawah">Lompat ke bawah</a>
```

**`target="_blank"`** = Buka di tab baru (jangan lupa untuk link eksternal!)

---

## SLIDE 13: STRUKTUR FOLDER PROYEK
```
C:\xampp\htdocs\dpw\minggu-02\
│
├── index.html          (Beranda - WAJIB)
├── profil.html         (Profil)
├── pendidikan.html     (Pendidikan)
├── keterampilan.html   (Keterampilan)
├── kontak.html         (Kontak)
├── proyek.html         (Tantangan)
└── images\
    └── foto-profil.jpg
```

**Aturan Penamaan:** Huruf kecil, tanda hubung, tanpa spasi!

---

## SLIDE 14: LIVE CODING DEMONSTRASI
**Yang akan didemokan:**
1. Membuat struktur folder `minggu-02` di htdocs
2. Membuat file `index.html` dari 0 (ketik manual!)
3. Menambahkan heading, paragraf, list
4. Membuat navigasi antar halaman
5. Menambahkan gambar via relative path
6. Membuat tabel data diri
7. Menguji di `http://localhost/dpw/minggu-02/`

*(Tutup laptop, perhatikan layar!)*

---

## SLIDE 15: KESALAHAN YANG SERING TERJADI
| Kesalahan | Akibat | Solusi |
|-----------|--------|--------|
| `<h1>...<h6>` loncat | Struktur tidak jelas | Urutkan h1→h2→h3 |
| Path gambar absolute | Gambar tidak muncul di HP | Gunakan relative path |
| Nama file pakai spasi | Link 404 | Gunakan tanda hubung |
| Lupa `<meta charset>` | Karakter Indonesia rusak | Tambahkan di head |
| Akses `file:///` | PHP tidak jalan | Gunakan `http://localhost/` |

---

## SLIDE 16: MINI CHALLENGE
**Buat halaman `proyek.html` dalam 10 menit!**

Harus berisi:
- ✅ Navigasi lengkap (sama dengan halaman lain)
- ✅ Tabel dengan `colspan` judul
- ✅ 4 kolom: No, Nama Proyek, Teknologi, Status
- ✅ Minimal 3 baris data proyek

**Hadiah:** + nilai partisipasi untuk 3 tercepat!

---

## SLIDE 17: TUGAS MANDIRI
**Personal Profile Website**

Buat website personal 5+ halaman:
- `index.html` (Beranda)
- `profil.html` (Data diri + foto + tabel)
- `pendidikan.html` (Riwayat + list & tabel)
- `keterampilan.html` (Daftar skill + description list)
- `kontak.html` (Info kontak + link eksternal)

**Kumpulkan:** ZIP + Screenshot | Minggu depan (W03)

---

## SLIDE 18: PERSIAPAN MINGGU DEPAN (W03)
**Topik:** HTML Formatting & Semantic Content

**Yang harus disiapkan:**
1. ✅ Tugas minggu ini selesai (5 halaman)
2. Baca semantic HTML di MDN Web Docs
3. Kunjungi 3 website, identifikasi: header, nav, main, section, footer
4. Pikirkan sitemap proyek semester kamu!

---

## SLIDE 19: Q&A
# ADA PERTANYAAN?

*"HTML adalah bahasa pertama yang dipelajari, dan yang terakhir dilupakan dalam perjalanan menjadi web developer."*

**Ingat:** Minggu depan kita mulai CSS! Website kalian akan mulai memiliki warna dan gaya!

---

## SLIDE 20: TERIMA KASIH
**Tim Dosen Teknologi Informasi**  
Politeknik Negeri Ketapang (POLITAP)  
*IFK1317 - Desain dan Pemrograman Web 1*
