<!--
[lesson]
title: Buktikan Web Itu Nyata Lewat DevTools
description: Membedakan Internet, Web, dan Browser sambil mengamati request, response, status code, dan struktur halaman melalui Chrome DevTools.
-->

> [markdown]

📍 **Bagian 2 dari 11** — Minggu 1: Web Fundamentals & Dev Environment
[← Bagian 1](view.html?file=materi/week-01/materi.md) | [Daftar Isi](view.html?file=materi/week-01/materi.md)

---

# LANGKAH 2 — BUKTIKAN WEB ITU NYATA LEWAT DEVTOOLS (30 menit)

## Tiga Istilah yang Sering Dianggap Sama, Padahal Beda

Coba jawab jujur: menurutmu, Internet, Web, dan Browser itu tiga hal yang sama atau berbeda?

Kebanyakan orang awam bilang "sama" — padahal beda total.

| Istilah | Definisi | Analogi |
|---------|----------|---------|
| **Internet** | Jaringan fisik global yang menghubungkan miliaran komputer di seluruh dunia | Jalan tol, rel kereta, kabel fiber optik — **infrastruktur fisik** |
| **World Wide Web (WWW)** | Layanan informasi yang berjalan **di atas** internet, berupa dokumen-dokumen saling terhubung | Mobil, bus, truk yang lewat jalan tol — **konten yang kita akses** |
| **Browser** | Aplikasi untuk mengakses dan menampilkan halaman web | **Sopir** yang mengemudikan mobil — perangkat lunak yang memungkinkan kita "mengendarai" web |

**Internet ≠ Web ≠ Browser.** Internet sudah ada sejak 1960-an (nama awalnya ARPANET, proyek militer Amerika Serikat), jauh sebelum Web ditemukan (1989-1991, oleh Tim Berners-Lee saat bekerja di CERN, Swiss). Layanan lain yang jalan di atas internet selain Web: Email (SMTP), File Transfer (FTP), Voice Call (VoIP), game online, WhatsApp — semuanya "numpang" di jalan tol yang sama (internet), tapi bukan Web.

Kenapa kesalahpahaman ini sering terjadi? Karena bagi pengguna awam, satu-satunya cara mereka "merasakan" internet adalah lewat browser membuka Web — sehingga ketiganya terasa menyatu. Sebagai calon developer, kalian harus bisa memisahkan ketiganya secara sadar, karena nanti kalian akan bekerja **khusus di lapisan Web** (membuat halaman, mengelola server web), bukan di lapisan Internet (itu urusan penyedia jaringan/ISP) atau lapisan Browser (itu dikerjakan tim di Google/Mozilla yang membuat Chrome/Firefox).

> [interactive]

**Coba sekarang:** Buka aplikasi apa saja di HP kamu selain browser yang butuh internet (WhatsApp, Instagram, game online). Sadari: semua itu memakai internet, tapi bukan "Web" — hanya browser yang mengakses Web. Tuliskan 3 aplikasi non-browser di HP-mu yang tetap butuh internet.

## Bukti Nyata: Chrome DevTools

Sekarang mari buktikan semua ini bukan teori kosong — kita lihat sendiri komunikasi client-server terjadi secara langsung.

**Coba sekarang, ikuti persis:**

1. Buka Google Chrome.
2. Tekan `F12` (atau klik kanan di halaman manapun → **Inspect**). Ini membuka **DevTools**.
3. Perhatikan ada beberapa tab di bagian atas panel DevTools. Delapan yang paling sering dipakai sepanjang semester ini:

| Tab | Fungsi |
|-----|--------|
| **Elements** | Lihat & edit HTML-CSS halaman secara langsung (sementara) |
| **Console** | Lihat pesan error & jalankan kode JavaScript |
| **Sources** | Lihat source code asli file-file halaman |
| **Network** | Rekam semua lalu lintas HTTP (request & response) |
| **Performance** | Analisis kecepatan render halaman |
| **Memory** | Analisis pemakaian memori |
| **Application** | Lihat cookie, localStorage, cache |
| **Security** | Info keamanan/sertifikat halaman |

4. Klik tab **Network**.
5. Ketik `https://www.politap.ac.id` di address bar, tekan Enter.
6. **Amati:** puluhan baris muncul di panel Network — setiap baris adalah **satu file** yang diminta browser ke server (dokumen HTML, file CSS, gambar, font, JavaScript). Ini bukti nyata: satu halaman web bukan satu file, tapi kumpulan banyak file yang diminta terpisah.

![Screenshot tab Network di Chrome DevTools menampilkan daftar request (HTML, CSS, gambar) beserta status code masing-masing](placeholder-devtools-network-tab.png)

7. Klik salah satu baris (biasanya baris paling atas, dokumen HTML utama). Perhatikan panel **Headers** di sebelah kanan:
   - **Request URL** — alamat lengkap file yang diminta
   - **Request Method** — `GET` (karena kita cuma minta data, bukan kirim data)
   - **Status Code** — `200 OK` kalau berhasil
   - **Response Headers** — info tambahan: `content-type`, `server`, `date`

8. Sekarang coba akses halaman yang **tidak ada**: ketik `https://www.politap.ac.id/halaman-tidak-ada-sungguhan`, tekan Enter. Lihat hasilnya di tab Network: status **404**. Server dengan jujur bilang "saya tidak punya halaman itu".

9. Sambil di tab Network, perhatikan kolom **Type** — kamu akan melihat beragam jenis: `document` (HTML), `stylesheet` (CSS), `script` (JavaScript), `image` (gambar), `font` (font web). Coba klik filter di bagian atas panel Network (biasanya ada tombol `All`, `Fetch/XHR`, `JS`, `CSS`, `Img`, dst) — klik `Img`, lihat cuma request gambar yang tersisa. Ini teknik penyaringan yang sangat berguna saat website punya ratusan request dan kamu cuma mau fokus mencari satu jenis file tertentu.

> ✅ **Self-Check:** Coba tutup DevTools, buka lagi, sebutkan dari ingatan minimal 4 tab DevTools beserta fungsinya. Kalau belum hafal, ulangi langkah 3 di atas.

> [quiz]

### 🧩 Cek Pemahaman

**1. Kalau tab Network menampilkan status `404` untuk salah satu request, apa artinya?**
- a) Server sedang sibuk, coba lagi nanti
- b) File/halaman yang diminta tidak ditemukan di server
- c) Koneksi internet kamu terputus
- d) Halaman berhasil dimuat dengan sempurna

**2. Tab DevTools mana yang dipakai untuk MENJALANKAN kode JavaScript secara langsung?**
- a) Elements
- b) Network
- c) Console
- d) Application

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — server tidak menemukan file/halaman yang diminta ("Not Found"), file itu memang tidak ada di server atau URL-nya salah ketik.
2. **c) Console** — bisa dipakai untuk menjalankan kode JavaScript sendiri secara langsung (tab **Sources** untuk melihat kode JavaScript ASLI file halaman, beda fungsi).

</details>

## Melihat & Mengubah Elemen (Sementara)

**Coba sekarang:**

1. Masih di `politap.ac.id`, klik kanan pada logo atau judul apa pun → pilih **Inspect**.
2. Panel **Elements** terbuka, menyorot kode HTML dari elemen yang kamu klik.
3. Klik dua kali pada teks di panel Elements, ganti dengan tulisan bebas (misal namamu) — lihat perubahan langsung muncul di halaman!
4. Di panel **Styles** (biasanya di sisi kanan Elements), cari properti `color` atau `background-color`, klik kotak warnanya, ganti warnanya lewat color picker.
5. Coba juga: klik kanan elemen apa saja di panel Elements → **Delete element** — elemen itu hilang dari tampilan (masih sementara, jangan khawatir).

![Screenshot panel Elements DevTools dengan HTML ter-highlight di kiri dan panel Styles di kanan](placeholder-devtools-elements-inspect.png)

> ⚠️ **Penting:** perubahan lewat DevTools **hanya sementara di browser kamu** — begitu halaman di-refresh (`F5`), semua kembali seperti semula. Ini bukan cara mengubah website orang lain secara permanen (dan memang bukan tujuannya) — ini alat untuk **eksperimen & debugging** sebelum kamu commit perubahan sungguhan di kode aslimu. Banyak developer pemula memakai tab Elements untuk "coba-coba dulu" sebelum mengubah kode aslinya di editor — kebiasaan bagus yang bisa kalian mulai dari sekarang.

## Kenalan dengan Tab Console

Satu tab lagi yang wajib kamu kenal sejak sekarang: **Console**. Ini semacam "terminal" di dalam browser — tempat pesan error muncul, dan tempat kamu bisa langsung menjalankan kode JavaScript untuk eksperimen cepat.

**Coba sekarang:**

1. Klik tab **Console** di DevTools (masih di halaman `politap.ac.id` atau halaman manapun).
2. Ketik `1 + 1` lalu tekan Enter — muncul hasil `2`. Ya, Console bisa dipakai seperti kalkulator sederhana.
3. Ketik `document.title` lalu Enter — muncul judul halaman yang sedang kamu buka dalam tanda kutip.
4. Ketik `alert("Halo dari Console!")` lalu Enter — muncul kotak pop-up di halaman.
5. Buka halaman apa saja yang menurutmu "berat"/banyak animasi, lihat apakah ada tulisan berwarna merah di Console — itu adalah **error JavaScript** yang developer situs itu belum perbaiki. Bahkan website besar sering punya beberapa error kecil yang tidak terlihat pengguna biasa!

> 💡 Console akan jadi sahabat karib kalian mulai minggu 6 dan seterusnya, saat kita mulai menulis JavaScript sungguhan — setiap kali kode JS ada yang salah, pesan errornya akan muncul persis di sini, lengkap dengan nomor baris file yang bermasalah.

## Kenalan Sekilas dengan Tab Sources dan Application

Dua tab lagi yang belum kita pakai mendalam sekarang, tapi baik untuk sekadar tahu bentuknya:

**Coba sekarang:**

1. Klik tab **Sources**. Di sini kamu melihat daftar semua file asli (HTML, CSS, JS) yang membentuk halaman, tersusun seperti folder di File Explorer. Klik salah satu file `.js` (kalau ada) — kamu bisa membaca kode JavaScript aslinya persis seperti developer situsnya menulisnya (kecuali kalau sengaja "diacak" / di-minify, yang akan kita bahas nanti).
2. Klik tab **Application**, lalu di sidebar kiri klik **Cookies** → domain yang sedang dibuka. Lihat daftar cookie yang tersimpan — sepasang nama dan nilai kecil yang disimpan browser untuk mengingat sesuatu tentang kamu (misalnya status login, preferensi bahasa). Kita akan membuat cookie/session sungguhan sendiri di minggu 15 saat membuat sistem login.

> 📌 Tidak perlu memahami detail Sources dan Application sekarang — cukup tahu tabnya ada dan kira-kira untuk apa. Kita akan kembali ke keduanya secara mendalam nanti (Sources mulai minggu 6, Application/cookie mulai minggu 15).

## Uji Coba di Berbagai Ukuran Layar

**Coba sekarang:**

1. Di DevTools, klik ikon **Toggle Device Toolbar** (ikon HP+tablet, atau `Ctrl+Shift+M`).
2. Bandingkan tampilan `politap.ac.id` di preset **iPhone 12 Pro** (390px), **iPad Air** (820px), dan **Responsive** (bisa kamu tarik bebas).
3. Catat: apakah menu navigasi berubah jadi ikon "hamburger" (☰) di layar kecil? Apakah layout berubah dari berbagai kolom menjadi satu kolom?
4. Coba tarik pelan-pelan lebar jendela **Responsive** dari kecil ke besar — perhatikan di titik lebar berapa (dalam pixel, ditampilkan di pojok) layout "melompat" berubah bentuk. Titik lompatan ini disebut **breakpoint**, akan jadi konsep penting mulai minggu 4.

![Screenshot Device Toolbar menampilkan perbandingan tampilan website di ukuran iPhone 12 Pro vs iPad Air vs Desktop](placeholder-devtools-device-toolbar.png)

Ini yang disebut **responsive design** — akan jadi topik besar di minggu 4. Untuk sekarang, cukup sadari: website modern *harus* terlihat baik di semua ukuran layar, dan DevTools adalah cara tercepat mengetesnya tanpa perlu banyak HP sungguhan di tangan.

## Bandingkan 3 Website Sekaligus

**Coba sekarang:** Buka tab Network (masih terbuka), lalu kunjungi 3 website berbeda kategorinya — misalnya portal berita (`detik.com`), e-commerce (`tokopedia.com`), dan website kampus (`politap.ac.id`). Untuk masing-masing, catat di buku catatanmu:
- Berapa banyak request dikirim total? (lihat angka di pojok bawah panel Network)
- Ada berapa file CSS? Berapa gambar? Ada file JavaScript?
- Status code apa saja yang muncul (mayoritas 200? ada yang lain?)
- Berapa total ukuran data yang di-download (juga di pojok bawah, biasanya dalam KB/MB)?

Bandingkan hasil ketiganya — mana yang paling "berat" (paling banyak request/ukuran)? Menurutmu kenapa website e-commerce cenderung lebih berat dari website kampus sederhana?

### 🧩 Cek Pemahaman

**1. Istilah untuk titik lebar layar (dalam pixel) di mana layout website "melompat" berubah bentuk disebut...**
- a) Viewport
- b) Breakpoint
- c) Checkpoint
- d) Milestone

**2. Perubahan tampilan yang PALING umum terjadi saat website berpindah dari desktop ke mobile adalah...**
- a) Warna latar belakang berubah total
- b) Menu navigasi berubah jadi ikon hamburger (☰) dan layout multi-kolom jadi satu kolom
- c) Font berubah jadi lebih besar semua tanpa alasan
- d) Gambar hilang sepenuhnya

<details>
<summary>Lihat Jawaban</summary>

1. **b) Breakpoint** — akan dibahas mendalam di Minggu 4 (Responsive Layout).
2. **b)** — menu navigasi jadi ikon hamburger, layout multi-kolom jadi satu kolom adalah pola paling umum (ukuran font/gambar juga menyesuaikan, tapi bukan hilang total).

</details>

> 🎯 **Milestone 1:** Kamu sudah membuktikan sendiri, bukan cuma percaya kata dosen, bahwa satu halaman web terdiri dari banyak file terpisah yang diminta lewat protokol tertentu. DevTools ini akan jadi alat bantu debug utamamu sepanjang 16 minggu ke depan — jangan pernah takut membukanya.

---

## ➡️ Lanjut ke Bagian 3

Sekarang setelah kalian bisa "melihat ke dalam" sebuah website lewat DevTools, saatnya belajar mengklasifikasikan website yang kalian lihat — statis, dinamis, atau interaktif?

**[Lanjut ke Bagian 3: Kenali Jenis-Jenis Website →](view.html?file=materi/week-01/materi-3.md)**

[← Kembali ke Bagian 1](view.html?file=materi/week-01/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 1, Bagian 2/11</i></p>
