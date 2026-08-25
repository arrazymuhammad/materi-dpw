📍 **Bagian 4 dari 11** — Minggu 15: Authentication Dasar: Login & Proteksi Halaman Admin + Final Testing
[← Bagian 3](view.html?file=materi/week-15/materi-3.md) | [Daftar Isi](view.html?file=materi/week-15/materi.md)

---

# LANGKAH 4 — MEMPROSES FORM LOGIN (40 menit)

## `password_verify()` — Mencocokkan Password Tanpa Membalik Hash

Ingat Bagian 2: `password_hash()` adalah fungsi SATU ARAH, tidak bisa "dibalik". Jadi bagaimana cara memeriksa apakah password yang diketik pengunjung BENAR? PHP punya fungsi PASANGANNYA:

```php
$password_diketik = "kopinusantara123";
$password_hash_dari_database = '$2y$10$T5xJ8vK3mN...'; // dari kolom `password`

if (password_verify($password_diketik, $password_hash_dari_database)) {
  echo "Password BENAR!";
} else {
  echo "Password SALAH!";
}
```

`password_verify()` MENG-HASH ULANG `$password_diketik` DI BALIK LAYAR dan membandingkan hasilnya dengan hash yang tersimpan — kalian TIDAK PERNAH perlu (atau BISA) mengambil password asli kembali dari hash, cukup memverifikasi KECOCOKAN.

## Memperbaiki `admin/login.php`

**Coba sekarang**, ubah baris paling atas `admin/login.php`:

```php
<?php
  session_start();
  require_once "../includes/koneksi.php";
  $error = "";

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($password, $admin['password'])) {
      $_SESSION['admin_id'] = $admin['id'];
      $_SESSION['admin_username'] = $admin['username'];

      header("Location: dashboard.php");
      exit;
    } else {
      $error = "Username atau password salah.";
    }
  }
?>
```

Bedah baris demi baris:

- `session_start();` — di BARIS PALING ATAS, SEBELUM apa pun (ingat aturan Bagian 3).
- `$stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");` — cari akun berdasarkan `username` yang diketik, prepared statement (ingat W13, WAJIB karena `$_POST` adalah input pengguna).
- `if ($admin && password_verify($password, $admin['password']))` — **DUA pengecekan sekaligus**: `$admin` harus BUKAN `false` (artinya username DITEMUKAN — ingat W13 Bagian 6, `fetch()` mengembalikan `false` kalau tidak ada baris cocok) DAN password yang diketik harus cocok dengan hash yang tersimpan.
- Kalau KEDUANYA benar: `$_SESSION['admin_id']` dan `$_SESSION['admin_username']` diisi (ini "kartu akses" yang akan diperiksa Bagian 5), lalu redirect ke dashboard.
- Kalau SALAH SATU gagal: `$error` diisi pesan generik "Username atau password salah" — **SENGAJA TIDAK dibedakan** apakah username-nya yang salah atau password-nya (kalau dibedakan, penyerang bisa "menebak" username yang valid satu per satu — prinsip keamanan dasar).

## Menampilkan Pesan Error

**Coba sekarang**, tambahkan blok ini TEPAT SETELAH `<p class="text-gray-500 ...">Login Admin</p>` dan ubah `<form>`:

```html
    <?php if ($error !== ""): ?>
      <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 rounded-lg p-3 mb-4 text-sm">
        <?php echo $error; ?>
      </div>
    <?php endif; ?>

    <form action="login.php" method="POST" class="flex flex-col gap-4">
```

## Menguji Coba

**Coba sekarang**:
1. Akses `admin/login.php`, coba login dengan username/password SALAH — pastikan muncul pesan error.
2. Login dengan username `admin` dan password `kopinusantara123` (dari Bagian 2) — pastikan berhasil masuk ke `admin/dashboard.php`.

## Terapkan ke Project Kamu

**Coba sekarang**, terapkan pola pemrosesan login yang SAMA di `admin/login.php` project UMKM kalian.

### 🧩 Cek Pemahaman

**1. Apa fungsi `password_verify()`?**
- a) Membalik hash menjadi password asli
- b) Meng-hash ulang password yang diketik dan membandingkan hasilnya dengan hash yang tersimpan, TANPA pernah membalik hash yang ada
- c) Menghapus password dari database
- d) Membuat password baru secara acak

**2. Kenapa pesan error login SENGAJA dibuat generik ("Username atau password salah"), bukan dibedakan ("Username tidak ditemukan" vs "Password salah")?**
- a) Supaya kode lebih pendek
- b) Untuk mencegah penyerang "menebak" satu per satu username mana yang VALID di sistem, berdasarkan pesan error yang berbeda
- c) Karena PHP tidak bisa membedakan keduanya
- d) Tidak ada alasan khusus

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `password_verify()` bekerja dengan meng-hash ULANG input yang diberikan memakai parameter yang sama (termasuk salt yang tersimpan dalam hash lama) lalu membandingkan hasilnya; ini memungkinkan verifikasi TANPA pernah perlu "membalik" hash aslinya.
2. **b)** — pesan error yang berbeda untuk "username salah" vs "password salah" akan membocorkan informasi berharga bagi penyerang (mereka bisa memastikan username mana yang benar-benar terdaftar); pesan generik menutup celah ini.

</details>

> 🎯 **Milestone 4:** Form login sekarang BENAR-BENAR memverifikasi kredensial dan menyimpan status login ke session — fondasi siap untuk melindungi halaman admin di Bagian 5.

---

## ➡️ Lanjut ke Bagian 5

Sekarang kita pakai session ini untuk MELINDUNGI seluruh halaman admin — inti dari Authentication minggu ini.

**[Lanjut ke Bagian 5: Melindungi SEMUA Halaman Admin →](view.html?file=materi/week-15/materi-5.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 15, Bagian 4/11</i></p>
