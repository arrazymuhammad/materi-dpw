# PPT SLIDES: WEEK 14 - AUTHORIZATION & USER ROLES

---

## SLIDE 1: COVER
# AUTHORIZATION & USER ROLES
## Pertemuan 14: Role-Based Access Control

---

## SLIDE 2: AGENDA
1. **RBAC (Role-Based Access Control)** — Konsep
2. **Role di Session** — Cek role user
3. **Admin vs User Dashboard** — Berbeda tampilan
4. **Halaman Terproteksi Berdasarkan Role**
5. **Tombol dinamis** — Tampilkan berdasarkan role

---

## SLIDE 3: ROLE-BASED ACCESS
| Role | Akses |
|------|-------|
| admin | CRUD semua data, manajemen user |
| user/dosen | Lihat profil, edit data sendiri |
| guest | Hanya lihat halaman publik |

---

## SLIDE 4: IMPLEMENTASI
```php
<?php
// auth.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); exit();
}
function isAdmin() {
    return $_SESSION['role'] == 'admin';
}
?>
```

---

## SLIDE 5: DASHBOARD BERBEDA
```php
<?php
// Redirect berdasarkan role
if ($_SESSION['role'] == 'admin') {
    header("Location: admin/dashboard.php");
} else {
    header("Location: user/dashboard.php");
}
?>
```

---

## SLIDE 6: TOMBOL DINAMIS
```php
<?php if (isAdmin()): ?>
    <a href="hapus.php?id=<?= $row['id'] ?>"
       onclick="return confirm('Yakin?')"
       class="bg-red-500 text-white px-2 py-1 rounded text-xs">
       Hapus
    </a>
<?php endif; ?>
```

---

## SLIDE 7: TUGAS
RBAC di proyek:
- 2+ role berbeda
- Admin bisa CRUD
- User hanya lihat profil
- Tombol Hapus hanya untuk admin
- Dashboard berbeda per role
