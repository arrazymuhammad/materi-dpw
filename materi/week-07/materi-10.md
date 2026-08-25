📍 **Bagian 10 dari 11** — Minggu 7: JavaScript Fundamentals, DOM Manipulation & Komponen Interaktif Dasar
[← Bagian 9](view.html?file=materi/week-07/materi-9.md) | [Daftar Isi](view.html?file=materi/week-07/materi.md)

---

# LANGKAH 10 — KOMPONEN INTERAKTIF DASAR: MODAL & ACCORDION (40 menit)

## Membangun di Atas HTML/CSS yang SUDAH ADA

Ingat prinsip dari perencanaan course di awal semester: komponen interaktif dibangun di atas markup HTML/Tailwind yang SUDAH kalian punya (dari W02-W06), BUKAN contoh lepas dari nol. Kita akan menghidupkan tombol "Hapus" dari **W06 Bagian 6** dengan konfirmasi sungguhan, dan menambahkan accordion FAQ ke halaman kalian.

## Modal Konfirmasi Hapus: Menghidupkan Tombol dari W06

Ingat tombol Hapus di tabel admin (**W06 Bagian 6**) yang belum berfungsi? Cara PALING SEDERHANA membuat konfirmasi (belum modal custom, itu versi lebih lanjut) adalah fungsi bawaan browser `confirm()`:

```js
const tombolHapus = document.querySelectorAll(".btn-hapus");

tombolHapus.forEach(function(tombol) {
  tombol.addEventListener("click", function(event) {
    event.preventDefault(); // cegah <a href="#"> pindah ke atas halaman

    const yakin = confirm("Yakin ingin menghapus produk ini?");
    if (yakin) {
      console.log("Produk akan dihapus (logika sungguhan menyusul di W14)");
      // nanti W14: request DELETE ke server
    } else {
      console.log("Penghapusan dibatalkan.");
    }
  });
});
```

`confirm()` adalah fungsi BAWAAN browser yang menampilkan dialog Ya/Batal SUNGGUHAN (bukan cuma tampilan HTML) — mengembalikan `true` kalau pengguna klik OK, `false` kalau Batal. Ini solusi CEPAT dan cukup untuk semester ini; modal custom dengan desain sendiri (bukan dialog bawaan browser) adalah pengembangan lanjutan yang BOLEH kalian eksplor sendiri, tapi tidak wajib.

**Coba sekarang:** terapkan kode di atas ke `admin/produk.html` kalian (tambahkan class `btn-hapus` ke SEMUA tombol Hapus di tabel), lalu klik salah satu — dialog konfirmasi sungguhan akan muncul!

## Accordion: Menyembunyikan/Menampilkan Konten

Accordion cocok untuk FAQ atau detail produk yang panjang — konten tersembunyi sampai judulnya diklik.

**HTML (tambahkan ke halaman Detail Produk atau Beranda kalian, sebagai FAQ):**
```html
<div class="border rounded-lg overflow-hidden mb-2">
  <button class="accordion-toggle w-full text-left p-4 bg-gray-100 dark:bg-gray-700 font-semibold flex justify-between items-center">
    Apakah kopi bisa dibungkus untuk dibawa pulang?
    <span class="accordion-icon">▼</span>
  </button>
  <div class="accordion-content hidden p-4 text-gray-600 dark:text-gray-400">
    Tentu bisa! Kami menyediakan kemasan take-away untuk semua menu.
  </div>
</div>

<div class="border rounded-lg overflow-hidden mb-2">
  <button class="accordion-toggle w-full text-left p-4 bg-gray-100 dark:bg-gray-700 font-semibold flex justify-between items-center">
    Apakah tersedia menu tanpa gula?
    <span class="accordion-icon">▼</span>
  </button>
  <div class="accordion-content hidden p-4 text-gray-600 dark:text-gray-400">
    Ya, hampir semua menu kopi bisa dipesan tanpa gula tambahan.
  </div>
</div>
```

Perhatikan class `hidden` (Tailwind, `display: none`) sudah ada dari AWAL di HTML — accordion dimulai TERTUTUP, JavaScript yang akan membuka/menutupnya.

**JavaScript:**
```js
const accordionToggles = document.querySelectorAll(".accordion-toggle");

accordionToggles.forEach(function(toggle) {
  toggle.addEventListener("click", function() {
    const content = toggle.nextElementSibling; // ambil elemen SETELAHNYA (sibling) — .accordion-content
    content.classList.toggle("hidden");

    const icon = toggle.querySelector(".accordion-icon");
    icon.textContent = content.classList.contains("hidden") ? "▼" : "▲";
  });
});
```

`nextElementSibling` adalah cara mengambil elemen TEPAT SETELAH elemen ini di HTML (dalam kasus ini, `<div class="accordion-content">` yang letaknya persis setelah `<button>`). Ini pola umum untuk komponen yang strukturnya "tombol lalu konten terkait tepat di bawahnya."

👁️ **Sebelum/Sesudah diklik** (simulasi visual, karena JS beneran cuma jalan di project kalian sendiri):

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<p><strong>Sebelum diklik (tertutup):</strong></p>
<div style="border:1px solid #d1d5db;border-radius:8px;overflow:hidden;margin-bottom:8px;">
<div style="padding:12px;background:#f3f4f6;font-weight:600;display:flex;justify-content:space-between;">Apakah kopi bisa dibungkus? <span>▼</span></div>
</div>
<p><strong>Sesudah diklik (terbuka):</strong></p>
<div style="border:1px solid #d1d5db;border-radius:8px;overflow:hidden;">
<div style="padding:12px;background:#f3f4f6;font-weight:600;display:flex;justify-content:space-between;">Apakah kopi bisa dibungkus? <span>▲</span></div>
<div style="padding:12px;color:#666;">Tentu bisa! Kami menyediakan kemasan take-away untuk semua menu.</div>
</div>
</div>

## Menyatukan: Semua Konsep Minggu Ini Dipakai Sekaligus

Perhatikan kode accordion di atas memakai SEMUA yang dipelajari minggu ini: `querySelectorAll` (Bagian 7) + `forEach` (Bagian 5) + `addEventListener` (Bagian 9) + `classList.toggle` dan `nextElementSibling` (Bagian 8) + ternary operator untuk icon (Bagian 4). Kalau kalian bisa mengikuti dan memodifikasi kode ini, kalian sudah menguasai fondasi JavaScript untuk web development.

## Latihan Cepat (Project Personal)

**Coba sekarang** tambahkan SATU accordion FAQ sederhana ke `blog-pribadi.html` (misalnya "Tips belajar coding untuk pemula") memakai pola yang sama.

## Terapkan ke Project Kamu

**Coba sekarang**:
1. Terapkan modal konfirmasi Hapus (`confirm()`) ke SEMUA tombol Hapus di `admin/produk.html`.
2. Tambahkan minimal 3 accordion FAQ ke `index.html` atau `detail-produk.html` kalian (pertanyaan relevan dengan usaha kalian sendiri).
3. Uji SEMUANYA di browser — klik Hapus (pastikan dialog muncul dan bisa dibatalkan), klik tiap accordion (pastikan buka/tutup dan ikon berubah).

### 🧩 Cek Pemahaman

**1. Fungsi bawaan browser `confirm()` mengembalikan nilai apa saat pengguna klik "OK"?**
- a) String "OK"
- b) `true`
- c) `undefined`
- d) Angka 1

**2. `nextElementSibling` dipakai untuk...**
- a) Mengambil elemen INDUK
- b) Mengambil elemen TEPAT SETELAHNYA di HTML (sibling berikutnya)
- c) Mengambil semua elemen anak
- d) Menghapus elemen

<details>
<summary>Lihat Jawaban</summary>

1. **b) `true`** — `confirm()` mengembalikan boolean: `true` kalau pengguna klik OK, `false` kalau Batal/Cancel.
2. **b)** — `nextElementSibling` mengambil elemen yang posisinya TEPAT SETELAH elemen saat ini dalam struktur HTML yang sama, berguna untuk pola "tombol lalu konten terkait di bawahnya".

</details>

> 🎯 **Milestone 10:** Project UMKM kalian sekarang punya konfirmasi hapus SUNGGUHAN dan accordion FAQ yang benar-benar berfungsi — pengalaman JavaScript pertama kalian yang nyata dan terpakai.

---

## ➡️ Lanjut ke Bagian 11

Minggu paling padat sejauh ini sudah selesai — dari variabel sampai komponen interaktif sungguhan. Bagian terakhir merangkum semuanya, plus diskusi, quiz, tugas mandiri, dan persiapan UTS minggu depan.

**[Lanjut ke Bagian 11: Penutup — Ringkasan, Diskusi, Quiz & Tugas →](view.html?file=materi/week-07/materi-11.md)**

[← Kembali ke Bagian 9](view.html?file=materi/week-07/materi-9.md) | [Daftar Isi](view.html?file=materi/week-07/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 7, Bagian 10/11</i></p>
