📍 **Bagian 10 dari 11** — Minggu 4: Responsive Layout & Complete Styling with Tailwind CSS
[← Bagian 9](view.html?file=materi/week-04/materi-9.md) | [Daftar Isi](view.html?file=materi/week-04/materi.md)

---

# LANGKAH 10 — MIGRASI PENUH PROJECT KE TAILWIND (35 menit)

## Kenapa "Migrasi Penuh", Bukan Cuma Tempel Sana-Sini

Sepanjang minggu ini kalian sudah menambahkan class Tailwind sedikit demi sedikit ke project. Sekarang saatnya merapikan semuanya jadi SATU pendekatan konsisten — halaman kalian seharusnya SEPENUHNYA memakai utility class Tailwind untuk layout dan styling visual, dengan `assets/css/style.css` dari W03 boleh **tetap ada** tapi perannya menyusut jadi hanya untuk hal yang benar-benar tidak praktis ditulis lewat utility class (kalau ada) — atau bahkan bisa dikosongkan total kalau semuanya sudah tercakup Tailwind.

> 💡 **Ini praktik nyata di industri:** banyak project yang memakai Tailwind sungguhan punya file CSS custom yang SANGAT minim (kadang cuma beberapa baris untuk hal sangat spesifik), karena hampir semua kebutuhan styling sudah tercakup utility class.

## Checklist Migrasi Lengkap

**Coba sekarang**, audit `index.html` dan `katalog.html` project UMKM kalian, pastikan SEMUA ini sudah pakai Tailwind:

- [ ] Tailwind CDN + config warna custom (Bagian 1) sudah di SEMUA halaman
- [ ] Header/nav pakai Flexbox (`flex`, `justify-between`, `items-center`) (Bagian 2)
- [ ] Grid produk pakai `grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3` (Bagian 4-5)
- [ ] Heading dan spacing responsif (`text-2xl md:text-4xl`, `p-4 md:p-8`) (Bagian 5-6)
- [ ] Card produk punya `rounded-lg shadow-md` (Bagian 7)
- [ ] Card dan tombol punya hover transition (Bagian 8)
- [ ] Dark mode dasar (`dark:bg-gray-900`, dst) di elemen utama (Bagian 9)
- [ ] Form (dari W02) tetap pakai pola `<p>`+`<br>` untuk stacking, TAPI sekarang boleh diperhalus dengan class Tailwind (`w-full`, `border`, `rounded`, `p-2`) menggantikan CSS custom W03

## Styling Form dengan Tailwind

Ingat form Hubungi Kami dari W02 (dengan pola `<p>`+`<br>` yang sudah benar) — sekarang percantik dengan Tailwind, TANPA mengubah struktur `<p>`+`<br>`-nya:

```html
<form action="#" method="POST" class="flex flex-col gap-4 max-w-md">
  <p>
    <label for="nama" class="block font-semibold mb-1">Nama</label><br>
    <input type="text" id="nama" name="nama" required
      class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
  </p>

  <button type="submit"
    class="bg-primary text-white px-4 py-2 rounded-lg transition-colors duration-200 hover:bg-secondary">
    Kirim Pesan
  </button>
</form>
```

Perhatikan struktur `<p>`+`<br>` (dari W02) **tetap dipertahankan** — Tailwind cuma menambah class visual, tidak menggantikan fondasi struktur HTML yang sudah benar. `focus:ring-2 focus:ring-primary` memberi highlight yang jelas saat input difokus (ingat pentingnya `:focus` untuk aksesibilitas dari W03 Bagian 8).

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<p>
<label style="display:block;font-weight:600;margin-bottom:4px;">Nama</label>
<input type="text" style="width:100%;max-width:300px;border:1px solid #ccc;border-radius:8px;padding:8px;">
</p>
<button type="button" style="background:#6f4e37;color:white;padding:8px 16px;border:none;border-radius:8px;">Kirim Pesan</button>
</div>

## Bandingkan dengan Proyek Referensi

Proyek referensi "Kedai Kopi Nusantara" sekarang SEPENUHNYA migrasi ke Tailwind. Bandingkan langsung: **[Beranda](materi/week-04/referensi/index.html)** / **[Katalog](materi/week-04/referensi/katalog.html)** — buka di HP/Device Toolbar untuk melihat responsivitasnya, dan coba ganti tema OS kalian untuk lihat dark mode-nya.

**Coba sekarang**, bandingkan struktur `<head>` referensi dengan project kalian — pastikan pola Tailwind CDN + config warna sama persis konsepnya (walau nilai warnanya beda sesuai tema masing-masing).

## Bingung File Personal Kamu Seharusnya Seperti Apa?

Lihat **[contoh lengkap project personal minggu ini](materi/week-04/personal-contoh/blog-pribadi.html)** — sudah full Tailwind, responsif, dengan shadow/rounded/transition/dark mode. Jangan disalin persis, ini cuma gambaran bentuk akhir.

### 🧩 Cek Pemahaman

**1. Setelah migrasi ke Tailwind, apa yang terjadi pada `assets/css/style.css` dari W03?**
- a) Wajib dihapus total, tidak boleh ada sama sekali
- b) Perannya menyusut drastis (bahkan bisa kosong) karena hampir semua styling sudah tercakup utility class Tailwind
- c) Harus ditulis ulang jadi 2x lebih panjang
- d) Digabung menjadi satu file dengan HTML

**2. Kenapa struktur `<p>`+`<br>` pada form (dari W02) TETAP dipertahankan setelah migrasi ke Tailwind?**
- a) Tailwind mewajibkan struktur itu
- b) Tailwind cuma menambah styling visual, tidak menggantikan fondasi struktur HTML yang sudah benar
- c) Karena Tailwind tidak mendukung form
- d) Supaya validasi browser tetap berfungsi

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — praktik nyata industri: project yang konsisten pakai Tailwind biasanya punya CSS custom yang sangat minim, karena utility class sudah mencakup hampir semua kebutuhan styling.
2. **b)** — Tailwind adalah lapisan STYLING VISUAL (warna, spacing, shadow, dst), bukan pengganti struktur semantik HTML yang benar (label terhubung, elemen block untuk stacking) yang sudah dipelajari sejak W02.

</details>

> 🎯 **Milestone 10:** Project UMKM kalian sekarang sepenuhnya responsif dan modern — Tailwind diterapkan konsisten di semua halaman, form tetap mempertahankan struktur accessible dari W02.

---

## ➡️ Lanjut ke Bagian 11

Empat minggu perjalanan — dari halaman kosong sampai website yang benar-benar responsif dan modern. Bagian terakhir merangkum semuanya, plus diskusi, quiz, dan tugas mandiri.

**[Lanjut ke Bagian 11: Penutup — Ringkasan, Diskusi, Quiz & Tugas →](view.html?file=materi/week-04/materi-11.md)**

[← Kembali ke Bagian 9](view.html?file=materi/week-04/materi-9.md) | [Daftar Isi](view.html?file=materi/week-04/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 4, Bagian 10/11</i></p>
