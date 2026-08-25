📍 **Bagian 8 dari 11** — Minggu 5: Advanced HTML & CSS: Membangun Website Multi-Halaman
[← Bagian 7](view.html?file=materi/week-05/materi-7.md) | [Daftar Isi](view.html?file=materi/week-05/materi.md)

---

# LANGKAH 8 — CALL-TO-ACTION PATTERN (25 menit)

## Apa itu CTA dan Kenapa Setiap Halaman Butuh Satu

**Call-to-Action (CTA)** adalah ajakan eksplisit untuk pengunjung melakukan LANGKAH SELANJUTNYA — "Pesan Sekarang", "Hubungi Kami", "Lihat Menu Lengkap". Tanpa CTA yang jelas, pengunjung yang sudah tertarik seringkali TIDAK TAHU harus berbuat apa selanjutnya, dan akhirnya pergi begitu saja. Ini kesalahan bisnis yang sangat umum — konten bagus tapi tidak ada arah jelas "lalu harus apa?".

## CTA Section: Pola Penuh Perhatian

```html
<section class="bg-primary dark:bg-gray-800 text-white text-center py-12 px-4 rounded-lg my-12">
  <h2 class="text-2xl md:text-3xl font-bold mb-3">Siap Menikmati Kopi Terbaik di Ketapang?</h2>
  <p class="mb-6 opacity-90">Kunjungi kedai kami hari ini atau hubungi untuk pemesanan grup.</p>
  <div class="flex flex-col md:flex-row gap-4 justify-center">
    <a href="katalog.html" class="bg-white text-primary px-6 py-3 rounded-lg font-semibold transition-colors duration-200 hover:bg-gray-100">Lihat Menu</a>
    <a href="kontak.html" class="bg-secondary text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-200 hover:bg-opacity-90">Hubungi Kami</a>
  </div>
</section>
```

Perhatikan pola ini: **latar belakang kontras** (warna solid berbeda dari section sekitarnya) membuat CTA "menonjol" secara visual dari konten lain — mata pengunjung otomatis tertarik ke sana. Ditempatkan di TENGAH atau AKHIR halaman, biasanya setelah pengunjung sudah membaca cukup informasi untuk siap mengambil keputusan.

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<div style="background:#6f4e37;color:white;text-align:center;padding:32px 16px;border-radius:8px;">
<h2 style="margin:0 0 8px 0;">Siap Menikmati Kopi Terbaik di Ketapang?</h2>
<p style="margin:0 0 16px 0;opacity:0.9;">Kunjungi kedai kami hari ini atau hubungi untuk pemesanan grup.</p>
<div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
<span style="background:white;color:#6f4e37;padding:10px 20px;border-radius:8px;font-weight:600;">Lihat Menu</span>
<span style="background:#c9a876;color:white;padding:10px 20px;border-radius:8px;font-weight:600;">Hubungi Kami</span>
</div>
</div>
</div>

## Prinsip CTA yang Efektif

1. **Teks tombol spesifik, bukan generik** — "Lihat Menu Lengkap" jauh lebih baik daripada cuma "Klik Di Sini" (pengunjung tahu PERSIS apa yang akan terjadi kalau diklik)
2. **Satu CTA utama per section** — terlalu banyak pilihan CTA sekaligus justru membingungkan pengunjung ("paradox of choice")
3. **Kontras visual tinggi** — CTA harus jadi elemen paling menarik perhatian di sekitarnya
4. **Ditempatkan di titik keputusan alami** — setelah pengunjung membaca info produk (di halaman Detail Produk), setelah testimoni (di Beranda), dst

## CTA Mini di Dalam Card (Bukan Cuma Section Besar)

CTA tidak selalu berupa section besar — card produk juga sebaiknya punya CTA mini:

```html
<article class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4">
  <img src="..." alt="..." class="w-full h-40 object-cover rounded-md mb-3">
  <h3 class="font-semibold">Kopi Susu Gula Aren</h3>
  <p class="mb-3">Rp 18.000</p>
  <a href="detail-produk.html" class="text-primary dark:text-secondary font-semibold hover:underline">Lihat Detail →</a>
</article>
```

Tanda panah (`→`) di akhir teks link adalah trik visual sederhana tapi efektif — memberi sinyal "ini akan membawamu ke tempat lain", memperkuat sifat CTA-nya.

## Latihan Cepat (Project Personal)

**Coba sekarang**, tambahkan CTA section ke `blog-pribadi.html` mengajak pengunjung menghubungi kalian:
```html
<section class="bg-aksen text-white text-center py-10 px-4 rounded-lg my-8">
  <h2 class="text-xl font-bold mb-2">Tertarik Kolaborasi Proyek?</h2>
  <a href="#kontak" class="inline-block bg-white text-aksen px-5 py-2 rounded-lg font-semibold mt-2">Hubungi Saya</a>
</section>
```

## Terapkan ke Project Kamu

**Coba sekarang**, tambahkan MINIMAL 2 CTA ke project UMKM kalian:
1. Satu CTA section besar di `index.html` (mengarah ke Katalog atau Kontak).
2. CTA mini ("Lihat Detail →") di tiap card produk `katalog.html`, mengarah ke `detail-produk.html`.

### 🧩 Cek Pemahaman

**1. Kenapa teks CTA "Lihat Menu Lengkap" lebih baik dibanding "Klik Di Sini"?**
- a) Lebih pendek
- b) Lebih spesifik — pengunjung tahu persis apa yang akan terjadi setelah diklik
- c) Warnanya lebih menarik
- d) Tidak ada bedanya

**2. Apa yang dimaksud "paradox of choice" dalam konteks CTA?**
- a) Semakin banyak pilihan CTA sekaligus, semakin mudah pengunjung memutuskan
- b) Terlalu banyak pilihan CTA sekaligus justru membingungkan dan menghambat keputusan pengunjung
- c) CTA tidak pernah membingungkan pengunjung
- d) Istilah untuk warna CTA yang kontras

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — teks spesifik menghilangkan keraguan tentang apa yang akan terjadi, membuat pengunjung lebih percaya diri mengklik.
2. **b)** — semakin banyak pilihan CTA yang bersaing dalam satu ruang, semakin sulit pengunjung memutuskan mana yang harus diklik, sering berujung tidak mengklik apapun.

</details>

> 🎯 **Milestone 8:** Project UMKM kalian punya CTA yang jelas dan mengarahkan pengunjung ke langkah selanjutnya, baik di level halaman (section besar) maupun level card (link "Lihat Detail").

---

## ➡️ Lanjut ke Bagian 9

Sekarang kita rapikan footer — bagian yang sering diremehkan padahal muncul di SETIAP halaman.

**[Lanjut ke Bagian 9: Footer Lengkap →](view.html?file=materi/week-05/materi-9.md)**

[← Kembali ke Bagian 7](view.html?file=materi/week-05/materi-7.md) | [Daftar Isi](view.html?file=materi/week-05/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 5, Bagian 8/11</i></p>
