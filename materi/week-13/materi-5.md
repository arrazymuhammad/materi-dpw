📍 **Bagian 5 dari 11** — Minggu 13: Connecting PHP to MySQL with PDO: Menampilkan Data Asli
[← Bagian 4](view.html?file=materi/week-13/materi-4.md) | [Daftar Isi](view.html?file=materi/week-13/materi.md)

---

# LANGKAH 5 — PREPARED STATEMENTS: KENAPA PENTING (35 menit)

## Masalahnya: Query yang Menyertakan Input Pengguna

Sejauh ini, query kita (`SELECT * FROM produk`) TIDAK melibatkan input dari luar — query-nya tetap SAMA setiap kali dijalankan. Tapi Bagian 6 nanti kita butuh query yang bergantung pada `$_GET['id']` (input dari URL, dikontrol PENGUNJUNG) — misalnya:

```php
// JANGAN DITIRU — kode ini BERBAHAYA, cuma untuk ilustrasi masalah
$id = $_GET['id'];
$hasil = $pdo->query("SELECT * FROM produk WHERE id = $id");
```

Terlihat masuk akal, tapi ini punya celah keamanan serius bernama **SQL Injection**.

## Ilustrasi Bahaya SQL Injection

Bayangkan pengunjung JAHIL mengakses URL:

```
detail-produk.php?id=1 OR 1=1
```

Kalau `$id` langsung "ditempel" ke string query TANPA perlindungan, query yang benar-benar dijalankan menjadi:

```sql
SELECT * FROM produk WHERE id = 1 OR 1=1
```

`1=1` SELALU benar untuk SEMUA baris — akibatnya, query ini akan mengembalikan SELURUH data tabel `produk`, bukan cuma 1 produk yang diminta! Ini contoh RINGAN — skenario lebih jahat bisa menyertakan perintah `DELETE`/`DROP TABLE` yang menghapus data secara permanen. **SQL Injection** adalah salah satu celah keamanan web PALING SERIUS dan PALING SERING terjadi di dunia nyata — dan penyebabnya SELALU sama: mencampur input pengguna LANGSUNG ke dalam string query.

## Solusi: Prepared Statements

**Prepared statement** memisahkan STRUKTUR query dari NILAI input — database menerima "kerangka" query dulu, BARU nilai-nilainya "diisikan" secara aman terpisah, bukan digabung jadi satu string mentah:

```php
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM produk WHERE id = ?");
$stmt->execute([$id]);
$produk = $stmt->fetch(PDO::FETCH_ASSOC);
```

Bedah baris demi baris:

- `$pdo->prepare("SELECT * FROM produk WHERE id = ?")` — mengirim STRUKTUR query dengan **placeholder** `?` (tanda tanya) menggantikan tempat nilai yang akan diisi nanti. Query ini disiapkan ("prepared") TANPA nilai sungguhan dulu.
- `$stmt->execute([$id])` — BARU sekarang nilai `$id` "diisikan" ke placeholder, lewat mekanisme yang AMAN — database TAHU BETUL bagian ini adalah NILAI, bukan bagian dari perintah SQL, apa pun isinya.
- `$stmt->fetch(PDO::FETCH_ASSOC)` — ambil SATU baris hasil (ingat Bagian 3: `fetch()` untuk 1 baris, `fetchAll()` untuk banyak baris).

Dengan prepared statement, mencoba `?id=1 OR 1=1` TIDAK akan berhasil "menipu" query — nilai itu akan diperlakukan SEBAGAI TEKS/NILAI `id` yang dicari (dan tidak akan ketemu, karena tidak ada `id` bernama "1 OR 1=1"), BUKAN sebagai bagian dari perintah SQL.

## Placeholder Bernama (`:nama`) — Alternatif yang Lebih Terbaca

Untuk query dengan LEBIH dari satu nilai, placeholder bernama lebih jelas dibanding urutan `?`:

```php
$stmt = $pdo->prepare("SELECT * FROM produk WHERE kategori = :kategori AND stok > :minimal");
$stmt->execute(["kategori" => "Kopi Susu", "minimal" => 0]);
$hasil = $stmt->fetchAll(PDO::FETCH_ASSOC);
```

## Aturan Wajib Semester Ini

> ⚠️ **Mulai sekarang, SETIAP query yang melibatkan input dari luar (`$_GET`, `$_POST`, `$_SESSION`, dll) WAJIB pakai prepared statement (`prepare()`+`execute()`).** Query TANPA input luar (seperti `SELECT * FROM produk` polos di Bagian 3-4) tetap boleh pakai `$pdo->query()` biasa — tapi begitu ada variabel dari input pengguna yang masuk ke query, WAJIB `prepare()`.

## Latihan Cepat (Project Personal)

**Coba sekarang** di project personal, tulis (di file test sementara) prepared statement untuk mencari SATU tulisan blog berdasarkan `id` dari `$_GET['id']`.

## Terapkan ke Project Kamu

**Coba sekarang**, pastikan kalian paham betul perbedaan `$pdo->query()` (aman untuk SQL tanpa input luar) vs `$pdo->prepare()`+`execute()` (WAJIB untuk SQL dengan input luar) — kita akan langsung mempraktikkannya di Bagian 6.

### 🧩 Cek Pemahaman

**1. Apa itu SQL Injection?**
- a) Fitur resmi MySQL untuk mempercepat query
- b) Celah keamanan di mana input pengguna yang dicampur langsung ke string query bisa mengubah PERINTAH SQL yang sebenarnya dijalankan
- c) Cara mengoptimalkan database
- d) Nama lain dari prepared statement

**2. Bagaimana prepared statement mencegah SQL Injection?**
- a) Dengan menghapus semua input pengguna
- b) Dengan memisahkan STRUKTUR query dari NILAI input — nilai selalu diperlakukan sebagai data, bukan bagian dari perintah SQL, apa pun isinya
- c) Dengan mengenkripsi seluruh database
- d) Dengan memblokir semua query yang punya `WHERE`

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — SQL Injection terjadi ketika input yang seharusnya cuma "nilai" (misal `id` dari URL) bisa "menyelundupkan" potongan perintah SQL tambahan karena digabung langsung ke string query tanpa perlindungan.
2. **b)** — dengan `prepare()`, struktur query "dikunci" terlebih dulu sebelum nilai diketahui; saat `execute()` dipanggil, nilai apa pun yang dimasukkan HANYA diperlakukan sebagai data mentah untuk placeholder, tidak bisa mengubah bentuk perintah SQL itu sendiri.

</details>

> 🎯 **Milestone 5:** Kalian paham APA itu SQL Injection dan KENAPA prepared statement adalah pertahanan wajibnya — siap menerapkannya ke fitur pencarian produk berdasarkan `id`.

---

## ➡️ Lanjut ke Bagian 6

Sekarang kita terapkan langsung: membuat `detail-produk.php` benar-benar dinamis berdasarkan `id` produk yang diklik, pakai prepared statement.

**[Lanjut ke Bagian 6: Detail Produk Dinamis lewat $_GET →](view.html?file=materi/week-13/materi-6.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 13, Bagian 5/11</i></p>
