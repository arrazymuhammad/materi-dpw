📍 **Bagian 6 dari 11** — Minggu 14: CRUD Lengkap: Create, Read, Update & Delete — Menghidupkan Halaman Manage
[← Bagian 5](view.html?file=materi/week-14/materi-5.md) | [Daftar Isi](view.html?file=materi/week-14/materi.md)

---

# LANGKAH 6 — UPDATE: PRE-FILL FORM EDIT DARI DATABASE (35 menit)

## Mengirim `id` dari Tabel ke Link Edit

Ingat pola `?id=` dari W13 Bagian 6 — sekarang kita pakai LAGI untuk keperluan berbeda: memberi tahu `edit-produk.php` produk MANA yang ingin diedit.

**Coba sekarang**, ubah link "Edit" di `admin/produk.php`:

```php
<a href="edit-produk.php?id=<?php echo $produk['id']; ?>" class="text-blue-600 dark:text-blue-400 hover:underline text-sm font-medium">Edit</a>
```

## Mengambil Data Produk yang Akan Diedit

**Coba sekarang**, ubah bagian atas `admin/edit-produk.php`:

```php
<?php
  require_once "../includes/koneksi.php";

  $id = $_GET['id'] ?? null;
  $stmt = $pdo->prepare("SELECT * FROM produk WHERE id = ?");
  $stmt->execute([$id]);
  $produk = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$produk) {
    die("Produk tidak ditemukan. <a href='produk.php'>Kembali ke Daftar Produk</a>");
  }

  $judul_halaman = "Edit Produk";
  $halaman_aktif = "produk";
  require_once "includes/header.php";
?>
```

Pola ini SAMA PERSIS dengan `detail-produk.php` W13 Bagian 6 — cari SATU baris berdasarkan `id`, tangani kasus tidak ditemukan. Bedanya, di sini hasilnya dipakai untuk MENGISI form, bukan menampilkan konten statis.

## Pre-fill Form dengan Data Asli

Ingat form Edit W06 sudah punya `value="Kopi Susu Gula Aren"` HARDCODE — sekarang ganti SEMUA nilai hardcode itu dengan `$produk[...]`:

```php
      <form action="edit-produk.php?id=<?php echo $produk['id']; ?>" method="POST" class="flex flex-col gap-4">

        <p>
          <label for="nama" class="block font-semibold mb-1">Nama Produk</label><br>
          <input type="text" id="nama" name="nama" required minlength="3" value="<?php echo $produk['nama']; ?>"
            class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
        </p>

        <p>
          <label for="kategori" class="block font-semibold mb-1">Kategori</label><br>
          <select id="kategori" name="kategori" required
            class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
            <option value="Kopi Susu" <?php echo ($produk['kategori'] === 'Kopi Susu') ? 'selected' : ''; ?>>Kopi Susu</option>
            <option value="Kopi Hitam" <?php echo ($produk['kategori'] === 'Kopi Hitam') ? 'selected' : ''; ?>>Kopi Hitam</option>
            <option value="Non-Kopi" <?php echo ($produk['kategori'] === 'Non-Kopi') ? 'selected' : ''; ?>>Non-Kopi</option>
            <option value="Snack" <?php echo ($produk['kategori'] === 'Snack') ? 'selected' : ''; ?>>Snack</option>
          </select>
        </p>

        <p>
          <label for="harga" class="block font-semibold mb-1">Harga (Rp)</label><br>
          <input type="number" id="harga" name="harga" required min="0" step="500" value="<?php echo $produk['harga']; ?>"
            class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
        </p>

        <p>
          <label for="stok" class="block font-semibold mb-1">Stok</label><br>
          <input type="number" id="stok" name="stok" required min="0" value="<?php echo $produk['stok']; ?>"
            class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
        </p>

        <p>
          <label for="deskripsi" class="block font-semibold mb-1">Deskripsi</label><br>
          <textarea id="deskripsi" name="deskripsi" rows="3" required minlength="10"
            class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary"><?php echo $produk['deskripsi']; ?></textarea>
        </p>
```

Tiga detail penting:
1. **`action="edit-produk.php?id=<?php echo $produk['id']; ?>"`** — form mengirim data KEMBALI ke halaman ini, TAPI tetap menyertakan `id` yang sama, supaya PHP tahu produk MANA yang sedang diedit saat form diproses (Bagian 7).
2. **`<option ... <?php echo (...) ? 'selected' : ''; ?>>`** — pola untuk "menandai" opsi dropdown yang SESUAI data produk sebagai terpilih, dengan **ternary operator** (`kondisi ? nilai_jika_benar : nilai_jika_salah`) — cara ringkas menulis `if/else` dalam SATU baris ekspresi, ingat konsep serupa di JS W07.
3. **Field `stok` BARU DITAMBAHKAN** ke form Edit — form W06 belum punya field ini (fokusnya waktu itu cuma tampilan dasar), tapi `stok` adalah kolom PENTING (dipakai badge status) yang admin butuh bisa ubah. Tambahkan field yang sama juga ke `admin/tambah-produk.php` (Bagian 2-4) — **coba sekarang**, lakukan itu.

## Terapkan ke Project Kamu

**Coba sekarang**, terapkan pola pre-fill yang SAMA di form edit project UMKM kalian — pastikan SETIAP field (termasuk `<select>`) terisi otomatis sesuai data produk yang diklik.

### 🧩 Cek Pemahaman

**1. Kenapa `action` pada form Edit menyertakan `?id=<?php echo $produk['id']; ?>`, bukan cuma `edit-produk.php` polos?**
- a) Supaya tampilan URL lebih menarik
- b) Supaya saat form dikirim (submit), PHP tetap tahu PRODUK MANA yang sedang diedit — tanpa ini, server tidak punya cara membedakan produk mana yang dimaksud
- c) Karena PHP mengharuskan `id` selalu ada di URL
- d) Untuk mempercepat loading form

**2. Apa fungsi ekspresi `<?php echo ($produk['kategori'] === 'Kopi Susu') ? 'selected' : ''; ?>` di dalam tag `<option>`?**
- a) Menghapus opsi yang tidak sesuai
- b) Menandai opsi sebagai TERPILIH (`selected`) kalau kategori produk cocok, dan mengosongkan atribut itu kalau tidak — memakai ternary operator sebagai versi ringkas if/else
- c) Mengubah warna dropdown
- d) Memvalidasi input

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — HTTP tidak mengingat "produk mana yang tadi diklik" secara otomatis; `id` HARUS disertakan secara eksplisit lewat `action` supaya proses `UPDATE` (Bagian 7) tahu baris MANA yang harus diubah.
2. **b)** — ternary operator `kondisi ? a : b` adalah cara ringkas menulis if/else yang menghasilkan NILAI; di sini dipakai untuk memutuskan apakah atribut `selected` perlu ditulis pada tiap `<option>`, tergantung kecocokan dengan data produk saat ini.

</details>

> 🎯 **Milestone 6:** Form Edit sekarang otomatis terisi (pre-fill) dengan data produk yang SESUAI dan siap diproses saat dikirim.

---

## ➡️ Lanjut ke Bagian 7

Sekarang kita proses data yang dikirim form Edit ini jadi query `UPDATE` sungguhan.

**[Lanjut ke Bagian 7: Update: Memproses UPDATE →](view.html?file=materi/week-14/materi-7.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 14, Bagian 6/11</i></p>
