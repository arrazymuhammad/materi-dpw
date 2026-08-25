📍 **Bagian 11 dari 11** — Minggu 15: Authentication Dasar: Login & Proteksi Halaman Admin + Final Testing
[← Bagian 10](view.html?file=materi/week-15/materi-10.md) | [Daftar Isi](view.html?file=materi/week-15/materi.md)

---

# PENUTUP MINGGU 15 (35 menit)

## Ringkasan

Minggu materi TERAKHIR semester ini — celah keamanan dari penutup W14 akhirnya tertutup:

1. **Tabel `admin` & Password Hashing** — `password_hash()` fungsi satu arah, `PASSWORD_DEFAULT`, kolom `VARCHAR(255)`
2. **Session PHP** — `session_start()` WAJIB di baris paling atas, `$_SESSION` bertahan antar halaman
3. **Memproses Login** — `password_verify()`, pesan error generik (tidak membocorkan username valid)
4. **Proteksi Halaman Admin** — `admin/includes/proteksi.php` dipasang di SEMUA halaman admin KECUALI login
5. **Logout** — `session_destroy()`, pola action handler murni
6. **Info Admin di Sidebar** — `$_SESSION['admin_username']` tanpa perlu `session_start()` ulang
7. **QA Manual** — testing responsif, cross-browser, dark mode, aksesibilitas
8. **Audit Keamanan Menyeluruh** — rekap SQL Injection, validasi, hashing, proteksi, `exit;`, file sementara

## Diskusi Kelas

1. Bandingkan perasaan kalian melihat `admin/login.php` yang dulu (W06) cuma tampilan — sekarang benar-benar menjaga seluruh sistem admin.
2. Diskusikan: kenapa `password_verify()` yang "tidak bisa membalik hash" justru merupakan FITUR keamanan, bukan keterbatasan yang merepotkan?
3. Refleksikan audit keamanan Bagian 9 — celah/kesalahan APA (kalau ada) yang kalian temukan di project SENDIRI saat mengauditnya kembali?
4. Diskusikan perjalanan 15 minggu: bagian MANA dari project yang paling terasa "titik balik" bagi pemahaman kalian tentang web development secara keseluruhan?

## Kesalahan Umum Minggu Ini

1. **`session_start()` dipanggil SETELAH ada output** (bahkan whitespace) — error "headers already sent"
2. **Memasang `proteksi.php` di `login.php` sendiri** — menciptakan redirect loop tak berujung
3. **Lupa menghapus `buat-admin.php`** setelah dipakai — celah keamanan besar dibiarkan terbuka
4. **Membandingkan password dengan `==`** alih-alih `password_verify()` — TIDAK PERNAH boleh dilakukan, hash tidak bisa dibandingkan langsung
5. **Pesan error login dibedakan** ("username tidak ada" vs "password salah") — membocorkan informasi ke penyerang
6. **Lupa `exit;`** setelah redirect di `proteksi.php`/`logout.php`

## Best Practice

1. SELALU `password_hash()`/`password_verify()`, TIDAK PERNAH simpan atau bandingkan password sebagai teks polos
2. SELALU `session_start()` di baris PALING ATAS file yang memakai session
3. Satu file proteksi terpusat (`proteksi.php`), dipasang konsisten di semua halaman yang perlu dilindungi
4. Pesan error keamanan (login) SELALU generik, tidak membocorkan informasi detail
5. Hapus SEMUA file sementara/development sebelum project dianggap selesai
6. QA menyeluruh (bukan cuma per-fitur) sebelum project dianggap "siap"

## Mini Challenge (Opsional, Bonus Poin Keaktifan)

Tambahkan fitur "batas percobaan login sederhana": simpan `$_SESSION['percobaan_gagal']` (mulai dari 0), tambahkan 1 setiap kali login GAGAL, tampilkan peringatan setelah 3 kali gagal berturut-turut ("Terlalu banyak percobaan, coba lagi nanti") — reset ke 0 setiap kali login BERHASIL. (Ini versi SANGAT sederhana dari rate limiting sungguhan, sekadar pengenalan konsep — bukan implementasi production-grade.)

## Quiz

### Pilihan Ganda (10 soal)

1. Fungsi PHP untuk mengubah password jadi hash aman adalah...
   a) `md5()` b) `password_hash()` c) `encrypt()` d) `base64_encode()`

2. Fungsi untuk memverifikasi password yang diketik terhadap hash tersimpan adalah...
   a) `password_check()` b) `password_verify()` c) `password_compare()` d) `hash_verify()`

3. `session_start()` harus dipanggil...
   a) Di baris manapun, tidak masalah b) Di baris paling atas, sebelum output apa pun c) Hanya di halaman login d) Setelah HTML selesai

4. Superglobal untuk menyimpan data yang bertahan antar halaman adalah...
   a) `$_POST` b) `$_SESSION` c) `$_COOKIE_DATA` d) `$_PERSIST`

5. Fungsi untuk menghancurkan seluruh data session adalah...
   a) `session_end()` b) `session_destroy()` c) `session_clear()` d) `unset($_SESSION)` saja sudah cukup

6. Kenapa `admin/includes/proteksi.php` TIDAK boleh dipasang di `login.php`?
   a) Akan menyebabkan redirect loop tak berujung b) Tidak masalah, boleh dipasang c) `login.php` otomatis kebal proteksi d) Proteksi hanya untuk dashboard

7. Kenapa pesan error login dibuat generik ("username atau password salah")?
   a) Supaya kode lebih pendek b) Mencegah membocorkan informasi username mana yang valid ke penyerang c) PHP mengharuskan demikian d) Tidak ada alasan khusus

8. File seperti `buat-admin.php` yang dipakai sekali untuk membuat akun pertama harus...
   a) Dibiarkan aktif untuk jaga-jaga b) Dihapus setelah dipakai, karena jadi celah keamanan kalau dibiarkan c) Dipindah ke folder admin d) Diproteksi dengan password terpisah

9. Testing yang dilakukan terhadap keseluruhan sistem (bukan per-fitur) sebelum dianggap selesai disebut...
   a) Unit testing b) QA menyeluruh/end-to-end c) Debugging d) Refactoring

10. Kolom `password` di tabel `admin` diberi panjang `VARCHAR(255)` karena...
    a) Supaya terlihat lebih aman b) Hasil hash password adalah string panjang, 255 memberi ruang aman untuk berbagai algoritma c) MySQL mengharuskan panjang itu d) Angka acak tanpa alasan

**Kunci:** 1-b, 2-b, 3-b, 4-b, 5-b, 6-a, 7-b, 8-b, 9-b, 10-b

### Benar/Salah (5 soal)

1. `password_hash()` dengan password yang sama akan selalu menghasilkan hash yang identik. **(Salah)**
2. Session memungkinkan server "mengingat" pengunjung yang sama antar request yang berbeda. **(Benar)**
3. `admin/logout.php` perlu memuat header dan footer template seperti halaman admin lainnya. **(Salah)**
4. SQL Injection tetap menjadi ancaman relevan bahkan untuk query login (`SELECT * FROM admin WHERE username = ?`). **(Benar)**
5. Setelah proteksi login dipasang, seluruh fitur CRUD dari W14 perlu ditulis ulang dari awal. **(Salah)**

### Uraian Singkat (5 soal)

1. Jelaskan alur lengkap Authentication minggu ini: dari password disimpan sampai halaman admin terlindungi.
2. Jelaskan kenapa `password_hash()`/`password_verify()` jauh lebih aman dibanding menyimpan/membandingkan password sebagai teks polos.
3. Jelaskan bagaimana `admin/includes/proteksi.php` bisa melindungi SEMUA halaman admin hanya dengan SATU baris `require_once` di tiap file.
4. Jelaskan kenapa pesan error login harus generik, sertakan skenario konkret bagaimana pesan yang terlalu spesifik bisa dieksploitasi.
5. Jelaskan kenapa testing menyeluruh (QA manual) di akhir semester tetap penting walau setiap fitur sudah diuji satu per satu saat dibangun.

**Kunci Jawaban Uraian:**
1. Password admin disimpan dalam bentuk hash (`password_hash()`) di tabel `admin`; saat login, PHP mencari akun berdasarkan username, lalu `password_verify()` mencocokkan password yang diketik dengan hash tersimpan; kalau cocok, `$_SESSION['admin_id']` diisi sebagai penanda "sudah login"; setiap halaman admin memeriksa penanda ini lewat `proteksi.php` sebelum menampilkan kontennya, meredirect ke login kalau penanda itu tidak ada.
2. Hash adalah fungsi satu arah — password asli TIDAK PERNAH bisa didapat kembali dari hash-nya, bahkan oleh developer sendiri; ini berarti kebocoran database tidak langsung membocorkan password asli pengguna, sangat berbeda dengan teks polos yang begitu terlihat langsung bisa dipakai.
3. Karena logika pengecekan (session_start + isset + redirect) ditulis SEKALI di satu file terpisah; setiap halaman admin cukup me-require file itu di baris paling atas, mewarisi perilaku proteksi yang SAMA tanpa perlu menyalin-tempel kode yang sama berulang kali.
4. Pesan yang membedakan "username tidak ditemukan" dari "password salah" memberi penyerang informasi berharga: mereka bisa mencoba banyak username satu per satu dan tahu PERSIS mana yang benar-benar terdaftar di sistem (dari pesan yang berbeda), mempersempit target serangan mereka secara signifikan; pesan generik menghilangkan celah informasi ini.
5. Pengujian per-fitur cenderung terisolasi pada fitur yang sedang dibangun saat itu; seiring project bertambah kompleks (fitur baru bisa memengaruhi fitur lama, seperti proteksi login yang baru dipasang di atas CRUD yang sudah ada), hanya pengujian MENYELURUH yang bisa menangkap masalah dari INTERAKSI antar bagian sistem yang mustahil terlihat saat menguji satu fitur secara terpisah.

## Tugas Mandiri

**Tugas:** Selesaikan Authentication dan QA menyeluruh project UMKM kalian sesuai checklist Bagian 10, lalu commit progresnya sebagai persiapan final UAS.

**Langkah:**
1. Pastikan login, proteksi, dan logout semuanya berfungsi dan sudah diuji lewat Mode Penyamaran.
2. Pastikan password ter-hash, file pembuat akun sudah dihapus.
3. Jalankan checklist QA lengkap (Bagian 8) dan audit keamanan (Bagian 9), perbaiki semua temuan.
4. Commit progres:
```bash
git add .
git commit -m "Minggu 15: authentication - login, proteksi halaman admin, logout, QA final"
```

**Rubrik Penilaian (skala 0-100):**

| Kriteria | Bobot | Indikator |
|----------|-------|-----------|
| Login & password hashing | 25% | `password_hash`/`password_verify` benar, file sementara dihapus |
| Proteksi halaman admin | 30% | SEMUA halaman admin terlindungi kecuali login, teruji lewat mode penyamaran |
| Logout & UX | 15% | Session dihancurkan benar, nama admin tampil di sidebar |
| QA & audit keamanan | 30% | Checklist Bagian 8-9 lengkap dijalankan, temuan diperbaiki |

## Progress Proyek Semester

- [x] W01-W14: Frontend lengkap + PHP/database/PDO + CRUD penuh
- [x] W15: Authentication — login, proteksi halaman admin, logout, QA final
- [ ] W16: UAS — Presentasi & Code Defense

## Persiapan Pertemuan Berikutnya (Minggu 16 — UAS)

Minggu depan adalah UAS: presentasi final dan code defense project kalian. Sebelum datang:
1. Pastikan SELURUH checklist Bagian 10 minggu ini sudah tuntas — ini adalah kondisi TERAKHIR project kalian sebelum dinilai
2. Siapkan alur demo (beranda → katalog → detail → admin login → CRUD → logout) yang lancar tanpa error
3. Siapkan penjelasan singkat untuk SETIAP keputusan teknis besar yang diambil sepanjang semester (kenapa Tailwind, kenapa PDO, kenapa hash password, dst) — dosen/penguji mungkin akan bertanya "kenapa", bukan cuma "apa"
4. Commit dan push progres TERAKHIR sebelum UAS, pastikan tidak ada perubahan yang belum tersimpan

---

Selesai sudah Minggu 15 — dan bersamanya, seluruh materi 15 minggu perjalanan membangun website dari nol sampai aplikasi web dinamis yang lengkap. Sampai jumpa di Minggu 16, waktunya menunjukkan hasil kerja kalian.

[← Kembali ke Bagian 10](view.html?file=materi/week-15/materi-10.md) | [Daftar Isi](view.html?file=materi/week-15/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 15, Bagian 11/11</i></p>
