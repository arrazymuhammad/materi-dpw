📍 **Bagian 8 dari 11** — Minggu 4: Responsive Layout & Complete Styling with Tailwind CSS
[← Bagian 7](view.html?file=materi/week-04/materi-7.md) | [Daftar Isi](view.html?file=materi/week-04/materi.md)

---

# LANGKAH 8 — TRANSITION & HOVER EFFECTS (30 menit)

## Kenapa Transisi Halus Penting

Bandingkan dua pengalaman: tombol yang warnanya **langsung meloncat** berubah saat di-hover, vs tombol yang warnanya **meluncur halus** berubah dalam waktu singkat. Yang kedua terasa jauh lebih "premium" walau bedanya cuma satu baris CSS. Ini prinsip **micro-interaction** — detail animasi kecil yang secara kumulatif membuat sebuah produk terasa jauh lebih matang dan profesional.

## `transition`: Dasar

```css
.tombol {
  background-color: #6f4e37;
  transition: background-color 0.2s ease;
}

.tombol:hover {
  background-color: #c9a876;
}
```
```html
<button class="bg-primary transition-colors duration-200 hover:bg-secondary">Klik Saya</button>
```

| Bagian `transition` | Fungsi |
|-----------------------|--------|
| Property (misal `background-color`) | Aspek APA yang dianimasikan |
| Durasi (misal `0.2s`) | BERAPA LAMA animasinya |
| Easing (misal `ease`) | Bagaimana KECEPATAN animasi berubah selama durasinya (mulai lambat lalu cepat, atau sebaliknya) |

**👁️ Hasil di Browser** (coba hover tombol ini beberapa kali, rasakan transisinya):

<style>
.dpw-w04-demo-btn { background-color:#6f4e37; color:white; padding:10px 20px; border:none; border-radius:6px; cursor:pointer; transition: background-color 0.3s ease, transform 0.3s ease; }
.dpw-w04-demo-btn:hover { background-color:#c9a876; transform: translateY(-3px); }
</style>
<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<button type="button" class="dpw-w04-demo-btn">Hover Saya (Transisi Halus)</button>
</div>

## Class Tailwind untuk Transition

```html
<button class="transition-colors duration-200 ease-in-out hover:bg-secondary">...</button>
<div class="transition-transform duration-300 hover:scale-105">...</div>
<div class="transition-shadow duration-200 hover:shadow-xl">...</div>
```

| Class | Fungsi |
|-------|--------|
| `transition` | Animasikan SEMUA property yang berubah (paling umum, paling simpel) |
| `transition-colors` | Cuma animasikan perubahan warna (lebih spesifik, kadang lebih ringan performanya) |
| `transition-transform` | Cuma animasikan transform (scale, translate, rotate) |
| `duration-200`, `duration-300`, dst | Durasi dalam milidetik |
| `ease-in-out` | Easing halus di awal DAN akhir |

## Pola Umum: Card Hover Lift

Salah satu efek paling populer di e-commerce modern: card yang "terangkat" dan bayangannya membesar saat di-hover:

```html
<article class="bg-white rounded-lg shadow-md p-4 transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
  <h3>Kopi Susu Gula Aren</h3>
  <p>Rp 18.000</p>
</article>
```

`hover:-translate-y-1` menggeser elemen ke ATAS sedikit (`translate-y` negatif = ke atas) saat di-hover, dikombinasikan dengan shadow yang membesar (`hover:shadow-xl`) — kesan "card ini terangkat dari halaman".

**👁️ Hasil di Browser** (coba hover card ini):

<style>
.dpw-w04-demo-card { background:white; border-radius:8px; box-shadow:0 4px 6px rgba(0,0,0,0.1); padding:16px; width:200px; transition: all 0.3s ease; }
.dpw-w04-demo-card:hover { box-shadow:0 20px 25px rgba(0,0,0,0.15); transform: translateY(-6px); }
</style>
<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1.5rem;margin:1rem 0;background:#f8fafc;">
<div class="dpw-w04-demo-card">
<h3 style="margin:0 0 4px 0;">Kopi Susu Gula Aren</h3>
<p style="margin:0;">Rp 18.000 — <em>hover saya!</em></p>
</div>
</div>

## Kapan JANGAN Pakai Transisi

⚠️ Transisi bagus dalam takaran wajar, tapi berlebihan justru mengganggu:
- Jangan animasikan `width`/`height` untuk hal yang sering berubah (ingat dari **W01 Bagian 4**: reflow lebih berat secara komputasi dibanding transform/opacity)
- Durasi terlalu lama (di atas 500ms) terasa lambat dan mengganggu, bukan elegan — kebanyakan micro-interaction terasa pas di 150-300ms
- Jangan animasikan SEMUA elemen di halaman sekaligus tanpa alasan jelas — pilih elemen interaktif yang memang perlu feedback visual (tombol, card, link)

## Latihan Cepat (Project Personal)

**Coba sekarang** di `blog-pribadi.html`, tambahkan hover transition ke card Hobi:
```html
<article class="bg-white rounded-lg shadow-md p-4 transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
  ...
</article>
```

## Terapkan ke Project Kamu

**Coba sekarang**, tambahkan transisi hover ke SEMUA card produk dan tombol project UMKM kalian:
```html
<article class="bg-white rounded-lg shadow-md p-4 transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
  ...
</article>

<button class="bg-primary text-white px-4 py-2 rounded-lg transition-colors duration-200 hover:bg-secondary">
  Kirim Pesan
</button>
```

### 🧩 Cek Pemahaman

**1. Property CSS mana yang PALING dianjurkan untuk dianimasikan (ringan secara performa), dibanding `width`/`height`?**
- a) `font-family`
- b) `transform` dan `opacity`
- c) `display`
- d) `position`

**2. Durasi transisi yang terlalu lama (misal 1000ms+) untuk hover effect biasanya terasa...**
- a) Lebih elegan
- b) Lambat dan mengganggu, bukan premium
- c) Tidak ada bedanya dengan durasi pendek
- d) Wajib untuk semua tombol

<details>
<summary>Lihat Jawaban</summary>

1. **b) `transform` dan `opacity`** — bisa diproses GPU, jauh lebih ringan dibanding `width`/`height` yang memicu reflow (ingat W01 Bagian 4).
2. **b)** — durasi terlalu lama terasa lambat dan mengganggu; micro-interaction yang baik biasanya di kisaran 150-300ms.

</details>

> 🎯 **Milestone 8:** Card dan tombol project UMKM kalian sekarang punya micro-interaction yang halus — hover terasa responsif, bukan meloncat kaku.

---

## ➡️ Lanjut ke Bagian 9

Satu fitur modern lagi yang wajib dikuasai: dark mode. Banyak pengguna sekarang mengharapkan opsi tema gelap di aplikasi/website favorit mereka.

**[Lanjut ke Bagian 9: Dark Mode →](view.html?file=materi/week-04/materi-9.md)**

[← Kembali ke Bagian 7](view.html?file=materi/week-04/materi-7.md) | [Daftar Isi](view.html?file=materi/week-04/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 4, Bagian 8/11</i></p>
