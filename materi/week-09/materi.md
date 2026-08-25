# MATERI KULIAH: MINGGU 09 - JAVASCRIPT LANJUTAN: KOMPONEN INTERAKTIF & INTEGRASI PROYEK

**Mata Kuliah:** IFK1317 - Desain dan Pemrograman Web 1
**Program Studi:** Teknologi Informasi
**Institusi:** Politeknik Negeri Ketapang (POLITAP)
**Minggu ke-9 dari 16 | Durasi: 6 jam (360 menit)**

---

📍 **Bagian 1 dari 11** — Minggu ini dipecah jadi 11 bagian berurutan. Ikuti dari Bagian 1, jangan loncat.

**Daftar Isi Minggu 9:**

| Bagian | Isi | Durasi |
|--------|-----|--------|
| 1 (halaman ini) | Recap & Rencana JS Lanjutan | 20 menit |
| [2](view.html?file=materi/week-09/materi-2.md) | Modal Custom dari Nol | 45 menit |
| [3](view.html?file=materi/week-09/materi-3.md) | Tab Component | 35 menit |
| [4](view.html?file=materi/week-09/materi-4.md) | Accordion Eksklusif | 30 menit |
| [5](view.html?file=materi/week-09/materi-5.md) | Dropdown & Menu Mobile | 40 menit |
| [6](view.html?file=materi/week-09/materi-6.md) | Toggle Dark Mode Manual | 30 menit |
| [7](view.html?file=materi/week-09/materi-7.md) | Refactor JS Jadi Reusable | 30 menit |
| [8](view.html?file=materi/week-09/materi-8.md) | Modal Galeri Produk | 35 menit |
| [9](view.html?file=materi/week-09/materi-9.md) | Menyatukan Interaktivitas di Semua Halaman | 30 menit |
| [10](view.html?file=materi/week-09/materi-10.md) | Debugging & Error Handling Dasar | 30 menit |
| [11](view.html?file=materi/week-09/materi-11.md) | Penutup: Ringkasan, Diskusi, Quiz, Tugas | 35 menit |

---

## Cara Membaca Modul Ini (Recap)

Sama seperti minggu-minggu sebelumnya: baca sedikit → coba sendiri → lanjut. Pola **Latihan Cepat (Project Personal) → Terapkan ke Project Kamu (Project UMKM)** tetap berlanjut.

## Selamat Datang Kembali Pasca-UTS

UTS sudah selesai. Sekarang kita lanjutkan JavaScript lebih dalam — bukan konsep BARU sepenuhnya, tapi **memperdalam dan MEMPERLUAS** komponen interaktif dari W07 (modal `confirm()` sederhana, accordion dasar) jadi versi yang lebih matang dan lebih terintegrasi ke SELURUH 10 halaman project kalian.

Minggu ini juga tentang **INTEGRASI** — sejauh ini tiap halaman terasa agak "berdiri sendiri". Minggu ini kita satukan semuanya jadi SATU pengalaman koheren: nav yang konsisten interaktif di semua halaman, dark mode dengan tombol sungguhan, dan kode JavaScript yang rapi (tidak berantakan, dipakai ulang lewat function).

> 🖼️ **Progress Proyek Referensi Minggu Ini** — "Kedai Kopi Nusantara" akan punya modal custom (galeri gambar produk), tab component (info produk vs ulasan), menu mobile hamburger yang berfungsi, dan tombol toggle dark mode manual.
>
> ![Screenshot halaman Detail Produk Kedai Kopi Nusantara dengan modal galeri gambar terbuka, dan tombol dark mode toggle di header](placeholder-w09-modal-galeri.png)

## Learning Outcomes

Setelah mengikuti perkuliahan minggu ini, mahasiswa mampu:
1. Membangun modal custom dari nol (bukan `confirm()` bawaan)
2. Membangun tab component dan accordion eksklusif
3. Membangun menu navigasi mobile yang berfungsi
4. Menulis function JavaScript yang reusable (dipakai ulang, bukan copy-paste)
5. Melakukan debugging dasar memakai Console dan `try/catch`

---

# LANGKAH 1 — RECAP & RENCANA JS LANJUTAN (20 menit)

## Recap Cepat: Apa yang Sudah Kalian Kuasai (W07)

- Variabel, tipe data, operator, kondisi, loop, function
- `querySelector`/`querySelectorAll`, `textContent`, `classList`
- `addEventListener`, `event.preventDefault()`
- Modal sederhana (`confirm()`) dan accordion dasar

**Coba sekarang:** buka project UMKM kalian, buka `assets/js/main.js`, baca ulang kode yang sudah kalian tulis W07 — pastikan kalian masih ingat APA yang dilakukan tiap baris (kalau lupa, ini pertanda bagus untuk latihan lagi sebelum lanjut).

## Rencana Minggu Ini

| Komponen | Beda dari W07 |
|----------|------------------|
| Modal | W07 pakai `confirm()` bawaan browser (tampilan tidak bisa dikustomisasi). Minggu ini: modal CUSTOM, tampilan sepenuhnya sesuai desain kalian |
| Accordion | W07: accordion sederhana, semua bisa terbuka bersamaan. Minggu ini: accordion EKSKLUSIF (buka satu, yang lain otomatis tertutup) |
| Nav | W07: nav statis biasa. Minggu ini: menu mobile hamburger yang BERFUNGSI |
| Dark Mode | W03/W04: otomatis ikut OS (`prefers-color-scheme`). Minggu ini: tombol TOGGLE manual, pengguna bisa memaksa ganti tema |
| Kode JS | W07: kode boleh agak berantakan/berulang. Minggu ini: REFACTOR jadi function reusable, rapi |

## Latihan Cepat (Project Personal)

**Coba sekarang**, buka `blog-pribadi.html` dan `assets/js/blog.js` kalian, baca ulang sejenak — ini akan jadi tempat latihan yang sama sepanjang minggu ini.

## Terapkan ke Project Kamu

**Coba sekarang**, buka SEMUA 10 halaman project UMKM kalian satu-satu, catat (di kertas/notes) halaman mana yang MASIH terasa "kaku"/statis dan paling butuh sentuhan interaktif minggu ini.

### 🧩 Cek Pemahaman

**1. Apa perbedaan utama modal `confirm()` (W07) dengan modal custom yang akan dibangun minggu ini?**
- a) Tidak ada beda
- b) `confirm()` tampilannya bawaan browser dan tidak bisa dikustomisasi; modal custom sepenuhnya bisa didesain sesuai kebutuhan
- c) Modal custom lebih lambat
- d) `confirm()` tidak bisa dipakai lagi mulai minggu ini

**2. Apa itu "accordion eksklusif"?**
- a) Accordion yang cuma bisa dipakai sekali
- b) Accordion di mana membuka satu item otomatis menutup item lain yang sedang terbuka
- c) Accordion tanpa animasi
- d) Accordion yang tidak bisa ditutup

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `confirm()` adalah dialog bawaan browser dengan tampilan tetap (tidak bisa diubah warnanya, layoutnya, dst); modal custom dibangun dari HTML/CSS/JS sendiri, sepenuhnya fleksibel.
2. **b)** — pola "accordion eksklusif" memastikan cuma SATU item terbuka dalam satu waktu, membuka item baru otomatis menutup yang sebelumnya.

</details>

> 🎯 **Milestone 1:** Kalian sudah mengidentifikasi halaman mana di project yang paling butuh sentuhan interaktif minggu ini, siap membangunnya bagian demi bagian.

---

## ➡️ Lanjut ke Bagian 2

Mari mulai dengan komponen paling dicari-cari: modal custom dari nol.

**[Lanjut ke Bagian 2: Modal Custom dari Nol →](view.html?file=materi/week-09/materi-2.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 9, Bagian 1/11</i></p>
