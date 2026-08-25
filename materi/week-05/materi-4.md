📍 **Bagian 4 dari 11** — Minggu 5: Advanced HTML & CSS: Membangun Website Multi-Halaman
[← Bagian 3](view.html?file=materi/week-05/materi-3.md) | [Daftar Isi](view.html?file=materi/week-05/materi.md)

---

# LANGKAH 4 — HALAMAN KONTAK LANJUTAN (35 menit)

## Dari Section Kecil ke Halaman Penuh

Ingat form Hubungi Kami dari **W02 Bagian 7** — itu cuma SECTION kecil di Beranda. Sekarang kita jadikan HALAMAN sendiri (`kontak.html`), diperkaya dengan info kontak yang jelas dan lokasi.

## Struktur Halaman Kontak Lengkap

```html
<main class="max-w-4xl mx-auto px-4 py-8">
  <nav aria-label="Breadcrumb" class="text-sm text-gray-500 mb-6">
    <a href="index.html" class="hover:underline">Beranda</a> / <span aria-current="page">Kontak</span>
  </nav>

  <h1 class="text-3xl font-bold text-primary dark:text-secondary mb-6">Hubungi Kami</h1>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

    <!-- Kolom kiri: info kontak -->
    <div>
      <h2 class="text-xl font-semibold mb-4">Informasi Kontak</h2>
      <ul class="list-none p-0 space-y-3 text-gray-700 dark:text-gray-300">
        <li class="flex items-start gap-2">
          <span>📍</span>
          <span>Jl. Merdeka No. 10, Ketapang, Kalimantan Barat</span>
        </li>
        <li class="flex items-start gap-2">
          <span>📞</span>
          <a href="tel:081234567890" class="hover:underline">0812-3456-7890</a>
        </li>
        <li class="flex items-start gap-2">
          <span>✉️</span>
          <a href="mailto:halo@kedaikopinusantara.id" class="hover:underline">halo@kedaikopinusantara.id</a>
        </li>
        <li class="flex items-start gap-2">
          <span>🕐</span>
          <span>Senin-Jumat 08.00-21.00, Sabtu-Minggu 09.00-22.00</span>
        </li>
      </ul>

      <div class="mt-6 aspect-video bg-gray-200 dark:bg-gray-700 rounded-lg flex items-center justify-center text-gray-500">
        [Placeholder Peta Lokasi]
      </div>
    </div>

    <!-- Kolom kanan: form -->
    <div>
      <h2 class="text-xl font-semibold mb-4">Kirim Pesan</h2>
      <form action="#" method="POST" class="flex flex-col gap-4">
        <!-- form lengkap dari W02, styling Tailwind dari W04 -->
      </form>
    </div>

  </div>
</main>
```

Perhatikan pola **2 kolom: info di kiri, form di kanan** (`md:grid-cols-2`) — pola yang sangat umum di halaman kontak profesional, memberi pengunjung DUA cara berbeda menghubungi (baca info langsung, atau isi form) tanpa harus scroll jauh.

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
<div>
<p style="margin:0 0 8px 0;">📍 Jl. Merdeka No. 10, Ketapang</p>
<p style="margin:0 0 8px 0;">📞 0812-3456-7890</p>
<p style="margin:0;">✉️ halo@kedaikopinusantara.id</p>
</div>
<div style="background:#e5e7eb;border-radius:8px;padding:24px;text-align:center;color:#6b7280;">[Form Kontak]</div>
</div>
</div>

## `aspect-video`: Menjaga Rasio Placeholder Peta

`aspect-video` (Tailwind) menjaga rasio 16:9 pada elemen — berguna untuk placeholder peta/video supaya proporsinya tetap masuk akal di semua ukuran layar, sebelum nanti diisi peta sungguhan (embed Google Maps butuh koneksi API/internet, di luar cakupan wajib semester ini — placeholder cukup untuk latihan).

## Ikon Emoji Sebagai Pengganti Ikon SVG (Praktik Sederhana untuk Semester Ini)

Kalian mungkin pernah lihat website profesional pakai ikon SVG kustom (bukan emoji). Untuk semester ini, **emoji sudah cukup** — sederhana, tidak butuh file tambahan, dan didukung semua perangkat modern. Ikon SVG kustom (lewat library seperti Font Awesome/Heroicons) adalah penyempurnaan yang **opsional**, bukan wajib.

## Latihan Cepat (Project Personal)

**Coba sekarang**, tambahkan info kontak sederhana ke `blog-pribadi.html`:
```html
<div class="flex flex-col gap-2 text-gray-700 dark:text-gray-300">
  <p>✉️ ahmad.fauzi@email.com</p>
  <p>📍 Ketapang, Kalimantan Barat</p>
</div>
```

## Terapkan ke Project Kamu

**Coba sekarang**, buat file `kontak.html` project UMKM kalian dengan struktur 2 kolom (info + form) di atas. Pindahkan form Hubungi Kami dari `index.html` (W02) ke halaman `kontak.html` yang baru ini — dan ganti section "Hubungi Kami" di `index.html` jadi CTA singkat yang mengarah ke `kontak.html` (kita bahas pola CTA di Bagian 8).

### 🧩 Cek Pemahaman

**1. Kenapa pola "info kontak di kiri, form di kanan" umum dipakai di halaman kontak profesional?**
- a) Supaya halaman terlihat penuh
- b) Memberi pengunjung dua cara berbeda menghubungi tanpa perlu scroll jauh
- c) Wajib menurut standar HTML5
- d) Supaya SEO lebih baik

**2. Apa fungsi class Tailwind `aspect-video` pada placeholder peta?**
- a) Memutar video otomatis
- b) Menjaga rasio 16:9 supaya proporsi elemen tetap masuk akal di semua ukuran layar
- c) Membuat elemen jadi bisa diklik
- d) Menambah durasi transisi

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — dua jalur kontak (baca info langsung / isi form) ditampilkan berdampingan, memudahkan pengunjung memilih cara yang mereka suka tanpa scroll berlebihan.
2. **b)** — `aspect-video` mengunci rasio 16:9 pada elemen, berguna untuk placeholder yang nanti diisi peta/video sungguhan, supaya proporsinya konsisten di berbagai ukuran layar.

</details>

> 🎯 **Milestone 4:** Project UMKM kalian punya halaman Kontak lengkap dengan info kontak, placeholder peta, dan form — terpisah dari Beranda sebagai halaman sendiri.

---

## ➡️ Lanjut ke Bagian 5

Tiga halaman baru sudah berdiri. Sekarang kita mulai memperkaya tampilan dengan pola-pola desain umum, dimulai dari yang paling sederhana: badge status.

**[Lanjut ke Bagian 5: Badge & Label Pattern →](view.html?file=materi/week-05/materi-5.md)**

[← Kembali ke Bagian 3](view.html?file=materi/week-05/materi-3.md) | [Daftar Isi](view.html?file=materi/week-05/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 5, Bagian 4/11</i></p>
