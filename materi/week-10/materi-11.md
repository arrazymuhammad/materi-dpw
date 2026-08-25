📍 **Bagian 11 dari 11** — Minggu 10: JavaScript Lanjutan: Array, Object, Render List, Search/Filter & Fetch API/JSON
[← Bagian 10](view.html?file=materi/week-10/materi-10.md) | [Daftar Isi](view.html?file=materi/week-10/materi.md)

---

# PENUTUP MINGGU 10 (35 menit)

## Ringkasan

Minggu ini menyelesaikan masalah lama DAN membuka jembatan ke blok PHP:

1. **Recap Array & Object** — persiapan menuju array of objects
2. **Array Method Lanjutan** — `map()`, `filter()`, `find()`, method chaining
3. **Data Produk sebagai Array of Objects** — struktur sesuai `PROJECT_BRIEF.md`, `console.table()`
4. **Render List Otomatis** — masalah "copy-paste manual" sejak W05 AKHIRNYA terpecahkan
5. **Fitur Search** — real-time, `.includes()`, `.toLowerCase()`
6. **Fitur Filter Kategori** — pakai ulang `renderProduk`
7. **Fitur Sort Harga** — `array.sort()`, spread operator `[...array]` untuk menghindari mutasi
8. **Fetch API & JSON** — `JSON.stringify/parse`, `.then().catch()`
9. **async/await** — cara modern menulis kode asynchronous
10. **Data dari File JSON** — `dataProduk` dipisah dari kode, `fetch()` lokal via Laragon

Katalog project UMKM kalian sekarang BENAR-BENAR terasa seperti aplikasi e-commerce — search, filter, sort, semua berfungsi, semua data dari SATU sumber JSON.

## Diskusi Kelas

1. Rasakan bedanya: bagaimana perasaan kalian saat MENGHAPUS semua HTML manual di Katalog dan menggantinya dengan render otomatis?
2. Kenapa `renderProduk` yang SAMA bisa dipakai untuk search, filter, DAN sort? Jelaskan dengan kata-kata sendiri.
3. Diskusikan: kenapa `sort()` yang "memutasi" array dianggap berbahaya kalau tidak hati-hati?
4. Apa hubungan konsep JSON/fetch minggu ini dengan yang akan kalian pelajari di W13 (PHP mengirim data ke browser)?
5. Refleksikan seluruh 10 minggu JavaScript (W07, W09, W10) — konsep mana yang PALING mengubah cara kalian berpikir tentang web development?

## Kesalahan Umum Minggu Ini

1. **Lupa `container.innerHTML = ""`** sebelum render ulang — produk menumpuk dobel
2. **`sort()` tanpa menyalin array dulu** — data asli ikut berubah urutannya permanen
3. **`.toLowerCase()` cuma di satu sisi** — search jadi tidak akurat
4. **`await` dipakai di luar function `async`** — syntax error
5. **Lupa `dataProduk` harus `let`, bukan `const`**, saat nanti diisi lewat fetch
6. **Fetch dites lewat `file:///`** — selalu gagal, harus lewat Laragon
7. **Lupa render dipanggil DI DALAM function async**, bukan setelah pemanggilannya (karena asynchronous)

## Best Practice

1. Pisahkan "logika mengolah data" (filter/search/sort) dari "logika menampilkan" (render) — satu function render, dipakai ulang
2. Selalu kosongkan container sebelum render ulang
3. Selalu salin array (`[...array]`) sebelum `sort()`
4. `.toLowerCase()` di KEDUA sisi perbandingan search
5. Selalu `try...catch` di sekitar `await fetch()`
6. Tampilkan pesan jelas untuk hasil kosong/error, jangan biarkan halaman "kosong tanpa penjelasan"
7. Data yang bisa berubah pisahkan ke file/sumber terpisah dari logika kode

## Mini Challenge (Opsional, Bonus Poin Keaktifan)

Tambahkan fitur "jumlah hasil ditemukan" (misalnya "Menampilkan 3 dari 8 produk") yang update otomatis setiap kali search/filter dipakai. Share ke grup kelas.

## Quiz

### Pilihan Ganda (10 soal)

1. Method array yang mengembalikan array baru dengan JUMLAH ITEM SAMA (tiap item diubah) adalah...
   a) `filter()` b) `map()` c) `find()` d) `sort()`

2. Method yang mengembalikan SATU object (bukan array) adalah...
   a) `map()` b) `filter()` c) `find()` d) `forEach()`

3. Kenapa `container.innerHTML = ""` penting sebelum render ulang?
   a) Mempercepat loading b) Mencegah item menumpuk dobel c) Wajib menurut HTML5 d) Mengubah warna

4. `.includes()` dipakai untuk...
   a) Mengecek apakah satu string mengandung teks tertentu b) Menghitung panjang array c) Mengurutkan data d) Menghapus item

5. Function `(a,b) => a.harga - b.harga` dalam `sort()` menghasilkan urutan...
   a) Termahal dulu b) Termurah dulu c) Acak d) Alfabetis

6. `[...dataProduk]` (spread operator) dipakai untuk...
   a) Menghapus array b) Menyalin array supaya data asli tidak ikut berubah saat sort() c) Menggabungkan dua array d) Mengurutkan otomatis

7. JSON berbeda dari object JavaScript karena...
   a) Tidak ada bedanya b) JSON format teks universal, nama property wajib tanda kutip ganda c) JSON cuma untuk angka d) Object JS tidak bisa jadi JSON

8. `await` cuma boleh dipakai di dalam function yang ditandai...
   a) `function` biasa b) `async` c) `const` d) `let`

9. `fetch()` untuk file lokal TIDAK berfungsi lewat...
   a) `http://localhost/` b) `file:///` c) Laragon d) Semua cara di atas berfungsi

10. Alasan `dataProduk` dideklarasikan `let` (bukan `const`) di Bagian 10 adalah...
    a) Kebiasaan saja b) Nilainya akan DIISI NANTI setelah fetch selesai (asynchronous), bukan langsung saat dideklarasikan c) const tidak didukung d) Tidak ada alasan khusus

**Kunci:** 1-b, 2-c, 3-b, 4-a, 5-b, 6-b, 7-b, 8-b, 9-b, 10-b

### Benar/Salah (5 soal)

1. `map()` dan `filter()` selalu menghasilkan JUMLAH item yang SAMA. **(Salah)**
2. Function render yang baik sebaiknya bisa menerima array APAPUN sebagai parameter, bukan cuma satu data tetap. **(Benar)**
3. `sort()` mengembalikan array baru TANPA mengubah array aslinya. **(Salah)**
4. `async/await` dan `.then()` menghasilkan hasil AKHIR yang sama, cuma beda cara penulisan. **(Benar)**
5. File JSON boleh berisi komentar seperti file JavaScript biasa. **(Salah)**

### Uraian Singkat (5 soal)

1. Jelaskan perbedaan `map()`, `filter()`, dan `find()` beserta kapan masing-masing dipakai.
2. Jelaskan kenapa memisahkan "logika render" dari "logika mengolah data" (search/filter/sort) dianggap praktik yang baik.
3. Jelaskan kenapa `sort()` butuh disalin dulu arraynya (`[...array]`) sebelum dipakai.
4. Jelaskan alur `async/await` + `try/catch` untuk mengambil data dengan `fetch()`.
5. Jelaskan kenapa memisahkan data ke file JSON terpisah (Bagian 10) dianggap langkah menuju arsitektur data yang lebih matang.

**Kunci Jawaban Uraian:**
1. `map()`: ubah SETIAP item, jumlah tetap sama. `filter()`: saring item yang memenuhi syarat, jumlah bisa berkurang. `find()`: cari SATU item spesifik, hasil tunggal (bukan array).
2. Karena satu function render bisa dipakai ULANG untuk berbagai kondisi data (semua produk, hasil search, hasil filter, hasil sort) tanpa perlu menulis ulang logika tampilan berkali-kali — mengurangi duplikasi dan risiko bug tidak sinkron.
3. Karena `sort()` MEMUTASI (mengubah langsung) array yang dipanggilnya; tanpa menyalin dulu, data ASLI (`dataProduk`) akan ikut berubah urutannya secara permanen, memengaruhi operasi lain (search/filter) yang memakai data itu setelahnya.
4. Deklarasikan function dengan `async`, di dalamnya pakai `await fetch(url)` untuk menunggu response, lalu `await response.json()` untuk mem-parse hasilnya jadi object JS — bungkus semuanya dalam `try` block, tangkap error (misal koneksi gagal) di `catch` block.
5. Karena ini memisahkan KODE (logika program) dari DATA (isi yang bisa berubah) — pola yang sama akan dipakai lagi nanti saat data datang dari DATABASE (bukan file JSON statis), fetch/render logic-nya tetap serupa, cuma sumber datanya yang berganti.

## Tugas Mandiri

**Tugas:** Selesaikan katalog dinamis project UMKM kalian sesuai checklist Bagian 10, lalu commit progresnya.

**Langkah:**
1. Pastikan `dataProduk` sudah dipindah ke `assets/data/produk.json`, di-fetch dan dirender otomatis.
2. Fitur search, filter kategori, dan sort harga SEMUANYA berfungsi.
3. Test SEMUA fitur bersama-sama (search lalu filter lalu sort, satu-satu) — pastikan tidak ada error Console.
4. Commit progres:
```bash
git add .
git commit -m "Minggu 10: JavaScript lanjutan - render dinamis, search/filter/sort, Fetch API"
```

**Rubrik Penilaian (skala 0-100):**

| Kriteria | Bobot | Indikator |
|----------|-------|-----------|
| Render otomatis | 25% | Katalog di-render dari data, tidak ada HTML produk manual lagi |
| Search & Filter | 25% | Berfungsi real-time, pesan "tidak ditemukan" ada |
| Sort | 15% | Berfungsi, data asli tidak ikut termutasi |
| Fetch & JSON | 25% | Data dari file JSON terpisah, `async/await` dengan `try/catch` |
| Kerapian kode | 10% | Function reusable, bebas error Console |

## Progress Proyek Semester

- [x] W01-W09: Fondasi frontend + JavaScript lengkap
- [x] W10: JavaScript lanjutan — render dinamis, search/filter/sort, Fetch API
- [ ] W11: PHP Dasar & Templating

## Persiapan Pertemuan Berikutnya (Minggu 11)

Minggu depan adalah AWAL BLOK PHP — bahasa server-side pertama kalian. Kita akan mengubah halaman `.html` jadi `.php`, dan mulai `include`/`require` untuk menghilangkan duplikasi nav/footer (ingat keluhan sejak W02 Bagian 10!). Sebelum datang minggu depan:
1. Pastikan project UMKM kalian sudah commit progres minggu ini
2. Pastikan Laragon berjalan lancar (Apache + PHP) — kita akan sangat bergantung padanya mulai sekarang
3. Review kembali `PROJECT_BRIEF.md` — skema data yang sudah dirancang sejak W01 akan BENAR-BENAR dipakai mulai sekarang

---

Selesai sudah Minggu 10 — dan selesai juga seluruh blok JavaScript murni semester ini. Sampai jumpa di Minggu 11, saatnya PHP mulai berperan.

[← Kembali ke Bagian 10](view.html?file=materi/week-10/materi-10.md) | [Daftar Isi](view.html?file=materi/week-10/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 10, Bagian 11/11</i></p>
