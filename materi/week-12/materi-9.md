📍 **Bagian 9 dari 11** — Minggu 12: Mengenal Database & phpMyAdmin: Merancang Tabel Produk
[← Bagian 8](view.html?file=materi/week-12/materi-8.md) | [Daftar Isi](view.html?file=materi/week-12/materi.md)

---

# LANGKAH 9 — EXPORT DATABASE: BIKIN CADANGAN `.sql` (25 menit)

## Kenapa Perlu Backup Database

Ingat `git commit` untuk kode (dibiasakan sejak W01) — database JUGA butuh kebiasaan "menyimpan cadangan" yang serupa, tapi dengan cara BERBEDA. Git tidak melacak isi database MySQL secara otomatis (database itu server terpisah, bukan file teks biasa di folder project kalian) — jadi kalau database rusak/terhapus tanpa sengaja, `git checkout` TIDAK akan menyelamatkan datanya.

Solusinya: **export** database jadi file `.sql` — file teks biasa berisi SEMUA perintah SQL (`CREATE TABLE` + `INSERT`) yang dibutuhkan untuk membangun ulang database itu dari nol. File `.sql` ini BISA disimpan di folder project dan di-commit ke Git seperti file lainnya.

## Melakukan Export

**Coba sekarang:**

1. Klik nama database `kedai_kopi_nusantara` di panel kiri (pastikan berada di level DATABASE, bukan di dalam satu tabel, supaya export mencakup SEMUA tabel).
2. Klik tab **Export** di menu atas.
3. Pilih metode **Quick** (cukup untuk kebutuhan kita — metode Custom punya opsi lebih detail tapi tidak perlu dieksplorasi sekarang).
4. Pastikan format **SQL** terpilih (defaultnya memang SQL).
5. Klik tombol **Go** — browser akan mengunduh file `kedai_kopi_nusantara.sql`.

## Membaca Isi File Hasil Export

**Coba sekarang**, buka file `.sql` yang baru diunduh dengan VS Code — kalian akan melihat kombinasi perintah `CREATE TABLE` (struktur, seperti yang dilihat di Bagian 5) diikuti banyak baris `INSERT INTO` (satu per baris data yang diisi di Bagian 6). File inilah yang membuktikan lagi prinsip dari Bagian 5: **GUI cuma alat bantu, di baliknya semua tetap perintah SQL murni.**

## Menyimpan File Export ke Folder Project

**Coba sekarang**, pindahkan file `kedai_kopi_nusantara.sql` yang baru diunduh ke folder project referensi kalian, di `database/kedai_kopi_nusantara.sql` (buat folder `database/` baru kalau belum ada) — file ini akan jadi bagian dari project yang di-commit ke Git.

## Mengembalikan Database dari File Export (Import)

Kebalikan dari Export adalah **Import** — berguna kalau kalian pindah komputer, atau database di komputer rusak dan perlu dibangun ulang dari file `.sql` cadangan:

1. Buat database kosong baru (Bagian 3) kalau belum ada.
2. Masuk ke database itu, klik tab **Import**.
3. Klik "Choose File", pilih file `.sql` cadangan.
4. Klik **Go**.

phpMyAdmin akan menjalankan SEMUA perintah SQL dalam file itu secara berurutan, membangun ulang struktur tabel DAN mengisi kembali semua datanya — persis seperti kondisi saat di-export.

## Terapkan ke Project Kamu

**Coba sekarang**, export database project UMKM kalian, simpan hasilnya sebagai `database/<nama_database_kalian>.sql` di folder project kalian.

### 🧩 Cek Pemahaman

**1. Kenapa `git commit` biasa TIDAK cukup untuk "menyimpan cadangan" isi database MySQL?**
- a) Git tidak bisa menyimpan file apa pun
- b) Database MySQL berjalan sebagai server terpisah, bukan file teks biasa di folder project — Git tidak melacak isinya secara otomatis
- c) MySQL tidak kompatibel dengan komputer manapun
- d) Export database itu ilegal

**2. Apa isi dari file hasil Export database (`.sql`)?**
- a) Gambar struktur tabel
- b) Kombinasi perintah SQL `CREATE TABLE` (struktur) dan `INSERT INTO` (data) yang bisa membangun ulang database dari nol
- c) File Excel yang sudah dikonversi
- d) Password database

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — MySQL menyimpan datanya sendiri di server database, terpisah dari folder project yang dilacak Git; satu-satunya cara "menangkap" isi database ke dalam file yang bisa di-commit adalah lewat Export.
2. **b)** — file `.sql` hasil export berisi PERSIS perintah-perintah SQL yang, kalau dijalankan ulang, akan membangun struktur tabel dan mengisi semua datanya kembali — inilah yang membuatnya bisa jadi "cadangan" sungguhan.

</details>

> 🎯 **Milestone 9:** File cadangan `database/kedai_kopi_nusantara.sql` sudah tersimpan di folder project — database bisa dibangun ulang dari nol kapan saja lewat Import kalau dibutuhkan.

---

## ➡️ Lanjut ke Bagian 10

Sekarang rekap penuh: pastikan SEMUA langkah minggu ini sudah diterapkan ke project UMKM kalian sendiri.

**[Lanjut ke Bagian 10: Terapkan ke Project Kamu →](view.html?file=materi/week-12/materi-10.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 12, Bagian 9/11</i></p>
