📍 **Bagian 4 dari 11** — Minggu 10: JavaScript Lanjutan: Array, Object, Render List, Search/Filter & Fetch API/JSON
[← Bagian 3](view.html?file=materi/week-10/materi-3.md) | [Daftar Isi](view.html?file=materi/week-10/materi.md)

---

# LANGKAH 4 — RENDER LIST OTOMATIS DARI DATA (40 menit)

## Momen Penting: Menghapus HTML Manual

Ingat SEMUA `<article>` produk yang kalian tulis MANUAL di `katalog.html` sejak **W02**? Sekarang kita GANTI dengan SATU wadah kosong yang diisi OTOMATIS oleh JavaScript berdasarkan `dataProduk` dari Bagian 3.

## HTML: Wadah Kosong

```html
<div id="katalog-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
  <!-- Produk akan muncul di sini OTOMATIS lewat JavaScript -->
</div>
```

Perhatikan — TIDAK ADA `<article>` ditulis manual lagi di sini. Container ini KOSONG di HTML, JavaScript yang akan mengisinya.

## JavaScript: Fungsi Render

```js
function renderProduk(daftarProduk) {
  const container = document.querySelector("#katalog-container");
  if (!container) return; // aman kalau halaman ini tidak punya container (ingat W09 Bagian 9)

  container.innerHTML = ""; // kosongkan dulu (penting untuk render ULANG saat search/filter nanti)

  daftarProduk.forEach(function (produk) {
    const kartuHTML = `
      <article class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4 transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
        <img src="${produk.gambar}" alt="${produk.nama}" class="w-full h-40 object-cover rounded-md mb-3">
        <h3 class="font-semibold mb-1">${produk.nama}</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Kategori: ${produk.kategori}</p>
        <p class="text-gray-700 dark:text-gray-300">${produk.deskripsi}</p>
        <p class="font-semibold text-primary dark:text-secondary mt-2">Rp ${produk.harga.toLocaleString("id-ID")}</p>
      </article>
    `;
    container.innerHTML += kartuHTML;
  });
}

renderProduk(dataProduk); // panggil SEKALI saat halaman dimuat, tampilkan SEMUA produk
```

## Membedah Kode Ini Baris demi Baris

| Baris | Fungsi |
|-------|--------|
| `function renderProduk(daftarProduk)` | Function dengan PARAMETER (**W07 Bagian 6**) — bisa dipanggil dengan array APAPUN, tidak cuma `dataProduk` asli (penting nanti untuk render hasil SEARCH/FILTER) |
| `container.innerHTML = ""` | Kosongkan dulu isi container SEBELUM diisi ulang — mencegah produk "menumpuk dobel" kalau function dipanggil berkali-kali |
| `daftarProduk.forEach(...)` | Loop (**W07 Bagian 5**) untuk memproses SETIAP produk dalam array |
| `` `...${produk.nama}...` `` | **Template literal** (**W07 Bagian 2**) — menyisipkan nilai property produk LANGSUNG ke dalam string HTML |
| `container.innerHTML += kartuHTML` | Tambahkan (bukan GANTI, perhatikan `+=`) kartu HTML baru ke container, satu per satu tiap iterasi |
| `produk.harga.toLocaleString("id-ID")` | Format angka jadi "18.000" (dengan titik pemisah ribuan) — method bawaan JavaScript untuk format angka sesuai lokal negara tertentu |

⚠️ **Peringatan keamanan:** kita memakai `innerHTML` di sini (bukan `textContent`, ingat peringatan **W07 Bagian 8**) — ini AMAN karena data `dataProduk` DITULIS SENDIRI oleh kalian di kode (bukan dari input pengguna luar). Begitu nanti data datang dari FORM PENGGUNA (misal komentar, W14+), kalian harus JAUH lebih hati-hati.

👁️ **Sebelum/Sesudah:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<p><strong>Sebelum (HTML kosong):</strong></p>
<div style="border:1px dashed #ccc;padding:12px;color:#999;text-align:center;">&lt;div id="katalog-container"&gt;&lt;/div&gt;</div>
<p><strong>Sesudah <code>renderProduk(dataProduk)</code> dipanggil:</strong></p>
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;">
<div style="border:1px solid #e0d5c8;border-radius:8px;padding:10px;">
<img src="materi/week-10/referensi/assets/img/kopi-susu-gula-aren.svg" alt="Kopi susu gula aren" style="width:100%;border-radius:4px;">
<h3 style="font-size:0.9rem;margin:6px 0 2px 0;">Kopi Susu Gula Aren</h3>
<p style="font-size:0.8rem;color:#6f4e37;margin:0;">Rp 18.000</p>
</div>
<div style="border:1px solid #e0d5c8;border-radius:8px;padding:10px;">
<img src="materi/week-10/referensi/assets/img/americano.svg" alt="Americano" style="width:100%;border-radius:4px;">
<h3 style="font-size:0.9rem;margin:6px 0 2px 0;">Americano</h3>
<p style="font-size:0.8rem;color:#6f4e37;margin:0;">Rp 15.000</p>
</div>
<div style="border:1px solid #e0d5c8;border-radius:8px;padding:10px;">
<img src="materi/week-10/referensi/assets/img/es-kopi-kenangan.svg" alt="Es kopi kenangan" style="width:100%;border-radius:4px;">
<h3 style="font-size:0.9rem;margin:6px 0 2px 0;">Es Kopi Kenangan</h3>
<p style="font-size:0.8rem;color:#6f4e37;margin:0;">Rp 20.000</p>
</div>
</div>
</div>

## Kenapa Ini "Baru Separuh Jalan" Menuju Data Sungguhan

Perhatikan `dataProduk` MASIH ditulis LANGSUNG di file `main.js` — kalian yang mengubahnya berarti harus EDIT KODE. Data SUNGGUHAN yang bisa diubah TANPA edit kode (lewat form admin dari **W06**) baru mungkin setelah PHP+database (**W11-W14**). Tapi teknik RENDER OTOMATIS yang kalian pelajari HARI INI adalah PERSIS teknik yang sama akan dipakai lagi nanti — cuma sumber datanya yang berubah (dari `dataProduk` JS statis, jadi hasil query database).

## Latihan Cepat (Project Personal)

**Coba sekarang**, buat function `renderHobi(daftarHobi)` di `assets/js/blog.js`, render `dataHobi` ke sebuah `<div id="hobi-container">` di `blog-pribadi.html` (ganti card hobi manual yang sudah ada).

## Terapkan ke Project Kamu

**Coba sekarang**:
1. Di `katalog.html`, HAPUS semua `<article>` produk yang ditulis manual, ganti dengan SATU `<div id="katalog-container">` kosong.
2. Tambahkan function `renderProduk` ke `assets/js/main.js`, panggil dengan `renderProduk(dataProduk)`.
3. Refresh halaman — pastikan SEMUA produk muncul OTOMATIS, tampilannya sama seperti sebelumnya (tapi sekarang dari data, bukan HTML manual).

### 🧩 Cek Pemahaman

**1. Kenapa `container.innerHTML = ""` dijalankan SEBELUM loop `forEach` mengisi produk?**
- a) Supaya kode lebih pendek
- b) Mengosongkan container dulu mencegah produk "menumpuk dobel" kalau function dipanggil ulang (penting untuk fitur search/filter nanti)
- c) Wajib menurut aturan JavaScript
- d) Supaya gambar lebih cepat dimuat

**2. Kenapa memakai `innerHTML` di fungsi render ini dianggap AMAN, padahal W07 memperingatkan risikonya?**
- a) `innerHTML` selalu aman digunakan
- b) Data yang dirender (`dataProduk`) ditulis sendiri oleh developer di kode, bukan berasal dari input pengguna luar yang berisiko
- c) Risiko `innerHTML` sudah tidak berlaku lagi
- d) Karena dipakai di dalam function

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — tanpa mengosongkan dulu, memanggil `renderProduk` berkali-kali (misalnya tiap kali pengguna mengetik di search box) akan terus MENAMBAH kartu baru tanpa menghapus yang lama, membuat produk muncul berulang-ulang.
2. **b)** — risiko `innerHTML` muncul saat kontennya berasal dari sumber yang TIDAK TERPERCAYA (input pengguna); di sini datanya ditulis sendiri oleh developer, jadi amanya terjamin.

</details>

> 🎯 **Milestone 4:** Katalog produk project UMKM kalian sekarang di-render OTOMATIS dari data — masalah "copy-paste manual" sejak W05 akhirnya terpecahkan!

---

## ➡️ Lanjut ke Bagian 5

Sekarang bahwa render-nya sudah dinamis, kita bisa mulai membangun fitur PENCARIAN — mengetik kata kunci, produk yang sesuai muncul otomatis.

**[Lanjut ke Bagian 5: Fitur Search →](view.html?file=materi/week-10/materi-5.md)**

[← Kembali ke Bagian 3](view.html?file=materi/week-10/materi-3.md) | [Daftar Isi](view.html?file=materi/week-10/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 10, Bagian 4/11</i></p>
