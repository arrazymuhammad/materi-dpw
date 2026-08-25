📍 **Bagian 11 dari 11** — Minggu 7: JavaScript Fundamentals, DOM Manipulation & Komponen Interaktif Dasar
[← Bagian 10](view.html?file=materi/week-07/materi-10.md) | [Daftar Isi](view.html?file=materi/week-07/materi.md)

---

# PENUTUP MINGGU 7 (40 menit)

## Ringkasan

Minggu paling padat sejauh ini — dari nol sampai komponen interaktif sungguhan:

1. **Kenalan JavaScript** — external script, posisi sebelum `</body>`, `console.log`
2. **Variabel & Tipe Data** — `let`/`const`, string/number/boolean/array/object, template literal
3. **Operator** — aritmatika, `===` vs `==`, logika `&&`/`||`/`!`
4. **Kondisi** — `if/else if/else`, ternary
5. **Perulangan** — `for`, `forEach`, `while`
6. **Function** — parameter, `return`, arrow function
7. **DOM Selection** — `querySelector`/`querySelectorAll`, sintaks sama dengan CSS
8. **DOM Manipulation** — `textContent` vs `innerHTML` (keamanan!), `classList`, `createElement`
9. **Event Listener** — `addEventListener`, `preventDefault()`
10. **Komponen Interaktif** — modal konfirmasi (`confirm()`), accordion FAQ

Project UMKM kalian sekarang punya file `assets/js/main.js` yang benar-benar membuat halaman merespons interaksi — tombol Hapus punya konfirmasi sungguhan, FAQ bisa dibuka-tutup.

## Diskusi Kelas

1. Konsep JavaScript mana yang paling sulit dipahami minggu ini? Kenapa?
2. Coba jelaskan ke teman: kenapa `===` lebih aman dibanding `==`?
3. Ceritakan momen "aha!" kalian saat modal konfirmasi Hapus atau accordion pertama kali BERFUNGSI di project kalian sendiri.
4. Refleksikan 7 minggu perjalanan (HTML→CSS→Tailwind→Multi-halaman→Admin→JS) — bagaimana tiap minggu membangun di atas minggu sebelumnya?
5. Minggu depan UTS. Fitur apa dari project kalian yang paling ingin kalian tunjukkan/demokan?

## Kesalahan Umum Minggu Ini

1. **Memakai `==` alih-alih `===`** — kebiasaan yang harus dipatahkan sejak awal
2. **Lupa array index mulai dari 0**
3. **`addEventListener` dengan tanda kurung salah tempat** (`namaFunction()` alih-alih `namaFunction`)
4. **`innerHTML` dipakai sembarangan** tanpa mempertimbangkan risiko keamanan
5. **Infinite loop** karena lupa increment
6. **`<script>` diletakkan di `<head>`** menyebabkan error "elemen tidak ditemukan" (null)
7. **Lupa `event.preventDefault()`** pada form, sehingga halaman tetap reload walau sudah ada JavaScript

## Best Practice

1. Selalu `console.log` untuk memverifikasi kode berjalan sesuai harapan sebelum lanjut
2. Default ke `const`, ganti `let` HANYA kalau memang butuh mengubah nilai
3. SELALU pakai `===`/`!==`, jangan pernah `==`/`!=`
4. Simpan hasil `querySelector` ke variabel sebelum dipakai berkali-kali
5. Default ke `textContent`, pakai `innerHTML` hanya kalau yakin kontennya aman
6. Pakai `classList` untuk mengubah tampilan, biarkan CSS yang mendefinisikan bagaimana tampilannya
7. Selalu `event.preventDefault()` di listener `submit` kalau belum ada backend memprosesnya

## Mini Challenge (Opsional, Bonus Poin Keaktifan)

Tambahkan SATU fitur interaktif kreatif ke project kalian di luar yang diwajibkan (misalnya: tombol "kembali ke atas" yang muncul saat scroll, penghitung karakter di textarea pesan, atau highlight produk saat di-hover pakai JS bukan CSS). Share ke grup kelas.

## Quiz

### Pilihan Ganda (10 soal)

1. Kata kunci deklarasi variabel yang nilainya TIDAK BOLEH diubah adalah...
   a) `let` b) `const` c) `var` d) `static`

2. `console.log(5 === "5")` menghasilkan...
   a) true b) false c) 5 d) "5"

3. Item pertama array `let a = ["x","y","z"]` diakses dengan...
   a) `a[1]` b) `a[0]` c) `a.first` d) `a["x"]`

4. Function yang mengembalikan nilai memakai kata kunci...
   a) `output` b) `return` c) `give` d) `send`

5. Sintaks di dalam `document.querySelector()` mirip dengan...
   a) SQL query b) CSS selector c) JSON format d) HTML tag

6. Cara AMAN mengubah teks elemen (menghindari risiko XSS) adalah...
   a) `innerHTML` b) `textContent` c) `outerHTML` d) `innerText` saja cukup tanpa pertimbangan lain

7. `classList.toggle("aktif")` akan...
   a) Selalu menambah class b) Menambah kalau belum ada, menghapus kalau sudah ada c) Selalu menghapus class d) Mengganti nama class

8. `event.preventDefault()` pada listener submit form berfungsi untuk...
   a) Menghapus form b) Mencegah reload halaman default saat form disubmit c) Memvalidasi form d) Mengirim data ke server

9. Fungsi bawaan browser untuk menampilkan dialog konfirmasi Ya/Batal adalah...
   a) `alert()` b) `confirm()` c) `prompt()` d) `verify()`

10. `nextElementSibling` mengambil elemen...
    a) Induk b) Tepat setelahnya di HTML c) Semua anak d) Pertama di halaman

**Kunci:** 1-b, 2-b, 3-b, 4-b, 5-b, 6-b, 7-b, 8-b, 9-b, 10-b

### Benar/Salah (5 soal)

1. `let` dan `const` boleh dipakai bergantian tanpa beda fungsional. **(Salah)**
2. `===` membandingkan nilai DAN tipe data. **(Benar)**
3. `addEventListener` butuh tanda kurung `()` setelah nama function yang dilewatkan. **(Salah)**
4. `forEach` bisa dipakai untuk mengulang setiap item array. **(Benar)**
5. `<script>` sebaiknya diletakkan di `<head>` supaya dijalankan lebih dulu. **(Salah)**

### Uraian Singkat (5 soal)

1. Jelaskan perbedaan `let` dan `const`, kapan masing-masing dipakai.
2. Jelaskan kenapa `===` lebih aman dibanding `==` dengan contoh konkret.
3. Jelaskan alur lengkap membuat komponen interaktif: dari memilih elemen sampai elemen itu merespons klik pengguna.
4. Jelaskan risiko keamanan `innerHTML` dan kapan `textContent` sebaiknya dipakai.
5. Jelaskan kenapa tombol Hapus di W06 baru benar-benar "berfungsi" (walau masih pakai `confirm()` sederhana) di W07, bukan sebelumnya.

**Kunci Jawaban Uraian:**
1. `let` untuk variabel yang nilainya akan berubah, `const` untuk variabel yang nilainya tetap — default ke `const`, ganti `let` cuma kalau memang perlu.
2. `==` melakukan konversi tipe otomatis (`5 == "5"` → true, padahal beda tipe), yang bisa menghasilkan bug tak terduga; `===` membandingkan nilai DAN tipe sekaligus, hasilnya lebih dapat diprediksi.
3. Pilih elemen dengan `querySelector`/`querySelectorAll` → daftarkan `addEventListener` dengan event yang sesuai (misal `click`) → di dalam function listener, lakukan DOM manipulation (`classList.toggle`, `textContent`, dst) untuk mengubah tampilan sebagai respons.
4. `innerHTML` menjalankan HTML apapun yang dimasukkan, berbahaya kalau kontennya berasal dari input pengguna yang tidak difilter (celah XSS); `textContent` memperlakukan semua input sebagai teks polos, aman dipakai sebagai default.
5. Karena sebelum W07, project belum punya JavaScript sama sekali — tombol Hapus di W06 murni tampilan HTML (`<a href="#">`) tanpa logika apapun; W07 menambahkan `addEventListener` + `confirm()` yang membuatnya benar-benar merespons klik pengguna, walau logika penghapusan data sungguhan masih menunggu W14.

## Tugas Mandiri

**Tugas:** Lengkapi interaktivitas JavaScript project UMKM kalian sesuai Bagian 10, lalu commit progresnya — ini tugas TERAKHIR sebelum UTS.

**Langkah:**
1. Pastikan `assets/js/main.js` terhubung ke semua halaman (publik + admin, dengan path yang benar).
2. Modal konfirmasi Hapus berfungsi di `admin/produk.html`.
3. Minimal 3 accordion FAQ berfungsi di halaman publik.
4. Review MENYELURUH seluruh 10 halaman project kalian — pastikan semua rapi untuk didemokan di UTS minggu depan.
5. Commit progres:
```bash
git add .
git commit -m "Minggu 7: JavaScript fundamentals, DOM manipulation, komponen interaktif"
```

**Rubrik Penilaian (skala 0-100):**

| Kriteria | Bobot | Indikator |
|----------|-------|-----------|
| Fondasi JS | 20% | Variabel, kondisi, loop, function ditulis benar dan dipakai bermakna |
| DOM Selection & Manipulation | 25% | `querySelector` dipakai tepat, `textContent`/`classList` dipakai aman dan sesuai konteks |
| Event Listener | 20% | `addEventListener` berfungsi, `preventDefault()` dipakai tepat pada form |
| Komponen Interaktif | 25% | Modal konfirmasi dan accordion benar-benar berfungsi |
| Kerapian & persiapan UTS | 10% | Seluruh 10 halaman project rapi dan siap didemokan |

## Progress Proyek Semester

- [x] W01: Folder proyek, git init, tema UMKM
- [x] W02: Beranda + Katalog (semantik, form, aksesibilitas)
- [x] W03: Styling CSS penuh (warna, typography, CSS Variables)
- [x] W04: Responsive layout + styling lengkap dengan Tailwind
- [x] W05: Website multi-halaman lengkap (5 halaman + pola desain)
- [x] W06: Antarmuka halaman admin/manage (5 halaman admin)
- [x] W07: JavaScript fundamentals + komponen interaktif (modal, accordion)
- [ ] W08: UTS — Interactive Responsive Frontend

## Persiapan UTS (Minggu 8)

Minggu depan adalah **UTS** — live coding + demo project kalian di depan kelas, kriteria wajib: website statis+responsif+interaktif (termasuk halaman admin sebagai tampilan). Sebelum UTS:
1. Pastikan project UMKM kalian sudah commit progres SEMUA minggu (W01-W07)
2. Latihan mendemokan project kalian sendiri — buka semua 10 halaman, tunjukkan responsivitas (Device Toolbar), tunjukkan interaktivitas (accordion, konfirmasi hapus)
3. Siapkan penjelasan singkat untuk SETIAP keputusan desain (kenapa pilih warna ini, kenapa struktur halaman begini) — dosen bisa bertanya kenapa, bukan cuma apa
4. Review rubrik penilaian UTS yang akan dibagikan terpisah oleh dosen

---

Selesai sudah Minggu 7 — dan selesai juga seluruh blok pra-UTS. Sampai jumpa di UTS minggu depan — saatnya menunjukkan semua yang sudah dibangun 7 minggu terakhir.

[← Kembali ke Bagian 10](view.html?file=materi/week-07/materi-10.md) | [Daftar Isi](view.html?file=materi/week-07/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 7, Bagian 11/11</i></p>
