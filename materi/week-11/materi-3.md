📍 **Bagian 3 dari 11** — Minggu 11: PHP Dasar & Templating: Halaman Dinamis dengan Struktur Reusable
[← Bagian 2](view.html?file=materi/week-11/materi-2.md) | [Daftar Isi](view.html?file=materi/week-11/materi.md)

---

# LANGKAH 3 — TIPE DATA & OPERATOR PHP (25 menit)

## Tipe Data Dasar PHP

```php
<?php
  $nama = "Kopi Susu Gula Aren";  // string
  $harga = 18000;                  // integer (int)
  $rating = 4.5;                    // float (angka desimal)
  $tersedia = true;                 // boolean
  $kategori = null;                 // null — sengaja kosong (sama seperti JS!)
?>
```

Ini SANGAT mirip tipe data JavaScript (**W07 Bagian 2**) — bedanya PHP memisahkan angka BULAT (`integer`) dari angka DESIMAL (`float`), sementara JavaScript menyatukan keduanya jadi satu tipe `number`.

## Mengecek Tipe Data

```php
<?php
  $harga = 18000;
  var_dump($harga); // int(18000) — tampilkan tipe DAN nilai sekaligus
  echo gettype($harga); // "integer" — cuma nama tipenya
?>
```

`var_dump()` adalah "senjata debug" PHP — mirip `console.log()` JavaScript, tapi menampilkan TIPE data-nya juga, sangat berguna untuk memastikan data benar-benar bertipe seperti yang diharapkan.

## Operator Aritmatika (Sama Persis dengan JavaScript)

```php
<?php
  $a = 10;
  $b = 3;

  echo $a + $b; // 13
  echo $a - $b; // 7
  echo $a * $b; // 30
  echo $a / $b; // 3.3333...
  echo $a % $b; // 1 (modulus, sama seperti JS)
?>
```

## Operator Perbandingan: `==` vs `===` (SAMA PENTINGNYA Seperti JavaScript!)

```php
<?php
  var_dump(5 == "5");  // true — cuma bandingkan NILAI
  var_dump(5 === "5"); // false — bandingkan NILAI DAN TIPE
?>
```

Ingat aturan WAJIB dari **W07 Bagian 3**: SELALU pakai `===` (bukan `==`) — aturan ini BERLAKU SAMA di PHP, dengan alasan yang SAMA PERSIS (`==` bisa menghasilkan hasil tidak terduga karena konversi tipe otomatis).

## Operator Logika

```php
<?php
  $stok = 5;
  $tersedia = true;

  var_dump($stok > 0 && $tersedia); // true — AND
  var_dump($stok > 0 || $stok < 0);  // true — OR
  var_dump(!$tersedia);               // false — NOT
?>
```

PERSIS sama simbolnya (`&&`, `||`, `!`) dengan JavaScript (**W07 Bagian 3**) — tidak ada yang perlu dihafal ulang di sini.

## Menggabungkan Angka dan String (Type Juggling)

```php
<?php
  $harga_string = "18000"; // ini STRING, bukan angka
  $jumlah = 2;              // ini INTEGER

  $total = $harga_string * $jumlah; // PHP OTOMATIS mengubah "18000" jadi angka
  echo $total; // 36000 (angka, bukan error!)
?>
```

PHP punya fitur "type juggling" — otomatis MENGUBAH tipe data kalau konteksnya butuh (operasi matematika pada string yang "terlihat seperti angka" akan otomatis dikonversi). Ini terkadang MEMBANTU, tapi juga bisa jadi SUMBER BUG kalau tidak disadari — biasakan tetap SADAR tipe data variabel kalian, jangan mengandalkan "keajaiban otomatis" ini secara berlebihan.

## Latihan Cepat (Project Personal)

**Coba sekarang** di `dpw/profil.php`, tambahkan:
```php
<?php
  $semester = 1;
  $ipk = 3.75;
  $aktif = true;

  echo "Semester: $semester<br>";
  echo "IPK: $ipk<br>";
  var_dump($aktif);
?>
```

## Terapkan ke Project Kamu

**Coba sekarang** di `info.php` (buat lagi kalau sudah dihapus), praktikkan operator PHP dengan data produk:
```php
<?php
  $harga = 18000;
  $jumlah = 3;
  $total = $harga * $jumlah;

  echo "Total: Rp $total";
  echo "<br>";
  var_dump($harga === 18000);
?>
```

### 🧩 Cek Pemahaman

**1. Kenapa aturan "selalu pakai `===`, jangan `==`" dari JavaScript (W07) tetap berlaku di PHP?**
- a) Tidak berlaku, PHP beda aturan
- b) Alasan yang sama persis — `==` bisa menghasilkan hasil tidak terduga karena konversi tipe otomatis, `===` membandingkan nilai DAN tipe sekaligus
- c) PHP tidak mendukung `===`
- d) Cuma berlaku untuk angka

**2. Apa fungsi `var_dump()` yang membedakannya dari `echo`?**
- a) Tidak ada beda
- b) `var_dump()` menampilkan TIPE data sekaligus nilainya, berguna untuk debug
- c) `var_dump()` cuma untuk array
- d) `echo` lebih lengkap dari `var_dump()`

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — prinsip yang sama berlaku di kedua bahasa: `===` mencegah bug tersembunyi akibat konversi tipe otomatis yang tidak disadari.
2. **b)** — `var_dump()` menampilkan tipe data (int, string, bool, dst) BESERTA nilainya, sangat berguna untuk memverifikasi data benar-benar bertipe sesuai harapan saat debugging.

</details>

> 🎯 **Milestone 3:** Kalian bisa memakai tipe data dan operator PHP dengan percaya diri, memanfaatkan kemiripannya dengan JavaScript yang sudah dikuasai.

---

## ➡️ Lanjut ke Bagian 4

Sekarang kita bahas array PHP — termasuk jenis KHUSUS yang belum ada padanan langsungnya di JavaScript: array asosiatif.

**[Lanjut ke Bagian 4: Array PHP & Array Asosiatif →](view.html?file=materi/week-11/materi-4.md)**

[← Kembali ke Bagian 2](view.html?file=materi/week-11/materi-2.md) | [Daftar Isi](view.html?file=materi/week-11/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 11, Bagian 3/11</i></p>
