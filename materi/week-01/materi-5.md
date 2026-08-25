<!--
[lesson]
title: Ngobrol dengan Server Pakai HTTP
description: Mengenal anatomi HTTP request dan response, method CRUD, header, body, serta arti status code melalui pengujian langsung.
-->

> [markdown]

📍 **Bagian 5 dari 11** — Minggu 1: Web Fundamentals & Dev Environment
[← Bagian 4](view.html?file=materi/week-01/materi-4.md) | [Daftar Isi](view.html?file=materi/week-01/materi.md)

---

# LANGKAH 5 — NGOBROL DENGAN SERVER PAKAI HTTP (35 menit)

## HTTP: Bahasa Komunikasi Client dan Server

**HTTP = HyperText Transfer Protocol.** Ini adalah "tata bahasa" standar yang dipakai browser dan server untuk saling mengerti — sama seperti manusia butuh bahasa yang sama untuk berkomunikasi. HTTP pertama kali dibuat oleh Tim Berners-Lee bersamaan dengan Web itu sendiri (1989-1991), dan sejak itu terus berkembang: HTTP/1.1 (1997, standar lama yang masih banyak dipakai), HTTP/2 (2015, jauh lebih cepat karena bisa mengirim banyak request sekaligus dalam satu koneksi), dan HTTP/3 (semakin banyak dipakai sekarang, berjalan di atas protokol jaringan yang berbeda untuk mengurangi delay).

## Anatomi HTTP Request

Request terdiri dari:
- **Method** — apa yang mau dilakukan (`GET`, `POST`, `PUT`, `DELETE`)
- **Path** — file/halaman apa yang diminta (`/index.html`, `/images/logo.png`)
- **Headers** — info tambahan (browser apa, bahasa apa, cookie)
- **Body** — data yang dikirim (hanya ada di `POST`, misalnya isi form login)

Ada beberapa method HTTP, tapi yang paling sering dipakai sepanjang semester ini adalah GET dan POST. Dua lainnya (PUT dan DELETE) baru benar-benar kita pakai mulai minggu 14 saat membuat fitur ubah dan hapus data — disebut dulu sekarang supaya tidak asing nanti:

| Method | Fungsi | Contoh | Kapan Dipakai di Proyek Kita |
|--------|--------|--------|-------------------------------|
| **GET** | Minta data | Buka halaman beranda, cari produk | Sepanjang semester — tiap buka halaman |
| **POST** | Kirim data baru | Login, daftar akun, isi form kontak | Minggu 10 (form), minggu 14 (tambah produk) |
| **PUT/PATCH** | Ubah data yang sudah ada | Update profil, edit harga produk | Minggu 14-15 (fitur edit produk) |
| **DELETE** | Hapus data | Hapus produk dari katalog | Minggu 14-15 (fitur hapus produk) |

Empat method ini (GET, POST, PUT, DELETE) punya nama kolektif **CRUD** — **C**reate (POST), **R**ead (GET), **U**pdate (PUT), **D**elete (DELETE). Istilah ini akan sangat sering kalian dengar mulai minggu 12 dan seterusnya.

**Perbedaan GET dan POST lewat analogi memesan nasi goreng:**

**GET:** Kamu berteriak dari meja: "Mbak, nasgor-nya ada telurnya?" → Server cukup jawab "Ada"/"Tidak". Datanya sedikit, tidak perlu disembunyikan, dan memang biasanya nempel di URL (`?cari=nasgor`).

**POST:** Kamu mengisi formulir pesanan: "Nasi goreng, 2 porsi, level pedas 3, tambah telur, atas nama Budi" → Datanya banyak, detail, dan sering bersifat pribadi (bayangkan kalau ini form login — username & password). Data POST **tidak** nempel di URL.

### Kenapa GET Tidak Cocok untuk Data Sensitif

Karena data GET nempel di URL, ia akan tersimpan di:
- **Riwayat browser** (History) — siapapun yang pakai komputer yang sama bisa melihatnya
- **Log server** — server sering mencatat semua URL yang diminta, termasuk parameter di dalamnya
- **Bookmark** — kalau kamu bookmark halaman dengan data GET, data itu tersimpan permanen di bookmark

Coba bayangkan kalau form login memakai GET: `login.php?username=budi&password=rahasia123` — password itu akan tersimpan mentah-mentah di riwayat browser dan log server siapapun yang mengaksesnya! Inilah kenapa form login, register, dan apapun yang berisi data pribadi **selalu** memakai POST.

### 🧩 Cek Pemahaman

**1. Kenapa form login TIDAK BOLEH memakai method GET?**
- a) GET lebih lambat dari POST
- b) Data GET nempel di URL sehingga tersimpan di riwayat browser, log server, dan bookmark — password jadi tidak aman
- c) Browser tidak mendukung GET untuk form
- d) GET cuma bisa dipakai sekali per halaman

**2. Method HTTP mana yang sesuai dengan "Update" dalam CRUD?**
- a) GET
- b) POST
- c) PUT/PATCH
- d) DELETE

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — data GET nempel di URL, tersimpan di riwayat browser, log server, dan bookmark. Password yang dikirim lewat GET akan tersimpan mentah-mentah di tempat-tempat itu, sangat tidak aman.
2. **c) PUT/PATCH** — (POST = Create, GET = Read, DELETE = Delete).

</details>

## Anatomi HTTP Response & Status Code

Response juga punya struktur: **Status Code** (kode 3 digit menandakan hasil), **Headers**, **Body** (konten sesungguhnya — HTML, gambar, JSON).

Status code adalah "kode rahasia" yang dipakai server memberi tahu browser hasil requestnya:

| Kode | Kategori | Contoh | Arti |
|------|----------|--------|------|
| 1xx | Informational | 101 | Sedang diproses, lanjutkan |
| 2xx | Success | **200 OK** ✅ | Berhasil, halaman ditemukan |
| 3xx | Redirection | 301, 302 | Halaman pindah, buka yang baru |
| 4xx | Client Error | 400, 401, 403, **404 Not Found** ❌ | Kesalahan dari sisi client |
| 5xx | Server Error | **500 Internal Server Error** 💥 | Server bermasalah (biasanya kode error) |

Beberapa status code lain yang juga cukup sering ditemui, di luar yang paling umum di atas:

| Kode | Arti | Kapan Muncul |
|------|------|----------------|
| **201 Created** | Data baru berhasil dibuat | Setelah submit form yang berhasil menyimpan data baru (relevan mulai minggu 14) |
| **204 No Content** | Berhasil, tapi tidak ada isi dikembalikan | Setelah aksi hapus data yang berhasil |
| **401 Unauthorized** | Kamu belum login | Mencoba akses halaman admin tanpa login (relevan mulai minggu 15) |
| **403 Forbidden** | Kamu login, tapi tidak punya izin | Mencoba akses halaman yang bukan levelmu |
| **429 Too Many Requests** | Kamu mengirim request terlalu sering | Sering muncul di API publik yang membatasi jumlah request |

## Buktikan Sendiri: Uji Berbagai Status Code

> [interactive]

**Coba sekarang**, buka masing-masing URL berikut, catat status code yang muncul di tab Network:

- `https://www.google.com` → harusnya **200**
- `https://www.google.com/halaman-yang-pasti-tidak-ada` → **404**
- `https://httpstat.us/301` → **301** (redirect)
- `https://httpstat.us/403` → **403** (forbidden)
- `https://httpstat.us/500` → **500** (server error)

Untuk masing-masing, screenshot dan tulis artinya dengan bahasamu sendiri di buku catatan.

### Cerita Nyata: Kenapa Status Code Itu Penting Buat Karier Kalian

Bulan Juni 2024, salah satu bank besar di Indonesia sempat mengalami gangguan layanan mobile banking selama beberapa jam — nasabah tidak bisa transfer, aplikasi menampilkan error terus-menerus. Tim engineering langsung tahu ada masalah **sebelum** nasabah komplain, karena sistem monitoring mereka mendeteksi lonjakan status code **5xx** (server error) di server mereka. Status code bukan cuma detail teknis kecil — ini adalah "sinyal vital" yang dipantau 24 jam oleh tim IT perusahaan manapun. Web developer profesional dibayar sebagian karena kemampuannya membaca sinyal-sinyal ini dan tahu ke mana harus mencari akar masalahnya.

## Buktikan Sendiri: Method POST Sungguhan

**Coba sekarang:**

1. Buka `https://httpbin.org/forms/post`, DevTools tab **Network**, centang opsi **Preserve Log** (supaya log tidak hilang saat halaman pindah).
2. Isi form apa saja yang tersedia, klik **Submit**.
3. Perhatikan baris baru muncul di Network dengan **Method: POST** — klik baris itu, cari tab **Payload** atau **Request Body**, lihat data yang barusan kamu isi terkirim ke server dalam bentuk terstruktur.
4. Bandingkan dengan URL di address bar setelah submit — perhatikan **tidak ada** data form yang nempel di sana (beda dengan kalau formnya pakai GET, coba bandingkan dengan search box Google yang memang sengaja pakai GET: `google.com/search?q=politap`).

> [quiz]

### 🧩 Cek Pemahaman

**1. Status code `401 Unauthorized` artinya...**
- a) Kalian sudah login tapi tidak punya izin
- b) Kalian belum login sama sekali
- c) Halaman berhasil dimuat
- d) Server sedang error

**2. Kategori status code mana yang menandakan masalah ada di SERVER, bukan di request kalian?**
- a) 2xx
- b) 3xx
- c) 4xx
- d) 5xx

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `401` = belum login sama sekali. (`403 Forbidden` = sudah login tapi tidak punya izin untuk halaman itu — beda dari `401`.)
2. **d) 5xx** (Server Error) — misalnya `500 Internal Server Error`, artinya server yang bermasalah, bukan kesalahan di permintaan kalian.

</details>

> 🎯 **Milestone 4:** Kamu sudah membuktikan sendiri 5 status code berbeda dan perbedaan GET vs POST secara langsung, bukan hafalan. Ini akan langsung terpakai mulai minggu 10 saat kita bikin form sungguhan yang mengirim data ke server.

---

## ➡️ Lanjut ke Bagian 6

Sekarang kita bahas satu prinsip keamanan paling mendasar dalam web development: kode apa yang boleh dilihat semua orang, dan kode apa yang harus dirahasiakan.

**[Lanjut ke Bagian 6: Kode yang "Boleh Dilihat" vs "Rahasia" →](view.html?file=materi/week-01/materi-6.md)**

[← Kembali ke Bagian 4](view.html?file=materi/week-01/materi-4.md) | [Daftar Isi](view.html?file=materi/week-01/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 1, Bagian 5/11</i></p>
