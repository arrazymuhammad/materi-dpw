📍 **Bagian 5 dari 11** — Minggu 5: Advanced HTML & CSS: Membangun Website Multi-Halaman
[← Bagian 4](view.html?file=materi/week-05/materi-4.md) | [Daftar Isi](view.html?file=materi/week-05/materi.md)

---

# LANGKAH 5 — BADGE & LABEL PATTERN (25 menit)

## Apa itu Badge dan Kenapa Berguna

Badge adalah label kecil (biasanya berbentuk pil/kapsul) yang menandai STATUS suatu item secara cepat — "Baru", "Promo", "Habis", "Terlaris". Badge memberi informasi penting dalam sekejap mata, tanpa pengunjung harus membaca deskripsi lengkap.

## Struktur Dasar Badge dengan Tailwind

```html
<span class="inline-block bg-red-500 text-white text-xs font-semibold px-2 py-1 rounded-full">Promo</span>
<span class="inline-block bg-green-500 text-white text-xs font-semibold px-2 py-1 rounded-full">Baru</span>
<span class="inline-block bg-gray-400 text-white text-xs font-semibold px-2 py-1 rounded-full">Habis</span>
```

| Bagian | Fungsi |
|--------|--------|
| `inline-block` | Ingat W03 Bagian 9 — badge perlu `inline-block` supaya bisa ditaruh sejajar teks TAPI tetap punya padding yang berfungsi |
| `rounded-full` | Bentuk pil (ingat W04 Bagian 7 — `rounded-full` pada elemen persegi panjang = ujung membulat sempurna) |
| `text-xs font-semibold` | Teks kecil tapi tebal, khas badge |
| Warna berbeda per status | Merah=urgent/promo, hijau=positif/baru, abu-abu=netral/tidak tersedia |

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<span style="display:inline-block;background:#ef4444;color:white;font-size:0.75rem;font-weight:600;padding:4px 10px;border-radius:9999px;">Promo</span>
<span style="display:inline-block;background:#22c55e;color:white;font-size:0.75rem;font-weight:600;padding:4px 10px;border-radius:9999px;">Baru</span>
<span style="display:inline-block;background:#9ca3af;color:white;font-size:0.75rem;font-weight:600;padding:4px 10px;border-radius:9999px;">Habis</span>
</div>

## Menempatkan Badge di Card Produk

Pola umum: badge ditempatkan di POJOK gambar produk, "mengambang" di atasnya:

```html
<article class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4 relative">
  <span class="absolute top-2 left-2 bg-red-500 text-white text-xs font-semibold px-2 py-1 rounded-full">Promo</span>
  <img src="assets/img/kopi-1.jpg" alt="..." class="w-full h-40 object-cover rounded-md mb-3">
  <h3 class="font-semibold">Kopi Susu Gula Aren</h3>
  <p>Rp 18.000</p>
</article>
```

`relative` pada `<article>` dan `absolute top-2 left-2` pada badge adalah teknik **positioning** — badge "keluar" dari alur normal dan ditempatkan PERSIS di posisi tertentu (2 unit dari atas, 2 unit dari kiri) RELATIF terhadap `<article>` induknya. Ini konsep CSS `position` yang baru kita singgung sekilas — cukup pahami polanya dulu, `position` mendalam bukan topik wajib DPW1.

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1.5rem;margin:1rem 0;background:#f8fafc;">
<div style="background:white;border-radius:8px;box-shadow:0 4px 6px rgba(0,0,0,0.1);padding:16px;width:200px;position:relative;">
<span style="position:absolute;top:8px;left:8px;background:#ef4444;color:white;font-size:0.7rem;font-weight:600;padding:3px 8px;border-radius:9999px;">Promo</span>
<img src="materi/week-05/referensi/assets/img/kopi-susu-gula-aren.svg" alt="Kopi susu gula aren" style="width:100%;border-radius:4px;margin-bottom:8px;">
<h3 style="margin:0 0 4px 0;font-weight:600;">Kopi Susu Gula Aren</h3>
<p style="margin:0;">Rp 18.000</p>
</div>
</div>

## Badge untuk Kategori (Bukan Cuma Status)

Badge juga berguna menandai KATEGORI (bukan cuma status sementara seperti Promo/Baru):

```html
<span class="inline-block bg-primary/10 text-primary text-xs font-semibold px-2 py-1 rounded-full">Kopi Susu</span>
```

`bg-primary/10` adalah sintaks khusus Tailwind: warna `primary` dengan **opacity 10%** (angka setelah `/` = persentase opacity) — menghasilkan warna latar sangat lembut yang tetap serasi dengan warna teksnya (`text-primary` solid). Pola ini ("warna solid untuk teks, versi transparan untuk background") sangat umum di badge modern.

## Latihan Cepat (Project Personal)

**Coba sekarang** di `blog-pribadi.html`, tambahkan badge status ke card Hobi:
```html
<span class="inline-block bg-aksen/10 text-aksen text-xs font-semibold px-2 py-1 rounded-full mb-2">Favorit</span>
```

## Terapkan ke Project Kamu

**Coba sekarang**, tambahkan badge ke minimal 2-3 produk di `katalog.html` project UMKM kalian (pilih status yang relevan: Promo, Baru, Terlaris, atau kategori produk):
```html
<article class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4 relative">
  <span class="absolute top-2 left-2 bg-red-500 text-white text-xs font-semibold px-2 py-1 rounded-full">Promo</span>
  <!-- isi produk -->
</article>
```

### 🧩 Cek Pemahaman

**1. Kenapa badge biasanya pakai `rounded-full` pada elemen berbentuk persegi panjang?**
- a) Supaya jadi lingkaran sempurna
- b) Menghasilkan bentuk pil (ujung kiri-kanan membulat sempurna), ciri khas badge
- c) Supaya lebih mudah dibaca
- d) Wajib menurut standar HTML5

**2. Sintaks `bg-primary/10` di Tailwind artinya...**
- a) 10 shade warna primary
- b) Warna primary dengan opacity 10%
- c) Ukuran font 10px
- d) Border 10px warna primary

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `rounded-full` pada elemen persegi panjang menghasilkan ujung kiri-kanan membulat sempurna (bentuk pil), ciri visual khas badge/label.
2. **b)** — angka setelah `/` pada class warna Tailwind menandakan persentase opacity; `bg-primary/10` = warna primary dengan opacity 10% (sangat transparan/lembut).

</details>

> 🎯 **Milestone 5:** Beberapa produk di katalog project UMKM kalian sekarang punya badge status yang jelas dan menarik perhatian.

---

## ➡️ Lanjut ke Bagian 6

Kalau usaha kalian menawarkan paket/tier harga berbeda (misalnya laundry dengan paket reguler vs express), pola berikutnya sangat berguna: pricing card.

**[Lanjut ke Bagian 6: Pricing Card Pattern →](view.html?file=materi/week-05/materi-6.md)**

[← Kembali ke Bagian 4](view.html?file=materi/week-05/materi-4.md) | [Daftar Isi](view.html?file=materi/week-05/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 5, Bagian 5/11</i></p>
