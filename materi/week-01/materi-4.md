<!--
[lesson]
title: Bongkar Client-Server Lewat Analogi Restoran
description: Memahami peran client, server, DNS, request, response, dan rendering browser melalui analogi restoran serta praktik observasi teknis.
-->

> [markdown]

📍 **Bagian 4 dari 11** — Minggu 1: Web Fundamentals & Dev Environment
[← Bagian 3](view.html?file=materi/week-01/materi-3.md) | [Daftar Isi](view.html?file=materi/week-01/materi.md)

---

# LANGKAH 4 — BONGKAR CLIENT-SERVER LEWAT ANALOGI RESTORAN (35 menit)

## Apa itu Arsitektur Client-Server?

**Client-Server** adalah model komunikasi: **Client** (browser) meminta data/layanan, **Server** menyediakannya. Inilah yang sebenarnya terjadi setiap kali kamu mengetik URL:

```
LANGKAH 1: Kamu mengetik alamat (URL) di browser
    ↓
LANGKAH 2: Browser mengirim HTTP REQUEST ke server
    ↓
LANGKAH 3: Server menerima request
    ↓
LANGKAH 4: Server memproses (baca file, ambil data dari database kalau perlu)
    ↓
LANGKAH 5: Server mengirim HTTP RESPONSE (kode HTML + CSS + JS)
    ↓
LANGKAH 6: Browser menerima response
    ↓
LANGKAH 7: Browser menampilkan halaman di layarmu
```

## Analogi Restoran (Paling Gampang Diingat)

Bayangkan kamu pergi ke sebuah restoran:

| Komponen Web | Analogi Restoran | Peran |
|-------------|------------------|-------|
| **Client (Browser)** | **Kamu (pelanggan)** | Memesan makanan |
| **URL** | **Menu makanan** | Daftar apa yang tersedia |
| **HTTP Request** | **Pelayan mencatat pesanan** | Membawa permintaan ke dapur |
| **Web Server (Apache)** | **Dapur restoran** | Tempat memasak |
| **PHP** | **Koki** | Memasak (memproses logika) |
| **Database (MySQL)** | **Kulkas / gudang bahan** | Tempat menyimpan bahan baku |
| **HTTP Response** | **Pelayan mengantar makanan** | Mengirim hasil ke pelanggan |
| **Halaman Web** | **Hidangan di meja** | Hasil akhir yang kamu nikmati |
| **Error 404** | "Maaf, menu itu sudah habis" | Server tidak punya halaman yang diminta |
| **Error 500** | "Dapur kebakaran" | Ada yang error di logika server |

Ingat-ingat analogi ini — akan dipakai berulang-ulang sepanjang semester, terutama begitu kita mulai belajar PHP di minggu 11 (kalian akan jadi "koki"-nya).

## Buktikan Sendiri: Alur Ini Sungguhan Terjadi

> [interactive]

**Coba sekarang:**

1. Buka `https://www.google.com`, DevTools masih terbuka di tab **Network**.
2. Refresh halaman (`F5`).
3. Klik request pertama (dokumen HTML utama).
4. Perhatikan tiga hal ini satu-satu:
   - Tab **Headers** → **Request Headers**: ada `User-Agent` (info browser & OS kamu dikirim ke server), `Accept-Language` (bahasa yang kamu preferensikan)
   - Tab **Headers** → **Response Headers**: ada `Content-Type: text/html`, `Date`, `Server`
   - Tab **Preview**: tampilan visual hasil render
   - Tab **Timing**: berapa lama tiap tahap (DNS lookup, koneksi, waktu tunggu server, download) makan waktu

5. Sekarang tuliskan dengan bahasamu sendiri, satu-dua kalimat: "Ketika saya membuka google.com, urutan yang terjadi adalah..." — kaitkan dengan diagram 7 langkah di atas.

## Sebelum Request Terkirim: Perjalanan DNS

Ada satu tahap yang "tersembunyi" sebelum Langkah 2 (browser mengirim request) bisa terjadi: browser harus tahu dulu **alamat IP** dari domain yang kamu ketik (misalnya `politap.ac.id`) — karena sebenarnya di internet, komputer saling menemukan lewat **alamat IP** (contoh: `103.xx.xx.xx`), bukan nama domain yang mudah diingat manusia. Proses menerjemahkan nama domain menjadi alamat IP ini disebut **DNS Lookup** (Domain Name System) — sama seperti kamu mencari nomor telepon seseorang di buku telepon berdasarkan namanya.

Ketik `https://www.politap.ac.id` → apa yang sebenarnya terjadi dalam waktu kurang dari 1 detik?

| Langkah | Proses | Perkiraan Waktu |
|---------|--------|-------------------|
| **1. URL Parsing** | Browser tentukan protokol (`https`), domain (`politap.ac.id`), path (`/`) | < 1ms |
| **2. DNS Lookup** | Browser tanya server DNS: "IP-nya `politap.ac.id` apa?" DNS balas: `103.xx.xx.xx` | 20-80ms |
| **3. TCP Handshake** | Browser buka koneksi ke IP itu lewat "jabat tangan" 3 langkah (SYN → SYN-ACK → ACK) | 10-30ms |
| **4. TLS Handshake** (khusus HTTPS) | Negosiasi enkripsi SSL/TLS, tukar sertifikat, buat kunci sesi | 50-200ms |
| **5. HTTP Request** | Browser kirim `GET / HTTP/2` ke server | < 1ms |
| **6. Server Processing** | Apache → PHP → MySQL (khusus halaman dinamis) | 100-500ms |
| **7. HTTP Response** | Server kirim balik HTML + CSS + JS + gambar | 50-200ms |
| **8. Browser Rendering** | Parse HTML → CSSOM → Render Tree → Layout → Paint (dijelaskan di bawah) | 50-300ms |

**Total keseluruhan:** kira-kira 300ms sampai 1.5 detik, tergantung kecepatan koneksi dan beban server.

> 💡 **Praktik:** Buka DevTools → tab **Network** → klik salah satu request → lihat tab **Timing** — kolom **Waterfall** di panel utama menunjukkan setiap tahap di atas secara visual sebagai batang warna-warni.

> [quiz]

### 🧩 Cek Pemahaman

**1. Dalam analogi restoran, PHP berperan sebagai...**
- a) Pelanggan
- b) Pelayan
- c) Koki
- d) Menu makanan

**2. Kenapa DNS Lookup harus terjadi SEBELUM browser bisa mengirim HTTP request?**
- a) Supaya koneksi lebih cepat
- b) Karena komputer saling menemukan lewat alamat IP, bukan nama domain, jadi nama domain harus diterjemahkan ke IP dulu
- c) Supaya halaman lebih aman
- d) DNS Lookup sebenarnya tidak wajib, cuma opsional

<details>
<summary>Lihat Jawaban</summary>

1. **c) Koki** — memasak/memproses logika (Database/MySQL berperan sebagai kulkas/gudang bahan, tempat menyimpan data).
2. **b)** — DNS Lookup menerjemahkan nama domain (mudah diingat manusia, misal `politap.ac.id`) menjadi alamat IP (misal `103.xx.xx.xx`) yang sebenarnya dipakai komputer untuk saling menemukan di internet — request tidak bisa dikirim tanpa tahu dulu IP tujuannya.

</details>

## Bagaimana HTML dan CSS Berubah Jadi Piksel di Layar?

Tahap terakhir (Langkah 8: Browser Rendering) juga punya beberapa sub-tahap yang menarik untuk dipahami:

```mermaid
flowchart LR
    A[HTML] --> B[DOM Tree]
    C[CSS] --> D[CSSOM]
    B --> E[Render Tree]
    D --> E
    E --> F[Layout<br/>hitung posisi & ukuran]
    F --> G[Paint<br/>gambar piksel ke layar]
```

| Fase | Apa yang Terjadi | Tools Debug |
|------|-------------------|-------------|
| **DOM Tree** | Browser parse HTML → buat "pohon" node (tiap tag jadi satu node) | DevTools → Elements |
| **CSSOM** | Browser parse CSS (inline, internal, eksternal) → tentukan aturan tiap node | DevTools → Computed |
| **Render Tree** | Gabungan DOM + CSSOM, hanya berisi node yang **terlihat** (`display:none` dibuang) | Performance → layers |
| **Layout (Reflow)** | Hitung posisi & ukuran tiap node (lebar, tinggi, x, y) | DevTools → Layout |
| **Paint** | Ubah tiap node jadi piksel sungguhan: warna, border, bayangan, gambar | DevTools → Rendering |

> ⚠️ **Catatan untuk nanti (minggu 3-4):** operasi `reflow` (mengubah layout, misalnya lebar/tinggi) jauh lebih "berat" secara komputasi dibanding `repaint` (mengubah warna saja). Untuk animasi yang halus, developer profesional menghindari mengubah `width`/`height` berulang-ulang, dan lebih memilih properti `transform` dan `opacity` (bisa diproses GPU, jauh lebih ringan). Belum perlu dipahami detailnya sekarang — cukup diingat istilahnya, akan masuk akal begitu kita praktik CSS animasi.

## Bonus: Cek Server Lewat Terminal (curl)

Ada cara lebih cepat untuk sekadar mengecek "apakah server hidup" tanpa buka browser sama sekali — pakai perintah `curl` di terminal.

**Coba sekarang:** Buka Command Prompt atau PowerShell (cari "cmd" atau "PowerShell" di Start Menu), ketik:

> [code]

```bash
curl.exe -I https://politap.ac.id
```

Hasilnya kira-kira seperti ini — ini adalah **HTTP response headers**, metadata tentang halaman, tanpa perlu membuka browser:

```
HTTP/2 200
date: Mon, 24 Aug 2026 12:00:00 GMT
content-type: text/html; charset=UTF-8
server: Apache/2.4.58
x-powered-by: PHP/8.4
```

`-I` = "HEAD request", cuma minta headers tanpa isi halaman. Cara cepat cek: apakah website hidup (status 200)? Server apa yang dipakai? Teknologi apa yang jalan di baliknya (lihat `x-powered-by`)?

**Coba juga:** jalankan `curl.exe -I https://www.google.com` dan `curl.exe -I https://www.github.com`, bandingkan header `server` dan `x-powered-by` dari ketiganya (kalau ada). Tidak semua server mau menampilkan info ini secara terbuka — beberapa perusahaan besar sengaja menyembunyikannya sebagai praktik keamanan (supaya penyerang tidak tahu persis teknologi apa yang harus diserang).

### 🧩 Cek Pemahaman

**1. Perintah `curl -I` mengirim request jenis apa?**
- a) GET request penuh dengan seluruh isi halaman
- b) HEAD request, cuma minta headers tanpa isi halaman
- c) POST request dengan data form
- d) DELETE request

**2. Urutan yang BENAR dalam proses rendering browser adalah...**
- a) Paint → Layout → Render Tree → DOM/CSSOM
- b) DOM/CSSOM → Render Tree → Layout → Paint
- c) Layout → DOM/CSSOM → Paint → Render Tree
- d) Render Tree → Paint → DOM/CSSOM → Layout

<details>
<summary>Lihat Jawaban</summary>

1. **b) HEAD request** — dipakai untuk cek cepat status/metadata halaman (hidup atau tidak, server apa) tanpa perlu mendownload seluruh isi halaman, jadi lebih ringan dan cepat.
2. **b)** — HTML jadi DOM Tree, CSS jadi CSSOM, keduanya digabung jadi Render Tree, lalu dihitung posisinya (Layout), baru digambar jadi piksel (Paint).

</details>

> 🎯 **Milestone 3:** Kamu paham 7 langkah alur client-server di luar kepala (plus tahu ada DNS lookup tersembunyi sebelum request terkirim), dan sudah membuktikannya lewat DevTools DAN terminal (dua cara berbeda, hasil sama). Kalau nanti debug error di minggu-minggu mendatang, kembalilah ke diagram 7 langkah ini — 90% masalah web development bisa ditelusuri dari sini: request-nya salah? server-nya error? response-nya yang salah diproses?

---

## ➡️ Lanjut ke Bagian 5

Sekarang kita kupas lebih detail "bahasa" yang dipakai client dan server untuk berkomunikasi: HTTP, lengkap dengan method dan status code-nya.

**[Lanjut ke Bagian 5: Ngobrol dengan Server Pakai HTTP →](view.html?file=materi/week-01/materi-5.md)**

[← Kembali ke Bagian 3](view.html?file=materi/week-01/materi-3.md) | [Daftar Isi](view.html?file=materi/week-01/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 1, Bagian 4/11</i></p>
