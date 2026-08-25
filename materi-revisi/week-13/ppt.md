# PPT SLIDES: WEEK 13 - USER AUTHENTICATION

---

## SLIDE 1: COVER
# USER AUTHENTICATION
## Pertemuan 13: Login, Logout, & Session

---

## SLIDE 2: AGENDA
1. **Session** — State di aplikasi stateless
2. **Login Flow** — Form → Verify → Session
3. **Password Hashing** — password_hash & password_verify
4. **Logout** — session_destroy
5. **Protected Pages** — Cek session sebelum akses

---

## SLIDE 3: SESSION DI PHP
```php
<?php
session_start(); // WAJIB di baris pertama!
$_SESSION['user_id'] = 1;
$_SESSION['nama'] = "Budi";

echo "Halo, " . $_SESSION['nama'];
?>
```

Session disimpan di server, bukan di browser!
Hanya Session ID yang dikirim via cookie.

---

## SLIDE 4: LOGIN FLOW
```
1. User buka login.php → form
2. Submit → PHP verifikasi username & password
3. Jika cocok → buat session
4. Redirect ke dashboard
5. Jika salah → error message
```

## SLIDE 5: PASSWORD HASHING
```php
<?php
// Saat register: hash password
$hash = password_hash("rahasia123", PASSWORD_DEFAULT);

// Saat login: verifikasi
if (password_verify($input_password, $hash_dari_db)) {
    // Login berhasil!
}
?>
```

Jangan pernah simpan password plain text!

---

## SLIDE 6: PROTECTED PAGES
```php
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
```

Simpan di `auth.php` — require di halaman yang dilindungi.

---

## SLIDE 7: TUGAS
Integrasi autentikasi ke proyek:
- Tabel users + password hashing
- login.php + logout.php
- Halaman CRUD dilindungi
- Navbar dengan status login
