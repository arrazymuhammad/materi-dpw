📍 **Bagian 7 dari 11** — Minggu 3: CSS Fundamentals & Visual Hierarchy
[← Bagian 6](view.html?file=materi/week-03/materi-6.md) | [Daftar Isi](view.html?file=materi/week-03/materi.md)

---

# LANGKAH 7 — CSS VARIABLES / CUSTOM PROPERTIES (30 menit)

## Masalah yang Dipecahkan CSS Variables

Bayangkan warna coklat brand kalian (`#6f4e37`) dipakai di 15 tempat berbeda di `style.css` (header, tombol, border, hover state, dst). Suatu hari dosen/klien bilang "coklatnya kurang gelap, ganti sedikit" — kalian harus **cari dan ganti manual di 15 tempat**, dan gampang sekali kelewatan satu tempat sehingga warnanya jadi tidak konsisten. CSS Variables (nama resminya **Custom Properties**) memecahkan masalah ini.

## Cara Mendeklarasikan dan Memakai Variable

```css
:root {
  --warna-primary: #6f4e37;
  --warna-secondary: #c9a876;
  --warna-text: #2d2d2d;
  --warna-background: #fdfaf6;
  --font-heading: 'Poppins', sans-serif;
  --spasi-kecil: 8px;
  --spasi-sedang: 16px;
  --spasi-besar: 32px;
}

body {
  background-color: var(--warna-background);
  color: var(--warna-text);
}

h1 {
  color: var(--warna-primary);
  font-family: var(--font-heading);
}

.tombol {
  background-color: var(--warna-primary);
  padding: var(--spasi-kecil) var(--spasi-sedang);
}
```

| Bagian | Fungsi |
|--------|--------|
| `:root` | Pseudo-class yang menargetkan elemen paling atas dokumen (`<html>`) — variable dideklarasikan di sini supaya bisa diakses dari MANA SAJA di seluruh file CSS |
| `--nama-variable` | Deklarasi variable — **wajib** diawali 2 tanda minus (`--`) |
| `var(--nama-variable)` | Cara MEMAKAI variable yang sudah dideklarasikan |

**Sekarang** kalau warna brand mau diubah, kalian cukup ubah **1 baris** di `:root`, dan SEMUA tempat yang memakai `var(--warna-primary)` otomatis ikut berubah.

**👁️ Hasil di Browser** (dua kotak memakai variable yang sama — coba bayangkan kalau warnanya diubah 1 kali di `:root`, kedua kotak ini otomatis ikut berubah bersamaan):

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<div style="background-color:#6f4e37;color:white;padding:8px 16px;display:inline-block;margin-right:8px;">Tombol 1</div>
<div style="background-color:#6f4e37;color:white;padding:8px 16px;display:inline-block;">Tombol 2</div>
</div>

## Fallback Value (Opsional, Tapi Berguna)

```css
.elemen {
  color: var(--warna-primary, black);  /* kalau --warna-primary belum dideklarasikan, pakai black */
}
```

Parameter kedua di dalam `var()` adalah nilai cadangan kalau variable-nya belum/tidak ada — berguna untuk komponen yang mungkin dipakai di halaman berbeda yang variable-nya belum tentu didefinisikan sama.

## Kenapa Ini Bukan Cuma "Fitur Keren", Tapi Praktik Standar Industri

CSS Variables adalah fondasi dari yang disebut **Design System** atau **Design Token** — pola yang dipakai HAMPIR SEMUA perusahaan teknologi (Google, Airbnb, Shopify) untuk menjaga konsistensi visual di produk yang punya ratusan halaman/komponen. Daripada tiap developer menebak-nebak "warna biru yang benar itu yang mana", semua orang cukup pakai `var(--warna-primary)` dan otomatis konsisten.

Ini juga jadi fondasi untuk **dark mode** (akan kita bahas W04) — dengan CSS Variables, dark mode bisa diimplementasikan cuma dengan mengganti NILAI variable-nya saat kondisi tertentu aktif, tanpa menulis ulang seluruh CSS.

## Menyusun `:root` yang Rapi untuk Proyek Semester

Susun semua "keputusan desain" project kalian di satu tempat, di paling atas `style.css`:

```css
:root {
  /* Warna */
  --warna-primary: #6f4e37;
  --warna-secondary: #c9a876;
  --warna-text: #2d2d2d;
  --warna-background: #fdfaf6;
  --warna-putih: #ffffff;

  /* Typography */
  --font-heading: 'Poppins', sans-serif;
  --font-body: 'Inter', Arial, sans-serif;

  /* Spacing (skala konsisten, bukan angka acak tiap kali) */
  --spasi-xs: 4px;
  --spasi-sm: 8px;
  --spasi-md: 16px;
  --spasi-lg: 32px;
  --spasi-xl: 64px;
}
```

**Kenapa spacing juga dijadikan variable, bukan cuma warna?** Supaya jarak antar elemen konsisten di SELURUH halaman (bukan sesekali `12px`, sesekali `15px`, sesekali `18px` secara acak) — ini juga bagian dari visual hierarchy yang rapi, konsisten terasa jauh lebih profesional dibanding sekadar "asal beda-beda".

## Latihan Cepat (Project Personal)

**Coba sekarang** di `assets/css/blog.css`, pindahkan warna dan font yang sudah kalian tulis minggu ini ke dalam `:root`:
```css
:root {
  --warna-header: #2c3e50;
  --warna-text: #333333;
  --font-utama: 'Poppins', Arial, sans-serif;
}

body {
  font-family: var(--font-utama);
  color: var(--warna-text);
}

header {
  background-color: var(--warna-header);
}
```

## Terapkan ke Project Kamu

**Coba sekarang**, refactor `assets/css/style.css` project UMKM kalian: pindahkan SEMUA warna dan font yang sudah kalian tulis dari Bagian 5-6 ke `:root` di paling atas file, lalu ganti semua pemakaiannya jadi `var(--nama-variable)`. Ini latihan "refactoring" pertama kalian — mengubah struktur kode tanpa mengubah hasil akhirnya (tampilan harus tetap sama persis seperti sebelumnya).

### 🧩 Cek Pemahaman

**1. Di mana CSS Variables biasanya dideklarasikan supaya bisa diakses dari seluruh file CSS?**
- a) Di dalam setiap selector yang memakainya
- b) Di `:root`
- c) Di `<head>` HTML
- d) Di file JavaScript terpisah

**2. Apa keuntungan utama memakai CSS Variables untuk warna brand dibanding menulis hex code berulang-ulang?**
- a) File CSS jadi lebih pendek
- b) Ubah warna di 1 tempat (`:root`), otomatis semua tempat yang memakainya ikut berubah
- c) Website loading lebih cepat
- d) Wajib dipakai supaya CSS valid

<details>
<summary>Lihat Jawaban</summary>

1. **b) `:root`** — pseudo-class yang menargetkan elemen paling atas dokumen, variable di sini bisa diakses `var()` dari mana saja di file CSS.
2. **b)** — ini masalah utama yang dipecahkan CSS Variables: konsistensi warna/spacing di seluruh proyek tanpa harus cari-ganti manual di banyak tempat.

</details>

> 🎯 **Milestone 7:** Project UMKM kalian sudah di-refactor memakai CSS Variables untuk semua warna dan font — kalian bisa membuktikannya dengan mengubah 1 nilai di `:root` dan melihat perubahan menyebar ke seluruh halaman.

---

## ➡️ Lanjut ke Bagian 8

Fondasi desain (warna, font, spacing) sudah konsisten lewat variable. Sekarang kita mendandani elemen-elemen interaktif — link, list, dan tombol — supaya terasa "hidup".

**[Lanjut ke Bagian 8: Styling Elemen Interaktif Dasar →](view.html?file=materi/week-03/materi-8.md)**

[← Kembali ke Bagian 6](view.html?file=materi/week-03/materi-6.md) | [Daftar Isi](view.html?file=materi/week-03/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 3, Bagian 7/11</i></p>
