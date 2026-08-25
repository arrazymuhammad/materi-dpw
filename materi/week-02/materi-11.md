📍 **Bagian 11 dari 11** — Minggu 2: HTML5 Semantic Markup, Forms & Accessibility Basics
[← Bagian 10](view.html?file=materi/week-02/materi-10.md) | [Daftar Isi](view.html?file=materi/week-02/materi.md)

---

# PENUTUP MINGGU 2 (40 menit)

## Ringkasan

Hari ini kalian membangun fondasi HTML5 yang akan dipakai **sepanjang sisa semester**:

1. **Anatomi dokumen HTML5** — `DOCTYPE`, `lang`, `charset`, `viewport`, `title`, tiap baris punya alasan konkret
2. **Elemen semantik struktural** — `header`, `nav`, `main`, `section`, `article`, `aside`, `footer` menggantikan `<div>` generik
3. **Heading hierarchy** — satu `h1` per halaman, tidak loncat level
4. **List** — `ul`/`ol`/`dl` dipilih berdasarkan makna, bukan tampilan
5. **Navigasi antar halaman** — relative path, absolute URL, anchor link, `mailto:`/`tel:`
6. **Gambar** — `alt` text deskriptif wajib, `figure`+`figcaption` untuk caption
7. **Table semantik** — untuk data tabular, bukan layout; `caption`+`scope` wajib
8. **Form** — label terhubung `for`/`id`, jenis-jenis `input`, `fieldset`+`legend`, validasi bawaan browser (`required`, `pattern`, dst)
9. **Aksesibilitas** — keyboard navigation, skip link, ARIA secukupnya, audit menyeluruh

Project UMKM kalian sekarang punya 2 halaman (Beranda + Katalog) yang **benar-benar berisi**, bukan lagi skeleton kosong dari minggu lalu.

## Diskusi Kelas

Diskusikan dengan teman sebangku atau kelompok kecil (5-10 menit), lalu beberapa kelompok akan diminta sharing ke seluruh kelas:

1. Kenapa `<div>` untuk segala sesuatu ("divitis") dianggap praktik buruk, padahal secara visual hasilnya bisa terlihat sama persis dengan yang pakai elemen semantik?
2. Kalau kalian jadi pengguna screen reader, bagian mana dari website yang paling sering kalian temui rusak/membingungkan menurut pengalaman kalian sehari-hari memakai internet? (Refleksikan dari sisi pengguna biasa, bukan developer)
3. Apa bedanya `<section>` dan `<article>` — coba beri 1 contoh baru (di luar yang dibahas hari ini) untuk masing-masing.
4. Kenapa `placeholder` tidak boleh menggantikan `<label>`? Kapan terakhir kali kalian mengalami sendiri kebingungan karena sebuah form cuma mengandalkan placeholder?
5. Table dulu sering disalahgunakan untuk layout. Kalau sekarang layout adalah "urusan CSS", kira-kira kenapa dulu developer terpaksa memakai table untuk itu? (Petunjuk: pikirkan keterbatasan teknologi CSS di masa itu)
6. Proyek referensi dosen dan project kalian sama-sama tema usaha, tapi datanya beda. Menurut kalian, bagian struktur HTML mana yang **seharusnya** tetap mirip, dan bagian mana yang **wajar** berbeda?

## Kesalahan Umum Minggu Ini

1. **Divitis** — memakai `<div>` untuk semua struktur, mengabaikan elemen semantik yang sudah tersedia
2. **Lebih dari satu `<h1>` per halaman**, atau heading loncat level (h2 langsung ke h4)
3. **`alt` text kosong atau tidak deskriptif** pada gambar konten penting (`alt="gambar"`, `alt="image1.jpg"`)
4. **Label tidak terhubung** — `<label>` tanpa `for`, atau `for` yang tidak cocok dengan `id` manapun
5. **`placeholder` dipakai sebagai pengganti `label`**, bukan sebagai tambahan
6. **Table dipakai untuk layout**, bukan untuk data tabular sungguhan
7. **Lupa `type="button"` eksplisit** pada tombol yang bukan untuk submit — bisa jadi bug tersembunyi begitu form makin kompleks
8. **Nav tidak konsisten** antar halaman (link hilang, urutan beda)

## Best Practice

1. Selalu tanya "apa makna semantik elemen ini?" sebelum memilih tag, bukan "gimana caranya biar keliatan begini?"
2. Satu `<h1>` per halaman, pilih berdasarkan topik utama halaman itu
3. `alt` text ditulis seolah-olah menjelaskan gambar itu ke teman lewat telepon — spesifik, bukan generik
4. Selalu pasangkan `<label for="x">` dengan `<input id="x">`, tanpa terkecuali
5. Kelompokkan input terkait dengan `<fieldset>`+`<legend>`
6. Manfaatkan validasi bawaan browser (`required`, `pattern`, `type="email"`) sebelum berpikir soal validasi JavaScript
7. Uji navigasi keyboard-only secara rutin, bukan cuma andalkan mouse
8. Jalankan validator W3C sebagai kebiasaan, bukan cuma saat diminta
9. Jaga konsistensi nav di semua halaman — kalau perlu, catat daftar link nav di satu tempat sebagai acuan sebelum menyalinnya ke tiap halaman

## Mini Challenge (Opsional, Bonus Poin Keaktifan)

Buka salah satu website favorit kalian (bukan Wikipedia/berita besar, biar lebih menantang), buka DevTools, cari **satu** contoh penyalahgunaan elemen (misal `<div>` yang seharusnya `<button>`, atau heading yang loncat level). Screenshot dan jelaskan singkat di grup kelas kenapa itu bermasalah dan bagaimana seharusnya. Yang menemukan contoh paling menarik dapat bonus poin keaktifan.

## Quiz

### Pilihan Ganda (10 soal)

1. Elemen yang boleh muncul **hanya satu kali** per halaman adalah...
   a) `<section>` b) `<article>` c) `<main>` d) `<aside>`

2. Atribut yang WAJIB ada di setiap `<img>` untuk aksesibilitas adalah...
   a) `width` b) `alt` c) `title` d) `class`

3. `<label for="email">` akan terhubung dengan input yang punya...
   a) `name="email"` b) `id="email"` c) `class="email"` d) `type="email"`

4. Kapan `alt=""` (kosong) dianggap benar?
   a) Selalu, supaya lebih cepat b) Saat gambar murni dekoratif c) Saat gambar terlalu besar d) Tidak pernah boleh kosong

5. Perbedaan utama `<ul>` dan `<ol>` adalah...
   a) `<ul>` untuk teks, `<ol>` untuk gambar b) `<ol>` menandakan urutan penting, `<ul>` tidak c) `<ul>` lebih modern d) Tidak ada beda fungsional

6. Untuk mengelompokkan beberapa radio button terkait, elemen yang tepat adalah...
   a) `<group>` b) `<section>` c) `<fieldset>` + `<legend>` d) `<div class="group">`

7. Atribut HTML5 yang mencegah form ter-submit kalau field kosong adalah...
   a) `disabled` b) `readonly` c) `required` d) `hidden`

8. `<th scope="col">` dipakai untuk menandai...
   a) Judul kolom b) Judul baris c) Data biasa d) Caption table

9. Kenapa `target="_blank"` sebaiknya selalu disertai `rel="noopener noreferrer"`?
   a) Supaya link lebih cepat b) Alasan keamanan, mencegah halaman baru mengakses halaman asal c) Supaya SEO lebih baik d) Tidak ada alasan khusus

10. Skip link berguna untuk...
    a) Mempercantik tampilan b) Pengguna keyboard-only melompat langsung ke konten utama c) Meningkatkan kecepatan loading d) Validasi form

**Kunci:** 1-c, 2-b, 3-b, 4-b, 5-b, 6-c, 7-c, 8-a, 9-b, 10-b

### Benar/Salah (5 soal)

1. `<div>` boleh dipakai untuk segala sesuatu selama tampilannya sama persis dengan pakai elemen semantik. **(Salah)**
2. `placeholder` boleh menggantikan `<label>` sepenuhnya kalau teksnya sudah jelas. **(Salah)**
3. Table modern hanya boleh dipakai untuk data tabular sungguhan, bukan layout. **(Benar)**
4. Semua radio button dengan `name` yang sama akan otomatis jadi satu grup (pilih satu, yang lain ter-uncheck). **(Benar)**
5. ARIA harus ditambahkan ke semua elemen supaya lebih accessible, bahkan kalau elemen native sudah cukup. **(Salah)**

### Uraian Singkat (5 soal)

1. Jelaskan kenapa "divitis" (memakai `<div>` untuk segalanya) dianggap masalah, sertakan minimal 2 alasan konkret.
2. Jelaskan aturan memilih antara `<section>` dan `<article>`, beri contoh masing-masing.
3. Jelaskan kenapa `alt=""` (kosong) bisa jadi pilihan yang BENAR dalam kasus tertentu — beri contoh kasusnya.
4. Jelaskan minimal 3 atribut validasi form bawaan HTML5 dan fungsi masing-masing.
5. Jelaskan apa itu skip link dan kenapa dibutuhkan.

**Kunci Jawaban Uraian:**
1. Kehilangan makna semantik untuk screen reader (landmark navigasi hilang), buruk untuk SEO (Google tidak tahu mana konten utama), dan sulit dibaca ulang developer lain karena semua terlihat sama di kode.
2. `<article>` untuk konten yang berdiri sendiri walau dipisah dari konteks sekitarnya (contoh: 1 kartu produk). `<section>` untuk kelompok konten tematik yang butuh konteks section-nya (contoh: bagian "Kenapa Memilih Kami").
3. Benar kalau gambar murni dekoratif, tidak menambah informasi (misal garis pemisah dekoratif) — `alt=""` memberitahu screen reader untuk skip, tidak membacakan nama file yang tidak berguna.
4. Contoh: `required` (wajib diisi), `pattern` (harus cocok regex tertentu), `minlength`/`maxlength` (batas jumlah karakter), `min`/`max` (batas nilai angka/tanggal).
5. Link tersembunyi yang muncul saat difokus keyboard pertama kali, melompat langsung ke `<main>` — supaya pengguna keyboard-only tidak perlu menekan Tab berkali-kali melewati semua link nav di setiap halaman.

## Tugas Mandiri

**Tugas:** Lengkapi project UMKM kalian sesuai seluruh checklist minggu ini, lalu commit progresnya.

**Langkah:**
1. Pastikan `index.html` dan `katalog.html` sudah lengkap: struktur semantik, heading hierarchy benar, minimal 5 produk dengan gambar+alt, table data tabular, form kontak lengkap dengan validasi, skip link.
2. Jalankan validator W3C, screenshot hasilnya (harus 0 Error).
3. Jalankan audit aksesibilitas 6 poin dari Bagian 9.
4. Commit progres:
```bash
git add .
git commit -m "Minggu 2: HTML5 semantic markup, forms, dan accessibility - Beranda & Katalog lengkap"
```

**Rubrik Penilaian (skala 0-100):**

| Kriteria | Bobot | Indikator |
|----------|-------|-----------|
| Struktur semantik benar | 25% | Elemen semantik dipakai tepat makna, tidak divitis |
| Heading hierarchy | 15% | Satu `h1`/halaman, tidak loncat level |
| Form lengkap & tervalidasi | 25% | Label terhubung, minimal 4 jenis input, validasi bawaan browser berfungsi |
| Aksesibilitas | 20% | `alt` deskriptif, table `caption`+`scope`, skip link, lolos audit 6 poin |
| Konsistensi & kerapian | 15% | Nav konsisten antar halaman, lolos validator W3C, commit git rapi |

## Progress Proyek Semester

Checklist progres sampai minggu ini:
- [x] W01: Folder proyek dibuat, git init, tema UMKM dipilih
- [x] W02: Halaman Beranda + Katalog lengkap (semantik, form, aksesibilitas)
- [ ] W03: Styling CSS Fundamentals
- [ ] W04: Responsive layout + styling lengkap dengan Tailwind
- [ ] ... (akan bertambah tiap minggu)

## Persiapan Pertemuan Berikutnya (Minggu 3)

Minggu depan kita mulai **mendandani** halaman-halaman polos ini dengan CSS: box model, selector, typography, warna, dan CSS variables. Sebelum datang minggu depan:
1. Pastikan project UMKM kalian sudah commit progres minggu ini (tidak ada kerjaan menggantung)
2. Perhatikan tampilan website favorit kalian — coba identifikasi 3 pilihan warna dan 2 jenis font yang mereka pakai, kita akan bahas prinsip di baliknya minggu depan
3. Tidak perlu install apapun tambahan — Laragon dan VS Code dari minggu lalu sudah cukup

---

Selesai sudah Minggu 2. Sampai jumpa di Minggu 3 — saatnya halaman-halaman ini benar-benar terlihat seperti website sungguhan.

[← Kembali ke Bagian 10](view.html?file=materi/week-02/materi-10.md) | [Daftar Isi](view.html?file=materi/week-02/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 2, Bagian 11/11</i></p>
