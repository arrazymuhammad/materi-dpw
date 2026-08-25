📍 **Bagian 6 dari 11** — Minggu 5: Advanced HTML & CSS: Membangun Website Multi-Halaman
[← Bagian 5](view.html?file=materi/week-05/materi-5.md) | [Daftar Isi](view.html?file=materi/week-05/materi.md)

---

# LANGKAH 6 — PRICING CARD PATTERN (30 menit)

## Kapan Pola Ini Relevan untuk Usaha Kalian

Pricing card cocok untuk usaha yang punya **beberapa paket/tier** dengan harga berbeda — laundry (reguler vs express), barbershop (potong biasa vs paket lengkap), toko oleh-oleh (paket kecil/sedang/besar). Untuk Kedai Kopi Nusantara, kita pakai contoh "Paket Nongkrong" (bundling minuman+snack). **Kalau tema usaha kalian tidak punya konsep paket/tier yang natural, bagian ini boleh dilewati atau diadaptasi bebas** (misalnya jadi "Paket Langganan Mingguan" untuk warung makan).

## Struktur Dasar Pricing Card

```html
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

  <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 text-center">
    <h3 class="text-lg font-semibold mb-2">Paket Hemat</h3>
    <p class="text-3xl font-bold text-primary dark:text-secondary mb-4">Rp 25.000</p>
    <ul class="text-sm text-gray-600 dark:text-gray-400 space-y-2 mb-6">
      <li>1 Kopi Susu</li>
      <li>1 Roti Bakar</li>
    </ul>
    <a href="kontak.html" class="block bg-gray-100 dark:bg-gray-700 py-2 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">Pilih Paket</a>
  </div>

  <!-- Paket tengah — DITONJOLKAN sebagai "paling populer" -->
  <div class="bg-primary text-white rounded-lg shadow-xl p-6 text-center scale-105">
    <p class="text-xs font-semibold bg-secondary inline-block px-3 py-1 rounded-full mb-2">PALING POPULER</p>
    <h3 class="text-lg font-semibold mb-2">Paket Nongkrong</h3>
    <p class="text-3xl font-bold mb-4">Rp 45.000</p>
    <ul class="text-sm space-y-2 mb-6 opacity-90">
      <li>2 Kopi Susu</li>
      <li>1 Roti Bakar</li>
      <li>Gratis Wifi 2 Jam</li>
    </ul>
    <a href="kontak.html" class="block bg-white text-primary py-2 rounded-lg hover:bg-gray-100 transition-colors font-semibold">Pilih Paket</a>
  </div>

  <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 text-center">
    <h3 class="text-lg font-semibold mb-2">Paket Rombongan</h3>
    <p class="text-3xl font-bold text-primary dark:text-secondary mb-4">Rp 150.000</p>
    <ul class="text-sm text-gray-600 dark:text-gray-400 space-y-2 mb-6">
      <li>6 Kopi Susu</li>
      <li>4 Roti Bakar</li>
    </ul>
    <a href="kontak.html" class="block bg-gray-100 dark:bg-gray-700 py-2 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">Pilih Paket</a>
  </div>

</div>
```

## Kenapa Paket Tengah Selalu "Ditonjolkan"

Ini pola psikologi harga yang sangat umum dipakai (disebut **price anchoring**): dengan menonjolkan SATU paket (biasanya paket menengah) secara visual — warna solid, ukuran sedikit lebih besar (`scale-105`), badge "Paling Populer" — pengunjung cenderung lebih tertarik memilihnya dibanding harus membandingkan sendiri ketiga opsi secara netral. `scale-105` (Tailwind, dari `transform: scale(1.05)`) membuat kartu itu 5% lebih besar dari yang lain, menarik perhatian tanpa berlebihan.

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1.5rem;margin:1rem 0;background:#f8fafc;">
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;text-align:center;">
<div style="background:white;border-radius:8px;box-shadow:0 4px 6px rgba(0,0,0,0.1);padding:16px;">
<h3 style="margin:0 0 8px 0;">Paket Hemat</h3>
<p style="font-size:1.5rem;font-weight:700;color:#6f4e37;margin:0 0 8px 0;">Rp 25.000</p>
<p style="font-size:0.8rem;color:#666;">1 Kopi Susu, 1 Roti Bakar</p>
</div>
<div style="background:#6f4e37;color:white;border-radius:8px;box-shadow:0 10px 15px rgba(0,0,0,0.15);padding:20px;transform:scale(1.05);">
<p style="font-size:0.65rem;font-weight:600;background:#c9a876;display:inline-block;padding:2px 10px;border-radius:9999px;margin-bottom:8px;">POPULER</p>
<h3 style="margin:0 0 8px 0;">Paket Nongkrong</h3>
<p style="font-size:1.5rem;font-weight:700;margin:0 0 8px 0;">Rp 45.000</p>
<p style="font-size:0.8rem;opacity:0.9;">2 Kopi Susu, 1 Roti Bakar, Wifi</p>
</div>
<div style="background:white;border-radius:8px;box-shadow:0 4px 6px rgba(0,0,0,0.1);padding:16px;">
<h3 style="margin:0 0 8px 0;">Paket Rombongan</h3>
<p style="font-size:1.5rem;font-weight:700;color:#6f4e37;margin:0 0 8px 0;">Rp 150.000</p>
<p style="font-size:0.8rem;color:#666;">6 Kopi Susu, 4 Roti Bakar</p>
</div>
</div>
</div>

## Latihan Cepat (Project Personal)

Bagian ini **opsional** untuk project personal (pricing card cuma relevan untuk konteks bisnis) — boleh dilewati, atau kalau ingin latihan tetap, coba buat 3 "paket belajar" fiktif (misal Paket Pemula/Menengah/Lanjut) di `blog-pribadi.html` sekadar latihan struktur.

## Terapkan ke Project Kamu

**Coba sekarang**, KALAU tema usaha kalian punya konsep paket/tier yang natural (laundry, barbershop, katering, dst), tambahkan section Pricing Card di `index.html` atau halaman baru `harga.html`. Kalau tidak relevan dengan tema kalian, boleh dilewati — dokumentasikan alasannya singkat di komentar HTML (`<!-- Pricing card dilewati, produk kami dijual satuan -->`).

### 🧩 Cek Pemahaman

**1. Kenapa paket TENGAH pada pricing card biasanya ditonjolkan secara visual (warna beda, sedikit lebih besar)?**
- a) Kebetulan saja, tidak ada alasan khusus
- b) Price anchoring — mengarahkan perhatian pengunjung ke satu opsi tertentu, biasanya yang paling menguntungkan bagi bisnis
- c) Supaya halaman terlihat simetris
- d) Wajib menurut standar desain web

**2. Class Tailwind `scale-105` berfungsi untuk...**
- a) Menambah 105 piksel ke lebar elemen
- b) Membuat elemen 5% lebih besar dari ukuran normalnya (transform: scale)
- c) Mengubah warna elemen
- d) Menambah shadow

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — price anchoring adalah teknik psikologi harga: menonjolkan satu opsi (biasanya paket menengah yang paling menguntungkan bisnis) membuat pengunjung lebih cenderung memilihnya dibanding membandingkan semua opsi secara netral.
2. **b)** — `scale-105` setara `transform: scale(1.05)`, membesarkan elemen 5% dari ukuran aslinya tanpa mengubah ukuran elemen lain di sekitarnya.

</details>

> 🎯 **Milestone 6:** Kalian paham pola pricing card dan price anchoring, dan sudah menerapkannya (atau mendokumentasikan kenapa tidak relevan) di project UMKM kalian.

---

## ➡️ Lanjut ke Bagian 7

Sekarang kita bahas pola yang membangun kepercayaan lebih jauh: testimonial dari pelanggan.

**[Lanjut ke Bagian 7: Testimonial Pattern →](view.html?file=materi/week-05/materi-7.md)**

[← Kembali ke Bagian 5](view.html?file=materi/week-05/materi-5.md) | [Daftar Isi](view.html?file=materi/week-05/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 5, Bagian 6/11</i></p>
