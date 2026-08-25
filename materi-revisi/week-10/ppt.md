# PPT SLIDES: WEEK 10 - FORM PROCESSING & VALIDATION

---

## SLIDE 1: COVER
# FORM PROCESSING & VALIDATION
## Pertemuan 10: Menghubungkan HTML Form dengan PHP

---

## SLIDE 2: AGENDA
1. HTML Form Dasar — action, method, input
2. **GET vs POST** — Kapan pakai mana?
3. Memproses Form dengan PHP
4. **Server-Side Validation** — Jangan percaya input user!
5. Sticky Form — Menjaga input setelah submit
6. htmlspecialchars — Keamanan

---

## SLIDE 3: GET VS POST
| Aspek | GET | POST |
|-------|-----|------|
| Data di URL | ✅ Terlihat | ❌ Tersembunyi |
| Keamanan | Rendah | Sedang |
| Kapasitas | 2048 char | Tak terbatas |
| Cache | Bisa | Tidak |
| Kapan? | Search, Filter | Login, Form Data |

---

## SLIDE 4: FORM PROCESSING
```php
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    echo "Halo, $nama!";
}
?>
<form method="POST">
  <input type="text" name="nama">
  <button type="submit">Kirim</button>
</form>
```

---

## SLIDE 5: VALIDASI SERVER-SIDE
```php
<?php
$errors = [];
if (empty($_POST['nama'])) {
    $errors[] = "Nama wajib diisi";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email tidak valid";
}
?>
```

**WAJIB** dilakukan meskipun ada validasi HTML (JavaScript di browser bisa dimatikan!)

---

## SLIDE 6: KEAMANAN
```php
<?php
// htmlspecialchars mencegah XSS Attack
echo htmlspecialchars($nama);

// Prepared statement (PDO) mencegah SQL Injection
$stmt = $pdo->prepare("INSERT INTO ... VALUES (?)");
$stmt->execute([$nama]);
?>
```

---

## SLIDE 7: TUGAS
Buat form pendaftaran dengan:
- Sticky form
- Validasi server-side (min 4 aturan)
- Error messages
- htmlspecialchars
- Redirect ke halaman sukses
