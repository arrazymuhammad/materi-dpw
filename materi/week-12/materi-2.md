📍 **Bagian 2 dari 11** — Minggu 12: Mengenal Database & phpMyAdmin: Merancang Tabel Produk
[← Bagian 1](view.html?file=materi/week-12/materi.md) | [Daftar Isi](view.html?file=materi/week-12/materi.md)

---

# LANGKAH 2 — KENALAN PHPMYADMIN VIA LARAGON (25 menit)

## Menyalakan MySQL di Laragon

Ingat dari W01: Laragon menjalankan Apache (server web, sudah kalian pakai sejak minggu pertama) DAN MySQL (server database, BARU kita sentuh minggu ini) sekaligus lewat tombol **"Start All"**. Pastikan keduanya menyala — cek di jendela utama Laragon, indikator Apache dan MySQL harus berwarna hijau/aktif.

**Coba sekarang:** buka Laragon, klik **Start All** kalau belum menyala. Tunggu sampai kedua indikator server menunjukkan status aktif.

## Apa Itu phpMyAdmin

**phpMyAdmin** adalah aplikasi web (dibangun pakai PHP — kalian sudah bisa membaca kodenya kalau penasaran!) yang jadi **antarmuka grafis** untuk mengelola database MySQL. Tanpa phpMyAdmin, mengelola database harus lewat command line (`mysql -u root`, lalu ketik perintah SQL manual satu per satu) — phpMyAdmin membungkus semua itu jadi klik-klik tombol dan formulir, jauh lebih ramah untuk pemula.

Laragon sudah menyertakan phpMyAdmin secara otomatis — tidak perlu instalasi terpisah.

## Membuka phpMyAdmin

**Coba sekarang:** buka browser, akses:

```
http://localhost/phpmyadmin
```

Kalian akan melihat halaman login phpMyAdmin. Untuk instalasi Laragon default:
- **Username:** `root`
- **Password:** (kosongkan, langsung klik "Go"/"Kirim")

> ⚠️ Kredensial `root` tanpa password ini HANYA aman untuk **development lokal** di komputer sendiri — jangan pernah dipakai di server produksi sungguhan (topik keamanan server lebih dalam ada di luar cakupan DPW1).

## Tur Singkat Antarmuka phpMyAdmin

Setelah berhasil login, perhatikan area-area berikut:

| Area | Lokasi | Fungsi |
|---|---|---|
| Panel Server | Kolom kiri | Daftar SEMUA database yang ada di server MySQL kalian |
| Tab **Databases** | Menu atas | Membuat/menghapus database |
| Tab **SQL** | Muncul saat sudah masuk ke database/tabel tertentu | Tempat menulis query SQL manual |
| Tab **Structure** | Di dalam tabel | Melihat/mengubah daftar kolom dan tipe datanya |
| Tab **Browse** | Di dalam tabel | Melihat isi data (seperti membuka spreadsheet) |
| Tab **Insert** | Di dalam tabel | Formulir untuk menambah satu baris data baru |
| Tab **Export** | Di dalam database/tabel | Membuat file cadangan `.sql` |

**Coba sekarang:** klik-klik setiap tab di atas (tanpa mengubah apa pun dulu) sekadar untuk membiasakan mata dengan lokasinya — kalian akan bolak-balik ke tab-tab ini sepanjang minggu ini.

### 🧩 Cek Pemahaman

**1. Apa fungsi phpMyAdmin?**
- a) Server database itu sendiri
- b) Antarmuka grafis (GUI) berbasis web untuk mengelola database MySQL tanpa command line
- c) Bahasa pemrograman baru
- d) Pengganti Apache

**2. Kredensial default `root` tanpa password di Laragon aman dipakai di mana?**
- a) Server produksi (live di internet)
- b) Development lokal di komputer sendiri saja
- c) Di mana saja tanpa batasan
- d) Tidak aman sama sekali, bahkan lokal

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — phpMyAdmin BUKAN database itu sendiri (itu MySQL), melainkan aplikasi PERANTARA yang membungkus perintah SQL jadi tampilan klik-klik yang lebih mudah dipakai manusia.
2. **b)** — konfigurasi default tanpa password hanya masuk akal untuk komputer development pribadi yang tidak diakses siapa pun dari luar; di server publik ini adalah celah keamanan serius.

</details>

> 🎯 **Milestone 2:** phpMyAdmin sudah terbuka dan kalian sudah kenal lokasi tab-tab utamanya. Sekarang siap membuat database pertama.

---

## ➡️ Lanjut ke Bagian 3

Selanjutnya kita buat database baru untuk project kalian.

**[Lanjut ke Bagian 3: Membuat Database Baru →](view.html?file=materi/week-12/materi-3.md)**

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 12, Bagian 2/11</i></p>
