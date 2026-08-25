# Kedai Kopi Nusantara

> Proyek Referensi Dosen — IFK1317 Desain dan Pemrograman Web 1
> Politeknik Negeri Ketapang (POLITAP)

## Deskripsi

Website katalog & panel admin untuk kedai kopi kecil di Ketapang — menampilkan menu, detail produk, dan halaman informasi ke pengunjung, sekaligus panel admin (terproteksi login) untuk mengelola daftar produk sepenuhnya lewat browser. Ini adalah project REFERENSI yang dibangun paralel dengan materi W01-W16, dipakai sebagai contoh langsung di setiap minggu — bukan tugas mahasiswa (lihat [PROJECT_BRIEF.md](../../PROJECT_BRIEF.md) untuk daftar 8 tema UMKM yang jadi pilihan tugas project mahasiswa).

## Fitur

- Katalog produk dan detail produk (`?id=`) dirender LANGSUNG dari database MySQL lewat PDO — bukan data statis
- Panel admin terproteksi login (session PHP), dengan dashboard statistik otomatis
- CRUD penuh: tambah, edit, hapus produk — semuanya benar-benar mengubah database
- Prepared statement di SEMUA query berinput pengguna, password admin ter-hash (`password_hash`)
- Komponen interaktif: menu mobile, dark mode toggle, modal galeri produk, tab, accordion FAQ
- Responsive design (Tailwind CSS, mobile-first)

## Tech Stack

HTML5 (semantik) — Tailwind CSS (CDN) — JavaScript (vanilla, tanpa framework) — PHP 8.x (native, PDO) — MySQL (via Laragon) — phpMyAdmin

## Cara Menjalankan

1. Copy folder ini ke `D:\laragon\www\kedai-kopi-nusantara\` (atau folder `www` Laragon di lokasi instalasi kalian).
2. Nyalakan Laragon — pastikan Apache DAN MySQL keduanya aktif ("Start All").
3. Buka `http://localhost/phpmyadmin`, buat database baru `kedai_kopi_nusantara`.
4. Tab **Import**, pilih file `database/kedai_kopi_nusantara.sql` di folder ini, klik Go — ini akan membuat tabel `produk` (5 data contoh) dan tabel `admin` (1 akun contoh) sekaligus.
5. Akses `http://localhost/kedai-kopi-nusantara/`.
6. Login admin lewat `http://localhost/kedai-kopi-nusantara/admin/login.php`:
   - Username: `admin`
   - Password: `kopinusantara123`

## Struktur Folder

```
kedai-kopi-nusantara/
├── index.php               → Beranda
├── katalog.php              → Daftar menu (dari database)
├── detail-produk.php        → Detail satu produk (dinamis via ?id=)
├── tentang.php               → Tentang kedai
├── kontak.php                → Form kontak
│
├── includes/
│   ├── header.php            → Nav + <head> bersama (public)
│   ├── footer.php            → Footer + modal galeri bersama (public)
│   ├── koneksi.php           → Koneksi PDO ke MySQL
│   ├── data-produk.php       → Query SELECT semua produk (PDO)
│   └── functions.php         → formatRupiah(), tentukanStatusStok(), warnaBadgeStok()
│
├── admin/
│   ├── includes/
│   │   ├── header.php         → Layout sidebar admin + <head>
│   │   ├── footer.php         → Penutup layout admin
│   │   └── proteksi.php       → Cek session, redirect ke login kalau belum masuk
│   ├── login.php               → Form + proses login (password_verify)
│   ├── logout.php              → Menghancurkan session
│   ├── dashboard.php           → Statistik (total produk, stok habis, kategori)
│   ├── produk.php               → Daftar produk + tombol Edit/Hapus
│   ├── tambah-produk.php        → Form tambah (INSERT + validasi)
│   └── edit-produk.php          → Form edit (pre-fill + UPDATE + validasi)
│
├── assets/
│   ├── css/style.css           → (peninggalan W03, sebagian besar sudah digantikan Tailwind)
│   ├── js/main.js               → Semua interaktivitas (menu, dark mode, modal, tab, accordion)
│   ├── img/                     → Gambar produk (SVG placeholder)
│   └── data/produk.json         → (peninggalan W10, tidak lagi dipakai sejak W11)
│
└── database/
    └── kedai_kopi_nusantara.sql → Cadangan struktur + data (tabel produk & admin)
```

## Progres Mingguan

| Minggu | Topik | Yang Dibangun di Project Ini |
|--------|-------|-------------------------------|
| W01 | Web Fundamentals & Dev Environment | Kickoff, tidak ada kode project |
| W02 | HTML5 Semantic, Forms & Accessibility | `index.html`, `katalog.html` — HTML murni |
| W03 | CSS Fundamentals | `style.css` pertama |
| W04 | Responsive Layout & Tailwind CSS | Migrasi total ke Tailwind |
| W05 | Multi-Halaman | `detail-produk.html`, `tentang.html`, `kontak.html` |
| W06 | Antarmuka Halaman Admin | Folder `admin/` (tampilan saja, belum ada logika) |
| W07 | JS Fundamentals & DOM | `main.js` pertama, modal konfirmasi hapus, accordion FAQ |
| W08 | UTS | — |
| W09 | JS Lanjutan: Komponen Interaktif | Modal galeri, tab, dark mode toggle, menu mobile |
| W10 | JS Lanjutan: Render List & Fetch API | Katalog dirender dari `produk.json` (sementara, digantikan W11) |
| W11 | PHP Dasar & Templating | Migrasi total `.html` → `.php`, `include`/`require` |
| W12 | Database & phpMyAdmin | Tabel `produk` dibuat, diisi manual lewat GUI |
| W13 | Koneksi PDO | Katalog & detail produk dirender dari database ASLI |
| W14 | CRUD Lengkap | Tambah/Edit/Hapus produk benar-benar mengubah database |
| W15 | Authentication Dasar | Login, proteksi halaman admin, logout, QA final |
| W16 | UAS | Snapshot final ini |

## Lisensi

Dibuat sebagai proyek referensi dosen untuk mata kuliah **IFK1317 — Desain dan Pemrograman Web 1**, Program Studi Teknologi Informasi, Politeknik Negeri Ketapang (POLITAP).
