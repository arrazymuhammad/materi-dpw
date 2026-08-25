📍 **Bagian 3 dari 11** — Minggu 6: HTML & CSS Lanjutan: Antarmuka Halaman Admin/Manage
[← Bagian 2](view.html?file=materi/week-06/materi-2.md) | [Daftar Isi](view.html?file=materi/week-06/materi.md)

---

# LANGKAH 3 — HALAMAN LOGIN (30 menit)

## Kenapa Login Dibangun Sekarang, Padahal Belum Berfungsi

Ingat prinsip dari minggu ini: kita membangun TAMPILAN dulu, logika menyusul. Halaman Login TIDAK punya sidebar (beda dari halaman admin lain) — karena pengguna belum "masuk" ke area admin, jadi tidak masuk akal menampilkan menu navigasi admin.

## Struktur Halaman Login

```html
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin — Kedai Kopi Nusantara</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { colors: { primary: '#6f4e37', secondary: '#c9a876' } } } }
  </script>
</head>
<body class="bg-gray-50 dark:bg-gray-900 min-h-screen flex items-center justify-center p-4">

  <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-8 w-full max-w-sm">
    <h1 class="text-2xl font-bold text-primary dark:text-secondary mb-1 text-center">Kedai Kopi Nusantara</h1>
    <p class="text-gray-500 dark:text-gray-400 text-sm text-center mb-6">Login Admin</p>

    <form action="#" method="POST" class="flex flex-col gap-4">
      <p>
        <label for="username" class="block font-semibold mb-1">Username</label><br>
        <input type="text" id="username" name="username" required
          class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
      </p>

      <p>
        <label for="password" class="block font-semibold mb-1">Password</label><br>
        <input type="password" id="password" name="password" required
          class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
      </p>

      <button type="submit" class="bg-primary text-white py-2 rounded-lg font-semibold transition-colors duration-200 hover:bg-secondary">Masuk</button>
    </form>

    <a href="../index.html" class="block text-center text-sm text-gray-500 dark:text-gray-400 hover:underline mt-4">← Kembali ke Website</a>
  </div>

</body>
</html>
```

Perhatikan `<body>` memakai `min-h-screen flex items-center justify-center` — pola CENTERING SEMPURNA yang kita pelajari di **W04 Bagian 2**, sangat umum untuk halaman login/landing sederhana yang cuma punya SATU kotak konten di tengah layar.

**👁️ Hasil di Browser:**

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:2rem;margin:1rem 0;background:#f1f5f9;display:flex;justify-content:center;">
<div style="background:white;border-radius:8px;box-shadow:0 4px 6px rgba(0,0,0,0.1);padding:24px;width:260px;">
<h1 style="font-size:1.25rem;font-weight:700;color:#6f4e37;margin:0 0 4px 0;text-align:center;">Kedai Kopi Nusantara</h1>
<p style="color:#888;font-size:0.85rem;text-align:center;margin:0 0 16px 0;">Login Admin</p>
<label style="display:block;font-weight:600;margin-bottom:4px;font-size:0.9rem;">Username</label>
<input type="text" style="width:100%;border:1px solid #ccc;border-radius:8px;padding:8px;margin-bottom:12px;box-sizing:border-box;">
<label style="display:block;font-weight:600;margin-bottom:4px;font-size:0.9rem;">Password</label>
<input type="password" style="width:100%;border:1px solid #ccc;border-radius:8px;padding:8px;margin-bottom:12px;box-sizing:border-box;">
<button type="button" style="width:100%;background:#6f4e37;color:white;padding:8px;border:none;border-radius:8px;font-weight:600;">Masuk</button>
</div>
</div>

## `type="password"`: Kenapa Karakter Disembunyikan

Ingat dari **W02 Bagian 7** — `type="password"` menyembunyikan karakter yang diketik (ditampilkan sebagai titik/bintang) sebagai perlindungan visual dasar (mencegah orang di sekitar melihat password diketik). **Penting dipahami:** ini CUMA perlindungan visual di browser — tidak ada hubungannya dengan bagaimana password itu SESUNGGUHNYA diamankan di server (hashing dengan `password_hash()`, dibahas nanti di **W15**). Jangan salah kira `type="password"` sendirian sudah "mengamankan" password.

## Belum Ada Validasi/Redirect — Itu Wajar

**Coba sekarang:** klik tombol "Masuk" pada halaman login yang baru kalian buat — TIDAK akan terjadi apa-apa (form submit ke `action="#"`, tidak ada logika memeriksa username/password sungguhan). Ini **normal dan diharapkan** minggu ini. Validasi HTML5 dasar (`required`) sudah cukup untuk sekarang — mencegah submit kosong, tapi belum memeriksa apakah username/password itu BENAR. Logika pengecekan sungguhan (dan redirect ke dashboard kalau berhasil) baru masuk di **W15**.

## Latihan Cepat (Project Personal)

Opsional — kalau tertarik latihan pola centering, boleh coba bikin halaman "login" fiktif serupa di folder `dpw` sekadar melatih polanya, tidak perlu terhubung ke apapun.

## Terapkan ke Project Kamu

**Coba sekarang**, buat `admin/login.html` project UMKM kalian dengan struktur di atas (sesuaikan nama usaha dan warna brand kalian).

### 🧩 Cek Pemahaman

**1. Kenapa halaman Login TIDAK memakai layout sidebar seperti halaman admin lainnya?**
- a) Sidebar terlalu berat untuk halaman login
- b) Pengguna belum "masuk" ke area admin, jadi menampilkan menu navigasi admin tidak masuk akal
- c) HTML tidak mendukung sidebar di halaman login
- d) Supaya loading lebih cepat

**2. Apa yang SESUNGGUHNYA dilakukan `type="password"` pada input?**
- a) Mengenkripsi password di server
- b) Cuma menyembunyikan karakter secara visual di browser (titik/bintang), bukan mengamankan datanya di server
- c) Otomatis mem-validasi kekuatan password
- d) Membuat password tidak bisa di-copy paste

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — sidebar berisi menu untuk area yang sudah "di dalam" sistem admin; sebelum login, pengguna belum punya akses ke area itu.
2. **b)** — `type="password"` cuma efek visual (menyembunyikan karakter dari orang yang melihat layar), keamanan data sesungguhnya (hashing, dst) adalah tanggung jawab server-side, dibahas W15.

</details>

> 🎯 **Milestone 3:** Project UMKM kalian punya halaman Login admin yang rapi, accessible, dan siap "dihidupkan" nanti di W15.

---

## ➡️ Lanjut ke Bagian 4

Sekarang kita bangun jantung dari halaman admin: tabel daftar produk yang bisa dipindai dengan cepat.

**[Lanjut ke Bagian 4: Tabel Daftar Produk →](view.html?file=materi/week-06/materi-4.md)**

[← Kembali ke Bagian 2](view.html?file=materi/week-06/materi-2.md) | [Daftar Isi](view.html?file=materi/week-06/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 6, Bagian 3/11</i></p>
