# PPT SLIDES: WEEK 12 - CRUD IMPLEMENTATION

---

## SLIDE 1: COVER
# CRUD IMPLEMENTATION
## Pertemuan 12: Create, Read, Update, Delete

---

## SLIDE 2: CRUD REVIEW
| Operasi | SQL | Halaman |
|---------|-----|---------|
| **Create** | INSERT INTO | tambah.php |
| **Read** | SELECT | data.php |
| **Update** | UPDATE | edit.php |
| **Delete** | DELETE | hapus.php |

---

## SLIDE 3: CREATE (INSERT)
- Form input → data dari $_POST
- INSERT INTO mahasiswa (nim, nama, ...) VALUES (?, ?, ...)
- Prepared statement untuk keamanan

## SLIDE 4: READ (SELECT)
- SELECT * FROM mahasiswa
- Tampilkan dengan while loop
- Tambah kolom "Aksi" (Edit/Hapus)

## SLIDE 5: UPDATE
- `edit.php?id=X` → SELECT data lama
- Form dengan value dari database
- UPDATE mahasiswa SET ... WHERE id=?

## SLIDE 6: DELETE
- `hapus.php?id=X` → DELETE FROM mahasiswa WHERE id=?
- Konfirmasi JavaScript: `onclick="return confirm('Yakin?')"`

---

## SLIDE 7: SQL INJECTION
Input jahat: `'; DROP TABLE mahasiswa; --`

**Solusi:** Prepared Statement (PDO)
```php
$stmt = $pdo->prepare("INSERT INTO ... VALUES (?)");
$stmt->execute([$nama]);
```

---

## SLIDE 8: TUGAS
CRUD lengkap tabel mahasiswa:
- tambah.php, data.php, edit.php, hapus.php
- Prepared statement
- Tailwind CSS
- Validasi server-side
- Tombol Edit/Hapus di tabel
