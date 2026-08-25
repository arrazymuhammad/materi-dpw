📍 **Bagian 6 dari 11** — Minggu 11: PHP Dasar & Templating: Halaman Dinamis dengan Struktur Reusable
[← Bagian 5](view.html?file=materi/week-11/materi-5.md) | [Daftar Isi](view.html?file=materi/week-11/materi.md)

---

# LANGKAH 6 — MENGUBAH .HTML JADI .PHP (25 menit)

## Kabar Baik: File `.php` BOLEH Berisi HTML Murni

Ini fakta yang sering bikin LEGA mahasiswa baru belajar PHP: sebuah file `.php` yang TIDAK PUNYA kode PHP sama sekali (cuma HTML murni) akan berjalan PERSIS SAMA seperti file `.html` biasa. Artinya, langkah PERTAMA migrasi SANGAT sederhana: **ganti nama file**, TIDAK PERLU mengubah isinya dulu.

## Langkah Migrasi: Rename Massal

**Coba sekarang**, di project UMKM kalian, ganti nama SEMUA file (lewat VS Code, klik kanan → Rename, atau F2):

| Sebelum | Sesudah |
|---------|---------|
| `index.html` | `index.php` |
| `katalog.html` | `katalog.php` |
| `detail-produk.html` | `detail-produk.php` |
| `tentang.html` | `tentang.php` |
| `kontak.html` | `kontak.php` |
| `admin/login.html` | `admin/login.php` |
| `admin/dashboard.html` | `admin/dashboard.php` |
| `admin/produk.html` | `admin/produk.php` |
| `admin/tambah-produk.html` | `admin/tambah-produk.php` |
| `admin/edit-produk.html` | `admin/edit-produk.php` |

**Coba sekarang:** setelah rename SEMUA file, akses `http://localhost/<nama-proyek>/index.php` — pastikan tampilan PERSIS SAMA seperti sebelumnya (belum ada perubahan visual APAPUN, karena isinya masih HTML murni, PHP belum benar-benar dipakai).

## PENTING: Perbaiki SEMUA Link Internal

⚠️ Setelah rename, link nav/footer yang MASIH mengarah ke `index.html`, `katalog.html`, dst AKAN RUSAK (file itu sudah tidak ada lagi, sekarang bernama `.php`). **Coba sekarang**, lakukan **link audit** (ingat istilah ini dari **W05 Bagian 10**) ke SEMUA halaman, ganti SEMUA `href="....html"` jadi `href="....php"`:

```html
<!-- SEBELUM -->
<a href="index.html">Beranda</a>
<a href="katalog.html">Menu</a>

<!-- SESUDAH -->
<a href="index.php">Beranda</a>
<a href="katalog.php">Menu</a>
```

Ini termasuk: nav utama, footer, breadcrumb, tombol CTA, link "Kembali ke Website" di admin, tombol "Edit"/"Batal" di form admin — SEMUA tempat yang menyebut nama file `.html`.

## Kenapa Belum Terasa "PHP Sungguhan"

Tenang — migrasi rename ini memang TERASA belum "PHP sungguhan" karena memang BELUM. Ini langkah FONDASI yang WAJIB benar dulu SEBELUM kita menambahkan logika PHP sungguhan (`include`, render array, dst) di bagian-bagian berikutnya. Developer profesional SELALU memastikan "migrasi dasar" berjalan aman dulu sebelum menambah fitur baru — prinsip yang berlaku juga di sini.

## Latihan Cepat (Project Personal)

Migrasi project personal OPSIONAL minggu ini (karena bukan bagian yang dinilai) — tapi kalau ingin latihan, boleh rename `blog-pribadi.html` jadi `blog-pribadi.php` dan `detail-hobi.html` jadi `detail-hobi.php`, perbaiki link internalnya.

## Terapkan ke Project Kamu

**Coba sekarang**, selesaikan migrasi rename SEMUA 10 halaman project UMKM kalian ke `.php`, perbaiki SEMUA link internal, lalu lakukan link audit MENYELURUH — klik SATU PER SATU semua link di SEMUA halaman, pastikan tidak ada yang error 404.

### 🧩 Cek Pemahaman

**1. Apa yang terjadi kalau file `.php` TIDAK punya kode PHP sama sekali (cuma HTML murni)?**
- a) Akan error
- b) Berjalan persis sama seperti file .html biasa — Apache tetap mengirimkannya sebagai HTML ke browser
- c) Tidak bisa diakses sama sekali
- d) Otomatis menjadi kosong

**2. Kenapa SEMUA link internal (nav, footer, dst) WAJIB diperbaiki setelah rename file ke `.php`?**
- a) Supaya terlihat lebih modern
- b) Link yang masih mengarah ke nama file `.html` lama akan rusak (404) karena file itu sudah tidak ada lagi
- c) PHP mewajibkan format link tertentu
- d) Supaya SEO lebih baik

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — Apache akan tetap memproses file `.php` (bahkan tanpa kode PHP apapun di dalamnya) dan mengirimkan isinya sebagai HTML ke browser, sama seperti file `.html` biasa.
2. **b)** — setelah rename, file dengan nama lama (`.html`) sudah tidak ada; link yang masih menyebutnya akan menghasilkan error 404, jadi SEMUA referensi harus diperbarui ke nama file baru (`.php`).

</details>

> 🎯 **Milestone 6:** SELURUH project UMKM kalian sekarang berekstensi `.php`, dengan SEMUA link internal sudah diperbaiki dan diaudit — tampilan tetap identik seperti sebelumnya.

---

## ➡️ Lanjut ke Bagian 7

Sekarang saatnya menyelesaikan masalah yang sudah lama mengganggu — nav dan footer yang harus di-copy-paste manual di setiap halaman.

**[Lanjut ke Bagian 7: include/require — Hilangkan Duplikasi Nav/Footer →](view.html?file=materi/week-11/materi-7.md)**

[← Kembali ke Bagian 5](view.html?file=materi/week-11/materi-5.md) | [Daftar Isi](view.html?file=materi/week-11/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 11, Bagian 6/11</i></p>
