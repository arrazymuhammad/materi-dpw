📍 **Bagian 8 dari 11** — Minggu 14: CRUD Lengkap: Create, Read, Update & Delete — Menghidupkan Halaman Manage
[← Bagian 7](view.html?file=materi/week-14/materi-7.md) | [Daftar Isi](view.html?file=materi/week-14/materi.md)

---

# LANGKAH 8 — DELETE: MENGHAPUS PRODUK SUNGGUHAN (35 menit)

## Recap: Tombol Hapus Sejak W07

Ingat `main.js` sejak W07 (diperbarui W09, W11) — tombol `.btn-hapus` SUDAH punya `confirm()` yang benar, tapi baris `console.log("Produk akan dihapus (logika sungguhan menyusul di W14).")` cuma MENCATAT ke Console, TIDAK benar-benar menghapus apa pun. Minggu itu SUDAH TIBA — sekarang kita hubungkan konfirmasi JS ini dengan penghapusan PHP sungguhan.

## Membuat `admin/hapus-produk.php`

**Coba sekarang**, buat file BARU `admin/hapus-produk.php`:

```php
<?php
  require_once "../includes/koneksi.php";

  $id = $_GET['id'] ?? null;

  if ($id !== null) {
    $stmt = $pdo->prepare("DELETE FROM produk WHERE id = ?");
    $stmt->execute([$id]);
  }

  header("Location: produk.php?sukses=hapus");
  exit;
?>
```

Perhatikan file ini **TIDAK PUNYA TAMPILAN HTML SAMA SEKALI** — tugasnya HANYA menghapus lalu langsung redirect. Ini WAJAR untuk halaman yang murni memproses AKSI (bukan menampilkan konten), pola yang SUDAH kalian kenal dari cara `admin/tambah-produk.php`/`edit-produk.php` menangani redirect setelah sukses (Bagian 3, 7) — bedanya di sini TIDAK ADA form untuk ditampilkan sama sekali, jadi TIDAK PERLU `require_once "includes/header.php";`.

## Mengubah Link "Hapus" agar Membawa `id`

**Coba sekarang**, ubah link Hapus di `admin/produk.php`:

```php
<a href="hapus-produk.php?id=<?php echo $produk['id']; ?>" class="btn-hapus text-red-600 dark:text-red-400 hover:underline text-sm font-medium">Hapus</a>
```

## Menyambungkan Konfirmasi JS ke Aksi Sungguhan

Ingat `main.js` — `event.preventDefault()` SELALU mencegah link membuka halaman tujuannya, APA PUN hasil `confirm()`. Sekarang kita PERBAIKI: kalau pengunjung memilih "OK" pada dialog konfirmasi, BARU izinkan browser membuka link `href` (yang sekarang sudah mengarah ke `hapus-produk.php?id=...`).

**Coba sekarang**, ubah bagian "KOMPONEN: MODAL KONFIRMASI HAPUS" di `assets/js/main.js`:

```js
document.querySelectorAll(".btn-hapus").forEach(function (tombol) {
  tombol.addEventListener("click", function (event) {
    event.preventDefault();
    const yakin = confirm("Yakin ingin menghapus produk ini? Aksi ini tidak bisa dibatalkan.");
    if (yakin) {
      window.location.href = tombol.href;
    }
  });
});
```

Bedah perubahannya: `event.preventDefault()` TETAP dipanggil (mencegah navigasi OTOMATIS/instan) — TAPI sekarang kalau `yakin` bernilai `true`, kita SECARA MANUAL memindahkan browser ke `tombol.href` lewat `window.location.href`. Kalau pengunjung memilih "Cancel" pada dialog, `yakin` bernilai `false`, TIDAK ADA navigasi sama sekali — persis perilaku yang diharapkan sejak awal.

## Menguji Coba

**Coba sekarang**, buka `admin/produk.php`, klik "Hapus" pada produk "Teh Melati" yang kalian buat di Bagian 3 (bukan salah satu dari 5 produk asli!). Klik "OK" pada dialog konfirmasi. Pastikan:
1. Diarahkan ke `produk.php` dengan pesan "Produk berhasil dihapus!"
2. "Teh Melati" TIDAK LAGI muncul di tabel
3. Buka `katalog.php`, pastikan produk itu juga sudah hilang dari sana

**Coba sekarang** juga, uji klik "Hapus" lalu pilih "Cancel" — pastikan TIDAK terjadi apa-apa, produk TETAP ada.

## Terapkan ke Project Kamu

**Coba sekarang**, buat `admin/hapus-produk.php` dan perbarui link Hapus + `main.js` di project UMKM kalian dengan pola yang SAMA.

### 🧩 Cek Pemahaman

**1. Kenapa `admin/hapus-produk.php` TIDAK memerlukan `require_once "includes/header.php";`?**
- a) Karena header tidak penting untuk halaman admin
- b) Karena halaman ini murni memproses AKSI (hapus) lalu langsung redirect — tidak pernah menampilkan HTML/tampilan apa pun kepada pengunjung
- c) Karena akan menyebabkan error
- d) Header memang tidak wajib di semua halaman

**2. Apa peran `window.location.href = tombol.href;` pada kode JavaScript yang diperbarui?**
- a) Menghapus data langsung dari JavaScript
- b) Secara MANUAL memindahkan browser ke URL tujuan link, HANYA dijalankan kalau pengunjung mengonfirmasi "OK" pada dialog — menggantikan navigasi otomatis yang sebelumnya dicegah `preventDefault()`
- c) Membatalkan permintaan hapus
- d) Menampilkan pesan error

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — file ini adalah "action handler" murni: tugasnya menjalankan satu perintah (`DELETE`) lalu langsung mengarahkan browser ke halaman lain; karena tidak ada konten yang perlu ditampilkan ke pengunjung, tidak ada alasan untuk memuat template header/footer.
2. **b)** — `preventDefault()` mencegah link membuka tujuannya SECARA OTOMATIS saat diklik; `window.location.href` kemudian dipakai untuk memindahkan browser ke tujuan itu SECARA MANUAL, tapi HANYA di dalam cabang `if (yakin)` — sehingga navigasi betul-betul bergantung pada keputusan pengunjung di dialog konfirmasi.

</details>

> 🎯 **Milestone 8:** Operasi Delete sudah SEPENUHNYA berfungsi — konfirmasi JavaScript yang sudah ada sejak W07 sekarang benar-benar terhubung ke penghapusan data sungguhan di database.

---

## ➡️ Lanjut ke Bagian 9

Ketiga operasi tulis (Create, Update, Delete) sudah selesai satu per satu — sekarang audit MENYELURUH seluruh siklus CRUD bersama-sama.

**[Lanjut ke Bagian 9: Audit End-to-End Seluruh Siklus CRUD →](view.html?file=materi/week-14/materi-9.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 14, Bagian 8/11</i></p>
