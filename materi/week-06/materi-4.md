📍 **Bagian 4 dari 11** — Minggu 6: HTML & CSS Lanjutan: Antarmuka Halaman Admin/Manage
[← Bagian 3](view.html?file=materi/week-06/materi-3.md) | [Daftar Isi](view.html?file=materi/week-06/materi.md)

---

# LANGKAH 4 — TABEL DAFTAR PRODUK (40 menit)

## Kenapa Tabel, Bukan Card, untuk Halaman Admin

Ingat card grid yang kita pakai untuk Katalog (halaman publik) — itu bagus untuk BROWSING santai. Tapi untuk MENGELOLA puluhan produk, tabel jauh lebih efisien: satu baris = satu produk, semua kolom penting (nama, kategori, harga, stok) terlihat sejajar, mudah dipindai dan dibandingkan. Ini alasan kenapa hampir SEMUA dashboard admin (bukan cuma UMKM, tapi Shopify, WordPress, dst) memakai tabel untuk data, bukan card.

## Struktur Tabel Produk dengan Tailwind

```html
<div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-x-auto">
  <table class="w-full border-collapse">
    <caption class="sr-only">Daftar Produk Kedai Kopi Nusantara</caption>
    <thead>
      <tr class="bg-gray-100 dark:bg-gray-700">
        <th scope="col" class="text-left p-3 font-semibold">Gambar</th>
        <th scope="col" class="text-left p-3 font-semibold">Nama Produk</th>
        <th scope="col" class="text-left p-3 font-semibold">Kategori</th>
        <th scope="col" class="text-left p-3 font-semibold">Harga</th>
        <th scope="col" class="text-left p-3 font-semibold">Status</th>
        <th scope="col" class="text-left p-3 font-semibold">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50">
        <td class="p-3"><img src="../assets/img/kopi-susu-gula-aren.svg" alt="Kopi susu gula aren" class="w-12 h-12 object-cover rounded"></td>
        <td class="p-3 font-medium">Kopi Susu Gula Aren</td>
        <td class="p-3 text-gray-600 dark:text-gray-400">Kopi Susu</td>
        <td class="p-3">Rp 18.000</td>
        <td class="p-3"><!-- badge status, Bagian 5 --></td>
        <td class="p-3"><!-- tombol aksi, Bagian 6 --></td>
      </tr>
      <!-- ulangi <tr> untuk tiap produk -->
    </tbody>
  </table>
</div>
```

| Bagian | Fungsi |
|--------|--------|
| `overflow-x-auto` pada wrapper | Kalau tabel terlalu lebar untuk layar (banyak kolom di HP), muncul SCROLL HORIZONTAL alih-alih tabel "hancur" dipaksa muat |
| `caption class="sr-only"` | Caption tetap ada untuk screen reader (aksesibilitas, ingat W02 Bagian 6), tapi disembunyikan secara visual karena judul "Daftar Produk" sudah jelas dari heading `<h1>` di atasnya — `sr-only` (Tailwind) = "screen reader only" |
| `hover:bg-gray-50` pada `<tr>` | Baris yang di-hover sedikit menyorot — memudahkan mata mengikuti satu baris lurus ke kanan di tabel lebar |

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<table style="width:100%;border-collapse:collapse;background:white;border-radius:8px;overflow:hidden;">
<thead>
<tr style="background:#f3f4f6;">
<th style="text-align:left;padding:10px;">Gambar</th>
<th style="text-align:left;padding:10px;">Nama</th>
<th style="text-align:left;padding:10px;">Harga</th>
</tr>
</thead>
<tbody>
<tr style="border-bottom:1px solid #e5e7eb;">
<td style="padding:10px;"><img src="materi/week-06/referensi/assets/img/kopi-susu-gula-aren.svg" alt="Kopi susu gula aren" style="width:40px;height:40px;object-fit:cover;border-radius:4px;"></td>
<td style="padding:10px;font-weight:500;">Kopi Susu Gula Aren</td>
<td style="padding:10px;">Rp 18.000</td>
</tr>
</tbody>
</table>
</div>

## `sr-only`: Konten yang Cuma Ada untuk Screen Reader

Ini class Tailwind yang penting untuk aksesibilitas — menyembunyikan elemen SECARA VISUAL, tapi tetap terbaca screen reader (beda dengan `display: none` yang menghilangkan total, bahkan dari screen reader). Ini prinsip yang sama dengan skip link dari **W02 Bagian 9**, cuma sekarang Tailwind menyediakan class siap pakai untuk pola ini.

## Kenapa Kolom "Gambar" Tetap Ada Walau Membuat Tabel Lebih Lebar

Gambar kecil (thumbnail) di tabel admin membantu pemilik usaha mengenali produk SEKILAS tanpa harus membaca nama satu-satu — sangat berguna kalau ada produk dengan nama mirip. Trade-off-nya tabel jadi sedikit lebih lebar, tapi manfaat pengenalan visual biasanya lebih besar dari kerugian itu.

## Latihan Cepat (Project Personal)

Opsional — kalau tertarik latihan, boleh bikin tabel sederhana daftar "draft postingan blog" (judul, tanggal, status) sekadar melatih struktur tabel di atas.

## Terapkan ke Project Kamu

**Coba sekarang**, isi `admin/produk.html` (di dalam layout sidebar dari Bagian 2) dengan tabel daftar SEMUA produk kalian, memakai struktur di atas (kolom Status dan Aksi biarkan dulu kosong, akan diisi Bagian 5-6).

### 🧩 Cek Pemahaman

**1. Kenapa tabel lebih disukai dibanding card grid untuk halaman admin, dibanding halaman publik yang justru pakai card?**
- a) Tabel selalu lebih baik dari card, tanpa terkecuali
- b) Tabel lebih efisien untuk MENGELOLA banyak data (mudah dipindai/dibandingkan), card lebih baik untuk BROWSING santai
- c) Card tidak didukung di halaman admin
- d) Tidak ada beda fungsional

**2. Apa beda `sr-only` dengan `display: none`?**
- a) Tidak ada beda, keduanya sama
- b) `sr-only` menyembunyikan secara visual tapi tetap terbaca screen reader; `display: none` menghilangkan total termasuk dari screen reader
- c) `display: none` cuma untuk gambar
- d) `sr-only` cuma bekerja di Chrome

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — tabel unggul untuk membandingkan banyak baris data sekaligus (konteks kerja admin), card unggul untuk presentasi visual yang persuasif (konteks browsing pengunjung).
2. **b)** — `sr-only` cuma menyembunyikan TAMPILAN visual, kontennya tetap ada di DOM dan terbaca screen reader; `display: none` menghapus elemen dari alur halaman sepenuhnya, termasuk dari screen reader.

</details>

> 🎯 **Milestone 4:** Project UMKM kalian punya tabel daftar produk lengkap di `admin/produk.html`, rapi dan siap dipindai dengan cepat.

---

## ➡️ Lanjut ke Bagian 5

Kolom Status di tabel masih kosong. Sekarang kita isi dengan badge — mengingatkan kembali pola dari W05, tapi kali ini untuk konteks manajemen stok/ketersediaan.

**[Lanjut ke Bagian 5: Badge Status di Tabel →](view.html?file=materi/week-06/materi-5.md)**

[← Kembali ke Bagian 3](view.html?file=materi/week-06/materi-3.md) | [Daftar Isi](view.html?file=materi/week-06/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 6, Bagian 4/11</i></p>
