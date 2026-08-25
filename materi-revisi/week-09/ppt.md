# PPT SLIDES: WEEK 09 - INTRODUCTION TO PHP

---

## SLIDE 1: COVER
# INTRODUCTION TO PHP
## Pertemuan 9: Memulai Server-Side Programming

---

## SLIDE 2: AGENDA
1. **Apa itu PHP?** — Server-side vs Client-side
2. **PHP Syntax** — Tag, Echo, Comment
3. **Variabel & Tipe Data**
4. **Operator** — Aritmatika, Perbandingan, String
5. **Kontrol Alur** — if-else, switch
6. **Loop** — for, foreach, while
7. **Embedded PHP** — PHP di dalam HTML

---

## SLIDE 3: APA ITU PHP?
**PHP = PHP: Hypertext Preprocessor** (rekursif!)

**Server-side:** Kode dijalankan di **server**, bukan di browser
- Browser → Request → Server → PHP → MySQL → HTML → Response → Browser

**Kenapa PHP?**
- Gratis, open source
- Mudah dipelajari (mirip C/Java)
- Terintegrasi sempurna dengan MySQL
- 78% website di dunia pakai PHP (WordPress, Facebook dulu)

---

## SLIDE 4: PHP SYNTAX DASAR
```php
<?php
// Komentar satu baris
echo "Hello World!";
$nama = "Budi";
echo "Nama: " . $nama; // Concatenation
?>
```

**PENTING:** File PHP harus diakses via localhost, bukan file://!

---

## SLIDE 5: VARIABEL & TIPE DATA
```php
<?php
$nama = "Budi";      // string
$umur = 20;           // integer
$ipk = 3.75;          // float
$aktif = true;        // boolean
$hobi = ["Coding"];   // array

echo gettype($nama);  // string
?>
```

**Aturan:** $ di awal, case-sensitive, camelCase

---

## SLIDE 6: CONTROL FLOW
```php
<?php
$nilai = 85;
if ($nilai >= 85) {
    echo "A (Cum Laude)";
} elseif ($nilai >= 75) {
    echo "B (Sangat Memuaskan)";
} else {
    echo "C (Perlu Perbaikan)";
}
?>
```

---

## SLIDE 7: LOOP
```php
<?php
// for
for ($i = 1; $i <= 5; $i++) {
    echo "Angka $i <br>";
}

// foreach
$prodi = ["TI", "TRPL", "Mesin"];
foreach ($prodi as $p) {
    echo "$p <br>";
}
?>
```

---

## SLIDE 8: EMBEDDED PHP DI HTML
```php
<!DOCTYPE html>
<html>
<body>
  <h1><?php echo "Halo, PHP!"; ?></h1>
  <p>Tanggal: <?= date("d/m/Y") ?></p>
</body>
</html>
```

Gunakan `<?= ... ?>` sebagai shortcut `<?php echo ... ?>`

---

## SLIDE 9: TUGAS
Buat halaman profil dinamis dengan:
- 5 variabel data diri PHP
- Tabel HTML dengan echo
- 1 if-else (IPK cum laude/tidak)
- 1 foreach loop (daftar keterampilan)
- Tailwind CSS
