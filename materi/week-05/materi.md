# MATERI KULIAH: MINGGU 05 - ADVANCED HTML & CSS: MEMBANGUN WEBSITE MULTI-HALAMAN

**Mata Kuliah:** IFK1317 - Desain dan Pemrograman Web 1
**Program Studi:** Teknologi Informasi
**Institusi:** Politeknik Negeri Ketapang (POLITAP)
**Minggu ke-5 dari 16 | Durasi: 6 jam (360 menit)**

---

📍 **Bagian 1 dari 11** — Minggu ini dipecah jadi 11 bagian berurutan. Ikuti dari Bagian 1, jangan loncat.

**Daftar Isi Minggu 5:**

| Bagian | Isi | Durasi |
|--------|-----|--------|
| 1 (halaman ini) | Merencanakan Struktur Multi-Halaman & Breadcrumb | 30 menit |
| [2](view.html?file=materi/week-05/materi-2.md) | Halaman Detail Produk | 45 menit |
| [3](view.html?file=materi/week-05/materi-3.md) | Halaman Tentang Kami | 35 menit |
| [4](view.html?file=materi/week-05/materi-4.md) | Halaman Kontak Lanjutan | 35 menit |
| [5](view.html?file=materi/week-05/materi-5.md) | Badge & Label Pattern | 25 menit |
| [6](view.html?file=materi/week-05/materi-6.md) | Pricing Card Pattern | 30 menit |
| [7](view.html?file=materi/week-05/materi-7.md) | Testimonial Pattern | 30 menit |
| [8](view.html?file=materi/week-05/materi-8.md) | Call-to-Action Pattern | 25 menit |
| [9](view.html?file=materi/week-05/materi-9.md) | Footer Lengkap | 25 menit |
| [10](view.html?file=materi/week-05/materi-10.md) | Menyatukan Semua Halaman | 40 menit |
| [11](view.html?file=materi/week-05/materi-11.md) | Penutup: Ringkasan, Diskusi, Quiz, Tugas | 40 menit |

---

## Cara Membaca Modul Ini (Recap)

Sama seperti minggu-minggu sebelumnya: baca sedikit → coba sendiri → lanjut. Pola **Latihan Cepat (Project Personal) → Terapkan ke Project Kamu (Project UMKM)** tetap berlanjut.

## Kenapa Minggu Ini Penting

Sejauh ini project kalian baru punya 2 halaman (Beranda, Katalog). Website UMKM sungguhan butuh lebih banyak: detail tiap produk, cerita tentang usaha, dan cara pelanggan menghubungi. Minggu ini kita perluas jadi **website multi-halaman lengkap** — masih murni HTML+CSS/Tailwind (belum PHP, itu mulai W11), tapi sudah terasa seperti website usaha sungguhan yang siap dipakai.

Minggu ini juga memperkenalkan beberapa **pola desain (design pattern)** yang HAMPIR SELALU dipakai website bisnis: badge status, pricing card, testimonial, dan call-to-action. Pola-pola ini bukan sekadar hiasan — mereka punya fungsi psikologis dalam mengarahkan keputusan pengunjung (percaya pada testimoni, tergerak oleh CTA, dst).

> 🖼️ **Progress Proyek Referensi Minggu Ini** — "Kedai Kopi Nusantara" akan punya 4 halaman baru: Detail Produk, Tentang Kami, Kontak (lengkap), dan pola-pola card modern di seluruh halaman.
>
> ![Screenshot sitemap 5 halaman Kedai Kopi Nusantara: Beranda, Katalog, Detail Produk, Tentang, Kontak, dengan nav konsisten di semua halaman](placeholder-w05-sitemap-5-halaman.png)

## Learning Outcomes

Setelah mengikuti perkuliahan minggu ini, mahasiswa mampu:
1. Merencanakan dan membangun struktur website multi-halaman yang konsisten
2. Membuat halaman detail produk, tentang, dan kontak yang lengkap dan informatif
3. Menerapkan pola desain umum (badge, pricing card, testimonial, CTA) dengan Tailwind
4. Menjaga konsistensi navigasi dan struktur di banyak halaman sekaligus

---

# LANGKAH 1 — MERENCANAKAN STRUKTUR MULTI-HALAMAN & BREADCRUMB (30 menit)

## Sitemap: Rencanakan Sebelum Membangun

Sebelum menambah halaman baru asal-asalan, developer profesional membuat **sitemap** — peta semua halaman dan bagaimana mereka saling terhubung:

```
Beranda (index.html)
├── Katalog (katalog.html)
│   └── Detail Produk (detail-produk.html) ← BARU minggu ini
├── Tentang Kami (tentang.html) ← BARU minggu ini
└── Kontak (kontak.html) ← BARU minggu ini
```

**Coba sekarang:** buat sitemap sederhana seperti di atas untuk project UMKM kalian (boleh di kertas, boleh di file teks) — tulis nama file tiap halaman dan bagaimana mereka saling terhubung lewat nav.

## Nav Global yang Diperluas

Dengan 5 halaman, nav sekarang perlu memuat lebih banyak link:

```html
<nav aria-label="Navigasi utama">
  <ul class="list-none m-0 p-0 flex flex-wrap gap-4">
    <li><a href="index.html">Beranda</a></li>
    <li><a href="katalog.html">Menu</a></li>
    <li><a href="tentang.html">Tentang</a></li>
    <li><a href="kontak.html">Kontak</a></li>
  </ul>
</nav>
```

Perhatikan: **Detail Produk TIDAK masuk nav utama** — karena diakses lewat klik dari Katalog (bukan navigasi langsung dari mana saja). Ini keputusan desain umum: nav utama cuma memuat halaman "level atas", bukan SEMUA halaman yang ada.

## Breadcrumb: Membantu Pengguna Tahu "Sedang di Mana"

Breadcrumb (remah roti) adalah jejak navigasi yang menunjukkan posisi pengguna dalam struktur halaman — dinamai dari kisah Hansel & Gretel yang menaburkan remah roti supaya bisa menemukan jalan pulang.

```html
<nav aria-label="Breadcrumb" class="text-sm text-gray-500 dark:text-gray-400 mb-4">
  <ol class="list-none flex gap-2 m-0 p-0">
    <li><a href="index.html" class="hover:underline">Beranda</a></li>
    <li aria-hidden="true">/</li>
    <li><a href="katalog.html" class="hover:underline">Menu</a></li>
    <li aria-hidden="true">/</li>
    <li aria-current="page" class="text-gray-800 dark:text-gray-200 font-medium">Kopi Susu Gula Aren</li>
  </ol>
</nav>
```

`aria-current="page"` menandai item TERAKHIR (halaman yang sedang dibuka) — screen reader akan memberi tahu ini adalah "halaman saat ini", bukan link biasa. Perhatikan item terakhir memang **bukan** `<a>` (tidak bisa diklik) — karena mengklik halaman yang sedang dibuka tidak masuk akal.

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<nav style="font-size:0.875rem;color:#6b7280;">
<a href="#" style="color:#6b7280;">Beranda</a> / <a href="#" style="color:#6b7280;">Menu</a> / <span style="color:#1f2937;font-weight:500;">Kopi Susu Gula Aren</span>
</nav>
</div>

**Kapan breadcrumb dibutuhkan?** Untuk website dengan struktur cukup dalam (lebih dari 2 level, seperti Katalog → Detail Produk). Untuk halaman yang cuma 1 level dari Beranda (seperti Tentang, Kontak), breadcrumb biasanya tidak perlu — nav utama sudah cukup jelas.

## Latihan Cepat (Project Personal)

**Coba sekarang** di `blog-pribadi.html`, buat sitemap sederhana untuk blog kalian (misalnya: Beranda → Detail Postingan), tidak perlu benar-benar dibangun sekarang, cukup direncanakan di kertas/catatan.

## Terapkan ke Project Kamu

**Coba sekarang**:
1. Buat sitemap project UMKM kalian (5 halaman: Beranda, Katalog, Detail Produk, Tentang, Kontak).
2. Update nav di `index.html` dan `katalog.html` supaya memuat SEMUA link halaman level atas (Beranda, Menu, Tentang, Kontak) — belum ada halaman Tentang/Kontak sungguhan, tapi link-nya siapkan dulu (akan error 404 sementara, itu wajar, akan kita isi di bagian-bagian berikutnya).

### 🧩 Cek Pemahaman

**1. Kenapa halaman Detail Produk biasanya TIDAK dimasukkan ke nav utama?**
- a) Karena tidak penting
- b) Nav utama cuma memuat halaman level atas; Detail Produk diakses lewat klik dari Katalog, bukan navigasi langsung
- c) Karena breadcrumb sudah cukup
- d) Karena keterbatasan teknis HTML

**2. Kenapa item TERAKHIR di breadcrumb (halaman saat ini) bukan `<a>` yang bisa diklik?**
- a) Supaya lebih cepat loading
- b) Mengklik halaman yang sedang dibuka tidak masuk akal secara fungsional
- c) `<a>` tidak didukung di breadcrumb
- d) Supaya terlihat beda warna saja

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — nav utama untuk navigasi cepat ke halaman-halaman penting/level atas; halaman turunan seperti Detail Produk diakses kontekstual (klik dari Katalog).
2. **b)** — halaman yang sedang dibuka tidak perlu (dan tidak masuk akal) untuk diklik ulang, jadi ditandai `aria-current="page"` sebagai teks biasa, bukan link.

</details>

> 🎯 **Milestone 1:** Kalian punya sitemap jelas untuk project UMKM (5 halaman), dan nav utama sudah diperluas memuat semua halaman level atas.

---

## ➡️ Lanjut ke Bagian 2

Sekarang kita bangun halaman pertama yang baru: Detail Produk — halaman yang menampilkan informasi lengkap satu produk.

**[Lanjut ke Bagian 2: Halaman Detail Produk →](view.html?file=materi/week-05/materi-2.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 5, Bagian 1/11</i></p>
