# Project Brief — Proyek Semester DPW1 (IFK1317)

Dokumen ini adalah definisi resmi proyek yang berjalan sepanjang 16 minggu mata kuliah Desain dan Pemrograman Web 1. Semua materi mingguan (`materi/week-XX/`) merujuk ke dokumen ini sebagai satu-satunya sumber kebenaran tentang bentuk akhir proyek dan progres yang harus dicapai tiap minggu.

Ada **dua proyek berjalan paralel** dengan pola yang identik:

1. **Proyek Referensi (dibuat dosen/tim pengajar)** — tema tetap **"Kedai Kopi Nusantara"**, kodenya ada di `materi/week-XX/referensi/` tiap minggu, dipakai untuk live coding, contoh di materi, dan bahan unduhan (`unduhan/referensi-week-XX.zip`).
2. **Proyek Tugas Mahasiswa** — tiap kelompok/individu pilih satu tema UMKM sendiri dari daftar di bawah, lalu membangun proyek dengan struktur, halaman, dan fitur yang **persis mengikuti pola proyek referensi**, hanya beda konten/tema.

---

## 1. Deskripsi Produk Akhir

Website UMKM dua bagian:

- **Sisi Publik** — katalog produk/layanan yang bisa dilihat siapa saja: beranda, daftar produk/menu (dengan pencarian & filter), halaman detail produk, tentang usaha, kontak.
- **Sisi Admin** — halaman terproteksi login untuk pemilik usaha mengelola data produk/menu secara langsung (tambah, ubah, hapus) tanpa harus mengedit kode.

Di akhir semester (UAS), produk ini harus berjalan penuh sebagai aplikasi PHP + MySQL lokal (lewat Laragon), lengkap dari tampilan sampai data tersimpan permanen di database.

## 2. Tema Proyek Referensi Dosen: Kedai Kopi Nusantara

Kedai kopi kecil dengan menu berbagai jenis kopi & non-kopi. Dipilih sebagai tema referensi karena datanya sederhana untuk didemokan (nama menu, kategori, harga, deskripsi singkat, foto) tapi cukup kaya untuk semua fitur di roadmap 16 minggu (katalog, pencarian/filter, form admin, CRUD, login).

Contoh isi data (dipakai konsisten di semua contoh kode & live coding sepanjang semester):

| Nama Menu | Kategori | Harga | Deskripsi Singkat |
|---|---|---|---|
| Kopi Susu Gula Aren | Kopi Susu | 18000 | Espresso, susu segar, gula aren asli |
| Americano | Kopi Hitam | 15000 | Espresso murni dengan air panas |
| Es Kopi Kenangan | Kopi Susu | 20000 | Signature blend dengan es batu |
| Matcha Latte | Non-Kopi | 22000 | Bubuk matcha premium dengan susu |
| Roti Bakar Coklat | Snack | 12000 | Roti bakar isi coklat leleh |

## 3. Pilihan Tema untuk Tugas Mahasiswa

Tiap kelompok/individu **wajib memilih satu** (boleh usul tema lain dengan persetujuan dosen):

1. Kedai Kopi / Kafe
2. Toko Kue & Roti
3. Laundry / Jasa Cuci Kiloan
4. Barbershop / Salon Kecantikan
5. Toko Pakaian / Fashion Lokal
6. Warung Makan / Kuliner Rumahan
7. Toko Oleh-Oleh Khas Daerah
8. Toko Elektronik / Aksesoris HP

Semua tema memakai struktur data yang sama: satu entitas utama "produk/layanan" dengan atribut nama, kategori, harga, deskripsi, gambar — hanya istilah dan isinya menyesuaikan tema masing-masing (mis. barbershop: "layanan" bukan "produk", "durasi" bisa jadi atribut tambahan opsional).

## 4. Halaman Wajib

| Halaman | Sisi | Mulai Dibangun | Fungsional Penuh |
|---|---|---|---|
| Beranda | Publik | W02 | W02 (statis) |
| Katalog / Daftar Menu-Produk | Publik | W02 | W10 (search/filter JS), W13 (data dari DB) |
| Detail Produk | Publik | W05 | W05 |
| Tentang | Publik | W05 | W05 |
| Kontak | Publik | W05 | W05 |
| Admin — Login | Admin | W06 (tampilan) | W15 (fungsional) |
| Admin — Dashboard/Manage Produk | Admin | W06 (tampilan) | W14 (CRUD fungsional) |

## 5. Skema Data Minimal

Satu tabel inti `produk` (nama tabel/kolom boleh disesuaikan istilah tema masing-masing):

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT, PRIMARY KEY, AUTO_INCREMENT | |
| `nama` | VARCHAR(100) | Nama produk/menu/layanan |
| `kategori` | VARCHAR(50) | |
| `harga` | INT | Dalam Rupiah, tanpa desimal |
| `deskripsi` | TEXT | |
| `gambar` | VARCHAR(255) | Nama file gambar (opsional, boleh placeholder) |

Tabel `admin` (untuk login, dibuat di W15) cukup sederhana: `id`, `username`, `password` (hashed).

## 6. Milestone Mingguan

Progres yang harus terlihat nyata tiap akhir minggu (detail teknis di kolom "Isi Inti" tabel roadmap `RPS_16_MINGGU.md`):

| Minggu | Yang Harus Sudah Ada di Proyek |
|---|---|
| W01 | Repo Git + folder proyek di `www` Laragon, tema dipilih, wireframe kasar |
| W02 | Struktur HTML semantik: beranda + skeleton katalog |
| W03 | Styling dasar (tipografi, warna, spacing) diterapkan |
| W04 | Layout responsif penuh (Tailwind) di semua halaman yang ada |
| W05 | Semua halaman publik selesai (detail, tentang, kontak) |
| W06 | Halaman admin (tampilan) selesai: login, dashboard/manage |
| W07 | Interaktivitas dasar (dropdown/modal) jalan di halaman publik |
| W08 | **UTS** — demo frontend lengkap, statis+responsif+interaktif |
| W09 | Komponen interaktif lanjutan + seluruh frontend terintegrasi rapi |
| W10 | Search/filter/sort jalan di katalog (masih data JS) |
| W11 | Halaman katalog & admin sudah `.php`, pakai templating `include`/`require` |
| W12 | Tabel `produk` sudah dibuat di MySQL via phpMyAdmin, terisi data manual |
| W13 | Katalog menampilkan data asli dari MySQL (PDO `SELECT`) |
| W14 | Admin bisa tambah/lihat/ubah/hapus produk (CRUD penuh ke database) |
| W15 | Login admin aktif & melindungi halaman admin, seluruh proyek sudah dites |
| W16 | **UAS** — demo aplikasi penuh + code defense |

## 7. Ketentuan Teknis

- Server lokal: **Laragon** (`D:/laragon`), proyek di `D:/laragon/www/<nama-proyek>/`, diakses via `http://localhost/<nama-proyek>/`.
- Database & PDO mulai dipakai W12-13, phpMyAdmin bawaan Laragon.
- Tidak ada deployment/hosting eksternal — cukup jalan lokal sampai UAS.
- Tidak ada JS framework, tidak ada PHP framework/Composer package — murni HTML/CSS/Tailwind/vanilla JS/native PHP+PDO (frameworks jadi porsi DPW2/Laravel).
- Struktur folder proyek disarankan konsisten dengan proyek referensi di `materi/week-XX/referensi/` tiap minggu.
