📍 **Bagian 8 dari 11** — Minggu 9: JavaScript Lanjutan: Komponen Interaktif & Integrasi Proyek
[← Bagian 7](view.html?file=materi/week-09/materi-7.md) | [Daftar Isi](view.html?file=materi/week-09/materi.md)

---

# LANGKAH 8 — MODAL GALERI PRODUK (35 menit)

## Dari Satu Modal Statis ke Modal yang "Menyesuaikan"

Modal di Bagian 2 SELALU menampilkan gambar yang SAMA, tidak peduli tombol mana yang diklik. Sekarang kita buat modal yang lebih CERDAS: klik gambar produk MANAPUN di Katalog, modal terbuka menampilkan gambar PRODUK ITU secara spesifik — memakai `data-*` attribute (dari **Bagian 3**) untuk menyimpan info gambar mana yang harus ditampilkan.

## HTML: Gambar Produk yang Bisa Diklik

```html
<article class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4">
  <img
    src="assets/img/kopi-susu-gula-aren.svg"
    alt="Kopi susu gula aren"
    data-nama="Kopi Susu Gula Aren"
    data-harga="Rp 18.000"
    class="produk-gambar w-full h-40 object-cover rounded-md mb-3 cursor-pointer transition-transform hover:scale-105"
  >
  <h3 class="font-semibold">Kopi Susu Gula Aren</h3>
  <p>Rp 18.000</p>
</article>
```

Perhatikan `data-nama` dan `data-harga` menyimpan INFO PRODUK langsung di elemen gambarnya — jadi kita tidak perlu "mencari tahu" produk mana yang diklik lewat cara rumit, cukup baca dari `dataset` elemen yang memicu event.

## Modal yang Sama, Diisi Ulang Setiap Kali Dibuka

```html
<div id="modal-galeri" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
  <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full p-6 relative">
    <button id="btn-tutup-modal" aria-label="Tutup" class="absolute top-3 right-3 text-2xl">&times;</button>
    <img id="modal-gambar" src="" alt="" class="w-full rounded-lg mb-4">
    <h2 id="modal-nama" class="text-xl font-bold mb-1"></h2>
    <p id="modal-harga" class="text-lg text-primary dark:text-secondary"></p>
  </div>
</div>
```

Perhatikan `src=""` dan konten kosong — modal ini SEKARANG cuma "kerangka" yang akan DIISI ulang oleh JavaScript setiap kali dibuka, bergantung produk mana yang diklik.

## JavaScript: Mengisi Modal Berdasarkan Elemen yang Diklik

```js
const semuaGambarProduk = document.querySelectorAll(".produk-gambar");
const modal = document.querySelector("#modal-galeri");
const modalGambar = document.querySelector("#modal-gambar");
const modalNama = document.querySelector("#modal-nama");
const modalHarga = document.querySelector("#modal-harga");

semuaGambarProduk.forEach(function (gambar) {
  gambar.addEventListener("click", function () {
    // Ambil info dari gambar yang DIKLIK (event.target adalah gambar itu sendiri, atau pakai "gambar" langsung karena kita di dalam forEach)
    modalGambar.src = gambar.src;
    modalGambar.alt = gambar.alt;
    modalNama.textContent = gambar.dataset.nama;
    modalHarga.textContent = gambar.dataset.harga;

    modal.classList.remove("hidden");
  });
});

document.querySelector("#btn-tutup-modal").addEventListener("click", function () {
  modal.classList.add("hidden");
});
```

Perhatikan `forEach` dari **W07 Bagian 5** dipakai untuk mendaftarkan event listener ke SETIAP gambar produk — tapi SEMUANYA memakai modal yang SAMA (cuma satu `#modal-galeri` di HTML), diisi ulang datanya SETIAP KALI klik terjadi. Ini pola yang jauh lebih efisien dibanding membuat modal terpisah untuk SETIAP produk.

👁️ **Sebelum/Sesudah (klik gambar produk berbeda):**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<p><strong>Klik gambar "Es Kopi Kenangan" →</strong></p>
<div style="background:rgba(0,0,0,0.5);padding:1.5rem;border-radius:8px;display:flex;justify-content:center;">
<div style="background:white;border-radius:8px;padding:16px;max-width:200px;">
<img src="materi/week-09/referensi/assets/img/es-kopi-kenangan.svg" alt="Es kopi kenangan" style="width:100%;border-radius:6px;margin-bottom:8px;">
<h2 style="font-size:1.1rem;margin:0 0 4px 0;">Es Kopi Kenangan</h2>
<p style="color:#6f4e37;margin:0;">Rp 20.000</p>
</div>
</div>
</div>

## Latihan Cepat (Project Personal)

**Coba sekarang**, terapkan pola galeri "isi ulang modal" ini ke foto-foto di `blog-pribadi.html` kalian (misalnya galeri foto hobi fotografi, kalau ada beberapa foto).

## Terapkan ke Project Kamu

**Coba sekarang**, terapkan modal galeri "cerdas" ini ke SEMUA gambar produk di `katalog.html` project UMKM kalian — pastikan klik gambar PRODUK MANAPUN membuka modal dengan info produk yang SESUAI (bukan info produk lain yang salah).

### 🧩 Cek Pemahaman

**1. Kenapa modal galeri kali ini bisa dipakai untuk BANYAK produk berbeda, padahal HTML modal-nya cuma ada SATU di halaman?**
- a) Browser otomatis menduplikasi modal
- b) Modal diisi ULANG datanya (gambar, nama, harga) lewat JavaScript setiap kali gambar produk berbeda diklik
- c) Setiap produk sebenarnya punya modal tersembunyi masing-masing
- d) Modal tidak benar-benar berubah, cuma terlihat seperti berubah

**2. Kenapa `data-nama` dan `data-harga` ditaruh langsung di elemen `<img>`, bukan di tempat lain?**
- a) Supaya gambar lebih cepat dimuat
- b) Supaya info produk terkait bisa langsung diakses dari elemen yang memicu event klik, tanpa perlu mencari-cari di tempat lain
- c) HTML mewajibkan data attribute di gambar
- d) Supaya SEO lebih baik

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — satu-satunya elemen modal di HTML "dipinjam" dan diisi ulang kontennya (src gambar, nama, harga) setiap kali event klik terjadi, sesuai data dari elemen yang memicu klik itu.
2. **b)** — dengan data attribute langsung di elemen pemicu (gambar produk), kode di dalam event listener bisa langsung membaca `gambar.dataset.nama` tanpa perlu mencari data itu dari tempat lain yang lebih rumit.

</details>

> 🎯 **Milestone 8:** Katalog produk project UMKM kalian sekarang punya modal galeri yang cerdas — setiap gambar produk bisa diklik untuk melihat detail lebih besar dengan info yang sesuai.

---

## ➡️ Lanjut ke Bagian 9

Semua komponen sudah dibangun terpisah-pisah di halaman berbeda. Sekarang saatnya memastikan SEMUA halaman punya interaktivitas yang konsisten.

**[Lanjut ke Bagian 9: Menyatukan Interaktivitas di Semua Halaman →](view.html?file=materi/week-09/materi-9.md)**

[← Kembali ke Bagian 7](view.html?file=materi/week-09/materi-7.md) | [Daftar Isi](view.html?file=materi/week-09/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 9, Bagian 8/11</i></p>
