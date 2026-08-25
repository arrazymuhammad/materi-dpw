<!--
[lesson]
title: Project Kickoff: Bangun Rumah Proyek Semester
description: Memulai proyek semester dengan membaca brief, memilih tema UMKM, membuat struktur folder, mengaktifkan Git, dan menyusun wireframe.
-->

> [markdown]

📍 **Bagian 10 dari 11** — Minggu 1: Web Fundamentals & Dev Environment
[← Bagian 9](view.html?file=materi/week-01/materi-9.md) | [Daftar Isi](view.html?file=materi/week-01/materi.md)

---

# LANGKAH 10 — PROJECT KICKOFF: BANGUN RUMAH PROYEK SEMESTER (50 menit)

Latihan-latihan di Bagian 2-9 cukup untuk pemanasan. Sekarang kita siapkan **folder proyek semester yang sesungguhnya** — folder inilah yang akan kalian kembangkan terus dari hari ini sampai UAS di minggu 16.

## Langkah 10.1: Baca Project Brief

> [interactive]

**Coba sekarang:** buka tombol **📋 Project Brief (Proyek Semester)** di bagian atas [Portal Kurikulum](index.html) (atau langsung lewat [tautan ini](view.html?file=materi/PROJECT_BRIEF.md)). Baca seluruhnya (tidak panjang, sekitar 5 menit). Dokumen ini adalah **satu-satunya sumber kebenaran** tentang bentuk akhir proyek kalian dan target tiap minggu — akan terus dirujuk sepanjang semester, jadi tandai (bookmark) halaman ini supaya gampang dibuka lagi. Perhatikan khususnya bagian skema data (tabel `produk`) dan daftar halaman wajib — itu yang akan kita bangun bertahap.

## Langkah 10.2: Pilih Tema UMKM

Dari bagian "Pilihan Tema untuk Tugas Mahasiswa" di `PROJECT_BRIEF.md`, pilih **satu**:

1. Kedai Kopi / Kafe
2. Toko Kue & Roti
3. Laundry / Jasa Cuci Kiloan
4. Barbershop / Salon Kecantikan
5. Toko Pakaian / Fashion Lokal
6. Warung Makan / Kuliner Rumahan
7. Toko Oleh-Oleh Khas Daerah
8. Toko Elektronik / Aksesoris HP

(Boleh usul tema lain dengan persetujuan dosen.)

Tips memilih tema: pilih usaha yang **kalian atau keluarga/teman kalian benar-benar kenal** (bukan sekadar ngarang), supaya nanti mengisi nama produk, harga, dan deskripsi terasa natural, bukan dikarang-karang di menit terakhir. Beberapa mahasiswa bahkan memakai usaha keluarga sungguhan sebagai tema — selain lebih mudah dikerjakan, hasil akhirnya juga bisa benar-benar dipakai usaha tersebut nantinya.

**Coba sekarang:** tentukan nama proyek dalam format huruf kecil + tanda hubung, misalnya `roti-manis-kartika` atau `barbershop-jaya`. Aturan penamaan folder proyek:
- Hanya huruf kecil, angka, dan tanda hubung (`-`) — **tidak boleh spasi, huruf besar, atau karakter aneh** (`@`, `#`, `&`, dst)
- Jangan terlalu panjang (maksimal sekitar 4-5 kata)
- Nama ini akan jadi bagian dari URL proyekmu (`http://localhost/nama-ini/`) sepanjang semester — pikirkan baik-baik, sebaiknya tidak diganti-ganti lagi setelah ini karena akan merepotkan (semua link internal, referensi di tugas, dst harus ikut berubah)

## Langkah 10.3: Buat Folder Proyek di `www` Laragon

**Coba sekarang:**

1. Buka Laragon → pastikan **Start All** sudah aktif.
2. Klik tombol **Root** → File Explorer terbuka di `D:\laragon\www\`.
3. Buat folder baru dengan nama proyekmu, contoh: `D:\laragon\www\roti-manis-kartika\`.
4. Buka folder itu di VS Code (**File → Open Folder**).
5. Buat struktur folder awal:
```
roti-manis-kartika/
├── index.html          ← akan diisi mulai minggu depan (W02)
└── assets/
    ├── css/
    ├── js/
    └── img/
```
6. Uji akses: buka browser, ketik `http://localhost/roti-manis-kartika/`. Karena `index.html` belum ada isinya, boleh muncul halaman kosong atau daftar folder — yang penting **tidak** muncul error "This site can't be reached". Kalau error itu muncul, cek lagi: Apache sudah Start All? Nama foldernya sudah benar (tanpa spasi/typo)?

![Screenshot sidebar VS Code menampilkan struktur folder proyek awal (index.html + folder assets)](placeholder-vscode-folder-structure.png)

Kenapa strukturnya seperti ini (folder `assets` terpisah, dengan sub-folder `css`/`js`/`img`)? Karena begitu proyek berkembang (dan akan berkembang pesat mulai minggu depan), kalian akan punya puluhan file CSS, JavaScript, dan gambar — memisahkannya sejak awal berdasarkan jenis file membuat proyek tetap mudah dinavigasi, dibanding menaruh semuanya campur aduk di folder utama.

## Langkah 10.4: Inisialisasi Git

> [code]

Git adalah sistem version control yang menyimpan riwayat perubahan kode proyekmu — dipakai setiap kali kalian menyimpan progres sepanjang semester. Bayangkan Git seperti "tombol simpan" versi lanjutan: bukan cuma menyimpan keadaan terakhir file (seperti `Ctrl+S` biasa), tapi menyimpan **seluruh riwayat** perubahan, sehingga kalau suatu saat kalian merusak kode dan tidak tahu caranya kembali seperti semula, kalian bisa "putar balik waktu" ke commit sebelumnya.

**Coba sekarang:**

1. Di folder proyek, buka **Terminal** di VS Code (`` Ctrl+` `` atau menu Terminal → New Terminal).
2. Jalankan:
```bash
git init
git add .
git commit -m "Inisialisasi proyek: struktur folder awal"
```
3. Kalau muncul pesan meminta identitas Git, jalankan dulu:
```bash
git config --global user.name "Nama Kamu"
git config --global user.email "email_kamu@example.com"
```
lalu ulangi perintah `git commit` di atas.

![Screenshot terminal VS Code menampilkan hasil git init, git add, dan git commit pertama berhasil](placeholder-git-init-commit.png)

### Tiga Perintah Git yang Perlu Diingat Minggu Ini

| Perintah | Artinya | Kapan Dipakai |
|----------|---------|-----------------|
| `git init` | "Mulai catat riwayat perubahan folder ini" | Sekali saja, di awal proyek (hari ini) |
| `git add .` | "Tandai semua file yang berubah untuk disimpan" | Setiap kali sebelum commit |
| `git commit -m "pesan"` | "Simpan permanen perubahan yang ditandai, dengan catatan pesan ini" | Setiap kali menyelesaikan progres berarti |

Belum perlu tahu lebih dari 3 perintah ini minggu ini. Konsep Git yang lebih lanjut (branch, push ke GitHub, dst) akan diperkenalkan bertahap di minggu-minggu mendatang begitu relevan.

> 💡 **Kenapa Git dari minggu pertama?** Supaya kebiasaan "commit setelah progres penting" terbentuk sejak awal — bukan disisipkan mendadak nanti saat proyek sudah rumit. Kalian tidak perlu jadi ahli Git minggu ini, cukup tahu: `git init` sekali di awal, lalu `git add .` + `git commit -m "..."` setiap kali menyelesaikan progres baru (akan diingatkan tiap minggu).

**Coba sekarang, latihan tambahan:** buat file baru `README.md` di folder proyekmu, isi dengan satu baris nama proyek dan temanya (misal `# Roti Manis Kartika — Website Toko Kue`), lalu jalankan `git add .` dan `git commit -m "Tambah README"` lagi. Perhatikan sekarang kamu punya **2 commit** — coba jalankan `git log` di terminal untuk melihat riwayatnya.

## Langkah 10.5: Wireframe Kasar

> [assignment]

**Coba sekarang:** di atas kertas atau aplikasi gambar sederhana (sketsa tangan yang difoto pun boleh), buat **wireframe kasar** (sketsa tata letak, BUKAN desain final) untuk halaman Beranda proyekmu: di mana posisi logo/nama usaha, menu navigasi, judul utama, dan bagian-bagian konten lain. Wireframe ini jadi acuan menulis HTML minggu depan.

Wireframe tidak perlu indah — ini sekadar peta kasar supaya minggu depan kalian tidak bingung "mulai dari mana" saat membuka VS Code. Cukup kotak-kotak dan label seperti "LOGO DI SINI", "MENU NAVIGASI", "FOTO PRODUK UNGGULAN", dst. Bandingkan dengan arsitek yang tidak langsung membangun rumah tanpa sketsa denah dulu — kita melakukan hal yang sama, hanya dalam skala jauh lebih sederhana.

> [quiz]

### 🧩 Cek Pemahaman

**1. Kenapa nama folder proyek sebaiknya tidak diganti-ganti lagi setelah ditentukan hari ini?**
- a) Laragon tidak mengizinkan rename folder
- b) Nama folder jadi bagian dari URL proyek sepanjang semester — mengganti nama berarti semua link internal harus ikut diubah
- c) Git akan error kalau folder di-rename
- d) Tidak ada alasan khusus, cuma disarankan saja

**2. Urutan perintah git yang benar untuk menyimpan progres pertama kali adalah...**
- a) `git commit` → `git add` → `git init`
- b) `git init` → `git add .` → `git commit -m "pesan"`
- c) `git add .` → `git init` → `git commit -m "pesan"`
- d) `git init` → `git commit -m "pesan"` → `git add .`

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — nama folder jadi bagian dari URL proyek (`http://localhost/nama-ini/`) sepanjang semester, mengganti nama berarti semua link internal dan referensi di tugas harus ikut diubah, merepotkan.
2. **b)** — `git init` (sekali saja di awal) → `git add .` → `git commit -m "pesan"` (dua yang terakhir diulang tiap ada progres baru).

</details>

> 🎯 **Milestone 9 — Proyek Semester Resmi Dimulai:** Folder proyek sudah ada di `www` Laragon, bisa diakses via `http://localhost/<nama-proyek>/`, dan sudah punya minimal 2 commit Git. Ini folder yang SAMA yang akan terus kalian kembangkan setiap minggu sampai UAS — jangan buat folder baru lagi minggu depan!

---

## ➡️ Lanjut ke Bagian 11 (Penutup)

Kita sudah menempuh perjalanan panjang hari ini — dari memahami Internet vs Web vs Browser sampai punya folder proyek sungguhan dengan Git terpasang. Bagian terakhir ini merangkum semuanya, plus diskusi, quiz, dan tugas mandiri.

**[Lanjut ke Bagian 11: Ringkasan, Diskusi, Quiz & Tugas →](view.html?file=materi/week-01/materi-11.md)**

[← Kembali ke Bagian 9](view.html?file=materi/week-01/materi-9.md) | [Daftar Isi](view.html?file=materi/week-01/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 1, Bagian 10/11</i></p>
