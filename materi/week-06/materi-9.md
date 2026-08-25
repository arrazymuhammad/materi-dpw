📍 **Bagian 9 dari 11** — Minggu 6: HTML & CSS Lanjutan: Antarmuka Halaman Admin/Manage
[← Bagian 8](view.html?file=materi/week-06/materi-8.md) | [Daftar Isi](view.html?file=materi/week-06/materi.md)

---

# LANGKAH 9 — DASHBOARD STATS CARDS (30 menit)

## Kenapa Halaman Dashboard Butuh "Ringkasan Angka"

Saat pemilik usaha membuka halaman admin, pertanyaan pertama mereka biasanya: "Bagaimana kondisi bisnis SEKARANG, sekilas?" — bukan langsung menyelami tabel detail. Stats card menjawab ini: kartu-kartu kecil dengan SATU angka besar dan label, ditempatkan di ATAS halaman Dashboard, memberi gambaran cepat sebelum mendalami detail.

## Struktur Stats Card

```html
<main class="flex-grow p-6">
  <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
      <p class="text-gray-500 dark:text-gray-400 text-sm mb-1">Total Produk</p>
      <p class="text-3xl font-bold text-primary dark:text-secondary">12</p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
      <p class="text-gray-500 dark:text-gray-400 text-sm mb-1">Stok Habis</p>
      <p class="text-3xl font-bold text-red-600 dark:text-red-400">2</p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
      <p class="text-gray-500 dark:text-gray-400 text-sm mb-1">Kategori Produk</p>
      <p class="text-3xl font-bold text-primary dark:text-secondary">4</p>
    </div>

  </div>

  <!-- tabel produk atau ringkasan lain di bawah -->
</main>
```

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;">
<div style="background:white;border-radius:8px;box-shadow:0 4px 6px rgba(0,0,0,0.1);padding:16px;">
<p style="color:#888;font-size:0.85rem;margin:0 0 4px 0;">Total Produk</p>
<p style="font-size:1.75rem;font-weight:700;color:#6f4e37;margin:0;">12</p>
</div>
<div style="background:white;border-radius:8px;box-shadow:0 4px 6px rgba(0,0,0,0.1);padding:16px;">
<p style="color:#888;font-size:0.85rem;margin:0 0 4px 0;">Stok Habis</p>
<p style="font-size:1.75rem;font-weight:700;color:#dc2626;margin:0;">2</p>
</div>
<div style="background:white;border-radius:8px;box-shadow:0 4px 6px rgba(0,0,0,0.1);padding:16px;">
<p style="color:#888;font-size:0.85rem;margin:0 0 4px 0;">Kategori</p>
<p style="font-size:1.75rem;font-weight:700;color:#6f4e37;margin:0;">4</p>
</div>
</div>
</div>

## Menambahkan Ikon ke Stats Card (Variasi Lebih Menarik)

```html
<div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 flex items-center gap-4">
  <div class="text-3xl">☕</div>
  <div>
    <p class="text-gray-500 dark:text-gray-400 text-sm mb-1">Total Produk</p>
    <p class="text-2xl font-bold text-primary dark:text-secondary">12</p>
  </div>
</div>
```

Pola `flex items-center gap-4` menyejajarkan ikon besar di kiri dengan teks di kanan — variasi visual yang sedikit lebih hidup dibanding angka polos.

## Angka Ini Juga Masih "Manual" — Konsisten dengan Prinsip Minggu Ini

Sama seperti form Edit di Bagian 8, angka "12", "2", "4" di atas DIHITUNG MANUAL oleh kalian sendiri (hitung berapa produk yang kalian punya di katalog) dan ditulis langsung di HTML. Nanti setelah database ada (**W12+**), angka ini bisa dihitung OTOMATIS oleh query (`COUNT(*)` di SQL, akan dipelajari nanti) — tapi untuk sekarang, tampilan visualnya sudah benar dan siap.

## Latihan Cepat (Project Personal)

Opsional — kalau tertarik, bikin 2-3 stats card fiktif untuk "dashboard blog" (Total Postingan, Draft, Terbit).

## Terapkan ke Project Kamu

**Coba sekarang**, isi `admin/dashboard.html` project UMKM kalian dengan minimal 3 stats card yang relevan (Total Produk, Stok Habis, Kategori, atau angka lain yang masuk akal untuk usaha kalian) — hitung angkanya manual sesuai data produk kalian sendiri.

### 🧩 Cek Pemahaman

**1. Kenapa stats card ditempatkan di ATAS halaman Dashboard, sebelum tabel detail?**
- a) Supaya halaman terlihat lebih panjang
- b) Memberi gambaran cepat kondisi bisnis sebelum pengguna mendalami detail tabel
- c) Wajib menurut standar dashboard
- d) Supaya loading lebih cepat

**2. Kenapa angka di stats card minggu ini masih dihitung manual, bukan otomatis?**
- a) Karena Tailwind tidak mendukung penghitungan otomatis
- b) Karena penghitungan otomatis butuh query database (SQL), topik yang baru dipelajari mulai W12+
- c) Karena itu keterbatasan permanen
- d) Karena JavaScript belum diinstal

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — stats card memberi ringkasan cepat ("bagaimana kondisi sekarang?") sebelum pengguna perlu menyelami detail satu-satu di tabel, menghemat waktu pemindaian.
2. **b)** — penghitungan otomatis (misal `COUNT(*)` di SQL) membutuhkan koneksi database, yang baru dipelajari mulai W12 (Mengenal Database) dan W13 (PDO); untuk sekarang angka dihitung manual sesuai data yang ada.

</details>

> 🎯 **Milestone 9:** Dashboard admin project UMKM kalian sekarang punya ringkasan angka yang informatif di bagian atas.

---

## ➡️ Lanjut ke Bagian 10

Semua halaman admin sudah dibangun terpisah. Sekarang saatnya menyatukan semuanya jadi area admin yang koheren dan konsisten.

**[Lanjut ke Bagian 10: Menyatukan Halaman Admin →](view.html?file=materi/week-06/materi-10.md)**

[← Kembali ke Bagian 8](view.html?file=materi/week-06/materi-8.md) | [Daftar Isi](view.html?file=materi/week-06/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 6, Bagian 9/11</i></p>
