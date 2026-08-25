📍 **Bagian 8 dari 11** — Minggu 11: PHP Dasar & Templating: Halaman Dinamis dengan Struktur Reusable
[← Bagian 7](view.html?file=materi/week-11/materi-7.md) | [Daftar Isi](view.html?file=materi/week-11/materi.md)

---

# LANGKAH 8 — RENDER DAFTAR PRODUK DARI ARRAY PHP (40 menit)

## Sintaks Alternatif PHP untuk Kode yang Bercampur dengan HTML

Sebelum masuk render, kenalan dulu dengan **sintaks alternatif** PHP — cara penulisan `foreach`/`if` yang LEBIH RAPI saat bercampur BANYAK dengan HTML (dibanding kurung kurawal `{ }` biasa):

```php
<?php foreach ($data_produk as $produk): ?>
  <p><?php echo $produk["nama"]; ?></p>
<?php endforeach; ?>
```

Bandingkan dengan cara kurung kurawal biasa:
```php
<?php foreach ($data_produk as $produk) { ?>
  <p><?php echo $produk["nama"]; ?></p>
<?php } ?>
```

KEDUANYA valid dan hasilnya SAMA — tapi sintaks alternatif (`:` ... `endforeach;`) jauh lebih RAPI dibaca saat HTML-nya banyak dan kompleks, karena tidak ada kurung kurawal yang "nyasar" di tengah tag HTML. **Untuk semester ini, kita PAKAI sintaks alternatif** setiap kali PHP bercampur BANYAK dengan HTML (seperti render katalog ini).

## Menyiapkan Data Produk

Buat file `includes/data-produk.php`:

```php
<?php
  $data_produk = [
    ["id" => 1, "nama" => "Kopi Susu Gula Aren", "kategori" => "Kopi Susu", "harga" => 18000, "deskripsi" => "Espresso, susu segar, gula aren asli.", "gambar" => "assets/img/kopi-susu-gula-aren.svg"],
    ["id" => 2, "nama" => "Americano", "kategori" => "Kopi Hitam", "harga" => 15000, "deskripsi" => "Espresso murni dengan air panas.", "gambar" => "assets/img/americano.svg"],
    ["id" => 3, "nama" => "Es Kopi Kenangan", "kategori" => "Kopi Susu", "harga" => 20000, "deskripsi" => "Signature blend dengan es batu.", "gambar" => "assets/img/es-kopi-kenangan.svg"],
  ];
?>
```

Perhatikan file ini KHUSUS berisi DATA saja (mirip `produk.json` dari **W10 Bagian 10**, cuma sekarang format PHP) — dipisahkan dari logika TAMPILAN, sama seperti prinsip pemisahan data-vs-tampilan yang sudah kita pegang sejak W10.

## Merender Katalog dengan `foreach`

Di `katalog.php`:

```php
<?php
  $judul_halaman = "Menu";
  $halaman_aktif = "katalog";
  require_once "includes/header.php";
  require_once "includes/data-produk.php";
?>

  <section class="mb-12">
    <h1 class="text-2xl md:text-4xl font-bold text-primary dark:text-secondary mb-4">Menu Kami</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach ($data_produk as $produk): ?>
        <article class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4 transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
          <img src="<?php echo $produk['gambar']; ?>" alt="<?php echo $produk['nama']; ?>" class="w-full h-40 object-cover rounded-md mb-3">
          <h3 class="font-semibold mb-1"><?php echo $produk['nama']; ?></h3>
          <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Kategori: <?php echo $produk['kategori']; ?></p>
          <p class="text-gray-700 dark:text-gray-300"><?php echo $produk['deskripsi']; ?></p>
          <p class="font-semibold text-primary dark:text-secondary mt-2">Rp <?php echo number_format($produk['harga'], 0, ",", "."); ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

<?php require_once "includes/footer.php"; ?>
```

**Rasakan bedanya dengan W10:** minggu lalu, render otomatis terjadi di BROWSER (client-side, JavaScript) SETELAH halaman dimuat. Sekarang, render terjadi di SERVER — begitu browser MENERIMA halaman ini, HTML-nya SUDAH LENGKAP berisi semua produk, TIDAK PERLU JavaScript untuk menampilkannya. **Coba sekarang:** buka `katalog.php`, klik kanan → **View Page Source** — perhatikan HTML LENGKAP semua produk SUDAH ADA di situ (beda dengan W10 di mana source aslinya kosong, diisi JavaScript belakangan).

⚠️ Perhatikan `<?php echo $produk['gambar']; ?>` memakai kutip TUNGGAL untuk kunci array (`'gambar'`) DI DALAM tag PHP biasa — ini konvensi umum PHP untuk membedakan dari kutip GANDA yang dipakai membungkus STRING HTML di sekitarnya, mencegah PHP "bingung" di mana string berakhir.

## Kenapa Ini BUKAN Duplikasi dari W10

Kalian mungkin bertanya: "kenapa belajar render produk LAGI, padahal sudah di W10?" — jawabannya: teknik RENDER-nya (data → loop → HTML) adalah KONSEP UNIVERSAL yang berulang di HAMPIR SEMUA teknologi web, tapi TEMPAT eksekusinya BEDA:

| | W10 (JavaScript) | W11 (PHP) |
|---|-------------------|-------------|
| Render terjadi di | Browser (client-side), SETELAH halaman dimuat | Server, SEBELUM halaman dikirim |
| HTML awal (View Source) | Kosong, diisi belakangan | SUDAH lengkap sejak awal |
| Sumber data | File JSON via `fetch()` | Array PHP (nanti: database, W13) |
| Kapan cocok dipakai | Interaktivitas TANPA reload (search real-time, dst) | Konten yang SELALU sama untuk semua pengunjung saat itu (katalog produk) |

Di dunia nyata, aplikasi SERINGKALI memakai KEDUANYA sekaligus — render AWAL dari server (cepat, SEO-friendly, seperti yang kita bangun sekarang), lalu interaktivitas TAMBAHAN dari JavaScript (seperti search/filter W10) di ATAS hasil render server itu. Project kalian NANTI (W13+) akan menggabungkan keduanya.

## Latihan Cepat (Project Personal)

**Coba sekarang** (opsional), buat `includes/data-hobi.php` berisi array hobi kalian, render dengan `foreach` di `blog-pribadi.php`.

## Terapkan ke Project Kamu

**Coba sekarang**:
1. Buat `includes/data-produk.php` berisi SEMUA data produk kalian (array of associative arrays).
2. Di `katalog.php`, HAPUS card produk yang (mungkin) masih tersisa dari HTML lama, ganti dengan `foreach` yang me-render dari `$data_produk`.
3. Test — pastikan SEMUA produk tampil, dan `View Page Source` menunjukkan HTML LENGKAP (bukan kosong seperti W10).

### 🧩 Cek Pemahaman

**1. Kenapa sintaks alternatif (`foreach (...): ... endforeach;`) lebih disukai saat PHP bercampur banyak dengan HTML?**
- a) Lebih cepat dieksekusi
- b) Lebih rapi dibaca, tidak ada kurung kurawal yang membingungkan di tengah-tengah tag HTML
- c) Kurung kurawal sudah tidak didukung
- d) Wajib menurut standar PHP

**2. Apa perbedaan UTAMA render katalog W10 (JavaScript) dengan W11 (PHP)?**
- a) Tidak ada beda sama sekali
- b) W10 render terjadi di BROWSER setelah halaman dimuat (View Source awalnya kosong); W11 render terjadi di SERVER, HTML sudah lengkap sejak dikirim ke browser
- c) W11 lebih lambat dari W10
- d) W10 tidak bisa menampilkan gambar

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — sintaks alternatif menghindari kurung kurawal `{ }` yang bisa "tersasar" atau sulit dilacak pasangannya di tengah blok HTML yang panjang, membuat kode lebih mudah dibaca dan di-maintain.
2. **b)** — W10 (client-side): browser menerima HTML kosong, JavaScript mengisi kontennya SETELAH halaman dimuat. W11 (server-side): server SUDAH merender semua HTML SEBELUM mengirimnya, jadi begitu sampai di browser, kontennya sudah lengkap dari awal (terlihat di View Page Source).

</details>

> 🎯 **Milestone 8:** Katalog project UMKM kalian sekarang di-render dari SERVER lewat PHP `foreach` — HTML lengkap sejak awal, tidak bergantung JavaScript untuk menampilkan produk.

---

## ➡️ Lanjut ke Bagian 9

Sekarang kita bahas cara membungkus logika PHP yang berulang jadi function reusable — sama seperti prinsip refactoring JavaScript di W09.

**[Lanjut ke Bagian 9: Function PHP →](view.html?file=materi/week-11/materi-9.md)**

[← Kembali ke Bagian 7](view.html?file=materi/week-11/materi-7.md) | [Daftar Isi](view.html?file=materi/week-11/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 11, Bagian 8/11</i></p>
