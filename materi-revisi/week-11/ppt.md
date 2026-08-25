# PPT SLIDES: WEEK 11 - DATABASE INTEGRATION

---

## SLIDE 1: COVER
# DATABASE INTEGRATION WITH MySQL
## Pertemuan 11: Menyimpan & Menampilkan Data

---

## SLIDE 2: AGENDA
1. **Database Relasional** — Konsep dasar
2. **SQL Dasar:** CREATE, INSERT, SELECT
3. **phpMyAdmin** — Membuat database & tabel
4. **PHP-MySQL Connection** — PDO
5. **Menampilkan Data** — $pdo->query + fetch()
6. **Tailwind + Database** — Tampilan modern

---

## SLIDE 3: KONSEP DATABASE
- **Database:** Kumpulan tabel (lemari arsip)
- **Tabel:** Struktur data (rak arsip)
- **Kolom/Field:** Atribut data (kategori map)
- **Baris/Record:** Satu entri data (satu map)

**Diagram:**
```
Database: db_politap
└── Tabel: mahasiswa
    ├── id (INT, PRIMARY KEY)
    ├── nim (VARCHAR, UNIQUE)
    ├── nama (VARCHAR)
    ├── email (VARCHAR)
    ├── prodi (VARCHAR)
    └── ipk (DECIMAL)
```

---

## SLIDE 4: SQL DASAR
```sql
CREATE DATABASE db_politap;

CREATE TABLE mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    ipk DECIMAL(3,2)
);

INSERT INTO mahasiswa (nim, nama, ipk)
VALUES ('32026001', 'Budi Santoso', 3.75);

SELECT * FROM mahasiswa WHERE prodi = 'TI';
```

---

## SLIDE 5: KONEKSI PHP-MYSQL (PDO)
```php
<?php
$pdo = new PDO("mysql:host=localhost;dbname=db_politap;charset=utf8mb4", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>
```
Simpan sebagai `config.php` — include di halaman lain!

---

## SLIDE 6: MENAMPILKAN DATA (PDO)
```php
<?php
require 'config.php';
$stmt = $pdo->query("SELECT * FROM mahasiswa");
while ($row = $stmt->fetch()) {
    echo htmlspecialchars($row['nama']) . " - " . $row['nim'] . "<br>";
}
?>
```

---

## SLIDE 7: TUGAS
Buat sistem: `daftar.php` (form) → `simpan.php` (INSERT) → `data.php` (tampil)
- Semua dengan Tailwind CSS
- Filter prodi
- Search nama
