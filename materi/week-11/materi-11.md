📍 **Bagian 11 dari 11** — Minggu 11: PHP Dasar & Templating: Halaman Dinamis dengan Struktur Reusable
[← Bagian 10](view.html?file=materi/week-11/materi-10.md) | [Daftar Isi](view.html?file=materi/week-11/materi.md)

---

# PENUTUP MINGGU 11 (35 menit)

## Ringkasan

Minggu paling transformatif semester ini — project kalian resmi jadi website DINAMIS:

1. **Kenalan PHP** — server-side, tag `<?php ?>`, tidak pernah terlihat browser
2. **Sintaks Dasar** — `$variabel`, `echo`, titik untuk gabung string, interpolation kutip ganda
3. **Tipe Data & Operator** — mirip JS, `===` tetap wajib, type juggling
4. **Array & Array Asosiatif** — padanan object JS, array of associative arrays
5. **Kontrol Alur** — `if/elseif/else`, `foreach` (paling sering dipakai)
6. **Migrasi .html → .php** — rename massal, link audit
7. **include/require** — masalah duplikasi nav/footer AKHIRNYA selesai, `$halaman_aktif`
8. **Render dari Array PHP** — sintaks alternatif, HTML lengkap sejak server
9. **Function PHP** — `formatRupiah()`, `includes/functions.php`
10. **Terapkan ke Semua Halaman** — admin dengan template sendiri, audit menyeluruh

## Diskusi Kelas

1. Rasakan bedanya: bagaimana perasaan kalian saat MENGHAPUS nav/footer duplikat dari 10 file, diganti 2 baris `include`?
2. Bandingkan render W10 (JavaScript) dan W11 (PHP) — kapan masing-masing lebih cocok dipakai di dunia nyata?
3. Kenapa `require` (bukan `include`) dipilih untuk header/footer? Diskusikan konsekuensi kalau salah pilih.
4. Ceritakan kesulitan TERBESAR migrasi minggu ini — variabel, array asosiatif, atau templating?
5. Refleksikan: PHP di W11 ini "jembatan sempit" (bukan backend course penuh) — bagian mana yang membuat kalian penasaran untuk belajar LEBIH JAUH nanti (di DPW2/Laravel)?

## Kesalahan Umum Minggu Ini

1. **Lupa tanda `$`** di depan nama variabel
2. **Pakai `+` untuk gabung string** alih-alih titik (`.`)
3. **Lupa ganti `.html` jadi `.php`** di SEBAGIAN link, sisanya lupa
4. **`include` dipakai untuk file WAJIB** (header/footer) — seharusnya `require`
5. **Lupa `$judul_halaman`/`$halaman_aktif` diset SEBELUM `require_once header.php`**
6. **Kurung kurawal `{ }` "nyasar"** saat PHP campur HTML tanpa sintaks alternatif
7. **Path `include` salah dari folder `admin/`** — lupa relative path berbeda

## Best Practice

1. Biasakan `require_once` untuk file WAJIB (header, footer, functions)
2. Pisahkan tanggung jawab: `header.php`/`footer.php` (templating), `data-produk.php` (data), `functions.php` (logika)
3. Pakai sintaks alternatif (`: ... endforeach;`) saat PHP banyak campur HTML
4. SELALU set `$judul_halaman`/`$halaman_aktif` sebelum include header
5. Bungkus logika berulang (format harga, dst) jadi function
6. Audit MENYELURUH (Console + link + tampilan) setelah migrasi besar
7. Tampilan HARUS identik sebelum dan sesudah migrasi — kalau berubah, ada yang salah

## Mini Challenge (Opsional, Bonus Poin Keaktifan)

Tambahkan function `singkatDeskripsi($teks, $panjang)` yang memotong deskripsi produk jadi maksimal N karakter (tambahkan "..." di akhir kalau dipotong) — pakai fungsi bawaan PHP `substr()`. Terapkan ke card produk katalog. Share ke grup kelas.

## Quiz

### Pilihan Ganda (10 soal)

1. Setiap variabel PHP wajib diawali tanda...
   a) `#` b) `$` c) `@` d) `&`

2. Operator penggabungan string di PHP adalah...
   a) `+` b) `.` c) `&` d) `,`

3. Padanan PHP untuk object JavaScript adalah...
   a) Array biasa b) Array asosiatif c) String d) Function

4. Perulangan PHP yang paling umum dipakai untuk array adalah...
   a) `while` b) `foreach` c) `do-while` d) `switch`

5. Kenapa `require` lebih disarankan dari `include` untuk header/footer?
   a) Lebih cepat b) Kalau file hilang, require berhenti total (mencegah halaman rusak diam-diam) c) include sudah usang d) Tidak ada beda

6. `$halaman_aktif` dipakai untuk...
   a) Mengubah warna halaman b) Menyorot menu nav yang sesuai dengan halaman saat ini c) Menghitung pengunjung d) Validasi form

7. `count($array)` di PHP setara dengan apa di JavaScript?
   a) `array.length` b) `array.count()` c) `array.size` d) `array.total`

8. Sintaks alternatif `foreach (...): ... endforeach;` dipakai karena...
   a) Wajib menurut PHP b) Lebih rapi saat PHP bercampur banyak dengan HTML c) Lebih cepat dieksekusi d) Kurung kurawal tidak didukung

9. Kenapa admin butuh folder `includes/` terpisah dari publik?
   a) Aturan wajib PHP b) Struktur layout (sidebar vs nav horizontal) berbeda total c) Supaya lebih rumit d) Tidak perlu terpisah

10. Setelah migrasi `.html` ke `.php` dengan benar, tampilan halaman seharusnya...
    a) Berubah total b) Identik seperti sebelumnya (migrasi struktural, bukan visual) c) Menjadi lebih lambat d) Kehilangan gambar

**Kunci:** 1-b, 2-b, 3-b, 4-b, 5-b, 6-b, 7-a, 8-b, 9-b, 10-b

### Benar/Salah (5 soal)

1. Kode PHP bisa dilihat pengguna lewat Ctrl+U seperti HTML biasa. **(Salah)**
2. File `.php` tanpa kode PHP sama sekali tetap bisa diakses seperti file `.html`. **(Benar)**
3. `include`/`require` menggabungkan isi file lain persis di lokasi pemanggilannya. **(Benar)**
4. `$halaman_aktif` harus diset SETELAH `require_once header.php`, bukan sebelumnya. **(Salah)**
5. Array asosiatif PHP memakai tanda panah `=>` untuk memisahkan kunci dan nilai. **(Benar)**

### Uraian Singkat (5 soal)

1. Jelaskan kenapa kode PHP tidak pernah bisa dilihat pengguna, berbeda dari HTML/CSS/JS.
2. Jelaskan bagaimana `include`/`require` menyelesaikan masalah duplikasi nav/footer yang dikeluhkan sejak W02.
3. Jelaskan perbedaan render katalog W10 (JavaScript) dan W11 (PHP), termasuk kapan masing-masing lebih cocok.
4. Jelaskan kenapa `$judul_halaman` dan `$halaman_aktif` harus diset SEBELUM memanggil `require_once "includes/header.php"`.
5. Jelaskan kenapa admin membutuhkan file templating (`header.php`/`footer.php`) yang terpisah dari publik.

**Kunci Jawaban Uraian:**
1. PHP adalah bahasa server-side, dieksekusi SEPENUHNYA di server sebelum hasil dikirim ke browser — yang diterima browser hanya HTML hasil akhirnya, kode sumber PHP-nya tidak pernah ikut terkirim.
2. Dengan `include`/`require`, nav dan footer ditulis SEKALI di file terpisah (`header.php`/`footer.php`), lalu "disisipkan" ke SEMUA halaman lewat satu baris kode — mengubah satu link cukup dilakukan di SATU tempat, otomatis berlaku ke semua halaman yang meng-include-nya.
3. W10: render terjadi di browser (client-side) SETELAH halaman dimuat, cocok untuk interaktivitas TANPA reload (search real-time). W11: render terjadi di server SEBELUM dikirim, HTML sudah lengkap sejak awal, cocok untuk konten yang sama bagi semua pengunjung saat itu.
4. Karena `header.php` MEMBUTUHKAN nilai variabel itu (untuk `<title>` dan menyorot menu aktif) SAAT ia dijalankan; kalau di-set SETELAH include, `header.php` sudah selesai diproses dan variabelnya belum ada nilainya saat dibutuhkan.
5. Karena struktur layout admin (sidebar vertikal) secara fundamental berbeda dari nav publik (horizontal) — memaksakan template yang sama akan membuat kode lebih rumit dan sulit dipelihara dibanding memisahkannya.

## Tugas Mandiri

**Tugas:** Selesaikan migrasi PHP + templating project UMKM kalian sesuai checklist Bagian 10, lalu commit progresnya.

**Langkah:**
1. Pastikan SEMUA 10 halaman berekstensi `.php`, dengan templating `include`/`require` lengkap.
2. Katalog di-render dari `data-produk.php` lewat `foreach`.
3. `functions.php` berisi minimal `formatRupiah()`.
4. Audit MENYELURUH — Console bersih, link tidak 404, tampilan identik seperti sebelum migrasi.
5. Commit progres:
```bash
git add .
git commit -m "Minggu 11: PHP dasar dan templating - migrasi ke .php dengan include/require"
```

**Rubrik Penilaian (skala 0-100):**

| Kriteria | Bobot | Indikator |
|----------|-------|-----------|
| Migrasi .php & link | 20% | Semua halaman .php, link audit lolos |
| Templating include/require | 30% | Nav/footer tidak lagi duplikat, `$halaman_aktif` berfungsi |
| Render dari array PHP | 25% | Katalog (dan admin/produk) di-render `foreach` dari data |
| Function reusable | 15% | `formatRupiah()` dan minimal 1 function lain |
| Kerapian & konsistensi | 10% | Tampilan identik sebelum/sesudah, struktur folder rapi |

## Progress Proyek Semester

- [x] W01-W10: Frontend lengkap (HTML, CSS, Tailwind, JS)
- [x] W11: PHP dasar & templating — migrasi ke .php, include/require, render array
- [ ] W12: Mengenal Database & phpMyAdmin

## Persiapan Pertemuan Berikutnya (Minggu 12)

Minggu depan kita kenalan dengan DATABASE MySQL lewat phpMyAdmin — merancang tabel `produk` sungguhan sesuai skema `PROJECT_BRIEF.md`. Ini FONDASI untuk W13 (koneksi PDO) dan W14 (CRUD). Sebelum datang minggu depan:
1. Pastikan project UMKM kalian sudah commit progres minggu ini
2. Pastikan Laragon MySQL aktif (bukan cuma Apache) — coba buka `http://localhost/phpmyadmin` sekarang, pastikan bisa diakses
3. Review kembali skema tabel `produk` di `PROJECT_BRIEF.md` (id, nama, kategori, harga, deskripsi, gambar) — inilah yang akan kalian BUAT SUNGGUHAN minggu depan

---

Selesai sudah Minggu 11 — dan project kalian resmi jadi website PHP dinamis. Sampai jumpa di Minggu 12, saatnya data BENAR-BENAR tersimpan di database.

[← Kembali ke Bagian 10](view.html?file=materi/week-11/materi-10.md) | [Daftar Isi](view.html?file=materi/week-11/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 11, Bagian 11/11</i></p>
