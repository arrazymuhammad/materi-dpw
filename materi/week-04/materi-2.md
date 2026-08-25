📍 **Bagian 2 dari 11** — Minggu 4: Responsive Layout & Complete Styling with Tailwind CSS
[← Bagian 1](view.html?file=materi/week-04/materi.md) | [Daftar Isi](view.html?file=materi/week-04/materi.md)

---

# LANGKAH 2 — FLEXBOX DASAR (40 menit)

## Masalah yang Dipecahkan Flexbox

Sebelum Flexbox ada (sebelum ~2015), mengatur beberapa kotak supaya berjajar rapi horizontal, dengan jarak sama rata, dan tinggi menyesuaikan otomatis, adalah pekerjaan yang **sangat menyakitkan** di CSS (developer terpaksa pakai trik aneh seperti `float` atau `display: table`). Flexbox (Flexible Box Layout) memecahkan ini dengan elegan.

## Konsep Dasar: Container dan Items

```css
.flex-container {
  display: flex;
}
```
```html
<div class="flex-container">
  <div>Item 1</div>
  <div>Item 2</div>
  <div>Item 3</div>
</div>
```

Begitu `display: flex` diterapkan ke sebuah elemen (disebut **flex container**), SEMUA anak langsungnya (disebut **flex items**) otomatis berjajar **horizontal berdampingan** — tanpa perlu `float` atau trik apapun.

**Versi Tailwind:**
```html
<div class="flex">
  <div>Item 1</div>
  <div>Item 2</div>
  <div>Item 3</div>
</div>
```

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<div style="display:flex;gap:8px;">
<div style="background:#f4e4d4;padding:12px;">Item 1</div>
<div style="background:#f4e4d4;padding:12px;">Item 2</div>
<div style="background:#f4e4d4;padding:12px;">Item 3</div>
</div>
</div>

## `justify-content`: Mengatur Posisi Horizontal

```css
.flex-container { display: flex; justify-content: space-between; }
```
```html
<div class="flex justify-between">...</div>
```

| Nilai CSS | Class Tailwind | Efek |
|-----------|-----------------|------|
| `flex-start` | `justify-start` | Items menumpuk di awal (default) |
| `center` | `justify-center` | Items di tengah |
| `flex-end` | `justify-end` | Items menumpuk di akhir |
| `space-between` | `justify-between` | Jarak sama rata ANTAR item, ujung-ujung menempel tepi |
| `space-around` | `justify-around` | Jarak sama rata mengelilingi tiap item |

**👁️ Hasil di Browser** (perhatikan posisi 3 kotak berbeda tiap baris):

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<p><strong>justify-center:</strong></p>
<div style="display:flex;justify-content:center;gap:8px;margin-bottom:12px;">
<div style="background:#f4e4d4;padding:8px 16px;">A</div><div style="background:#f4e4d4;padding:8px 16px;">B</div><div style="background:#f4e4d4;padding:8px 16px;">C</div>
</div>
<p><strong>justify-between:</strong></p>
<div style="display:flex;justify-content:space-between;">
<div style="background:#f4e4d4;padding:8px 16px;">A</div><div style="background:#f4e4d4;padding:8px 16px;">B</div><div style="background:#f4e4d4;padding:8px 16px;">C</div>
</div>
</div>

## `align-items`: Mengatur Posisi Vertikal

```css
.flex-container { display: flex; align-items: center; }
```
```html
<div class="flex items-center">...</div>
```

| Nilai CSS | Class Tailwind | Efek |
|-----------|-----------------|------|
| `stretch` | `items-stretch` | Items diregangkan mengisi tinggi penuh (default) |
| `flex-start` | `items-start` | Items menempel atas |
| `center` | `items-center` | Items di tengah vertikal |
| `flex-end` | `items-end` | Items menempel bawah |

**Kombinasi `justify-content` + `align-items` = cara paling umum menengahkan elemen secara sempurna (horizontal DAN vertikal):**

```html
<div class="flex justify-center items-center" style="height: 200px;">
  <div>Saya di tengah sempurna!</div>
</div>
```

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<div style="display:flex;justify-content:center;align-items:center;height:120px;background:#fdfaf6;border:1px solid #e0d5c8;">
<div style="background:#6f4e37;color:white;padding:12px 20px;border-radius:6px;">Saya di tengah sempurna!</div>
</div>
</div>

## `flex-direction`: Baris atau Kolom

```css
.flex-container { display: flex; flex-direction: column; }
```
```html
<div class="flex flex-col">...</div>
```

Default Flexbox adalah `row` (horizontal). `flex-direction: column` (Tailwind: `flex-col`) membalik arahnya jadi vertikal — items bertumpuk ke bawah alih-alih berjajar ke samping. Ini akan sering kalian pakai untuk mengubah layout dari horizontal (desktop) ke vertikal (mobile) — dibahas lebih detail di Bagian 5 (Responsive).

## Latihan Cepat (Project Personal)

**Coba sekarang** di `blog-pribadi.html`, ubah `<nav>` supaya link-nya berjajar rapi pakai Flexbox:
```html
<nav class="flex gap-4 justify-center">
  <a href="#tentang-saya">Tentang</a>
  <a href="#hobi">Hobi</a>
  <a href="#skill">Skill</a>
</nav>
```

## Terapkan ke Project Kamu

**Coba sekarang**, ubah `<header>` project UMKM kalian supaya nama usaha dan nav berjajar dengan rapi menggunakan Flexbox:
```html
<header class="bg-primary text-white p-4 flex justify-between items-center">
  <p class="text-xl font-bold">[Nama Usaha Kamu]</p>
  <nav class="flex gap-4">
    <a href="index.html" class="text-white no-underline">Beranda</a>
    <a href="katalog.html" class="text-white no-underline">Katalog</a>
  </nav>
</header>
```
Perhatikan `justify-between` membuat nama usaha menempel kiri dan nav menempel kanan, `items-center` membuat keduanya sejajar vertikal walau tingginya beda.

### 🧩 Cek Pemahaman

**1. Class Tailwind untuk menerapkan `display: flex` adalah...**
- a) `flexbox`
- b) `flex`
- c) `d-flex`
- d) `display-flex`

**2. Kombinasi class apa yang membuat sebuah item berada tepat di TENGAH (horizontal DAN vertikal) di dalam flex container?**
- a) `flex justify-start items-start`
- b) `flex justify-center items-center`
- c) `flex flex-col`
- d) `flex justify-between`

<details>
<summary>Lihat Jawaban</summary>

1. **b) `flex`** — setara `display: flex;` di CSS tradisional.
2. **b) `justify-center items-center`** — `justify-center` menengahkan secara horizontal, `items-center` menengahkan secara vertikal, kombinasi keduanya = tengah sempurna.

</details>

> 🎯 **Milestone 2:** Header project UMKM kalian sekarang pakai Flexbox — nama usaha dan nav berjajar rapi dengan jarak yang konsisten.

---

## ➡️ Lanjut ke Bagian 3

Flexbox dasar sudah dikuasai. Sekarang kita bahas fitur-fitur lanjutannya — wrapping, gap, dan pola-pola umum yang sering dipakai di komponen nyata seperti card produk.

**[Lanjut ke Bagian 3: Flexbox Lanjutan →](view.html?file=materi/week-04/materi-3.md)**

[← Kembali ke Bagian 1](view.html?file=materi/week-04/materi.md) | [Daftar Isi](view.html?file=materi/week-04/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 4, Bagian 2/11</i></p>
