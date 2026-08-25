📍 **Bagian 11 dari 11** — Minggu 12: Mengenal Database & phpMyAdmin: Merancang Tabel Produk
[← Bagian 10](view.html?file=materi/week-12/materi-10.md) | [Daftar Isi](view.html?file=materi/week-12/materi.md)

---

# PENUTUP MINGGU 12 (30 menit)

## Ringkasan

Minggu tanpa kode PHP baru, tapi fondasi krusial untuk sisa semester:

1. **Kenapa Database** — array PHP statis tidak scalable, siapa-boleh-mengubah-data jadi masalah
2. **phpMyAdmin** — GUI untuk mengelola MySQL lewat Laragon, tanpa command line
3. **Membuat Database** — konvensi penamaan huruf kecil + underscore
4. **Tipe Data & Primary Key** — `INT`/`VARCHAR`/`TEXT`, `AUTO_INCREMENT`, kenapa `id` butuh jadi PK
5. **Membuat Tabel `produk`** — 7 kolom lewat GUI, terbukti setara `CREATE TABLE` SQL
6. **Insert Data Manual** — 5 baris data identik dengan `data-produk.php` W11
7. **`SELECT`/`WHERE`/`ORDER BY`** — query baca dasar lewat tab SQL
8. **`INSERT`/`UPDATE`/`DELETE`** — query tulis dasar, peringatan fatal soal `WHERE`
9. **Export/Import** — cadangan `.sql`, disimpan di folder project

## Diskusi Kelas

1. Bandingkan pengalaman mengisi data lewat form GUI (Bagian 6) vs menulis `INSERT` manual (Bagian 8) — mana yang terasa lebih "aman" dari kesalahan ketik? Kenapa?
2. Ceritakan momen kalian menyadari betapa berbahayanya `UPDATE`/`DELETE` tanpa `WHERE` — apakah ini mengubah cara kalian akan menulis query nanti di W13-W15?
3. Diskusikan: kenapa `harga` harus `INT` bukan `VARCHAR` itu MASUK AKAL secara teknis, bukan cuma "aturan sembarangan"?
4. Sekarang bandingkan render W10 (JS dari JSON), W11 (PHP dari array), dan rencana W13 (PHP dari database) — pola apa yang berulang di ketiganya?

## Kesalahan Umum Minggu Ini

1. **Menyimpan angka (harga, stok) sebagai `VARCHAR`** — pengurutan jadi salah secara leksikografis
2. **Lupa mencentang `AUTO_INCREMENT`** pada kolom `id` — insert data jadi harus manual isi id, rawan duplikat
3. **Lupa `WHERE` pada `UPDATE`/`DELETE`** — mengubah/menghapus SEMUA baris tanpa sengaja
4. **Data di database TIDAK SINKRON** dengan yang sudah ada di kode PHP W11 — bikin migrasi W13 terlihat "berubah tampilan" padahal seharusnya transparan
5. **Lupa export/backup** sebelum eksperimen dengan `DELETE`/`UPDATE` — kehilangan data tanpa cadangan

## Best Practice

1. Simpan data numerik sebagai tipe numerik (`INT`), format tampilan itu urusan kode presentasi, bukan cara penyimpanan
2. SELALU jalankan `SELECT` dengan `WHERE` yang sama SEBELUM `UPDATE`/`DELETE` untuk verifikasi
3. Biasakan export database secara berkala, terutama sebelum eksperimen berisiko
4. Jaga konsistensi nama kolom & tipe data dengan skema di `PROJECT_BRIEF.md`
5. Simpan file `.sql` cadangan di folder project (`database/`), commit ke Git seperti file lain

## Mini Challenge (Opsional, Bonus Poin Keaktifan)

Tulis SATU query SQL gabungan yang mengambil semua produk dengan `stok` di bawah 5 (kandidat "segera restock"), diurutkan dari yang stoknya paling sedikit. Bandingkan hasilnya dengan logika `tentukanStatusStok()` di PHP (W11) — apakah hasil query ini konsisten dengan produk yang akan ditandai "Menipis"/"Habis" di halaman admin?

## Quiz

### Pilihan Ganda (10 soal)

1. Satu instalasi MySQL bisa menampung...
   a) Hanya 1 database b) Banyak database sekaligus, terpisah c) Maksimal 3 database d) Tidak bisa menampung database

2. Tipe data yang tepat untuk kolom `deskripsi` (teks panjang tanpa batas jelas) adalah...
   a) `INT` b) `VARCHAR(50)` c) `TEXT` d) `DATE`

3. Fungsi `AUTO_INCREMENT` adalah...
   a) Mengurutkan tabel b) Mengisi nilai unik yang naik otomatis pada kolom, biasanya `id` c) Menghapus baris duplikat d) Mengenkripsi data

4. Query untuk menyaring baris berdasarkan kondisi tertentu memakai klausa...
   a) `SORT` b) `FILTER` c) `WHERE` d) `LIMIT`

5. Query `DELETE FROM produk;` TANPA `WHERE` akan...
   a) Ditolak otomatis oleh MySQL b) Menghapus SEMUA baris di tabel c) Hanya menghapus baris pertama d) Tidak melakukan apa-apa

6. Export database menghasilkan file berformat...
   a) `.exe` b) `.sql` c) `.zip` selalu d) `.json`

7. Kolom `id` yang jadi Primary Key harus bersifat...
   a) Boleh duplikat b) Unik untuk setiap baris, tidak boleh kosong c) Selalu bertipe teks d) Boleh diubah kapan saja tanpa batas

8. `ORDER BY harga ASC` akan mengurutkan data dari...
   a) Termahal ke termurah b) Termurah ke termahal c) Acak d) Berdasarkan abjad nama produk

9. Kenapa `harga` sebaiknya TIDAK disimpan sebagai `VARCHAR`?
   a) VARCHAR lebih lambat b) Pengurutan/perhitungan matematis akan salah karena dibandingkan sebagai teks c) VARCHAR tidak mendukung angka d) Tidak ada alasan teknis

10. Minggu 12 ini SENGAJA belum menyentuh...
    a) phpMyAdmin b) Query SQL c) Kode PHP untuk menyambungkan ke database (PDO) d) Tabel database

**Kunci:** 1-b, 2-c, 3-b, 4-c, 5-b, 6-b, 7-b, 8-b, 9-b, 10-c

### Benar/Salah (5 soal)

1. GUI phpMyAdmin dan menulis SQL manual pada akhirnya menghasilkan aksi database yang setara. **(Benar)**
2. `UPDATE` tanpa `WHERE` hanya mengubah baris pertama di tabel. **(Salah)**
3. File hasil Export (`.sql`) berisi perintah `CREATE TABLE` dan `INSERT INTO` yang bisa membangun ulang database. **(Benar)**
4. Kolom `id` dengan `AUTO_INCREMENT` harus diisi manual saat Insert data baru. **(Salah)**
5. Menyimpan harga sebagai `INT` (bukan `VARCHAR`) penting supaya pengurutan/perhitungan bekerja dengan benar. **(Benar)**

### Uraian Singkat (5 soal)

1. Jelaskan masalah UTAMA menyimpan data produk sebagai array PHP statis dibanding di database.
2. Jelaskan apa itu Primary Key dan kenapa kolom `id` cocok dijadikan Primary Key.
3. Jelaskan kenapa klausa `WHERE` pada `UPDATE`/`DELETE` sangat krusial, sertakan contoh akibat kalau terlupa.
4. Jelaskan kenapa penting menyamakan data di database dengan data yang sudah ditampilkan kode PHP W11 sebelum masuk W13.
5. Jelaskan fungsi Export dan Import database, serta kenapa keduanya perlu dipahami bersamaan.

**Kunci Jawaban Uraian:**
1. Data yang tertanam langsung di kode PHP hanya bisa diubah oleh orang yang paham dan punya akses ke kode, serta butuh proses edit-dan-deploy ulang setiap kali berubah — tidak scalable untuk data yang sering berubah atau perlu diedit oleh non-programmer (admin toko).
2. Primary Key adalah kolom yang nilainya unik untuk setiap baris dan menjadi identitas resmi baris itu; `id` cocok karena nilainya bisa dijamin unik dan tidak pernah berubah makna (berbeda dari `nama` yang berpotensi sama antar baris).
3. `WHERE` adalah satu-satunya cara membatasi baris mana yang terdampak; tanpa `WHERE`, MySQL menganggap perintah itu berlaku untuk SELURUH baris di tabel — bisa menyebabkan seluruh data berubah/hilang secara tidak sengaja dan permanen.
4. Karena migrasi struktural (mengubah cara data disimpan) idealnya tidak mengubah apa yang dilihat pengunjung; kalau data di database berbeda dari kode PHP saat ini, begitu W13 mengalihkan render ke database, tampilan project akan berubah drastis dan tidak terduga.
5. Export mengambil "potret" struktur+isi database saat ini jadi file `.sql` yang bisa disimpan sebagai cadangan; Import membangun ulang database dari file itu — keduanya pasangan yang membuat data bisa dipulihkan kapan saja, penting dipahami bersamaan karena satu tanpa yang lain tidak berguna sebagai strategi cadangan.

## Tugas Mandiri

**Tugas:** Selesaikan checklist Bagian 10 untuk database project UMKM kalian, lalu commit file `.sql` hasil export.

**Langkah:**
1. Pastikan database dan tabel utama sudah dibuat sesuai skema `PROJECT_BRIEF.md`.
2. Isi minimal 5 baris data sungguhan.
3. Pastikan data SINKRON dengan yang sudah ditampilkan kode PHP W11 kalian.
4. Export database, simpan sebagai `database/<nama_database>.sql` di folder project.
5. Commit progres:
```bash
git add .
git commit -m "Minggu 12: database dan tabel produk dibuat via phpMyAdmin, data terisi"
```

**Rubrik Penilaian (skala 0-100):**

| Kriteria | Bobot | Indikator |
|----------|-------|-----------|
| Struktur tabel benar | 30% | Kolom, tipe data, Primary Key + Auto Increment sesuai skema |
| Data terisi & sinkron | 30% | Minimal 5 baris, konsisten dengan kode PHP W11 |
| Kemampuan query SQL dasar | 25% | Bisa menunjukkan `SELECT`/`WHERE`/`ORDER BY` dan `INSERT`/`UPDATE`/`DELETE` bekerja benar |
| File cadangan `.sql` | 15% | Export tersimpan rapi di folder project |

## Progress Proyek Semester

- [x] W01-W11: Frontend lengkap + PHP dasar & templating
- [x] W12: Database MySQL & tabel `produk` dibuat via phpMyAdmin, terisi data manual
- [ ] W13: Koneksi PDO — menampilkan data ASLI dari database lewat PHP

## Persiapan Pertemuan Berikutnya (Minggu 13)

Minggu depan kita akhirnya menyambungkan PHP ke database yang baru dibuat ini lewat **PDO** (PHP Data Objects) — `$data_produk` yang selama ini array statis di kode akan diganti hasil query `SELECT` SUNGGUHAN dari tabel `produk`. Sebelum datang minggu depan:
1. Pastikan tabel `produk` project UMKM kalian sudah terisi dan SINKRON dengan tampilan saat ini (checklist Bagian 10)
2. Pastikan Laragon MySQL tetap aktif setiap kali praktik
3. Ingat kembali nama database dan tabel kalian persis (akan dipakai langsung di kode koneksi PDO)

---

Selesai sudah Minggu 12 — database `produk` sudah berdiri dan terisi. Sampai jumpa di Minggu 13, saatnya PHP benar-benar "berbicara" dengan database.

[← Kembali ke Bagian 10](view.html?file=materi/week-12/materi-10.md) | [Daftar Isi](view.html?file=materi/week-12/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 12, Bagian 11/11</i></p>
