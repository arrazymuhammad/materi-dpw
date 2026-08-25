📍 **Bagian 10 dari 11** — Minggu 5: Advanced HTML & CSS: Membangun Website Multi-Halaman
[← Bagian 9](view.html?file=materi/week-05/materi-9.md) | [Daftar Isi](view.html?file=materi/week-05/materi.md)

---

# LANGKAH 10 — MENYATUKAN SEMUA HALAMAN (40 menit)

## Checklist Konsistensi 5 Halaman

**Coba sekarang**, buka SEMUA 5 halaman project UMKM kalian satu per satu (`index.html`, `katalog.html`, `detail-produk.html`, `tentang.html`, `kontak.html`), pastikan:

- [ ] Tailwind CDN + config warna SAMA persis di semua halaman (Bagian W04)
- [ ] Nav global (Beranda, Menu, Tentang, Kontak) IDENTIK di semua halaman
- [ ] Footer 3-kolom IDENTIK di semua halaman (Bagian 9)
- [ ] Breadcrumb ada di halaman yang butuh (Detail Produk, minimal) (Bagian 1)
- [ ] Skema warna dan typography konsisten (tidak ada halaman yang "beda gaya" sendiri)
- [ ] Dark mode berfungsi di SEMUA halaman, bukan cuma sebagian
- [ ] Semua link nav benar-benar mengarah ke file yang ada (tidak ada link mati/404)

## Audit Link: Cek Semua Link Benar-Benar Jalan

**Coba sekarang**, dari `index.html`, klik SATU PER SATU semua link (nav, CTA, card produk, footer) — pastikan semuanya mengarah ke halaman yang benar, tidak ada yang error 404. Ulangi dari tiap halaman lain. Ini disebut **link audit** — praktik yang wajib dilakukan developer sebelum website dianggap "selesai", karena link mati adalah salah satu hal paling merusak kepercayaan pengunjung.

| Dari Halaman | Link yang Harus Dicek |
|--------------|--------------------------|
| `index.html` | Nav (4 link), CTA section, card "Lihat Detail →", footer (semua link) |
| `katalog.html` | Nav, nama produk → `detail-produk.html`, footer |
| `detail-produk.html` | Nav, breadcrumb (2 link), tombol "Pesan Sekarang" → `kontak.html`, footer |
| `tentang.html` | Nav, breadcrumb, footer |
| `kontak.html` | Nav, breadcrumb, footer |

## Bandingkan dengan Proyek Referensi

Proyek referensi "Kedai Kopi Nusantara" sekarang punya 5 halaman lengkap. Jelajahi semuanya: **[Beranda](materi/week-05/referensi/index.html)** / **[Katalog](materi/week-05/referensi/katalog.html)** / **[Detail Produk](materi/week-05/referensi/detail-produk.html)** / **[Tentang](materi/week-05/referensi/tentang.html)** / **[Kontak](materi/week-05/referensi/kontak.html)**.

**Coba sekarang**, klik-klik semua link di proyek referensi (mainkan peran "pengunjung baru") — perhatikan bagaimana alur navigasi terasa alami: Beranda → lihat produk unggulan → klik "Lihat Detail" → baca detail → klik "Pesan Sekarang" → sampai di Kontak. Ini yang disebut **user flow** yang baik — pengunjung tidak pernah merasa "buntu" tidak tahu harus ke mana.

## Bingung Struktur Project Personal Kamu?

Lihat **[contoh lengkap project personal minggu ini](materi/week-05/personal-contoh/blog-pribadi.html)** dan **[contoh detail-hobi.html](materi/week-05/personal-contoh/detail-hobi.html)** — jangan disalin persis, ini cuma gambaran bentuk akhir.

### 🧩 Cek Pemahaman

**1. Apa itu "link audit" dan kenapa penting dilakukan sebelum website dianggap selesai?**
- a) Mengecek kecepatan loading gambar
- b) Memeriksa satu-satu semua link benar-benar mengarah ke halaman yang benar, tidak ada yang 404
- c) Menghitung jumlah halaman di website
- d) Mengecek validasi HTML W3C

**2. Apa yang dimaksud "user flow" yang baik dalam konteks navigasi multi-halaman?**
- a) Website yang punya banyak sekali halaman
- b) Pengunjung selalu tahu langkah selanjutnya, tidak pernah merasa "buntu" harus ke mana
- c) Website yang loading sangat cepat
- d) Warna yang konsisten di semua halaman

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — link audit memastikan semua link (nav, CTA, footer, dst) benar-benar berfungsi mengarah ke halaman yang tepat; link mati sangat merusak kepercayaan dan pengalaman pengunjung.
2. **b)** — user flow yang baik berarti di setiap titik, pengunjung punya arah jelas untuk melangkah selanjutnya (lihat detail, hubungi, dst), bukan dibiarkan bingung tanpa CTA/link yang jelas.

</details>

> 🎯 **Milestone 10:** Project UMKM kalian sekarang jadi website 5 halaman yang benar-benar koheren — nav dan footer konsisten, semua link berfungsi, user flow terasa alami dari Beranda sampai Kontak.

---

## ➡️ Lanjut ke Bagian 11

Kita sudah menempuh perjalanan panjang: dari 2 halaman sederhana jadi website 5 halaman lengkap dengan pola-pola desain profesional. Bagian terakhir merangkum semuanya, plus diskusi, quiz, dan tugas mandiri.

**[Lanjut ke Bagian 11: Penutup — Ringkasan, Diskusi, Quiz & Tugas →](view.html?file=materi/week-05/materi-11.md)**

[← Kembali ke Bagian 9](view.html?file=materi/week-05/materi-9.md) | [Daftar Isi](view.html?file=materi/week-05/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 5, Bagian 10/11</i></p>
