📍 **Bagian 6 dari 11** — Minggu 10: JavaScript Lanjutan: Array, Object, Render List, Search/Filter & Fetch API/JSON
[← Bagian 5](view.html?file=materi/week-10/materi-5.md) | [Daftar Isi](view.html?file=materi/week-10/materi.md)

---

# LANGKAH 6 — FITUR FILTER KATEGORI (35 menit)

## HTML: Tombol Filter per Kategori

```html
<div class="flex flex-wrap gap-2 mb-6">
  <button class="filter-btn active px-4 py-2 rounded-full bg-primary text-white" data-kategori="semua">Semua</button>
  <button class="filter-btn px-4 py-2 rounded-full bg-gray-200 dark:bg-gray-700" data-kategori="Kopi Susu">Kopi Susu</button>
  <button class="filter-btn px-4 py-2 rounded-full bg-gray-200 dark:bg-gray-700" data-kategori="Kopi Hitam">Kopi Hitam</button>
  <button class="filter-btn px-4 py-2 rounded-full bg-gray-200 dark:bg-gray-700" data-kategori="Non-Kopi">Non-Kopi</button>
  <button class="filter-btn px-4 py-2 rounded-full bg-gray-200 dark:bg-gray-700" data-kategori="Snack">Snack</button>
</div>
```

Ingat `data-*` attribute dari **W09 Bagian 3** — `data-kategori` menyimpan NAMA KATEGORI yang harus disaring saat tombol itu diklik.

## JavaScript: Logika Filter

```js
const filterButtons = document.querySelectorAll(".filter-btn");

filterButtons.forEach(function (tombol) {
  tombol.addEventListener("click", function () {
    // Pola "reset semua, aktifkan satu" dari W09 Bagian 3
    filterButtons.forEach(function (btn) {
      btn.classList.remove("active", "bg-primary", "text-white");
      btn.classList.add("bg-gray-200", "dark:bg-gray-700");
    });
    tombol.classList.add("active", "bg-primary", "text-white");
    tombol.classList.remove("bg-gray-200", "dark:bg-gray-700");

    const kategoriDipilih = tombol.dataset.kategori;

    if (kategoriDipilih === "semua") {
      renderProduk(dataProduk); // tampilkan SEMUA
    } else {
      const hasilFilter = dataProduk.filter(function (produk) {
        return produk.kategori === kategoriDipilih;
      });
      renderProduk(hasilFilter);
    }
  });
});
```

Perhatikan LAGI: `renderProduk` (dari Bagian 4) dipakai ULANG di sini — SATU function render, dipakai untuk MENAMPILKAN SEMUA data, HASIL SEARCH (Bagian 5), MAUPUN HASIL FILTER (di sini). Ini bukan kebetulan — inilah TEPAT alasan kenapa kita PISAHKAN "logika mengolah data" (filter, search) dari "logika menampilkan data" (render) sejak awal.

👁️ **Sebelum/Sesudah klik "Kopi Susu":**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<div style="display:flex;gap:8px;margin-bottom:12px;flex-wrap:wrap;">
<span style="background:#6f4e37;color:white;padding:6px 14px;border-radius:9999px;font-size:0.85rem;">Semua</span>
<span style="background:#e5e7eb;padding:6px 14px;border-radius:9999px;font-size:0.85rem;">Kopi Susu (diklik →)</span>
<span style="background:#e5e7eb;padding:6px 14px;border-radius:9999px;font-size:0.85rem;">Non-Kopi</span>
</div>
<p><strong>Hasil:</strong> Kopi Susu Gula Aren, Es Kopi Kenangan (cuma 2, sesuai kategori "Kopi Susu")</p>
</div>

## Masalah: Bagaimana Kalau Search DAN Filter Dipakai Bersamaan?

Ini pertanyaan bagus yang mungkin sudah kalian pikirkan — untuk SEMESTER INI, kita jaga sederhana: search dan filter bekerja **independen** (memakai salah satu akan me-reset yang lain). Menggabungkan KEDUANYA secara bersamaan (search DAN filter aktif sekaligus) butuh menyimpan STATE (kata kunci DAN kategori aktif) secara terpisah, lalu menggabungkan keduanya — pengembangan lanjutan yang BOLEH kalian eksplorasi MANDIRI sebagai bonus, tapi TIDAK WAJIB untuk semester ini.

## Latihan Cepat (Project Personal)

**Coba sekarang**, tambahkan tombol filter kategori ke `dataHobi` di `blog-pribadi.html` (misalnya filter berdasarkan `kategori`: Seni/Teknologi/Olahraga).

## Terapkan ke Project Kamu

**Coba sekarang**, tambahkan tombol filter kategori ke `katalog.html` project UMKM kalian, sesuai kategori produk yang kalian punya — pastikan klik tombol kategori APAPUN benar-benar menyaring produk yang ditampilkan.

### 🧩 Cek Pemahaman

**1. Kenapa function `renderProduk` bisa dipakai ULANG untuk search (Bagian 5) DAN filter (bagian ini) tanpa perlu ditulis ulang?**
- a) Kebetulan saja kodenya mirip
- b) `renderProduk` dirancang menerima array APAPUN sebagai parameter — logika "mengolah data" (search/filter) dipisahkan dari "menampilkan data" (render)
- c) JavaScript mewajibkan satu function render per halaman
- d) Karena keduanya memakai event yang sama

**2. Untuk semester ini, bagaimana perilaku fitur search dan filter kategori saat dipakai bersamaan?**
- a) Otomatis tergabung secara sempurna
- b) Bekerja independen — memakai salah satu akan me-reset yang lain (menggabungkan keduanya adalah pengembangan lanjutan opsional)
- c) Akan menyebabkan error
- d) Fitur filter otomatis nonaktif kalau search dipakai

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — pemisahan tanggung jawab yang jelas (data processing vs rendering) membuat `renderProduk` jadi "alat" generik yang bisa dipakai berkali-kali dengan data hasil olahan APAPUN, sesuai prinsip refactoring dari W09 Bagian 7.
2. **b)** — untuk cakupan semester ini, search dan filter dijaga sederhana dan independen; menggabungkan keduanya secara bersamaan butuh manajemen state tambahan yang menjadi pengembangan opsional di luar cakupan wajib.

</details>

> 🎯 **Milestone 6:** Katalog project UMKM kalian sekarang punya filter kategori yang berfungsi, memakai ULANG function render yang sama dengan fitur search.

---

## ➡️ Lanjut ke Bagian 7

Satu fitur lagi untuk melengkapi pengalaman katalog interaktif: mengurutkan produk berdasarkan harga.

**[Lanjut ke Bagian 7: Fitur Sort Harga →](view.html?file=materi/week-10/materi-7.md)**

[← Kembali ke Bagian 5](view.html?file=materi/week-10/materi-5.md) | [Daftar Isi](view.html?file=materi/week-10/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 10, Bagian 6/11</i></p>
