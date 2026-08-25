📍 **Bagian 10 dari 11** — Minggu 13: Connecting PHP to MySQL with PDO: Menampilkan Data Asli
[← Bagian 9](view.html?file=materi/week-13/materi-9.md) | [Daftar Isi](view.html?file=materi/week-13/materi.md)

---

# LANGKAH 10 — TERAPKAN KE PROJECT KAMU (25 menit)

Bagian ini adalah **checklist rekap penuh** — pastikan project UMKM kalian sudah menuntaskan SEMUA langkah dari Bagian 1-9.

## Checklist PDO Project UMKM

**Coba sekarang**, periksa satu per satu:

- [ ] `includes/koneksi.php` sudah dibuat dengan `try-catch`, berhasil tersambung ke database (Bagian 2)
- [ ] `includes/data-produk.php` (atau nama file setara) sudah diganti dari array statis jadi hasil `$pdo->query(...)->fetchAll(PDO::FETCH_ASSOC)` (Bagian 3-4)
- [ ] SEMUA halaman publik (beranda, katalog) menampilkan data ASLI dari database, tampilan IDENTIK seperti sebelum migrasi (Bagian 4, 7)
- [ ] Query yang melibatkan input pengguna (`$_GET`, dst) SELALU pakai `prepare()`+`execute()`, TIDAK PERNAH digabung langsung ke string query (Bagian 5)
- [ ] Halaman detail produk sudah dinamis berdasar `?id=`, dengan penanganan kasus "tidak ditemukan" (Bagian 6)
- [ ] Link "Lihat Detail" di katalog/beranda sudah menyertakan `?id=<?php echo $produk['id']; ?>` (Bagian 6-7)
- [ ] Dashboard admin (kalau ada perhitungan agregat seperti jumlah kategori) sudah memakai query SQL yang sesuai, BUKAN hardcode (Bagian 8)
- [ ] Audit alur end-to-end (klik produk di katalog → detail yang benar tampil) sudah diuji manual (Bagian 7)
- [ ] Tidak ada error PHP/SQL yang tersisa di Console/tampilan halaman manapun

## Verifikasi Terakhir: Bandingkan dengan Sebelum Migrasi

**Coba sekarang**, buka project UMKM kalian versi SEBELUM minggu ini (kalau masih tersimpan di commit Git sebelumnya, `git log` dan `git show` bisa membantu melihatnya) dan versi SEKARANG berdampingan — pastikan TIDAK ADA perbedaan visual, kecuali fitur BARU: link detail produk yang sekarang benar-benar bekerja per-produk.

## Refleksi

**Coba sekarang**, tuliskan (untuk diri sendiri, tidak perlu dikumpulkan) 2-3 kalimat: bagian mana dari migrasi PDO minggu ini yang terasa PALING mudah, dan bagian mana yang PALING butuh pengulangan sebelum benar-benar paham? Ini membantu kalian menyadari sendiri area mana yang perlu direview sebelum masuk W14 (CRUD penuh), yang akan membangun LANGSUNG di atas fondasi PDO minggu ini.

### 🧩 Cek Pemahaman

**1. Kenapa "membandingkan tampilan sebelum dan sesudah migrasi" tetap jadi langkah verifikasi penting, padahal sudah dilakukan juga di Bagian 4?**
- a) Karena Bagian 4 tidak cukup teliti
- b) Karena SEKARANG lebih banyak halaman dan fitur (detail dinamis, dashboard) sudah ditambahkan sejak Bagian 4 — verifikasi ulang di akhir memastikan SELURUH rangkaian perubahan tetap konsisten
- c) Tidak perlu diulang, ini pertanyaan jebakan
- d) Karena setiap bagian materi wajib punya checklist

**2. Kenapa penting mengenali bagian mana dari materi minggu ini yang PALING sulit dipahami, sebelum masuk W14?**
- a) Sekadar formalitas refleksi
- b) Karena W14 (CRUD penuh) akan membangun LANGSUNG di atas konsep PDO/prepared statement minggu ini — kesenjangan pemahaman yang tidak disadari sekarang akan menumpuk jadi masalah lebih besar minggu depan
- c) Karena akan ada ujian dadakan
- d) Tidak penting, semua akan dijelaskan ulang dari nol di W14

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — verifikasi Bagian 4 dilakukan segera SETELAH migrasi dasar (`$data_produk`); banyak perubahan tambahan terjadi sesudahnya (detail dinamis, dashboard), sehingga verifikasi MENYELURUH di akhir minggu tetap perlu untuk menangkap regresi yang mungkin muncul di langkah-langkah berikutnya.
2. **b)** — W14 secara eksplisit adalah KELANJUTAN LANGSUNG dari fondasi PDO minggu ini (`INSERT`/`UPDATE`/`DELETE` lewat form, semuanya pakai prepared statement yang sama); menyadari titik lemah sekarang jauh lebih murah diperbaiki dibanding menumpuknya sampai W14.

</details>

> 🎯 **Milestone 10:** Project UMKM kalian sepenuhnya terhubung ke database lewat PDO, aman dari SQL Injection, dan siap jadi fondasi untuk CRUD penuh minggu depan.

---

## ➡️ Lanjut ke Bagian 11

Terakhir untuk minggu ini: ringkasan, diskusi kelas, kesalahan umum, quiz, dan tugas mandiri.

**[Lanjut ke Bagian 11: Penutup — Ringkasan, Diskusi, Quiz, Tugas →](view.html?file=materi/week-13/materi-11.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 13, Bagian 10/11</i></p>
