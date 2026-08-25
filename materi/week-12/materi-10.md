📍 **Bagian 10 dari 11** — Minggu 12: Mengenal Database & phpMyAdmin: Merancang Tabel Produk
[← Bagian 9](view.html?file=materi/week-12/materi-9.md) | [Daftar Isi](view.html?file=materi/week-12/materi.md)

---

# LANGKAH 10 — TERAPKAN KE PROJECT KAMU (30 menit)

Bagian ini adalah **checklist rekap penuh** — pastikan project UMKM kalian sudah menuntaskan SEMUA langkah dari Bagian 1-9, bukan cuma sebagian.

## Checklist Database Project UMKM

**Coba sekarang**, periksa satu per satu:

- [ ] MySQL menyala di Laragon (Bagian 2)
- [ ] Database dibuat dengan nama sesuai tema bisnis kalian, huruf kecil + underscore (Bagian 3)
- [ ] Tabel utama (`produk`, `layanan`, atau nama lain sesuai tema) dibuat lewat GUI dengan kolom yang sesuai skema `PROJECT_BRIEF.md` (Bagian 4-5):
  - `id` — INT, PRIMARY KEY, AUTO_INCREMENT
  - Nama entitas (teks pendek) — VARCHAR(100)
  - Kategori (teks pendek) — VARCHAR(50)
  - Harga — INT
  - Deskripsi (teks panjang) — TEXT
  - Gambar (nama file) — VARCHAR(255)
  - (Opsional) kolom tambahan sesuai kebutuhan tema kalian
- [ ] Minimal 5 baris data sungguhan sudah diisi lewat form Insert (Bagian 6)
- [ ] Sudah pernah mencoba `SELECT` dengan `WHERE` dan `ORDER BY` terhadap data kalian sendiri (Bagian 7)
- [ ] Sudah pernah mencoba `INSERT`, `UPDATE`, `DELETE` lewat tab SQL — dan SELALU memeriksa `WHERE` sebelum menjalankan (Bagian 8)
- [ ] File export `.sql` sudah tersimpan di `database/<nama_database>.sql` dalam folder project (Bagian 9)

## Audit Konsistensi Data

**Coba sekarang**, bandingkan data yang kalian isi di database dengan konten yang SUDAH ADA di halaman `katalog.php`/`admin/produk.php` (dari W11) — apakah nama produk, harga, dan kategorinya SAMA? Ini penting karena W13 akan membuat halaman-halaman itu menampilkan data LANGSUNG dari database yang baru kalian isi — kalau datanya berbeda drastis dari yang sudah ditampilkan sekarang, tampilan project kalian akan "berubah" tiba-tiba minggu depan, padahal seharusnya migrasi W13 itu **tidak terlihat** oleh pengunjung (sama seperti prinsip migrasi `.html`→`.php` di W11 Bagian 6: struktur berubah, tampilan tetap identik).

**Kalau berbeda**, sekarang saat yang tepat untuk menyamakan — baik dengan mengedit data di database (`UPDATE` lewat GUI/SQL) supaya cocok dengan kode PHP yang sudah ada, ATAU mengedit array `$data_produk` di kode PHP kalian supaya cocok dengan data database — pilih SATU sumber kebenaran dan pastikan keduanya sinkron sebelum W13.

## Refleksi: Kenapa Minggu Ini Tidak Ada Kode PHP Baru

Sengaja tidak ada satu baris kode PHP baru pun ditulis minggu ini — HANYA GUI dan SQL murni. Alasannya: memisahkan dua keterampilan yang SERING tercampur dan membingungkan pemula — (1) **merancang & mengoperasikan database** (murni soal SQL dan struktur data, tidak ada hubungannya dengan bahasa pemrograman APAPUN) vs (2) **menyambungkan program ke database** (soal PDO, koneksi, query dari dalam kode — itu W13). Dengan memisahkannya, kalau nanti ada bug di W13, kalian bisa lebih cepat mendiagnosis: "apakah ini masalah DATA-nya (cek lewat phpMyAdmin, keterampilan minggu ini) atau masalah KONEKSI PHP-nya (W13)?"

### 🧩 Cek Pemahaman

**1. Kenapa penting memastikan data di database SAMA PERSIS dengan data yang sudah ditampilkan kode PHP W11, sebelum masuk W13?**
- a) Supaya file lebih kecil ukurannya
- b) Karena migrasi ke database seharusnya TIDAK mengubah tampilan yang dilihat pengunjung — kalau data beda, tampilan project akan berubah tiba-tiba tanpa alasan jelas
- c) Tidak penting, boleh berbeda bebas
- d) Supaya query jadi lebih cepat

**2. Kenapa minggu ini SENGAJA tidak ada kode PHP baru sama sekali?**
- a) Karena PHP tidak dibutuhkan lagi mulai sekarang
- b) Untuk memisahkan keterampilan "merancang & mengoperasikan database" dari "menyambungkan program ke database", memudahkan diagnosis masalah nanti
- c) Karena waktu tidak cukup
- d) Karena database tidak berhubungan dengan PHP sama sekali

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — prinsip yang sama dengan migrasi struktural W11: perubahan di "belakang layar" (cara data disimpan) idealnya tidak terlihat oleh pengunjung; ketidaksesuaian data akan membuat perubahan itu tiba-tiba TERLIHAT saat W13, yang seharusnya dihindari.
2. **b)** — dengan memisahkan dua keterampilan ini secara eksplisit per minggu, debugging jadi lebih terarah: masalah data (di database) dan masalah koneksi (di kode PHP) punya "tempat mencari" yang jelas berbeda.

</details>

> 🎯 **Milestone 10:** Database project UMKM kalian sudah lengkap, terisi, dan SINKRON dengan tampilan yang sudah ada — siap disambungkan ke PHP minggu depan.

---

## ➡️ Lanjut ke Bagian 11

Terakhir untuk minggu ini: ringkasan, diskusi kelas, kesalahan umum, quiz, dan tugas mandiri.

**[Lanjut ke Bagian 11: Penutup — Ringkasan, Diskusi, Quiz, Tugas →](view.html?file=materi/week-12/materi-11.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 12, Bagian 10/11</i></p>
