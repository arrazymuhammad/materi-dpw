📍 **Bagian 10 dari 11** — Minggu 6: HTML & CSS Lanjutan: Antarmuka Halaman Admin/Manage
[← Bagian 9](view.html?file=materi/week-06/materi-9.md) | [Daftar Isi](view.html?file=materi/week-06/materi.md)

---

# LANGKAH 10 — MENYATUKAN HALAMAN ADMIN (35 menit)

## Checklist Konsistensi Area Admin

**Coba sekarang**, buka SEMUA 5 file admin kalian (`login.html`, `dashboard.html`, `produk.html`, `tambah-produk.html`, `edit-produk.html`), pastikan:

- [ ] `login.html` TIDAK punya sidebar (halaman berdiri sendiri, centering sempurna)
- [ ] 4 halaman lain (`dashboard.html`, `produk.html`, `tambah-produk.html`, `edit-produk.html`) punya sidebar IDENTIK
- [ ] Menu aktif di sidebar sesuai halaman yang sedang dibuka (ingat Bagian 2)
- [ ] Semua path gambar/link memakai `../` dengan benar (ingat Bagian 1)
- [ ] Tabel produk (`produk.html`) punya badge status DAN tombol aksi di setiap baris
- [ ] Form Tambah dan Edit konsisten strukturnya (cuma beda pre-filled data)
- [ ] Dashboard punya minimal 3 stats card yang relevan
- [ ] Tombol "Kembali ke Website" ada di sidebar, mengarah ke `../index.html`

## Audit Link Khusus Area Admin

**Coba sekarang**, dari `admin/dashboard.html`, klik semua link sidebar satu-satu — pastikan ke `produk.html` benar, "Kembali ke Website" benar-benar membawa ke halaman publik (`../index.html`). Dari `produk.html`, klik tombol "Edit" salah satu baris — pastikan mengarah ke `edit-produk.html`.

## Bandingkan dengan Proyek Referensi

Proyek referensi "Kedai Kopi Nusantara" sekarang punya area admin lengkap. Jelajahi: **[Login](materi/week-06/referensi/admin/login.html)** / **[Dashboard](materi/week-06/referensi/admin/dashboard.html)** / **[Daftar Produk](materi/week-06/referensi/admin/produk.html)** / **[Tambah Produk](materi/week-06/referensi/admin/tambah-produk.html)** / **[Edit Produk](materi/week-06/referensi/admin/edit-produk.html)**.

**Coba sekarang**, bandingkan pola sidebar dan tabel referensi dengan punya kalian — perhatikan bagaimana warna/font brand yang SAMA (dari `tailwind.config`) tetap konsisten dipakai baik di sisi publik MAUPUN sisi admin, memberi kesan satu produk yang koheren, bukan dua website terpisah.

## Refleksi: Website Kalian Sekarang Sudah "Terlihat Lengkap"

Dengan area admin ini, project UMKM kalian sekarang PUNYA SEMUA HALAMAN yang akan ada sampai akhir semester — 5 halaman publik + 5 halaman admin = 10 halaman total. Mulai minggu depan (W07), kita TIDAK lagi menambah halaman baru, melainkan menambah LAPISAN INTERAKTIVITAS (JavaScript) dan LOGIKA SUNGGUHAN (PHP) ke halaman-halaman yang sudah ada ini. Ini titik balik penting — dari "membangun struktur" menuju "menghidupkan struktur".

## Bingung Struktur Project Personal?

Karena bagian ini opsional untuk project personal minggu ini, tidak ada contoh khusus `personal-contoh` untuk area admin — kalau kalian sempat membuat latihan dashboard fiktif, itu sudah cukup sebagai eksplorasi konsep.

### 🧩 Cek Pemahaman

**1. Kenapa `login.html` sengaja TIDAK memiliki sidebar seperti 4 halaman admin lainnya?**
- a) Lupa ditambahkan
- b) Pengguna belum "masuk" ke area admin sebelum login berhasil, jadi sidebar tidak relevan ditampilkan
- c) Login tidak butuh styling
- d) Sidebar cuma untuk halaman dengan tabel

**2. Mulai minggu depan (W07), fokus utama pengembangan project berubah dari...**
- a) Membangun halaman baru menjadi menambah lapisan interaktivitas dan logika ke halaman yang sudah ada
- b) HTML menjadi CSS
- c) Desktop menjadi mobile
- d) Publik menjadi admin

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — sidebar berisi navigasi untuk area yang memerlukan otentikasi; sebelum login berhasil, pengguna belum seharusnya melihat/mengakses menu-menu itu.
2. **a)** — setelah 6 minggu membangun SEMUA struktur halaman (publik+admin), fokus berikutnya adalah menghidupkannya dengan JavaScript (interaktivitas) dan PHP (logika sungguhan), bukan menambah halaman baru lagi.

</details>

> 🎯 **Milestone 10:** Project UMKM kalian sekarang punya area admin yang lengkap dan koheren, konsisten dengan sisi publik dalam hal warna brand dan kualitas struktur.

---

## ➡️ Lanjut ke Bagian 11

Enam minggu perjalanan — dari halaman kosong sampai website 10 halaman lengkap (publik + admin). Bagian terakhir merangkum semuanya, plus diskusi, quiz, dan tugas mandiri, sekaligus persiapan menghadapi UTS minggu depan.

**[Lanjut ke Bagian 11: Penutup — Ringkasan, Diskusi, Quiz & Tugas →](view.html?file=materi/week-06/materi-11.md)**

[← Kembali ke Bagian 9](view.html?file=materi/week-06/materi-9.md) | [Daftar Isi](view.html?file=materi/week-06/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 6, Bagian 10/11</i></p>
