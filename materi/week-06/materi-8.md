📍 **Bagian 8 dari 11** — Minggu 6: HTML & CSS Lanjutan: Antarmuka Halaman Admin/Manage
[← Bagian 7](view.html?file=materi/week-06/materi-7.md) | [Daftar Isi](view.html?file=materi/week-06/materi.md)

---

# LANGKAH 8 — FORM EDIT PRODUK (25 menit)

## Edit = Tambah Produk, Tapi Sudah Terisi

Form Edit Produk secara STRUKTUR nyaris identik dengan Tambah Produk (Bagian 7) — bedanya cuma satu hal penting: field-nya sudah TERISI dengan data produk yang sedang diedit, memakai atribut `value`.

## Struktur Form Edit Produk

```html
<main class="flex-grow p-6">
  <h1 class="text-2xl font-bold mb-6">Edit Produk</h1>

  <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 max-w-2xl">
    <form action="#" method="POST" class="flex flex-col gap-4">

      <p>
        <label for="nama" class="block font-semibold mb-1">Nama Produk</label><br>
        <input type="text" id="nama" name="nama" required minlength="3" value="Kopi Susu Gula Aren"
          class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
      </p>

      <p>
        <label for="kategori" class="block font-semibold mb-1">Kategori</label><br>
        <select id="kategori" name="kategori" required
          class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
          <option value="kopi-susu" selected>Kopi Susu</option>
          <option value="kopi-hitam">Kopi Hitam</option>
          <option value="non-kopi">Non-Kopi</option>
          <option value="snack">Snack</option>
        </select>
      </p>

      <p>
        <label for="harga" class="block font-semibold mb-1">Harga (Rp)</label><br>
        <input type="number" id="harga" name="harga" required min="0" step="500" value="18000"
          class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
      </p>

      <p>
        <label for="deskripsi" class="block font-semibold mb-1">Deskripsi</label><br>
        <textarea id="deskripsi" name="deskripsi" rows="3" required minlength="10"
          class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">Espresso premium dipadukan dengan susu segar dan gula aren asli.</textarea>
      </p>

      <p>
        <label for="gambar" class="block font-semibold mb-1">Ganti Gambar (kosongkan jika tidak diubah)</label><br>
        <img src="../assets/img/kopi-susu-gula-aren.svg" alt="Gambar produk saat ini" class="w-20 h-20 object-cover rounded mb-2">
        <input type="file" id="gambar" name="gambar" accept="image/*"
          class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2">
      </p>

      <p class="flex gap-3">
        <button type="submit" class="bg-primary text-white px-4 py-2 rounded-lg transition-colors duration-200 hover:bg-secondary">Simpan Perubahan</button>
        <a href="produk.html" class="bg-gray-200 dark:bg-gray-700 px-4 py-2 rounded-lg transition-colors duration-200 hover:bg-gray-300 dark:hover:bg-gray-600 inline-block">Batal</a>
      </p>

    </form>
  </div>
</main>
```

## Tiga Perbedaan Kunci dari Form Tambah

| Elemen | Tambah Produk | Edit Produk |
|--------|-----------------|----------------|
| `<input type="text">` dst | Kosong | Ada atribut `value="..."` berisi data yang sudah ada |
| `<select>` | Opsi pertama kosong dipilih | Opsi yang SESUAI data produk diberi atribut `selected` |
| `<textarea>` | Kosong | Teks diletakkan DI ANTARA tag buka-tutup (`<textarea>...isi...</textarea>`), BUKAN pakai `value` (`<textarea>` tidak punya atribut `value`, beda dari `<input>`) |
| Bagian gambar | Cuma input file kosong | Ditambah PREVIEW gambar yang sudah ada, supaya admin tahu gambar sekarang seperti apa sebelum menggantinya |
| Tombol submit | "Simpan Produk" | "Simpan Perubahan" (teks berbeda, konteks berbeda) |

⚠️ **Kesalahan umum:** menulis `<textarea value="...">` — ini SALAH, `<textarea>` tidak mengenal atribut `value`. Isinya harus ditulis di ANTARA tag pembuka dan penutup.

## Kenapa Minggu Ini Data-nya "Hardcoded" (Ditulis Manual)

Perhatikan nilai `value="Kopi Susu Gula Aren"`, `value="18000"`, dst DITULIS MANUAL langsung di kode HTML — bukan diambil otomatis dari mana-mana. Ini keterbatasan lain dari HTML statis yang sudah kita bahas di **W05 Bagian 2**: form Edit ini SEHARUSNYA nanti otomatis terisi data produk yang MANA SAJA yang sedang diklik "Edit"-nya dari tabel — itu baru mungkin setelah PHP+database (**W11-W14**). Untuk sekarang, form ini adalah CONTOH TAMPILAN dari satu produk spesifik.

## Latihan Cepat (Project Personal)

Opsional — kalau tertarik, bikin form edit fiktif untuk salah satu postingan blog dari Bagian 7, dengan data pre-filled.

## Terapkan ke Project Kamu

**Coba sekarang**, buat `admin/edit-produk.html` project UMKM kalian — salin struktur dari `tambah-produk.html`, lalu isi semua field dengan `value`/`selected`/isi teks dari SALAH SATU produk kalian (pilih satu sebagai contoh).

### 🧩 Cek Pemahaman

**1. Bagaimana cara mengisi nilai default `<textarea>` (BUKAN pakai atribut `value` seperti `<input>`)?**
- a) `<textarea value="isi teks">`
- b) `<textarea>isi teks di antara tag buka-tutup</textarea>`
- c) `<textarea default="isi teks">`
- d) Tidak bisa diisi default sama sekali

**2. Kenapa data di form Edit Produk minggu ini ditulis manual/hardcoded, bukan otomatis sesuai produk yang diklik?**
- a) Itu memang keterbatasan permanen HTML
- b) Karena HTML statis belum bisa "mengambil data secara dinamis" — itu baru mungkin setelah PHP+database di W11-W14
- c) Karena kesalahan penulisan kode
- d) Karena atribut value tidak didukung form edit

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `<textarea>` berbeda dari `<input>`; nilai defaultnya ditulis sebagai konten DI ANTARA tag buka dan tutup, bukan lewat atribut `value`.
2. **b)** — HTML statis tidak punya cara mengambil data secara dinamis berdasarkan produk mana yang diklik; kemampuan itu baru datang setelah PHP+database dipelajari (W11-W14), untuk sekarang form ini representasi visual dari SATU contoh data.

</details>

> 🎯 **Milestone 8:** Project UMKM kalian punya form Edit Produk yang menunjukkan pola pre-filled data, siap dijadikan contoh nyata saat logika sungguhan ditambahkan nanti.

---

## ➡️ Lanjut ke Bagian 9

Sekarang kita perkaya Dashboard (halaman utama admin) dengan ringkasan angka penting — pola yang disebut stats card.

**[Lanjut ke Bagian 9: Dashboard Stats Cards →](view.html?file=materi/week-06/materi-9.md)**

[← Kembali ke Bagian 7](view.html?file=materi/week-06/materi-7.md) | [Daftar Isi](view.html?file=materi/week-06/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 6, Bagian 8/11</i></p>
