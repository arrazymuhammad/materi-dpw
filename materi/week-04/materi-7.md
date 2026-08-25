📍 **Bagian 7 dari 11** — Minggu 4: Responsive Layout & Complete Styling with Tailwind CSS
[← Bagian 6](view.html?file=materi/week-04/materi-6.md) | [Daftar Isi](view.html?file=materi/week-04/materi.md)

---

# LANGKAH 7 — SHADOW & ROUNDED CORNERS (25 menit)

## `box-shadow`: Memberi Kesan Kedalaman

Bayangan (shadow) membuat elemen terasa "terangkat" dari halaman — trik visual sederhana tapi berpengaruh besar ke kesan modern sebuah desain.

```css
.card {
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}
```
```html
<div class="shadow-md">...</div>
```

| Class Tailwind | Kesan |
|-----------------|-------|
| `shadow-sm` | Bayangan sangat tipis, hampir tidak terlihat |
| `shadow` | Bayangan standar |
| `shadow-md` | Bayangan sedang — **paling umum dipakai untuk card** |
| `shadow-lg` | Bayangan lebih tebal, elemen terasa "lebih terangkat" |
| `shadow-xl` | Bayangan besar, biasanya untuk modal/elemen yang perlu menonjol |
| `shadow-none` | Hilangkan shadow |

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1.5rem;margin:1rem 0;background:#f8fafc;display:flex;gap:16px;flex-wrap:wrap;">
<div style="background:white;padding:16px;box-shadow:0 1px 2px rgba(0,0,0,0.05);">shadow-sm</div>
<div style="background:white;padding:16px;box-shadow:0 4px 6px rgba(0,0,0,0.1);">shadow-md</div>
<div style="background:white;padding:16px;box-shadow:0 10px 15px rgba(0,0,0,0.15);">shadow-lg</div>
</div>

Perhatikan: shadow yang baik itu **halus** (`rgba` dengan transparansi rendah, bukan hitam solid) — shadow yang terlalu tebal/gelap justru terlihat "murahan", bukan elegan. Ini kenapa `rgba(0,0,0,0.1)` (hitam dengan opacity 10%) lebih disukai dibanding `black` solid.

## `border-radius`: Sudut Melengkung

```css
.card {
  border-radius: 8px;
}
```
```html
<div class="rounded-lg">...</div>
```

| Class Tailwind | Nilai | Kesan |
|-----------------|-------|-------|
| `rounded-none` | `0` | Sudut tajam (default) |
| `rounded-sm` | `0.125rem` (2px) | Sedikit melengkung |
| `rounded` | `0.25rem` (4px) | Standar |
| `rounded-lg` | `0.5rem` (8px) | **Paling umum untuk card modern** |
| `rounded-xl` | `0.75rem` (12px) | Lebih bulat |
| `rounded-full` | `9999px` | Bulat SEMPURNA (lingkaran, kalau elemen persegi — atau bentuk pil kalau persegi panjang) |

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1.5rem;margin:1rem 0;background:#f8fafc;display:flex;gap:16px;align-items:center;flex-wrap:wrap;">
<div style="background:#6f4e37;color:white;width:60px;height:60px;display:flex;align-items:center;justify-content:center;border-radius:4px;font-size:0.7rem;">rounded</div>
<div style="background:#6f4e37;color:white;width:60px;height:60px;display:flex;align-items:center;justify-content:center;border-radius:12px;font-size:0.7rem;">rounded-xl</div>
<div style="background:#6f4e37;color:white;width:60px;height:60px;display:flex;align-items:center;justify-content:center;border-radius:9999px;font-size:0.7rem;">rounded-full</div>
</div>

**`rounded-full` sangat berguna untuk:** avatar/foto profil bulat, badge angka notifikasi, tombol bentuk pil (`rounded-full` pada elemen persegi panjang menghasilkan ujung membulat sempurna, bukan lingkaran).

## Menggabungkan Shadow + Rounded: Pola Card Modern

Ini kombinasi yang akan sangat sering kalian pakai — pola "card" standar industri:

```html
<article class="bg-white rounded-lg shadow-md p-4">
  <img src="assets/img/kopi-1.jpg" alt="..." class="w-full rounded-md mb-3" >
  <h3 class="font-semibold">Kopi Susu Gula Aren</h3>
  <p class="text-gray-600">Rp 18.000</p>
</article>
```

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1.5rem;margin:1rem 0;background:#f8fafc;">
<div style="background:white;border-radius:8px;box-shadow:0 4px 6px rgba(0,0,0,0.1);padding:16px;width:220px;">
<img src="materi/week-04/referensi/assets/img/kopi-susu-gula-aren.svg" alt="Kopi susu gula aren" style="width:100%;border-radius:4px;margin-bottom:8px;">
<h3 style="margin:0 0 4px 0;font-weight:600;">Kopi Susu Gula Aren</h3>
<p style="margin:0;color:#666;">Rp 18.000</p>
</div>
</div>

## Latihan Cepat (Project Personal)

**Coba sekarang** di `blog-pribadi.html`, tambahkan shadow+rounded ke card Hobi:
```html
<article class="bg-white rounded-lg shadow-md p-4">
  <h3>Fotografi</h3>
  <p>Suka motret pemandangan sekitar Ketapang.</p>
</article>
```

## Terapkan ke Project Kamu

**Coba sekarang**, tambahkan `rounded-lg shadow-md` ke SEMUA card produk di project UMKM kalian (`index.html` dan `katalog.html`):
```html
<article class="bg-white rounded-lg shadow-md p-4">
  <img src="assets/img/produk-1.jpg" alt="[deskripsi]" class="w-full rounded-md mb-3">
  <h3 class="font-semibold">[Nama Produk]</h3>
  <p class="text-gray-600">Rp [harga]</p>
</article>
```

### 🧩 Cek Pemahaman

**1. Kenapa shadow yang "baik" biasanya pakai warna transparan (`rgba` dengan opacity rendah), bukan hitam solid?**
- a) Hitam solid tidak didukung Tailwind
- b) Shadow terlalu tebal/gelap terlihat kasar/murahan, sementara shadow halus terasa lebih elegan
- c) rgba lebih cepat di-render browser
- d) Tidak ada bedanya secara visual

**2. Class Tailwind mana yang menghasilkan bentuk BULAT SEMPURNA pada elemen persegi?**
- a) `rounded-lg`
- b) `rounded-sm`
- c) `rounded-full`
- d) `rounded-none`

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — shadow gelap solid terkesan kasar/mencolok; shadow halus (transparansi rendah) memberi kesan kedalaman yang lebih natural dan modern.
2. **c) `rounded-full`** — pada elemen persegi menghasilkan lingkaran sempurna, pada elemen persegi panjang menghasilkan bentuk pil.

</details>

> 🎯 **Milestone 7:** Semua card produk project UMKM kalian sekarang punya shadow dan rounded corner yang konsisten, terasa jauh lebih modern dibanding kotak polos W03.

---

## ➡️ Lanjut ke Bagian 8

Card sekarang terlihat modern secara statis. Sekarang kita tambahkan animasi halus saat pengguna berinteraksi — transisi dan efek hover.

**[Lanjut ke Bagian 8: Transition & Hover Effects →](view.html?file=materi/week-04/materi-8.md)**

[← Kembali ke Bagian 6](view.html?file=materi/week-04/materi-6.md) | [Daftar Isi](view.html?file=materi/week-04/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 4, Bagian 7/11</i></p>
