📍 **Bagian 11 dari 11** — Minggu 5: Advanced HTML & CSS: Membangun Website Multi-Halaman
[← Bagian 10](view.html?file=materi/week-05/materi-10.md) | [Daftar Isi](view.html?file=materi/week-05/materi.md)

---

# PENUTUP MINGGU 5 (40 menit)

## Ringkasan

Hari ini project kalian berkembang dari 2 halaman jadi website 5 halaman yang lengkap dan profesional:

1. **Sitemap & Breadcrumb** — merencanakan struktur sebelum membangun, jejak navigasi yang jelas
2. **Halaman Detail Produk** — grid 2 kolom, `<dl>` untuk spesifikasi, dan sadar akan keterbatasan HTML statis (motivasi untuk W11)
3. **Halaman Tentang Kami** — cerita usaha, nilai/keunggulan 3 kolom, timeline opsional
4. **Halaman Kontak Lanjutan** — info + form 2 kolom, placeholder peta
5. **Badge & Label** — status produk, positioning dasar
6. **Pricing Card** — price anchoring, paket ditonjolkan
7. **Testimonial** — social proof, etika testimoni fiktif
8. **Call-to-Action** — teks spesifik, kontras visual, prinsip paradox of choice
9. **Footer Lengkap** — 3 kolom, konsisten di semua halaman
10. **Menyatukan Semua Halaman** — link audit, user flow yang koheren

## Diskusi Kelas

1. Dari 5 halaman project kalian, halaman mana yang paling sulit dibangun? Kenapa?
2. Coba jelaskan ke teman: kenapa halaman Detail Produk butuh 1 file terpisah untuk TIAP produk di HTML murni? Bagaimana ini akan berubah nanti di W11?
3. Pola desain mana (badge/pricing/testimonial/CTA) yang menurut kalian paling relevan untuk tema usaha kalian? Kenapa?
4. Ceritakan pengalaman melakukan link audit di project kalian sendiri — apakah kalian menemukan link yang salah/mati?
5. Bandingkan user flow project kalian dengan proyek referensi dosen — apakah alurnya sama-sama terasa natural?

## Kesalahan Umum Minggu Ini

1. **Nav/footer tidak konsisten** antar 5 halaman — beda urutan link, beda styling
2. **Lupa breadcrumb** di halaman Detail Produk
3. **Halaman Tentang generik** — tidak benar-benar personal/spesifik ke usaha kalian
4. **Testimoni memakai nama orang sungguhan** tanpa izin (masalah etika)
5. **Terlalu banyak CTA bersaing** dalam satu section (paradox of choice)
6. **Link mati** — nama produk di katalog belum di-link ke detail, atau breadcrumb salah alamat
7. **Pricing card dipaksakan** untuk tema yang tidak relevan (bukan masalah besar kalau memang dilewati dengan alasan jelas)

## Best Practice

1. Rencanakan sitemap SEBELUM mulai membangun halaman baru
2. Breadcrumb untuk halaman dengan struktur lebih dari 1 level dari Beranda
3. Nav dan footer harus 100% identik di semua halaman — audit manual tiap kali menambah halaman baru
4. Satu CTA utama per section, teks spesifik bukan generik
5. Testimoni boleh fiktif untuk latihan, TAPI jangan pernah pakai identitas orang sungguhan
6. Lakukan link audit setiap kali menambah/mengubah struktur navigasi
7. Pikirkan user flow: dari titik manapun pengunjung berada, apakah mereka tahu langkah selanjutnya?

## Mini Challenge (Opsional, Bonus Poin Keaktifan)

Pilih SATU website UMKM/bisnis kecil sungguhan (bisa dicari lewat Google Maps/Instagram bisnis lokal Ketapang), coba petakan sitemap mereka (halaman apa saja yang mereka punya) dan identifikasi pola desain (badge/CTA/testimonial) yang mereka pakai. Share temuan ke grup kelas.

## Quiz

### Pilihan Ganda (10 soal)

1. Elemen navigasi yang menunjukkan posisi pengguna dalam struktur halaman (Beranda / Menu / Detail) disebut...
   a) Sitemap b) Breadcrumb c) Footer d) CTA

2. Elemen HTML paling tepat untuk spesifikasi produk (istilah:keterangan) adalah...
   a) `<table>` b) `<dl>` c) `<ul>` d) `<article>`

3. Kenapa HTML murni butuh 1 file terpisah untuk tiap detail produk?
   a) Aturan HTML5 b) Belum ada server-side logic untuk mengisi template dengan data berbeda, baru datang di W11 c) Supaya SEO lebih baik d) Supaya loading lebih cepat

4. Prinsip psikologi harga yang menonjolkan satu paket sebagai "paling populer" disebut...
   a) Social proof b) Price anchoring c) Paradox of choice d) Mobile-first

5. Testimoni pelanggan efektif meyakinkan karena prinsip...
   a) Price anchoring b) Social proof c) Cascade CSS d) Breadcrumb

6. Teks CTA yang lebih baik adalah...
   a) "Klik Di Sini" b) "Lihat Menu Lengkap" c) "OK" d) "Submit"

7. "Paradox of choice" dalam konteks CTA berarti...
   a) Semakin banyak CTA semakin baik b) Terlalu banyak pilihan CTA membingungkan pengunjung c) CTA tidak pernah membingungkan d) CTA harus berwarna cerah

8. Footer yang baik biasanya berisi...
   a) Cuma copyright b) Identitas usaha, navigasi, dan info kontak c) Cuma gambar besar d) Form login

9. `aria-current="page"` pada breadcrumb menandai...
   a) Halaman pertama b) Halaman yang sedang dibuka (item terakhir breadcrumb) c) Semua link d) Halaman error

10. "Link audit" adalah praktik...
    a) Menghitung kecepatan loading b) Memeriksa semua link benar-benar berfungsi, tidak ada yang mati c) Validasi HTML W3C d) Mengecek kontras warna

**Kunci:** 1-b, 2-b, 3-b, 4-b, 5-b, 6-b, 7-b, 8-b, 9-b, 10-b

### Benar/Salah (5 soal)

1. Halaman Detail Produk sebaiknya masuk ke nav utama seperti Beranda dan Katalog. **(Salah)**
2. Testimoni project latihan boleh memakai nama fiktif, tapi tidak boleh nama orang sungguhan tanpa izin. **(Benar)**
3. Footer boleh berbeda-beda tampilannya di tiap halaman, tidak masalah. **(Salah)**
4. Pricing card cocok untuk SEMUA jenis usaha tanpa terkecuali. **(Salah)**
5. Link audit sebaiknya dilakukan setiap kali struktur navigasi berubah. **(Benar)**

### Uraian Singkat (5 soal)

1. Jelaskan kenapa breadcrumb tidak selalu diperlukan di semua halaman — kapan dibutuhkan, kapan tidak?
2. Jelaskan konsep price anchoring pada pricing card dengan contoh konkret.
3. Jelaskan 3 prinsip CTA yang efektif.
4. Jelaskan kenapa konsistensi nav dan footer di semua halaman sangat penting.
5. Jelaskan apa itu "user flow" dan bagaimana cara mengujinya di project kalian sendiri.

**Kunci Jawaban Uraian:**
1. Dibutuhkan untuk halaman dengan struktur lebih dari 1 level dari Beranda (misal Katalog → Detail Produk); tidak diperlukan untuk halaman 1 level (Tentang, Kontak) karena nav utama sudah cukup jelas.
2. Menonjolkan satu paket (biasanya tengah) secara visual — warna solid, sedikit lebih besar, badge "Populer" — mengarahkan perhatian pengunjung ke opsi yang paling menguntungkan bisnis, alih-alih membandingkan semua opsi secara netral.
3. Teks spesifik (bukan generik "Klik Di Sini"), satu CTA utama per section (hindari paradox of choice), kontras visual tinggi supaya menonjol dari konten sekitar.
4. Karena nav/footer muncul di SETIAP halaman — inkonsistensi membuat pengunjung bingung dan website terlihat tidak profesional/tidak terawat.
5. User flow adalah alur pengunjung berpindah dari satu halaman/keputusan ke keputusan berikutnya tanpa merasa "buntu"; cara mengujinya: mainkan peran pengunjung baru, klik semua link secara berurutan dari Beranda, perhatikan apakah selalu ada arah jelas untuk melangkah.

## Tugas Mandiri

**Tugas:** Selesaikan website 5 halaman project UMKM kalian sesuai checklist Bagian 10, lalu commit progresnya.

**Langkah:**
1. Pastikan 5 halaman lengkap (Beranda, Katalog, Detail Produk, Tentang, Kontak) dengan nav+footer konsisten.
2. Lakukan link audit manual, catat dan perbaiki link yang salah.
3. Pastikan minimal 1 pola desain dari Bagian 5-8 (badge/pricing/testimonial/CTA) diterapkan.
4. Commit progres:
```bash
git add .
git commit -m "Minggu 5: Website multi-halaman lengkap dengan pola desain modern"
```

**Rubrik Penilaian (skala 0-100):**

| Kriteria | Bobot | Indikator |
|----------|-------|-----------|
| Kelengkapan halaman | 25% | 5 halaman lengkap, konten relevan dan personal (bukan generik) |
| Konsistensi nav/footer | 20% | Identik di semua halaman, link audit lolos |
| Pola desain | 25% | Badge/pricing/testimonial/CTA diterapkan dengan tepat |
| User flow | 15% | Alur navigasi terasa alami, breadcrumb tepat guna |
| Kerapian & etika | 15% | Testimoni fiktif etis, commit git rapi |

## Progress Proyek Semester

- [x] W01: Folder proyek, git init, tema UMKM
- [x] W02: Beranda + Katalog (semantik, form, aksesibilitas)
- [x] W03: Styling CSS penuh (warna, typography, CSS Variables)
- [x] W04: Responsive layout + styling lengkap dengan Tailwind
- [x] W05: Website multi-halaman lengkap (5 halaman + pola desain)
- [ ] W06: Antarmuka halaman admin/manage
- [ ] ... (akan bertambah tiap minggu)

## Persiapan Pertemuan Berikutnya (Minggu 6)

Minggu depan kita membangun sisi LAIN dari project kalian — halaman admin/manage (tabel daftar produk, form tambah/edit, badge status) yang nanti akan "dihidupkan" dengan PHP+database mulai W12-14. Sebelum datang minggu depan:
1. Pastikan project UMKM kalian sudah commit progres minggu ini
2. Coba amati dashboard admin aplikasi apapun yang pernah kalian pakai (Instagram Business, marketplace seller center, dst) — perhatikan pola tabel, tombol aksi (edit/hapus), dan status produk
3. Tidak perlu install apapun tambahan

---

Selesai sudah Minggu 5. Sampai jumpa di Minggu 6 — saatnya membangun sisi admin dari project kalian.

[← Kembali ke Bagian 10](view.html?file=materi/week-05/materi-10.md) | [Daftar Isi](view.html?file=materi/week-05/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 5, Bagian 11/11</i></p>
