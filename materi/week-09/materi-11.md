📍 **Bagian 11 dari 11** — Minggu 9: JavaScript Lanjutan: Komponen Interaktif & Integrasi Proyek
[← Bagian 10](view.html?file=materi/week-09/materi-10.md) | [Daftar Isi](view.html?file=materi/week-09/materi.md)

---

# PENUTUP MINGGU 9 (35 menit)

## Ringkasan

Minggu ini project kalian berubah dari "punya sedikit interaktivitas" (W07) jadi "benar-benar terasa seperti aplikasi modern":

1. **Recap & Rencana** — dari `confirm()` sederhana menuju komponen custom
2. **Modal Custom** — overlay, centering, tutup lewat X/klik-luar/Escape
3. **Tab Component** — `data-*` attribute, pola "reset semua lalu aktifkan satu"
4. **Accordion Eksklusif** — cuma satu terbuka, urutan cek kondisi penting
5. **Dropdown & Menu Mobile** — hamburger, `aria-expanded`, tutup otomatis
6. **Dark Mode Manual** — `darkMode: 'class'`, `documentElement`, batas localStorage
7. **Refactor JS** — function reusable, kode terorganisir dengan komentar
8. **Modal Galeri Produk** — modal "cerdas" yang mengisi ulang data
9. **Menyatukan Interaktivitas** — audit 10 halaman, `if (elemen)` untuk keamanan
10. **Debugging** — membaca pesan error, `try...catch`, `console.error`

## Diskusi Kelas

1. Komponen mana (modal/tab/accordion/menu mobile/dark mode) yang paling menantang dibangun? Kenapa?
2. Ceritakan SATU error Console yang berhasil kalian pecahkan minggu ini — bagaimana prosesnya?
3. Kenapa refactoring dianggap praktik penting, padahal "hasil akhirnya sama saja" dari sudut pandang pengguna?
4. Diskusikan trade-off dark mode manual (`class`) vs otomatis (`media`) — kapan masing-masing lebih cocok?
5. Refleksikan project kalian sekarang dibanding UTS minggu lalu — perubahan apa yang paling terasa?

## Kesalahan Umum Minggu Ini

1. **Lupa cek `event.target === modal`** — modal tertutup tidak sengaja saat isi kotak diklik
2. **Cek kondisi SETELAH mengubahnya** — pola "simpan dulu sebelum reset" terlewat
3. **`querySelectorAll` tidak di-scope** — beberapa grup accordion/tab saling memengaruhi
4. **Lupa `aria-expanded` diperbarui** — status accessibility jadi tidak akurat
5. **Elemen null di halaman yang tidak punya komponen itu** — lupa `if (elemen) { ... }`
6. **Refactoring berlebihan** — memaksakan function generik untuk kode yang cuma dipakai 1 kali
7. **Panik saat melihat error merah** — padahal pesannya biasanya sudah menjelaskan masalahnya

## Best Practice

1. Modal SELALU bisa ditutup 3 cara: tombol X, klik overlay, tombol Escape
2. Pola "reset semua, aktifkan satu" untuk komponen eksklusif (tab, accordion eksklusif)
3. `aria-expanded`, `aria-label` diperbarui SINKRON dengan status visual
4. Refactor kalau kode yang sama muncul 3 kali atau lebih, jangan berlebihan
5. SELALU `if (elemen) { ... }` saat satu file JS dipakai di banyak halaman
6. Baca pesan error PELAN sebelum panik — informasinya biasanya sudah cukup
7. Audit Console SEMUA halaman secara rutin, bukan cuma sekali di akhir

## Mini Challenge (Opsional, Bonus Poin Keaktifan)

Tambahkan SATU komponen interaktif kreatif tambahan (di luar yang diwajibkan) ke project kalian — misalnya slider testimoni otomatis, tombol "salin nomor telepon", atau counter jumlah produk yang di-highlight saat hover. Share ke grup kelas.

## Quiz

### Pilihan Ganda (10 soal)

1. Class Tailwind untuk membuat overlay modal menempel di seluruh layar adalah...
   a) `absolute inset-0` b) `fixed inset-0` c) `relative full` d) `static cover`

2. Atribut yang dipakai menyimpan data custom di elemen HTML adalah...
   a) `custom-*` b) `data-*` c) `attr-*` d) `meta-*`

3. Di JavaScript, `data-nama-produk` diakses lewat...
   a) `dataset.nama-produk` b) `dataset.namaProduk` c) `dataset["data-nama-produk"]` d) `getData("nama-produk")`

4. Pola "sembunyikan semua dulu, baru tampilkan satu" berguna untuk komponen...
   a) Nav statis b) Tab dan accordion eksklusif c) Footer d) Gambar

5. `aria-expanded` pada tombol hamburger berfungsi untuk...
   a) Mempercantik tampilan b) Memberitahu screen reader status terbuka/tertutup menu c) Mengubah warna tombol d) Validasi HTML

6. Mengubah `darkMode` Tailwind dari `'media'` ke `'class'` membuat dark mode...
   a) Selalu aktif otomatis b) Dikontrol lewat class `dark` di elemen html, tidak lagi otomatis ikut OS c) Berhenti berfungsi d) Ikut warna sistem operasi lebih akurat

7. Kenapa preferensi dark mode toggle tidak tersimpan setelah refresh minggu ini?
   a) Bug yang belum diperbaiki b) localStorage sengaja tidak dibahas, preferensi nanti disimpan lewat server c) Tailwind tidak mendukungnya d) Browser memblokir penyimpanan

8. Refactoring kode berarti...
   a) Menambah fitur baru b) Mengubah struktur kode tanpa mengubah hasil akhirnya c) Menghapus semua komentar d) Mengubah bahasa pemrograman

9. Pesan error "Cannot read properties of null" biasanya terjadi karena...
   a) Koneksi lambat b) querySelector mengembalikan null tapi tetap dimanipulasi c) CSS tidak dimuat d) JavaScript dinonaktifkan

10. `try...catch` berguna untuk...
    a) Mempercepat kode b) Menangkap error supaya sisa kode tetap berjalan c) Menghapus error otomatis d) Validasi form

**Kunci:** 1-b, 2-b, 3-b, 4-b, 5-b, 6-b, 7-b, 8-b, 9-b, 10-b

### Benar/Salah (5 soal)

1. Modal custom sebaiknya bisa ditutup lewat tombol X, klik overlay, DAN tombol Escape. **(Benar)**
2. `querySelectorAll` yang tidak di-scope ke container tertentu bisa membuat beberapa grup komponen saling memengaruhi. **(Benar)**
3. Refactoring mengubah PERILAKU akhir program yang dilihat pengguna. **(Salah)**
4. `if (elemen) { ... }` tidak diperlukan kalau file JS cuma dipakai di satu halaman saja yang pasti punya semua elemennya. **(Benar)**
5. Pesan error JavaScript sebaiknya diabaikan kalau halaman terlihat baik-baik saja secara visual. **(Salah)**

### Uraian Singkat (5 soal)

1. Jelaskan 3 cara modal custom sebaiknya bisa ditutup, dan kenapa ketiganya penting.
2. Jelaskan pola "reset semua, aktifkan satu" dan berikan contoh komponen yang memakainya.
3. Jelaskan kenapa `aria-expanded` harus diperbarui secara dinamis, bukan ditulis statis sekali di HTML.
4. Jelaskan kapan refactoring SEBAIKNYA dilakukan, dan kapan sebaiknya TIDAK dipaksakan.
5. Jelaskan strategi debugging sistematis saat menemukan error di Console.

**Kunci Jawaban Uraian:**
1. Tombol X (jelas dan eksplisit), klik area overlay (intuitif), tombol Escape (aksesibilitas keyboard) — ketiganya memberi pengguna berbagai cara menutup sesuai preferensi/kemampuan interaksi mereka.
2. Pola: nonaktifkan/sembunyikan SEMUA item dulu, baru aktifkan/tampilkan SATU yang dipilih — dipakai di tab component dan accordion eksklusif, mencegah lebih dari satu item aktif bersamaan tanpa perlu melacak state sebelumnya secara rumit.
3. Karena screen reader mengandalkan atribut ini untuk memberi tahu pengguna status TERKINI komponen; kalau tidak diperbarui, informasi yang disampaikan ke pengguna dengan gangguan penglihatan jadi salah/usang.
4. Sebaiknya dilakukan kalau kode yang sama/sangat mirip muncul 3 kali atau lebih; sebaiknya TIDAK dipaksakan untuk kode yang cuma dipakai sekali, karena bisa membuat kode malah lebih rumit dibaca tanpa manfaat nyata.
5. Baca pesan error pelan-pelan (jenis error, elemen yang bermasalah, baris kode) → klik lokasi error untuk lompat ke baris itu → tambahkan `console.log` di sekitar kode untuk cek nilai variabel → cek satu-satu kemungkinan penyebab (typo, elemen tidak ada, dst) → cari referensi (dokumentasi/Stack Overflow) kalau masih buntu.

## Tugas Mandiri

**Tugas:** Lengkapi interaktivitas dan integrasi project UMKM kalian sesuai checklist Bagian 9, lalu commit progresnya.

**Langkah:**
1. Pastikan semua komponen (modal, tab, accordion eksklusif, menu mobile, dark mode) berfungsi dan terintegrasi konsisten di 10 halaman.
2. Refactor kode JS yang berulang jadi function reusable.
3. Audit Console SEMUA halaman, pastikan bebas error.
4. Commit progres:
```bash
git add .
git commit -m "Minggu 9: JavaScript lanjutan - komponen interaktif dan integrasi proyek"
```

**Rubrik Penilaian (skala 0-100):**

| Kriteria | Bobot | Indikator |
|----------|-------|-----------|
| Modal, tab, accordion | 30% | Semua komponen berfungsi lengkap dengan pola yang benar |
| Menu mobile & dark mode | 25% | Berfungsi di semua halaman publik, accessible |
| Refactoring & kerapian kode | 20% | Function reusable dipakai tepat, kode terorganisir |
| Integrasi & bebas error | 15% | Semua 10 halaman konsisten, Console bersih |
| Debugging | 10% | Bukti pemahaman debugging lewat commit/refleksi |

## Progress Proyek Semester

- [x] W01-W07: Fondasi frontend lengkap (HTML, CSS, Tailwind, multi-halaman, admin, JS dasar)
- [x] W08: UTS
- [x] W09: JavaScript lanjutan — komponen interaktif & integrasi
- [ ] W10: JavaScript lanjutan — Array, Object, Render List, Fetch API

## Persiapan Pertemuan Berikutnya (Minggu 10)

Minggu depan kita masuk lebih dalam ke JavaScript — render list produk OTOMATIS dari data (bukan manual satu-satu di HTML lagi!), fitur search/filter, dan `fetch()` untuk mengambil data JSON dari internet. Sebelum datang minggu depan:
1. Pastikan project UMKM kalian sudah commit progres minggu ini
2. Review kembali konsep array dan object dari **W07 Bagian 2** — minggu depan keduanya akan dipakai INTENSIF
3. Tidak perlu install apapun tambahan

---

Selesai sudah Minggu 9. Sampai jumpa di Minggu 10 — saatnya data mengalir otomatis, bukan lagi ditulis manual satu-satu.

[← Kembali ke Bagian 10](view.html?file=materi/week-09/materi-10.md) | [Daftar Isi](view.html?file=materi/week-09/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 9, Bagian 11/11</i></p>
