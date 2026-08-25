📍 **Bagian 7 dari 11** — Minggu 6: HTML & CSS Lanjutan: Antarmuka Halaman Admin/Manage
[← Bagian 6](view.html?file=materi/week-06/materi-6.md) | [Daftar Isi](view.html?file=materi/week-06/materi.md)

---

# LANGKAH 7 — FORM TAMBAH PRODUK (40 menit)

## Merancang Form Berdasarkan Skema Data

Ingat `PROJECT_BRIEF.md` dari **W01** — skema tabel `produk` sudah didefinisikan sejak awal semester: `id`, `nama`, `kategori`, `harga`, `deskripsi`, `gambar`. Form Tambah Produk HARUS punya field untuk SETIAP kolom itu (kecuali `id`, yang nanti dibuat otomatis oleh database di W12) — ini bukti nyata kenapa perencanaan skema data di awal semester penting: form kalian sekarang tinggal "mengikuti" struktur yang sudah direncanakan, bukan menebak-nebak field apa yang dibutuhkan.

## Struktur Form Tambah Produk

```html
<main class="flex-grow p-6">
  <h1 class="text-2xl font-bold mb-6">Tambah Produk Baru</h1>

  <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 max-w-2xl">
    <form action="#" method="POST" class="flex flex-col gap-4">

      <p>
        <label for="nama" class="block font-semibold mb-1">Nama Produk</label><br>
        <input type="text" id="nama" name="nama" required minlength="3" placeholder="contoh: Kopi Susu Gula Aren"
          class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
      </p>

      <p>
        <label for="kategori" class="block font-semibold mb-1">Kategori</label><br>
        <select id="kategori" name="kategori" required
          class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
          <option value="">-- Pilih Kategori --</option>
          <option value="kopi-susu">Kopi Susu</option>
          <option value="kopi-hitam">Kopi Hitam</option>
          <option value="non-kopi">Non-Kopi</option>
          <option value="snack">Snack</option>
        </select>
      </p>

      <p>
        <label for="harga" class="block font-semibold mb-1">Harga (Rp)</label><br>
        <input type="number" id="harga" name="harga" required min="0" step="500" placeholder="contoh: 18000"
          class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
      </p>

      <p>
        <label for="deskripsi" class="block font-semibold mb-1">Deskripsi</label><br>
        <textarea id="deskripsi" name="deskripsi" rows="3" required minlength="10"
          class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
      </p>

      <p>
        <label for="gambar" class="block font-semibold mb-1">Gambar Produk</label><br>
        <input type="file" id="gambar" name="gambar" accept="image/*"
          class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2">
      </p>

      <p class="flex gap-3">
        <button type="submit" class="bg-primary text-white px-4 py-2 rounded-lg transition-colors duration-200 hover:bg-secondary">Simpan Produk</button>
        <a href="produk.html" class="bg-gray-200 dark:bg-gray-700 px-4 py-2 rounded-lg transition-colors duration-200 hover:bg-gray-300 dark:hover:bg-gray-600 inline-block">Batal</a>
      </p>

    </form>
  </div>
</main>
```

## Input Type Baru: `number` dan `file`

| Tipe | Fungsi | Atribut Penting |
|------|--------|-------------------|
| `type="number"` | Angka saja, dengan tombol +/- di beberapa browser | `min="0"` (tidak boleh negatif), `step="500"` (kelipatan yang masuk akal untuk harga Rupiah) |
| `type="file"` | Upload file | `accept="image/*"` membatasi pemilihan HANYA file gambar (browser otomatis memfilter tampilan file picker) |

⚠️ **Catatan penting soal `type="file"`:** untuk sekarang, ini CUMA tampilan pemilih file — belum ada logika yang benar-benar MENGUNGGAH gambar ke server (itu butuh PHP, dibahas nanti di blok W11-W14). Anggap ini "janji visual" dari apa yang akan berfungsi nanti.

## Tombol "Batal" sebagai Link, Bukan Button

Perhatikan tombol "Batal" adalah `<a href="produk.html">`, bukan `<button>` — karena fungsinya BERPINDAH kembali ke halaman daftar produk (bukan melakukan aksi submit/proses apapun). Konsisten dengan aturan `<a>` vs `<button>` yang terus kita pegang sejak W02.

**👁️ Hasil di Browser** (form dipersingkat untuk preview):

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<div style="background:white;border-radius:8px;box-shadow:0 4px 6px rgba(0,0,0,0.1);padding:20px;max-width:320px;">
<label style="display:block;font-weight:600;margin-bottom:4px;font-size:0.9rem;">Nama Produk</label>
<input type="text" style="width:100%;border:1px solid #ccc;border-radius:8px;padding:6px;margin-bottom:10px;box-sizing:border-box;">
<label style="display:block;font-weight:600;margin-bottom:4px;font-size:0.9rem;">Kategori</label>
<select style="width:100%;border:1px solid #ccc;border-radius:8px;padding:6px;margin-bottom:10px;">
<option>-- Pilih Kategori --</option>
</select>
<label style="display:block;font-weight:600;margin-bottom:4px;font-size:0.9rem;">Harga (Rp)</label>
<input type="number" style="width:100%;border:1px solid #ccc;border-radius:8px;padding:6px;margin-bottom:12px;box-sizing:border-box;">
<button type="button" style="background:#6f4e37;color:white;padding:8px 16px;border:none;border-radius:8px;">Simpan Produk</button>
</div>
</div>

## Latihan Cepat (Project Personal)

Opsional — kalau tertarik, bikin form "Tambah Postingan Blog Baru" (judul, kategori, isi, gambar) dengan pola yang sama.

## Terapkan ke Project Kamu

**Coba sekarang**, buat `admin/tambah-produk.html` (di dalam layout sidebar dari Bagian 2) dengan form lengkap sesuai skema `PROJECT_BRIEF.md` kalian.

### 🧩 Cek Pemahaman

**1. Kenapa form Tambah Produk HARUS punya field yang sesuai skema tabel `produk` dari `PROJECT_BRIEF.md` (nama, kategori, harga, deskripsi, gambar)?**
- a) Kebetulan saja
- b) Form adalah representasi visual dari data yang nanti akan disimpan ke database — field-nya harus cocok dengan struktur data yang direncanakan
- c) Tailwind mewajibkan field tertentu
- d) HTML5 punya field wajib untuk form produk

**2. Kenapa `type="file"` di form ini belum benar-benar bisa "menyimpan" gambar ke server?**
- a) Karena browser tidak mendukung upload file
- b) Karena logika mengunggah file ke server butuh PHP, yang baru dipelajari mulai blok W11-W14
- c) Karena atribut `accept` belum benar
- d) Karena file terlalu besar

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — form adalah antarmuka untuk mengisi data yang nantinya (mulai W12-14) akan benar-benar tersimpan ke database sesuai skema yang sudah direncanakan sejak W01.
2. **b)** — `type="file"` di HTML murni cuma menyediakan UI pemilihan file; logika mengunggah dan menyimpannya ke server butuh kode server-side (PHP), bagian dari blok W11-W14.

</details>

> 🎯 **Milestone 7:** Project UMKM kalian punya form Tambah Produk yang lengkap sesuai skema data, siap "dihidupkan" nanti.

---

## ➡️ Lanjut ke Bagian 8

Sekarang kita bangun form Edit — hampir identik dengan Tambah Produk, tapi dengan satu perbedaan penting: datanya sudah TERISI sebelumnya.

**[Lanjut ke Bagian 8: Form Edit Produk →](view.html?file=materi/week-06/materi-8.md)**

[← Kembali ke Bagian 6](view.html?file=materi/week-06/materi-6.md) | [Daftar Isi](view.html?file=materi/week-06/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 6, Bagian 7/11</i></p>
