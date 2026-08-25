📍 **Bagian 5 dari 11** — Minggu 10: JavaScript Lanjutan: Array, Object, Render List, Search/Filter & Fetch API/JSON
[← Bagian 4](view.html?file=materi/week-10/materi-4.md) | [Daftar Isi](view.html?file=materi/week-10/materi.md)

---

# LANGKAH 5 — FITUR SEARCH (35 menit)

## HTML: Kotak Pencarian

```html
<div class="mb-6">
  <input
    type="search"
    id="search-produk"
    placeholder="Cari produk..."
    class="w-full max-w-md border border-gray-300 dark:border-gray-600 dark:bg-gray-800 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary"
  >
</div>
```

Ingat `type="search"` dari **W02 Bagian 7** — tipe input khusus untuk pencarian.

## JavaScript: Filter Berdasarkan Kata Kunci

```js
const inputSearch = document.querySelector("#search-produk");

inputSearch.addEventListener("input", function () {
  const kataKunci = inputSearch.value.toLowerCase(); // ubah jadi huruf kecil semua

  const hasilPencarian = dataProduk.filter(function (produk) {
    return produk.nama.toLowerCase().includes(kataKunci);
  });

  renderProduk(hasilPencarian); // pakai LAGI function render dari Bagian 4!
});
```

Perhatikan KEINDAHAN pola ini: `renderProduk` (Bagian 4) DIRANCANG menerima array APAPUN sebagai parameter — sekarang kita panggil dengan `hasilPencarian` (array yang SUDAH DISARING), bukan `dataProduk` asli. Kita TIDAK perlu menulis ULANG logika render — cukup PAKAI ULANG function yang sudah ada dengan DATA BERBEDA. Ini contoh KONKRET manfaat refactoring dari **W09 Bagian 7**.

## Membedah Method yang Dipakai

| Method | Fungsi |
|--------|--------|
| `.toLowerCase()` | Ubah teks jadi huruf kecil semua — supaya pencarian TIDAK case-sensitive ("Kopi" dan "kopi" dianggap sama) |
| `.includes(kataKunci)` | Cek apakah SATU STRING mengandung teks TERTENTU di dalamnya (bukan harus sama PERSIS) |
| `input` event | Terpicu SETIAP kali nilai input berubah SAAT DIKETIK (real-time), beda dari `change` yang baru terpicu setelah selesai (ingat tabel event **W07 Bagian 9**) |

⚠️ **Kenapa `.toLowerCase()` dipakai di KEDUA sisi** (`inputSearch.value.toLowerCase()` DAN `produk.nama.toLowerCase()`)? Karena kita membandingkan DUA teks — kalau cuma SATU sisi yang di-lowercase, perbandingan tetap bisa gagal (misal pengguna ketik "kopi" huruf kecil, tapi nama produk "Kopi Susu" huruf besar di awal — tanpa `.toLowerCase()` di KEDUA sisi, `.includes()` akan mengembalikan `false` padahal seharusnya cocok).

👁️ **Sebelum/Sesudah mengetik "kopi":**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<p><strong>Sebelum diketik (5 produk tampil):</strong> Kopi Susu Gula Aren, Americano, Es Kopi Kenangan, Matcha Latte, Roti Bakar Coklat</p>
<p><strong>Setelah mengetik "kopi" (cuma yang mengandung "kopi" tampil):</strong> Kopi Susu Gula Aren, Es Kopi Kenangan</p>
<p style="color:#888;font-size:0.85rem;">↑ "Americano", "Matcha Latte", "Roti Bakar Coklat" hilang sementara karena namanya tidak mengandung kata "kopi"</p>
</div>

## Menampilkan Pesan "Tidak Ditemukan"

```js
function renderProduk(daftarProduk) {
  const container = document.querySelector("#katalog-container");
  if (!container) return;

  container.innerHTML = "";

  if (daftarProduk.length === 0) {
    container.innerHTML = `<p class="text-gray-500 col-span-full text-center py-8">Produk tidak ditemukan.</p>`;
    return;
  }

  daftarProduk.forEach(function (produk) {
    // ...kode render kartu, sama seperti Bagian 4...
  });
}
```

Pengalaman pengguna yang baik: kalau HASIL SEARCH kosong, jangan biarkan halaman terlihat "rusak" (kosong tanpa penjelasan) — beri pesan jelas. `col-span-full` (Tailwind) membuat pesan itu melebar penuh di dalam grid, bukan cuma satu kolom sempit.

## Latihan Cepat (Project Personal)

**Coba sekarang**, tambahkan search box ke `blog-pribadi.html` untuk mencari `dataHobi`, pakai pola yang sama.

## Terapkan ke Project Kamu

**Coba sekarang**, tambahkan search box lengkap ke `katalog.html` project UMKM kalian — pastikan mengetik kata kunci APAPUN langsung menyaring produk secara real-time, dan tampilkan pesan "Produk tidak ditemukan" kalau hasilnya kosong.

### 🧩 Cek Pemahaman

**1. Kenapa event `input` dipakai (bukan `change`) untuk fitur search real-time?**
- a) `input` lebih cepat dieksekusi komputer
- b) `input` terpicu SETIAP kali nilai berubah saat mengetik, sementara `change` baru terpicu setelah selesai (misal pindah fokus)
- c) `change` tidak berfungsi untuk teks
- d) Tidak ada beda

**2. Kenapa `.toLowerCase()` perlu diterapkan pada KEDUA sisi perbandingan (kata kunci DAN nama produk)?**
- a) Supaya kode terlihat lebih rapi
- b) Supaya pencarian tidak case-sensitive; kalau cuma satu sisi yang diubah, perbandingan bisa gagal padahal seharusnya cocok
- c) Wajib menurut sintaks JavaScript
- d) Tidak ada alasan khusus

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `input` cocok untuk pencarian REAL-TIME karena bereaksi setiap kali karakter diketik/dihapus; `change` baru bereaksi setelah pengguna selesai berinteraksi dengan field (misal blur/pindah fokus).
2. **b)** — kalau kata kunci pengguna huruf kecil tapi nama produk ada huruf besar (atau sebaliknya), perbandingan `.includes()` akan gagal cocok kecuali KEDUA sisi diseragamkan ke huruf kecil terlebih dulu.

</details>

> 🎯 **Milestone 5:** Katalog project UMKM kalian sekarang punya fitur pencarian real-time yang benar-benar berfungsi.

---

## ➡️ Lanjut ke Bagian 6

Sekarang kita tambahkan cara lain menyaring produk: filter berdasarkan kategori.

**[Lanjut ke Bagian 6: Fitur Filter Kategori →](view.html?file=materi/week-10/materi-6.md)**

[← Kembali ke Bagian 4](view.html?file=materi/week-10/materi-4.md) | [Daftar Isi](view.html?file=materi/week-10/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 10, Bagian 5/11</i></p>
