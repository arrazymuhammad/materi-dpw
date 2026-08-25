<!--
[lesson]
title: Kode yang Boleh Dilihat vs Rahasia
description: Membedakan client-side dan server-side programming, termasuk alur eksekusi dan alasan keamanan kode server.
-->

> [markdown]

📍 **Bagian 6 dari 11** — Minggu 1: Web Fundamentals & Dev Environment
[← Bagian 5](view.html?file=materi/week-01/materi-5.md) | [Daftar Isi](view.html?file=materi/week-01/materi.md)

---

# LANGKAH 6 — KODE YANG "BOLEH DILIHAT" VS "RAHASIA" (30 menit)

## Client-Side vs Server-Side Programming

**Client-side programming:** kode yang dijalankan **di browser** pengguna.
**Server-side programming:** kode yang dijalankan **di server**, sebelum hasilnya dikirim ke browser.

| Aspek | Client-Side (Frontend) | Server-Side (Backend) |
|-------|------------------------|------------------------|
| Lokasi eksekusi | Di browser pengguna | Di server web |
| Bahasa utama | HTML, CSS, JavaScript | PHP, Node.js, Python, Java |
| Bisa dilihat user? | **YA** — lewat `Ctrl+U` atau Inspect | **TIDAK** — user cuma lihat output HTML |
| Koneksi database | ❌ Tidak langsung (tidak aman) | ✅ Bisa (lewat kode backend) |
| Fungsi utama | Tampilan, struktur, interaksi | Logika bisnis, keamanan, data |
| Keamanan | Rendah (source terbuka) | Tinggi (kode tak terlihat) |
| Kecepatan respons | Instan (tidak perlu ke server) | Bergantung jaringan & beban server |

## Analogi: Pelayan vs Dapur (Lanjutan Analogi Restoran)

**Client-side** = pelayan dan interior restoran — ramah, jelaskan menu (tampilan/UI), dekorasi meja, pencahayaan (desain visual). Semua ini **terlihat** pelanggan.

**Server-side** = dapur dan resep rahasia koki — memotong, memasak, meracik bumbu (logika bisnis), resep rahasia yang tidak boleh bocor ke kompetitor (keamanan). Semua ini **tidak terlihat** pelanggan — mereka cuma lihat hasil masakan.

Bayangkan sebuah restoran terkenal dengan resep bumbu rahasia turun-temurun. Pelanggan boleh melihat interior restoran, cara pelayan melayani, bahkan boleh menonton koki memasak dari kaca dapur terbuka sekalipun — tapi **takaran pasti** bumbu rahasianya tidak akan pernah diberitahu. Itulah persis yang terjadi dengan kode server-side: pengunjung website boleh melihat hasil akhirnya (halaman HTML), tapi logika dan "resep" di baliknya (kode PHP, query database, algoritma) selamanya tersembunyi.

## Buktikan Sendiri: Lihat Source Code Halaman

> [interactive]

**Coba sekarang:**

1. Buka `https://www.politap.ac.id`.
2. Tekan `Ctrl+U` (atau klik kanan → **View Page Source**).
3. Perhatikan: yang muncul adalah kode HTML — **bukan** kode PHP yang mungkin dipakai server untuk membuat halaman ini (kalaupun website itu pakai PHP di baliknya, kamu tidak akan pernah melihatnya lewat cara ini).
4. Bandingkan `Ctrl+U` (View Page Source, menampilkan HTML ASLI dari server) dengan tab **Elements** di DevTools (menampilkan HTML SETELAH diproses JavaScript, bisa berbeda!). Untuk halaman sederhana biasanya sama persis, tapi untuk halaman yang banyak JavaScript-nya, keduanya bisa terlihat berbeda — ini akan lebih masuk akal mulai minggu 6-7.

## Contoh Kode: Bandingkan Client-Side dan Server-Side

**Client-side (kelihatan oleh siapa saja lewat `Ctrl+U`):**
> [code]

```html
<!-- Kode ini bisa dilihat siapa saja -->
<html>
<body>
  <h1>Profil Mahasiswa</h1>
  <p>Nama: Budi Santoso</p>
</body>
</html>
```

**Server-side (tidak pernah terlihat — cuma HASIL-nya yang dikirim):**
> [code]

```php
<?php
// Kode PHP ini dijalankan di SERVER
// User TIDAK BISA melihat kode ini, sekeras apapun mereka coba Ctrl+U!
$pdo = new PDO("mysql:host=localhost;dbname=db_politap", "root", "");
$stmt = $pdo->query("SELECT * FROM mahasiswa");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
  echo "<tr><td>" . $row['nama'] . "</td></tr>";
}
?>
```

Yang sampai ke browser dari kode PHP di atas **hanyalah** HTML hasil `echo`-nya (misalnya `<tr><td>Budi Santoso</td></tr>`) — variabel `$pdo`, query SQL, dan logika `while` selamanya tersembunyi di server. Bayangkan kalau tabel `mahasiswa` di atas berisi 5000 baris data — server-lah yang bekerja keras mengambil dan memfilter data itu; browser tidak pernah tahu bagaimana caranya, ia cuma menerima hasil akhirnya yang sudah rapi berbentuk HTML.

### Kenapa Ini Penting untuk Keamanan

Bayangkan seorang programmer pemula menaruh kode seperti ini di file JavaScript (client-side):

```js
// ❌ SANGAT BERBAHAYA — JANGAN PERNAH LAKUKAN INI
const DATABASE_PASSWORD = "rahasia123";
const API_KEY_RAHASIA = "sk-abc123xyz";
```

Karena file JavaScript **selalu** bisa dilihat lewat `Ctrl+U` atau tab Sources di DevTools (ingat Bagian 2!), siapa pun yang membuka websitenya bisa mencuri `DATABASE_PASSWORD` dan `API_KEY_RAHASIA` itu dalam hitungan detik. Inilah kenapa aturan emasnya: **apa pun yang rahasia (password, kunci API, logika bisnis penting) harus hidup di server-side (PHP), tidak pernah di client-side (JavaScript)**. Prinsip ini akan terus kita pegang mulai proyek mulai pakai PHP di minggu 11, dan jadi sangat kritis lagi di minggu 15 saat membuat sistem login.

Ini bukan sekadar aturan teoretis — ini penyebab nomor satu kebocoran data di dunia nyata. Cukup sering ada berita developer yang tidak sengaja meng-upload API key layanan cloud mereka ke kode client-side (atau bahkan ke repository publik di GitHub), dan dalam hitungan menit bot otomatis sudah menemukan dan menyalahgunakannya, kadang menyebabkan tagihan jutaan rupiah dalam semalam.

> [quiz]

### 🧩 Cek Pemahaman

**1. Kenapa menaruh `API_KEY_RAHASIA` di file JavaScript sangat berbahaya?**
- a) File JavaScript berjalan lebih lambat
- b) File JavaScript selalu bisa dilihat siapa saja lewat Ctrl+U atau tab Sources begitu terkirim ke browser
- c) JavaScript tidak mendukung variabel rahasia
- d) Sebenarnya tidak berbahaya, cuma kurang rapi

**2. Apa beda `Ctrl+U` (View Page Source) dengan tab Elements di DevTools?**
- a) Tidak ada beda, keduanya identik
- b) Ctrl+U menampilkan HTML asli dari server; Elements menampilkan HTML setelah diproses JavaScript (bisa beda)
- c) Ctrl+U cuma bisa dipakai di Firefox
- d) Elements menampilkan kode PHP asli

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — begitu file JS terkirim ke browser pengguna, file itu sudah "keluar" dari kendali server dan bisa dibaca siapapun dalam hitungan detik lewat Ctrl+U/Sources, tidak peduli itu file "milik kita".
2. **b)** — Ctrl+U menampilkan HTML **asli** persis seperti dikirim server (sebelum diproses JS apapun); tab Elements menampilkan HTML **setelah** diproses JavaScript, bisa berbeda kalau halamannya banyak manipulasi JS.

</details>

## Peta Jalan Semester: Kapan Kalian Ketemu Masing-Masing

- **Client-side** di semester ini: HTML (struktur, mulai minggu 2), CSS/Tailwind (tampilan, mulai minggu 3), JavaScript (interaksi, mulai minggu 7)
- **Server-side** di semester ini: PHP (logika, mulai minggu 11), MySQL (database, mulai minggu 12)

Perhatikan: 6 minggu pertama semester ini (minggu 2-7) semuanya client-side. Ini bukan kebetulan — fondasi tampilan dan interaksi harus kuat dulu sebelum kalian belajar menghubungkannya ke data sungguhan di server. Developer yang paham frontend dengan baik akan jauh lebih mudah belajar backend, karena mereka sudah tahu persis "bentuk akhir" yang harus dihasilkan kode server-side-nya.

> 🎯 **Milestone 5:** Kamu paham kenapa password dan logika bisnis penting harus ditaruh di server-side, bukan client-side — karena APAPUN yang ditaruh di client-side (termasuk JavaScript) bisa dilihat dan diubah siapa saja lewat DevTools. Prinsip ini akan jadi dasar kenapa nanti kita selalu validasi ulang di server (minggu 10 & 13), meskipun sudah divalidasi di browser.

---

## ➡️ Lanjut ke Bagian 7

Semua yang kita bahas dari Bagian 2-6 masih sebatas **mengamati** server orang lain. Sekarang saatnya kita punya server sendiri — install Laragon, langkah paling teknis di pertemuan hari ini.

**[Lanjut ke Bagian 7: Install & Nyalakan Laragon →](view.html?file=materi/week-01/materi-7.md)**

[← Kembali ke Bagian 5](view.html?file=materi/week-01/materi-5.md) | [Daftar Isi](view.html?file=materi/week-01/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 1, Bagian 6/11</i></p>
