📍 **Bagian 9 dari 11** — Minggu 11: PHP Dasar & Templating: Halaman Dinamis dengan Struktur Reusable
[← Bagian 8](view.html?file=materi/week-11/materi-8.md) | [Daftar Isi](view.html?file=materi/week-11/materi.md)

---

# LANGKAH 9 — FUNCTION PHP (30 menit)

## Deklarasi Function: Mirip JavaScript, Tanpa `const`/Arrow Function

```php
<?php
  function sapa() {
    echo "Halo, selamat datang!";
  }

  sapa(); // memanggil function — SAMA PERSIS konsepnya dengan JS (W07 Bagian 6)
?>
```

## Function dengan Parameter dan `return`

```php
<?php
  function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ",", ".");
  }

  echo formatRupiah(18000); // "Rp 18.000"
  echo formatRupiah(150000); // "Rp 150.000"
?>
```

Ini function yang SANGAT berguna — daripada menulis `number_format($produk['harga'], 0, ",", ".")` BERULANG-ULANG di banyak tempat (seperti di Bagian 8), kita BUNGKUS jadi SATU function `formatRupiah()`, dipakai ULANG di mana saja. Ingat prinsip refactoring dari **W09 Bagian 7** — PERSIS prinsip yang sama, sekarang diterapkan di PHP.

## Menerapkan Function ke Render Katalog

```php
<?php foreach ($data_produk as $produk): ?>
  <article class="...">
    <h3><?php echo $produk['nama']; ?></h3>
    <p class="font-semibold text-primary"><?php echo formatRupiah($produk['harga']); ?></p>
  </article>
<?php endforeach; ?>
```

Bandingkan dengan kode Bagian 8 yang menulis `number_format(...)` LANGSUNG — sekarang jadi LEBIH RINGKAS dan lebih MUDAH dibaca dengan `formatRupiah($produk['harga'])`.

## Function untuk Status Stok (Mirip W07 Bagian 4, Sekarang PHP)

```php
<?php
  function tentukanStatusStok($stok) {
    if ($stok === 0) {
      return "Habis";
    } elseif ($stok < 5) {
      return "Stok Sedikit";
    } else {
      return "Tersedia";
    }
  }

  function warnaBadgeStok($status) {
    if ($status === "Habis") {
      return "bg-red-100 text-red-700";
    } elseif ($status === "Stok Sedikit") {
      return "bg-yellow-100 text-yellow-700";
    } else {
      return "bg-green-100 text-green-700";
    }
  }
?>
```

Dipakai di render:
```php
<?php $status = tentukanStatusStok($produk['stok']); ?>
<span class="inline-block <?php echo warnaBadgeStok($status); ?> text-xs font-semibold px-2 py-1 rounded-full">
  <?php echo $status; ?>
</span>
```

Ingat badge status MANUAL dari **W06 Bagian 5**? Sekarang LOGIKA-nya OTOMATIS ditentukan dari data `$produk['stok']` — persis rencana yang kita bahas konsepnya di **W07 Bagian 4** (JavaScript), sekarang diterapkan SUNGGUHAN di PHP.

## Default Parameter Value (Fitur PHP yang Berguna)

```php
<?php
  function formatRupiah($angka, $simbol = "Rp") {
    return "$simbol " . number_format($angka, 0, ",", ".");
  }

  echo formatRupiah(18000);          // "Rp 18.000" — pakai default "Rp"
  echo formatRupiah(18000, "IDR");   // "IDR 18.000" — override default
?>
```

Parameter `$simbol = "Rp"` punya NILAI DEFAULT — kalau pemanggil TIDAK memberikan argumen kedua, PHP otomatis pakai `"Rp"`. Berguna untuk function yang MAYORITAS pemanggilannya sama, tapi sesekali butuh fleksibilitas.

## Menyimpan Function di File Terpisah

**Coba sekarang**, buat `includes/functions.php`, pindahkan SEMUA function (`formatRupiah`, `tentukanStatusStok`, `warnaBadgeStok`) ke sana, lalu `require_once` di halaman yang membutuhkannya:

```php
<?php
  require_once "includes/functions.php";
  require_once "includes/data-produk.php";
  $judul_halaman = "Menu";
  $halaman_aktif = "katalog";
  require_once "includes/header.php";
?>
```

Ini MELANJUTKAN prinsip "kode terpisah dari tampilan" — sekarang `includes/` punya TIGA jenis file berbeda: `header.php`/`footer.php` (templating), `data-produk.php` (data), `functions.php` (logika reusable) — masing-masing tanggung jawabnya JELAS terpisah.

## Latihan Cepat (Project Personal)

**Coba sekarang** (opsional), buat function `formatTanggal($tanggal)` di project personal kalian yang mengubah format tanggal jadi lebih rapi untuk dibaca.

## Terapkan ke Project Kamu

**Coba sekarang**:
1. Buat `includes/functions.php`, isi dengan `formatRupiah()` (WAJIB) dan minimal SATU function lain yang relevan dengan usaha kalian.
2. Terapkan `formatRupiah()` ke SEMUA tempat yang menampilkan harga di `katalog.php` (dan halaman lain kalau ada).
3. `require_once "includes/functions.php";` di SETIAP halaman yang membutuhkannya.

### 🧩 Cek Pemahaman

**1. Kenapa `formatRupiah()` sebaiknya dibuat sebagai function, bukan ditulis berulang di setiap tempat yang menampilkan harga?**
- a) Function selalu lebih cepat
- b) Mengikuti prinsip refactoring — satu definisi dipakai ulang di banyak tempat, memudahkan perubahan/perbaikan di masa depan (cukup ubah di satu tempat)
- c) PHP mewajibkan pemakaian function
- d) Supaya kode lebih panjang

**2. Apa fungsi parameter default seperti `$simbol = "Rp"` pada sebuah function?**
- a) Membuat parameter itu wajib diisi
- b) Memberikan nilai OTOMATIS kalau pemanggil tidak menyertakan argumen untuk parameter itu
- c) Menghapus parameter tersebut
- d) Mengubah tipe data parameter

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — sama seperti prinsip `toggleDenganIkon` di W09, membungkus logika berulang jadi function membuat kode lebih mudah dipelihara: perubahan cukup dilakukan di SATU tempat (definisi function), otomatis berlaku ke SEMUA pemanggilannya.
2. **b)** — parameter dengan nilai default bersifat OPSIONAL bagi pemanggil; kalau tidak diberikan argumen eksplisit, PHP otomatis memakai nilai default yang sudah ditentukan.

</details>

> 🎯 **Milestone 9:** Kode PHP project UMKM kalian sekarang rapi dengan function reusable, terorganisir dalam `includes/functions.php` terpisah dari data dan templating.

---

## ➡️ Lanjut ke Bagian 10

Sekarang saatnya menerapkan SEMUA prinsip templating minggu ini ke SELURUH halaman project kalian — termasuk sisi admin.

**[Lanjut ke Bagian 10: Menerapkan ke Semua Halaman →](view.html?file=materi/week-11/materi-10.md)**

[← Kembali ke Bagian 8](view.html?file=materi/week-11/materi-8.md) | [Daftar Isi](view.html?file=materi/week-11/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 11, Bagian 9/11</i></p>
