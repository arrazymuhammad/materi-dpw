📍 **Bagian 6 dari 11** — Minggu 4: Responsive Layout & Complete Styling with Tailwind CSS
[← Bagian 5](view.html?file=materi/week-04/materi-5.md) | [Daftar Isi](view.html?file=materi/week-04/materi.md)

---

# LANGKAH 6 — SPACING & SIZING SCALE (25 menit)

## Kenapa Tailwind Tidak Mengizinkan Angka Sembarangan

Kalian mungkin bertanya-tanya: kenapa Tailwind pakai `p-4`, bukan langsung `p-16px`? Ini disengaja — Tailwind memaksa kalian memilih dari **skala angka terbatas dan konsisten**, bukan angka bebas sembarangan. Ingat lagi dari **W03 Bagian 7**: kita membahas kenapa spacing yang konsisten (lewat CSS Variables) terlihat jauh lebih profesional dibanding angka acak (`12px`, `15px`, `18px` sesekali). Tailwind menerapkan prinsip yang sama, tapi sudah disediakan skalanya untuk kalian.

## Skala Spacing Tailwind

| Class | Nilai | Piksel (dari 1rem = 16px) |
|-------|-------|------------------------------|
| `p-0` / `m-0` | `0` | 0px |
| `p-1` / `m-1` | `0.25rem` | 4px |
| `p-2` / `m-2` | `0.5rem` | 8px |
| `p-4` / `m-4` | `1rem` | 16px |
| `p-6` / `m-6` | `1.5rem` | 24px |
| `p-8` / `m-8` | `2rem` | 32px |
| `p-12` / `m-12` | `3rem` | 48px |
| `p-16` / `m-16` | `4rem` | 64px |

`p-` = `padding` (semua sisi), `m-` = `margin` (semua sisi). Sama seperti CSS biasa, ada variasi untuk sisi tertentu:

```html
<div class="pt-4">padding-top saja</div>
<div class="pb-4">padding-bottom saja</div>
<div class="px-4">padding kiri-kanan (horizontal)</div>
<div class="py-4">padding atas-bawah (vertikal)</div>
<div class="pl-4 pr-8">padding kiri 16px, kanan 32px (beda)</div>
```

Pola yang sama berlaku untuk margin: `mt-`, `mb-`, `mx-`, `my-`, dst.

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<div style="background:#f4e4d4;padding:4px;margin-bottom:8px;">p-1 (4px)</div>
<div style="background:#f4e4d4;padding:16px;margin-bottom:8px;">p-4 (16px)</div>
<div style="background:#f4e4d4;padding:32px;">p-8 (32px)</div>
</div>

## `gap`, `space-x`, `space-y`

```html
<div class="flex gap-4">...</div>  <!-- jarak antar flex/grid item -->
<div class="space-y-4">
  <p>Paragraf 1</p>
  <p>Paragraf 2</p>
</div>  <!-- jarak VERTIKAL antar children, tanpa perlu flex/grid -->
```

`space-y-4` berguna khusus untuk memberi jarak antar elemen yang TIDAK di dalam flex/grid container (misal tumpukan paragraf biasa) — alternatif dari menambahkan margin ke tiap elemen satu-satu.

## Skala Width dan Height

```html
<div class="w-64">lebar tetap 16rem (256px)</div>
<div class="w-full">lebar 100% dari induknya</div>
<div class="w-1/2">lebar 50% dari induknya</div>
<div class="w-1/3">lebar 33.3% dari induknya</div>
<img class="w-full h-64 object-cover" src="...">  <!-- gambar lebar penuh, tinggi tetap, object-cover mencegah gambar gepeng -->
```

| Class | Arti |
|-------|------|
| `w-64`, `w-32`, dst | Lebar TETAP, ikut skala angka (sama seperti padding) |
| `w-full` | Lebar 100% dari elemen induk |
| `w-screen` | Lebar 100% dari LAYAR (viewport), bukan induk |
| `w-1/2`, `w-1/3`, `w-2/3`, dst | Lebar dalam PECAHAN (fraction) dari induk |

`object-cover` khusus untuk `<img>` — memastikan gambar memenuhi kotak `width`/`height` yang ditentukan TANPA gepeng/distorsi (bagian gambar yang tidak muat akan "dipotong" secara proporsional, bukan diregangkan paksa). Ini sangat berguna untuk grid produk supaya semua gambar terlihat seragam ukurannya walau foto aslinya beda rasio.

**👁️ Hasil di Browser** (bandingkan gambar tanpa vs dengan `object-cover`, keduanya dipaksa ke kotak 150x100):

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<p><strong>Tanpa object-cover (gepeng):</strong></p>
<img src="materi/week-04/referensi/assets/img/kopi-susu-gula-aren.svg" alt="Kopi susu gula aren" style="width:150px;height:100px;">
<p><strong>Dengan object-cover (proporsional, terpotong rapi):</strong></p>
<img src="materi/week-04/referensi/assets/img/kopi-susu-gula-aren.svg" alt="Kopi susu gula aren" style="width:150px;height:100px;object-fit:cover;">
</div>

## Latihan Cepat (Project Personal)

**Coba sekarang** di `blog-pribadi.html`, rapikan spacing section pakai skala Tailwind:
```html
<section class="py-8 px-4">
  <h2 class="mb-4">Tentang Saya</h2>
  <p>...</p>
</section>
```

## Terapkan ke Project Kamu

**Coba sekarang**, audit SEMUA spacing di project UMKM kalian — ganti padding/margin custom (kalau ada sisa dari W03) jadi skala Tailwind yang konsisten:
```html
<main class="max-w-4xl mx-auto px-4 py-8">
  <section class="mb-12">
    <h2 class="mb-4 text-2xl">Produk Unggulan</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <!-- produk -->
    </div>
  </section>
</main>
```
`max-w-4xl` membatasi lebar maksimal konten (mirip `.container` dari W03), `mx-auto` menengahkannya (setara `margin: 0 auto`).

### 🧩 Cek Pemahaman

**1. Kenapa Tailwind membatasi spacing pakai skala angka tertentu (`p-1`, `p-2`, `p-4`, dst), bukan angka bebas?**
- a) Supaya lebih sulit dipelajari
- b) Memaksa konsistensi visual di seluruh project, menghindari angka acak yang tidak sinkron
- c) Angka bebas tidak didukung teknologi web
- d) Supaya file lebih kecil

**2. Class `object-cover` pada `<img>` berguna untuk...**
- a) Menambah border pada gambar
- b) Memastikan gambar mengisi kotak width/height tanpa gepeng, bagian berlebih dipotong proporsional
- c) Membuat gambar jadi hitam-putih
- d) Mempercepat loading gambar

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — skala terbatas memaksa developer memilih dari nilai yang sudah konsisten, mencegah spacing acak (`12px` di sini, `15px` di sana) yang bikin tampilan terasa tidak rapi.
2. **b)** — `object-cover` menjaga rasio gambar tetap proporsional sambil mengisi penuh kotak yang ditentukan, kelebihan gambar dipotong (crop) secara otomatis, bukan diregangkan/gepeng.

</details>

> 🎯 **Milestone 6:** Spacing di seluruh project UMKM kalian sekarang konsisten memakai skala Tailwind — tidak ada lagi angka padding/margin acak.

---

## ➡️ Lanjut ke Bagian 7

Sekarang saatnya menambahkan sentuhan visual yang bikin komponen terasa "modern": shadow (bayangan) dan rounded corner (sudut melengkung).

**[Lanjut ke Bagian 7: Shadow & Rounded Corners →](view.html?file=materi/week-04/materi-7.md)**

[← Kembali ke Bagian 5](view.html?file=materi/week-04/materi-5.md) | [Daftar Isi](view.html?file=materi/week-04/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 4, Bagian 6/11</i></p>
