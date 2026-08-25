📍 **Bagian 6 dari 11** — Minggu 2: HTML5 Semantic Markup, Forms & Accessibility Basics
[← Bagian 5](view.html?file=materi/week-02/materi-5.md) | [Daftar Isi](view.html?file=materi/week-02/materi.md)

---

# LANGKAH 6 — TABLE SEMANTIK (25 menit)

## Aturan Paling Penting: Table Untuk DATA, Bukan Layout

Di era 2000-an, banyak website dibangun dengan `<table>` untuk mengatur **layout** halaman (kolom kiri-kanan, dst) karena CSS belum secanggih sekarang. Ini praktik yang **sudah lama ditinggalkan** — sekarang layout adalah urusan CSS (Flexbox/Grid, akan kita pelajari mulai minggu depan). `<table>` **hanya** dipakai untuk menampilkan **data tabular sungguhan**: data yang secara alami punya baris dan kolom yang saling berkaitan, seperti jadwal, daftar harga, atau perbandingan spesifikasi.

**Cara mudah tes:** kalau data kalian masuk akal dibacakan "kolom per kolom, baris per baris" (misal: "Senin, jam buka 08.00, jam tutup 21.00"), itu cocok jadi table. Kalau kalian cuma ingin "menyusun kotak-kotak berdampingan" tanpa hubungan data baris/kolom sungguhan, itu bukan table — itu layout, pakai `<div>`/`<section>` + CSS nanti.

## Struktur Table Lengkap dan Benar

```html
<table>
  <caption>Jam Buka Kedai Kopi Nusantara</caption>
  <thead>
    <tr>
      <th scope="col">Hari</th>
      <th scope="col">Jam Buka</th>
      <th scope="col">Jam Tutup</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">Senin - Jumat</th>
      <td>08.00</td>
      <td>21.00</td>
    </tr>
    <tr>
      <th scope="row">Sabtu - Minggu</th>
      <td>09.00</td>
      <td>22.00</td>
    </tr>
  </tbody>
</table>
```

**👁️ Hasil di Browser** (perhatikan bold otomatis pada `<th>` dan posisi caption di atas — itu bawaan browser tanpa CSS. Garis pemisah sel di preview ini sengaja ditambahkan atribut `border="1"` HANYA supaya strukturnya kelihatan jelas di sini — di kode asli kalian JANGAN pakai atribut `border`, karena tanpa CSS sama sekali tabel kalian akan tampil TANPA garis pemisah visual apapun, cuma teks berspasi. Garis rapi itu baru muncul mulai minggu depan pakai CSS):

<div style="border:2px dashed #94a3b8;border-radius:8px;padding:1rem;margin:1rem 0;background:#f8fafc;">
<table border="1" cellpadding="6" style="border-collapse:collapse;">
<caption>Jam Buka Kedai Kopi Nusantara</caption>
<thead>
<tr><th scope="col">Hari</th><th scope="col">Jam Buka</th><th scope="col">Jam Tutup</th></tr>
</thead>
<tbody>
<tr><th scope="row">Senin - Jumat</th><td>08.00</td><td>21.00</td></tr>
<tr><th scope="row">Sabtu - Minggu</th><td>09.00</td><td>22.00</td></tr>
</tbody>
</table>
</div>

| Elemen/Atribut | Fungsi |
|-----------------|--------|
| `<caption>` | Judul/deskripsi table — dibacakan pertama kali oleh screen reader sebelum masuk ke isi table |
| `<thead>` | Baris header (judul kolom) |
| `<tbody>` | Baris isi data |
| `<tfoot>` | Baris kaki (opsional, misal baris "Total") |
| `<tr>` | Table row — satu baris |
| `<th>` | Table header cell — sel judul (kolom ATAU baris) |
| `<td>` | Table data cell — sel data biasa |
| `scope="col"` | Menandai `<th>` ini judul untuk seluruh **kolom** di bawahnya |
| `scope="row"` | Menandai `<th>` ini judul untuk seluruh **baris** di sampingnya |

Kenapa `scope` penting? Tanpa itu, screen reader tidak tahu apakah sebuah `<th>` adalah judul kolom atau judul baris — pengguna yang menavigasi table sel demi sel tidak akan mendengar konteks yang benar ("kolom apa ini?" / "baris apa ini?").

⚠️ **Kesalahan umum:** memakai `<td>` untuk semua sel termasuk baris judul (harusnya `<th>`), atau melupakan `<caption>` sehingga screen reader/pengguna tidak tahu table ini tentang apa sebelum membaca isinya.

**Coba sekarang:** buka DevTools di halaman Wikipedia manapun yang punya table (misal infobox atau tabel perbandingan) — lihat bagaimana mereka pakai `<th scope="col">` dan `<caption>`.

## Latihan Cepat (Project Personal)

**Coba sekarang** di `blog-pribadi.html`, tambahkan table sederhana skill/kemampuan:
```html
<table>
  <caption>Skill yang Sedang Dipelajari</caption>
  <thead>
    <tr>
      <th scope="col">Skill</th>
      <th scope="col">Level</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">HTML</th>
      <td>Sedang belajar (Minggu 2)</td>
    </tr>
    <tr>
      <th scope="row">CSS</th>
      <td>Belum mulai</td>
    </tr>
  </tbody>
</table>
```

## Terapkan ke Project Kamu

**Coba sekarang** tambahkan table jam operasional di section baru pada `index.html` project UMKM kalian (sesuaikan datanya dengan usaha kalian — kalau bukan usaha dengan jam buka/tutup, ganti dengan data tabular relevan lain, misal daftar harga per ukuran/paket):
```html
<section>
  <h2>Jam Operasional</h2>
  <table>
    <caption>Jam Buka [Nama Usaha Kamu]</caption>
    <thead>
      <tr>
        <th scope="col">Hari</th>
        <th scope="col">Jam Buka</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <th scope="row">Senin - Jumat</th>
        <td>[jam]</td>
      </tr>
      <tr>
        <th scope="row">Sabtu - Minggu</th>
        <td>[jam]</td>
      </tr>
    </tbody>
  </table>
</section>
```

> 🎯 **Milestone 6:** Project UMKM kalian punya minimal 1 table data tabular sungguhan (bukan untuk layout), lengkap dengan `<caption>`, `<th scope="col">`, dan `<th scope="row">` yang benar.

---

### 🧩 Cek Pemahaman

**1. `<table>` sebaiknya dipakai untuk...**
- a) Mengatur layout 2 kolom halaman
- b) Menampilkan data tabular sungguhan (jadwal, daftar harga, dst)
- c) Membungkus semua konten halaman
- d) Menggantikan `<div>` di semua tempat

**2. Atribut `scope="row"` pada `<th>` menandakan...**
- a) `<th>` itu judul untuk seluruh kolom di bawahnya
- b) `<th>` itu judul untuk seluruh baris di sampingnya
- c) `<th>` itu caption tabel
- d) `<th>` itu data biasa, sama seperti `<td>`

<details>
<summary>Lihat Jawaban</summary>

1. **b)** — `<table>` hanya untuk data tabular sungguhan yang punya hubungan baris-kolom nyata. Layout adalah urusan CSS (Flexbox/Grid), bukan table.
2. **b)** — `scope="row"` menandai `<th>` sebagai judul untuk seluruh **baris** di sampingnya (`scope="col"` untuk kolom).

</details>

## ➡️ Lanjut ke Bagian 7

Ini bagian terpanjang dan terpenting minggu ini: form. Hampir semua interaksi pengguna di web (login, kontak, checkout) dimulai dari form yang ditulis dengan benar.

**[Lanjut ke Bagian 7: Form Dasar →](view.html?file=materi/week-02/materi-7.md)**

[← Kembali ke Bagian 5](view.html?file=materi/week-02/materi-5.md) | [Daftar Isi](view.html?file=materi/week-02/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 2, Bagian 6/11</i></p>
