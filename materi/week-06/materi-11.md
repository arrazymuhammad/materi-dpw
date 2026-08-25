📍 **Bagian 11 dari 11** — Minggu 6: HTML & CSS Lanjutan: Antarmuka Halaman Admin/Manage
[← Bagian 10](view.html?file=materi/week-06/materi-10.md) | [Daftar Isi](view.html?file=materi/week-06/materi.md)

---

# PENUTUP MINGGU 6 (40 menit)

## Ringkasan

Hari ini project kalian mendapat sisi baru yang sepenuhnya berbeda filosofi dari sisi publik:

1. **Kenalan Dashboard Admin** — beda audiens dan tujuan dari halaman publik, folder `admin/` terpisah
2. **Layout Sidebar** — pola dashboard standar, Flexbox `flex-shrink-0`/`flex-grow`, responsif dengan `flex-col md:flex-row`
3. **Halaman Login** — centering sempurna, `type="password"`, belum ada validasi sungguhan
4. **Tabel Daftar Produk** — lebih efisien dari card untuk konteks manajemen, `overflow-x-auto`, `sr-only`
5. **Badge Status** — warna lembut untuk konteks admin, konvensi warna universal
6. **Tombol Aksi** — `<a>` untuk Edit (berpindah), rencana `<button>` untuk Hapus (aksi)
7. **Form Tambah Produk** — mengikuti skema `PROJECT_BRIEF.md`, `type="number"` dan `type="file"`
8. **Form Edit Produk** — pola pre-filled dengan `value`/`selected`/isi `<textarea>`
9. **Dashboard Stats Cards** — ringkasan angka cepat sebelum detail
10. **Menyatukan Halaman Admin** — konsistensi 10 halaman total (5 publik + 5 admin)

## Diskusi Kelas

1. Apa perbedaan filosofi desain paling mencolok antara halaman publik dan halaman admin yang kalian rasakan sendiri saat membangunnya?
2. Kenapa menurut kalian form Tambah dan Edit Produk dirancang mirip (bukan struktur yang sama sekali berbeda)?
3. Ceritakan pengalaman kalian menghitung angka stats card manual — apakah terasa "aneh" mengetahui nanti ini akan otomatis?
4. Refleksikan 6 minggu perjalanan project kalian — bagian mana yang paling kalian banggakan sejauh ini?
5. Minggu depan (W07) kita mulai JavaScript. Fitur interaktif APA yang paling kalian nantikan bisa dibuat berfungsi (modal, dropdown, tombol hapus dengan konfirmasi, dst)?

## Kesalahan Umum Minggu Ini

1. **Path gambar salah** setelah pindah ke folder `admin/` — lupa menambahkan `../`
2. **Sidebar tidak konsisten** antar halaman admin (menu berbeda urutan/style)
3. **Lupa menyorot menu aktif** — semua menu terlihat sama, pengguna tidak tahu sedang di halaman mana
4. **`<textarea value="...">`** — kesalahan sintaks, seharusnya isi ditulis di antara tag
5. **Field form tidak sesuai skema `PROJECT_BRIEF.md`** — ada field yang terlewat atau tidak konsisten dengan tabel `produk`
6. **Tombol Hapus sudah dibuat `<button>` dengan asumsi sudah berfungsi** — padahal logikanya baru W14, untuk sekarang tetap `<a href="#">` atau `<button>` tanpa efek

## Best Practice

1. Pisahkan folder `admin/` sejak awal, biasakan pola path relatif `../`
2. Sidebar dan navigasi admin harus 100% konsisten di semua halaman
3. Selalu sorot menu yang aktif sesuai halaman yang sedang dibuka
4. Form Tambah dan Edit sebaiknya dibangun dari struktur yang sama (salin lalu modifikasi, bukan dari nol)
5. Rancang field form mengikuti skema data yang sudah direncanakan (`PROJECT_BRIEF.md`), bukan menebak-nebak
6. Warna badge status ikuti konvensi universal (hijau=positif, merah=negatif, kuning=peringatan)
7. Ingat: minggu ini tampilan, bukan logika — jangan terjebak mencoba "membuat berfungsi" sesuatu yang memang belum waktunya

## Mini Challenge (Opsional, Bonus Poin Keaktifan)

Cari SATU aplikasi/website dengan dashboard admin yang pernah kalian lihat (Instagram Business Suite, Shopee Seller Center, dst), screenshot dan identifikasi: di mana posisi sidebar, apa saja stats card yang mereka tampilkan, bagaimana mereka menandai status (badge)? Share ke grup kelas.

## Quiz

### Pilihan Ganda (10 soal)

1. Perbedaan utama filosofi desain halaman admin dibanding halaman publik adalah...
   a) Admin harus lebih berwarna b) Admin fokus efisiensi kerja, publik fokus meyakinkan pengunjung c) Tidak ada beda d) Admin tidak butuh CSS

2. Kenapa file admin dipisahkan ke folder `admin/`?
   a) Supaya lebih cepat loading b) Memudahkan proteksi akses nanti dan menjaga struktur rapi c) Wajib menurut HTML5 d) Supaya SEO lebih baik

3. Dari `admin/produk.html`, path yang benar ke `assets/img/kopi.jpg` adalah...
   a) `assets/img/kopi.jpg` b) `../assets/img/kopi.jpg` c) `/assets/img/kopi.jpg` d) `./img/kopi.jpg`

4. Kenapa tabel lebih disukai dibanding card untuk halaman admin?
   a) Tabel selalu lebih baik b) Lebih efisien untuk membandingkan banyak data sekaligus c) Card tidak didukung di admin d) Tidak ada beda

5. Class Tailwind `sr-only` berfungsi untuk...
   a) Menyembunyikan total dari semua orang b) Menyembunyikan visual tapi tetap terbaca screen reader c) Highlight teks penting d) Membuat teks lebih besar

6. Tombol Edit sebaiknya berupa elemen...
   a) `<button>` karena melakukan aksi b) `<a>` karena berpindah ke halaman lain c) `<div>` d) `<span>`

7. `<textarea>` mengisi nilai default dengan cara...
   a) Atribut `value` b) Isi teks di antara tag buka-tutup c) Atribut `default` d) Tidak bisa diisi default

8. Field form Tambah Produk seharusnya mengikuti...
   a) Selera developer b) Skema data yang direncanakan di PROJECT_BRIEF.md c) Jumlah field minimal 3 d) Pola form login

9. Angka di stats card Dashboard minggu ini dihitung...
   a) Otomatis oleh JavaScript b) Manual oleh developer, karena database belum ada c) Otomatis oleh CSS d) Tidak perlu dihitung

10. Mulai minggu depan (W07), project akan mendapat...
    a) Halaman baru lagi b) Interaktivitas JavaScript, bukan halaman baru c) Desain ulang total d) Domain sungguhan

**Kunci:** 1-b, 2-b, 3-b, 4-b, 5-b, 6-b, 7-b, 8-b, 9-b, 10-b

### Benar/Salah (5 soal)

1. Halaman Login admin sebaiknya punya sidebar yang sama seperti Dashboard. **(Salah)**
2. Form Tambah dan Edit Produk sebaiknya dibangun dari struktur dasar yang sama. **(Benar)**
3. Tombol Hapus di W06 sudah benar-benar bisa menghapus data. **(Salah)**
4. Warna badge status sebaiknya ikuti konvensi universal (hijau=positif, merah=negatif). **(Benar)**
5. Path gambar dari dalam folder `admin/` sama persis dengan path dari halaman publik. **(Salah)**

### Uraian Singkat (5 soal)

1. Jelaskan kenapa halaman admin memakai sidebar, sementara halaman publik memakai nav horizontal.
2. Jelaskan 3 perbedaan konkret antara form Tambah Produk dan form Edit Produk.
3. Jelaskan fungsi `overflow-x-auto` pada wrapper tabel dan kenapa berguna di layar kecil.
4. Jelaskan kenapa data di form Edit dan angka di stats card masih "manual" minggu ini, dan kapan itu berubah.
5. Jelaskan pentingnya konsistensi warna brand (`tailwind.config`) antara sisi publik dan sisi admin.

**Kunci Jawaban Uraian:**
1. Sidebar tetap terlihat sepanjang navigasi antar halaman admin, cocok untuk akses cepat berulang saat bekerja; nav horizontal publik lebih ringkas dan cocok untuk pengunjung yang jarang berpindah halaman berkali-kali dalam sesi singkat.
2. (1) Field kosong vs terisi `value`/`selected`/isi textarea, (2) preview gambar existing muncul di Edit tapi tidak di Tambah, (3) teks tombol submit berbeda ("Simpan Produk" vs "Simpan Perubahan").
3. `overflow-x-auto` memungkinkan tabel lebar di-scroll horizontal di layar sempit, alih-alih memaksa kolom mengecil/rusak tampilannya.
4. Karena belum ada database untuk menyimpan/menghitung data secara dinamis; ini akan berubah mulai W12 (database) dan W13-14 (PDO+CRUD) ketika data sungguhan bisa diambil dan dihitung otomatis.
5. Konsistensi warna brand membuat seluruh website (publik+admin) terasa sebagai SATU produk yang koheren, bukan dua sistem terpisah yang kebetulan digabung — memperkuat identitas usaha di setiap titik interaksi.

## Tugas Mandiri

**Tugas:** Selesaikan area admin project UMKM kalian sesuai checklist Bagian 10, lalu commit progresnya.

**Langkah:**
1. Pastikan 5 file admin lengkap (login, dashboard, produk, tambah-produk, edit-produk) dengan sidebar konsisten.
2. Lakukan audit link khusus area admin.
3. Pastikan tabel produk punya badge status DAN tombol aksi lengkap.
4. Commit progres:
```bash
git add .
git commit -m "Minggu 6: Antarmuka halaman admin/manage lengkap"
```

**Rubrik Penilaian (skala 0-100):**

| Kriteria | Bobot | Indikator |
|----------|-------|-----------|
| Layout sidebar & konsistensi | 25% | Identik di semua halaman admin, menu aktif tersorot, responsif |
| Tabel produk | 25% | Lengkap dengan badge status dan tombol aksi, `overflow-x-auto` |
| Form Tambah/Edit | 25% | Sesuai skema PROJECT_BRIEF.md, pola pre-filled Edit benar |
| Dashboard stats | 10% | Minimal 3 stats card relevan |
| Kerapian & path | 15% | Path relatif benar, link audit lolos, commit git rapi |

## Progress Proyek Semester

- [x] W01: Folder proyek, git init, tema UMKM
- [x] W02: Beranda + Katalog (semantik, form, aksesibilitas)
- [x] W03: Styling CSS penuh (warna, typography, CSS Variables)
- [x] W04: Responsive layout + styling lengkap dengan Tailwind
- [x] W05: Website multi-halaman lengkap (5 halaman + pola desain)
- [x] W06: Antarmuka halaman admin/manage (5 halaman admin)
- [ ] W07: JavaScript Fundamentals & Komponen Interaktif Dasar
- [ ] W08: UTS — Interactive Responsive Frontend

## Persiapan Pertemuan Berikutnya (Minggu 7)

Minggu depan kita mulai JavaScript — variabel, tipe data, operator, kondisi, loop, function, DOM manipulation, ditutup dengan komponen interaktif dasar (modal/accordion). Ini minggu TERAKHIR sebelum UTS (W08), jadi pastikan SEMUA progres W01-W06 sudah solid. Sebelum datang minggu depan:
1. Pastikan project UMKM kalian sudah commit progres minggu ini
2. Review sekilas SEMUA 10 halaman kalian (5 publik + 5 admin) — perbaiki kalau ada yang terlewat
3. Tidak perlu install apapun tambahan — JavaScript berjalan langsung di browser

---

Selesai sudah Minggu 6 — dan selesai juga blok HTML/CSS murni sebelum UTS. Sampai jumpa di Minggu 7, saatnya website kalian mulai benar-benar "hidup" dengan JavaScript.

[← Kembali ke Bagian 10](view.html?file=materi/week-06/materi-10.md) | [Daftar Isi](view.html?file=materi/week-06/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 6, Bagian 11/11</i></p>
