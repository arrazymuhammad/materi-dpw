📍 **Bagian 9 dari 11** — Minggu 9: JavaScript Lanjutan: Komponen Interaktif & Integrasi Proyek
[← Bagian 8](view.html?file=materi/week-09/materi-8.md) | [Daftar Isi](view.html?file=materi/week-09/materi.md)

---

# LANGKAH 9 — MENYATUKAN INTERAKTIVITAS DI SEMUA HALAMAN (30 menit)

## Checklist Interaktivitas 10 Halaman

**Coba sekarang**, buka SEMUA 10 halaman project UMKM kalian, pastikan:

| Komponen | Harus Ada di Halaman |
|----------|--------------------------|
| Menu mobile (hamburger) | SEMUA 5 halaman publik |
| Dark mode toggle | SEMUA 5 halaman publik |
| FAQ accordion eksklusif | Minimal `detail-produk.html` |
| Tab component | Minimal `detail-produk.html` |
| Modal galeri | `katalog.html` (dan/atau `detail-produk.html`) |
| Konfirmasi hapus (`confirm()`, dari W07) | `admin/produk.html` |
| `assets/js/main.js` terhubung | SEMUA 10 halaman (path `../` untuk admin) |

## Masalah Umum: Elemen yang Tidak Ada di Setiap Halaman

⚠️ **Kesalahan yang sering muncul saat menyatukan:** `assets/js/main.js` yang SAMA dipakai di SEMUA halaman, tapi tidak SEMUA halaman punya elemen yang SAMA (misalnya `#modal-galeri` cuma ada di `katalog.html`, tidak ada di `tentang.html`). Kalau kode mencoba memanipulasi elemen yang TIDAK ADA di halaman itu, akan muncul ERROR di Console (`null` — ingat dari **W07 Bagian 7**).

**Solusi: SELALU cek elemen ada dulu sebelum memanipulasinya:**

```js
const modal = document.querySelector("#modal-galeri");

// ❌ Berbahaya — kalau modal null (halaman ini tidak punya modal), baris berikutnya ERROR
modal.classList.add("hidden");

// ✅ Aman — cuma jalankan kalau elemen benar-benar ada
if (modal) {
  modal.classList.add("hidden");
}
```

Pola `if (elemen) { ... }` ini SANGAT penting begitu SATU file JavaScript dipakai di BANYAK halaman berbeda (situasi kalian sekarang) — biasakan membungkus kode yang bergantung pada elemen SPESIFIK dengan pengecekan ini.

## Audit Console: Cek Semua Halaman Bebas Error

**Coba sekarang**, buka SETIAP halaman, buka DevTools tab **Console**, pastikan TIDAK ADA pesan error berwarna merah. Kalau ada, baca pesan errornya (biasanya menyebutkan baris kode dan elemen mana yang bermasalah), lalu tambahkan pengecekan `if (elemen)` di tempat yang sesuai.

## Konsistensi Ikon dan Style Antar Halaman

**Coba sekarang**, pastikan tombol hamburger, dark mode toggle, dan komponen interaktif lain punya STYLE dan POSISI yang KONSISTEN di semua halaman — sama seperti nav dan footer harus konsisten (ingat **W02 Bagian 10**, **W05 Bagian 9**), sekarang elemen INTERAKTIF juga harus konsisten.

## Latihan Cepat (Project Personal)

**Coba sekarang**, audit `blog-pribadi.html` dan `detail-hobi.html` kalian — pastikan `assets/js/blog.js` tidak menghasilkan error Console di KEDUA halaman itu (ingat, tidak semua elemen ada di kedua halaman).

## Terapkan ke Project Kamu

**Coba sekarang**, lakukan audit MENYELURUH ke SEMUA 10 halaman project UMKM kalian sesuai checklist di atas — perbaiki error Console yang ditemukan dengan menambahkan `if (elemen) { ... }` di tempat yang perlu.

### 🧩 Cek Pemahaman

**1. Kenapa penting membungkus manipulasi elemen dengan `if (elemen) { ... }` ketika SATU file JavaScript dipakai di BANYAK halaman berbeda?**
- a) Supaya kode terlihat lebih panjang
- b) Tidak semua halaman punya elemen yang sama; tanpa pengecekan, kode akan error saat mencoba memanipulasi elemen yang null/tidak ada
- c) Wajib menurut aturan JavaScript
- d) Supaya loading lebih cepat

**2. Bagaimana cara mengecek apakah SATU halaman punya error JavaScript yang belum ditangani?**
- a) Lihat tampilan visual saja
- b) Buka DevTools tab Console, cari pesan error berwarna merah
- c) Refresh halaman berkali-kali
- d) Tidak ada cara untuk mengeceknya

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `querySelector` mengembalikan `null` kalau elemen tidak ditemukan (W07 Bagian 7); mencoba memanggil method seperti `.classList` pada `null` akan menyebabkan error, jadi pengecekan `if (elemen)` mencegah ini di halaman yang tidak punya elemen tersebut.
2. **b)** — tab Console DevTools menampilkan SEMUA error JavaScript yang terjadi saat halaman dimuat/dipakai, ditandai warna merah dengan penjelasan baris kode bermasalah.

</details>

> 🎯 **Milestone 9:** Semua 10 halaman project UMKM kalian sekarang bebas error Console, dengan interaktivitas yang konsisten di seluruh project.

---

## ➡️ Lanjut ke Bagian 10

Sebelum menutup minggu ini, mari kenalan dengan cara SISTEMATIS menemukan dan memperbaiki bug — debugging.

**[Lanjut ke Bagian 10: Debugging & Error Handling Dasar →](view.html?file=materi/week-09/materi-10.md)**

[← Kembali ke Bagian 8](view.html?file=materi/week-09/materi-8.md) | [Daftar Isi](view.html?file=materi/week-09/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 9, Bagian 9/11</i></p>
