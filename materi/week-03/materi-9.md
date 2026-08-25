📍 **Bagian 9 dari 11** — Minggu 3: CSS Fundamentals & Visual Hierarchy
[← Bagian 8](view.html?file=materi/week-03/materi-8.md) | [Daftar Isi](view.html?file=materi/week-03/materi.md)

---

# LANGKAH 9 — DISPLAY DASAR (25 menit)

## Tiga Nilai `display` Paling Fundamental

Ingat dari **W02 Bagian 7**, kita sempat singgung: `<label>` dan `<input>` itu elemen **inline**, itu kenapa harus dibungkus `<p>` supaya tersusun ke bawah. Sekarang saatnya memahami KENAPA itu terjadi — semua berakar dari property `display`.

```css
.block-demo { display: block; }
.inline-demo { display: inline; }
.inline-block-demo { display: inline-block; }
```

| Nilai | Perilaku | Contoh Elemen Default |
|-------|----------|--------------------------|
| **block** | Mengambil **seluruh lebar** yang tersedia, SELALU mulai di baris baru | `<div>`, `<p>`, `<h1>`-`<h6>`, `<section>`, `<article>`, `<header>`, `<footer>`, `<ul>`, `<li>`, `<form>` |
| **inline** | Cuma mengambil lebar SESUAI kontennya, TIDAK mulai baris baru (mengalir seperti teks), **width/height/margin-atas-bawah TIDAK berpengaruh** | `<a>`, `<span>`, `<label>`, `<strong>`, `<em>`, `<img>` (sedikit khusus) |
| **inline-block** | Gabungan keduanya: mengalir seperti inline (tidak paksa baris baru), TAPI width/height/margin/padding berfungsi penuh seperti block | Tidak ada default — biasanya diset manual |

**👁️ Hasil di Browser** (perhatikan bedanya langsung):

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<p><strong>block</strong> (masing-masing otomatis baris baru):</p>
<div style="display:block;background:#f4e4d4;padding:4px;">Kotak block 1</div>
<div style="display:block;background:#f4e4d4;padding:4px;">Kotak block 2</div>
<p><strong>inline</strong> (mengalir sebaris seperti teks — INI PERSIS masalah label+input di W02):</p>
<span style="display:inline;background:#f4e4d4;padding:4px;">inline 1</span>
<span style="display:inline;background:#f4e4d4;padding:4px;">inline 2</span>
<p><strong>inline-block</strong> (sebaris TAPI bisa diatur width/height/padding):</p>
<span style="display:inline-block;background:#f4e4d4;padding:4px;width:100px;">inline-block 1</span>
<span style="display:inline-block;background:#f4e4d4;padding:4px;width:100px;">inline-block 2</span>
</div>

## Menghubungkan ke Bug W02: Kenapa Form Berantakan Tanpa `<p>`

Sekarang kalian punya bahasa teknis untuk menjelaskan bug yang kita perbaiki minggu lalu: `<label>` adalah elemen **inline** secara default. Elemen inline **tidak** otomatis pindah baris — itu kenapa `<label>` dan `<input>` (juga inline) numpuk sebaris kalau tidak dibungkus elemen block (`<p>`) atau diberi `<br>` manual. Sekarang kalian tahu AKAR masalahnya, bukan cuma menghafal "harus dibungkus `<p>`".

## `display: none` — Menyembunyikan Elemen Sepenuhnya

```css
.sembunyi {
  display: none;
}
```

Elemen dengan `display: none` **hilang total** dari halaman — tidak memakan ruang sama sekali, seolah-olah tidak pernah ditulis di HTML (beda dengan `visibility: hidden` yang menyembunyikan elemen TAPI tetap memakan ruang kosong). Ini akan sering kalian pakai mulai W07 (JavaScript) untuk menampilkan/menyembunyikan elemen secara dinamis (misal modal yang awalnya tersembunyi, muncul saat tombol diklik).

**Coba sekarang:** buka DevTools, pilih elemen apa saja, coba tambahkan `display: none` lewat panel Styles (klik `+` untuk tambah rule baru) — lihat elemen itu langsung hilang dan ruang yang ditinggalkannya juga ikut hilang (elemen di bawahnya "naik" mengisi tempat kosong itu).

## Sekilas Preview: `flexbox` dan `grid` (Detail Minggu Depan)

Kalian sudah melihat sekilas `display: flex` di Bagian 8 (untuk merapikan nav jadi horizontal). Ini pintu masuk ke dua nilai `display` paling powerful di CSS modern:

```css
.flex-container { display: flex; }   /* mengatur children jadi baris/kolom, sangat fleksibel */
.grid-container { display: grid; }   /* mengatur children jadi grid baris DAN kolom sekaligus */
```

Minggu ini kita **tidak** membahas keduanya mendalam — cukup tahu bahwa mereka ada dan akan jadi topik UTAMA minggu depan (W04), digabung dengan Tailwind CSS untuk membangun layout responsif sungguhan.

## Latihan Cepat (Project Personal)

**Coba sekarang** di `blog-pribadi.html`, buka DevTools, klik salah satu `<article>` di section Hobi, cek di panel Computed nilai `display`-nya (harusnya `block` karena default `<article>`). Coba ubah sementara jadi `inline` lewat panel Styles DevTools, lihat efeknya (jangan lupa ini cuma sementara, tidak permanen sampai kalian tulis di file CSS sungguhan).

## Terapkan ke Project Kamu

**Coba sekarang**, audit project UMKM kalian: buka DevTools, klik beberapa elemen berbeda (`<span>` kalau ada, `<a>`, `<div>`), catat nilai `display` default masing-masing di panel Computed. Ini latihan membiasakan diri "membaca" perilaku elemen dari nilai display-nya, bukan cuma menghafal tabel.

### 🧩 Cek Pemahaman

**1. Kenapa `<label>` dan `<input>` numpuk sebaris kalau tidak dibungkus elemen block atau diberi `<br>`?**
- a) Karena keduanya elemen `inline` secara default, tidak otomatis pindah baris
- b) Karena CSS belum di-load
- c) Karena browser sedang error
- d) Karena atribut `name` belum diisi

**2. Beda `display: none` dengan `visibility: hidden` adalah...**
- a) Tidak ada beda, keduanya sama persis
- b) `display: none` menghilangkan elemen TOTAL (termasuk ruangnya), `visibility: hidden` menyembunyikan tapi ruang kosongnya tetap ada
- c) `visibility: hidden` cuma bisa dipakai untuk gambar
- d) `display: none` cuma bekerja di Chrome

<details>
<summary>Lihat Jawaban</summary>

1. **a)** — `<label>` dan `<input>` adalah elemen inline secara default, tidak otomatis pindah baris seperti elemen block, sehingga numpuk sebaris tanpa pembungkus/pemisah eksplisit.
2. **b)** — `display: none` menghapus elemen dari alur halaman sepenuhnya (ruangnya ikut hilang), `visibility: hidden` menyembunyikan elemen secara visual tapi ruang kosongnya tetap ada di layout.

</details>

> 🎯 **Milestone 9:** Kalian paham perbedaan block/inline/inline-block dan bisa menjelaskan AKAR masalah bug form W02 pakai istilah teknis yang tepat, bukan cuma menghafal solusinya.

---

## ➡️ Lanjut ke Bagian 10

Semua fundamental CSS minggu ini (selector, cascade, box model, warna, typography, variables, display) sudah dipelajari terpisah-pisah. Sekarang saatnya menyatukan semuanya jadi styling penuh untuk kedua project kalian.

**[Lanjut ke Bagian 10: Menata Ulang Proyek dengan CSS Penuh →](view.html?file=materi/week-03/materi-10.md)**

[← Kembali ke Bagian 8](view.html?file=materi/week-03/materi-8.md) | [Daftar Isi](view.html?file=materi/week-03/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 3, Bagian 9/11</i></p>
