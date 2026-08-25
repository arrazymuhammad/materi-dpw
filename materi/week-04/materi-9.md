📍 **Bagian 9 dari 11** — Minggu 4: Responsive Layout & Complete Styling with Tailwind CSS
[← Bagian 8](view.html?file=materi/week-04/materi-8.md) | [Daftar Isi](view.html?file=materi/week-04/materi.md)

---

# LANGKAH 9 — DARK MODE (30 menit)

## Apa itu Dark Mode dan Kenapa Penting

Dark mode (tema gelap) sudah jadi ekspektasi standar pengguna modern — kebanyakan sistem operasi (Windows, macOS, Android, iOS) punya pengaturan "tema gelap" yang bisa dideteksi otomatis oleh website. Manfaatnya: mengurangi silau di ruangan gelap, menghemat baterai di layar OLED, dan sekadar preferensi visual banyak pengguna.

## Cara Kerja: `prefers-color-scheme`

Browser bisa mendeteksi preferensi tema OS pengguna lewat media feature CSS `prefers-color-scheme`:

```css
/* Default: tema terang */
body {
  background-color: white;
  color: black;
}

/* Kalau OS pengguna diset dark mode */
@media (prefers-color-scheme: dark) {
  body {
    background-color: #1a1a1a;
    color: #f0f0f0;
  }
}
```

**Ini bekerja OTOMATIS tanpa satu baris JavaScript** — begitu pengguna mengganti tema OS mereka (misal di Windows: Settings → Personalization → Colors → Dark), website otomatis ikut berubah begitu di-refresh.

## Dark Mode dengan Tailwind: Prefix `dark:`

Tailwind menyediakan prefix `dark:` yang otomatis terhubung ke `prefers-color-scheme: dark` (ini strategi DEFAULT Tailwind, tidak perlu konfigurasi tambahan):

```html
<body class="bg-white text-black dark:bg-gray-900 dark:text-white">
  <header class="bg-primary dark:bg-gray-800">
    ...
  </header>
</body>
```

Baca: `bg-white text-black` (default/light) → `dark:bg-gray-900 dark:text-white` (begitu OS dalam mode gelap, JADI abu-abu gelap dengan teks putih).

**Coba sekarang:** ganti tema OS kalian ke dark mode (Windows: Settings → Personalization → Colors → pilih "Dark"; atau kalau pakai Mac: System Settings → Appearance → Dark), lalu refresh halaman manapun yang sudah pakai `dark:` class — perhatikan otomatis berubah TANPA kalian klik tombol apapun.

## Menerapkan Dark Mode ke Komponen

```html
<article class="bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 rounded-lg shadow-md dark:shadow-none p-4">
  <h3 class="text-primary dark:text-secondary">Kopi Susu Gula Aren</h3>
  <p>Rp 18.000</p>
</article>
```

**👁️ Hasil di Browser** (dua card di bawah mensimulasikan tampilan light vs dark — kalau OS kalian sedang dark mode, keduanya tetap ditampilkan manual seperti ini untuk perbandingan, bukan otomatis berubah karena ini cuma preview statis):

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1.5rem;margin:1rem 0;background:#f8fafc;">
<div style="display:flex;gap:16px;flex-wrap:wrap;">
<div style="background:white;color:#1a1a1a;border-radius:8px;box-shadow:0 4px 6px rgba(0,0,0,0.1);padding:16px;width:200px;">
<p style="margin:0 0 4px 0;font-weight:600;color:#6f4e37;">☀️ Light Mode</p>
<h3 style="margin:0 0 4px 0;">Kopi Susu Gula Aren</h3>
<p style="margin:0;">Rp 18.000</p>
</div>
<div style="background:#1f2937;color:#f3f4f6;border-radius:8px;padding:16px;width:200px;">
<p style="margin:0 0 4px 0;font-weight:600;color:#c9a876;">🌙 Dark Mode</p>
<h3 style="margin:0 0 4px 0;">Kopi Susu Gula Aren</h3>
<p style="margin:0;">Rp 18.000</p>
</div>
</div>
</div>

## Prinsip Memilih Warna Dark Mode

⚠️ **Kesalahan umum:** langsung membalik warna terang jadi hitam pekat (`#000000`) dan putih jadi putih pekat (`#ffffff`) — kontras ekstrem seperti ini justru melelahkan mata, kebalikan dari tujuan dark mode.

**Praktik yang lebih baik:**
- Background gelap: `#1a1a1a` atau `gray-900` Tailwind (abu-abu SANGAT gelap, bukan hitam pekat)
- Teks: `#f0f0f0` atau `gray-100` (putih SEDIKIT redup, bukan putih pekat)
- Warna brand (primary/secondary) bisa tetap sama, atau sedikit lebih terang supaya tetap terlihat kontras di background gelap

## Kenapa Belum Ada Tombol Toggle Manual

Kalian mungkin pernah lihat website dengan tombol 🌙/☀️ untuk MEMAKSA ganti tema, terlepas dari pengaturan OS. Itu butuh JavaScript (menyimpan preferensi pengguna, menambah/menghapus class secara dinamis) — topik yang baru kita pelajari mulai **W07**. Untuk sekarang, dark mode project kalian akan otomatis mengikuti pengaturan OS pengguna (`prefers-color-scheme`) — itu sudah 90% dari pengalaman yang dibutuhkan, dan tombol toggle manual akan kita TAMBAHKAN sebagai penyempurnaan nanti begitu JavaScript sudah dikuasai.

## Latihan Cepat (Project Personal)

**Coba sekarang** di `blog-pribadi.html`, tambahkan dark mode dasar:
```html
<body class="bg-white dark:bg-gray-900 text-black dark:text-white">
```
Ganti tema OS kalian untuk mengujinya.

## Terapkan ke Project Kamu

**Coba sekarang**, tambahkan dark mode ke elemen-elemen utama project UMKM kalian:
```html
<body class="bg-white dark:bg-gray-900">
  <header class="bg-primary dark:bg-gray-800 text-white">...</header>
  <main class="text-gray-900 dark:text-gray-100">
    <article class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4">
      ...
    </article>
  </main>
</body>
```
Uji dengan mengganti tema OS kalian, pastikan SEMUA teks tetap terbaca jelas (cek kontras) di kedua mode.

### 🧩 Cek Pemahaman

**1. Bagaimana Tailwind `dark:` prefix bekerja secara default (tanpa konfigurasi tambahan)?**
- a) Butuh tombol toggle JavaScript untuk berfungsi
- b) Otomatis mengikuti pengaturan `prefers-color-scheme` dari OS pengguna
- c) Selalu aktif terlepas dari pengaturan apapun
- d) Cuma berfungsi di Chrome

**2. Kenapa dark mode sebaiknya TIDAK memakai hitam pekat (`#000000`) dan putih pekat (`#ffffff`) sebagai warna utamanya?**
- a) Tailwind tidak mendukung warna itu
- b) Kontras terlalu ekstrem justru melelahkan mata, kebalikan dari tujuan dark mode
- c) Warna itu tidak valid di CSS
- d) Butuh lebih banyak baterai

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — strategi default Tailwind terhubung ke `prefers-color-scheme`, otomatis mengikuti pengaturan tema OS pengguna tanpa JavaScript.
2. **b)** — kontras ekstrem (hitam pekat vs putih pekat) melelahkan mata; praktik yang lebih baik pakai abu-abu sangat gelap dan putih sedikit redup.

</details>

> 🎯 **Milestone 9:** Project UMKM kalian sekarang punya dark mode otomatis yang mengikuti pengaturan OS pengguna, dengan kontras yang tetap nyaman dibaca di kedua mode.

---

## ➡️ Lanjut ke Bagian 10

Semua konsep styling minggu ini (Flexbox, Grid, responsive, spacing, shadow, rounded, transition, dark mode) sudah dipelajari terpisah. Sekarang saatnya migrasi PENUH — project UMKM kalian benar-benar berpindah dari CSS custom W03 ke Tailwind sepenuhnya.

**[Lanjut ke Bagian 10: Migrasi Penuh Project ke Tailwind →](view.html?file=materi/week-04/materi-10.md)**

[← Kembali ke Bagian 8](view.html?file=materi/week-04/materi-8.md) | [Daftar Isi](view.html?file=materi/week-04/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 4, Bagian 9/11</i></p>
