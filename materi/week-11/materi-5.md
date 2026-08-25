📍 **Bagian 5 dari 11** — Minggu 11: PHP Dasar & Templating: Halaman Dinamis dengan Struktur Reusable
[← Bagian 4](view.html?file=materi/week-11/materi-4.md) | [Daftar Isi](view.html?file=materi/week-11/materi.md)

---

# LANGKAH 5 — KONTROL ALUR PHP (35 menit)

## `if/else`: Sama Persis Konsepnya dengan JavaScript

```php
<?php
  $stok = 3;

  if ($stok === 0) {
    echo "Habis";
  } elseif ($stok < 5) {
    echo "Stok Sedikit";
  } else {
    echo "Tersedia";
  }
?>
```

⚠️ **Perhatikan `elseif` (SATU KATA, tanpa spasi)** — beda dari JavaScript yang menulis `else if` (DUA kata terpisah). Logikanya PERSIS SAMA dengan **W07 Bagian 4**, cuma penulisan kata kuncinya sedikit berbeda.

## `foreach`: Perulangan KHUSUS untuk Array (Paling Sering Dipakai)

```php
<?php
  $daftar_produk = ["Kopi Susu Gula Aren", "Americano", "Es Kopi Kenangan"];

  foreach ($daftar_produk as $produk) {
    echo $produk . "<br>";
  }
?>
```

`foreach` adalah cara PALING UMUM mengulang array di PHP — mirip `forEach()` JavaScript (**W07 Bagian 5**), tapi jadi BAGIAN BAHASA PHP itu sendiri (bukan method array). Baca: "untuk setiap item DI DALAM `$daftar_produk`, SEBUT SAJA `$produk`, lakukan ini..."

## `foreach` dengan Array Asosiatif

```php
<?php
  $produk = ["nama" => "Kopi Susu Gula Aren", "harga" => 18000, "kategori" => "Kopi Susu"];

  foreach ($produk as $kunci => $nilai) {
    echo "$kunci: $nilai<br>";
  }
?>
```

📤 **Output:**
```
nama: Kopi Susu Gula Aren
harga: 18000
kategori: Kopi Susu
```

`as $kunci => $nilai` memberi kalian AKSES ke DUA hal sekaligus tiap iterasi: KUNCI (`nama`, `harga`, dst) DAN NILAI-nya.

## `foreach` untuk Array of Associative Arrays: Pola PENTING untuk Bagian 8

```php
<?php
  $data_produk = [
    ["nama" => "Kopi Susu Gula Aren", "harga" => 18000],
    ["nama" => "Americano", "harga" => 15000],
  ];

  foreach ($data_produk as $produk) {
    echo $produk["nama"] . " - Rp " . $produk["harga"] . "<br>";
  }
?>
```

📤 **Output:**
```
Kopi Susu Gula Aren - Rp 18000
Americano - Rp 15000
```

Perhatikan pola ini dengan SEKSAMA — inilah PERSIS teknik yang akan kita pakai di **Bagian 8** untuk me-render SEMUA produk katalog secara otomatis (persis prinsip yang sama dengan `forEach` JavaScript di **W10 Bagian 4**, cuma sekarang di sisi SERVER).

## `for` Loop: Ada Juga di PHP, Tapi Jarang Dipakai untuk Array

```php
<?php
  for ($i = 0; $i < 5; $i++) {
    echo "Perulangan ke-$i<br>";
  }
?>
```

Sintaksnya PERSIS sama dengan `for` JavaScript (**W07 Bagian 5**). Untuk MENGULANG ARRAY, `foreach` HAMPIR SELALU lebih disukai (lebih ringkas, tidak perlu urus index manual) — `for` lebih cocok untuk perulangan dengan HITUNGAN PASTI yang tidak berhubungan dengan array.

## Latihan Cepat (Project Personal)

**Coba sekarang** di `dpw/profil.php`:
```php
<?php
  $data_hobi = [
    ["nama" => "Fotografi", "level" => "Menengah"],
    ["nama" => "Coding", "level" => "Pemula"],
  ];

  foreach ($data_hobi as $hobi) {
    echo $hobi["nama"] . " (" . $hobi["level"] . ")<br>";
  }
?>
```

## Terapkan ke Project Kamu

**Coba sekarang** di `info.php`, gunakan `foreach` untuk menampilkan array produk dari Bagian 4 kalian:
```php
<?php
  foreach ($data_produk as $produk) {
    echo $produk["nama"] . " - Rp " . number_format($produk["harga"], 0, ",", ".") . "<br>";
  }
?>
```
(`number_format()` adalah padanan PHP untuk `.toLocaleString()` JavaScript dari **W10 Bagian 4** — memformat angka dengan pemisah ribuan.)

### 🧩 Cek Pemahaman

**1. Kenapa `foreach` lebih disukai dibanding `for` biasa untuk mengulang array?**
- a) `foreach` lebih cepat dieksekusi
- b) `foreach` lebih ringkas, tidak perlu mengurus index manual, khusus dirancang untuk array
- c) `for` tidak bisa dipakai untuk array
- d) Tidak ada beda

**2. Sintaks `foreach ($produk as $kunci => $nilai)` memberikan akses ke...**
- a) Cuma nilai saja
- b) KUNCI dan NILAI sekaligus tiap iterasi
- c) Cuma kunci saja
- d) Index angka saja

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `foreach` dirancang KHUSUS untuk array, otomatis mengurus perulangan tanpa perlu variabel counter/index manual seperti `for`, membuat kode lebih ringkas dan mudah dibaca untuk kasus "proses tiap item array".
2. **b)** — sintaks `as $kunci => $nilai` memberikan DUA variabel sekaligus tiap iterasi: kunci (nama property) dan nilainya, berguna terutama untuk array asosiatif.

</details>

> 🎯 **Milestone 5:** Kalian bisa memakai `if/elseif/else` dan `foreach` (termasuk untuk array of associative arrays) — fondasi lengkap untuk render produk otomatis di Bagian 8.

---

## ➡️ Lanjut ke Bagian 6

Sekarang saatnya BENAR-BENAR mengubah project UMKM kalian — mengganti ekstensi file dari `.html` menjadi `.php`.

**[Lanjut ke Bagian 6: Mengubah .html jadi .php →](view.html?file=materi/week-11/materi-6.md)**

[← Kembali ke Bagian 4](view.html?file=materi/week-11/materi-4.md) | [Daftar Isi](view.html?file=materi/week-11/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 11, Bagian 5/11</i></p>
