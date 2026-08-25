<!--
[lesson]
title: Buktikan localhost vs file://
description: Membuktikan perbedaan membuka file PHP melalui file:// dan http://localhost serta memahami peran web server dalam eksekusi PHP.
-->

> [markdown]

📍 **Bagian 8 dari 11** — Minggu 1: Web Fundamentals & Dev Environment
[← Bagian 7](view.html?file=materi/week-01/materi-7.md) | [Daftar Isi](view.html?file=materi/week-01/materi.md)

---

# LANGKAH 8 — BUKTIKAN LOCALHOST VS FILE:// (30 menit)

Sekarang kita buktikan sendiri kenapa perbedaan `http://localhost/` dan `file:///` itu **sangat penting** — ini akan jadi dasar kebiasaan kalian sepanjang semester, terutama mulai minggu 11 saat proyek mulai pakai PHP.

> [interactive]

**Coba sekarang, ikuti persis:**

1. Pastikan Laragon sudah **Start All** (Apache menyala).
2. Buka VS Code, buat file baru: `D:\laragon\www\dpw\tes.txt`, isi dengan teks bebas "Hello POLITAP".
3. **Akses lewat localhost:** buka browser, ketik `http://localhost/dpw/tes.txt` → teksnya muncul ✅
4. **Akses langsung lewat file:** buka browser tab baru, ketik `file:///D:/laragon/www/dpw/tes.txt` → teksnya juga muncul ✅ (untuk file teks biasa, dua cara ini sama saja)
5. Sekarang buat file PHP: `D:\laragon\www\dpw\tes.php`, isinya:
> [code][interactive]
> [code]

```php
<?php echo "Tanggal hari ini: " . date("d/m/Y"); ?>
```
6. **Akses lewat localhost:** `http://localhost/dpw/tes.php` → muncul "Tanggal hari ini: 24/08/2026" ✅ (PHP-nya benar-benar dijalankan!)
7. **Akses langsung lewat file:** `file:///D:/laragon/www/dpw/tes.php` → yang muncul adalah **kode PHP mentah**, `<?php echo ... ?>` tertulis apa adanya, tidak dieksekusi sama sekali ❌

![Screenshot dua jendela browser berdampingan — kiri via http://localhost/dpw/tes.php menampilkan tanggal, kanan via file:/// menampilkan kode PHP mentah](placeholder-localhost-vs-file.png)

**Kesimpulan yang harus kamu ingat sampai akhir semester:** file `.php` **HARUS** diakses lewat `http://localhost/` supaya Apache bisa menjalankan PHP-nya. Buka lewat `file:///` (misalnya double-click file dari File Explorer) tidak akan pernah menjalankan kode PHP-nya — cuma menampilkan teksnya mentah-mentah.

## Kenapa Bisa Begitu? Penjelasan Teknis Singkat

Waktu kamu buka `file:///...`, browser **langsung** membaca isi file dari hard disk-mu tanpa perantara apapun — Apache tidak dilibatkan sama sekali. Browser tidak tahu (dan tidak peduli) bahwa isi file itu ditulis dalam bahasa PHP; ia cuma menampilkan teksnya apa adanya, sama seperti membuka file `.txt`.

Sebaliknya, waktu kamu buka `http://localhost/...`, permintaanmu **lewat Apache dulu**. Apache melihat ekstensi filenya `.php`, lalu memanggil PHP interpreter untuk **menjalankan** kode itu — hasil eksekusinya (bukan kode aslinya) yang dikirim balik sebagai response HTML ke browser. Inilah persis alur 7 langkah client-server yang kita bahas di Bagian 4, tapi sekarang server-nya adalah komputermu sendiri.

| Aspek | `file:///` | `http://localhost/` |
|-------|-----------|----------------------|
| Menggunakan server? | ❌ Tidak | ✅ Ya (Apache) |
| Bisa menjalankan PHP? | ❌ Tidak | ✅ Ya |
| Tercatat di tab Network? | ❌ Tidak | ✅ Ya, dengan Status 200 |
| Cocok untuk | File statis (HTML/CSS/JS) saat latihan super cepat | Proyek nyata, WAJIB begitu ada PHP |

**Coba sekarang, latihan tambahan:** buat satu file PHP lagi, `D:\laragon\www\dpw\kalkulator.php`, isinya:
```php
<?php
$angka1 = 15;
$angka2 = 27;
$hasil = $angka1 + $angka2;
echo "Hasil penjumlahan: " . $hasil;
?>
```
Buka lewat `http://localhost/dpw/kalkulator.php` — harus muncul "Hasil penjumlahan: 42". Coba ubah angka `$angka1` dan `$angka2` jadi nilai lain, simpan, refresh browser — lihat hasilnya berubah. Ini contoh paling sederhana dari "server memproses logika" yang akan kita perdalam habis-habisan mulai minggu 11.

> [quiz]

### 🧩 Cek Pemahaman

**1. Kalau kalian buka `kalkulator.php` dengan double-click dari File Explorer (lewat `file:///`), apa yang akan terjadi?**
- a) Hasil perhitungan tampil normal
- b) Muncul kode PHP mentah apa adanya, tidak dieksekusi
- c) Browser menampilkan halaman error 404
- d) File otomatis terbuka di VS Code

**2. Kenapa `http://localhost/` bisa menjalankan PHP sementara `file:///` tidak?**
- a) `file:///` cuma untuk gambar
- b) `http://localhost/` melewati Apache dulu, yang memanggil PHP interpreter sebelum hasil dikirim ke browser
- c) Sebenarnya keduanya sama saja
- d) PHP butuh koneksi internet

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — yang muncul adalah kode PHP mentah (`<?php ... ?>` apa adanya), bukan hasil perhitungannya, karena tidak ada PHP interpreter yang menjalankannya lewat `file:///`.
2. **b)** — `http://localhost/` membuat request lewat Apache dulu, yang mengenali ekstensi `.php` dan memanggil PHP interpreter untuk menjalankan kodenya sebelum hasilnya dikirim ke browser. `file:///` membaca langsung dari hard disk tanpa perantara apapun.

</details>

> 🎯 **Milestone 7 — PHP Bisa Jalan:** Kamu sudah membuktikan sendiri perbedaan `http://localhost/` vs `file:///` dengan mata kepala sendiri, bahkan sudah menjalankan logika PHP sederhana (penjumlahan). Ini konsep yang paling sering bikin bingung pemula PHP — dan kamu sudah membereskannya di minggu pertama. Demo ini akan kepakai lagi persis di minggu 11.

---

## ➡️ Lanjut ke Bagian 9

Server sudah terbukti jalan. Sekarang saatnya menyiapkan "alat tempur" utama kalian sepanjang semester: text editor VS Code, lengkap dengan ekstensi dan trik Emmet yang akan mempercepat kalian menulis kode berkali-kali lipat.

**[Lanjut ke Bagian 9: Install & Setting VS Code + Emmet →](view.html?file=materi/week-01/materi-9.md)**

[← Kembali ke Bagian 7](view.html?file=materi/week-01/materi-7.md) | [Daftar Isi](view.html?file=materi/week-01/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 1, Bagian 8/11</i></p>
