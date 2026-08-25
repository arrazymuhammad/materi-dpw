📍 **Bagian 2 dari 11** — Minggu 11: PHP Dasar & Templating: Halaman Dinamis dengan Struktur Reusable
[← Bagian 1](view.html?file=materi/week-11/materi.md) | [Daftar Isi](view.html?file=materi/week-11/materi.md)

---

# LANGKAH 2 — SINTAKS DASAR PHP (35 menit)

## Variabel PHP: Mirip JavaScript, Beda Sintaks

```php
<?php
  $nama = "Ahmad Fauzi";
  $harga = 18000;
  $tersedia = true;

  echo $nama;
?>
```

| Aspek | JavaScript (W07) | PHP |
|-------|----------------------|-----|
| Deklarasi variabel | `let nama = "...";` | `$nama = "...";` (SELALU diawali tanda `$`) |
| Konvensi penamaan | `camelCase` (`namaProduk`) | `snake_case` LEBIH umum (`nama_produk`), walau `camelCase` juga valid |
| Menampilkan nilai | `console.log(nama);` | `echo $nama;` |
| Akhir statement | `;` (opsional tapi dianjurkan) | `;` **WAJIB**, akan ERROR kalau lupa |

⚠️ **Perbedaan PALING mencolok:** SETIAP variabel PHP HARUS diawali tanda dolar (`$`) — lupa ini adalah kesalahan paling umum bagi pemula yang baru pindah dari JavaScript.

## `echo`: Menampilkan Output

```php
<?php
  $nama = "Kopi Susu Gula Aren";
  $harga = 18000;

  echo $nama;
  echo "<br>";
  echo "Harga: Rp " . $harga; // titik (.) untuk menggabungkan teks, BUKAN plus (+) seperti JS!
?>
```

⚠️ **PHP memakai titik (`.`) untuk menggabungkan string, BUKAN `+`** (yang di PHP berarti PENJUMLAHAN angka, bukan penggabungan teks) — ini kebalikan dari kebiasaan JavaScript dan sering bikin bug tersembunyi kalau tidak hati-hati.

## String Interpolation: Mirip Template Literal JS, Beda Simbol

```php
<?php
  $nama = "Kopi Susu Gula Aren";
  $harga = 18000;

  // Cara concatenation (titik)
  echo "Nama: " . $nama . ", Harga: " . $harga;

  // Cara interpolation — variabel LANGSUNG di dalam string kutip GANDA (bukan backtick seperti JS!)
  echo "Nama: $nama, Harga: $harga";
?>
```

Ingat template literal JavaScript pakai backtick `` ` `` dan `${variabel}` (**W07 Bagian 2**) — PHP punya kemampuan SERUPA tapi dengan ATURAN BERBEDA: variabel bisa LANGSUNG ditulis di dalam string **kutip GANDA** (`"$nama"`), TANPA syntax khusus tambahan. Tapi ini **HANYA berlaku untuk kutip ganda**, TIDAK untuk kutip TUNGGAL:

```php
<?php
  $nama = "Ahmad";
  echo "Halo, $nama!";   // Output: Halo, Ahmad!  (variabel DIPROSES)
  echo 'Halo, $nama!';   // Output: Halo, $nama!  (variabel TIDAK diproses, ditampilkan APA ADANYA!)
?>
```

⚠️ Perbedaan kutip TUNGGAL vs GANDA di PHP ini SERING membingungkan pemula — kutip ganda "memproses" variabel di dalamnya, kutip tunggal TIDAK. Untuk semester ini, biasakan pakai kutip GANDA kalau ingin menyisipkan variabel.

## Komentar PHP

```php
<?php
  // Komentar satu baris (gaya JavaScript, boleh dipakai)
  # Komentar satu baris (gaya khusus PHP, jarang dipakai tapi valid)

  /* Komentar
     banyak baris */

  $nama = "Ahmad"; // komentar di akhir baris
?>
```

## Latihan Cepat (Project Personal)

**Coba sekarang** di `dpw/profil.php`:
```php
<?php
  $nama = "Ahmad Fauzi";
  $nim = "2024010203";
  $prodi = "Teknologi Informasi";
?>
<!DOCTYPE html>
<html lang="id">
<body>
  <h1>Profil Mahasiswa</h1>
  <p>Nama: <?php echo $nama; ?></p>
  <p>NIM: <?php echo $nim; ?></p>
  <p>Prodi: <?php echo $prodi; ?></p>
</body>
</html>
```
Akses lewat `http://localhost/dpw/profil.php`.

## Terapkan ke Project Kamu

**Coba sekarang**, buat file uji `assets/js/../` — eh, buat `info.php` di root project UMKM kalian, praktikkan variabel dan echo dengan data usaha kalian:
```php
<?php
  $nama_usaha = "Kedai Kopi Nusantara"; // ganti dengan nama usaha kalian
  $tahun_berdiri = 2020;
?>
<p><?php echo $nama_usaha; ?> berdiri sejak <?php echo $tahun_berdiri; ?>.</p>
```
Akses lewat `http://localhost/<nama-proyek>/info.php`, pastikan tampil benar, lalu hapus file ini setelah selesai latihan.

### 🧩 Cek Pemahaman

**1. Apa yang WAJIB ada di awal SETIAP nama variabel PHP?**
- a) Huruf kapital
- b) Tanda dolar (`$`)
- c) Underscore
- d) Angka

**2. Operator apa yang dipakai PHP untuk MENGGABUNGKAN string (bukan `+` seperti JavaScript)?**
- a) `&`
- b) `.` (titik)
- c) `+`
- d) `,`

<details>
<summary>Lihat Jawaban</summary>

1. **b) Tanda dolar (`$`)** — semua variabel PHP wajib diawali `$`, berbeda dari JavaScript yang memakai `let`/`const` tanpa simbol khusus di nama variabelnya.
2. **b) Titik (`.`)** — PHP memakai operator titik untuk penggabungan string; `+` di PHP berarti operasi penjumlahan angka, bukan penggabungan teks.

</details>

> 🎯 **Milestone 2:** Kalian bisa menulis variabel, `echo`, dan string interpolation PHP dengan benar — sudah terbiasa dengan perbedaan sintaksnya dari JavaScript.

---

## ➡️ Lanjut ke Bagian 3

Sekarang kita bahas tipe data dan operator PHP — banyak konsepnya mirip JavaScript, tapi ada beberapa perbedaan penting.

**[Lanjut ke Bagian 3: Tipe Data & Operator PHP →](view.html?file=materi/week-11/materi-3.md)**

[← Kembali ke Bagian 1](view.html?file=materi/week-11/materi.md) | [Daftar Isi](view.html?file=materi/week-11/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 11, Bagian 2/11</i></p>
