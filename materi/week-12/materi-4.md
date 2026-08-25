📍 **Bagian 4 dari 11** — Minggu 12: Mengenal Database & phpMyAdmin: Merancang Tabel Produk
[← Bagian 3](view.html?file=materi/week-12/materi-3.md) | [Daftar Isi](view.html?file=materi/week-12/materi.md)

---

# LANGKAH 4 — MERANCANG KOLOM: TIPE DATA & PRIMARY KEY (45 menit)

## Recap Skema Tabel `produk` dari PROJECT_BRIEF.md

Ingat skema minimal yang sudah didefinisikan sejak awal semester di [PROJECT_BRIEF.md](view.html?file=materi/PROJECT_BRIEF.md):

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT, PRIMARY KEY, AUTO_INCREMENT | |
| `nama` | VARCHAR(100) | Nama produk/menu/layanan |
| `kategori` | VARCHAR(50) | |
| `harga` | INT | Dalam Rupiah, tanpa desimal |
| `deskripsi` | TEXT | |
| `gambar` | VARCHAR(255) | Nama file gambar |

Reference project "Kedai Kopi Nusantara" menambah SATU kolom ekstra di luar skema minimal: `stok` (INT) — dipakai sejak W07/W11 untuk logika badge status ("Tersedia"/"Menipis"/"Habis"). Kalian BOLEH menambah kolom serupa di project sendiri kalau memang dibutuhkan tema bisnis kalian (misal `durasi_menit` untuk barbershop, `ukuran` untuk toko pakaian) — skema minimal itu titik AWAL, bukan batas kaku.

## Tipe Data SQL: Padanan dari yang Sudah Kalian Kenal

Ingat tipe data JavaScript (W07) dan PHP (W11) — SQL juga punya sistem tipe data sendiri, dan konsepnya PARALEL:

| Tipe SQL | Untuk Data Seperti Apa | Padanan Konsep di PHP/JS |
|---|---|---|
| `INT` | Angka bulat (id, harga, stok) | `number`/`int` |
| `VARCHAR(n)` | Teks PENDEK dengan batas maksimal `n` karakter | `string` (dengan batas panjang) |
| `TEXT` | Teks PANJANG tanpa batas praktis (deskripsi, paragraf) | `string` (tanpa batas) |
| `DECIMAL(m,d)` | Angka desimal presisi (uang dengan sen, dll — TIDAK dipakai di skema kita karena harga Rupiah kita bulat) | `float` (versi presisi tinggi) |
| `DATE`/`DATETIME` | Tanggal/waktu (belum dipakai skema kita, akan relevan kalau nanti ada fitur "tanggal ditambahkan") | objek `Date` |

**Kenapa `VARCHAR(100)` untuk `nama` tapi `TEXT` untuk `deskripsi`?** `VARCHAR` butuh batas maksimal panjang karena disimpan lebih efisien untuk teks PENDEK yang panjangnya bisa diprediksi (nama produk masuk akal dibatasi 100 karakter). `TEXT` dirancang untuk teks PANJANG yang sulit diprediksi batasnya (deskripsi produk bisa 1 kalimat, bisa 3 paragraf).

## Kenapa `harga` Bertipe `INT`, Bukan `VARCHAR`

Ini KESALAHAN UMUM pemula: menyimpan harga sebagai teks (`VARCHAR`) karena "kan cuma angka rupiah, sama aja". Ini SALAH BESAR — kalau `harga` disimpan sebagai teks, kalian TIDAK BISA melakukan operasi matematis (jumlah total, urutkan dari termurah) dengan benar lewat query SQL — database akan mengurutkan SECARA TEKS ("9000" dianggap lebih besar dari "15000" karena karakter pertama '9' > '1'!). Simpan angka sebagai tipe ANGKA (`INT`), format tampilan Rupiah (`Rp 15.000`) itu urusan `formatRupiah()` di PHP (W11) — BUKAN urusan cara data disimpan.

## Apa Itu Primary Key

**Primary Key (PK)** adalah kolom yang nilainya **UNIK untuk setiap baris** dan dipakai sebagai "identitas resmi" satu baris data — tidak boleh ada dua baris dengan nilai PK yang sama, dan nilai PK tidak boleh kosong (`NULL`). Ingat W10: kita sudah punya konsep `id` unik di data JSON, dijelaskan sebagai "cikal bakal primary key" — SEKARANG konsep itu jadi kenyataan sungguhan di database.

Kenapa perlu PK? Bayangkan ada 2 produk dengan `nama` yang KEBETULAN sama persis (misal toko punya 2 varian "Es Teh" beda ukuran tapi admin lupa bedakan nama) — tanpa PK, tidak ada cara PASTI untuk bilang "update YANG INI, bukan yang itu". Dengan `id` sebagai PK, setiap baris punya penanda unik yang tidak mungkin ambigu.

## Apa Itu AUTO_INCREMENT

`AUTO_INCREMENT` membuat MySQL **otomatis mengisi nilai `id` yang naik sendiri** (1, 2, 3, dst) setiap kali baris baru ditambahkan — kalian TIDAK PERNAH perlu menentukan nilai `id` secara manual saat insert data baru; database yang mengurusnya sendiri, dan dijamin tidak akan pernah ada duplikat.

## Latihan Cepat (Project Personal)

**Coba sekarang** (tanpa membuat tabel sungguhan dulu, cukup di kertas/catatan), rancang skema tabel `tulisan` untuk project personal blog kalian — minimal kolom: `id` (PK, AUTO_INCREMENT), `judul` (VARCHAR berapa?), `isi` (tipe apa?), `tanggal` (tipe apa?). Tentukan tipe data yang paling tepat untuk masing-masing, ikuti logika yang baru dipelajari di atas.

### 🧩 Cek Pemahaman

**1. Kenapa kolom `harga` HARUS bertipe `INT`, bukan `VARCHAR`, walau isinya "cuma angka"?**
- a) VARCHAR tidak bisa menyimpan angka sama sekali
- b) Kalau disimpan sebagai teks, pengurutan (`ORDER BY`) akan salah karena dibandingkan per-karakter, bukan sebagai nilai angka sungguhan
- c) INT lebih pendek untuk diketik
- d) Tidak ada bedanya, keduanya sama saja

**2. Apa fungsi `AUTO_INCREMENT` pada kolom `id`?**
- a) Membuat kolom itu wajib diisi manual dengan angka urut
- b) MySQL otomatis mengisi nilai `id` yang naik sendiri dan unik setiap ada baris baru, tanpa perlu ditentukan manual
- c) Membuat tabel berjalan lebih cepat
- d) Mengubah tipe data kolom lain secara otomatis

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — database membandingkan teks secara leksikografis (per-karakter), sehingga "9000" bisa dianggap "lebih besar" dari "15000" kalau disimpan sebagai VARCHAR — untuk operasi matematis/pengurutan yang benar, data numerik WAJIB disimpan bertipe numerik.
2. **b)** — `AUTO_INCREMENT` menghilangkan kebutuhan menentukan `id` secara manual; database menjamin setiap baris baru dapat nilai unik yang terus naik.

</details>

> 🎯 **Milestone 4:** Kalian paham tipe data SQL dasar dan KENAPA `id` sebagai primary key + auto_increment itu penting — siap merancang tabel `produk` sungguhan.

---

## ➡️ Lanjut ke Bagian 5

Sekarang kita buat tabel `produk` sungguhan lewat GUI phpMyAdmin, menerapkan semua rancangan di atas.

**[Lanjut ke Bagian 5: Membuat Tabel produk lewat GUI →](view.html?file=materi/week-12/materi-5.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 12, Bagian 4/11</i></p>
