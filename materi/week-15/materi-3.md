📍 **Bagian 3 dari 11** — Minggu 15: Authentication Dasar: Login & Proteksi Halaman Admin + Final Testing
[← Bagian 2](view.html?file=materi/week-15/materi-2.md) | [Daftar Isi](view.html?file=materi/week-15/materi.md)

---

# LANGKAH 3 — SESSION PHP: `session_start()` & `$_SESSION` (35 menit)

## Masalah: HTTP "Lupa" Siapa Kalian di Setiap Request

Ingat sifat dasar web (W01): setiap kali browser meminta halaman BARU (klik link, buka URL baru), itu adalah **request BARU yang terpisah** — server TIDAK secara otomatis "ingat" bahwa request sebelumnya berasal dari orang yang SAMA. Kalau kalian berhasil login di `admin/login.php`, lalu pindah ke `admin/dashboard.php`, TANPA mekanisme tambahan, server tidak tahu bahwa kalian adalah orang yang SAMA yang baru saja login.

## Session — "Memori Sementara" di Server

**Session** menyelesaikan ini: server menyimpan data KECIL (misalnya "user dengan id=1 sudah login") di memori SERVER, lalu memberi BROWSER sebuah "tiket" (disebut session ID, dikirim lewat cookie SECARA OTOMATIS oleh PHP) — di request BERIKUTNYA, browser menunjukkan tiket itu, dan server bisa mencocokkannya kembali dengan data yang tersimpan.

## `session_start()` — Mengaktifkan Session

```php
<?php
  session_start();
?>
```

**ATURAN PALING PENTING:** `session_start()` HARUS dipanggil di BARIS PALING ATAS setiap file PHP yang ingin memakai session — SEBELUM ada output HTML APA PUN (bahkan SATU spasi/baris kosong sebelum `<?php` bisa menyebabkan error "headers already sent"). Ini karena session bekerja lewat HTTP header (untuk mengirim cookie), dan header HARUS dikirim SEBELUM konten body apa pun.

## `$_SESSION` — Superglobal untuk Menyimpan Data Antar Halaman

```php
<?php
  session_start();

  $_SESSION['admin_id'] = 1;
  $_SESSION['admin_username'] = "admin";

  echo "Data tersimpan di session!";
?>
```

`$_SESSION` adalah superglobal LAIN (seperti `$_GET`, `$_POST` yang sudah kalian kenal) — bedanya, nilai yang disimpan di `$_SESSION` TETAP ADA di halaman PHP LAIN, selama pengunjung yang SAMA (dengan session ID yang sama) yang mengaksesnya.

**Coba sekarang**, buat dua file test SEMENTARA untuk membuktikannya. `test-session-1.php`:

```php
<?php
  session_start();
  $_SESSION['pesan'] = "Halo dari halaman pertama!";
  echo "Data disimpan. <a href='test-session-2.php'>Buka halaman kedua →</a>";
?>
```

`test-session-2.php`:

```php
<?php
  session_start();
  echo $_SESSION['pesan'] ?? "Tidak ada data session.";
?>
```

Akses `test-session-1.php`, klik link ke `test-session-2.php` — perhatikan pesan "Halo dari halaman pertama!" MUNCUL di halaman KEDUA, walau itu adalah request/halaman yang SEPENUHNYA BERBEDA. Setelah selesai, HAPUS kedua file test ini.

## Mengecek Apakah Session Berisi Data Tertentu

```php
if (isset($_SESSION['admin_id'])) {
  echo "Sudah login sebagai admin.";
} else {
  echo "Belum login.";
}
```

Pola `isset($_SESSION['...'])` ini akan jadi INTI dari proteksi halaman admin di Bagian 5.

## Latihan Cepat (Project Personal)

**Coba sekarang** di project personal, buat dua file test yang membuktikan `$_SESSION` bekerja, sama seperti contoh di atas.

## Terapkan ke Project Kamu

**Coba sekarang**, pastikan kalian paham betul alur session SEBELUM lanjut ke Bagian 4 — kita akan langsung memakainya untuk memproses login sungguhan.

### 🧩 Cek Pemahaman

**1. Kenapa `session_start()` HARUS dipanggil SEBELUM output HTML apa pun?**
- a) Supaya halaman terlihat lebih rapi
- b) Karena session bekerja lewat HTTP header (untuk mengirim cookie session ID) — header harus dikirim SEBELUM konten body, output apa pun sebelum `session_start()` akan menyebabkan error
- c) Ini hanya rekomendasi, tidak wajib
- d) Supaya query database lebih cepat

**2. Bagaimana server "mengingat" bahwa dua request berbeda berasal dari pengunjung yang SAMA?**
- a) Server menyimpan alamat IP secara permanen
- b) Lewat session ID yang dikirim ke browser sebagai cookie di request pertama, lalu ditunjukkan kembali oleh browser di request berikutnya untuk dicocokkan dengan data session di server
- c) Server menebak berdasarkan waktu akses
- d) Tidak mungkin, HTTP selalu independen tanpa cara mengenali pengunjung yang sama

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — mekanisme session bergantung pada header HTTP (`Set-Cookie`) untuk mengirim session ID ke browser; SEMUA header harus dikirim sebelum konten body apa pun, sehingga output (bahkan whitespace) sebelum `session_start()` akan memicu error.
2. **b)** — cookie berisi session ID (bukan data sungguhan) adalah "tiket" yang ditunjukkan browser di setiap request; server memakai ID itu untuk mencari data session yang tersimpan di sisi server, menciptakan ilusi "mengingat" pengunjung antar request yang sebenarnya independen.

</details>

> 🎯 **Milestone 3:** Kalian paham cara kerja session PHP dan sudah membuktikan sendiri data bisa "bertahan" antar halaman lewat `$_SESSION`.

---

## ➡️ Lanjut ke Bagian 4

Sekarang kita gabungkan semuanya: memproses form login sungguhan, memverifikasi password dengan `password_verify()`, dan menyimpan status login ke session.

**[Lanjut ke Bagian 4: Memproses Form Login →](view.html?file=materi/week-15/materi-4.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 15, Bagian 3/11</i></p>
