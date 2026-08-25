📍 **Bagian 11 dari 11** — Minggu 4: Responsive Layout & Complete Styling with Tailwind CSS
[← Bagian 10](view.html?file=materi/week-04/materi-10.md) | [Daftar Isi](view.html?file=materi/week-04/materi.md)

---

# PENUTUP MINGGU 4 (35 menit)

## Ringkasan

Hari ini website kalian benar-benar berubah dari "polos konsisten" (W03) jadi "modern dan responsif":

1. **Tailwind CSS** — utility-first CSS, setup via CDN, custom warna brand lewat `tailwind.config`
2. **Flexbox** — `flex`, `justify-content`, `align-items`, `flex-wrap`, `gap`, `flex-grow`
3. **Grid** — `grid-cols-N`, `fr` unit, kapan pakai Grid vs Flexbox
4. **Responsive Breakpoints** — mobile-first, prefix `sm:`/`md:`/`lg:`/`xl:`
5. **Spacing & Sizing Scale** — skala konsisten Tailwind, `object-cover`
6. **Shadow & Rounded** — `shadow-md`, `rounded-lg`, pola card modern
7. **Transition & Hover** — micro-interaction, `transform`/`opacity` untuk performa
8. **Dark Mode** — `prefers-color-scheme`, prefix `dark:`
9. **Migrasi Penuh** — project UMKM sepenuhnya konsisten Tailwind, struktur HTML accessible dari W02 tetap dipertahankan

## Diskusi Kelas

1. Setelah 2 minggu (W03 CSS custom, W04 Tailwind), menurut kalian apa kelebihan dan kekurangan masing-masing pendekatan?
2. Kenapa mobile-first dianggap pendekatan yang lebih baik dibanding desktop-first?
3. Coba jelaskan ke teman sebangku: kapan sebaiknya pakai Flexbox, kapan sebaiknya pakai Grid?
4. Bandingkan project kalian sebelum (W03) dan sesudah (W04) — perubahan apa yang paling terasa dampaknya ke "kesan profesional" halaman?
5. Kenapa dark mode project kalian belum punya tombol toggle manual? Apa yang masih dibutuhkan untuk itu?

## Kesalahan Umum Minggu Ini

1. **Memaksa desktop-first** — menulis layout desktop dulu, baru "diperbaiki" untuk mobile (lebih sulit dan sering ketinggalan kasus)
2. **Lupa `flex-wrap`** pada flex container dengan banyak item — item jadi gepeng dipaksa muat 1 baris
3. **Mencampur unit spacing custom dengan skala Tailwind** — bikin inkonsistensi kembali muncul
4. **Shadow terlalu tebal/gelap** — terlihat kasar, bukan elegan
5. **Transisi terlalu lama** (di atas 500ms) — terasa lambat, bukan premium
6. **Dark mode dengan kontras ekstrem** (hitam pekat vs putih pekat) — melelahkan mata
7. **Mengubah struktur `<p>`+`<br>` form W02** saat migrasi Tailwind — struktur HTML semantik seharusnya TIDAK berubah, cuma ditambah class visual
8. **Lupa test di Device Toolbar** — layout "terlihat oke" di layar developer sendiri, ternyata berantakan di ukuran lain

## Best Practice

1. Selalu mulai dari layout mobile (default, tanpa prefix), baru tambahkan breakpoint yang lebih besar
2. Pakai Flexbox untuk komponen 1 dimensi (nav, toolbar), Grid untuk layout 2 dimensi (grid produk)
3. Konsisten pakai skala spacing Tailwind, jangan campur dengan angka custom
4. Shadow halus (`shadow-md`) lebih baik daripada shadow tebal untuk kebanyakan kasus
5. Transisi 150-300ms untuk kebanyakan micro-interaction
6. Animasikan `transform`/`opacity`, hindari `width`/`height` untuk performa
7. Test SETIAP perubahan layout di minimal 3 ukuran layar (mobile, tablet, desktop)
8. Jangan ubah struktur HTML semantik/accessible yang sudah benar, cukup tambahkan class visual

## Mini Challenge (Opsional, Bonus Poin Keaktifan)

Buka website e-commerce favorit kalian di Device Toolbar, coba identifikasi: di breakpoint berapa (kira-kira) grid produk mereka berubah dari 1 kolom ke 2 kolom, dan dari 2 kolom ke 3+ kolom? Screenshot dan share ke grup kelas.

## Quiz

### Pilihan Ganda (10 soal)

1. Tailwind CSS termasuk pendekatan...
   a) Component-first b) Utility-first c) ID-first d) Inline-only

2. Class Tailwind untuk `display: flex` adalah...
   a) `flexbox` b) `flex` c) `d-flex` d) `flex-box`

3. Kombinasi class untuk menengahkan item secara horizontal DAN vertikal di flex container...
   a) `justify-start items-start` b) `justify-center items-center` c) `flex-col` d) `justify-between`

4. Unit `fr` di CSS Grid artinya...
   a) Pixel tetap b) 1 bagian dari ruang tersedia c) Font-relative unit d) Persentase absolut

5. Prefix Tailwind untuk breakpoint 768px ke atas adalah...
   a) `sm:` b) `md:` c) `lg:` d) `xl:`

6. Pendekatan merancang layout mobile dulu baru menambah kompleksitas untuk layar besar disebut...
   a) Desktop-first b) Mobile-first c) Tablet-first d) Print-first

7. Class `object-cover` pada `<img>` berguna untuk...
   a) Menambah border b) Menjaga gambar proporsional mengisi kotak, kelebihan dipotong c) Mengubah gambar jadi hitam-putih d) Mempercepat loading

8. Property CSS yang dianjurkan untuk dianimasikan (ringan performa) adalah...
   a) `width`/`height` b) `transform`/`opacity` c) `display` d) `position`

9. Strategi default `dark:` Tailwind terhubung ke...
   a) Tombol JavaScript b) `prefers-color-scheme` OS pengguna c) Waktu lokal perangkat d) Selalu aktif otomatis

10. Setelah migrasi ke Tailwind, struktur `<p>`+`<br>` pada form (dari W02) seharusnya...
    a) Dihapus total b) Tetap dipertahankan, cuma ditambah class visual c) Diganti jadi `<div>` semua d) Diganti jadi table

**Kunci:** 1-b, 2-b, 3-b, 4-b, 5-b, 6-b, 7-b, 8-b, 9-b, 10-b

### Benar/Salah (5 soal)

1. Grid lebih cocok untuk layout 2 dimensi dengan kolom presisi, dibanding Flexbox. **(Benar)**
2. Mobile-first berarti website cuma bisa dibuka di HP. **(Salah)**
3. Shadow yang baik biasanya pakai warna transparan (rgba), bukan hitam solid. **(Benar)**
4. Dark mode sebaiknya pakai kontras hitam pekat dan putih pekat untuk hasil terbaik. **(Salah)**
5. Migrasi ke Tailwind berarti struktur HTML semantik dari minggu-minggu sebelumnya boleh diubah sembarangan. **(Salah)**

### Uraian Singkat (5 soal)

1. Jelaskan perbedaan Flexbox dan Grid, beserta kapan masing-masing lebih cocok dipakai.
2. Jelaskan konsep mobile-first design dan kenapa itu jadi pendekatan standar modern.
3. Jelaskan bagaimana `prefers-color-scheme` bekerja untuk dark mode tanpa JavaScript.
4. Jelaskan kenapa `transform`/`opacity` lebih dianjurkan untuk dianimasikan dibanding `width`/`height`.
5. Jelaskan kenapa struktur `<p>`+`<br>` pada form (W02) tidak boleh diubah saat migrasi ke Tailwind (W04).

**Kunci Jawaban Uraian:**
1. Flexbox untuk layout 1 dimensi (nav, toolbar, komponen yang jumlahnya tidak pasti); Grid untuk layout 2 dimensi dengan kolom/baris presisi (grid produk, layout halaman).
2. Merancang layout paling sederhana dulu untuk mobile, lalu MENAMBAH kompleksitas seiring layar makin besar — lebih sesuai tren trafik mobile dan lebih mudah secara teknis (menambah kompleksitas lebih gampang daripada menguranginya).
3. Browser membaca pengaturan tema OS pengguna lewat media feature `prefers-color-scheme: dark`, CSS otomatis menyesuaikan tanpa perlu JavaScript sama sekali.
4. `transform` dan `opacity` bisa diproses GPU (hardware acceleration), sementara `width`/`height` memicu reflow (browser harus menghitung ulang layout seluruh halaman) yang jauh lebih berat secara komputasi.
5. Karena struktur `<p>`+`<br>` itu fondasi HTML semantik/accessible (label terhubung, elemen block untuk stacking) — Tailwind cuma lapisan styling visual tambahan, bukan pengganti struktur yang sudah benar.

## Tugas Mandiri

**Tugas:** Selesaikan migrasi penuh project UMKM kalian ke Tailwind sesuai checklist Bagian 10, lalu commit progresnya.

**Langkah:**
1. Pastikan SEMUA checklist Bagian 10 terpenuhi (Tailwind di semua halaman, Flexbox/Grid, responsive, spacing konsisten, shadow/rounded, transition, dark mode).
2. Screenshot project kalian di 3 ukuran layar (mobile/tablet/desktop) dari Device Toolbar.
3. Commit progres:
```bash
git add .
git commit -m "Minggu 4: Responsive layout + styling lengkap dengan Tailwind CSS"
```

**Rubrik Penilaian (skala 0-100):**

| Kriteria | Bobot | Indikator |
|----------|-------|-----------|
| Responsivitas | 30% | Layout benar-benar berbeda di mobile/tablet/desktop, teruji Device Toolbar |
| Flexbox & Grid | 20% | Dipakai tepat sesuai konteks (nav=Flexbox, grid produk=Grid) |
| Styling visual | 20% | Shadow, rounded, transition diterapkan konsisten dan tidak berlebihan |
| Dark mode | 15% | Berfungsi otomatis mengikuti OS, kontras tetap nyaman |
| Konsistensi & struktur | 15% | Struktur HTML W02 tidak rusak, spacing konsisten skala Tailwind, commit git rapi |

## Progress Proyek Semester

- [x] W01: Folder proyek, git init, tema UMKM
- [x] W02: Beranda + Katalog (semantik, form, aksesibilitas)
- [x] W03: Styling CSS penuh (warna, typography, CSS Variables)
- [x] W04: Responsive layout + styling lengkap dengan Tailwind
- [ ] W05: Website multi-halaman (detail produk, tentang, kontak)
- [ ] ... (akan bertambah tiap minggu)

## Persiapan Pertemuan Berikutnya (Minggu 5)

Minggu depan kita memperluas project jadi BENAR-BENAR multi-halaman — halaman Detail Produk, Tentang, dan Kontak terpisah, dengan pattern card/badge/pricing yang lebih lanjut. Sebelum datang minggu depan:
1. Pastikan project UMKM kalian sudah commit progres minggu ini
2. Siapkan data lengkap usaha kalian: cerita singkat "Tentang Kami", alamat/kontak sungguhan (atau realistis), dan detail deskripsi tiap produk
3. Tidak perlu install apapun tambahan

---

Selesai sudah Minggu 4. Sampai jumpa di Minggu 5 — project kalian akan berkembang jadi website multi-halaman yang lengkap.

[← Kembali ke Bagian 10](view.html?file=materi/week-04/materi-10.md) | [Daftar Isi](view.html?file=materi/week-04/materi.md)

---
<p align="center"><i>Politeknik Negeri Ketapang (POLITAP) — IFK1317 Desain dan Pemrograman Web 1 — Minggu 4, Bagian 11/11</i></p>
