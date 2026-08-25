📍 **Bagian 4 dari 11** — Minggu 11: PHP Dasar & Templating: Halaman Dinamis dengan Struktur Reusable
[← Bagian 3](view.html?file=materi/week-11/materi-3.md) | [Daftar Isi](view.html?file=materi/week-11/materi.md)

---

# LANGKAH 4 — ARRAY PHP & ARRAY ASOSIATIF (35 menit)

## Array Biasa (Indexed Array): Mirip JavaScript

```php
<?php
  $daftar_produk = ["Kopi Susu Gula Aren", "Americano", "Es Kopi Kenangan"];

  echo $daftar_produk[0]; // "Kopi Susu Gula Aren" — index MULAI DARI 0, SAMA seperti JS!
  echo count($daftar_produk); // 3 — jumlah item (mirip .length JS, tapi FUNCTION, bukan property)
?>
```

⚠️ Perhatikan `count($daftar_produk)`, BUKAN `$daftar_produk.length` — di PHP, menghitung jumlah item array pakai FUNCTION `count()`, bukan property seperti `.length` di JavaScript.

## Array Asosiatif: Konsep BARU (Mirip Object JavaScript)

Ini konsep yang BELUM ada padanan LANGSUNG di array JavaScript biasa — array asosiatif memakai KUNCI TEKS (bukan angka index) untuk mengakses nilainya, MIRIP object JavaScript:

```php
<?php
  $produk = [
    "nama" => "Kopi Susu Gula Aren",
    "harga" => 18000,
    "kategori" => "Kopi Susu",
  ];

  echo $produk["nama"];  // "Kopi Susu Gula Aren" — akses pakai KUNCI, bukan angka index
  echo $produk["harga"]; // 18000
?>
```

| Konsep | JavaScript | PHP |
|--------|----------------|-----|
| Object (key-value) | `{ nama: "...", harga: 18000 }` | Array asosiatif: `["nama" => "...", "harga" => 18000]` |
| Akses property | `produk.nama` ATAU `produk["nama"]` | `$produk["nama"]` (HANYA cara ini, tidak ada `$produk.nama`) |
| Simbol pemisah key-value | Titik dua `:` | Tanda panah `=>` |

⚠️ PHP TIDAK PUNYA "object literal" terpisah seperti JavaScript — array asosiatif MELAYANI fungsi yang SAMA. Ini kadang membingungkan developer yang baru pindah dari JavaScript, tapi begitu terbiasa, konsepnya SANGAT mirip.

## Array of Associative Arrays: Setara Array of Objects JavaScript

Ingat struktur data JavaScript dari **W10 Bagian 3** (array of objects)? Di PHP, kita pakai **array berisi array asosiatif**:

```php
<?php
  $data_produk = [
    [
      "id" => 1,
      "nama" => "Kopi Susu Gula Aren",
      "kategori" => "Kopi Susu",
      "harga" => 18000,
    ],
    [
      "id" => 2,
      "nama" => "Americano",
      "kategori" => "Kopi Hitam",
      "harga" => 15000,
    ],
  ];

  echo $data_produk[0]["nama"];  // "Kopi Susu Gula Aren" — akses BERTINGKAT: index dulu, baru kunci
  echo $data_produk[1]["harga"]; // 15000
?>
```

Perhatikan pola ini **SANGAT MIRIP** dengan `dataProduk` JavaScript yang kalian bangun di **W10 Bagian 3** — cuma sintaksnya diterjemahkan ke "bahasa PHP". Ini BUKAN kebetulan: struktur data untuk MEWAKILI "banyak produk dengan banyak informasi" pada dasarnya SAMA, apapun bahasanya.

## `print_r()`: Melihat Isi Array Secara Lengkap

```php
<?php
  print_r($data_produk);
?>
```

`print_r()` adalah cara terbaik "mengintip" isi array PHP (termasuk array bersarang) — mirip `console.table()`/`console.log()` untuk array JavaScript. **Coba sekarang:** jalankan kode di atas di file `.php` manapun, lihat OUTPUT-nya di browser — perhatikan strukturnya ditampilkan lengkap dengan index/kunci.

## Latihan Cepat (Project Personal)

**Coba sekarang** di `dpw/profil.php`:
```php
<?php
  $data_hobi = [
    ["nama" => "Fotografi", "kategori" => "Seni"],
    ["nama" => "Coding", "kategori" => "Teknologi"],
  ];
  print_r($data_hobi);
  echo "<br>Hobi pertama: " . $data_hobi[0]["nama"];
?>
```

## Terapkan ke Project Kamu

**Coba sekarang** di `info.php`, buat array of associative arrays untuk data produk kalian (minimal 3), sesuai skema `PROJECT_BRIEF.md`:
```php
<?php
  $data_produk = [
    ["id" => 1, "nama" => "...", "kategori" => "...", "harga" => 0],
    // ...
  ];
  print_r($data_produk);
?>
```

### 🧩 Cek Pemahaman

**1. Apa padanan PHP untuk "object" JavaScript (pasangan key-value)?**
- a) Array biasa (indexed array)
- b) Array asosiatif, memakai kunci teks dan tanda panah `=>`
- c) String
- d) PHP tidak punya padanan untuk itu

**2. Bagaimana cara mengakses `nama` dari produk PERTAMA dalam array `$data_produk` (array berisi array asosiatif)?**
- a) `$data_produk.nama[0]`
- b) `$data_produk[0]["nama"]`
- c) `$data_produk["nama"][0]`
- d) `$data_produk->nama[0]`

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — array asosiatif PHP (kunci teks + `=>`) menjalankan fungsi yang setara dengan object JavaScript, karena PHP tidak punya tipe "object literal" terpisah untuk keperluan ini.
2. **b) `$data_produk[0]["nama"]`** — akses bertingkat: index angka dulu untuk memilih item array (produk pertama), lalu kunci teks untuk mengambil property tertentu dari item itu.

</details>

> 🎯 **Milestone 4:** Kalian bisa membuat dan membaca array asosiatif serta array of associative arrays — struktur data yang akan jadi fondasi render produk di Bagian 8.

---

## ➡️ Lanjut ke Bagian 5

Sekarang kita pelajari cara MENGONTROL alur program PHP — kondisi dan perulangan, termasuk `foreach` yang akan sangat sering kalian pakai.

**[Lanjut ke Bagian 5: Kontrol Alur PHP →](view.html?file=materi/week-11/materi-5.md)**

[← Kembali ke Bagian 3](view.html?file=materi/week-11/materi-3.md) | [Daftar Isi](view.html?file=materi/week-11/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 11, Bagian 4/11</i></p>
