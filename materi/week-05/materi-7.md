📍 **Bagian 7 dari 11** — Minggu 5: Advanced HTML & CSS: Membangun Website Multi-Halaman
[← Bagian 6](view.html?file=materi/week-05/materi-6.md) | [Daftar Isi](view.html?file=materi/week-05/materi.md)

---

# LANGKAH 7 — TESTIMONIAL PATTERN (30 menit)

## Kenapa Testimoni Sangat Berpengaruh

Ini prinsip psikologi yang disebut **social proof** — manusia cenderung mempercayai pilihan yang sudah divalidasi orang lain. Testimoni pelanggan (dengan foto/nama) jauh lebih meyakinkan dibanding klaim usaha itu sendiri ("kopi kami paling enak!") — karena datang dari sumber yang dianggap netral.

## Struktur Card Testimonial

```html
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

  <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
    <div class="text-secondary text-lg mb-2" aria-label="Rating 5 dari 5 bintang">★★★★★</div>
    <blockquote class="text-gray-700 dark:text-gray-300 mb-4 italic">"Kopi susu gula arennya juara! Selalu jadi andalan tiap pagi sebelum kerja."</blockquote>
    <p class="font-semibold m-0">Budi Santoso</p>
    <p class="text-sm text-gray-500 dark:text-gray-400 m-0">Pelanggan Setia</p>
  </div>

  <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
    <div class="text-secondary text-lg mb-2" aria-label="Rating 5 dari 5 bintang">★★★★★</div>
    <blockquote class="text-gray-700 dark:text-gray-300 mb-4 italic">"Suasananya nyaman buat kerja remote, wifi kencang, dan baristanya ramah-ramah."</blockquote>
    <p class="font-semibold m-0">Siti Rahayu</p>
    <p class="text-sm text-gray-500 dark:text-gray-400 m-0">Pekerja Lepas</p>
  </div>

  <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
    <div class="text-secondary text-lg mb-2" aria-label="Rating 4 dari 5 bintang">★★★★☆</div>
    <blockquote class="text-gray-700 dark:text-gray-300 mb-4 italic">"Harga terjangkau untuk kualitas sekelas ini. Roti bakarnya juga enak!"</blockquote>
    <p class="font-semibold m-0">Andi Wijaya</p>
    <p class="text-sm text-gray-500 dark:text-gray-400 m-0">Mahasiswa</p>
  </div>

</div>
```

Perhatikan: `<blockquote>` dipakai untuk kutipan testimoni (ingat dari **W02 Bagian 3** — `<blockquote>` untuk kutipan panjang dari sumber lain, ini kutipan dari pelanggan). `aria-label` pada rating bintang penting untuk aksesibilitas — karakter `★` sendiri kalau dibaca screen reader tanpa konteks cuma terdengar "bintang bintang bintang bintang bintang", tidak jelas maknanya sebagai rating.

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1.5rem;margin:1rem 0;background:#f8fafc;">
<div style="background:white;border-radius:8px;box-shadow:0 4px 6px rgba(0,0,0,0.1);padding:16px;max-width:280px;">
<div style="color:#c9a876;font-size:1.1rem;margin-bottom:8px;">★★★★★</div>
<blockquote style="margin:0 0 8px 0;font-style:italic;color:#555;">"Kopi susu gula arennya juara! Selalu jadi andalan tiap pagi."</blockquote>
<p style="margin:0;font-weight:600;">Budi Santoso</p>
<p style="margin:0;font-size:0.85rem;color:#888;">Pelanggan Setia</p>
</div>
</div>

## Etika Testimoni: Jangan Karang Nama Orang Sungguhan

⚠️ **Penting untuk tugas kalian:** testimoni di project UMKM kalian (karena ini latihan, usaha kalian mungkin belum sungguhan punya pelanggan) BOLEH fiktif — tapi JANGAN pernah memakai nama, foto, atau kutipan ORANG SUNGGUHAN tanpa izin mereka (ini bisa jadi masalah etika/hukum serius di dunia kerja nanti — testimoni palsu yang diklaim asli adalah bentuk penipuan). Untuk latihan ini, gunakan nama fiktif yang jelas bukan tokoh publik/teman kalian yang bisa disalahartikan sebagai testimoni asli.

## Latihan Cepat (Project Personal)

**Coba sekarang**, tambahkan testimoni fiktif tentang "kerja sama tim" ke `blog-pribadi.html` (misalnya testimoni dari "teman kelompok tugas"):
```html
<div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
  <blockquote class="italic text-gray-700 dark:text-gray-300 mb-2">"Ahmad selalu tepat waktu dan enak diajak diskusi kalau ada tugas kelompok."</blockquote>
  <p class="font-semibold m-0">Teman Sekelas</p>
</div>
```

## Terapkan ke Project Kamu

**Coba sekarang**, tambahkan section Testimoni (minimal 3 card) di `index.html` project UMKM kalian, memakai nama fiktif yang jelas bukan orang sungguhan:
```html
<section class="mb-12">
  <h2 class="text-2xl font-semibold mb-4">Kata Pelanggan Kami</h2>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- 3 card testimoni -->
  </div>
</section>
```

### 🧩 Cek Pemahaman

**1. Prinsip psikologi apa yang membuat testimoni pelanggan efektif meyakinkan pengunjung baru?**
- a) Price anchoring
- b) Social proof — orang cenderung percaya pilihan yang sudah divalidasi orang lain
- c) Cascade CSS
- d) Mobile-first design

**2. Kenapa `aria-label` penting ditambahkan pada rating bintang (★★★★★)?**
- a) Supaya bintangnya terlihat lebih besar
- b) Tanpa konteks, screen reader cuma membaca simbol bintang berulang tanpa makna jelas sebagai rating
- c) Wajib menurut validasi HTML5
- d) Supaya SEO lebih baik

<details>
<summary>Lihat Jawaban</summary>

1. **b) Social proof** — manusia cenderung mempercayai pilihan yang sudah tervalidasi oleh orang lain, itu kenapa testimoni pelanggan (bukan klaim usaha sendiri) begitu efektif.
2. **b)** — tanpa `aria-label` yang menjelaskan konteks ("Rating 5 dari 5 bintang"), screen reader cuma membacakan simbol bintang berulang tanpa makna yang jelas bagi pengguna tunanetra.

</details>

> 🎯 **Milestone 7:** Project UMKM kalian punya section testimoni yang meyakinkan dengan minimal 3 card, memakai identitas fiktif yang jelas bukan orang sungguhan.

---

## ➡️ Lanjut ke Bagian 8

Sekarang kita bahas satu elemen kecil tapi sangat berpengaruh: tombol Call-to-Action yang mengarahkan pengunjung untuk mengambil langkah selanjutnya.

**[Lanjut ke Bagian 8: Call-to-Action Pattern →](view.html?file=materi/week-05/materi-8.md)**

[← Kembali ke Bagian 6](view.html?file=materi/week-05/materi-6.md) | [Daftar Isi](view.html?file=materi/week-05/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 5, Bagian 7/11</i></p>
