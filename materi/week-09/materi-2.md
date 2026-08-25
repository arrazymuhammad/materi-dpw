📍 **Bagian 2 dari 11** — Minggu 9: JavaScript Lanjutan: Komponen Interaktif & Integrasi Proyek
[← Bagian 1](view.html?file=materi/week-09/materi.md) | [Daftar Isi](view.html?file=materi/week-09/materi.md)

---

# LANGKAH 2 — MODAL CUSTOM DARI NOL (45 menit)

## Struktur HTML Modal

Modal adalah kotak dialog yang "mengambang" di ATAS konten halaman, dengan overlay gelap di belakangnya. Strukturnya SELALU ada di HTML dari awal (sama seperti accordion W07), tapi TERSEMBUNYI (`hidden`) sampai dipicu:

```html
<!-- Tombol pemicu -->
<button id="btn-buka-modal" class="bg-primary text-white px-4 py-2 rounded-lg">Lihat Galeri</button>

<!-- Modal (taruh di akhir <body>, sebelum <script>) -->
<div id="modal-galeri" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
  <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full p-6 relative">
    <button id="btn-tutup-modal" aria-label="Tutup" class="absolute top-3 right-3 text-gray-400 hover:text-gray-700 dark:hover:text-white text-2xl leading-none">&times;</button>
    <h2 class="text-xl font-bold mb-4">Galeri Produk</h2>
    <img src="assets/img/kopi-susu-gula-aren.svg" alt="Kopi susu gula aren" class="w-full rounded-lg">
  </div>
</div>
```

| Class Tailwind | Fungsi |
|-----------------|--------|
| `fixed inset-0` | Modal "menempel" di SELURUH layar (`fixed` = tidak ikut scroll, `inset-0` = top/right/bottom/left semuanya 0) |
| `bg-black/50` | Overlay hitam transparan 50% — teknik opacity dari **W05 Bagian 9** |
| `flex items-center justify-center` | Menengahkan kotak modal SEMPURNA (ingat **W04 Bagian 2**) |
| `z-50` | `z-index` tinggi — memastikan modal tampil DI ATAS semua elemen lain (angka lebih besar = lebih "dekat" ke mata) |
| `hidden` | Status awal: tersembunyi, sama seperti accordion W07 |

## JavaScript: Membuka dan Menutup Modal

```js
const btnBuka = document.querySelector("#btn-buka-modal");
const btnTutup = document.querySelector("#btn-tutup-modal");
const modal = document.querySelector("#modal-galeri");

btnBuka.addEventListener("click", function () {
  modal.classList.remove("hidden");
});

btnTutup.addEventListener("click", function () {
  modal.classList.add("hidden");
});
```

Perhatikan pola ini PERSIS memakai `classList.add`/`remove` dari **W07 Bagian 8** — cuma sekarang diterapkan ke komponen yang lebih kompleks.

## Menutup Modal dengan Klik di Luar Kotak (Overlay)

Pengalaman pengguna yang baik: modal juga bisa ditutup dengan klik di AREA GELAP di luar kotak, bukan cuma tombol X:

```js
modal.addEventListener("click", function (event) {
  if (event.target === modal) {  // cuma tutup kalau yang diklik PERSIS overlay-nya, bukan isi kotak di dalamnya
    modal.classList.add("hidden");
  }
});
```

`event.target` adalah elemen PERSIS yang diklik pengguna. Kalau pengguna klik di dalam kotak modal (gambar, teks, dst), `event.target` adalah elemen ITU, BUKAN `modal` itu sendiri — jadi kondisi `if` di atas mencegah modal tertutup tidak sengaja saat pengguna sedang berinteraksi dengan isinya.

## Menutup Modal dengan Tombol `Escape` (Aksesibilitas)

```js
document.addEventListener("keydown", function (event) {
  if (event.key === "Escape" && !modal.classList.contains("hidden")) {
    modal.classList.add("hidden");
  }
});
```

Pengguna keyboard-only (ingat pentingnya ini dari **W02 Bagian 9**) mengharapkan bisa menutup modal dengan tombol `Escape` — ini standar aksesibilitas yang hampir selalu ada di modal profesional manapun. `event.key` berisi tombol keyboard apa yang ditekan.

👁️ **Sebelum/Sesudah:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<p><strong>Sebelum diklik (modal tersembunyi):</strong></p>
<button type="button" style="background:#6f4e37;color:white;padding:8px 16px;border:none;border-radius:8px;">Lihat Galeri</button>
<p style="margin-top:1rem;"><strong>Sesudah diklik (modal terbuka):</strong></p>
<div style="background:rgba(0,0,0,0.5);padding:2rem;border-radius:8px;display:flex;justify-content:center;">
<div style="background:white;border-radius:8px;padding:20px;max-width:220px;position:relative;">
<span style="position:absolute;top:8px;right:12px;color:#999;">&times;</span>
<h2 style="font-size:1.1rem;margin:0 0 8px 0;">Galeri Produk</h2>
<img src="materi/week-09/referensi/assets/img/kopi-susu-gula-aren.svg" alt="Kopi susu gula aren" style="width:100%;border-radius:6px;">
</div>
</div>
</div>

## Latihan Cepat (Project Personal)

**Coba sekarang**, tambahkan modal sederhana ke `blog-pribadi.html` (misalnya "Info Kontak Cepat" yang muncul saat tombol diklik), pakai pola lengkap di atas (buka, tutup tombol X, tutup klik overlay, tutup Escape).

## Terapkan ke Project Kamu

**Coba sekarang**, bangun modal galeri gambar produk di `detail-produk.html` project UMKM kalian dengan struktur HTML dan JavaScript lengkap dari atas — sesuaikan gambar dan konten dengan produk kalian sendiri.

### 🧩 Cek Pemahaman

**1. Kenapa `event.target === modal` dicek sebelum menutup modal saat area di-klik?**
- a) Supaya kode lebih pendek
- b) Mencegah modal tertutup tidak sengaja saat pengguna klik ISI kotak modal, bukan overlay-nya
- c) Wajib menurut aturan Tailwind
- d) Supaya modal tidak bisa ditutup sama sekali

**2. Kenapa modal sebaiknya juga bisa ditutup dengan tombol `Escape`?**
- a) Supaya lebih cepat
- b) Standar aksesibilitas untuk pengguna keyboard-only yang tidak memakai mouse
- c) Wajib menurut HTML5
- d) Supaya modal otomatis tertutup setelah beberapa detik

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — tanpa pengecekan ini, klik di MANAPUN dalam modal (termasuk gambar/teks di dalamnya) akan ikut menutup modal karena event "menggelembung" (bubbling) ke elemen overlay; `event.target === modal` memastikan cuma klik PERSIS di overlay yang memicu penutupan.
2. **b)** — pengguna keyboard-only mengandalkan tombol `Escape` sebagai cara standar menutup dialog/modal tanpa perlu mouse, ini konvensi aksesibilitas yang diharapkan pengguna.

</details>

> 🎯 **Milestone 2:** Project UMKM kalian punya modal galeri custom yang berfungsi lengkap — buka, tutup lewat tombol, klik overlay, DAN tombol Escape.

---

## ➡️ Lanjut ke Bagian 3

Sekarang kita bangun komponen lain yang sering dipakai untuk mengorganisir informasi: tab.

**[Lanjut ke Bagian 3: Tab Component →](view.html?file=materi/week-09/materi-3.md)**

[← Kembali ke Bagian 1](view.html?file=materi/week-09/materi.md) | [Daftar Isi](view.html?file=materi/week-09/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 9, Bagian 2/11</i></p>
